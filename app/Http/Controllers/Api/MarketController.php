<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Market\MarketRequest;
use App\Models\AuditLog;
use App\Models\Market;
use App\Services\EnumerationProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarketController extends Controller
{
    // ── GET /api/v1/markets ───────────────────────────────────────────────────

    public function index(Request $request): JsonResponse
    {
        $markets = Market::withCount(['lines', 'stalls', 'shops'])
            ->when($request->lga,    fn ($q) => $q->where('lga', $request->lga))
            ->when($request->zone,   fn ($q) => $q->where('zone', $request->zone))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('code', 'like', "%{$request->search}%"))
            ->orderBy($request->sort_by ?? 'name', $request->sort_dir ?? 'asc')
            ->paginate($request->integer('per_page', 20));

        return response()->json([
            'data' => $markets->map(fn ($m) => $this->formatMarket($m)),
            'meta' => [
                'total'        => $markets->total(),
                'current_page' => $markets->currentPage(),
                'last_page'    => $markets->lastPage(),
            ],
        ]);
    }

    // ── POST /api/v1/markets ──────────────────────────────────────────────────

    public function store(MarketRequest $request): JsonResponse
    {
        $data = $request->validated();

        $market = DB::transaction(function () use ($data, $request) {
            $market = Market::create(array_merge($data, [
                'created_by' => $request->user()->id,
                'status'     => $data['status'] ?? 'pending_enumeration',
            ]));

            // Store GPS as spatial point
            if (isset($data['gps_lat'], $data['gps_lng'])) {
                DB::statement(
                    "UPDATE markets SET geometry = ST_GeomFromText('POINT(? ?)', 4326) WHERE id = ?",
                    [$data['gps_lng'], $data['gps_lat'], $market->id]
                );
            }

            AuditLog::record('market_created', $market, [], $data);
            return $market;
        });

        return response()->json(['message' => 'Market created.', 'data' => $this->formatMarket($market)], 201);
    }

    // ── GET /api/v1/markets/{market} ──────────────────────────────────────────

    public function show(Market $market, EnumerationProgressService $progress): JsonResponse
    {
        $market->loadCount(['lines', 'stalls', 'shops']);
        $market->load(['lines' => fn ($q) => $q->withCount('stalls')->orderBy('line_number')]);

        return response()->json([
            'data'     => $this->formatMarket($market),
            'progress' => $progress->getMarketProgress($market),
        ]);
    }

    // ── PUT /api/v1/markets/{market} ──────────────────────────────────────────

    public function update(MarketRequest $request, Market $market): JsonResponse
    {
        $data = $request->validated();
        $old  = $market->toArray();

        DB::transaction(function () use ($market, $data) {
            $market->update($data);

            if (isset($data['gps_lat'], $data['gps_lng'])) {
                DB::statement(
                    "UPDATE markets SET geometry = ST_GeomFromText('POINT(? ?)', 4326) WHERE id = ?",
                    [$data['gps_lng'], $data['gps_lat'], $market->id]
                );
            }
        });

        AuditLog::record('market_updated', $market, $old, $data);

        return response()->json(['message' => 'Market updated.', 'data' => $this->formatMarket($market->fresh())]);
    }

    // ── DELETE /api/v1/markets/{market} ───────────────────────────────────────

    public function destroy(Market $market): JsonResponse
    {
        abort_if($market->stalls()->exists(), 422, 'Cannot delete a market with enumerated stalls.');

        AuditLog::record('market_deleted', $market, $market->toArray(), []);
        $market->delete();

        return response()->json(['message' => 'Market deleted.']);
    }

    // ── POST /api/v1/markets/{market}/verify ──────────────────────────────────

    public function verify(Request $request, Market $market): JsonResponse
    {
        abort_unless($request->user()->hasRole('super_admin|engis_official'), 403);

        $old = $market->only(['status', 'verified_by', 'verified_at']);

        $market->update([
            'status'      => 'active',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        AuditLog::record('market_verified', $market, $old, ['verified_by' => $request->user()->id]);

        return response()->json(['message' => 'Market verified and activated.', 'data' => $this->formatMarket($market->fresh())]);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function formatMarket(Market $m): array
    {
        return [
            'id'                     => $m->id,
            'name'                   => $m->name,
            'code'                   => $m->code,
            'lga'                    => $m->lga,
            'zone'                   => $m->zone,
            'address'                => $m->address,
            'status'                 => $m->status,
            'estimated_stall_count'  => $m->estimated_stall_count,
            'enumerated_stall_count' => $m->enumerated_stall_count,
            'completion_percentage'  => $m->completion_percentage,
            'is_verified'            => $m->is_verified,
            'verified_at'            => $m->verified_at?->toIso8601String(),
            'lines_count'            => $m->lines_count ?? null,
            'stalls_count'           => $m->stalls_count ?? null,
            'created_at'             => $m->created_at?->toIso8601String(),
        ];
    }
}
