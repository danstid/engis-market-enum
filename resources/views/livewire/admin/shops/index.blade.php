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
    @section('page-title', 'Shop Registry')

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
            <div class="stat-icon bg-engis-50 dark:bg-engis-900/30">
                <svg class="w-6 h-6 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Total Shops</p>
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
            <div class="stat-icon bg-yellow-50 dark:bg-yellow-900/30">
                <svg class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Inactive</p>
                <p class="text-xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($stats['inactive']) }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-red-50 dark:bg-red-900/30">
                <svg class="w-6 h-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Closed</p>
                <p class="text-xl font-bold text-red-500 dark:text-red-400">{{ number_format($stats['closed']) }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-blue-50 dark:bg-blue-900/30">
                <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Enumerated</p>
                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($stats['enumerated']) }}</p>
            </div>
        </div>

    </div>
    {{-- End Stats Row --}}

    {{-- Toolbar --}}
    <div class="flex flex-wrap items-center gap-2 mb-4">

        {{-- Search --}}
        <div class="relative flex-1 min-w-[220px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Search shop #, owner, phone, business..."
                class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500">
        </div>

        {{-- Market filter --}}
        <select wire:model.live="filterMarket"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Markets</option>
            @foreach($markets as $market)
            <option value="{{ $market->id }}">{{ $market->name }}</option>
            @endforeach
        </select>

        {{-- Line filter (cascades from market) --}}
        <select wire:model.live="filterLine"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2"
            @disabled(!$filterMarket)>
            <option value="">All Lines</option>
            @foreach($filterLines as $line)
            <option value="{{ $line->id }}">{{ $line->name }} ({{ $line->code }})</option>
            @endforeach
        </select>

        {{-- Category filter --}}
        <select wire:model.live="filterCategory"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>

        {{-- Status filter --}}
        <select wire:model.live="filterStatus"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="closed">Closed</option>
        </select>

        {{-- Clear --}}
        @if($search || $filterMarket || $filterLine || $filterCategory || $filterStatus)
        <button wire:click="$set('search',''); $set('filterMarket',''); $set('filterLine',''); $set('filterCategory',''); $set('filterStatus','')"
            class="text-xs text-red-500 hover:text-red-700 underline whitespace-nowrap">
            Clear filters
        </button>
        @endif

        {{-- View toggle --}}
        <div class="flex rounded-xl border border-gray-300 dark:border-gray-600 overflow-hidden ml-auto">
            <button wire:click="$set('view','table')"
                class="px-3 py-2 text-sm transition-colors {{ $view === 'table' ? 'bg-engis-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M10 4v16M6 4h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
            </button>
            <button wire:click="$set('view','map')"
                class="px-3 py-2 text-sm transition-colors {{ $view === 'map' ? 'bg-engis-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            </button>
        </div>

        {{-- Export --}}
        <button wire:click="exportCsv" wire:loading.attr="disabled" wire:target="exportCsv"
            class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export
        </button>

    </div>
    {{-- End Toolbar --}}

    {{-- Bulk action bar --}}
    @if(count($selected) > 0)
    <div class="flex items-center gap-3 px-4 py-2.5 mb-4 bg-engis-50 dark:bg-engis-900/20 border border-engis-200 dark:border-engis-800 rounded-xl">
        <span class="text-sm font-semibold text-engis-700 dark:text-engis-300">{{ count($selected) }} selected</span>
        <div class="flex items-center gap-2 ml-auto">
            <select wire:model="bulkAction"
                class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
                <option value="">Bulk Action...</option>
                <option value="activate">Activate</option>
                <option value="deactivate">Deactivate</option>
                <option value="export">Export Selected</option>
            </select>
            <button wire:click="applyBulkAction"
                class="px-3 py-1.5 text-sm font-semibold bg-engis-600 text-white rounded-lg hover:bg-engis-700 transition-colors">
                Apply
            </button>
            <button wire:click="$set('selected',[]); $set('selectAll',false)"
                class="px-3 py-1.5 text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-200">
                Clear
            </button>
        </div>
    </div>
    @endif

    {{-- Table View --}}
    @if($view === 'table')
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="overflow-x-auto relative">

            {{-- Loading overlay --}}
            <div wire:loading.delay wire:target="search,filterMarket,filterLine,filterCategory,filterStatus,sort,perPage"
                class="absolute inset-0 bg-white/60 dark:bg-gray-800/60 z-10 flex items-center justify-center rounded-2xl">
                <svg class="w-6 h-6 animate-spin text-engis-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
            </div>

            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-4 py-3 w-8">
                            <input type="checkbox" wire:model.live="selectAll"
                                class="rounded border-gray-300 dark:border-gray-600 text-engis-600 focus:ring-engis-500">
                        </th>
                        @php
                            $th = fn($col, $label) => ['col' => $col, 'label' => $label, 'active' => $sortBy === $col, 'dir' => $sortDir];
                        @endphp
                        @foreach([
                            $th('shop_number',    'Shop #'),
                            $th('owner_name',     'Owner'),
                            $th('market_id',      'Market'),
                            $th('shop_category_id', 'Category'),
                            $th('enumeration_date', 'Enumerated'),
                            $th('created_at',     'Registered'),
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
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($shops as $shop)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">

                        <td class="px-4 py-3">
                            <input type="checkbox" wire:model.live="selected" value="{{ $shop->id }}"
                                class="rounded border-gray-300 dark:border-gray-600 text-engis-600 focus:ring-engis-500">
                        </td>

                        <td class="px-4 py-3">
                            <span class="font-mono text-xs font-semibold text-engis-700 dark:text-engis-300 bg-engis-50 dark:bg-engis-900/30 px-2 py-0.5 rounded-md">
                                {{ $shop->shop_number }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $shop->owner_name }}</p>
                            <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $shop->owner_phone }}</p>
                            @if($shop->business_name)
                            <p class="text-xs text-gray-400 mt-0.5 italic">{{ $shop->business_name }}</p>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <p class="text-sm text-gray-700 dark:text-gray-200">{{ $shop->market?->name ?? '—' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $shop->line?->name ?? '—' }}</p>
                        </td>

                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-md bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium">
                                {{ $shop->category?->name ?? '—' }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            @if($shop->enumeration_date)
                            <span class="inline-flex items-center gap-1 text-green-600 dark:text-green-400">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                {{ \Carbon\Carbon::parse($shop->enumeration_date)->format('d M Y') }}
                            </span>
                            @else
                            <span class="text-gray-400">—</span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-xs text-gray-400 whitespace-nowrap">
                            {{ $shop->created_at->format('d M Y') }}
                        </td>

                        <td class="px-4 py-3">
                            @php
                                $badge = match($shop->status) {
                                    'active'   => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'inactive' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                    'closed'   => 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400',
                                    default    => 'bg-gray-100 text-gray-500',
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $shop->status === 'active' ? 'bg-green-500' : ($shop->status === 'closed' ? 'bg-red-500' : 'bg-yellow-400') }}"></span>
                                {{ ucfirst($shop->status) }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="openDetail({{ $shop->id }})" title="View"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <button wire:click="openEdit({{ $shop->id }})" title="Edit"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button wire:click="confirmDelete({{ $shop->id }})" title="Delete"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No shops found.</p>
                            @if($search || $filterMarket || $filterLine || $filterCategory || $filterStatus)
                            <button wire:click="$set('search',''); $set('filterMarket',''); $set('filterLine',''); $set('filterCategory',''); $set('filterStatus','')"
                                class="mt-2 text-xs text-engis-600 dark:text-engis-400 underline">Clear filters</button>
                            @endif
                            <p class="text-xs text-gray-400 mt-3">Shops are enumerated via the mobile field app.</p>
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
            <div>{{ $shops->links() }}</div>
        </div>
    </div>
    @endif
    {{-- End Table View --}}

    {{-- Map View --}}
    @if($view === 'map')
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">Shop Locations</p>
            <span class="text-xs text-gray-400">{{ count($mapData) }} shops with GPS data</span>
        </div>
        <div id="shopsMap" class="h-[600px] w-full"></div>
    </div>

    @push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
    (function() {
        const mapData = @json($mapData);
        const map = L.map('shopsMap').setView([6.4698, 7.5093], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        const colors = { active: '#16a34a', inactive: '#ca8a04', closed: '#dc2626' };

        mapData.forEach(function(shop) {
            if (!shop.lat || !shop.lng) return;
            const color = colors[shop.status] || '#6b7280';
            const marker = L.circleMarker([shop.lat, shop.lng], {
                radius: 7, fillColor: color, color: '#fff',
                weight: 1.5, opacity: 1, fillOpacity: 0.85
            }).addTo(map);
            marker.bindPopup(`
                <div style="min-width:160px">
                    <p style="font-weight:700;font-size:13px">${shop.shop_number}</p>
                    <p style="font-size:12px;color:#555">${shop.owner_name}</p>
                    <p style="font-size:11px;color:#888">${shop.market} · ${shop.category || ''}</p>
                    <span style="font-size:11px;color:${color};font-weight:600">${shop.status.toUpperCase()}</span>
                </div>
            `);
        });
    })();
    </script>
    @endpush
    @endif
    {{-- End Map View --}}

    {{-- Edit Modal (admin corrections only) --}}
    @if($showForm)
    <div x-data x-on:keydown.escape.window="$wire.set('showForm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-2xl bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Edit Shop Record</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Admin correction — shop number and QR code are not changed</p>
                </div>
                <button wire:click="$set('showForm', false)" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4 max-h-[70vh] overflow-y-auto">

                {{-- Market + Line --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Market <span class="text-red-500">*</span></label>
                        <select wire:model.live="form_market_id"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="">-- Select Market --</option>
                            @foreach($markets as $m)
                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                        @error('form_market_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Line <span class="text-red-500">*</span></label>
                        <select wire:model="form_line_id"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500"
                            @disabled(!$form_market_id)>
                            <option value="">-- Select Line --</option>
                            @foreach($formLines as $l)
                            <option value="{{ $l->id }}">{{ $l->name }}</option>
                            @endforeach
                        </select>
                        @error('form_line_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Category <span class="text-red-500">*</span></label>
                    <select wire:model="form_category_id"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                        @endforeach
                    </select>
                    @error('form_category_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Owner name + phone --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Owner Name <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_owner_name"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_owner_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Phone <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_owner_phone" placeholder="08012345678"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_owner_phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Email + NIN --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Email</label>
                        <input type="email" wire:model="form_owner_email"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_owner_email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">NIN</label>
                        <input type="text" wire:model="form_owner_nin" maxlength="11"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    </div>
                </div>

                {{-- Business name --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Business Name</label>
                    <input type="text" wire:model="form_business_name"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                </div>

                {{-- Dimensions + Status --}}
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Length (m) <span class="text-red-500">*</span></label>
                        <input type="number" wire:model="form_length" min="0.1" step="0.1"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_length') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Width (m) <span class="text-red-500">*</span></label>
                        <input type="number" wire:model="form_width" min="0.1" step="0.1"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_width') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                        <select wire:model="form_status"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>

            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showForm', false)"
                    class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button wire:click="saveShop" wire:loading.attr="disabled" wire:target="saveShop"
                    class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveShop">Save Changes</span>
                    <span wire:loading wire:target="saveShop">Saving...</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- End Edit Modal --}}

    {{-- Delete Confirm Modal --}}
    @if($showDeleteConfirm)
    @php $deleteShop = $deleteShopId ? \App\Models\Shop::find($deleteShopId) : null; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDeleteConfirm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showDeleteConfirm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-6 text-center space-y-3">
                <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Delete Shop?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Delete <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $deleteShop?->shop_number }}</span>
                    — {{ $deleteShop?->owner_name }}? This cannot be undone.
                </p>
            </div>
            <div class="flex justify-center gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showDeleteConfirm', false)"
                    class="px-5 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button wire:click="deleteShop" wire:loading.attr="disabled"
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="deleteShop">Delete</span>
                    <span wire:loading wire:target="deleteShop">Deleting...</span>
                </button>
            </div>
        </div>
    </div>
    @endif
    {{-- End Delete Confirm Modal --}}

    {{-- Detail Slide-over --}}
    @if($showDetail && $detailShop)
    @php $s = $detailShop; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDetail', false)" class="fixed inset-0 z-40 flex items-start justify-end">
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <span class="font-mono font-bold text-engis-700 dark:text-engis-300 bg-engis-50 dark:bg-engis-900/30 px-2.5 py-1 rounded-lg text-sm">{{ $s->shop_number }}</span>
                    <p class="text-sm font-bold text-gray-800 dark:text-gray-100 mt-1">{{ $s->owner_name }}</p>
                    <p class="text-xs text-gray-400">{{ $s->owner_phone }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="openEdit({{ $s->id }})"
                        class="px-3 py-1.5 text-xs font-semibold bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800 rounded-lg hover:bg-yellow-100 transition-colors">
                        Edit
                    </button>
                    <button wire:click="$set('showDetail', false)" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Tabs --}}
            <div x-data="{ tab: 'info' }" class="flex-1 flex flex-col overflow-hidden">
                <div class="flex border-b border-gray-200 dark:border-gray-700 shrink-0 px-4">
                    @foreach(['info' => 'Info', 'bills' => 'Bills', 'payments' => 'Payments', 'photos' => 'Photos'] as $key => $label)
                    <button @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'border-engis-500 text-engis-600 dark:text-engis-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:hover:text-gray-200'"
                        class="px-4 py-3 text-xs font-semibold border-b-2 -mb-px transition-colors">
                        {{ $label }}
                    </button>
                    @endforeach
                </div>

                <div class="flex-1 overflow-y-auto p-5 space-y-4">

                    {{-- Info tab --}}
                    <div x-show="tab === 'info'" class="space-y-4">

                        {{-- Status + badges --}}
                        <div class="flex flex-wrap gap-2">
                            @php
                                $badge = match($s->status) {
                                    'active'   => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'inactive' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                    'closed'   => 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400',
                                    default    => 'bg-gray-100 text-gray-500',
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $s->status === 'active' ? 'bg-green-500' : ($s->status === 'closed' ? 'bg-red-500' : 'bg-yellow-400') }}"></span>
                                {{ ucfirst($s->status) }}
                            </span>
                            @if($s->activeInsurance)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Insured
                            </span>
                            @endif
                        </div>

                        {{-- Core info --}}
                        <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                            <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                                <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Shop Details</h3>
                            </div>
                            <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                                <div class="flex justify-between px-4 py-2.5 text-sm">
                                    <dt class="text-gray-400">Market</dt>
                                    <dd class="font-medium text-gray-800 dark:text-gray-100">{{ $s->market?->name ?? '—' }}</dd>
                                </div>
                                <div class="flex justify-between px-4 py-2.5 text-sm">
                                    <dt class="text-gray-400">Line</dt>
                                    <dd class="text-gray-700 dark:text-gray-200">{{ $s->line?->name ?? '—' }} ({{ $s->line?->code }})</dd>
                                </div>
                                <div class="flex justify-between px-4 py-2.5 text-sm">
                                    <dt class="text-gray-400">Category</dt>
                                    <dd class="text-gray-700 dark:text-gray-200">{{ $s->category?->name ?? '—' }}</dd>
                                </div>
                                <div class="flex justify-between px-4 py-2.5 text-sm">
                                    <dt class="text-gray-400">Dimensions</dt>
                                    <dd class="font-mono text-gray-700 dark:text-gray-200">{{ $s->dimensions_length }}m × {{ $s->dimensions_width }}m ({{ $s->floor_area }}m²)</dd>
                                </div>
                                @if($s->business_name)
                                <div class="flex justify-between px-4 py-2.5 text-sm">
                                    <dt class="text-gray-400">Business</dt>
                                    <dd class="text-gray-700 dark:text-gray-200">{{ $s->business_name }}</dd>
                                </div>
                                @endif
                                @if($s->owner_email)
                                <div class="flex justify-between px-4 py-2.5 text-sm">
                                    <dt class="text-gray-400">Email</dt>
                                    <dd class="text-gray-700 dark:text-gray-200">{{ $s->owner_email }}</dd>
                                </div>
                                @endif
                                @if($s->owner_nin)
                                <div class="flex justify-between px-4 py-2.5 text-sm">
                                    <dt class="text-gray-400">NIN</dt>
                                    <dd class="font-mono text-gray-700 dark:text-gray-200">{{ $s->owner_nin }}</dd>
                                </div>
                                @endif
                                <div class="flex justify-between px-4 py-2.5 text-sm">
                                    <dt class="text-gray-400">Enumeration Date</dt>
                                    <dd class="text-gray-700 dark:text-gray-200">{{ $s->enumeration_date?->format('d M Y') ?? '—' }}</dd>
                                </div>
                                @if($s->enumerator)
                                <div class="flex justify-between px-4 py-2.5 text-sm">
                                    <dt class="text-gray-400">Enumerator</dt>
                                    <dd class="text-gray-700 dark:text-gray-200">{{ $s->enumerator->user?->name ?? '—' }}</dd>
                                </div>
                                @endif
                            </dl>
                        </div>

                    </div>

                    {{-- Bills tab --}}
                    <div x-show="tab === 'bills'" class="space-y-2">
                        @forelse($s->bills ?? [] as $bill)
                        <div class="flex items-center justify-between p-3 rounded-xl border border-gray-200 dark:border-gray-700">
                            <div>
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $bill->bill_number ?? 'Bill #'.$bill->id }}</p>
                                <p class="text-xs text-gray-400">{{ $bill->year }} · Due {{ $bill->due_date?->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-800 dark:text-gray-100 font-mono">₦{{ number_format($bill->total_amount, 0) }}</p>
                                <span class="text-xs px-2 py-0.5 rounded-full font-semibold
                                    {{ match($bill->status) {
                                        'paid'    => 'bg-green-100 text-green-700',
                                        'partial' => 'bg-yellow-100 text-yellow-700',
                                        'overdue' => 'bg-red-100 text-red-600',
                                        default   => 'bg-gray-100 text-gray-500'
                                    } }}">
                                    {{ ucfirst($bill->status) }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-8">No bills found.</p>
                        @endforelse
                    </div>

                    {{-- Payments tab --}}
                    <div x-show="tab === 'payments'" class="space-y-2">
                        @forelse($s->payments ?? [] as $payment)
                        <div class="flex items-center justify-between p-3 rounded-xl border border-gray-200 dark:border-gray-700">
                            <div>
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $payment->reference ?? 'REF-'.$payment->id }}</p>
                                <p class="text-xs text-gray-400">{{ $payment->created_at->format('d M Y') }} · {{ ucfirst($payment->method ?? 'cash') }}</p>
                            </div>
                            <p class="text-sm font-bold text-green-600 dark:text-green-400 font-mono">₦{{ number_format($payment->amount, 0) }}</p>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-8">No payments found.</p>
                        @endforelse
                    </div>

                    {{-- Photos tab --}}
                    <div x-show="tab === 'photos'">
                        @if($s->photos && $s->photos->isNotEmpty())
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($s->photos as $photo)
                            <div class="relative group rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                                <img src="{{ Storage::url($photo->path) }}" alt="Shop photo" class="w-full h-36 object-cover">
                                <button wire:click="deletePhoto({{ $photo->id }})"
                                    wire:confirm="Remove this photo?"
                                    class="absolute top-2 right-2 p-1 rounded-full bg-red-600 text-white opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-sm text-gray-400 text-center py-8">No photos available.</p>
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </div>
    @endif
    {{-- End Detail Slide-over --}}

</div>
