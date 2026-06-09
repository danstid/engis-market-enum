<?php

namespace App\Livewire\Admin\Reports;

use App\Exports\BillsExport;
use App\Exports\InsuranceExport;
use App\Exports\RevenueExport;
use App\Exports\ShopsExport;
use App\Models\Bill;
use App\Models\InsuranceRecord;
use App\Models\Market;
use App\Models\Payment;
use App\Models\Shop;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('layouts.admin')]
#[Title('Reports')]
class Index extends Component
{
    // ── Active report tab ──────────────────────────────────────────────────────
    #[Url] public string $report = 'revenue';

    // ── Shared filters ─────────────────────────────────────────────────────────
    #[Url] public string $filterMarket = '';
    #[Url] public string $filterYear   = '';
    #[Url] public string $filterFrom   = '';
    #[Url] public string $filterTo     = '';

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->filterYear = (string) date('Y');
    }

    public function updatedReport(): void
    {
        // reset date range filters when switching tabs that use year vs date range
        $this->filterFrom = '';
        $this->filterTo   = '';
    }

    // ── Computed ───────────────────────────────────────────────────────────────
    #[Computed]
    public function markets(): Collection
    {
        return Market::orderBy('name')->get(['id', 'name', 'code']);
    }

    #[Computed]
    public function years(): array
    {
        return range(date('Y'), 2020);
    }

    // ── Revenue report data ────────────────────────────────────────────────────
    #[Computed]
    public function revenueStats(): array
    {
        $q = Payment::completed()
            ->when($this->filterMarket, fn ($q) => $q->whereHas('bill.shop', fn ($s) => $s->where('market_id', $this->filterMarket)))
            ->when($this->filterFrom,   fn ($q) => $q->whereDate('paid_at', '>=', $this->filterFrom))
            ->when($this->filterTo,     fn ($q) => $q->whereDate('paid_at', '<=', $this->filterTo));

        return [
            'total_revenue'   => (float) (clone $q)->sum('amount'),
            'total_payments'  => (clone $q)->count(),
            'online_revenue'  => (float) (clone $q)->online()->sum('amount'),
            'offline_revenue' => (float) (clone $q)->offline()->sum('amount'),
            'avg_payment'     => (float) (clone $q)->avg('amount') ?? 0,
        ];
    }

    #[Computed]
    public function revenueByMarket(): Collection
    {
        return Payment::select('shops.market_id', DB::raw('SUM(payments.amount) as total'), DB::raw('COUNT(payments.id) as count'))
            ->join('bills', 'payments.bill_id', '=', 'bills.id')
            ->join('shops', 'bills.shop_id', '=', 'shops.id')
            ->where('payments.status', 'completed')
            ->when($this->filterMarket, fn ($q) => $q->where('shops.market_id', $this->filterMarket))
            ->when($this->filterFrom,   fn ($q) => $q->whereDate('payments.paid_at', '>=', $this->filterFrom))
            ->when($this->filterTo,     fn ($q) => $q->whereDate('payments.paid_at', '<=', $this->filterTo))
            ->whereNull('payments.deleted_at')
            ->groupBy('shops.market_id')
            ->get()
            ->map(function ($row) {
                $market = Market::find($row->market_id);
                return [
                    'market' => $market?->name ?? 'Unknown',
                    'code'   => $market?->code ?? '—',
                    'total'  => (float) $row->total,
                    'count'  => (int) $row->count,
                ];
            })
            ->sortByDesc('total')
            ->values();
    }

    #[Computed]
    public function revenueByMonth(): Collection
    {
        return Payment::select(
                DB::raw('YEAR(paid_at) as year'),
                DB::raw('MONTH(paid_at) as month'),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->where('payments.status', 'completed')
            ->when($this->filterMarket, fn ($q) => $q->whereHas('bill.shop', fn ($s) => $s->where('market_id', $this->filterMarket)))
            ->when($this->filterFrom,   fn ($q) => $q->whereDate('paid_at', '>=', $this->filterFrom))
            ->when($this->filterTo,     fn ($q) => $q->whereDate('paid_at', '<=', $this->filterTo))
            ->whereNotNull('paid_at')
            ->groupBy('year', 'month')
            ->orderBy('year')->orderBy('month')
            ->get()
            ->map(fn ($r) => [
                'label' => date('M Y', mktime(0, 0, 0, $r->month, 1, $r->year)),
                'total' => (float) $r->total,
                'count' => (int) $r->count,
            ]);
    }

    // ── Bills report data ──────────────────────────────────────────────────────
    #[Computed]
    public function billsStats(): array
    {
        $q = Bill::when($this->filterYear,   fn ($q) => $q->where('year', $this->filterYear))
                 ->when($this->filterMarket, fn ($q) => $q->whereHas('shop', fn ($s) => $s->where('market_id', $this->filterMarket)));

        return [
            'total'    => (clone $q)->count(),
            'unpaid'   => (clone $q)->where('status', 'unpaid')->count(),
            'partial'  => (clone $q)->where('status', 'partial')->count(),
            'paid'     => (clone $q)->where('status', 'paid')->count(),
            'overdue'  => (clone $q)->where('status', 'overdue')->count(),
            'waived'   => (clone $q)->where('status', 'waived')->count(),
            'billed'   => (float) (clone $q)->sum('total_amount'),
            'collected'=> (float) (clone $q)->sum('amount_paid'),
        ];
    }

    #[Computed]
    public function billsByMarket(): Collection
    {
        return Bill::select(
                'shops.market_id',
                DB::raw('COUNT(bills.id) as total'),
                DB::raw('SUM(CASE WHEN bills.status = "paid" THEN 1 ELSE 0 END) as paid'),
                DB::raw('SUM(CASE WHEN bills.status IN ("unpaid","partial","overdue") THEN 1 ELSE 0 END) as outstanding'),
                DB::raw('SUM(bills.total_amount) as billed'),
                DB::raw('SUM(bills.amount_paid) as collected')
            )
            ->join('shops', 'bills.shop_id', '=', 'shops.id')
            ->when($this->filterYear,   fn ($q) => $q->where('bills.year', $this->filterYear))
            ->when($this->filterMarket, fn ($q) => $q->where('shops.market_id', $this->filterMarket))
            ->groupBy('shops.market_id')
            ->get()
            ->map(function ($row) {
                $market     = Market::find($row->market_id);
                $collection = $row->billed > 0 ? round(($row->collected / $row->billed) * 100, 1) : 0;
                return [
                    'market'          => $market?->name ?? 'Unknown',
                    'code'            => $market?->code ?? '—',
                    'total'           => (int) $row->total,
                    'paid'            => (int) $row->paid,
                    'outstanding'     => (int) $row->outstanding,
                    'billed'          => (float) $row->billed,
                    'collected'       => (float) $row->collected,
                    'collection_rate' => $collection,
                ];
            })
            ->sortByDesc('billed')
            ->values();
    }

    // ── Shops / Enumeration report ─────────────────────────────────────────────
    #[Computed]
    public function shopsStats(): array
    {
        $q = Shop::when($this->filterMarket, fn ($q) => $q->where('market_id', $this->filterMarket));

        return [
            'total'      => (clone $q)->count(),
            'active'     => (clone $q)->where('status', 'active')->count(),
            'inactive'   => (clone $q)->where('status', 'inactive')->count(),
            'closed'     => (clone $q)->where('status', 'closed')->count(),
            'enumerated' => (clone $q)->enumerated()->count(),
        ];
    }

    #[Computed]
    public function shopsByMarket(): Collection
    {
        return Shop::select(
                'market_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active'),
                DB::raw('SUM(CASE WHEN enumeration_date IS NOT NULL THEN 1 ELSE 0 END) as enumerated')
            )
            ->when($this->filterMarket, fn ($q) => $q->where('market_id', $this->filterMarket))
            ->groupBy('market_id')
            ->get()
            ->map(function ($row) {
                $market = Market::find($row->market_id);
                return [
                    'market'     => $market?->name ?? 'Unknown',
                    'code'       => $market?->code ?? '—',
                    'total'      => (int) $row->total,
                    'active'     => (int) $row->active,
                    'enumerated' => (int) $row->enumerated,
                    'coverage'   => $row->total > 0 ? round(($row->enumerated / $row->total) * 100, 1) : 0,
                ];
            })
            ->sortByDesc('total')
            ->values();
    }

    // ── Insurance report ───────────────────────────────────────────────────────
    #[Computed]
    public function insuranceStats(): array
    {
        $q = InsuranceRecord::when($this->filterYear,   fn ($q) => $q->where('year', $this->filterYear))
                            ->when($this->filterMarket, fn ($q) => $q->whereHas('shop', fn ($s) => $s->where('market_id', $this->filterMarket)));

        return [
            'total'         => (clone $q)->count(),
            'active'        => (clone $q)->where('status', 'active')->count(),
            'expired'       => (clone $q)->where('status', 'expired')->count(),
            'pending'       => (clone $q)->where('status', 'pending')->count(),
            'total_premium' => (float) (clone $q)->where('status', 'active')->sum('amount'),
        ];
    }

    #[Computed]
    public function insuranceByMarket(): Collection
    {
        return InsuranceRecord::select(
                'shops.market_id',
                DB::raw('COUNT(insurance_records.id) as total'),
                DB::raw('SUM(CASE WHEN insurance_records.status = "active" THEN 1 ELSE 0 END) as active'),
                DB::raw('SUM(CASE WHEN insurance_records.status = "active" THEN insurance_records.amount ELSE 0 END) as premium')
            )
            ->join('shops', 'insurance_records.shop_id', '=', 'shops.id')
            ->when($this->filterYear,   fn ($q) => $q->where('insurance_records.year', $this->filterYear))
            ->when($this->filterMarket, fn ($q) => $q->where('shops.market_id', $this->filterMarket))
            ->groupBy('shops.market_id')
            ->get()
            ->map(function ($row) {
                $market = Market::find($row->market_id);
                return [
                    'market'  => $market?->name ?? 'Unknown',
                    'code'    => $market?->code ?? '—',
                    'total'   => (int) $row->total,
                    'active'  => (int) $row->active,
                    'premium' => (float) $row->premium,
                ];
            })
            ->sortByDesc('premium')
            ->values();
    }

    // ── Exports ────────────────────────────────────────────────────────────────
    public function exportRevenue(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $query = Payment::completed()
            ->when($this->filterMarket, fn ($q) => $q->whereHas('bill.shop', fn ($s) => $s->where('market_id', $this->filterMarket)))
            ->when($this->filterFrom,   fn ($q) => $q->whereDate('paid_at', '>=', $this->filterFrom))
            ->when($this->filterTo,     fn ($q) => $q->whereDate('paid_at', '<=', $this->filterTo))
            ->orderByDesc('paid_at');

        return Excel::download(new RevenueExport($query), 'revenue-report-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportBills(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $query = Bill::when($this->filterYear,   fn ($q) => $q->where('year', $this->filterYear))
            ->when($this->filterMarket, fn ($q) => $q->whereHas('shop', fn ($s) => $s->where('market_id', $this->filterMarket)));

        return Excel::download(new BillsExport($query), 'bills-report-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportShops(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $query = Shop::when($this->filterMarket, fn ($q) => $q->where('market_id', $this->filterMarket));

        return Excel::download(new ShopsExport($query), 'shops-report-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportInsurance(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $query = InsuranceRecord::when($this->filterYear,   fn ($q) => $q->where('year', $this->filterYear))
            ->when($this->filterMarket, fn ($q) => $q->whereHas('shop', fn ($s) => $s->where('market_id', $this->filterMarket)));

        return Excel::download(new InsuranceExport($query), 'insurance-report-' . now()->format('Y-m-d') . '.xlsx');
    }

    // ── Print ─────────────────────────────────────────────────────────────────
    public function printReport(): void
    {
        $params = array_filter([
            'report' => $this->report,
            'market' => $this->filterMarket,
            'year'   => $this->filterYear,
            'from'   => $this->filterFrom,
            'to'     => $this->filterTo,
        ]);

        $this->dispatch('open-print', url: route('reports.print', $params));
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        $rs = $this->revenueStats;
        $bs = $this->billsStats;
        $ss = $this->shopsStats;
        $is = $this->insuranceStats;

        $revenueChart = [
            'labels' => $this->revenueByMonth->pluck('label')->values(),
            'data'   => $this->revenueByMonth->pluck('total')->values(),
        ];

        $billsPie = [
            'labels' => ['Paid', 'Unpaid', 'Partial', 'Overdue', 'Waived'],
            'data'   => [
                $bs['paid'], $bs['unpaid'], $bs['partial'], $bs['overdue'], $bs['waived'],
            ],
        ];

        $revenueMarketChart = [
            'labels' => $this->revenueByMarket->pluck('market')->values(),
            'data'   => $this->revenueByMarket->pluck('total')->values(),
        ];

        $shopsChart = [
            'labels'     => $this->shopsByMarket->pluck('market')->values(),
            'total'      => $this->shopsByMarket->pluck('total')->values(),
            'enumerated' => $this->shopsByMarket->pluck('enumerated')->values(),
        ];

        return view('livewire.admin.reports.index', compact(
            'rs', 'bs', 'ss', 'is',
            'revenueChart', 'billsPie', 'revenueMarketChart', 'shopsChart'
        ));
    }
}
