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
    @section('page-title', 'Markets')

    {{-- Toast Notification --}}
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

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">

        {{-- Total --}}
        <div class="stat-card">
            <div class="stat-icon bg-gray-100 dark:bg-gray-700">
                <svg class="w-6 h-6 text-gray-500 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Total</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        {{-- Active --}}
        <div class="stat-card">
            <div class="stat-icon bg-green-50 dark:bg-green-900/30">
                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Active</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($stats['active']) }}</p>
            </div>
        </div>

        {{-- Pending Enumeration --}}
        <div class="stat-card">
            <div class="stat-icon bg-yellow-50 dark:bg-yellow-900/30">
                <svg class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Pending</p>
                <p class="text-xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($stats['pending_enumeration']) }}</p>
            </div>
        </div>

        {{-- Inactive --}}
        <div class="stat-card">
            <div class="stat-icon bg-red-50 dark:bg-red-900/30">
                <svg class="w-6 h-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Inactive</p>
                <p class="text-xl font-bold text-red-500 dark:text-red-400">{{ number_format($stats['inactive']) }}</p>
            </div>
        </div>

    </div>
    {{-- End Stats Cards --}}

    {{-- View Toggle + Toolbar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">

        {{-- View toggle --}}
        <div class="flex items-center bg-gray-100 dark:bg-gray-800 rounded-xl p-1 gap-1">
            <button
                wire:click="$set('view', 'table')"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150
                    {{ $view === 'table' ? 'bg-white dark:bg-gray-700 text-engis-600 dark:text-engis-400 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M10 6h11M10 18h11M3 6h.01M3 18h.01"/>
                </svg>
                Table
            </button>
            <button
                wire:click="$set('view', 'map')"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150
                    {{ $view === 'map' ? 'bg-white dark:bg-gray-700 text-engis-600 dark:text-engis-400 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                Map
            </button>
        </div>

        {{-- Add Market button --}}
        <button
            wire:click="openCreate"
            class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors shrink-0"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Add Market
        </button>

    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-2 mb-5">

        {{-- Search --}}
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
            </svg>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search name, code, LGA…"
                class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500"
            >
        </div>

        {{-- Filter: LGA --}}
        <select wire:model.live="filterLga"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All LGAs</option>
            @foreach($this->lgas as $lga)
            <option value="{{ $lga }}">{{ $lga }}</option>
            @endforeach
        </select>

        {{-- Filter: Status --}}
        <select wire:model.live="filterStatus"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="pending_enumeration">Pending Enumeration</option>
            <option value="inactive">Inactive</option>
        </select>

        {{-- Filter: Zone --}}
        <input
            type="text"
            wire:model.live.debounce.300ms="filterZone"
            placeholder="Filter by zone…"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2 px-3"
        >

        {{-- Clear filters --}}
        @if($search || $filterLga || $filterStatus || $filterZone)
        <button
            wire:click="$set('search',''); $set('filterLga',''); $set('filterStatus',''); $set('filterZone','')"
            class="text-xs text-red-500 hover:text-red-700 dark:hover:text-red-400 underline whitespace-nowrap"
        >
            Clear filters
        </button>
        @endif

    </div>
    {{-- End View Toggle + Toolbar --}}

    {{-- Markets Table --}}
    @if($view === 'table')
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        @php
                            $th = fn($col, $label) => ['col' => $col, 'label' => $label, 'active' => $sortBy === $col, 'dir' => $sortDir];
                        @endphp
                        @foreach([
                            $th('name',       'Market'),
                            $th('code',       'Code'),
                            $th('lga',        'LGA'),
                            $th('zone',       'Zone'),
                            $th('status',     'Status'),
                            $th('lines_count',  'Lines'),
                            $th('stalls_count', 'Stalls'),
                            $th('created_at', 'Created'),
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
                    @forelse($markets as $market)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">

                        {{-- Market name --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-engis-100 dark:bg-engis-900/40 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-engis-600 dark:text-engis-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <div>
                                    <a href="{{ route('admin.markets.show', $market) }}"
                                        class="font-semibold text-gray-800 dark:text-gray-100 hover:text-engis-600 dark:hover:text-engis-400 transition-colors">
                                        {{ $market->name }}
                                    </a>
                                    @if($market->address)
                                    <p class="text-xs text-gray-400 dark:text-gray-500 truncate max-w-[180px]">{{ $market->address }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Code --}}
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-gray-600 dark:text-gray-300">
                            {{ $market->code }}
                        </td>

                        {{-- LGA --}}
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                            {{ $market->lga }}
                        </td>

                        {{-- Zone --}}
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400">
                            {{ $market->zone ?? '—' }}
                        </td>

                        {{-- Status --}}
                        <td class="px-4 py-3">
                            @php
                                $badge = match($market->status) {
                                    'active'              => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'inactive'            => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                                    'pending_enumeration' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                    default               => 'bg-gray-100 text-gray-500',
                                };
                                $label = match($market->status) {
                                    'active'              => 'Active',
                                    'inactive'            => 'Inactive',
                                    'pending_enumeration' => 'Pending',
                                    default               => ucfirst($market->status),
                                };
                            @endphp
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                {{ $label }}
                            </span>
                        </td>

                        {{-- Lines count --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200">
                            {{ number_format($market->lines_count) }}
                        </td>

                        {{-- Stalls count --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1.5">
                                <span class="font-semibold text-gray-800 dark:text-gray-100">{{ number_format($market->stalls_count) }}</span>
                                @if($market->estimated_stall_count > 0)
                                <span class="text-xs text-gray-400 dark:text-gray-500">
                                    / {{ number_format($market->estimated_stall_count) }}
                                </span>
                                @endif
                            </div>
                        </td>

                        {{-- Created --}}
                        <td class="px-4 py-3 text-xs text-gray-400 dark:text-gray-500 whitespace-nowrap">
                            {{ $market->created_at->format('d M Y') }}
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">

                                {{-- View detail --}}
                                <a href="{{ route('admin.markets.show', $market) }}" title="View"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>

                                {{-- Edit --}}
                                <button wire:click="openEdit({{ $market->id }})" title="Edit"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>

                                {{-- Verify (pending only) --}}
                                @if($market->status === 'pending_enumeration')
                                <button wire:click="verifyMarket({{ $market->id }})" title="Verify"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-green-600 hover:bg-green-50 dark:hover:bg-green-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </button>
                                @endif

                                {{-- Delete --}}
                                <button wire:click="confirmDelete({{ $market->id }})" title="Delete"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No markets found.</p>
                            @if($search || $filterLga || $filterStatus || $filterZone)
                            <button wire:click="$set('search',''); $set('filterLga',''); $set('filterStatus',''); $set('filterZone','')"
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
            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <span>Rows per page:</span>
                <select wire:model.live="perPage"
                    class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1">
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div>{{ $markets->links() }}</div>
        </div>

    </div>

    {{-- Map view placeholder --}}
    @else
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm flex items-center justify-center py-24">
        <div class="text-center">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Map view coming soon.</p>
        </div>
    </div>
    @endif
    {{-- End Markets Table --}}

    {{-- Create / Edit Modal --}}
    @if($showForm)
    <div
        x-data
        x-on:keydown.escape.window="$wire.set('showForm', false)"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        <div wire:click="$set('showForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>

        <div class="relative z-50 w-full max-w-2xl bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden max-h-[90vh] flex flex-col">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">
                    {{ $editingId ? 'Edit Market' : 'Add Market' }}
                </h2>
                <button wire:click="$set('showForm', false)"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="flex-1 overflow-y-auto px-6 py-5 space-y-4">

                {{-- Row 1: Name + Code --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Market Name <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_name" placeholder="e.g. Ogbete Main Market"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Code <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_code" placeholder="e.g. OGM"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 uppercase">
                        @error('form_code') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Row 2: LGA + Zone --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">LGA <span class="text-red-500">*</span></label>
                        <select wire:model="form_lga"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="">-- Select LGA --</option>
                            @foreach($this->lgas as $lga)
                            <option value="{{ $lga }}">{{ $lga }}</option>
                            @endforeach
                        </select>
                        @error('form_lga') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Zone</label>
                        <input type="text" wire:model="form_zone" placeholder="e.g. North Zone"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_zone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Row 3: Address --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Address <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="form_address" placeholder="e.g. Independence Layout, Enugu"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('form_address') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Row 4: Status + Estimated stalls --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                        <select wire:model="form_status"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="pending_enumeration">Pending Enumeration</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        @error('form_status') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Estimated Stalls</label>
                        <input type="number" wire:model="form_estimated_stall_count" min="0" placeholder="0"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_estimated_stall_count') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Row 5: GPS coordinates --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Latitude</label>
                        <input type="number" wire:model="form_lat" step="any" placeholder="e.g. 6.4527"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_lat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Longitude</label>
                        <input type="number" wire:model="form_lng" step="any" placeholder="e.g. 7.5138"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_lng') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Row 6: Boundary GeoJSON --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Boundary GeoJSON
                        <span class="text-xs font-normal text-gray-400 ml-1">(optional — polygon with at least 4 points)</span>
                    </label>
                    <textarea wire:model="form_boundary_geojson" rows="4"
                        placeholder='{"type":"Polygon","coordinates":[[[7.5,6.4],[7.6,6.4],[7.6,6.5],[7.5,6.5],[7.5,6.4]]]}'
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm font-mono focus:ring-engis-500 focus:border-engis-500 resize-none"></textarea>
                    @error('form_boundary_geojson') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40 shrink-0">
                <button wire:click="$set('showForm', false)"
                    class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="saveMarket" wire:loading.attr="disabled" wire:target="saveMarket"
                    class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveMarket">{{ $editingId ? 'Save Changes' : 'Create Market' }}</span>
                    <span wire:loading wire:target="saveMarket">Saving…</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- End Create / Edit Modal --}}

    {{-- Delete Confirm Modal --}}
    @if($showDeleteConfirm)
    @php $deleteMarket = $deleteId ? \App\Models\Market::find($deleteId) : null; @endphp
    <div
        x-data
        x-on:keydown.escape.window="$wire.set('showDeleteConfirm', false)"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        <div wire:click="$set('showDeleteConfirm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>

        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            {{-- Body --}}
            <div class="px-6 py-6 text-center space-y-3">
                <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Delete Market?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    You are about to permanently delete
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $deleteMarket?->name ?? 'this market' }}</span>.
                    This action cannot be undone.
                </p>
                @if($deleteMarket?->stalls()->exists())
                <div class="flex items-start gap-2 px-3 py-2.5 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl text-left">
                    <svg class="w-4 h-4 text-yellow-600 dark:text-yellow-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <p class="text-xs text-yellow-700 dark:text-yellow-300">This market has enumerated stalls and cannot be deleted.</p>
                </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-center gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showDeleteConfirm', false)"
                    class="px-5 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="deleteMarket" wire:loading.attr="disabled" wire:target="deleteMarket"
                    @if($deleteMarket?->stalls()->exists()) disabled @endif
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="deleteMarket">Delete</span>
                    <span wire:loading wire:target="deleteMarket">Deleting…</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- End Delete Confirm Modal --}}

    {{-- Detail Slide-over --}}
    @if($showDetail && $this->detailMarket)
    @php $m = $this->detailMarket; @endphp
    <div
        x-data
        x-on:keydown.escape.window="$wire.set('showDetail', false)"
        class="fixed inset-0 z-40 flex items-start justify-end"
    >
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>

        <div class="relative z-50 w-full max-w-md h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">{{ $m->name }}</h2>
                    <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $m->code }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.markets.show', $m) }}"
                        class="px-3 py-1.5 text-xs font-semibold bg-engis-50 dark:bg-engis-900/20 text-engis-700 dark:text-engis-400 border border-engis-200 dark:border-engis-800 rounded-lg hover:bg-engis-100 transition-colors">
                        Full Detail
                    </a>
                    <button wire:click="openEdit({{ $m->id }})"
                        class="px-3 py-1.5 text-xs font-semibold bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800 rounded-lg hover:bg-yellow-100 transition-colors">
                        Edit
                    </button>
                    <button wire:click="$set('showDetail', false)"
                        class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-5">

                {{-- Status + verified badges --}}
                <div class="flex flex-wrap gap-2">
                    @php
                        $badge = match($m->status) {
                            'active'              => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                            'inactive'            => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                            'pending_enumeration' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                            default               => 'bg-gray-100 text-gray-500',
                        };
                    @endphp
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                        {{ ucwords(str_replace('_', ' ', $m->status)) }}
                    </span>
                    @if($m->is_verified)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-engis-100 text-engis-700 dark:bg-engis-900/40 dark:text-engis-300">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Verified
                    </span>
                    @endif
                </div>

                {{-- Key info --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Details</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">LGA</dt>
                            <dd class="font-medium text-gray-800 dark:text-gray-100">{{ $m->lga }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">Zone</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $m->zone ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">Address</dt>
                            <dd class="text-gray-700 dark:text-gray-200 text-right max-w-[200px]">{{ $m->address }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">Created</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $m->created_at->format('d M Y') }}</dd>
                        </div>
                        @if($m->verified_at)
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400 dark:text-gray-500">Verified</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $m->verified_at->format('d M Y') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                {{-- Stats --}}
                <div class="grid grid-cols-3 gap-3">
                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                        <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($m->lines_count) }}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Lines</p>
                    </div>
                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                        <p class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($m->stalls_count) }}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Stalls</p>
                    </div>
                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                        <p class="text-xl font-bold text-purple-600 dark:text-purple-400">{{ $m->completion_percentage }}%</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Complete</p>
                    </div>
                </div>

                {{-- Completion bar --}}
                <div>
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                        <span>Enumeration Progress</span>
                        <span>{{ number_format($m->stalls_count) }} / {{ number_format($m->estimated_stall_count) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 overflow-hidden">
                        <div class="h-2 rounded-full bg-engis-500 transition-all duration-500"
                            style="width: {{ min($m->completion_percentage, 100) }}%"></div>
                    </div>
                </div>

                {{-- Lines list --}}
                @if($m->lines->isNotEmpty())
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Lines</h3>
                    </div>
                    <ul class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($m->lines as $line)
                        <li class="flex items-center justify-between px-4 py-2.5">
                            <div>
                                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $line->name }}</p>
                                <p class="text-xs text-gray-400 font-mono">{{ $line->code }}</p>
                            </div>
                            <span class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                                {{ number_format($line->stalls_count) }} stalls
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Verify action --}}
                @if($m->status === 'pending_enumeration')
                <button wire:click="verifyMarket({{ $m->id }})"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Verify Market
                </button>
                @endif

            </div>
        </div>
    </div>
    @endif
    {{-- End Detail Slide-over --}}

</div>
