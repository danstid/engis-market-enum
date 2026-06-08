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
    @section('page-title', 'Shop Categories')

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
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">

        <div class="stat-card">
            <div class="stat-icon bg-engis-50 dark:bg-engis-900/30">
                <svg class="w-6 h-6 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Categories</p>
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

        <div class="stat-card">
            <div class="stat-icon bg-blue-50 dark:bg-blue-900/30">
                <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Total Shops</p>
                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($stats['totalShops']) }}</p>
            </div>
        </div>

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

        <select wire:model.live="filterStatus"
            class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>

        @if($search || $filterStatus)
        <button wire:click="$set('search',''); $set('filterStatus','')"
            class="text-xs text-red-500 hover:text-red-700 underline whitespace-nowrap">
            Clear filters
        </button>
        @endif

        <button wire:click="openCreate"
            class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors ml-auto shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Category
        </button>

    </div>
    {{-- End Filters Toolbar --}}

    {{-- Categories Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="overflow-x-auto relative">

            {{-- Loading overlay --}}
            <div wire:loading.delay wire:target="search,filterStatus,sort,perPage"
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
                            $th('code',                  'Code'),
                            $th('name',                  'Name'),
                            $th('base_rent_amount',      'Base Rent'),
                            $th('base_insurance_amount', 'Insurance'),
                            $th('shops_count',           'Shops'),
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
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Total Fee</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($categories as $cat)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">

                        <td class="px-4 py-3">
                            <span class="inline-flex px-2.5 py-0.5 rounded-md bg-engis-50 dark:bg-engis-900/30 text-engis-700 dark:text-engis-300 text-xs font-mono font-bold">
                                {{ $cat->code }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $cat->name }}</p>
                            @if($cat->description)
                            <p class="text-xs text-gray-400 truncate max-w-xs mt-0.5">{{ $cat->description }}</p>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 font-mono text-sm">
                            ₦{{ number_format($cat->base_rent_amount, 0) }}
                        </td>

                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 font-mono text-sm">
                            ₦{{ number_format($cat->base_insurance_amount, 0) }}
                        </td>

                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-bold">
                                {{ $cat->shops_count }}
                            </span>
                        </td>

                        <td class="px-4 py-3 font-mono text-sm font-semibold text-gray-800 dark:text-gray-100">
                            ₦{{ number_format((float)$cat->base_rent_amount + (float)$cat->base_insurance_amount, 0) }}
                        </td>

                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold
                                {{ $cat->status === 'active'
                                    ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300'
                                    : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $cat->status === 'active' ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ ucfirst($cat->status) }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="openDetail({{ $cat->id }})" title="View"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <button wire:click="openEdit({{ $cat->id }})" title="Edit"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button wire:click="confirmDelete({{ $cat->id }})" title="Delete"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No categories found.</p>
                            @if($search || $filterStatus)
                            <button wire:click="$set('search',''); $set('filterStatus','')"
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
            <div>{{ $categories->links() }}</div>
        </div>
    </div>
    {{-- End Categories Table --}}

    {{-- Create / Edit Modal --}}
    @if($showForm)
    <div x-data x-on:keydown.escape.window="$wire.set('showForm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">{{ $editingId ? 'Edit Category' : 'Add Category' }}</h2>
                <button wire:click="$set('showForm', false)" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4">

                {{-- Name + Code --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_name" placeholder="e.g. Foodstuff"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Code <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_code" placeholder="e.g. FOOD"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 uppercase">
                        @error('form_code') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Description</label>
                    <input type="text" wire:model="form_description" placeholder="Optional description"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                </div>

                {{-- Base Rent + Insurance --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Base Rent (₦) <span class="text-red-500">*</span></label>
                        <input type="number" wire:model="form_base_rent" min="0" step="0.01" placeholder="0.00"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_base_rent') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Insurance (₦) <span class="text-red-500">*</span></label>
                        <input type="number" wire:model="form_base_ins" min="0" step="0.01" placeholder="0.00"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_base_ins') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Total fee preview --}}
                @if($form_base_rent || $form_base_ins)
                <div class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-engis-50 dark:bg-engis-900/20 border border-engis-200 dark:border-engis-800">
                    <span class="text-sm text-engis-700 dark:text-engis-300 font-medium">Total Annual Fee</span>
                    <span class="text-sm font-bold text-engis-700 dark:text-engis-300 font-mono">
                        ₦{{ number_format((float)($form_base_rent ?: 0) + (float)($form_base_ins ?: 0), 0) }}
                    </span>
                </div>
                @endif

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                    <select wire:model="form_status"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showForm', false)"
                    class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="saveCategory" wire:loading.attr="disabled" wire:target="saveCategory"
                    class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveCategory">{{ $editingId ? 'Save Changes' : 'Create Category' }}</span>
                    <span wire:loading wire:target="saveCategory">Saving...</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- End Create / Edit Modal --}}

    {{-- Delete Confirm Modal --}}
    @if($showDeleteConfirm)
    @php $deleteCat = $deleteId ? \App\Models\ShopCategory::withCount('shops')->find($deleteId) : null; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDeleteConfirm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showDeleteConfirm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="px-6 py-6 text-center space-y-3">
                <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Delete Category?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    You are about to delete
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $deleteCat?->name ?? 'this category' }}</span>.
                    @if($deleteCat?->shops_count > 0)
                    <span class="block mt-1 text-red-500 font-medium">⚠ This category has {{ $deleteCat->shops_count }} assigned shops and cannot be deleted.</span>
                    @else
                    This action cannot be undone.
                    @endif
                </p>
            </div>

            <div class="flex items-center justify-center gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showDeleteConfirm', false)"
                    class="px-5 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                @if(!$deleteCat?->shops_count)
                <button wire:click="deleteCategory" wire:loading.attr="disabled" wire:target="deleteCategory"
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="deleteCategory">Delete</span>
                    <span wire:loading wire:target="deleteCategory">Deleting...</span>
                </button>
                @endif
            </div>

        </div>
    </div>
    @endif
    {{-- End Delete Confirm Modal --}}

    {{-- Detail Slide-over --}}
    @if($showDetail && $detailCategory)
    @php $c = $detailCategory; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDetail', false)" class="fixed inset-0 z-40 flex items-start justify-end">
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-md h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div class="flex items-center gap-3">
                    <span class="inline-flex px-3 py-1 rounded-lg bg-engis-50 dark:bg-engis-900/30 text-engis-700 dark:text-engis-300 text-sm font-mono font-bold">{{ $c->code }}</span>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">{{ $c->name }}</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="openEdit({{ $c->id }})"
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

                {{-- Status --}}
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold
                    {{ $c->status === 'active' ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $c->status === 'active' ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                    {{ ucfirst($c->status) }}
                </span>

                {{-- Fee summary cards --}}
                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-3 text-center">
                        <p class="text-xs text-gray-400 mb-1">Base Rent</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-100 font-mono">₦{{ number_format($c->base_rent_amount, 0) }}</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-3 text-center">
                        <p class="text-xs text-gray-400 mb-1">Insurance</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-100 font-mono">₦{{ number_format($c->base_insurance_amount, 0) }}</p>
                    </div>
                    <div class="rounded-xl border border-engis-200 dark:border-engis-800 bg-engis-50 dark:bg-engis-900/20 p-3 text-center">
                        <p class="text-xs text-engis-500 mb-1">Total</p>
                        <p class="text-sm font-bold text-engis-700 dark:text-engis-300 font-mono">₦{{ number_format((float)$c->base_rent_amount + (float)$c->base_insurance_amount, 0) }}</p>
                    </div>
                </div>

                {{-- Details --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Details</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        @if($c->description)
                        <div class="px-4 py-3 text-sm">
                            <dt class="text-gray-400 mb-1">Description</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $c->description }}</dd>
                        </div>
                        @endif
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400">Assigned Shops</dt>
                            <dd class="font-bold text-blue-600 dark:text-blue-400">{{ $c->shops_count }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400">Created</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $c->created_at->format('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-400">Last Updated</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $c->updated_at->format('d M Y') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Quick actions --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Quick Actions</h3>
                    </div>
                    <div class="p-4">
                        <button wire:click="confirmDelete({{ $c->id }}); $set('showDetail', false)"
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border border-red-200 dark:border-red-800 hover:bg-red-50 dark:hover:bg-red-900/20 text-red-600 dark:text-red-400 transition-colors text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span class="text-sm font-medium">Delete Category</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @endif
    {{-- End Detail Slide-over --}}

</div>
