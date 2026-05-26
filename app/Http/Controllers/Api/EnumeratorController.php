<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Enumerator\BulkSyncRequest;
use App\Http\Requests\Enumerator\CreateShopRequest;
use App\Http\Requests\Enumerator\UpdateShopRequest;
use App\Http\Resources\MarketLineResource;
use App\Http\Resources\MarketResource;
use App\Http\Resources\ShopResource;
use App\Models\AuditLog;
use App\Models\Market;
use App\Models\Shop;
use App\Services\EnumerationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EnumeratorController extends Controller
{
    public function __construct(
        private readonly EnumerationService $enumerationService
    ) {}

    // ── 1. GET /api/enumerator/markets ────────────────────────────────────────

    public function markets(Request $request): AnonymousResourceCollection
    {
        $user       = $request->user();
        $marketIds  = $user->getAssignedMarketIds();

        // super_admin and engis_official see all markets
        if ($user->isSuperAdmin() || $user->hasRole('engis_official')) {
            $markets = Market::active()
                ->withCount(['lines', 'shops'])
                ->get();
        } else {
            $markets = Market::active()
                ->whereIn('id', $marketIds)
                ->withCount(['lines', 'shops'])
                ->get();
        }

        return MarketResource::collection($markets);
    }

    // ── 2. GET /api/enumerator/markets/{market}/lines ─────────────────────────

    public function marketLines(Request $request, Market $market): JsonResponse
    {
        $this->authorizeMarketAccess($request, $market);

        $lines = $market->lines()
            ->active()
            ->withCount('shops')
            ->orderBy('line_number')
            ->get();

        return response()->json([
            'data'   => MarketLineResource::collection($lines),
            'market' => [
                'id'   => $market->id,
                'name' => $market->name,
                'code' => $market->code,
            ],
        ]);
    }

    // ── 3. POST /api/enumerator/shops ─────────────────────────────────────────

    public function store(CreateShopRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Inject uploaded files separately (not in validated array)
        if ($request->hasFile('photos')) {
            $data['photos'] = $request->file('photos');
        }

        $shop = $this->enumerationService->createShop($data, $request->user());

        return response()->json([
            'message' => 'Shop enumerated successfully.',
            'data'    => new ShopResource($shop),
        ], 201);
    }

    // ── 4. GET /api/enumerator/shops/sync ─────────────────────────────────────

    public function syncStatus(Request $request): JsonResponse
    {
        $user      = $request->user();
        $marketIds = $this->resolveMarketIds($user);

        // Shops created in the last 7 days by this enumerator that need confirmation
        $shops = Shop::whereIn('market_id', $marketIds)
            ->where('enumerator_id', $user->enumerator?->id)
            ->where('created_at', '>=', now()->subDays(7))
            ->with(['market', 'line', 'category'])
            ->orderByDesc('created_at')
            ->paginate(50);

        return response()->json([
            'data'  => ShopResource::collection($shops->items()),
            'meta'  => [
                'total'        => $shops->total(),
                'current_page' => $shops->currentPage(),
                'last_page'    => $shops->lastPage(),
                'per_page'     => $shops->perPage(),
            ],
        ]);
    }

    // ── 5. POST /api/enumerator/shops/bulk-sync ───────────────────────────────

    public function bulkSync(BulkSyncRequest $request): JsonResponse
    {
        $items = $request->validated()['shops'];

        // Enforce market access for each item
        $user      = $request->user();
        $marketIds = $this->resolveMarketIds($user);

        foreach ($items as $index => $item) {
            if (! in_array($item['market_id'], $marketIds)) {
                return response()->json([
                    'message' => "Item {$index}: You are not assigned to market ID {$item['market_id']}.",
                ], 403);
            }
        }

        $result = $this->enumerationService->bulkSync($items, $user);

        return response()->json([
            'message' => sprintf(
                '%d shops created, %d failed.',
                count($result['created']),
                count($result['failed'])
            ),
            'created' => ShopResource::collection($result['created']),
            'failed'  => $result['failed'],
        ], 207); // 207 Multi-Status
    }

    // ── 6. GET /api/enumerator/shops/{shop} ───────────────────────────────────

    public function show(Request $request, Shop $shop): JsonResponse
    {
        $this->authorizeMarketAccess($request, $shop->market);

        $shop->load(['market', 'line', 'category', 'photos', 'enumerator.user', 'currentYearBill']);

        return response()->json(['data' => new ShopResource($shop)]);
    }

    // ── 7. PUT /api/enumerator/shops/{shop} ───────────────────────────────────

    public function update(UpdateShopRequest $request, Shop $shop): JsonResponse
    {
        $this->authorizeMarketAccess($request, $shop->market);

        $data = $request->validated();

        if ($request->hasFile('photos')) {
            $data['photos'] = $request->file('photos');
        }

        $shop = $this->enumerationService->updateShop($shop, $data, $request->user());

        return response()->json([
            'message' => 'Shop updated successfully.',
            'data'    => new ShopResource($shop),
        ]);
    }

    // ── 8. DELETE /api/enumerator/shops/{shop} ────────────────────────────────

    public function destroy(Request $request, Shop $shop): JsonResponse
    {
        $this->authorizeMarketAccess($request, $shop->market);

        // Block deletion if shop has any payments
        if ($shop->payments()->exists()) {
            return response()->json([
                'message' => 'Cannot delete a shop that has payment records.',
            ], 422);
        }

        AuditLog::record('shop_deleted', $shop, $shop->toArray(), []);

        $shop->delete(); // soft delete

        return response()->json(['message' => 'Shop deleted successfully.'], 200);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function authorizeMarketAccess(Request $request, Market $market): void
    {
        $user = $request->user();

        if ($user->isSuperAdmin() || $user->hasRole('engis_official')) {
            return;
        }

        $assignedIds = $user->getAssignedMarketIds();

        if (! in_array($market->id, $assignedIds)) {
            abort(403, 'You are not assigned to this market.');
        }
    }

    private function resolveMarketIds(\App\Models\User $user): array
    {
        if ($user->isSuperAdmin() || $user->hasRole('engis_official')) {
            return Market::pluck('id')->toArray();
        }

        return $user->getAssignedMarketIds();
    }
}
