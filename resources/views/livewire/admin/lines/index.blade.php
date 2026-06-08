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
    @section('page-title', 'Lines / Sections')

    {{-- Toast --}}
    <div
        x-show="toast.show" x-cloak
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

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-6">

        <div class="stat-card">
            <div class="stat-icon bg-gray-100 dark:bg-gray-700">
                <svg class="w-6 h-6 text-gray-500 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Total Lines</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-green-50 dark:bg-green-900/30">
                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Active</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($stats['active']) }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-red-50 dark:bg-red-900/30">
                <svg class="w-6 h-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Inactive</p>
                <p class="text-xl font-bold text-red-500 dark:text-red-400">{{ number_format($stats['inactive']) }}</p>
            </div>
        </div>

        @foreach(collect($stats['byMarket'])->take(2) as $m)
        <div class="stat-card">
            <div class="stat-icon bg-engis-50 dark:bg-engis-900/30">
                <svg class="w-6 h-6 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide truncate">{{ $m['code'] }}</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $m['lines_count'] }}</p>
            </div>
        </div>
        @endforeach

    </div>
    {{-- End Stats Row --}}

    {{-- Filters Toolbar --}}
    <div class="flex flex-wrap items-center gap-2 mb-5">

        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search name, code..."
                class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500"
            >
        </div>

        <select wire:model.live="filterMarket"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Markets</option>
            @foreach($markets as $market)
            <option value="{{ $market->id }}">{{ $market->name }}</option>
            @endforeach
        </select>

        <select wire:model.live="filterStatus"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="closed">Closed</option>
        </select>

        @if($search || $filterMarket || $filterStatus)
        <button wire:click="$set('search',''); $set('filterMarket',''); $set('filterStatus','')"
            class="text-xs text-red-500 hover:text-red-700 underline whitespace-nowrap">
            Clear filters
        </button>
        @endif

        <button wire:click="openCreate"
            class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors ml-auto shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Line
        </button>

    </div>
    {{-- End Filters Toolbar --}}

    {{-- Lines Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="overflow-x-auto relative">
            <div wire:loading.delay wire:target="search,filterMarket,filterStatus,sortBy,sortDir,perPage,sort"
                class="absolute inset-0 bg-white/60 dark:bg-gray-800/60 z-10 flex items-center justify-center rounded-2xl">
                <svg class="w-6 h-6 animate-spin text-engis-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        @php
                            $th = fn($col, $label) => ['col' => $col, 'label' => $label, 'active' => $sortBy === $col, 'dir' => $sortDir];
                        @endphp
                        @foreach([
                            $th('line_number', '#'),
                            $th('code',        'Code'),
                            $th('name',        'Name'),
                            $th('market_id',   'Market'),
                            $th('stall_count_capacity', 'Capacity'),
                            $th('current_stall_count',  'Current'),
                        ] as $h)
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sort('{{ $h['col'] }}')"
                                class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wide
                                    {{ $h['active'] ? 'text-engis-600 dark:text-engis-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
                                {{ $h['label'] }}
                                @if($h['active'])
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    @if($h['dir'] === 'asc')<path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                    @else<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>@endif
                                </svg>
                                @endif
                            </button>
                        </th>
                        @endforeach
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Occupancy</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($lines as $line)
                    @php
                        $occ = $line->stall_count_capacity > 0
                            ? round(($line->current_stall_count / $line->stall_count_capacity) * 100)
                            : 0;
                        $occColor = $occ >= 90 ? 'bg-red-500' : ($occ >= 60 ? 'bg-yellow-400' : 'bg-green-500');
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">

                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 text-xs font-mono">
                            {{ $line->line_number ?? '—' }}
                        </td>

                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-md bg-engis-50 dark:bg-engis-900/30 text-engis-700 dark:text-engis-300 text-xs font-mono font-semibold">
                                {{ $line->code }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $line->name }}</p>
                            @if($line->description)
                            <p class="text-xs text-gray-400 truncate max-w-xs mt-0.5">{{ $line->description }}</p>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                            {{ $line->market?->name ?? '—' }}
                        </td>

                        <td class="px-4 py-3 text-center text-gray-600 dark:text-gray-300 font-mono text-xs">
                            {{ $line->stall_count_capacity ?: '—' }}
                        </td>

                        <td class="px-4 py-3 text-center text-gray-600 dark:text-gray-300 font-mono text-xs">
                            {{ $line->current_stall_count ?: '0' }}
                        </td>

                        <td class="px-4 py-3">
                            @if($line->stall_count_capacity > 0)
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-1.5 rounded-full bg-gray-200 dark:bg-gray-700 min-w-[50px]">
                                    <div class="h-1.5 rounded-full {{ $occColor }}" style="width: {{ $occ }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400 w-8 text-right">{{ $occ }}%</span>
                            </div>
                            @else
                            <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            @php
                                $badge = match($line->status) {
                                    'active'   => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'inactive' => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                                    'closed'   => 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400',
                                    default    => 'bg-gray-100 text-gray-500',
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $line->status === 'active' ? 'bg-green-500' : ($line->status === 'closed' ? 'bg-red-500' : 'bg-gray-400') }}"></span>
                                {{ ucfirst($line->status) }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="openDetail({{ $line->id }})" title="View"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <button wire:click="openEdit({{ $line->id }})" title="Edit"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button wire:click="confirmDelete({{ $line->id }})" title="Delete"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No lines found.</p>
                            @if($search || $filterMarket || $filterStatus)
                            <button wire:click="$set('search',''); $set('filterMarket',''); $set('filterStatus','')"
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
            <div>{{ $lines->links() }}</div>
        </div>
    </div>
    {{-- End Lines Table --}}

    {{-- Create / Edit Modal --}}
    @if($showForm)
    <div x-data x-on:keydown.escape.window="$wire.set('showForm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">{{ $editingId ? 'Edit Line' : 'Add Line / Section' }}</h2>
                <button wire:click="$set('showForm', false)" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4 max-h-[70vh] overflow-y-auto">

                {{-- Market --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Market <span class="text-red-500">*</span></label>
                    <select wire:model="form_market_id"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        <option value="">-- Select Market --</option>
                        @foreach($markets as $market)
                        <option value="{{ $market->id }}">{{ $market->name }} ({{ $market->code }})</option>
                        @endforeach
                    </select>
                    @error('form_market_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Name + Code row --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_name" placeholder="e.g. Line A"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Code <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_code" placeholder="e.g. OGM-LA"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 uppercase">
                        @error('form_code') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Line number + Capacity row --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Line Number</label>
                        <input type="number" wire:model="form_line_number" min="0"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_line_number') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Stall Capacity</label>
                        <input type="number" wire:model="form_capacity" min="0"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_capacity') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Description</label>
                    <input type="text" wire:model="form_description" placeholder="Optional description"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('form_description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                    <select wire:model="form_status"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="closed">Closed</option>
                    </select>
                    @error('form_status') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showForm', false)"
                    class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="saveLine" wire:loading.attr="disabled" wire:target="saveLine"
                    class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveLine">{{ $editingId ? 'Save Changes' : 'Create Line' }}</span>
                    <span wire:loading wire:target="saveLine">Saving...</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- End Create / Edit Modal --}}

    {{-- Delete Confirm Modal --}}
    @if($showDeleteConfirm)
    @php $deleteLine = $deleteId ? \App\Models\MarketLine::find($deleteId) : null; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDeleteConfirm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showDeleteConfirm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="px-6 py-6 text-center space-y-3">
                <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Delete Line?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    You are about to delete
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $deleteLine?->name ?? 'this line' }}</span>
                    ({{ $deleteLine?->code }}). This action cannot be undone.
                </p>
            </div>

            <div class="flex items-center justify-center gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showDeleteConfirm', false)"
                    class="px-5 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button wire:click="deleteLine" wire:loading.attr="disabled" wire:target="deleteLine"
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="deleteLine">Delete</span>
                    <span wire:loading wire:target="deleteLine">Deleting...</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- End Delete Confirm Modal --}}

    {{-- Detail Slide-over --}}
    @if($showDetail && $detailLine)
    @php $l = $detailLine; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDetail', false)" class="fixed inset-0 z-40 flex items-start justify-end">
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-md h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex px-2.5 py-0.5 rounded-md bg-engis-50 dark:bg-engis-900/30 text-engis-700 dark:text-engis-300 text-sm font-mono font-bold">{{ $l->code }}</span>
                        <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">{{ $l->name }}</h2>
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $l->market?->name }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="openEdit({{ $l->id }})"
                        class="px-3 py-1.5 text-xs font-semibold bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800 rounded-lg hover:bg-yellow-100 transition-colors">
                        Edit
                    </button>
                    <button wire:click="$set('showDetail', false)" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Body --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-5">

                {{-- Status badge --}}
                @php
                    $badge = match($l->status) {
                        'active'   => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                        'inactive' => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                        'closed'   => 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400',
                        default    => 'bg-gray-100 text-gray-500',
                    };
                @endphp
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $l->status === 'active' ? 'bg-green-500' : ($l->status === 'closed' ? 'bg-red-500' : 'bg-gray-400') }}"></span>
                    {{ ucfirst($l->status) }}
                </span>

                {{-- Occupancy card --}}
                @if($l->stall_count_capacity > 0)
                @php $occ = round(($l->current_stall_count / $l->stall_count_capacity) * 100); @endphp
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Occupancy</span>
                        <span class="text-sm font-bold {{ $occ >= 90 ? 'text-red-600' : ($occ >= 60 ? 'text-yellow-600' : 'text-green-600') }}">{{ $occ }}%</span>
                    </div>
                    <div class="h-2 rounded-full bg-gray-200 dark:bg-gray-700">
                        <div class="h-2 rounded-full {{ $occ >= 90 ? 'bg-red-500' : ($occ >= 60 ? 'bg-yellow-400' : 'bg-green-500') }}" style="width: {{ $occ }}%"></div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-400 mt-1.5">
                        <span>{{ $l->current_stall_count }} occupied</span>
                        <span>{{ $l->stall_count_capacity - $l->current_stall_count }} available</span>
                    </div>
                </div>
                @endif

                {{-- Details --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Details</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400">Market</dt>
                            <dd class="font-medium text-gray-800 dark:text-gray-100">{{ $l->market?->name ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400">Line Number</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $l->line_number ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400">Capacity</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $l->stall_count_capacity ?: '—' }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400">Current Stalls</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $l->current_stall_count }}</dd>
                        </div>
                        @if($l->description)
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400">Description</dt>
                            <dd class="text-gray-700 dark:text-gray-200 text-right max-w-[60%]">{{ $l->description }}</dd>
                        </div>
                        @endif
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400">Created</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $l->created_at->format('d M Y') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Quick actions --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Quick Actions</h3>
                    </div>
                    <div class="p-4 space-y-2">
                        <button wire:click="confirmDelete({{ $l->id }}); $set('showDetail', false)"
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border border-red-200 dark:border-red-800 hover:bg-red-50 dark:hover:bg-red-900/20 text-red-600 dark:text-red-400 transition-colors text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span class="text-sm font-medium">Delete Line</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @endif
    {{-- End Detail Slide-over --}}

</div>
