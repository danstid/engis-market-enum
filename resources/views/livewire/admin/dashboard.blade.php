<div>
    @section('page-title', 'Dashboard')

    {{-- ── Date range filter ──────────────────────────────────────────────────── --}}
    <div class="flex flex-wrap items-center gap-2 mb-6">
        @foreach([
            'today'        => 'Today',
            'this_week'    => 'This Week',
            'this_month'   => 'This Month',
            'this_quarter' => 'This Quarter',
            'this_year'    => 'This Year',
            'custom'       => 'Custom',
        ] as $key => $label)
        <button wire:click="$set('preset', '{{ $key }}')"
            class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors
                {{ $preset === $key
                    ? 'bg-engis-600 text-white'
                    : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:border-engis-400' }}">
            {{ $label }}
        </button>
        @endforeach

        @if($preset === 'custom')
        <input type="date" wire:model.live="customFrom"
            class="text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
        <span class="text-xs text-gray-400">to</span>
        <input type="date" wire:model.live="customTo"
            class="text-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
        @endif
    </div>

    {{-- ── KPI Stat cards ──────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
        @foreach($this->kpis as $kpi)
        @php
            $colors = [
                'engis'   => ['bg' => 'bg-engis-500',   'light' => 'bg-engis-50 dark:bg-engis-900/30'],
                'yellow'  => ['bg' => 'bg-amber-500',   'light' => 'bg-amber-50 dark:bg-amber-900/20'],
                'green'   => ['bg' => 'bg-green-500',   'light' => 'bg-green-50 dark:bg-green-900/20'],
                'blue'    => ['bg' => 'bg-blue-500',    'light' => 'bg-blue-50 dark:bg-blue-900/20'],
                'purple'  => ['bg' => 'bg-purple-500',  'light' => 'bg-purple-50 dark:bg-purple-900/20'],
                'emerald' => ['bg' => 'bg-emerald-500', 'light' => 'bg-emerald-50 dark:bg-emerald-900/20'],
            ];
            $c = $colors[$kpi['color']] ?? $colors['engis'];
        @endphp
        <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl {{ $c['bg'] }} flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    @if($kpi['color'] === 'engis')
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    @elseif($kpi['color'] === 'yellow')
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    @elseif($kpi['color'] === 'green')
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    @elseif($kpi['color'] === 'blue')
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    @elseif($kpi['color'] === 'purple')
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    @else
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    @endif
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ $kpi['label'] }}</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-0.5 truncate">{{ $kpi['value'] }}</p>
                <p class="text-xs mt-1 {{ $kpi['trend'] === 'up' ? 'text-green-600 dark:text-green-400' : 'text-red-500 dark:text-red-400' }}">
                    {{ $kpi['trend'] === 'up' ? '↑' : '↓' }} {{ $kpi['change'] }}
                </p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── Two-column activity feed ─────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">

        {{-- Recent Payments --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">Recent Payments</h2>
                <a href="{{ route('admin.payments') }}" class="text-xs text-engis-500 hover:underline">View all</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse($this->recentPayments as $p)
                <div class="flex items-center gap-3 px-5 py-3">
                    <div class="w-8 h-8 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100 truncate">{{ $p['owner'] }}</p>
                        <p class="text-xs text-gray-400">{{ $p['shop'] }} · {{ $p['method'] }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $p['amount'] }}</p>
                        <p class="text-xs text-gray-400">{{ $p['ago'] }}</p>
                    </div>
                </div>
                @empty
                <p class="px-5 py-8 text-sm text-center text-gray-400">No payments yet</p>
                @endforelse
            </div>
        </div>

        {{-- Recent Enumerations --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">Recent Enumerations</h2>
                <a href="{{ route('admin.shops') }}" class="text-xs text-engis-500 hover:underline">View all</a>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse($this->recentEnumerations as $s)
                <div class="flex items-center gap-3 px-5 py-3">
                    <div class="w-8 h-8 rounded-full bg-engis-100 dark:bg-engis-900/40 flex items-center justify-center shrink-0 text-engis-700 dark:text-engis-300 text-xs font-bold">
                        {{ strtoupper(substr($s['owner'], 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100 truncate">{{ $s['owner'] }}</p>
                        <p class="text-xs text-gray-400">{{ $s['shop'] }} · {{ $s['market'] }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-xs text-gray-400">by {{ $s['enumerator'] }}</p>
                        <p class="text-xs text-gray-400">{{ $s['ago'] }}</p>
                    </div>
                </div>
                @empty
                <p class="px-5 py-8 text-sm text-center text-gray-400">No enumerations yet</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ── Bill status breakdown ────────────────────────────────────────────────── --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
        <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100 mb-4">Bill Status Breakdown</h2>
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
            @foreach([
                ['key' => 'paid',      'label' => 'Paid',      'color' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'],
                ['key' => 'unpaid',    'label' => 'Unpaid',    'color' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400'],
                ['key' => 'partial',   'label' => 'Partial',   'color' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'],
                ['key' => 'overdue',   'label' => 'Overdue',   'color' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400'],
                ['key' => 'waived',    'label' => 'Waived',    'color' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400'],
                ['key' => 'cancelled', 'label' => 'Cancelled', 'color' => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400'],
            ] as $item)
            <div class="text-center p-3 rounded-xl {{ $item['color'] }}">
                <p class="text-2xl font-bold">{{ number_format($this->billStatusBreakdown[$item['key']] ?? 0) }}</p>
                <p class="text-xs font-medium mt-0.5">{{ $item['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

</div>
