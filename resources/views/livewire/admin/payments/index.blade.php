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
    @section('page-title', 'Payments')

    {{-- Toast --}}
    <div x-show="toast.show" x-cloak
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium min-w-[260px]"
        :class="{
            'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/40 dark:border-green-700 dark:text-green-300': toast.type === 'success',
            'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/40 dark:border-red-700 dark:text-red-300': toast.type === 'error',
        }">
        <svg x-show="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type === 'error'"   class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false" class="opacity-60 hover:opacity-100">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-engis-50 dark:bg-engis-900/30">
                <svg class="w-6 h-6 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Total</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($stats['total']) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-50 dark:bg-green-900/30">
                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Today</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($stats['today']) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-blue-50 dark:bg-blue-900/30">
                <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Online</p>
                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($stats['online']) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gray-100 dark:bg-gray-700">
                <svg class="w-6 h-6 text-gray-500 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Offline</p>
                <p class="text-xl font-bold text-gray-700 dark:text-gray-200">{{ number_format($stats['offline']) }}</p>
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
        <div class="stat-card lg:col-span-1 col-span-2 sm:col-span-3">
            <div class="stat-icon bg-purple-50 dark:bg-purple-900/30">
                <svg class="w-6 h-6 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Revenue</p>
                <p class="text-xl font-bold text-purple-600 dark:text-purple-400">₦{{ number_format($stats['revenue'], 0) }}</p>
            </div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="flex flex-wrap items-center gap-2 mb-4">
        {{-- Search --}}
        <div class="relative flex-1 min-w-[220px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search ref, shop #, owner..."
                class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500">
        </div>
        {{-- Status --}}
        <select wire:model.live="filterStatus" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Statuses</option>
            <option value="completed">Completed</option>
            <option value="pending">Pending</option>
            <option value="failed">Failed</option>
        </select>
        {{-- Method --}}
        <select wire:model.live="filterMethod" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Methods</option>
            <option value="paystack">Paystack</option>
            <option value="cash">Cash</option>
            <option value="bank_transfer">Bank Transfer</option>
            <option value="pos">POS</option>
        </select>
        {{-- Market --}}
        <select wire:model.live="filterMarket" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Markets</option>
            @foreach($this->markets as $market)
            <option value="{{ $market->id }}">{{ $market->name }}</option>
            @endforeach
        </select>
        {{-- Date range --}}
        <input type="date" wire:model.live="filterFrom" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2 px-3">
        <input type="date" wire:model.live="filterTo"   class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2 px-3">
        {{-- Clear --}}
        @if($search || $filterStatus || $filterMethod || $filterMarket || $filterFrom || $filterTo)
        <button wire:click="$set('search',''); $set('filterStatus',''); $set('filterMethod',''); $set('filterMarket',''); $set('filterFrom',''); $set('filterTo','')"
            class="text-xs text-red-500 hover:text-red-700 underline whitespace-nowrap">Clear</button>
        @endif
        {{-- Record offline --}}
        <button wire:click="openOfflineForm"
            class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors ml-auto shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Record Payment
        </button>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        @php $th = fn($col, $label) => ['col' => $col, 'label' => $label, 'active' => $sortBy === $col, 'dir' => $sortDir]; @endphp
                        @foreach([
                            $th('created_at',      'Date'),
                            $th('transaction_ref',  'Reference'),
                            $th('shop_id',          'Shop / Owner'),
                            $th('amount',           'Amount'),
                            $th('payment_channel',  'Method'),
                            $th('status',           'Status'),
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
                    @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            {{ $payment->created_at->format('d M Y') }}<br>
                            <span class="text-gray-400">{{ $payment->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-mono text-xs font-semibold text-gray-700 dark:text-gray-200">{{ $payment->transaction_ref }}</span>
                            @if($payment->gateway_ref && $payment->gateway_ref !== $payment->transaction_ref)
                            <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $payment->gateway_ref }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800 dark:text-gray-100">{{ $payment->bill?->shop?->owner_name ?? '—' }}</p>
                            <p class="text-xs text-gray-400 font-mono">{{ $payment->bill?->shop?->shop_number ?? '—' }}</p>
                            <p class="text-xs text-gray-400">{{ $payment->bill?->shop?->market?->name ?? '—' }}</p>
                        </td>
                        <td class="px-4 py-3 font-bold text-gray-800 dark:text-gray-100 font-mono whitespace-nowrap">
                            ₦{{ number_format($payment->amount, 2) }}
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $methodBadge = match($payment->payment_channel) {
                                    'paystack'      => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                                    'cash'          => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'bank_transfer' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                                    'pos'           => 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300',
                                    default         => 'bg-gray-100 text-gray-500',
                                };
                            @endphp
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $methodBadge }}">
                                {{ ucfirst(str_replace('_', ' ', $payment->payment_channel)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusBadge = match($payment->status) {
                                    'completed' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'pending'   => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                    'failed'    => 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400',
                                    default     => 'bg-gray-100 text-gray-500',
                                };
                            @endphp
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusBadge }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="openDetail({{ $payment->id }})"
                                class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No payments found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-between px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Rows per page:</span>
                <select wire:model.live="perPage" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1">
                    <option value="25">25</option><option value="50">50</option><option value="100">100</option>
                </select>
            </div>
            <div>{{ $payments->links() }}</div>
        </div>
    </div>

    {{-- Detail Slide-over --}}
    @if($showDetail && $this->detailPayment)
    @php $p = $this->detailPayment; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDetail', false)" class="fixed inset-0 z-40 flex items-start justify-end">
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Payment Detail</h2>
                    <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $p->transaction_ref }}</p>
                </div>
                <button wire:click="$set('showDetail', false)" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto p-6 space-y-5">

                {{-- Status + method --}}
                <div class="flex flex-wrap gap-2">
                    @php
                        $sb = match($p->status) { 'completed' => 'bg-green-100 text-green-700', 'pending' => 'bg-yellow-100 text-yellow-700', 'failed' => 'bg-red-100 text-red-600', default => 'bg-gray-100 text-gray-500' };
                        $mb = match($p->payment_channel) { 'paystack' => 'bg-blue-100 text-blue-700', 'cash' => 'bg-green-100 text-green-700', 'bank_transfer' => 'bg-purple-100 text-purple-700', 'pos' => 'bg-orange-100 text-orange-700', default => 'bg-gray-100 text-gray-500' };
                    @endphp
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $sb }}">{{ ucfirst($p->status) }}</span>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $mb }}">{{ ucfirst(str_replace('_',' ',$p->payment_channel)) }}</span>
                    @if($p->is_offline)<span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400">Offline</span>@endif
                </div>

                {{-- Amount --}}
                <div class="bg-engis-50 dark:bg-engis-900/20 rounded-2xl p-4 text-center border border-engis-100 dark:border-engis-900">
                    <p class="text-3xl font-bold text-engis-700 dark:text-engis-300">₦{{ number_format($p->amount, 2) }}</p>
                    @if($p->paid_at)<p class="text-xs text-gray-400 mt-1">Paid {{ $p->paid_at->format('d M Y, H:i') }}</p>@endif
                </div>

                {{-- Shop / Bill --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Shop & Bill</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Shop #</dt><dd class="font-mono font-semibold text-gray-800 dark:text-gray-100">{{ $p->bill?->shop?->shop_number ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Owner</dt><dd class="text-gray-700 dark:text-gray-200">{{ $p->bill?->shop?->owner_name ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Market</dt><dd class="text-gray-700 dark:text-gray-200">{{ $p->bill?->shop?->market?->name ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Bill #</dt><dd class="font-mono text-gray-700 dark:text-gray-200">{{ $p->bill?->bill_number ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Bill Year</dt><dd class="text-gray-700 dark:text-gray-200">{{ $p->bill?->year ?? '—' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Bill Total</dt><dd class="font-mono font-semibold text-gray-800 dark:text-gray-100">₦{{ number_format($p->bill?->total_amount ?? 0, 2) }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Balance After</dt>
                            <dd class="font-mono font-semibold {{ ($p->bill?->balance ?? 1) <= 0 ? 'text-green-600' : 'text-red-600' }}">
                                ₦{{ number_format(max(0, $p->bill?->balance ?? 0), 2) }}
                            </dd>
                        </div>
                    </dl>
                </div>

                {{-- Receipt --}}
                @if($p->receipt)
                <div class="flex items-center justify-between p-4 bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-200 dark:border-green-800">
                    <div>
                        <p class="text-sm font-semibold text-green-800 dark:text-green-300">Receipt Generated</p>
                        <p class="text-xs text-green-600 dark:text-green-400 font-mono">{{ $p->receipt->receipt_number }}</p>
                    </div>
                    <svg class="w-8 h-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                @endif

                {{-- Recorded by --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Recorded By</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">User</dt><dd class="text-gray-700 dark:text-gray-200">{{ $p->collectedBy?->name ?? $p->paidBy?->name ?? 'System' }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Recorded</dt><dd class="text-gray-700 dark:text-gray-200">{{ $p->created_at->format('d M Y, H:i') }}</dd></div>
                        @if($p->gateway_ref)<div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Gateway Ref</dt><dd class="font-mono text-xs text-gray-600 dark:text-gray-300">{{ $p->gateway_ref }}</dd></div>@endif
                    </dl>
                </div>

            </div>
        </div>
    </div>
    @endif

    {{-- Offline Payment Modal --}}
    @if($showOfflineForm)
    <div x-data x-on:keydown.escape.window="$wire.set('showOfflineForm', false)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div wire:click="$set('showOfflineForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Record Offline Payment</h2>
                <button wire:click="$set('showOfflineForm', false)" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4">

                {{-- Bill search --}}
                @if(! $form_bill_id)
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Search Bill <span class="text-red-500">*</span></label>
                    <input type="text" wire:model.live.debounce.300ms="form_bill_search"
                        placeholder="Shop #, owner name, phone or bill number..."
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('form_bill_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror

                    @if($this->billSearchResults->isNotEmpty())
                    <div class="mt-2 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($this->billSearchResults as $bill)
                        <button wire:click="selectBill({{ $bill->id }})" type="button"
                            class="w-full flex items-center justify-between px-4 py-3 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors text-left">
                            <div>
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $bill->shop?->owner_name }}</p>
                                <p class="text-xs text-gray-400 font-mono">{{ $bill->shop?->shop_number }} · {{ $bill->bill_number }}</p>
                                <p class="text-xs text-gray-400">{{ $bill->shop?->market?->name }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-bold text-red-600 dark:text-red-400 font-mono">₦{{ number_format($bill->balance, 2) }}</p>
                                <p class="text-xs text-gray-400">Balance</p>
                            </div>
                        </button>
                        @endforeach
                    </div>
                    @elseif(strlen($form_bill_search) >= 3)
                    <p class="mt-2 text-xs text-gray-400">No unpaid bills found.</p>
                    @endif
                </div>
                @else
                {{-- Selected bill summary --}}
                @if($this->selectedBill)
                <div class="flex items-center justify-between p-4 bg-engis-50 dark:bg-engis-900/20 rounded-xl border border-engis-200 dark:border-engis-800">
                    <div>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-100">{{ $this->selectedBill->shop?->owner_name }}</p>
                        <p class="text-xs font-mono text-gray-500">{{ $this->selectedBill->shop?->shop_number }} · {{ $this->selectedBill->bill_number }}</p>
                        <p class="text-xs text-red-600 dark:text-red-400 font-mono font-semibold mt-0.5">Balance: ₦{{ number_format($this->selectedBill->balance, 2) }}</p>
                    </div>
                    <button wire:click="$set('form_bill_id', null)" class="text-xs text-red-500 hover:underline">Change</button>
                </div>
                @endif
                @endif

                @if($form_bill_id)
                {{-- Amount --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Amount (₦) <span class="text-red-500">*</span></label>
                    <input type="number" wire:model="form_amount" min="1" step="0.01"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('form_amount') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Method + Date --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Method <span class="text-red-500">*</span></label>
                        <select wire:model="form_method" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="pos">POS</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Payment Date <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="form_paid_at" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    </div>
                </div>

                {{-- Bank ref (optional) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Bank Reference <span class="text-xs font-normal text-gray-400">(optional)</span></label>
                    <input type="text" wire:model="form_bank_ref" placeholder="e.g. FBN2024120512345"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                </div>
                @endif
            </div>

            @if($form_bill_id)
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showOfflineForm', false)" class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">Cancel</button>
                <button wire:click="saveOfflinePayment" wire:loading.attr="disabled" wire:target="saveOfflinePayment"
                    class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveOfflinePayment">Record Payment</span>
                    <span wire:loading wire:target="saveOfflinePayment">Saving…</span>
                </button>
            </div>
            @endif
        </div>
    </div>
    @endif

</div>
