<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Market\LineRequest;
use App\Models\AuditLog;
use App\Models\Market;
use App\Models\MarketLine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarketLineController extends Controller
{
    // ── GET /api/v1/markets/{market}/lines ────────────────────────────────────

    public function index(Market $market): JsonResponse
    {
        $lines = $market->lines()
            ->withCount(['stalls', 'stalls as stalls_pending' => fn ($q) => $q->where('verification_status', 'pending')])
            ->orderBy('line_number')
            ->get()
            ->map(fn ($l) => $this->formatLine($l));

        return response()->json(['data' => $lines]);
    }

    // ── POST /api/v1/markets/{market}/lines ───────────────────────────────────

    public function store(LineRequest $request, Market $market): JsonResponse
    {
        $data = $request->validated();

        $line = DB::transaction(function () use ($market, $data) {
            $lineNumber = $market->lines()->max('line_number') + 1;

            $line = $market->lines()->create(array_merge($data, [
                'line_number' => $lineNumber,
                'status'      => $data['status'] ?? 'active',
            ]));

            AuditLog::record('line_created', $line, [], $data);
            return $line;
        });

        return response()->json(['message' => 'Line created.', 'data' => $this->formatLine($line)], 201);
    }

    // ── PUT /api/v1/markets/{market}/lines/{line} ─────────────────────────────

    public function update(LineRequest $request, Market $market, MarketLine $line): JsonResponse
    {
        abort_if($line->market_id !== $market->id, 404);

        $old  = $line->toArray();
        $data = $request->validated();
        $line->update($data);

        AuditLog::record('line_updated', $line, $old, $data);

        return response()->json(['message' => 'Line updated.', 'data' => $this->formatLine($line->fresh())]);
    }

    // ── DELETE /api/v1/markets/{market}/lines/{line} ──────────────────────────

    public function destroy(Market $market, MarketLine $line): JsonResponse
    {
        abort_if($line->market_id !== $market->id, 404);
        abort_if($line->stalls()->exists(), 422, 'Cannot delete a line that has stalls assigned.');

        AuditLog::record('line_deleted', $line, $line->toArray(), []);
        $line->delete();

        return response()->json(['message' => 'Line deleted.']);
    }

    // ── POST /api/v1/markets/{market}/lines/bulk ──────────────────────────────

    public function bulkStore(Request $request, Market $market): JsonResponse
    {
        $request->validate([
            'lines'              => ['required', 'array', 'min:1', 'max:50'],
            'lines.*.name'       => ['required', 'string', 'max:100'],
            'lines.*.code'       => ['required', 'string', 'max:20'],
            'lines.*.capacity'   => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $created    = [];
        $lineNumber = $market->lines()->max('line_number') ?? 0;

        DB::transaction(function () use ($request, $market, &$created, &$lineNumber) {
            foreach ($request->lines as $item) {
                $lineNumber++;
                $line = $market->lines()->create([
                    'name'                 => $item['name'],
                    'code'                 => strtoupper($item['code']),
                    'line_number'          => $lineNumber,
                    'stall_count_capacity' => $item['capacity'] ?? 0,
                    'status'               => 'active',
                ]);
                AuditLog::record('line_created', $line, [], $item);
                $created[] = $this->formatLine($line);
            }
        });

        return response()->json(['message' => count($created) . ' lines created.', 'data' => $created], 201);
    }

    private function formatLine(MarketLine $l): array
    {
        return [
            'id'                   => $l->id,
            'market_id'            => $l->market_id,
            'name'                 => $l->name,
            'code'                 => $l->code,
            'line_number'          => $l->line_number,
            'stall_count_capacity' => $l->stall_count_capacity,
            'current_stall_count'  => $l->current_stall_count,
            'occupancy_rate'       => $l->occupancy_rate,
            'available_slots'      => $l->available_slots,
            'category_tags'        => $l->category_tags ?? [],
            'status'               => $l->status,
            'stalls_count'         => $l->stalls_count ?? null,
            'stalls_pending'       => $l->stalls_pending ?? null,
        ];
    }
}
