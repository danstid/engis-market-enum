<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureShopOwnerAccess
{
    /**
     * Restrict shop_owner role to only their own shop's bills, payments, receipts.
     *
     * Non-shop_owners pass through without restriction.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isShopOwner()) {
            return $next($request);
        }

        // Resolve the shop bound in the route
        $shop = $request->route('shop');

        if (! $shop) {
            return $next($request);
        }

        $shopId = is_object($shop) ? $shop->id : (int) $shop;

        // Find the shop owned by this user
        $ownedShopId = \App\Models\Shop::where('owner_user_id', $user->id)->value('id');

        if ($ownedShopId !== $shopId) {
            return response()->json([
                'message' => 'You can only access your own shop data.',
            ], 403);
        }

        return $next($request);
    }
}
