<div
    x-data="{}"
    x-on:charts-data.window="renderCharts($event.detail)"
>
    @section('page-title', 'Dashboard')

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- HERO HEADER                                                            --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="relative mb-6 rounded-2xl overflow-hidden bg-gradient-to-br from-engis-700 via-engis-600 to-engis-500 shadow-lg">
        {{-- Decorative circles --}}
        <div class="absolute -top-10 -right-10 w-56 h-56 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-14 -left-8 w-48 h-48 rounded-full bg-white/5"></div>
        <div class="absolute top-4 right-40 w-20 h-20 rounded-full bg-white/5"></div>

        <div class="relative px-6 py-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-engis-200 text-xs font-semibold uppercase tracking-widest mb-1">IMERMS · ENGIS Platform</p>
                <h1 class="text-white text-2xl font-bold">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ auth()->user()?->name ?? 'Admin' }} 👋</h1>
                <p class="text-engis-200 text-sm mt-1">{{ now()->format('l, d F Y') }} · Here\'s what\'s happening across your markets.</p>
            </div>

            {{-- Date range pills --}}
            <div class="flex flex-wrap gap-1.5 shrink-0">
                @foreach([
                    'today'        => 'Today',
                    'this_week'    => 'Week',
                    'this_month'   => 'Month',
                    'this_quarter' => 'Quarter',
                    'this_year'    => 'Year',
                    'custom'       => 'Custom',
                ] as $key => $label)
                <button wire:click="$set('preset', '{{ $key }}')"
                    class="px-3 py-1 text-xs font-semibold rounded-lg transition-all
                        {{ $preset === $key
                            ? 'bg-white text-engis-700 shadow'
                            : 'bg-white/10 text-white hover:bg-white/20 border border-white/20' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>
        </div>

        @if($preset === 'custom')
        <div class="relative px-6 pb-5 flex items-center gap-2">
            <input type="date" wire:model.live="customFrom"
                class="text-xs rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/50 focus:ring-white/30 focus:border-white/40 py-1.5 px-3">
            <span class="text-white/60 text-xs">→</span>
            <input type="date" wire:model.live="customTo"
                class="text-xs rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/50 focus:ring-white/30 focus:border-white/40 py-1.5 px-3">
        </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- KPI CARDS                                                              --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
        @php
            $icons = [
                'engis'   => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
                'yellow'  => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'green'   => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                'blue'    => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                'purple'  => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
                'emerald' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            ];
            $gradients = [
                'engis'   => 'from-engis-500 to-engis-600',
                'yellow'  => 'from-amber-400 to-amber-500',
                'green'   => 'from-green-400 to-green-600',
                'blue'    => 'from-blue-400 to-blue-600',
                'purple'  => 'from-purple-400 to-purple-600',
                'emerald' => 'from-emerald-400 to-emerald-600',
            ];
            $glows = [
                'engis'   => 'shadow-engis-200 dark:shadow-engis-900/50',
                'yellow'  => 'shadow-amber-200 dark:shadow-amber-900/50',
                'green'   => 'shadow-green-200 dark:shadow-green-900/50',
                'blue'    => 'shadow-blue-200 dark:shadow-blue-900/50',
                'purple'  => 'shadow-purple-200 dark:shadow-purple-900/50',
                'emerald' => 'shadow-emerald-200 dark:shadow-emerald-900/50',
            ];
        @endphp

        @foreach($this->kpis as $kpi)
        @php
            $g = $gradients[$kpi['color']] ?? $gradients['engis'];
            $glow = $glows[$kpi['color']] ?? '';
        @endphp
        <div class="group bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-5 shadow-sm hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 overflow-hidden relative">
            {{-- Accent bar top --}}
            <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r {{ $g }}"></div>

            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $g }} flex items-center justify-center shadow-md {{ $glow }}">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$kpi['color']] ?? $icons['engis'] }}"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-0.5 text-xs font-semibold px-1.5 py-0.5 rounded-full
                    {{ $kpi['trend'] === 'up'
                        ? 'bg-green-50 text-green-600 dark:bg-green-900/30 dark:text-green-400'
                        : 'bg-red-50 text-red-500 dark:bg-red-900/30 dark:text-red-400' }}">
                    @if($kpi['trend'] === 'up')
                        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                    @else
                        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    @endif
                </span>
            </div>

            <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wide mb-1">{{ $kpi['label'] }}</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white leading-tight truncate">{{ $kpi['value'] }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1 truncate">{{ $kpi['change'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- CHARTS ROW 1 — Monthly Revenue + Bill Status                          --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">

        {{-- Monthly Revenue (line) --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 dark:text-gray-100">Monthly Revenue</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $this->from()->year }} full year</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-engis-50 dark:bg-engis-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                </div>
            </div>
            <div class="relative h-52">
                <canvas id="monthlyRevenueChart"></canvas>
            </div>
        </div>

        {{-- Bill Status Breakdown (doughnut) --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 dark:text-gray-100">Bill Status</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Current period</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                </div>
            </div>
            <div class="relative h-36 flex items-center justify-center">
                <canvas id="billStatusChart"></canvas>
            </div>
            {{-- Legend --}}
            <div class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1.5">
                @foreach([
                    ['key' => 'paid',    'label' => 'Paid',    'dot' => 'bg-green-500'],
                    ['key' => 'unpaid',  'label' => 'Unpaid',  'dot' => 'bg-red-500'],
                    ['key' => 'partial', 'label' => 'Partial', 'dot' => 'bg-blue-500'],
                    ['key' => 'overdue', 'label' => 'Overdue', 'dot' => 'bg-orange-500'],
                    ['key' => 'waived',  'label' => 'Waived',  'dot' => 'bg-purple-400'],
                ] as $item)
                <div class="flex items-center gap-1.5">
                    <div class="w-2 h-2 rounded-full {{ $item['dot'] }} shrink-0"></div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $item['label'] }}</span>
                    <span class="text-xs font-semibold text-gray-700 dark:text-gray-200 ml-auto">{{ number_format($this->billStatusBreakdown[$item['key']] ?? 0) }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- CHARTS ROW 2 — Revenue by Market + Payment Methods + Enumeration      --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">

        {{-- Revenue by Market --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 dark:text-gray-100">Revenue by Market</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Top 10 markets this period</p>
                </div>
                <a href="{{ route('admin.reports') }}?report=revenue" class="text-xs text-engis-500 hover:text-engis-700 font-medium">Full report →</a>
            </div>
            <div class="relative h-48">
                <canvas id="revenueByMarketChart"></canvas>
            </div>
        </div>

        {{-- Payment Methods --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 dark:text-gray-100">Payment Methods</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Channel split</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-purple-50 dark:bg-purple-900/30 flex items-center justify-center">
                    <svg class="w-4 h-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
            </div>
            <div class="relative h-52 flex items-center justify-center">
                <canvas id="paymentMethodsChart"></canvas>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- ACTIVITY FEEDS                                                         --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">

        {{-- Recent Payments --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-green-500"></div>
                    <h2 class="text-sm font-bold text-gray-800 dark:text-gray-100">Recent Payments</h2>
                </div>
                <a href="{{ route('admin.payments') }}" class="text-xs text-engis-500 hover:text-engis-700 font-medium">View all →</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse($this->recentPayments as $p)
                <div class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $p['owner'] }}</p>
                        <p class="text-xs text-gray-400">{{ $p['shop'] }} · <span class="capitalize">{{ $p['method'] }}</span></p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $p['amount'] }}</p>
                        <p class="text-xs text-gray-400">{{ $p['ago'] }}</p>
                    </div>
                </div>
                @empty
                <div class="px-5 py-10 text-center">
                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-200 dark:text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <p class="text-sm text-gray-400">No payments yet</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Enumerations --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-engis-500"></div>
                    <h2 class="text-sm font-bold text-gray-800 dark:text-gray-100">Recent Enumerations</h2>
                </div>
                <a href="{{ route('admin.shops') }}" class="text-xs text-engis-500 hover:text-engis-700 font-medium">View all →</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse($this->recentEnumerations as $s)
                <div class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-engis-400 to-engis-600 flex items-center justify-center shrink-0 shadow-sm text-white text-xs font-bold">
                        {{ strtoupper(substr($s['owner'], 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $s['owner'] }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $s['shop'] }} · {{ $s['market'] }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $s['enumerator'] }}</p>
                        <p class="text-xs text-gray-400">{{ $s['ago'] }}</p>
                    </div>
                </div>
                @empty
                <div class="px-5 py-10 text-center">
                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-200 dark:text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <p class="text-sm text-gray-400">No enumerations yet</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- QUICK LINKS                                                            --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach([
            ['route' => 'admin.bills',    'label' => 'Manage Bills',    'sub' => 'View & generate',   'color' => 'from-amber-400 to-amber-600',   'icon' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z'],
            ['route' => 'admin.payments', 'label' => 'Collect Payment', 'sub' => 'Record & receipts', 'color' => 'from-green-400 to-green-600',   'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
            ['route' => 'admin.shops',    'label' => 'Shop Registry',   'sub' => 'Browse & edit',     'color' => 'from-blue-400 to-blue-600',     'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
            ['route' => 'admin.reports',  'label' => 'Reports',         'sub' => 'Export & print',    'color' => 'from-purple-400 to-purple-600', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ] as $link)
        <a href="{{ route($link['route']) }}"
            class="group flex items-center gap-3 p-4 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition-all duration-200 hover:-translate-y-0.5">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $link['color'] }} flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-bold text-gray-800 dark:text-gray-100 truncate">{{ $link['label'] }}</p>
                <p class="text-xs text-gray-400 truncate">{{ $link['sub'] }}</p>
            </div>
        </a>
        @endforeach
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    const dark  = () => document.documentElement.classList.contains('dark');
    const grid  = () => dark() ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
    const muted = () => dark() ? '#6b7280' : '#9ca3af';
    const charts = {};

    function destroy(id) { charts[id]?.destroy(); delete charts[id]; }

    function money(v) { return '₦' + Intl.NumberFormat('en').format(Math.round(v)); }

    function line(id, labels, data) {
        destroy(id);
        const el = document.getElementById(id);
        if (!el) return;
        const grad = el.getContext('2d').createLinearGradient(0, 0, 0, 200);
        grad.addColorStop(0, 'rgba(0,102,204,0.18)');
        grad.addColorStop(1, 'rgba(0,102,204,0)');
        charts[id] = new Chart(el, {
            type: 'line',
            data: { labels, datasets: [{ label: 'Revenue', data, fill: true,
                backgroundColor: grad, borderColor: '#0066CC', borderWidth: 2.5,
                pointBackgroundColor: '#0066CC', pointRadius: 3, pointHoverRadius: 5,
                tension: 0.4 }] },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: muted(), font: { size: 11 } }, grid: { color: grid() } },
                    y: { ticks: { color: muted(), font: { size: 11 }, callback: money }, grid: { color: grid() } },
                },
            },
        });
    }

    function bar(id, labels, data, color) {
        destroy(id);
        const el = document.getElementById(id);
        if (!el) return;
        charts[id] = new Chart(el, {
            type: 'bar',
            data: { labels, datasets: [{ label: 'Revenue', data,
                backgroundColor: color + 'cc', borderRadius: 5, borderSkipped: false }] },
            options: {
                responsive: true, maintainAspectRatio: false, indexAxis: labels.length > 5 ? 'y' : 'x',
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: muted(), font: { size: 10 } }, grid: { color: grid() } },
                    y: { ticks: { color: muted(), font: { size: 10 }, callback: v => typeof v === 'number' ? money(v) : v }, grid: { color: grid() } },
                },
            },
        });
    }

    function doughnut(id, labels, data, colors) {
        destroy(id);
        const el = document.getElementById(id);
        if (!el) return;
        charts[id] = new Chart(el, {
            type: 'doughnut',
            data: { labels, datasets: [{ data, backgroundColor: colors, borderWidth: 2,
                borderColor: dark() ? '#1f2937' : '#fff' }] },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '72%',
                plugins: { legend: { display: false } },
            },
        });
    }

    window.renderCharts = function (d) {
        line('monthlyRevenueChart', d.monthlyRevenue.labels, d.monthlyRevenue.data);

        doughnut('billStatusChart',
            ['Paid', 'Unpaid', 'Partial', 'Overdue', 'Waived', 'Cancelled'],
            [d.billStatus.paid, d.billStatus.unpaid, d.billStatus.partial, d.billStatus.overdue, d.billStatus.waived, d.billStatus.cancelled],
            ['#22c55e', '#ef4444', '#3b82f6', '#f97316', '#a855f7', '#9ca3af']
        );

        bar('revenueByMarketChart', d.revenueByMarket.labels, d.revenueByMarket.data, '#0066CC');

        doughnut('paymentMethodsChart',
            d.paymentMethods.labels,
            d.paymentMethods.data,
            ['#0066CC', '#22c55e', '#f97316', '#a855f7', '#6b7280']
        );
    };

    document.addEventListener('DOMContentLoaded', () => {
        // charts-data event fires after render, but re-listen on navigated too
    });
    document.addEventListener('livewire:navigated', () => {});
})();
</script>
@endpush
