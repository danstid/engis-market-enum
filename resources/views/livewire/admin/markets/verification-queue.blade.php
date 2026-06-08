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
    @section('page-title', 'Verification Queue')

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
        }"
    >
        <svg x-show="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type === 'error'"   class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        <svg x-show="toast.type === 'warning'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false" class="ml-2 opacity-60 hover:opacity-100">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    {{-- End Toast --}}

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">

        {{-- Total Pending --}}
        <div class="stat-card">
            <div class="stat-icon bg-yellow-50 dark:bg-yellow-900/30">
                <svg class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Pending</p>
                <p class="text-xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($this->stats['total_pending']) }}</p>
            </div>
        </div>

        {{-- Approved Today --}}
        <div class="stat-card">
            <div class="stat-icon bg-green-50 dark:bg-green-900/30">
                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Approved Today</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($this->stats['approved_today']) }}</p>
            </div>
        </div>

        {{-- Rejected Today --}}
        <div class="stat-card">
            <div class="stat-icon bg-red-50 dark:bg-red-900/30">
                <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Rejected Today</p>
                <p class="text-xl font-bold text-red-600 dark:text-red-400">{{ number_format($this->stats['rejected_today']) }}</p>
            </div>
        </div>

        {{-- Markets with Pending --}}
        <div class="stat-card">
            <div class="stat-icon bg-engis-50 dark:bg-engis-900/30">
                <svg class="w-6 h-6 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Markets</p>
                <p class="text-xl font-bold text-engis-600 dark:text-engis-400">{{ number_format($this->stats['markets_with_pending']) }}</p>
            </div>
        </div>

    </div>
    {{-- End Stats Row --}}

    {{-- Filters Toolbar --}}
    <div class="flex flex-wrap items-center gap-2 mb-5">

        {{-- Search --}}
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
            </svg>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search stall #, lessee, phone…"
                class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500"
            >
        </div>

        {{-- Filter: Market --}}
        <select wire:model.live="filterMarket"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Markets</option>
            @foreach($this->markets as $market)
            <option value="{{ $market->id }}">{{ $market->name }}</option>
            @endforeach
        </select>

        {{-- Filter: Line (cascades from market) --}}
        <select wire:model.live="filterLine"
            @if(!$filterMarket) disabled @endif
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2 disabled:opacity-50 disabled:cursor-not-allowed">
            <option value="">All Lines</option>
            @foreach($this->lines as $line)
            <option value="{{ $line->id }}">{{ $line->name }}</option>
            @endforeach
        </select>

        {{-- Rows per page --}}
        <select wire:model.live="perPage"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="25">25 / page</option>
            <option value="50">50 / page</option>
            <option value="100">100 / page</option>
        </select>

        {{-- Clear filters --}}
        @if($search || $filterMarket || $filterLine)
        <button
            wire:click="$set('search',''); $set('filterMarket',''); $set('filterLine','')"
            class="text-xs text-red-500 hover:text-red-700 dark:hover:text-red-400 underline whitespace-nowrap"
        >
            Clear filters
        </button>
        @endif

    </div>
    {{-- End Filters Toolbar --}}

    {{-- Bulk Action Bar --}}
    @if(count($selected) > 0)
    <div class="flex items-center gap-3 px-4 py-2.5 mb-4 bg-engis-50 dark:bg-engis-900/20 border border-engis-200 dark:border-engis-800 rounded-xl">

        {{-- Count --}}
        <span class="text-sm font-medium text-engis-700 dark:text-engis-300">
            {{ count($selected) }} {{ Str::plural('stall', count($selected)) }} selected
        </span>

        <div class="flex items-center gap-2 ml-auto">

            {{-- Approve selected --}}
            <button
                wire:click="$set('bulkAction','approve'); $wire.applyBulkAction()"
                wire:loading.attr="disabled"
                wire:target="applyBulkAction"
                class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors disabled:opacity-60"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <span wire:loading.remove wire:target="applyBulkAction">Approve All</span>
                <span wire:loading wire:target="applyBulkAction">Processing…</span>
            </button>

            {{-- Clear selection --}}
            <button
                wire:click="$set('selected', []); $set('selectAll', false)"
                class="text-xs text-engis-600 dark:text-engis-400 hover:underline"
            >
                Clear
            </button>

        </div>
    </div>
    @endif
    {{-- End Bulk Action Bar --}}

    {{-- Stalls Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="w-10 px-4 py-3">
                            <input type="checkbox" wire:model.live="selectAll"
                                class="rounded border-gray-300 dark:border-gray-600 text-engis-600 focus:ring-engis-500">
                        </th>
                        @php
                            $sh = fn($col, $label) => ['col' => $col, 'label' => $label, 'active' => $sortBy === $col, 'dir' => $sortDir];
                        @endphp
                        @foreach([
                            $sh('stall_number',   'Stall #'),
                            $sh('lessee_name',    'Lessee'),
                            $sh('market_id',      'Market'),
                            $sh('market_line_id', 'Line'),
                            $sh('enumerated_by',  'Enumerated By'),
                            $sh('enumerated_at',  'Date'),
                        ] as $h)
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sort('{{ $h['col'] }}')"
                                class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wide
                                    {{ $h['active'] ? 'text-engis-600 dark:text-engis-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
                                {{ $h['label'] }}
                                @if($h['active'])
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    @if($h['dir'] === 'asc')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    @endif
                                </svg>
                                @endif
                            </button>
                        </th>
                        @endforeach
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($stalls as $stall)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">

                        {{-- Checkbox --}}
                        <td class="px-4 py-3">
                            <input type="checkbox" wire:model.live="selected" value="{{ $stall->id }}"
                                class="rounded border-gray-300 dark:border-gray-600 text-engis-600 focus:ring-engis-500">
                        </td>

                        {{-- Stall # --}}
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-gray-700 dark:text-gray-200">
                            {{ $stall->stall_number }}
                        </td>

                        {{-- Lessee --}}
                        <td class="px-4 py-3">
                            @if($stall->lessee_name)
                            <p class="font-medium text-gray-800 dark:text-gray-100">{{ $stall->lessee_name }}</p>
                            <p class="text-xs text-gray-400 font-mono">{{ $stall->lessee_phone ?? '' }}</p>
                            @else
                            <span class="text-xs text-gray-400 italic">Vacant</span>
                            @endif
                        </td>

                        {{-- Market --}}
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                            {{ $stall->market?->name ?? '—' }}
                        </td>

                        {{-- Line --}}
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            {{ $stall->line?->name ?? '—' }}
                        </td>

                        {{-- Enumerated by --}}
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                            {{ $stall->enumerator?->name ?? '—' }}
                        </td>

                        {{-- Date --}}
                        <td class="px-4 py-3 text-xs text-gray-400 whitespace-nowrap">
                            {{ $stall->enumerated_at?->format('d M Y') ?? '—' }}
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">

                                {{-- View --}}
                                <button wire:click="openDetail({{ $stall->id }})" title="View"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>

                                {{-- Approve --}}
                                <button wire:click="approve({{ $stall->id }})" title="Approve"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-green-600 hover:bg-green-50 dark:hover:bg-green-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </button>

                                {{-- Reject --}}
                                <button wire:click="openReject({{ $stall->id }})" title="Reject"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No stalls pending verification.</p>
                            @if($search || $filterMarket || $filterLine)
                            <button wire:click="$set('search',''); $set('filterMarket',''); $set('filterLine','')"
                                class="mt-2 text-xs text-engis-600 dark:text-engis-400 underline">Clear filters</button>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex items-center justify-between px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ $stalls->total() }} {{ Str::plural('stall', $stalls->total()) }} pending
            </p>
            <div>{{ $stalls->links() }}</div>
        </div>

    </div>
    {{-- End Stalls Table --}}
    @if($showDetail && $this->detailStall)
    @php $stall = $this->detailStall; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDetail', false)" class="fixed inset-0 z-40 flex items-start justify-end">
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Stall Detail</h2>
                    <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $stall->stall_number }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="approve({{ $stall->id }})" class="px-3 py-1.5 text-xs font-semibold bg-green-600 hover:bg-green-700 text-white rounded-lg">
                        Approve
                    </button>
                    <button wire:click="openReject({{ $stall->id }})" class="px-3 py-1.5 text-xs font-semibold bg-red-50 text-red-700 border border-red-200 rounded-lg">
                        Reject
                    </button>
                    <button wire:click="$set('showDetail', false)" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto p-6 space-y-5">
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Lessee</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Name</dt><dd class="text-sm font-semibold text-gray-800 dark:text-gray-100 mt-0.5">{{ $stall->lessee_name ?? '—' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Phone</dt><dd class="text-sm font-mono text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->lessee_phone ?? '—' }}</dd></div>
                    </dl>
                </div>
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Location</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Market</dt><dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->market?->name ?? '—' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Line</dt><dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->line?->name ?? '—' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">GPS</dt><dd class="text-xs font-mono text-gray-600 mt-0.5">{{ $stall->gps_lat ?? '—' }}, {{ $stall->gps_lng ?? '—' }}</dd></div>
                    </dl>
                </div>
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Enumeration</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Enumerated By</dt><dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->enumerator?->name ?? '—' }}</dd></div>
                        <div class="px-4 py-3"><dt class="text-xs text-gray-400">Date</dt><dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $stall->enumerated_at?->format('d M Y, H:i') ?? '—' }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Reject Reason Modal --}}
    @if($showRejectForm)
    <div x-data x-on:keydown.escape.window="$wire.set('showRejectForm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showRejectForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Reject Stall</h2>
                <button wire:click="$set('showRejectForm', false)" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Reason for Rejection <span class="text-red-500">*</span>
                    </label>
                    <textarea wire:model="rejectReason" rows="4" placeholder="Explain why this stall is being rejected (minimum 10 characters)…"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 resize-none"></textarea>
                    @error('rejectReason') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showRejectForm', false)" class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="submitReject" wire:loading.attr="disabled" wire:target="submitReject"
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="submitReject">Reject Stall</span>
                    <span wire:loading wire:target="submitReject">Rejecting…</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- End Reject Reason Modal --}}

</div>
