<?php

namespace App\Livewire\Admin;

use App\Models\Bill;
use App\Models\Enumerator;
use App\Models\InsuranceRecord;
use App\Models\Payment;
use App\Models\Shop;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    // ── Date range ─────────────────────────────────────────────────────────────
    #[Url] public string $preset    = 'this_year';
    public string $customFrom = '';
    public string $customTo   = '';

    // ── Lifecycle ──────────────────────────────────────────────────────────────
    public function mount(): void
    {
        $this->customFrom = now()->startOfYear()->format('Y-m-d');
        $this->customTo   = now()->format('Y-m-d');
    }

    public function updatedPreset(): void
    {
        if ($this->preset !== 'custom') {
            [$this->customFrom, $this->customTo] = $this->resolveDates();
        }
    }

    // ── Date helpers ───────────────────────────────────────────────────────────
    private function resolveDates(): array
    {
        return match ($this->preset) {
            'today'        => [now()->startOfDay()->format('Y-m-d'),   now()->format('Y-m-d')],
            'this_week'    => [now()->startOfWeek()->format('Y-m-d'),  now()->format('Y-m-d')],
            'this_month'   => [now()->startOfMonth()->format('Y-m-d'), now()->format('Y-m-d')],
            'this_quarter' => [now()->startOfQuarter()->format('Y-m-d'), now()->format('Y-m-d')],
            'this_year'    => [now()->startOfYear()->format('Y-m-d'),  now()->format('Y-m-d')],
            default        => [$this->customFrom, $this->customTo],
        };
    }

    private function from(): Carbon { return Carbon::parse($this->customFrom)->startOfDay(); }
    private function to(): Carbon   { return Carbon::parse($this->customTo)->endOfDay(); }

    // ── KPI Stats ──────────────────────────────────────────────────────────────
    #[Computed]
    public function kpis(): array
    {
        $from = $this->from();
        $to   = $this->to();
        $year = $from->year;

        // Revenue this period
        $revenue = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->sum('amount');

        // Revenue same period last year
        $lastFrom    = $from->copy()->subYear();
        $lastTo      = $to->copy()->subYear();
        $lastRevenue = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$lastFrom, $lastTo])
            ->sum('amount');

        $revenueChange = $lastRevenue > 0
            ? round((($revenue - $lastRevenue) / $lastRevenue) * 100, 1)
            : 0;

        // Outstanding bills
        $outstanding = Bill::whereIn('status', ['unpaid', 'partial', 'overdue'])->sum('total_amount');

        // Collection rate
        $totalBilled    = Bill::whereBetween('created_at', [$from, $to])->sum('total_amount');
        $totalCollected = Bill::whereBetween('created_at', [$from, $to])->sum('amount_paid');
        $collectionRate = $totalBilled > 0 ? round(($totalCollected / $totalBilled) * 100, 1) : 0;

        // Active shops
        $activeShops = Shop::active()->count();

        // Active enumerators
        $activeEnumerators = Enumerator::where('status', 'active')->count();

        // Insurance coverage rate
        $totalShops    = Shop::active()->count();
        $insuredShops  = InsuranceRecord::active()->distinct('shop_id')->count('shop_id');
        $insuranceRate = $totalShops > 0 ? round(($insuredShops / $totalShops) * 100, 1) : 0;

        return [
            [
                'label'   => 'Revenue This Period',
                'value'   => '₦' . number_format($revenue, 0),
                'change'  => ($revenueChange >= 0 ? '+' : '') . $revenueChange . '% vs last year',
                'trend'   => $revenueChange >= 0 ? 'up' : 'down',
                'color'   => 'engis',
            ],
            [
                'label'   => 'Outstanding Bills',
                'value'   => '₦' . number_format($outstanding, 0),
                'change'  => Bill::whereIn('status', ['unpaid', 'partial', 'overdue'])->count() . ' bills',
                'trend'   => 'down',
                'color'   => 'yellow',
            ],
            [
                'label'   => 'Collection Rate',
                'value'   => $collectionRate . '%',
                'change'  => '₦' . number_format($totalCollected, 0) . ' collected',
                'trend'   => $collectionRate >= 70 ? 'up' : 'down',
                'color'   => 'green',
            ],
            [
                'label'   => 'Active Shops',
                'value'   => number_format($activeShops),
                'change'  => Shop::whereBetween('created_at', [$from, $to])->count() . ' added this period',
                'trend'   => 'up',
                'color'   => 'blue',
            ],
            [
                'label'   => 'Active Enumerators',
                'value'   => number_format($activeEnumerators),
                'change'  => Enumerator::whereBetween('created_at', [$from, $to])->count() . ' joined this period',
                'trend'   => 'up',
                'color'   => 'purple',
            ],
            [
                'label'   => 'Insurance Coverage',
                'value'   => $insuranceRate . '%',
                'change'  => number_format($insuredShops) . ' of ' . number_format($totalShops) . ' shops',
                'trend'   => $insuranceRate >= 60 ? 'up' : 'down',
                'color'   => 'emerald',
            ],
        ];
    }

    // ── Chart data ─────────────────────────────────────────────────────────────
    #[Computed]
    public function monthlyRevenue(): array
    {
        $year = $this->from()->year;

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

        return ['labels' => $labels, 'data' => $data];
    }

    #[Computed]
    public function revenueByMarket(): array
    {
        $rows = Payment::where('payments.status', 'completed')
            ->whereBetween('payments.paid_at', [$this->from(), $this->to()])
            ->join('shops', 'payments.shop_id', '=', 'shops.id')
            ->join('markets', 'shops.market_id', '=', 'markets.id')
            ->selectRaw('markets.name as market, SUM(payments.amount) as total')
            ->groupBy('markets.id', 'markets.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return [
            'labels' => $rows->pluck('market')->toArray(),
            'data'   => $rows->pluck('total')->map(fn ($v) => (float) $v)->toArray(),
        ];
    }

    #[Computed]
    public function revenueByCategory(): array
    {
        $rows = Payment::where('payments.status', 'completed')
            ->whereBetween('payments.paid_at', [$this->from(), $this->to()])
            ->join('shops', 'payments.shop_id', '=', 'shops.id')
            ->join('shop_categories', 'shops.shop_category_id', '=', 'shop_categories.id')
            ->selectRaw('shop_categories.name as category, SUM(payments.amount) as total')
            ->groupBy('shop_categories.id', 'shop_categories.name')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $rows->pluck('category')->toArray(),
            'data'   => $rows->pluck('total')->map(fn ($v) => (float) $v)->toArray(),
        ];
    }

    #[Computed]
    public function paymentMethods(): array
    {
        $rows = Payment::where('payments.status', 'completed')
            ->whereBetween('payments.paid_at', [$this->from(), $this->to()])
            ->selectRaw('COALESCE(payments.payment_method, "unknown") as method, SUM(payments.amount) as total')
            ->groupBy('method')
            ->get();

        return [
            'labels' => $rows->pluck('method')->map(fn ($m) => ucfirst($m))->toArray(),
            'data'   => $rows->pluck('total')->map(fn ($v) => (float) $v)->toArray(),
        ];
    }

    #[Computed]
    public function billStatusBreakdown(): array
    {
        $rows = Bill::selectRaw('status, COUNT(*) as count')
            ->whereBetween('created_at', [$this->from(), $this->to()])
            ->groupBy('status')
            ->pluck('count', 'status');

        return [
            'paid'      => (int) ($rows['paid']      ?? 0),
            'unpaid'    => (int) ($rows['unpaid']     ?? 0),
            'partial'   => (int) ($rows['partial']    ?? 0),
            'overdue'   => (int) ($rows['overdue']    ?? 0),
            'waived'    => (int) ($rows['waived']     ?? 0),
            'cancelled' => (int) ($rows['cancelled']  ?? 0),
        ];
    }

    #[Computed]
    public function enumerationByMarket(): array
    {
        $rows = Shop::join('markets', 'shops.market_id', '=', 'markets.id')
            ->selectRaw('markets.name as market, COUNT(shops.id) as total')
            ->whereNull('shops.deleted_at')
            ->groupBy('markets.id', 'markets.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return [
            'labels' => $rows->pluck('market')->toArray(),
            'data'   => $rows->pluck('total')->map(fn ($v) => (int) $v)->toArray(),
        ];
    }

    // ── Heatmap data ───────────────────────────────────────────────────────────
    #[Computed]
    public function heatmapPoints(): array
    {
        // Returns [lat, lng, intensity] for Leaflet.heat
        $rows = DB::select(
            'SELECT ST_Y(geometry) as lat, ST_X(geometry) as lng, status
             FROM shops
             WHERE geometry IS NOT NULL AND deleted_at IS NULL
             LIMIT 2000'
        );

        return collect($rows)->map(fn ($r) => [
            (float) $r->lat,
            (float) $r->lng,
            $r->status === 'active' ? 1.0 : 0.4,
        ])->toArray();
    }

    // ── Activity feed ──────────────────────────────────────────────────────────
    #[Computed]
    public function recentPayments(): array
    {
        return Payment::with(['shop:id,shop_number,owner_name'])
            ->where('status', 'completed')
            ->latest('paid_at')
            ->limit(8)
            ->get()
            ->map(fn ($p) => [
                'shop'   => $p->shop?->shop_number ?? '—',
                'owner'  => $p->shop?->owner_name  ?? '—',
                'amount' => '₦' . number_format($p->amount, 0),
                'method' => ucfirst($p->payment_method ?? 'cash'),
                'ago'    => $p->paid_at?->diffForHumans() ?? '—',
            ])->toArray();
    }

    #[Computed]
    public function recentEnumerations(): array
    {
        return Shop::with(['enumerator:id,user_id', 'enumerator.user:id,name', 'market:id,name'])
            ->whereNotNull('enumeration_date')
            ->latest()
            ->limit(8)
            ->get()
            ->map(fn ($s) => [
                'shop'       => $s->shop_number,
                'owner'      => $s->owner_name,
                'enumerator' => $s->enumerator?->user?->name ?? '—',
                'market'     => $s->market?->name             ?? '—',
                'ago'        => $s->created_at?->diffForHumans() ?? '—',
            ])->toArray();
    }

    #[Computed]
    public function recentSms(): array
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('sms_logs')) {
            return [];
        }

        return DB::table('sms_logs')
            ->latest('created_at')
            ->limit(8)
            ->get()
            ->map(fn ($s) => [
                'recipient' => $s->recipient,
                'type'      => $s->event_type ?? 'notification',
                'status'    => $s->status,
                'ago'       => \Carbon\Carbon::parse($s->created_at)->diffForHumans(),
            ])->toArray();
    }

    // ── Render ─────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        // Push all chart data to JS after every render
        $this->dispatch('charts-data', [
            'monthlyRevenue'     => $this->monthlyRevenue,
            'revenueByMarket'    => $this->revenueByMarket,
            'revenueByCategory'  => $this->revenueByCategory,
            'paymentMethods'     => $this->paymentMethods,
            'enumerationByMarket'=> $this->enumerationByMarket,
            'billStatus'         => $this->billStatusBreakdown,
        ]);

        return view('livewire.admin.dashboard');
    }
}
