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
    @section('page-title', 'Settings')

    {{-- Toast --}}
    <div x-show="toast.show" x-cloak
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium min-w-[260px]"
        :class="toast.type === 'success' ? 'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/40 dark:border-green-700 dark:text-green-300' : 'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/40 dark:border-red-700 dark:text-red-300'">
        <svg x-show="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type !== 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false"><svg class="w-4 h-4 opacity-60 hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>

    <div class="flex gap-6">

        {{-- ── Sidebar tabs ──────────────────────────────────────────────────── --}}
        <aside class="w-48 shrink-0">
            <nav class="space-y-0.5">
                @foreach([
                    ['key' => 'general',  'label' => 'General',          'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['key' => 'bill-types','label' => 'Bill Types',       'icon' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z'],
                    ['key' => 'features',  'label' => 'Feature Flags',    'icon' => 'M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z'],
                    ['key' => 'sms',       'label' => 'SMS Gateway',      'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                    ['key' => 'payments',  'label' => 'Payment Gateways', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                ] as $t)
                <button wire:click="$set('tab', '{{ $t['key'] }}')"
                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-colors text-left
                        {{ $tab === $t['key']
                            ? 'bg-engis-50 dark:bg-engis-900/30 text-engis-700 dark:text-engis-300'
                            : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-800 dark:hover:text-gray-200' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $t['icon'] }}"/></svg>
                    {{ $t['label'] }}
                </button>
                @endforeach
            </nav>
        </aside>

        {{-- ── Main content ──────────────────────────────────────────────────── --}}
        <div class="flex-1 min-w-0">

            {{-- ════════════════ GENERAL ════════════════ --}}
            @if($tab === 'general')
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">General Settings</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Application name, URL, and timezone</p>
                </div>
                <div class="p-6 space-y-5 max-w-lg">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Application Name</label>
                        <input type="text" wire:model="form_app_name"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_app_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Application URL</label>
                        <input type="url" wire:model="form_app_url"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_app_url') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Timezone</label>
                        <select wire:model="form_app_timezone"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            @foreach($this->timezones as $tz)
                            <option value="{{ $tz }}" @selected($form_app_timezone === $tz)>{{ $tz }}</option>
                            @endforeach
                        </select>
                        @error('form_app_timezone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="pt-2">
                        <button wire:click="saveGeneral" wire:loading.attr="disabled" wire:target="saveGeneral"
                            class="px-5 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-60">
                            <span wire:loading.remove wire:target="saveGeneral">Save Changes</span>
                            <span wire:loading wire:target="saveGeneral">Saving…</span>
                        </button>
                    </div>
                </div>
            </div>
            @endif

            {{-- ════════════════ BILL TYPES ════════════════ --}}
            @if($tab === 'bill-types')
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Bill Types</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Define billing templates and frequencies</p>
                    </div>
                    <button wire:click="openCreateBillType"
                        class="flex items-center gap-1.5 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Add Bill Type
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Name</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Code</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Frequency</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Status</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Description</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($this->billTypes as $bt)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                                <td class="px-5 py-3 font-semibold text-gray-800 dark:text-gray-100">{{ $bt->name }}</td>
                                <td class="px-5 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $bt->code }}</td>
                                <td class="px-5 py-3 text-gray-600 dark:text-gray-300 capitalize">{{ $bt->frequency }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold
                                        {{ $bt->status === 'active' ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}">
                                        {{ ucfirst($bt->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-gray-500 dark:text-gray-400 text-xs max-w-xs truncate">{{ $bt->description ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button wire:click="openEditBillType({{ $bt->id }})"
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button wire:click="confirmDeleteBillType({{ $bt->id }})"
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-gray-400">No bill types defined yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- ════════════════ FEATURE FLAGS ════════════════ --}}
            @if($tab === 'features')
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Feature Flags</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Toggle features on or off at runtime</p>
                </div>
                @forelse($this->featureFlags as $flag)
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-700 last:border-0">
                    <div>
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 font-mono">{{ $flag->key }}</p>
                        @if($flag->description)
                        <p class="text-xs text-gray-400 mt-0.5">{{ $flag->description }}</p>
                        @endif
                    </div>
                    <button wire:click="toggleFeature({{ $flag->id }})" wire:loading.attr="disabled" wire:target="toggleFeature({{ $flag->id }})"
                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-engis-500 focus:ring-offset-2 disabled:opacity-60
                            {{ $flag->enabled ? 'bg-engis-600' : 'bg-gray-200 dark:bg-gray-700' }}">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform
                            {{ $flag->enabled ? 'translate-x-6' : 'translate-x-1' }}"></span>
                    </button>
                </div>
                @empty
                <div class="px-6 py-12 text-center text-sm text-gray-400">No feature flags configured.</div>
                @endforelse
            </div>
            @endif

            {{-- ════════════════ SMS ════════════════ --}}
            @if($tab === 'sms')
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">SMS Gateway</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Configure your SMS provider credentials</p>
                </div>
                <div class="p-6 space-y-6 max-w-lg">
                    {{-- Provider --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">SMS Provider</label>
                        <div class="flex gap-3">
                            @foreach(['termii' => 'Termii', 'africa_talking' => "Africa's Talking"] as $val => $label)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" wire:model.live="form_sms_provider" value="{{ $val }}"
                                    class="text-engis-600 border-gray-300 focus:ring-engis-500">
                                <span class="text-sm text-gray-700 dark:text-gray-200">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Termii --}}
                    @if($form_sms_provider === 'termii')
                    <div class="space-y-4 p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Termii Credentials</h3>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">API Key</label>
                            <input type="password" wire:model="form_termii_api_key" autocomplete="off"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 font-mono">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Sender ID</label>
                            <input type="text" wire:model="form_termii_sender_id" maxlength="20"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <p class="mt-1 text-xs text-gray-400">Max 20 characters, alphanumeric</p>
                            @error('form_termii_sender_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    @endif

                    {{-- Africa's Talking --}}
                    @if($form_sms_provider === 'africa_talking')
                    <div class="space-y-4 p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Africa's Talking Credentials</h3>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Username</label>
                            <input type="text" wire:model="form_at_username"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">API Key</label>
                            <input type="password" wire:model="form_at_api_key" autocomplete="off"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 font-mono">
                        </div>
                    </div>
                    @endif

                    <button wire:click="saveSms" wire:loading.attr="disabled" wire:target="saveSms"
                        class="px-5 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-60">
                        <span wire:loading.remove wire:target="saveSms">Save SMS Settings</span>
                        <span wire:loading wire:target="saveSms">Saving…</span>
                    </button>
                </div>
            </div>
            @endif

            {{-- ════════════════ PAYMENT GATEWAYS ════════════════ --}}
            @if($tab === 'payments')
            <div class="space-y-5">
                {{-- Paystack --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center shrink-0">
                            <span class="text-white text-xs font-bold">PS</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-gray-800 dark:text-gray-100">Paystack</h3>
                            <p class="text-xs text-gray-400">Online card & transfer payments</p>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-2xl">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Public Key</label>
                            <input type="text" wire:model="form_paystack_public_key"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 font-mono">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Secret Key</label>
                            <input type="password" wire:model="form_paystack_secret_key" autocomplete="off"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 font-mono">
                        </div>
                    </div>
                </div>

                {{-- Flutterwave --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-orange-500 flex items-center justify-center shrink-0">
                            <span class="text-white text-xs font-bold">FW</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-gray-800 dark:text-gray-100">Flutterwave</h3>
                            <p class="text-xs text-gray-400">Multi-channel payment gateway</p>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-2xl">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Public Key</label>
                            <input type="text" wire:model="form_flutterwave_public_key"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 font-mono">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Secret Key</label>
                            <input type="password" wire:model="form_flutterwave_secret_key" autocomplete="off"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 font-mono">
                        </div>
                    </div>
                </div>

                <div>
                    <button wire:click="savePayments" wire:loading.attr="disabled" wire:target="savePayments"
                        class="px-5 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-60">
                        <span wire:loading.remove wire:target="savePayments">Save Payment Settings</span>
                        <span wire:loading wire:target="savePayments">Saving…</span>
                    </button>
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- ── Bill Type Form Modal ──────────────────────────────────────────────── --}}
    @if($showBillTypeForm)
    <div
        x-data
        x-on:keydown.escape.window="$wire.set('showBillTypeForm', false)"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        <div wire:click="$set('showBillTypeForm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">
                    {{ $editingBillTypeId ? 'Edit Bill Type' : 'New Bill Type' }}
                </h2>
                <button wire:click="$set('showBillTypeForm', false)" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_bt_name"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('form_bt_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Code <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="form_bt_code" placeholder="ANNUAL_RENT"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 font-mono uppercase">
                        @error('form_bt_code') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Frequency <span class="text-red-500">*</span></label>
                        <select wire:model="form_bt_frequency"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="annual">Annual</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select wire:model="form_bt_status"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Description</label>
                    <textarea wire:model="form_bt_description" rows="2"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showBillTypeForm', false)"
                    class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button wire:click="saveBillType" wire:loading.attr="disabled" wire:target="saveBillType"
                    class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveBillType">{{ $editingBillTypeId ? 'Update' : 'Create' }}</span>
                    <span wire:loading wire:target="saveBillType">Saving…</span>
                </button>
            </div>

        </div>
    </div>
    @endif

    {{-- ── Delete Confirm Modal ──────────────────────────────────────────────── --}}
    @if($showDeleteConfirm)
    <div
        x-data
        x-on:keydown.escape.window="$wire.set('showDeleteConfirm', false)"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        <div wire:click="$set('showDeleteConfirm', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-6 py-6 text-center space-y-3">
                <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Delete Bill Type?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">This will permanently remove the bill type. Existing bills using it will not be affected.</p>
            </div>
            <div class="flex items-center justify-center gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showDeleteConfirm', false)"
                    class="px-5 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button wire:click="deleteBillType" wire:loading.attr="disabled" wire:target="deleteBillType"
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="deleteBillType">Delete</span>
                    <span wire:loading wire:target="deleteBillType">Deleting…</span>
                </button>
            </div>
        </div>
    </div>
    @endif

</div>
