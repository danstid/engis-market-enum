<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Models\Shop;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private function dates(Request $request): array
    {
        $from = $request->input('from') ? Carbon::parse($request->input('from'))->startOfDay() : now()->startOfYear();
        $to   = $request->input('to')   ? Carbon::parse($request->input('to'))->endOfDay()     : now()->endOfDay();
        return [$from, $to];
    }

    public function monthlyRevenue(Request $request): JsonResponse
    {
        [$from] = $this->dates($request);
        $year   = $from->year;

        $rows = Payment::where('status', 'completed')
            ->whereYear('paid_at', $year)
            ->selectRaw('MONTH(paid_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        $labels = [];
        $data   = [];
        for ($m = 1; $m <= 12; $m++) {
            $labels[] = Carbon::create($year, $m)->format('M');
            $data[]   = (float) ($rows[$m] ?? 0);
        }

        return response()->json(['labels' => $labels, 'data' => $data]);
    }

    public function revenueByMarket(Request $request): JsonResponse
    {
        [$from, $to] = $this->dates($request);

        $rows = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->join('shops', 'payments.shop_id', '=', 'shops.id')
            ->join('markets', 'shops.market_id', '=', 'markets.id')
            ->selectRaw('markets.name as market, SUM(payments.amount) as total')
            ->groupBy('markets.id', 'markets.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return response()->json([
            'labels' => $rows->pluck('market'),
            'data'   => $rows->pluck('total')->map(fn ($v) => (float) $v),
        ]);
    }

    public function revenueByCategory(Request $request): JsonResponse
    {
        [$from, $to] = $this->dates($request);

        $rows = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->join('shops', 'payments.shop_id', '=', 'shops.id')
            ->join('shop_categories', 'shops.shop_category_id', '=', 'shop_categories.id')
            ->selectRaw('shop_categories.name as category, SUM(payments.amount) as total')
            ->groupBy('shop_categories.id', 'shop_categories.name')
            ->orderByDesc('total')
            ->get();

        return response()->json([
            'labels' => $rows->pluck('category'),
            'data'   => $rows->pluck('total')->map(fn ($v) => (float) $v),
        ]);
    }

    public function paymentMethods(Request $request): JsonResponse
    {
        [$from, $to] = $this->dates($request);

        $rows = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->selectRaw('COALESCE(payment_method, "unknown") as method, SUM(amount) as total')
            ->groupBy('method')
            ->get();

        return response()->json([
            'labels' => $rows->pluck('method')->map(fn ($m) => ucfirst($m)),
            'data'   => $rows->pluck('total')->map(fn ($v) => (float) $v),
        ]);
    }

    public function billStatus(Request $request): JsonResponse
    {
        [$from, $to] = $this->dates($request);

        $rows = Bill::selectRaw('status, COUNT(*) as count')
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('status')
            ->pluck('count', 'status');

        return response()->json([
            'paid'      => (int) ($rows['paid']      ?? 0),
            'unpaid'    => (int) ($rows['unpaid']     ?? 0),
            'partial'   => (int) ($rows['partial']    ?? 0),
            'overdue'   => (int) ($rows['overdue']    ?? 0),
            'waived'    => (int) ($rows['waived']     ?? 0),
            'cancelled' => (int) ($rows['cancelled']  ?? 0),
        ]);
    }

    public function enumerationByMarket(): JsonResponse
    {
        $rows = Shop::join('markets', 'shops.market_id', '=', 'markets.id')
            ->selectRaw('markets.name as market, COUNT(shops.id) as total')
            ->whereNull('shops.deleted_at')
            ->groupBy('markets.id', 'markets.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return response()->json([
            'labels' => $rows->pluck('market'),
            'data'   => $rows->pluck('total')->map(fn ($v) => (int) $v),
        ]);
    }

    public function heatmap(Request $request): JsonResponse
    {
        $layer = $request->input('layer', 'all'); // all | active | overdue

        $sql = match ($layer) {
            'active'  => 'SELECT ST_Y(geometry) as lat, ST_X(geometry) as lng FROM shops WHERE geometry IS NOT NULL AND deleted_at IS NULL AND status = "active" LIMIT 2000',
            'overdue' => 'SELECT ST_Y(s.geometry) as lat, ST_X(s.geometry) as lng FROM shops s INNER JOIN bills b ON b.shop_id = s.id WHERE s.geometry IS NOT NULL AND s.deleted_at IS NULL AND b.status = "overdue" LIMIT 2000',
            default   => 'SELECT ST_Y(geometry) as lat, ST_X(geometry) as lng FROM shops WHERE geometry IS NOT NULL AND deleted_at IS NULL LIMIT 2000',
        };

        $rows = DB::select($sql);

        $points = collect($rows)->map(fn ($r) => [(float) $r->lat, (float) $r->lng, 1.0])->toArray();

        return response()->json(['points' => $points]);
    }
}
