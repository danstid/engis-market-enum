<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEnumeratorMarketAccess
{
    /**
     * Restrict enumerators to shops/markets in their assigned_markets list.
     *
     * Route must bind {market} or {shop} for this middleware to act.
     * Non-enumerators pass through without restriction.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isEnumerator()) {
            return $next($request);
        }

        $enumerator = $user->enumerator;

        if (! $enumerator || $enumerator->status !== 'active') {
            return response()->json([
                'message' => 'Your enumerator profile is inactive.',
            ], 403);
        }

        $assignedMarkets = $enumerator->assigned_markets ?? [];

        // Check via {market} route binding
        if ($market = $request->route('market')) {
            $marketId = is_object($market) ? $market->id : (int) $market;

            if (! in_array($marketId, $assignedMarkets)) {
                return response()->json([
                    'message' => 'You are not assigned to this market.',
                ], 403);
            }
        }

        // Check via {shop} route binding — resolve market_id from shop
        if ($shop = $request->route('shop')) {
            $marketId = is_object($shop) ? $shop->market_id : null;

            if ($marketId && ! in_array($marketId, $assignedMarkets)) {
                return response()->json([
                    'message' => 'You are not assigned to the market this shop belongs to.',
                ], 403);
            }
        }

        // Check market_id in request body / query string
        $requestMarketId = $request->input('market_id');
        if ($requestMarketId && ! in_array((int) $requestMarketId, $assignedMarkets)) {
            return response()->json([
                'message' => 'You are not assigned to the requested market.',
            ], 403);
        }

        return $next($request);
    }
}
