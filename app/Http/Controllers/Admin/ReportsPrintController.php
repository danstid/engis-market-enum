<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\InsuranceRecord;
use App\Models\Market;
use App\Models\Payment;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsPrintController extends Controller
{
    public function __invoke(Request $request)
    {
        $report  = $request->get('report', 'revenue');
        $market  = $request->get('market');
        $year    = $request->get('year');
        $from    = $request->get('from');
        $to      = $request->get('to');

        $marketName = $market ? Market::find($market)?->name : 'All Markets';

        $data = match ($report) {
            'bills'     => $this->billsData($market, $year),
            'shops'     => $this->shopsData($market),
            'insurance' => $this->insuranceData($market, $year),
            default     => $this->revenueData($market, $from, $to),
        };

        return view('reports.print', array_merge($data, [
            'report'     => $report,
            'marketName' => $marketName,
            'year'       => $year,
            'from'       => $from,
            'to'         => $to,
        ]));
    }

    private function revenueData(?string $market, ?string $from, ?string $to): array
    {
        $q = Payment::completed()
            ->when($market, fn ($q) => $q->whereHas('bill.shop', fn ($s) => $s->where('market_id', $market)))
            ->when($from,   fn ($q) => $q->whereDate('paid_at', '>=', $from))
            ->when($to,     fn ($q) => $q->whereDate('paid_at', '<=', $to));

        $stats = [
            'total_revenue'   => (float) (clone $q)->sum('amount'),
            'total_payments'  => (clone $q)->count(),
            'online_revenue'  => (float) (clone $q)->online()->sum('amount'),
            'offline_revenue' => (float) (clone $q)->offline()->sum('amount'),
        ];

        $rows = Payment::select('shops.market_id', DB::raw('SUM(payments.amount) as total'), DB::raw('COUNT(payments.id) as count'))
            ->join('bills', 'payments.bill_id', '=', 'bills.id')
            ->join('shops', 'bills.shop_id', '=', 'shops.id')
            ->where('payments.status', 'completed')
            ->when($market, fn ($q) => $q->where('shops.market_id', $market))
            ->when($from,   fn ($q) => $q->whereDate('payments.paid_at', '>=', $from))
            ->when($to,     fn ($q) => $q->whereDate('payments.paid_at', '<=', $to))
            ->whereNull('payments.deleted_at')
            ->groupBy('shops.market_id')
            ->get()
            ->map(fn ($r) => [
                'market' => Market::find($r->market_id)?->name ?? 'Unknown',
                'count'  => (int) $r->count,
                'total'  => (float) $r->total,
            ])
            ->sortByDesc('total')->values();

        return compact('stats', 'rows');
    }

    private function billsData(?string $market, ?string $year): array
    {
        $q = Bill::when($year,   fn ($q) => $q->where('year', $year))
                 ->when($market, fn ($q) => $q->whereHas('shop', fn ($s) => $s->where('market_id', $market)));

        $stats = [
            'total'     => (clone $q)->count(),
            'paid'      => (clone $q)->where('status', 'paid')->count(),
            'unpaid'    => (clone $q)->where('status', 'unpaid')->count(),
            'partial'   => (clone $q)->where('status', 'partial')->count(),
            'overdue'   => (clone $q)->where('status', 'overdue')->count(),
            'billed'    => (float) (clone $q)->sum('total_amount'),
            'collected' => (float) (clone $q)->sum('amount_paid'),
        ];

        $rows = Bill::select(
                'shops.market_id',
                DB::raw('COUNT(bills.id) as total'),
                DB::raw('SUM(CASE WHEN bills.status = "paid" THEN 1 ELSE 0 END) as paid'),
                DB::raw('SUM(bills.total_amount) as billed'),
                DB::raw('SUM(bills.amount_paid) as collected')
            )
            ->join('shops', 'bills.shop_id', '=', 'shops.id')
            ->when($year,   fn ($q) => $q->where('bills.year', $year))
            ->when($market, fn ($q) => $q->where('shops.market_id', $market))
            ->groupBy('shops.market_id')
            ->get()
            ->map(fn ($r) => [
                'market'    => Market::find($r->market_id)?->name ?? 'Unknown',
                'total'     => (int) $r->total,
                'paid'      => (int) $r->paid,
                'billed'    => (float) $r->billed,
                'collected' => (float) $r->collected,
                'rate'      => $r->billed > 0 ? round(($r->collected / $r->billed) * 100, 1) : 0,
            ])
            ->sortByDesc('billed')->values();

        return compact('stats', 'rows');
    }

    private function shopsData(?string $market): array
    {
        $q = Shop::when($market, fn ($q) => $q->where('market_id', $market));

        $stats = [
            'total'      => (clone $q)->count(),
            'active'     => (clone $q)->where('status', 'active')->count(),
            'inactive'   => (clone $q)->where('status', 'inactive')->count(),
            'enumerated' => (clone $q)->enumerated()->count(),
        ];

        $rows = Shop::select(
                'market_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active'),
                DB::raw('SUM(CASE WHEN enumeration_date IS NOT NULL THEN 1 ELSE 0 END) as enumerated')
            )
            ->when($market, fn ($q) => $q->where('market_id', $market))
            ->groupBy('market_id')
            ->get()
            ->map(fn ($r) => [
                'market'     => Market::find($r->market_id)?->name ?? 'Unknown',
                'total'      => (int) $r->total,
                'active'     => (int) $r->active,
                'enumerated' => (int) $r->enumerated,
                'coverage'   => $r->total > 0 ? round(($r->enumerated / $r->total) * 100, 1) : 0,
            ])
            ->sortByDesc('total')->values();

        return compact('stats', 'rows');
    }

    private function insuranceData(?string $market, ?string $year): array
    {
        $q = InsuranceRecord::when($year,   fn ($q) => $q->where('year', $year))
                            ->when($market, fn ($q) => $q->whereHas('shop', fn ($s) => $s->where('market_id', $market)));

        $stats = [
            'total'         => (clone $q)->count(),
            'active'        => (clone $q)->where('status', 'active')->count(),
            'expired'       => (clone $q)->where('status', 'expired')->count(),
            'pending'       => (clone $q)->where('status', 'pending')->count(),
            'total_premium' => (float) (clone $q)->where('status', 'active')->sum('amount'),
        ];

        $rows = InsuranceRecord::select(
                'shops.market_id',
                DB::raw('COUNT(insurance_records.id) as total'),
                DB::raw('SUM(CASE WHEN insurance_records.status = "active" THEN 1 ELSE 0 END) as active'),
                DB::raw('SUM(CASE WHEN insurance_records.status = "active" THEN insurance_records.amount ELSE 0 END) as premium')
            )
            ->join('shops', 'insurance_records.shop_id', '=', 'shops.id')
            ->when($year,   fn ($q) => $q->where('insurance_records.year', $year))
            ->when($market, fn ($q) => $q->where('shops.market_id', $market))
            ->groupBy('shops.market_id')
            ->get()
            ->map(fn ($r) => [
                'market'  => Market::find($r->market_id)?->name ?? 'Unknown',
                'total'   => (int) $r->total,
                'active'  => (int) $r->active,
                'premium' => (float) $r->premium,
            ])
            ->sortByDesc('premium')->values();

        return compact('stats', 'rows');
    }
}
