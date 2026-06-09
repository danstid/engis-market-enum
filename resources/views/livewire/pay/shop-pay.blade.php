<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

    {{-- ── Success ─────────────────────────────────────────────────────────── --}}
    @if($status === 'success')
    <div class="p-8 text-center space-y-4">
        <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto">
            <svg class="w-8 h-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800">Payment Successful!</h2>
        <p class="text-gray-500 text-sm">{{ $message }}</p>
        @if($receipt_number)
        <div class="bg-gray-50 rounded-xl px-4 py-3 text-center">
            <p class="text-xs text-gray-400 mb-0.5">Receipt Number</p>
            <p class="font-mono font-bold text-gray-800">{{ $receipt_number }}</p>
        </div>
        @endif
        <p class="text-xs text-gray-400">A receipt has been sent to you via SMS.</p>
        <button wire:click="$set('status', 'idle'); $set('shop', null); $set('shop_number', '')"
            class="w-full py-3 bg-engis-600 hover:bg-engis-700 text-white font-semibold rounded-xl transition-colors">
            Make Another Payment
        </button>
    </div>

    {{-- ── Failed ──────────────────────────────────────────────────────────── --}}
    @elseif($status === 'failed')
    <div class="p-8 text-center space-y-4">
        <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto">
            <svg class="w-8 h-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800">Payment Failed</h2>
        <p class="text-gray-500 text-sm">{{ $message }}</p>
        <button wire:click="$set('status', 'idle')"
            class="w-full py-3 bg-engis-600 hover:bg-engis-700 text-white font-semibold rounded-xl transition-colors">
            Try Again
        </button>
    </div>

    {{-- ── Step 1: Shop Lookup ─────────────────────────────────────────────── --}}
    @elseif(! $shop)
    <div class="p-6 space-y-5">
        <div>
            <h2 class="text-lg font-bold text-gray-800">Find Your Shop</h2>
            <p class="text-sm text-gray-400 mt-0.5">Enter your shop number to view outstanding bills.</p>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Shop Number</label>
            <input
                type="text"
                wire:model="shop_number"
                wire:keydown.enter="lookupShop"
                placeholder="e.g. OGB-L05-00234"
                autocomplete="off"
                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm uppercase font-mono focus:ring-2 focus:ring-engis-500 focus:border-engis-500 outline-none"
            >
            @error('shop_number') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>
        <button wire:click="lookupShop" wire:loading.attr="disabled"
            class="w-full py-3 bg-engis-600 hover:bg-engis-700 text-white font-semibold rounded-xl transition-colors disabled:opacity-60 flex items-center justify-center gap-2">
            <svg wire:loading wire:target="lookupShop" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
            <span wire:loading.remove wire:target="lookupShop">Find Shop</span>
            <span wire:loading wire:target="lookupShop">Searching…</span>
        </button>
    </div>

    {{-- ── Step 2: Bill List ───────────────────────────────────────────────── --}}
    @else
    <div>
        {{-- Shop info header --}}
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <p class="font-bold text-gray-800">{{ $shop->owner_name }}</p>
                <p class="text-xs font-mono text-gray-500">{{ $shop->shop_number }}</p>
                <p class="text-xs text-gray-400">{{ $shop->market?->name }}@if($shop->line) · {{ $shop->line->name }}@endif</p>
            </div>
            <button wire:click="$set('shop', null); $set('shop_number', '')"
                class="text-xs text-engis-600 font-semibold px-3 py-1.5 rounded-lg bg-engis-50 hover:bg-engis-100 transition-colors">
                Change
            </button>
        </div>

        {{-- Bills --}}
        <div class="p-5 space-y-3">
            <p class="text-sm font-semibold text-gray-700">Outstanding Bills</p>

            @forelse($bills as $bill)
            <button
                wire:click="selectBill({{ $bill->id }})"
                type="button"
                class="w-full text-left rounded-xl border-2 p-4 transition-all
                    {{ $selected_bill_id === $bill->id
                        ? 'border-engis-500 bg-engis-50'
                        : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}"
            >
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <p class="text-sm font-bold text-gray-800">{{ $bill->year }} — {{ $bill->billType?->name ?? 'Annual Levy' }}</p>
                            @php
                                $bb = match($bill->status) {
                                    'overdue'  => 'bg-red-100 text-red-600',
                                    'partial'  => 'bg-yellow-100 text-yellow-700',
                                    default    => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $bb }}">{{ ucfirst($bill->status) }}</span>
                        </div>
                        @if($bill->due_date)
                        <p class="text-xs text-gray-400 mt-0.5">Due: {{ $bill->due_date->format('d M Y') }}</p>
                        @endif
                        @if($bill->penalty_amount > 0)
                        <p class="text-xs text-red-500 mt-0.5">Includes ₦{{ number_format($bill->penalty_amount, 2) }} penalty</p>
                        @endif
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-lg font-bold text-gray-800 font-mono">₦{{ number_format($bill->balance, 2) }}</p>
                        <p class="text-xs text-gray-400">Balance</p>
                    </div>
                </div>
                @if($selected_bill_id === $bill->id)
                <div class="mt-3 flex items-center gap-1.5 text-xs text-engis-600 font-semibold">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Selected
                </div>
                @endif
            </button>
            @empty
            <div class="text-center py-10">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-semibold text-gray-500">No outstanding bills</p>
                <p class="text-xs text-gray-400 mt-1">Your account is up to date.</p>
            </div>
            @endforelse

            @if($selected_bill_id && $bills->isNotEmpty())
            @php $bill = $bills->firstWhere('id', $selected_bill_id); @endphp
            <div class="pt-2" id="pay-btn-wrapper">
                <button
                    id="paystack-btn"
                    type="button"
                    class="w-full py-4 bg-engis-600 hover:bg-engis-700 text-white font-bold rounded-xl transition-colors text-base flex items-center justify-center gap-2"
                    data-email="{{ $shop->owner_email ?? 'noreply@imerms.gov.ng' }}"
                    data-amount="{{ (int) round($bill->balance * 100) }}"
                    data-name="{{ $shop->owner_name }}"
                    data-phone="{{ $shop->owner_phone }}"
                    data-bill-id="{{ $bill->id }}"
                    data-ref=""
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Pay ₦{{ number_format($bill->balance, 2) }}
                </button>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Paystack powered badge --}}
    @if($shop && $status === 'idle')
    <div class="px-5 pb-5 text-center">
        <p class="text-xs text-gray-400">Secured by <span class="font-semibold">Paystack</span></p>
    </div>
    @endif

</div>

@push('scripts')
<script src="https://js.paystack.co/v2/inline.js"></script>
<script>
document.addEventListener('livewire:initialized', () => {
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('#paystack-btn');
        if (!btn) return;

        const email  = btn.dataset.email;
        const amount = parseInt(btn.dataset.amount);
        const name   = btn.dataset.name;
        const phone  = btn.dataset.phone;
        const billId = btn.dataset.billId;
        const ref    = 'IMERMS-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9).toUpperCase();

        const handler = PaystackPop.setup({
            key:       '{{ config('services.paystack.public_key') }}',
            email:     email,
            amount:    amount,
            currency:  'NGN',
            ref:       ref,
            firstname: name.split(' ')[0] ?? name,
            phone:     phone,
            metadata: {
                custom_fields: [
                    { display_name: 'Bill ID',    variable_name: 'bill_id',    value: billId },
                    { display_name: 'Shop Number', variable_name: 'shop_number', value: '{{ $shop?->shop_number }}' },
                ]
            },
            onSuccess: function(transaction) {
                // Store reference in a hidden form and POST to verify route
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('pay.verify') }}';
                const csrf = document.createElement('input');
                csrf.type  = 'hidden';
                csrf.name  = '_token';
                csrf.value = '{{ csrf_token() }}';
                const refInput = document.createElement('input');
                refInput.type  = 'hidden';
                refInput.name  = 'reference';
                refInput.value = transaction.reference;
                form.appendChild(csrf);
                form.appendChild(refInput);
                document.body.appendChild(form);
                form.submit();
            },
            onCancel: function() {
                // User closed popup — do nothing
            }
        });

        handler.openIframe();
    });
});
</script>
@endpush
