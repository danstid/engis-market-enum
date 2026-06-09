<div
    x-data="{
        toast: { show: false, type: 'success', message: '' },
        showToast(type, message) {
            this.toast = { show: true, type, message };
            setTimeout(() => this.toast.show = false, 4000);
        }
    }"
    x-on:notify.window="showToast($event.detail.type, $event.detail.message)"
    x-on:open-print.window="window.open($event.detail.url, '_blank')"
>
    @section('page-title', 'Reports')

    {{-- Toast --}}
    <div x-show="toast.show" x-cloak
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium min-w-[260px]"
        :class="toast.type === 'success' ? 'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/40 dark:border-green-700 dark:text-green-300' : 'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/40 dark:border-red-700 dark:text-red-300'">
        <svg x-show="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type !== 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false" class="opacity-60 hover:opacity-100"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>

    {{-- Report type tabs --}}
    <div class="flex flex-wrap gap-1 mb-5 bg-gray-100 dark:bg-gray-800 p-1 rounded-xl w-fit">
        @foreach([
            'revenue'   => ['label' => 'Revenue',   'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            'bills'     => ['label' => 'Bills',     'icon' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z'],
            'shops'     => ['label' => 'Shops',     'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
            'insurance' => ['label' => 'Insurance', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
        ] as $key => $t)
        <button wire:click="$set('report', '{{ $key }}')"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition-all
            {{ $report === $key ? 'bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $t['icon'] }}"/></svg>
            {{ $t['label'] }}
        </button>
        @endforeach
    </div>

    {{-- Shared filter bar --}}
    <div class="flex flex-wrap items-center gap-2 mb-5 p-4 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mr-1">Filters</span>

        <select wire:model.live="filterMarket" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
            <option value="">All Markets</option>
            @foreach($this->markets as $market)
            <option value="{{ $market->id }}">{{ $market->name }}</option>
            @endforeach
        </select>

        @if(in_array($report, ['bills', 'insurance', 'shops']))
        <select wire:model.live="filterYear" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
            <option value="">All Years</option>
            @foreach($this->years as $year)
            <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>
        @endif

        @if($report === 'revenue')
        <input type="date" wire:model.live="filterFrom" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5 px-3">
        <span class="text-gray-400 text-xs">to</span>
        <input type="date" wire:model.live="filterTo"   class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5 px-3">
        @endif

        @if($filterMarket || $filterYear || $filterFrom || $filterTo)
        <button wire:click="$set('filterMarket',''); $set('filterYear', '{{ date('Y') }}'); $set('filterFrom',''); $set('filterTo','')"
            class="text-xs text-red-500 hover:text-red-700 underline whitespace-nowrap">Clear</button>
        @endif

        <div class="ml-auto flex items-center gap-2">
            @if($report === 'revenue')
            <button wire:click="exportRevenue" wire:loading.attr="disabled" wire:target="exportRevenue"
                class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Revenue
            </button>
            @endif
            @if($report === 'bills')
            <button wire:click="exportBills" wire:loading.attr="disabled" wire:target="exportBills"
                class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Bills
            </button>
            @endif
            @if($report === 'shops')
            <button wire:click="exportShops" wire:loading.attr="disabled" wire:target="exportShops"
                class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Shops
            </button>
            @endif
            @if($report === 'insurance')
            <button wire:click="exportInsurance" wire:loading.attr="disabled" wire:target="exportInsurance"
                class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Insurance
            </button>
            @endif
            <button wire:click="printReport" wire:loading.attr="disabled" wire:target="printReport"
                class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-engis-700 dark:text-engis-300 bg-engis-50 dark:bg-engis-900/30 border border-engis-200 dark:border-engis-700 rounded-lg hover:bg-engis-100 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print
            </button>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    {{-- REVENUE REPORT                                                           --}}
    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    @if($report === 'revenue')

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-5">
        @foreach([
            ['label' => 'Total Revenue',   'value' => '₦' . number_format($rs['total_revenue'], 2),   'color' => 'text-engis-600 dark:text-engis-400'],
            ['label' => 'Total Payments',  'value' => number_format($rs['total_payments']),             'color' => 'text-gray-800 dark:text-gray-100'],
            ['label' => 'Online Revenue',  'value' => '₦' . number_format($rs['online_revenue'], 2),  'color' => 'text-blue-600 dark:text-blue-400'],
            ['label' => 'Offline Revenue', 'value' => '₦' . number_format($rs['offline_revenue'], 2), 'color' => 'text-green-600 dark:text-green-400'],
            ['label' => 'Avg Payment',     'value' => '₦' . number_format($rs['avg_payment'], 2),     'color' => 'text-purple-600 dark:text-purple-400'],
        ] as $card)
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4 shadow-sm">
            <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide mb-1">{{ $card['label'] }}</p>
            <p class="text-xl font-bold {{ $card['color'] }}">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
        {{-- Monthly trend line chart --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Monthly Revenue Trend</h3>
            @if($this->revenueByMonth->isNotEmpty())
            <div class="relative h-56">
                <canvas id="revenueMonthChart"></canvas>
            </div>
            @else
            <div class="h-56 flex items-center justify-center text-sm text-gray-400">No data for selected period.</div>
            @endif
        </div>
        {{-- Online vs Offline doughnut --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Online vs Offline</h3>
            <div class="relative h-56 flex items-center justify-center">
                <canvas id="revenueChannelChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Revenue by market bar chart --}}
    @if($this->revenueByMarket->isNotEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5 mb-5">
        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Revenue by Market</h3>
        <div class="relative h-56">
            <canvas id="revenueMarketChart"></canvas>
        </div>
    </div>
    @endif

    @include('livewire.admin.reports._table', [
        'title'   => 'Revenue by Market',
        'headers' => ['Market', 'Code', 'Payments', 'Total Revenue'],
        'rows'    => $this->revenueByMarket->map(fn($r) => [
            $r['market'],
            '<span class="font-mono text-xs">' . $r['code'] . '</span>',
            number_format($r['count']),
            '<span class="font-mono font-semibold">₦' . number_format($r['total'], 2) . '</span>',
        ]),
        'empty' => 'No revenue data for the selected filters.',
    ])
    @endif

    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    {{-- BILLS REPORT                                                              --}}
    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    @if($report === 'bills')

    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3 mb-5">
        @foreach([
            ['label' => 'Total',     'value' => number_format($bs['total']),   'color' => 'text-gray-800 dark:text-gray-100'],
            ['label' => 'Unpaid',    'value' => number_format($bs['unpaid']),  'color' => 'text-red-600 dark:text-red-400'],
            ['label' => 'Partial',   'value' => number_format($bs['partial']), 'color' => 'text-yellow-600 dark:text-yellow-400'],
            ['label' => 'Paid',      'value' => number_format($bs['paid']),    'color' => 'text-green-600 dark:text-green-400'],
            ['label' => 'Overdue',   'value' => number_format($bs['overdue']), 'color' => 'text-orange-600 dark:text-orange-400'],
            ['label' => 'Waived',    'value' => number_format($bs['waived']),  'color' => 'text-gray-500 dark:text-gray-400'],
            ['label' => 'Billed',    'value' => '₦' . number_format($bs['billed'] / 1000, 0) . 'K',    'color' => 'text-engis-600 dark:text-engis-400'],
            ['label' => 'Collected', 'value' => '₦' . number_format($bs['collected'] / 1000, 0) . 'K', 'color' => 'text-purple-600 dark:text-purple-400'],
        ] as $card)
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-3 shadow-sm">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide mb-1">{{ $card['label'] }}</p>
            <p class="text-lg font-bold {{ $card['color'] }}">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
        {{-- Bills status pie --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Bill Status Breakdown</h3>
            <div class="relative h-56 flex items-center justify-center">
                <canvas id="billsStatusChart"></canvas>
            </div>
        </div>
        {{-- Billed vs collected by market bar --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Billed vs Collected by Market</h3>
            @if($this->billsByMarket->isNotEmpty())
            <div class="relative h-56">
                <canvas id="billsMarketChart"></canvas>
            </div>
            @else
            <div class="h-56 flex items-center justify-center text-sm text-gray-400">No data.</div>
            @endif
        </div>
    </div>

    @if($bs['billed'] > 0)
    @php $collRate = round(($bs['collected'] / $bs['billed']) * 100, 1); @endphp
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4 mb-5 shadow-sm">
        <div class="flex justify-between text-sm mb-2">
            <span class="font-semibold text-gray-700 dark:text-gray-200">Collection Rate</span>
            <span class="font-bold text-engis-600 dark:text-engis-400">{{ $collRate }}%</span>
        </div>
        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">
            <div class="h-3 rounded-full transition-all duration-700 {{ $collRate >= 80 ? 'bg-green-500' : ($collRate >= 50 ? 'bg-yellow-500' : 'bg-red-500') }}"
                style="width: {{ min($collRate, 100) }}%"></div>
        </div>
        <div class="flex justify-between text-xs text-gray-400 mt-1">
            <span>₦{{ number_format($bs['collected'], 2) }} collected</span>
            <span>₦{{ number_format($bs['billed'] - $bs['collected'], 2) }} outstanding</span>
        </div>
    </div>
    @endif

    @include('livewire.admin.reports._table', [
        'title'   => 'Bills by Market',
        'headers' => ['Market', 'Code', 'Total', 'Paid', 'Outstanding', 'Billed', 'Collected', 'Rate'],
        'rows'    => $this->billsByMarket->map(fn($r) => [
            $r['market'],
            '<span class="font-mono text-xs">' . $r['code'] . '</span>',
            number_format($r['total']),
            '<span class="text-green-600 dark:text-green-400 font-semibold">' . number_format($r['paid']) . '</span>',
            '<span class="text-red-600 dark:text-red-400">' . number_format($r['outstanding']) . '</span>',
            '₦' . number_format($r['billed'], 0),
            '<span class="font-mono font-semibold">₦' . number_format($r['collected'], 0) . '</span>',
            '<span class="font-bold ' . ($r['collection_rate'] >= 80 ? 'text-green-600' : ($r['collection_rate'] >= 50 ? 'text-yellow-600' : 'text-red-600')) . '">' . $r['collection_rate'] . '%</span>',
        ]),
        'empty' => 'No bill data for the selected filters.',
    ])
    @endif

    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    {{-- SHOPS REPORT                                                              --}}
    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    @if($report === 'shops')

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-5">
        @foreach([
            ['label' => 'Total Shops',  'value' => number_format($ss['total']),      'color' => 'text-gray-800 dark:text-gray-100'],
            ['label' => 'Active',       'value' => number_format($ss['active']),     'color' => 'text-green-600 dark:text-green-400'],
            ['label' => 'Inactive',     'value' => number_format($ss['inactive']),   'color' => 'text-yellow-600 dark:text-yellow-400'],
            ['label' => 'Closed',       'value' => number_format($ss['closed']),     'color' => 'text-red-500 dark:text-red-400'],
            ['label' => 'Enumerated',   'value' => number_format($ss['enumerated']), 'color' => 'text-engis-600 dark:text-engis-400'],
        ] as $card)
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4 shadow-sm">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide mb-1">{{ $card['label'] }}</p>
            <p class="text-xl font-bold {{ $card['color'] }}">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
        {{-- Shop status doughnut --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Shop Status</h3>
            <div class="relative h-56 flex items-center justify-center">
                <canvas id="shopStatusChart"></canvas>
            </div>
        </div>
        {{-- Enumeration by market bar --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Enumeration Progress by Market</h3>
            @if($this->shopsByMarket->isNotEmpty())
            <div class="relative h-56">
                <canvas id="shopsMarketChart"></canvas>
            </div>
            @else
            <div class="h-56 flex items-center justify-center text-sm text-gray-400">No data.</div>
            @endif
        </div>
    </div>

    @if($ss['total'] > 0)
    @php $enumRate = round(($ss['enumerated'] / $ss['total']) * 100, 1); @endphp
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4 mb-5 shadow-sm">
        <div class="flex justify-between text-sm mb-2">
            <span class="font-semibold text-gray-700 dark:text-gray-200">Enumeration Coverage</span>
            <span class="font-bold text-engis-600 dark:text-engis-400">{{ $enumRate }}%</span>
        </div>
        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">
            <div class="h-3 rounded-full bg-engis-500 transition-all duration-700" style="width: {{ min($enumRate, 100) }}%"></div>
        </div>
        <p class="text-xs text-gray-400 mt-1">{{ number_format($ss['enumerated']) }} of {{ number_format($ss['total']) }} shops enumerated</p>
    </div>
    @endif

    @include('livewire.admin.reports._table', [
        'title'   => 'Shops by Market',
        'headers' => ['Market', 'Code', 'Total', 'Active', 'Enumerated', 'Coverage'],
        'rows'    => $this->shopsByMarket->map(fn($r) => [
            $r['market'],
            '<span class="font-mono text-xs">' . $r['code'] . '</span>',
            number_format($r['total']),
            '<span class="text-green-600 dark:text-green-400 font-semibold">' . number_format($r['active']) . '</span>',
            number_format($r['enumerated']),
            '<span class="font-bold ' . ($r['coverage'] >= 80 ? 'text-green-600' : ($r['coverage'] >= 50 ? 'text-yellow-600' : 'text-red-600')) . '">' . $r['coverage'] . '%</span>',
        ]),
        'empty' => 'No shop data for the selected filters.',
    ])
    @endif

    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    {{-- INSURANCE REPORT                                                          --}}
    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    @if($report === 'insurance')

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-5">
        @foreach([
            ['label' => 'Total Records', 'value' => number_format($is['total']),   'color' => 'text-gray-800 dark:text-gray-100'],
            ['label' => 'Active',        'value' => number_format($is['active']),  'color' => 'text-green-600 dark:text-green-400'],
            ['label' => 'Expired',       'value' => number_format($is['expired']), 'color' => 'text-red-500 dark:text-red-400'],
            ['label' => 'Pending',       'value' => number_format($is['pending']), 'color' => 'text-yellow-600 dark:text-yellow-400'],
            ['label' => 'Active Premium','value' => (function($v) {
                return $v >= 1_000_000_000 ? '₦' . number_format($v / 1_000_000_000, 1) . 'B'
                    : ($v >= 1_000_000 ? '₦' . number_format($v / 1_000_000, 1) . 'M'
                    : ($v >= 1_000     ? '₦' . number_format($v / 1_000, 1) . 'K'
                    : '₦' . number_format($v, 0)));
            })($is['total_premium']), 'color' => 'text-purple-600 dark:text-purple-400'],
        ] as $card)
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4 shadow-sm">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide mb-1">{{ $card['label'] }}</p>
            <p class="text-xl font-bold {{ $card['color'] }}">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
        {{-- Insurance status doughnut --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Policy Status</h3>
            <div class="relative h-56 flex items-center justify-center">
                <canvas id="insuranceStatusChart"></canvas>
            </div>
        </div>
        {{-- Premium by market bar --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Active Premium by Market</h3>
            @if($this->insuranceByMarket->isNotEmpty())
            <div class="relative h-56">
                <canvas id="insuranceMarketChart"></canvas>
            </div>
            @else
            <div class="h-56 flex items-center justify-center text-sm text-gray-400">No data.</div>
            @endif
        </div>
    </div>

    @include('livewire.admin.reports._table', [
        'title'   => 'Insurance by Market',
        'headers' => ['Market', 'Code', 'Total Policies', 'Active', 'Active Premium'],
        'rows'    => $this->insuranceByMarket->map(fn($r) => [
            $r['market'],
            '<span class="font-mono text-xs">' . $r['code'] . '</span>',
            number_format($r['total']),
            '<span class="text-green-600 dark:text-green-400 font-semibold">' . number_format($r['active']) . '</span>',
            '<span class="font-mono font-semibold">₦' . number_format($r['premium'], 2) . '</span>',
        ]),
        'empty' => 'No insurance data for the selected filters.',
    ])
    @endif

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    // ── helpers ────────────────────────────────────────────────────────────────
    const dark   = () => document.documentElement.classList.contains('dark');
    const grid   = () => dark() ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.07)';
    const text   = () => dark() ? '#9ca3af' : '#6b7280';
    const charts = {};

    function destroy(id) { charts[id]?.destroy(); delete charts[id]; }

    function bar(id, labels, datasets, opts = {}) {
        destroy(id);
        const el = document.getElementById(id);
        if (!el) return;
        charts[id] = new Chart(el, {
            type: 'bar',
            data: { labels, datasets },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { labels: { color: text(), font: { size: 11 } } } },
                scales: {
                    x: { ticks: { color: text(), font: { size: 11 } }, grid: { color: grid() } },
                    y: { ticks: { color: text(), font: { size: 11 }, callback: v => opts.money ? '₦' + Intl.NumberFormat('en').format(v) : v },
                         grid: { color: grid() } },
                },
                ...opts,
            },
        });
    }

    function line(id, labels, data) {
        destroy(id);
        const el = document.getElementById(id);
        if (!el) return;
        charts[id] = new Chart(el, {
            type: 'line',
            data: {
                labels,
                datasets: [{ label: 'Revenue (₦)', data, fill: true,
                    backgroundColor: 'rgba(0,102,204,0.10)',
                    borderColor: '#0066CC', borderWidth: 2,
                    pointBackgroundColor: '#0066CC', pointRadius: 3, tension: 0.4 }],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { labels: { color: text(), font: { size: 11 } } } },
                scales: {
                    x: { ticks: { color: text(), font: { size: 11 } }, grid: { color: grid() } },
                    y: { ticks: { color: text(), font: { size: 11 }, callback: v => '₦' + Intl.NumberFormat('en').format(v) },
                         grid: { color: grid() } },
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
                responsive: true, maintainAspectRatio: false, cutout: '65%',
                plugins: { legend: { position: 'bottom', labels: { color: text(), font: { size: 11 }, padding: 12 } } },
            },
        });
    }

    // ── render charts based on current report tab ──────────────────────────────
    function renderCharts() {
        const report = '{{ $report }}';

        if (report === 'revenue') {
            @if($this->revenueByMonth->isNotEmpty())
            line('revenueMonthChart',
                @json($revenueChart['labels']),
                @json($revenueChart['data'])
            );
            @endif

            doughnut('revenueChannelChart',
                ['Online', 'Offline'],
                [{{ $rs['online_revenue'] }}, {{ $rs['offline_revenue'] }}],
                ['#0066CC', '#16a34a']
            );

            @if($this->revenueByMarket->isNotEmpty())
            bar('revenueMarketChart',
                @json($revenueMarketChart['labels']),
                [{ label: 'Revenue (₦)', data: @json($revenueMarketChart['data']),
                   backgroundColor: '#0066CC', borderRadius: 4 }],
                { money: true }
            );
            @endif
        }

        if (report === 'bills') {
            doughnut('billsStatusChart',
                ['Paid', 'Unpaid', 'Partial', 'Overdue', 'Waived'],
                @json($billsPie['data']),
                ['#16a34a', '#dc2626', '#ca8a04', '#ea580c', '#9ca3af']
            );

            @if($this->billsByMarket->isNotEmpty())
            bar('billsMarketChart',
                @json($this->billsByMarket->pluck('market')->values()),
                [
                    { label: 'Billed (₦)',    data: @json($this->billsByMarket->pluck('billed')->values()),    backgroundColor: '#93c5fd', borderRadius: 4 },
                    { label: 'Collected (₦)', data: @json($this->billsByMarket->pluck('collected')->values()), backgroundColor: '#0066CC', borderRadius: 4 },
                ],
                { money: true }
            );
            @endif
        }

        if (report === 'shops') {
            doughnut('shopStatusChart',
                ['Active', 'Inactive', 'Closed'],
                [{{ $ss['active'] }}, {{ $ss['inactive'] }}, {{ $ss['closed'] }}],
                ['#16a34a', '#ca8a04', '#dc2626']
            );

            @if($this->shopsByMarket->isNotEmpty())
            bar('shopsMarketChart',
                @json($shopsChart['labels']),
                [
                    { label: 'Total',      data: @json($shopsChart['total']),      backgroundColor: '#93c5fd', borderRadius: 4 },
                    { label: 'Enumerated', data: @json($shopsChart['enumerated']), backgroundColor: '#0066CC', borderRadius: 4 },
                ]
            );
            @endif
        }

        if (report === 'insurance') {
            doughnut('insuranceStatusChart',
                ['Active', 'Expired', 'Pending', 'Cancelled'],
                [{{ $is['active'] }}, {{ $is['expired'] }}, {{ $is['pending'] }}, {{ $is['cancelled'] ?? 0 }}],
                ['#16a34a', '#dc2626', '#ca8a04', '#9ca3af']
            );

            @if($this->insuranceByMarket->isNotEmpty())
            bar('insuranceMarketChart',
                @json($this->insuranceByMarket->pluck('market')->values()),
                [{ label: 'Active Premium (₦)', data: @json($this->insuranceByMarket->pluck('premium')->values()),
                   backgroundColor: '#7c3aed', borderRadius: 4 }],
                { money: true }
            );
            @endif
        }
    }

    // run on initial load
    document.addEventListener('DOMContentLoaded', renderCharts);

    // re-render after every Livewire DOM update (filter changes, tab switches)
    document.addEventListener('livewire:navigated',  renderCharts);
    document.addEventListener('livewire:update',     () => setTimeout(renderCharts, 50));
})();
</script>
@endpush
