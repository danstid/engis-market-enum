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
    @section('page-title', 'Insurance')

    {{-- Toast --}}
    <div x-show="toast.show" x-cloak
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium min-w-[260px]"
        :class="{
            'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/40 dark:border-green-700 dark:text-green-300': toast.type === 'success',
            'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/40 dark:border-red-700 dark:text-red-300': toast.type === 'error',
            'bg-yellow-50 border-yellow-200 text-yellow-800 dark:bg-yellow-900/40 dark:border-yellow-700 dark:text-yellow-300': toast.type === 'warning',
        }">
        <svg x-show="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type !== 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false" class="opacity-60 hover:opacity-100">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-gray-100 dark:bg-gray-700">
                <svg class="w-6 h-6 text-gray-500 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Total</p>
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
                <svg class="w-6 h-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Expired</p>
                <p class="text-xl font-bold text-red-500 dark:text-red-400">{{ number_format($stats['expired']) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-yellow-50 dark:bg-yellow-900/30">
                <svg class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Pending</p>
                <p class="text-xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($stats['pending']) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gray-100 dark:bg-gray-700">
                <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Cancelled</p>
                <p class="text-xl font-bold text-gray-600 dark:text-gray-300">{{ number_format($stats['cancelled']) }}</p>
            </div>
        </div>
        <div class="stat-card {{ $stats['expiring_soon'] > 0 ? 'border-orange-200 dark:border-orange-800 bg-orange-50 dark:bg-orange-900/10' : '' }}">
            <div class="stat-icon bg-orange-50 dark:bg-orange-900/30">
                <svg class="w-6 h-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Expiring ≤30d</p>
                <p class="text-xl font-bold text-orange-600 dark:text-orange-400">{{ number_format($stats['expiring_soon']) }}</p>
            </div>
        </div>
        <div class="stat-card lg:col-span-1 col-span-2 sm:col-span-4">
            <div class="stat-icon bg-purple-50 dark:bg-purple-900/30">
                <svg class="w-6 h-6 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Active Value</p>
                @php
                    $v = $stats['total_value'];
                    $formatted = $v >= 1_000_000_000 ? '₦' . number_format($v / 1_000_000_000, 1) . 'B'
                        : ($v >= 1_000_000 ? '₦' . number_format($v / 1_000_000, 1) . 'M'
                        : ($v >= 1_000     ? '₦' . number_format($v / 1_000, 1) . 'K'
                        : '₦' . number_format($v, 0)));
                @endphp
                <p class="text-xl font-bold text-purple-600 dark:text-purple-400">{{ $formatted }}</p>
            </div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="flex flex-wrap items-center gap-2 mb-4">
        {{-- Search --}}
        <div class="relative flex-1 min-w-[220px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search shop #, owner, policy number..."
                class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500">
        </div>
        {{-- Status --}}
        <select wire:model.live="filterStatus" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="expired">Expired</option>
            <option value="pending">Pending</option>
            <option value="cancelled">Cancelled</option>
        </select>
        {{-- Year --}}
        <select wire:model.live="filterYear" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Years</option>
            @foreach($this->years as $year)
            <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>
        {{-- Market --}}
        <select wire:model.live="filterMarket" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Markets</option>
            @foreach($this->markets as $market)
            <option value="{{ $market->id }}">{{ $market->name }}</option>
            @endforeach
        </select>
        {{-- Clear --}}
        @if($search || $filterStatus || $filterYear || $filterMarket)
        <button wire:click="$set('search',''); $set('filterStatus',''); $set('filterYear',''); $set('filterMarket','')"
            class="text-xs text-red-500 hover:text-red-700 underline whitespace-nowrap">Clear</button>
        @endif
        {{-- Expire overdue --}}
        @if($stats['active'] > 0)
        <button wire:click="expireOverdue"
            wire:confirm="Mark all active policies with past expiry dates as expired?"
            class="flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-orange-700 dark:text-orange-300 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded-lg hover:bg-orange-100 transition-colors ml-auto shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Expire Overdue
        </button>
        @endif
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        @php $th = fn($col, $label) => ['col' => $col, 'label' => $label, 'active' => $sortBy === $col, 'dir' => $sortDir]; @endphp
                        @foreach([
                            $th('created_at',    'Issued'),
                            $th('shop_id',       'Shop / Owner'),
                            $th('year',          'Year'),
                            $th('policy_number', 'Policy #'),
                            $th('provider_name', 'Provider'),
                            $th('amount',        'Premium'),
                            $th('expiry_date',   'Expires'),
                            $th('status',        'Status'),
                        ] as $h)
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sort('{{ $h['col'] }}')"
                                class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wide
                                    {{ $h['active'] ? 'text-engis-600 dark:text-engis-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700' }}">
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
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($records as $record)
                    @php
                        $daysLeft = $record->days_until_expiry;
                        $isExpiringSoon = $record->status === 'active' && $daysLeft <= 30 && $daysLeft > 0;
                        $isExpired = $record->status === 'active' && $daysLeft === 0;
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors {{ $isExpiringSoon ? 'bg-orange-50/40 dark:bg-orange-900/5' : '' }}">

                        <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            {{ $record->created_at->format('d M Y') }}
                        </td>

                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $record->shop?->owner_name ?? '—' }}</p>
                            <p class="text-xs font-mono text-gray-400">{{ $record->shop?->shop_number ?? '—' }}</p>
                            <p class="text-xs text-gray-400">{{ $record->shop?->market?->name ?? '—' }}</p>
                        </td>

                        <td class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">
                            {{ $record->year }}
                        </td>

                        <td class="px-4 py-3">
                            @if($record->policy_number)
                            <span class="font-mono text-xs text-gray-600 dark:text-gray-300">{{ $record->policy_number }}</span>
                            @else
                            <span class="text-xs text-gray-400 italic">—</span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                            {{ $record->provider_name ?? '—' }}
                        </td>

                        <td class="px-4 py-3 font-mono font-semibold text-gray-800 dark:text-gray-100 whitespace-nowrap">
                            ₦{{ number_format($record->amount, 2) }}
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <p class="text-xs text-gray-600 dark:text-gray-300">{{ $record->expiry_date->format('d M Y') }}</p>
                            @if($record->status === 'active')
                                @if($daysLeft === 0)
                                <p class="text-xs text-red-500 font-semibold">Expired today</p>
                                @elseif($isExpiringSoon)
                                <p class="text-xs text-orange-500 font-semibold">{{ $daysLeft }}d left</p>
                                @else
                                <p class="text-xs text-gray-400">{{ $daysLeft }}d left</p>
                                @endif
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            @php
                                $badge = match($record->status) {
                                    'active'    => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'expired'   => 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400',
                                    'pending'   => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                    'cancelled' => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                                    default     => 'bg-gray-100 text-gray-500',
                                };
                            @endphp
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="openDetail({{ $record->id }})" title="View"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                <button wire:click="openEdit({{ $record->id }})" title="Edit"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                @if($record->status === 'active')
                                <button wire:click="confirmCancel({{ $record->id }})" title="Cancel"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                </button>
                                @endif
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No insurance records found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex items-center justify-between px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Rows per page:</span>
                <select wire:model.live="perPage" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1">
                    <option value="25">25</option><option value="50">50</option><option value="100">100</option>
                </select>
            </div>
            <div>{{ $records->links() }}</div>
        </div>
    </div>

    {{-- ── Detail Slide-over ──────────────────────────────────────────────── --}}
    @if($showDetail && $this->detailRecord)
    @php $r = $this->detailRecord; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDetail', false)" class="fixed inset-0 z-40 flex items-start justify-end">
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Insurance Detail</h2>
                    <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $r->policy_number ?? 'No policy number' }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="openEdit({{ $r->id }})"
                        class="px-3 py-1.5 text-xs font-semibold bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                        Edit
                    </button>
                    <button wire:click="$set('showDetail', false)" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-6 space-y-5">

                {{-- Status badge + expiry indicator --}}
                <div class="flex flex-wrap gap-2">
                    @php
                        $sb = match($r->status) {
                            'active'    => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                            'expired'   => 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400',
                            'pending'   => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                            'cancelled' => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                            default     => 'bg-gray-100 text-gray-500',
                        };
                    @endphp
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $sb }}">{{ ucfirst($r->status) }}</span>
                    @if($r->status === 'active' && $r->days_until_expiry <= 30)
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300">
                        Expires in {{ $r->days_until_expiry }}d
                    </span>
                    @endif
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-engis-100 text-engis-700 dark:bg-engis-900/40 dark:text-engis-300">
                        {{ $r->year }}
                    </span>
                </div>

                {{-- Premium --}}
                <div class="bg-green-50 dark:bg-green-900/20 rounded-2xl p-4 text-center border border-green-100 dark:border-green-900">
                    <p class="text-3xl font-bold text-green-700 dark:text-green-300">₦{{ number_format($r->amount, 2) }}</p>
                    <p class="text-xs text-gray-400 mt-1">Insurance Premium</p>
                </div>

                {{-- Coverage period --}}
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 text-center">
                        <p class="text-xs text-gray-400 mb-1">Start Date</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-100">{{ $r->start_date->format('d M Y') }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 text-center">
                        <p class="text-xs text-gray-400 mb-1">Expiry Date</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-100">{{ $r->expiry_date->format('d M Y') }}</p>
                    </div>
                </div>

                {{-- Shop --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Shop</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Owner</dt><dd class="font-semibold text-gray-800 dark:text-gray-100">{{ $r->shop?->owner_name ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Shop #</dt><dd class="font-mono text-gray-700 dark:text-gray-200">{{ $r->shop?->shop_number ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Market</dt><dd class="text-gray-700 dark:text-gray-200">{{ $r->shop?->market?->name ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Line</dt><dd class="text-gray-700 dark:text-gray-200">{{ $r->shop?->line?->name ?? '—' }}</dd></div>
                    </dl>
                </div>

                {{-- Policy --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Policy</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Policy #</dt><dd class="font-mono text-gray-700 dark:text-gray-200">{{ $r->policy_number ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Provider</dt><dd class="text-gray-700 dark:text-gray-200">{{ $r->provider_name ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Linked Bill</dt><dd class="font-mono text-gray-700 dark:text-gray-200">{{ $r->bill?->bill_number ?? '—' }}</dd></div>
                    </dl>
                </div>

                {{-- Cancel button --}}
                @if($r->status === 'active')
                <button wire:click="confirmCancel({{ $r->id }})"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-red-700 dark:text-red-400 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl hover:bg-red-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    Cancel Insurance
                </button>
                @endif

            </div>
        </div>
    </div>
    @endif

    {{-- ── Edit Modal ─────────────────────────────────────────────────────── --}}
    @if($showEditForm)
    <div x-data x-on:keydown.escape.window="$wire.set('showEditForm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showEditForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Edit Insurance Record</h2>
                <button wire:click="$set('showEditForm', false)" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Provider Name</label>
                    <input type="text" wire:model="form_provider" placeholder="e.g. AIICO Insurance Plc"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('form_provider') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Policy Number</label>
                    <input type="text" wire:model="form_policy_no" placeholder="e.g. POL-AIICO-2026-123456"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 font-mono">
                    @error('form_policy_no') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Start Date <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="form_start_date"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_start_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Expiry Date <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="form_expiry_date"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_expiry_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                    <select wire:model="form_status"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="expired">Expired</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showEditForm', false)" class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">Cancel</button>
                <button wire:click="saveRecord" wire:loading.attr="disabled" wire:target="saveRecord"
                    class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveRecord">Save Changes</span>
                    <span wire:loading wire:target="saveRecord">Saving…</span>
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- ── Cancel Confirm Modal ───────────────────────────────────────────── --}}
    @if($cancelId)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('cancelId', null)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-6 text-center space-y-3">
                <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Cancel Insurance?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">This will mark the policy as cancelled. This action cannot be undone.</p>
            </div>
            <div class="flex items-center justify-center gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('cancelId', null)" class="px-5 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">Keep</button>
                <button wire:click="cancelRecord" wire:loading.attr="disabled" wire:target="cancelRecord"
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="cancelRecord">Cancel Policy</span>
                    <span wire:loading wire:target="cancelRecord">Cancelling…</span>
                </button>
            </div>
        </div>
    </div>
    @endif

</div>
