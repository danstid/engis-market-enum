<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stall\StallRequest;
use App\Models\AuditLog;
use App\Models\Market;
use App\Models\Stall;
use App\Services\QrCodeGenerationService;
use App\Services\StallNumberGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StallController extends Controller
{
    public function __construct(
        private readonly StallNumberGeneratorService $numberGenerator,
        private readonly QrCodeGenerationService     $qrGenerator,
    ) {}

    // ── GET /api/v1/stalls ────────────────────────────────────────────────────

    public function index(Request $request): JsonResponse
    {
        $stalls = Stall::with(['market:id,name,code', 'line:id,name,code', 'enumerator:id,name'])
            ->when($request->market_id,          fn ($q) => $q->where('market_id', $request->market_id))
            ->when($request->market_line_id,     fn ($q) => $q->where('market_line_id', $request->market_line_id))
            ->when($request->operational_status, fn ($q) => $q->where('operational_status', $request->operational_status))
            ->when($request->verification_status,fn ($q) => $q->where('verification_status', $request->verification_status))
            ->when($request->lga,                fn ($q) => $q->byLga($request->lga))
            ->when($request->search,             fn ($q) => $q->where(fn ($q2) =>
                $q2->where('stall_number', 'like', "%{$request->search}%")
                   ->orWhere('lessee_name', 'like', "%{$request->search}%")
                   ->orWhere('lessee_phone', 'like', "%{$request->search}%")
            ))
            ->orderByDesc('created_at')
            ->paginate($request->integer('per_page', 25));

        return response()->json([
            'data' => $stalls->map(fn ($s) => $this->formatStall($s)),
            'meta' => [
                'total'        => $stalls->total(),
                'current_page' => $stalls->currentPage(),
                'last_page'    => $stalls->lastPage(),
            ],
        ]);
    }

    // ── POST /api/v1/stalls ───────────────────────────────────────────────────

    public function store(StallRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Idempotency — return existing if client_uuid already seen
        if (! empty($data['client_uuid'])) {
            $existing = Stall::where('client_uuid', $data['client_uuid'])->first();
            if ($existing) {
                return response()->json([
                    'message'    => 'Stall already exists (idempotent).',
                    'data'       => $this->formatStall($existing->load(['market', 'line'])),
                    'idempotent' => true,
                ], 200);
            }
        }

        $stall = DB::transaction(function () use ($data, $request) {
            $line   = \App\Models\MarketLine::findOrFail($data['market_line_id']);
            $number = $this->numberGenerator->generate($line);

            // Handle base64 photos from mobile
            $photoPaths = [];
            if (! empty($data['media_photos'])) {
                foreach ($data['media_photos'] as $photo) {
                    if (is_string($photo) && str_starts_with($photo, 'data:image')) {
                        $photoPaths[] = $this->storeBase64Photo($photo, $data['market_id'], $number);
                    } elseif ($photo instanceof \Illuminate\Http\UploadedFile) {
                        $photoPaths[] = $photo->store("stalls/{$data['market_id']}/{$number}", 'public');
                    }
                }
            }

            $stall = Stall::create(array_merge($data, [
                'stall_number'    => $number,
                'media_photos'    => $photoPaths ?: null,
                'enumerated_by'   => $request->user()->id,
                'enumerated_at'   => now(),
                'verification_status' => 'pending',
            ]));

            // Generate QR
            $stall->load('market');
            $qr = $this->qrGenerator->generate($stall);
            $stall->update(['qr_code_string' => $qr]);

            // Increment line stall count
            $line->increment('current_stall_count');

            AuditLog::record('stall_created', $stall, [], ['stall_number' => $number]);

            return $stall;
        });

        return response()->json([
            'message' => 'Stall enumerated.',
            'data'    => $this->formatStall($stall->load(['market', 'line'])),
        ], 201);
    }

    // ── GET /api/v1/stalls/{stall} ────────────────────────────────────────────

    public function show(Stall $stall): JsonResponse
    {
        $stall->load(['market', 'line', 'enumerator']);

        return response()->json(['data' => $this->formatStall($stall, detailed: true)]);
    }

    // ── PUT /api/v1/stalls/{stall} ────────────────────────────────────────────

    public function update(StallRequest $request, Stall $stall): JsonResponse
    {
        $data = $request->validated();
        $old  = $stall->toArray();

        $stall->update(array_filter($data, fn ($v) => $v !== null));

        AuditLog::record('stall_updated', $stall, $old, $data);

        return response()->json(['message' => 'Stall updated.', 'data' => $this->formatStall($stall->fresh(['market', 'line']))]);
    }

    // ── PUT /api/v1/stalls/{stall}/verify ─────────────────────────────────────

    public function verify(Request $request, Stall $stall): JsonResponse
    {
        $request->validate([
            'status' => ['required', \Illuminate\Validation\Rule::in(['approved', 'rejected'])],
            'note'   => ['nullable', 'string', 'max:500'],
        ]);

        $old = $stall->only(['verification_status']);
        $stall->update(['verification_status' => $request->status]);

        AuditLog::record('stall_' . $request->status, $stall, $old, [
            'verification_status' => $request->status,
            'note'                => $request->note,
        ]);

        return response()->json(['message' => "Stall {$request->status}.", 'data' => $this->formatStall($stall->fresh())]);
    }

    // ── DELETE /api/v1/stalls/{stall} ─────────────────────────────────────────

    public function destroy(Stall $stall): JsonResponse
    {
        AuditLog::record('stall_deleted', $stall, $stall->toArray(), []);
        $stall->line?->decrement('current_stall_count');
        $stall->delete();

        return response()->json(['message' => 'Stall deleted.']);
    }

    // ── POST /api/v1/stalls/bulk-verify ───────────────────────────────────────

    public function bulkVerify(Request $request): JsonResponse
    {
        $request->validate([
            'stall_ids' => ['required', 'array', 'min:1'],
            'stall_ids.*' => ['integer', 'exists:stalls,id'],
            'status'    => ['required', \Illuminate\Validation\Rule::in(['approved', 'rejected'])],
            'note'      => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request) {
            Stall::whereIn('id', $request->stall_ids)->each(function ($stall) use ($request) {
                $old = $stall->only(['verification_status']);
                $stall->update(['verification_status' => $request->status]);
                AuditLog::record('stall_' . $request->status, $stall, $old, ['note' => $request->note]);
            });
        });

        return response()->json([
            'message' => count($request->stall_ids) . " stalls {$request->status}.",
        ]);
    }

    // ── POST /api/v1/markets/{market}/stalls/bulk ─────────────────────────────

    public function bulkStore(Request $request, Market $market): JsonResponse
    {
        $request->validate([
            'market_line_id' => ['required', 'integer', 'exists:market_lines,id'],
            'count'          => ['required', 'integer', 'min:1', 'max:100'],
            'rent_tier'      => ['nullable', \Illuminate\Validation\Rule::in(['standard', 'premium', 'corner'])],
        ]);

        $line    = \App\Models\MarketLine::findOrFail($request->market_line_id);
        $created = [];

        DB::transaction(function () use ($request, $market, $line, &$created) {
            for ($i = 0; $i < $request->count; $i++) {
                $number = $this->numberGenerator->generate($line);
                $stall  = Stall::create([
                    'market_id'          => $market->id,
                    'market_line_id'     => $line->id,
                    'stall_number'       => $number,
                    'rent_tier'          => $request->rent_tier ?? 'standard',
                    'operational_status' => 'vacant',
                    'verification_status'=> 'pending',
                ]);
                $stall->load('market');
                $stall->update(['qr_code_string' => $this->qrGenerator->generate($stall)]);
                $line->increment('current_stall_count');
                $created[] = $stall->stall_number;
            }
        });

        return response()->json(['message' => count($created) . ' stalls created.', 'stall_numbers' => $created], 201);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function storeBase64Photo(string $base64, int $marketId, string $stallNumber): string
    {
        preg_match('/data:image\/(\w+);base64,/', $base64, $matches);
        $ext     = $matches[1] ?? 'jpg';
        $data    = base64_decode(preg_replace('/data:image\/\w+;base64,/', '', $base64));
        $path    = "stalls/{$marketId}/{$stallNumber}/" . uniqid() . ".{$ext}";
        Storage::disk('public')->put($path, $data);
        return $path;
    }

    private function formatStall(Stall $s, bool $detailed = false): array
    {
        $base = [
            'id'                  => $s->id,
            'stall_number'        => $s->stall_number,
            'qr_code_string'      => $s->qr_code_string,
            'gps_lat'             => $s->gps_lat,
            'gps_lng'             => $s->gps_lng,
            'operational_status'  => $s->operational_status,
            'verification_status' => $s->verification_status,
            'rent_tier'           => $s->rent_tier,
            'annual_rent_amount'  => (float) $s->annual_rent_amount,
            'lessee_name'         => $s->lessee_name,
            'lessee_phone'        => $s->lessee_phone,
            'business_category'   => $s->business_category,
            'square_footage'      => $s->square_footage,
            'full_address'        => $s->full_address,
            'market'              => $s->relationLoaded('market') ? ['id' => $s->market?->id, 'name' => $s->market?->name, 'code' => $s->market?->code] : null,
            'line'                => $s->relationLoaded('line')   ? ['id' => $s->line?->id,   'name' => $s->line?->name,   'code' => $s->line?->code]   : null,
            'enumerated_at'       => $s->enumerated_at?->toIso8601String(),
            'created_at'          => $s->created_at?->toIso8601String(),
        ];

        if ($detailed) {
            $base['media_photos']   = $s->media_photos ?? [];
            $base['client_uuid']    = $s->client_uuid;
            $base['sync_batch_id']  = $s->sync_batch_id;
            $base['enumerator']     = $s->relationLoaded('enumerator') ? $s->enumerator?->name : null;
        }

        return $base;
    }
}
