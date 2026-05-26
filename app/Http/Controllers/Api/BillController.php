<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GenerateBillsRequest;
use App\Http\Requests\Admin\UpdateBillRequest;
use App\Http\Resources\BillResource;
use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\Shop;
use App\Services\BillingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function __construct(private readonly BillingService $billingService) {}

    // ── 1. POST /api/admin/bills/generate ─────────────────────────────────────

    public function generateBulk(GenerateBillsRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Resolve shop IDs: explicit list OR all active shops in a market
        if (! empty($data['shop_ids'])) {
            $shopIds = $data['shop_ids'];
        } elseif (! empty($data['market_id'])) {
            $shopIds = Shop::where('market_id', $data['market_id'])
                ->where('status', 'active')
                ->pluck('id')
                ->toArray();
        } else {
            $shopIds = Shop::where('status', 'active')->pluck('id')->toArray();
        }

        abort_if(empty($shopIds), 422, 'No active shops found for the given criteria.');

        $result = $this->billingService->generateBulk(
            $shopIds,
            $data['year'],
            $data['bill_type_id'],
            $data['due_date'],
            $request->user()
        );

        return response()->json([
            'message' => "{$result['created']} bills generated, {$result['skipped']} skipped (already exist).",
            'created' => $result['created'],
            'skipped' => $result['skipped'],
        ], 201);
    }

    // ── 2. GET /api/admin/bills ───────────────────────────────────────────────

    public function index(Request $request): JsonResponse
    {
        $query = Bill::with(['shop.market', 'shop.line', 'billType', 'generatedBy'])
            ->withCount('payments');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('market_id')) {
            $query->whereHas('shop', fn ($q) => $q->where('market_id', $request->market_id));
        }
        if ($request->filled('bill_type_id')) {
            $query->where('bill_type_id', $request->bill_type_id);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('bill_number', 'like', "%{$search}%")
                  ->orWhereHas('shop', fn ($sq) => $sq->where('shop_number', 'like', "%{$search}%")
                      ->orWhere('owner_name', 'like', "%{$search}%"));
            });
        }

        $bills = $query->orderByDesc('created_at')->paginate($request->integer('per_page', 20));

        return response()->json([
            'data' => BillResource::collection($bills->items()),
            'meta' => [
                'total'        => $bills->total(),
                'current_page' => $bills->currentPage(),
                'last_page'    => $bills->lastPage(),
                'per_page'     => $bills->perPage(),
            ],
        ]);
    }

    // ── 3. GET /api/admin/bills/{bill} ────────────────────────────────────────

    public function show(Bill $bill): JsonResponse
    {
        $bill->load(['shop.market', 'shop.line', 'shop.category', 'billType', 'generatedBy', 'payments.receipt']);

        return response()->json(['data' => new BillResource($bill)]);
    }

    // ── 4. PUT /api/admin/bills/{bill} ────────────────────────────────────────

    public function update(UpdateBillRequest $request, Bill $bill): JsonResponse
    {
        abort_unless($request->user()->hasRole('super_admin'), 403, 'Only super admins can modify bills.');

        $data = $request->validated();
        $old  = $bill->only(['amount', 'penalty_amount', 'total_amount', 'due_date', 'status']);

        $updates = array_filter([
            'amount'         => $data['amount'] ?? null,
            'penalty_amount' => $data['penalty_amount'] ?? null,
            'due_date'       => $data['due_date'] ?? null,
            'status'         => $data['status'] ?? null,
        ], fn ($v) => $v !== null);

        // Recalculate total if amount or penalty changed
        if (isset($updates['amount']) || isset($updates['penalty_amount'])) {
            $updates['total_amount'] = ($updates['amount'] ?? $bill->amount)
                + ($updates['penalty_amount'] ?? $bill->penalty_amount);
        }

        $bill->update($updates);

        AuditLog::record('bill_updated', $bill, $old, array_merge($updates, ['reason' => $data['reason'] ?? null]));

        return response()->json([
            'message' => 'Bill updated.',
            'data'    => new BillResource($bill->fresh(['shop.market', 'billType'])),
        ]);
    }

    // ── 5. DELETE /api/admin/bills/{bill} ─────────────────────────────────────

    public function destroy(Request $request, Bill $bill): JsonResponse
    {
        abort_if($bill->status !== 'unpaid', 422, 'Only unpaid bills can be deleted.');
        abort_if($bill->payments()->exists(), 422, 'Cannot delete a bill that has payment records.');

        $reason = $request->input('reason', 'No reason provided');

        AuditLog::record('bill_deleted', $bill, $bill->toArray(), ['reason' => $reason]);

        $bill->delete();

        return response()->json(['message' => 'Bill deleted.']);
    }

    // ── Penalty (existing route) ──────────────────────────────────────────────

    public function applyPenalty(Bill $bill): JsonResponse
    {
        $bill = $this->billingService->applyPenalty($bill);

        return response()->json([
            'message' => 'Penalty applied.',
            'data'    => new BillResource($bill),
        ]);
    }
}
