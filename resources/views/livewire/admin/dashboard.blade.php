<div x-on:charts-data.window="renderCharts($event.detail)">
    @section('page-title', 'Dashboard')

    <div class="space-y-6">

        {{-- ── Overview header ───────────────────────────────────────────────── --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Overview</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Summary of market management data across all markets</p>
            </div>
            <div class="flex items-center gap-3">
                @foreach([
                    'today'        => 'Today',
                    'this_week'    => 'This Week',
                    'this_month'   => 'This Month',
                    'this_year'    => 'This Year',
                    'custom'       => 'Custom',
                ] as $key => $label)
                <button wire:click="$set('preset', '{{ $key }}')"
                    class="px-3 py-2 rounded-lg text-sm font-medium border transition-colors
                        {{ $preset === $key
                            ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900 border-transparent'
                            : 'bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                    {{ $label }}
                </button>
                @endforeach

                @if($preset === 'custom')
                <input type="date" wire:model.live="customFrom"
                    class="text-sm rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
                <span class="text-xs text-gray-400">to</span>
                <input type="date" wire:model.live="customTo"
                    class="text-sm rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
                @endif
            </div>
        </div>

        {{-- ── Top 3 KPI cards ────────────────────────────────────────────────── --}}
        @php
            $kpi0 = $this->kpis[0] ?? null; // Revenue
            $kpi1 = $this->kpis[3] ?? null; // Active Shops
            $kpi2 = $this->kpis[2] ?? null; // Collection Rate
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            {{-- Primary: Revenue (dark green card) --}}
            @if($kpi0)
            <div class="bg-engis-900 dark:bg-engis-950 rounded-2xl p-6 text-white shadow-md flex flex-col justify-between relative overflow-hidden">
                <div class="absolute -top-8 -right-8 w-32 h-32 bg-white opacity-5 rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-5 rounded-full"></div>

                <div class="flex items-start justify-between relative z-10">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 p-2.5 rounded-xl">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white/90 font-semibold text-sm">{{ $kpi0['label'] }}</h3>
                            <p class="text-white/60 text-xs mt-0.5">Collection overview</p>
                        </div>
                    </div>
                    <span class="bg-white/20 text-white text-xs font-semibold px-2 py-1 rounded-lg flex items-center gap-1">
                        {{ $kpi0['trend'] === 'up' ? '↑' : '↓' }} {{ $kpi0['change'] }}
                    </span>
                </div>

                <div class="mt-6 relative z-10">
                    <p class="text-3xl font-bold tracking-tight">{{ $kpi0['value'] }}</p>
                </div>

                <div class="mt-6 pt-4 border-t border-white/20 flex justify-between items-center relative z-10">
                    <a href="{{ route('admin.payments') }}" class="text-sm text-white/90 font-medium hover:text-white transition-colors">See details</a>
                    <svg class="w-4 h-4 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </div>
            </div>
            @endif

            {{-- Secondary: Active Shops --}}
            @if($kpi1)
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-gray-100 dark:bg-gray-700 p-2.5 rounded-xl">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-gray-900 dark:text-gray-100 font-semibold text-sm">{{ $kpi1['label'] }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">Total registered units</p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold px-2 py-1 rounded-lg flex items-center gap-1
                        {{ $kpi1['trend'] === 'up' ? 'bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400' }}">
                        {{ $kpi1['trend'] === 'up' ? '↑' : '↓' }}
                    </span>
                </div>
                <div class="mt-6">
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $kpi1['value'] }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $kpi1['change'] }}</p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <a href="{{ route('admin.shops') }}" class="text-sm text-gray-600 dark:text-gray-400 font-medium hover:text-gray-900 dark:hover:text-white transition-colors">View registry</a>
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </div>
            </div>
            @endif

            {{-- Secondary: Collection Rate --}}
            @if($kpi2)
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-gray-100 dark:bg-gray-700 p-2.5 rounded-xl">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-gray-900 dark:text-gray-100 font-semibold text-sm">{{ $kpi2['label'] }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-xs mt-0.5">Target vs actual</p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold px-2 py-1 rounded-lg flex items-center gap-1
                        {{ $kpi2['trend'] === 'up' ? 'bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400' }}">
                        {{ $kpi2['trend'] === 'up' ? '↑' : '↓' }}
                    </span>
                </div>
                <div class="mt-6">
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $kpi2['value'] }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $kpi2['change'] }}</p>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <a href="{{ route('admin.reports') }}" class="text-sm text-gray-600 dark:text-gray-400 font-medium hover:text-gray-900 dark:hover:text-white transition-colors">Analyse performance</a>
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </div>
            </div>
            @endif

        </div>

        {{-- ── Charts & Progress ──────────────────────────────────────────────── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Market Progress list --}}
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Market Progress</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Enumeration by market</p>
                    </div>
                    <a href="{{ route('admin.shops') }}" class="text-sm font-medium text-engis-600 dark:text-engis-400 hover:underline">View All</a>
                </div>
                <div class="space-y-5 flex-1">
                    @forelse($this->enumerationByMarket['labels'] as $i => $market)
                    @php
                        $total = $this->enumerationByMarket['data'][$i] ?? 0;
                        $maxVal = max($this->enumerationByMarket['data']) ?: 1;
                        $pct = round(($total / $maxVal) * 100);
                        $isTop = $i === 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <div class="p-1.5 rounded-full {{ $isTop ? 'bg-engis-100 dark:bg-engis-900/40' : 'bg-gray-100 dark:bg-gray-700' }}">
                                    <svg class="w-3 h-3 {{ $isTop ? 'text-engis-600 dark:text-engis-400' : 'text-gray-500 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <span class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate max-w-[120px]">{{ $market }}</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900 dark:text-white">{{ number_format($total) }}</span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 h-1.5 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $isTop ? 'bg-engis-600' : 'bg-gray-400 dark:bg-gray-500' }}"
                                style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 text-center py-8">No market data yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Revenue Flow bar chart --}}
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700 shadow-sm lg:col-span-2 flex flex-col">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between mb-6 gap-3">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Revenue Flow</h3>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $this->kpis[0]['value'] ?? '—' }}</p>
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-700 p-1 rounded-lg flex items-center self-start">
                        <span class="bg-white dark:bg-gray-600 shadow-sm text-gray-900 dark:text-white text-xs font-semibold px-3 py-1.5 rounded-md">Monthly</span>
                        <span class="text-gray-500 dark:text-gray-400 text-xs font-medium px-3 py-1.5">Yearly</span>
                    </div>
                </div>
                <div class="relative flex-1 min-h-[200px]">
                    <canvas id="monthlyRevenueChart"></canvas>
                </div>
            </div>

        </div>

        {{-- ── Recent Field Activity table ────────────────────────────────────── --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Recent Field Activity</h3>
                <div class="flex items-center gap-2">
                    <div class="relative">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" placeholder="Search activity..." class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg pl-9 pr-4 py-2 text-sm w-52 focus:outline-none focus:ring-2 focus:ring-engis-500/20 focus:border-engis-500 dark:text-gray-100 dark:placeholder-gray-400 transition-all">
                    </div>
                    <a href="{{ route('admin.shops') }}"
                        class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-200 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        View All
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <th class="px-5 py-3">Shop / Owner</th>
                            <th class="px-5 py-3">Shop #</th>
                            <th class="px-5 py-3">Market</th>
                            <th class="px-5 py-3">Enumerator</th>
                            <th class="px-5 py-3">When</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($this->recentEnumerations as $s)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors group">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-engis-50 dark:bg-engis-900/40 flex items-center justify-center text-engis-700 dark:text-engis-300 text-xs font-bold shrink-0">
                                        {{ strtoupper(substr($s['owner'], 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $s['owner'] }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $s['shop'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-gray-600 dark:text-gray-300 font-mono">{{ $s['shop'] }}</td>
                            <td class="px-5 py-3.5 text-sm text-gray-700 dark:text-gray-200">{{ $s['market'] }}</td>
                            <td class="px-5 py-3.5 text-sm text-gray-700 dark:text-gray-200">{{ $s['enumerator'] }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-green-50 text-green-700 border border-green-100 dark:bg-green-900/30 dark:text-green-400 dark:border-green-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    {{ $s['ago'] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-gray-400 dark:text-gray-500">No recent field activity.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer with recent payments strip --}}
            <div class="border-t border-gray-100 dark:border-gray-700 px-5 py-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Recent Payments</h4>
                    <a href="{{ route('admin.payments') }}" class="text-xs text-engis-600 dark:text-engis-400 hover:underline font-medium">View all</a>
                </div>
                <div class="space-y-2">
                    @forelse($this->recentPayments as $p)
                    <div class="flex items-center gap-3 py-1.5">
                        <div class="w-7 h-7 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-sm text-gray-700 dark:text-gray-200 flex-1 truncate">{{ $p['owner'] }} <span class="text-gray-400">· {{ $p['shop'] }}</span></p>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white shrink-0">{{ $p['amount'] }}</span>
                        <span class="text-xs text-gray-400 shrink-0 hidden sm:block">{{ $p['ago'] }}</span>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 text-center py-3">No recent payments.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    const dark  = () => document.documentElement.classList.contains('dark');
    const grid  = () => dark() ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
    const muted = () => dark() ? '#6b7280' : '#94a3b8';
    const charts = {};

    function destroy(id) { charts[id]?.destroy(); delete charts[id]; }
    function money(v) { return '₦' + Intl.NumberFormat('en').format(Math.round(v)); }

    function renderBar(id, labels, data) {
        destroy(id);
        const el = document.getElementById(id);
        if (!el) return;
        charts[id] = new Chart(el, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Revenue',
                    data,
                    backgroundColor: data.map((v, i) => {
                        const max = Math.max(...data);
                        return v === max ? '#0066CC' : (dark() ? '#374151' : '#e2e8f0');
                    }),
                    borderRadius: 4,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: muted(), font: { size: 11 } }, grid: { display: false } },
                    y: { ticks: { color: muted(), font: { size: 11 }, callback: money }, grid: { color: grid() } },
                },
            },
        });
    }

    window.renderCharts = function (d) {
        window._lastChartsData = d;
        renderBar('monthlyRevenueChart', d.monthlyRevenue.labels, d.monthlyRevenue.data);
    };

    document.addEventListener('livewire:update', () => setTimeout(() => {
        if (window._lastChartsData) renderCharts(window._lastChartsData);
    }, 50));
})();
</script>
@endpush
