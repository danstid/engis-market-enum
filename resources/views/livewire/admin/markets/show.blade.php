<div
    x-data="{
        toast: { show: false, type: 'success', message: '' },
        showToast(type, message) {
            this.toast = { show: true, type, message };
            setTimeout(() => this.toast.show = false, 4000);
        }
    }"
    x-on:notify.window="showToast($event.detail.type, $event.detail.message)"
>
    @section('page-title', 'Market Detail')

    {{-- Toast --}}
    <div
        x-show="toast.show"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium min-w-[260px]"
        :class="{
            'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/40 dark:border-green-700 dark:text-green-300': toast.type === 'success',
            'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/40 dark:border-red-700 dark:text-red-300': toast.type === 'error',
            'bg-yellow-50 border-yellow-200 text-yellow-800 dark:bg-yellow-900/40 dark:border-yellow-700 dark:text-yellow-300': toast.type === 'warning',
            'bg-blue-50 border-blue-200 text-blue-800 dark:bg-blue-900/40 dark:border-blue-700 dark:text-blue-300': toast.type === 'info',
        }"
    >
        <svg x-show="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type === 'error'"   class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        <svg x-show="toast.type === 'warning'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        <svg x-show="toast.type === 'info'"    class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false" class="ml-2 opacity-60 hover:opacity-100">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    {{-- End Toast --}}

    {{-- Header --}}
    <div class="mb-6">

        {{-- Back link --}}
        <a href="{{ route('admin.markets') }}"
           class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-engis-600 dark:hover:text-engis-400 transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            All Markets
        </a>

        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-engis-100 dark:bg-engis-900/40 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-engis-600 dark:text-engis-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $market->name }}</h1>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-gray-100 dark:bg-gray-700 text-xs font-mono font-semibold text-gray-600 dark:text-gray-300">{{ $market->code }}</span>
                        @php
                            $statusBadge = match($market->status) {
                                'active'              => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                'inactive'            => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                                'pending_enumeration' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                default               => 'bg-gray-100 text-gray-500',
                            };
                            $statusLabel = match($market->status) {
                                'active'              => 'Active',
                                'inactive'            => 'Inactive',
                                'pending_enumeration' => 'Pending Enumeration',
                                default               => ucfirst($market->status),
                            };
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusBadge }}">{{ $statusLabel }}</span>
                        @if($market->is_verified)
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-engis-100 text-engis-700 dark:bg-engis-900/40 dark:text-engis-300">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Verified
                        </span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1.5 text-sm text-gray-500 dark:text-gray-400">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $market->lga }}
                        </span>
                        @if($market->zone)
                        <span class="text-gray-300 dark:text-gray-600">·</span>
                        <span>{{ $market->zone }}</span>
                        @endif
                        <span class="text-gray-300 dark:text-gray-600">·</span>
                        <span>Added {{ $market->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if($market->status === 'pending_enumeration')
                <button wire:click="verifyMarket"
                    wire:confirm="Mark this market as verified and active?"
                    class="flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Verify
                </button>
                @endif
                <a href="{{ route('admin.markets') }}"
                   class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Market
                </a>
                <a href="{{ route('admin.verification-queue') }}?market={{ $market->id }}"
                   class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Verification Queue
                </a>
            </div>

        </div>
    </div>
    {{-- End Header --}}

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-engis-50 dark:bg-engis-900/30">
                <svg class="w-6 h-6 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Lines</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($market->lines()->count()) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gray-100 dark:bg-gray-700">
                <svg class="w-6 h-6 text-gray-500 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Estimated</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($market->estimated_stall_count) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-blue-50 dark:bg-blue-900/30">
                <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Enumerated</p>
                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($market->enumerated_stall_count) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-50 dark:bg-green-900/30">
                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Approved</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($this->progress['stalls_approved']) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-yellow-50 dark:bg-yellow-900/30">
                <svg class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Pending</p>
                <p class="text-xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($this->progress['stalls_pending']) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-purple-50 dark:bg-purple-900/30">
                <svg class="w-6 h-6 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div class="min-w-0 w-full">
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Complete</p>
                <p class="text-xl font-bold text-purple-600 dark:text-purple-400">{{ $this->progress['completion_percentage'] }}%</p>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1 mt-1">
                    <div class="h-1 rounded-full bg-purple-500" style="width: {{ min($this->progress['completion_percentage'], 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Stats Row --}}

    {{-- Tab Bar --}}
    <div class="flex items-center gap-1 bg-gray-100 dark:bg-gray-800 rounded-xl p-1 mb-6 overflow-x-auto">
        @php
            $tabs = [
                ['key' => 'overview', 'label' => 'Overview',  'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['key' => 'lines',    'label' => 'Lines',     'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16'],
                ['key' => 'stalls',   'label' => 'Stalls',    'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['key' => 'progress', 'label' => 'Progress',  'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['key' => 'audit',    'label' => 'Audit Log', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
            ];
        @endphp
        @foreach($tabs as $t)
        <button wire:click="$set('tab', '{{ $t['key'] }}')"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition-all duration-150
                {{ $tab === $t['key'] ? 'bg-white dark:bg-gray-700 text-engis-600 dark:text-engis-400 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $t['icon'] }}"/></svg>
            {{ $t['label'] }}
            @if($t['key'] === 'lines')
            <span class="ml-0.5 px-1.5 py-0.5 rounded-full text-xs font-semibold {{ $tab === 'lines' ? 'bg-engis-100 text-engis-700 dark:bg-engis-900/40 dark:text-engis-300' : 'bg-gray-200 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}">
                {{ number_format($market->lines()->count()) }}
            </span>
            @endif
            @if($t['key'] === 'stalls')
            <span class="ml-0.5 px-1.5 py-0.5 rounded-full text-xs font-semibold {{ $tab === 'stalls' ? 'bg-engis-100 text-engis-700 dark:bg-engis-900/40 dark:text-engis-300' : 'bg-gray-200 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}">
                {{ number_format($market->enumerated_stall_count) }}
            </span>
            @endif
        </button>
        @endforeach
    </div>
    {{-- End Tab Bar --}}

    {{-- Tab: Overview --}}
    @if($tab === 'overview')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Market Information</h3>
                </div>
                <dl class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-gray-100 dark:divide-gray-700">
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="px-5 py-3.5"><dt class="text-xs text-gray-400 mb-0.5">Full Name</dt><dd class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $market->name }}</dd></div>
                        <div class="px-5 py-3.5"><dt class="text-xs text-gray-400 mb-0.5">Code</dt><dd class="text-sm font-mono font-semibold text-gray-800 dark:text-gray-100">{{ $market->code }}</dd></div>
                        <div class="px-5 py-3.5"><dt class="text-xs text-gray-400 mb-0.5">LGA</dt><dd class="text-sm text-gray-700 dark:text-gray-200">{{ $market->lga }}</dd></div>
                        <div class="px-5 py-3.5"><dt class="text-xs text-gray-400 mb-0.5">Zone</dt><dd class="text-sm text-gray-700 dark:text-gray-200">{{ $market->zone ?? '--' }}</dd></div>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="px-5 py-3.5"><dt class="text-xs text-gray-400 mb-0.5">Address</dt><dd class="text-sm text-gray-700 dark:text-gray-200">{{ $market->address }}</dd></div>
                        <div class="px-5 py-3.5">
                            <dt class="text-xs text-gray-400 mb-0.5">Status</dt>
                            <dd>
                                @php $b = match($market->status) { 'active' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300', 'inactive' => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400', default => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300' }; @endphp
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $b }}">{{ ucwords(str_replace('_', ' ', $market->status)) }}</span>
                            </dd>
                        </div>
                        <div class="px-5 py-3.5"><dt class="text-xs text-gray-400 mb-0.5">Estimated Stalls</dt><dd class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ number_format($market->estimated_stall_count) }}</dd></div>
                        <div class="px-5 py-3.5"><dt class="text-xs text-gray-400 mb-0.5">Enumerated Stalls</dt><dd class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ number_format($market->enumerated_stall_count) }}</dd></div>
                    </div>
                </dl>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Boundary GeoJSON</h3>
                    @if($market->boundary_geojson)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Defined
                    </span>
                    @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400">Not set</span>
                    @endif
                </div>
                @if($market->boundary_geojson)
                <div class="p-4"><pre class="text-xs text-gray-600 dark:text-gray-300 bg-gray-50 dark:bg-gray-900/40 rounded-xl p-4 overflow-x-auto max-h-48 leading-relaxed">{{ json_encode(json_decode($market->boundary_geojson), JSON_PRETTY_PRINT) }}</pre></div>
                @else
                <div class="px-5 py-8 text-center">
                    <svg class="w-10 h-10 mx-auto mb-2 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <p class="text-sm text-gray-400">No boundary defined. Edit the market to add a GeoJSON polygon.</p>
                </div>
                @endif
            </div>
        </div>
        <div class="space-y-5">
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40"><h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">People</h3></div>
                <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="px-5 py-3.5">
                        <dt class="text-xs text-gray-400 mb-1">Created By</dt>
                        <dd class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-engis-100 dark:bg-engis-900/40 flex items-center justify-center shrink-0"><svg class="w-3.5 h-3.5 text-engis-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
                            <div><p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $market->createdBy?->name ?? '--' }}</p><p class="text-xs text-gray-400">{{ $market->created_at->format('d M Y, H:i') }}</p></div>
                        </dd>
                    </div>
                    <div class="px-5 py-3.5">
                        <dt class="text-xs text-gray-400 mb-1">Verified By</dt>
                        @if($market->verifiedBy)
                        <dd class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-green-100 dark:bg-green-900/40 flex items-center justify-center shrink-0"><svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
                            <div><p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $market->verifiedBy->name }}</p><p class="text-xs text-gray-400">{{ $market->verified_at->format('d M Y, H:i') }}</p></div>
                        </dd>
                        @else
                        <dd class="text-sm text-gray-400 italic">Not yet verified</dd>
                        @endif
                    </div>
                    <div class="px-5 py-3.5"><dt class="text-xs text-gray-400 mb-0.5">Last Updated</dt><dd class="text-sm text-gray-700 dark:text-gray-200">{{ $market->updated_at->format('d M Y, H:i') }}</dd></div>
                </dl>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40"><h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Quick Actions</h3></div>
                <div class="p-4 space-y-2">
                    <button wire:click="$set('tab', 'lines')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors text-left">
                        <svg class="w-4 h-4 text-engis-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        <span class="text-sm text-gray-700 dark:text-gray-200">Manage Lines</span>
                        <svg class="w-4 h-4 text-gray-400 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button wire:click="$set('tab', 'stalls')" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors text-left">
                        <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span class="text-sm text-gray-700 dark:text-gray-200">Browse Stalls</span>
                        <svg class="w-4 h-4 text-gray-400 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <a href="{{ route('admin.verification-queue') }}?market={{ $market->id }}" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <svg class="w-4 h-4 text-yellow-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span class="text-sm text-gray-700 dark:text-gray-200">Verification Queue</span>
                        @if($this->progress['stalls_pending'] > 0)
                        <span class="ml-auto px-1.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">{{ $this->progress['stalls_pending'] }}</span>
                        @else
                        <svg class="w-4 h-4 text-gray-400 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
    {{-- End Tab: Overview --}}

    {{-- Tab: Lines --}}
    @if($tab === 'lines')
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-700">
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $this->lines->count() }} {{ Str::plural('line', $this->lines->count()) }} in this market</p>
            <button wire:click="openLineCreate" class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Line
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">#</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Name</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Code</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Capacity</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Stalls</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Pending</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Occupancy</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($this->lines as $line)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="px-5 py-3.5 text-xs font-mono text-gray-400">{{ $line->line_number }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $line->name }}</p>
                            @if($line->description)<p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ $line->description }}</p>@endif
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs text-gray-600 dark:text-gray-300">{{ $line->code }}</td>
                        <td class="px-5 py-3.5 text-gray-700 dark:text-gray-200">{{ $line->stall_count_capacity > 0 ? number_format($line->stall_count_capacity) : '--' }}</td>
                        <td class="px-5 py-3.5 font-semibold text-gray-800 dark:text-gray-100">{{ number_format($line->stalls_count) }}</td>
                        <td class="px-5 py-3.5">
                            @if($line->pending_count > 0)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">{{ $line->pending_count }}</span>
                            @else
                            <span class="text-gray-400">--</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @if($line->stall_count_capacity > 0)
                            <div class="flex items-center gap-2">
                                <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-1.5 rounded-full {{ $line->occupancy_rate >= 90 ? 'bg-red-500' : ($line->occupancy_rate >= 60 ? 'bg-yellow-500' : 'bg-green-500') }}" style="width: {{ min($line->occupancy_rate, 100) }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500">{{ $line->occupancy_rate }}%</span>
                            </div>
                            @else
                            <span class="text-gray-400 text-xs">--</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $line->status === 'active' ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}">
                                {{ ucfirst($line->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="openLineEdit({{ $line->id }})" class="p-1.5 rounded-lg text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button wire:click="confirmLineDelete({{ $line->id }})" class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="px-5 py-16 text-center">
                        <p class="text-sm text-gray-400">No lines yet.</p>
                        <button wire:click="openLineCreate" class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>Add Line
                        </button>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{-- Line Create/Edit Modal --}}
    @if($showLineForm)
    <div x-data x-on:keydown.escape.window="$wire.set('showLineForm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showLineForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">{{ $editingLineId ? 'Edit Line' : 'Add Line' }}</h2>
                <button wire:click="$set('showLineForm', false)" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_line_name" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_line_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Code <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_line_code" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_line_code') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Line Number <span class="text-red-500">*</span></label>
                        <input type="number" wire:model="form_line_number" min="1" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_line_number') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Capacity</label>
                        <input type="number" wire:model="form_line_capacity" min="0" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Description</label>
                    <input type="text" wire:model="form_line_description" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                    <select wire:model="form_line_status" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showLineForm', false)" class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">Cancel</button>
                <button wire:click="saveLine" wire:loading.attr="disabled" wire:target="saveLine" class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveLine">{{ $editingLineId ? 'Save Changes' : 'Add Line' }}</span>
                    <span wire:loading wire:target="saveLine">Saving...</span>
                </button>
            </div>
        </div>
    </div>
    @endif
    {{-- Line Delete Confirm --}}
    @if($showLineDelete)
    <div x-data x-on:keydown.escape.window="$wire.set('showLineDelete', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showLineDelete', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-6 text-center space-y-3">
                <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-7 h-7 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Delete Line?</h3>
                <p class="text-sm text-gray-500">This line will be permanently deleted. Lines with stalls cannot be deleted.</p>
            </div>
            <div class="flex items-center justify-center gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showLineDelete', false)" class="px-5 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">Cancel</button>
                <button wire:click="deleteLine" wire:loading.attr="disabled" wire:target="deleteLine" class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="deleteLine">Delete</span>
                    <span wire:loading wire:target="deleteLine">Deleting...</span>
                </button>
            </div>
        </div>
    </div>
    @endif
    {{-- End Tab: Lines --}}
    @endif

    {{-- Tab: Stalls --}}
    @if($tab === 'stalls')
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative flex-1 min-w-[200px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
                    <input type="text" wire:model.live.debounce.300ms="stallSearch" placeholder="Search stall #, lessee, phone..." class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500">
                </div>
                <select wire:model.live="stallFilterLine" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
                    <option value="">All Lines</option>
                    @foreach($this->lines as $line)
                    <option value="{{ $line->id }}">{{ $line->name }}</option>
                    @endforeach
                </select>
                <select wire:model.live="stallFilterStatus" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
                @if($stallSearch || $stallFilterLine || $stallFilterStatus)
                <button wire:click="$set('stallSearch',''); $set('stallFilterLine',''); $set('stallFilterStatus','')" class="text-xs text-red-500 hover:text-red-700 underline">Clear</button>
                @endif
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        @php $sh = fn($col, $label) => ['col' => $col, 'label' => $label, 'active' => $stallSortBy === $col, 'dir' => $stallSortDir]; @endphp
                        @foreach([$sh('stall_number','Stall #'), $sh('lessee_name','Lessee'), $sh('market_line_id','Line'), $sh('dimensions_length','Dimensions'), $sh('operational_status','Op. Status'), $sh('verification_status','Verification'), $sh('enumerated_at','Enumerated')] as $h)
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sortStalls('{{ $h['col'] }}')" class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wide {{ $h['active'] ? 'text-engis-600 dark:text-engis-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700' }}">
                                {{ $h['label'] }}
                                @if($h['active'])<svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">@if($h['dir']==='asc')<path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>@else<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>@endif</svg>@endif
                            </button>
                        </th>
                        @endforeach
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($stalls as $stall)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-gray-700 dark:text-gray-200">{{ $stall->stall_number }}</td>
                        <td class="px-4 py-3">
                            @if($stall->lessee_name)<p class="font-medium text-gray-800 dark:text-gray-100">{{ $stall->lessee_name }}</p><p class="text-xs text-gray-400 font-mono">{{ $stall->lessee_phone ?? '' }}</p>
                            @else<span class="text-xs text-gray-400 italic">Vacant</span>@endif
                        </td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $stall->line?->name ?? '--' }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                            @if($stall->dimensions_length && $stall->dimensions_width){{ $stall->dimensions_length }}x{{ $stall->dimensions_width }} {{ $stall->dimensions_unit ?? 'm' }}@else--@endif
                        </td>
                        <td class="px-4 py-3">
                            @php $opB = match($stall->operational_status) { 'active' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300', 'inactive' => 'bg-gray-100 text-gray-500', default => 'bg-orange-100 text-orange-700' }; @endphp
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $opB }}">{{ ucwords(str_replace('_',' ',$stall->operational_status)) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @php $vB = match($stall->verification_status) { 'approved' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300', 'rejected' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300', default => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300' }; @endphp
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $vB }}">{{ ucfirst($stall->verification_status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-400">{{ $stall->enumerated_at?->format('d M Y') ?? '--' }}</td>
                        <td class="px-4 py-3">
                            <button wire:click="openStallDetail({{ $stall->id }})" class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="px-4 py-16 text-center">
                        <p class="text-sm text-gray-400">No stalls found.</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-between px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Rows:</span>
                <select wire:model.live="stallPerPage" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1">
                    <option value="25">25</option><option value="50">50</option><option value="100">100</option>
                </select>
            </div>
            <div>{{ $stalls->links() }}</div>
        </div>
    </div>
    {{-- Stall Detail Slide-over --}}
    @if($showStallDetail && $this->detailStall)
    @php $stall = $this->detailStall; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showStallDetail', false)" class="fixed inset-0 z-40 flex items-start justify-end">
        <div wire:click="$set('showStallDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div><h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Stall Detail</h2><p class="text-xs font-mono text-gray-400 mt-0.5">{{ $stall->stall_number }}</p></div>
                <button wire:click="$set('showStallDetail', false)" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <div class="flex-1 overflow-y-auto p-6 space-y-5">
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700"><h3 class="text-xs font-semibold uppercase text-gray-500">Lessee</h3></div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Name</dt><dd class="text-sm font-semibold text-gray-800 dark:text-gray-100 mt-0.5">{{ $stall->lessee_name ?? '--' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Phone</dt><dd class="text-sm font-mono text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->lessee_phone ?? '--' }}</dd></div>
                    </dl>
                </div>
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700"><h3 class="text-xs font-semibold uppercase text-gray-500">Details</h3></div>
                    <dl class="grid grid-cols-2 divide-x divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Line</dt><dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->line?->name ?? '--' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Business</dt><dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->business_category ?? '--' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Dimensions</dt><dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">@if($stall->dimensions_length && $stall->dimensions_width){{ $stall->dimensions_length }}x{{ $stall->dimensions_width }} {{ $stall->dimensions_unit ?? 'm' }}@else--@endif</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Annual Rent</dt><dd class="text-sm font-semibold text-gray-800 dark:text-gray-100 mt-0.5">{{ $stall->annual_rent_amount ? number_format($stall->annual_rent_amount, 2) : '--' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">GPS</dt><dd class="text-xs font-mono text-gray-600 mt-0.5">{{ $stall->gps_lat ?? '--' }}, {{ $stall->gps_lng ?? '--' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Verification</dt><dd class="mt-0.5">@php $vB = match($stall->verification_status) { 'approved' => 'bg-green-100 text-green-700', 'rejected' => 'bg-red-100 text-red-700', default => 'bg-yellow-100 text-yellow-700' }; @endphp<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $vB }}">{{ ucfirst($stall->verification_status) }}</span></dd></div>
                    </dl>
                </div>
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700"><h3 class="text-xs font-semibold uppercase text-gray-500">Enumeration</h3></div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Enumerated By</dt><dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->enumerator?->name ?? '--' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Date</dt><dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->enumerated_at?->format('d M Y, H:i') ?? '--' }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
    @endif
    {{-- End Tab: Stalls --}}
    @endif

    {{-- Tab: Progress --}}
    @if($tab === 'progress')
    @php $prog = $this->progress; @endphp
    <div class="space-y-5">
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-4">Overall Enumeration Progress</h3>
            <div class="flex justify-between text-sm text-gray-500 mb-2">
                <span>{{ number_format($prog['stalls_enumerated']) }} enumerated</span>
                <span>{{ $prog['completion_percentage'] }}% of {{ number_format($prog['total_stalls_estimated']) }}</span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 overflow-hidden">
                <div class="h-4 rounded-full bg-engis-500 transition-all duration-700" style="width: {{ min($prog['completion_percentage'], 100) }}%"></div>
            </div>
            <div class="grid grid-cols-3 gap-4 mt-6">
                <div class="text-center p-4 bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-100 dark:border-green-900">
                    <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ number_format($prog['stalls_approved']) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Approved</p>
                </div>
                <div class="text-center p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-xl border border-yellow-100 dark:border-yellow-900">
                    <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($prog['stalls_pending']) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Pending</p>
                </div>
                <div class="text-center p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-100 dark:border-blue-900">
                    <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($prog['total_lines']) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Lines</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Per-Line Breakdown</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Line</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Code</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Capacity</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Enumerated</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Approved</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Pending</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Rejected</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Occupancy</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($prog['lines'] as $line)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                            <td class="px-5 py-3.5 font-semibold text-gray-800 dark:text-gray-100">{{ $line['name'] }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500">{{ $line['code'] }}</td>
                            <td class="px-5 py-3.5 text-gray-600 dark:text-gray-300">{{ $line['capacity'] > 0 ? number_format($line['capacity']) : '--' }}</td>
                            <td class="px-5 py-3.5 font-semibold text-blue-600 dark:text-blue-400">{{ number_format($line['enumerated']) }}</td>
                            <td class="px-5 py-3.5 font-semibold text-green-600 dark:text-green-400">{{ number_format($line['approved']) }}</td>
                            <td class="px-5 py-3.5">
                                @if($line['pending'] > 0)<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">{{ $line['pending'] }}</span>
                                @else<span class="text-gray-400">--</span>@endif
                            </td>
                            <td class="px-5 py-3.5">
                                @if($line['rejected'] > 0)<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300">{{ $line['rejected'] }}</span>
                                @else<span class="text-gray-400">--</span>@endif
                            </td>
                            <td class="px-5 py-3.5">
                                @if($line['capacity'] > 0)
                                <div class="flex items-center gap-2">
                                    <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-1.5 overflow-hidden">
                                        <div class="h-1.5 rounded-full {{ $line['occupancy_rate'] >= 90 ? 'bg-red-500' : ($line['occupancy_rate'] >= 60 ? 'bg-yellow-500' : 'bg-green-500') }}" style="width: {{ min($line['occupancy_rate'], 100) }}%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $line['occupancy_rate'] }}%</span>
                                </div>
                                @else<span class="text-gray-400 text-xs">--</span>@endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="px-5 py-10 text-center text-sm text-gray-400">No lines found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- End Tab: Progress --}}
    @endif

    {{-- Tab: Audit --}}
    @if($tab === 'audit')
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Audit Log</h3>
        </div>
        @if($this->auditLogs->isEmpty())
        <div class="px-5 py-16 text-center">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="text-sm text-gray-400">No audit entries yet.</p>
        </div>
        @else
        <ul class="divide-y divide-gray-100 dark:divide-gray-700">
            @foreach($this->auditLogs as $log)
            <li class="flex items-start gap-4 px-5 py-4">
                <div class="w-2 h-2 rounded-full bg-engis-400 mt-2 shrink-0"></div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ str_replace('_', ' ', ucfirst($log->action)) }}</p>
                        <p class="text-xs text-gray-400 whitespace-nowrap">{{ $log->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $log->user?->name ?? 'System' }}</p>
                    @if(!empty($log->new_values))
                    <div class="mt-1.5 text-xs text-gray-400 font-mono bg-gray-50 dark:bg-gray-900/40 rounded-lg px-3 py-2">
                        @foreach(array_slice($log->new_values, 0, 4) as $key => $val)
                        <span class="text-gray-500">{{ $key }}:</span> {{ is_string($val) ? Str::limit($val, 40) : json_encode($val) }}&nbsp;&nbsp;
                        @endforeach
                    </div>
                    @endif
                </div>
            </li>
            @endforeach
        </ul>
        <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $this->auditLogs->links() }}
        </div>
        @endif
    </div>
    {{-- End Tab: Audit --}}
    @endif

</div>
