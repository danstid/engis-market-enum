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
    @section('page-title', 'Notifications')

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
        <svg x-show="toast.type !== 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false" class="opacity-60 hover:opacity-100">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-gray-100 dark:bg-gray-700">
                <svg class="w-6 h-6 text-gray-500 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-3 3v-3z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Total SMS</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($stats['total']) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-green-50 dark:bg-green-900/30">
                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Sent</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($stats['sent']) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-red-50 dark:bg-red-900/30">
                <svg class="w-6 h-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Failed</p>
                <p class="text-xl font-bold text-red-500 dark:text-red-400">{{ number_format($stats['failed']) }}</p>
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
            <div class="stat-icon bg-engis-50 dark:bg-engis-900/30">
                <svg class="w-6 h-6 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Today</p>
                <p class="text-xl font-bold text-engis-600 dark:text-engis-400">{{ number_format($stats['today']) }}</p>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-1 mb-6 bg-gray-100 dark:bg-gray-800 p-1 rounded-xl w-fit">
        @foreach(['send' => 'Send Notification', 'log' => 'SMS Log'] as $key => $label)
        <button wire:click="$set('tab', '{{ $key }}')"
            class="px-4 py-2 rounded-lg text-sm font-semibold transition-all
            {{ $tab === $key ? 'bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
            {{ $label }}
        </button>
        @endforeach
    </div>

    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    {{-- TAB: SEND NOTIFICATION                                                   --}}
    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    @if($tab === 'send')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Compose panel --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Compose SMS</h3>
                <p class="text-xs text-gray-400 mt-0.5">Broadcasts are queued and sent via the SMS provider.</p>
            </div>
            <div class="p-5 space-y-4">

                {{-- Filters row --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1.5">Market</label>
                        <select wire:model.live="form_market"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="">All Markets</option>
                            @foreach($this->markets as $market)
                            <option value="{{ $market->id }}">{{ $market->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1.5">Line</label>
                        <select wire:model.live="form_line"
                            @disabled(!$form_market)
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 disabled:opacity-50">
                            <option value="">All Lines</option>
                            @foreach($this->lines as $line)
                            <option value="{{ $line->id }}">{{ $line->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1.5">Shop Status</label>
                        <select wire:model.live="form_status"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>

                {{-- Message --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Message</label>
                        <span class="text-xs {{ strlen($form_message) > 140 ? 'text-red-500 font-semibold' : 'text-gray-400' }}">
                            {{ strlen($form_message) }} / 160
                        </span>
                    </div>
                    <textarea
                        wire:model.live="form_message"
                        rows="5"
                        maxlength="160"
                        placeholder="Type your SMS message here…"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 resize-none"
                    ></textarea>
                    @error('form_message') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Send button --}}
                <div class="flex items-center justify-between gap-4 pt-1">
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        @if($this->recipientCount > 0)
                        <span class="inline-flex items-center gap-1.5 font-semibold text-engis-700 dark:text-engis-300">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ number_format($this->recipientCount) }} recipient{{ $this->recipientCount !== 1 ? 's' : '' }}
                        </span>
                        @else
                        <span class="text-gray-400">No recipients match the selected filters.</span>
                        @endif
                    </div>
                    <button wire:click="send"
                        wire:loading.attr="disabled"
                        wire:target="send"
                        @if($this->recipientCount === 0 || strlen($form_message) < 10) disabled @endif
                        class="flex items-center gap-2 px-6 py-2.5 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-40 disabled:cursor-not-allowed shrink-0">
                        <svg wire:loading wire:target="send" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
                        <svg wire:loading.remove wire:target="send" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span wire:loading.remove wire:target="send">Send SMS</span>
                        <span wire:loading wire:target="send">Sending…</span>
                    </button>
                </div>

                {{-- Success banner --}}
                @if($sentCount !== null)
                <div class="flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl">
                    <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <p class="text-sm text-green-800 dark:text-green-300 font-medium">
                        {{ number_format($sentCount) }} SMS messages queued successfully.
                    </p>
                    <button wire:click="$set('sentCount', null)" class="ml-auto text-green-500 hover:text-green-700 opacity-60 hover:opacity-100">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                @endif

            </div>
        </div>

        {{-- Tips / guide panel --}}
        <div class="space-y-4">

            {{-- Message tips --}}
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-3">Message Tips</h3>
                <ul class="space-y-2 text-xs text-gray-500 dark:text-gray-400">
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-engis-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Max 160 characters per SMS
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-engis-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Messages are dispatched via the background queue worker
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-engis-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Only shops with a phone number will receive the SMS
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-engis-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Leave all filters blank to send to all shops
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-engis-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Delivery reports appear in the SMS Log tab
                    </li>
                </ul>
            </div>

            {{-- Quick templates --}}
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-3">Quick Templates</h3>
                <div class="space-y-2">
                    @foreach([
                        ['label' => 'Bill Reminder', 'text' => 'Dear shop owner, your market levy bill is due for payment. Please visit ngismarket.test/pay or your market office. - IMERMS'],
                        ['label' => 'Market Closure', 'text' => 'Dear shop owner, your market will be closed on [DATE] for [REASON]. Please plan accordingly. - IMERMS'],
                        ['label' => 'General Alert',  'text' => 'Dear shop owner, this is an important notice from IMERMS market authority. Please contact your market office for details.'],
                    ] as $tpl)
                    <button
                        wire:click="$set('form_message', '{{ addslashes($tpl['text']) }}')"
                        type="button"
                        class="w-full text-left px-3 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-engis-50 dark:hover:bg-engis-900/20 hover:border-engis-300 dark:hover:border-engis-700 transition-colors">
                        <p class="text-xs font-semibold text-gray-700 dark:text-gray-200">{{ $tpl['label'] }}</p>
                        <p class="text-xs text-gray-400 mt-0.5 line-clamp-2">{{ $tpl['text'] }}</p>
                    </button>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
    @endif

    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    {{-- TAB: SMS LOG                                                              --}}
    {{-- ════════════════════════════════════════════════════════════════════════ --}}
    @if($tab === 'log')

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-2 mb-4">
        <div class="relative flex-1 min-w-[220px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="logSearch" placeholder="Search phone or message..."
                class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500">
        </div>
        <select wire:model.live="logStatus" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Statuses</option>
            <option value="sent">Sent</option>
            <option value="failed">Failed</option>
            <option value="pending">Pending</option>
        </select>
        <select wire:model.live="logEvent" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-2">
            <option value="">All Event Types</option>
            @foreach($eventTypes as $evt)
            <option value="{{ $evt }}">{{ ucwords(str_replace('_', ' ', $evt)) }}</option>
            @endforeach
        </select>
        @if($logSearch || $logStatus || $logEvent)
        <button wire:click="$set('logSearch',''); $set('logStatus',''); $set('logEvent','')"
            class="text-xs text-red-500 hover:text-red-700 underline whitespace-nowrap">Clear</button>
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
                            $th('created_at',  'Date'),
                            $th('recipient',   'Recipient'),
                            $th('event_type',  'Event'),
                            $th('message',     'Message'),
                            $th('provider',    'Provider'),
                            $th('status',      'Status'),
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
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            {{ $log->created_at->format('d M Y') }}<br>
                            <span class="text-gray-400">{{ $log->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-700 dark:text-gray-200 whitespace-nowrap">
                            {{ $log->recipient }}
                        </td>
                        <td class="px-4 py-3">
                            @if($log->event_type)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-engis-50 dark:bg-engis-900/20 text-engis-700 dark:text-engis-300">
                                {{ ucwords(str_replace('_', ' ', $log->event_type)) }}
                            </span>
                            @else
                            <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300 max-w-xs">
                            <p class="truncate">{{ $log->message }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 capitalize">
                            {{ $log->provider ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($log->status) {
                                    'sent'    => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'failed'  => 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400',
                                    'pending' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                    default   => 'bg-gray-100 text-gray-500',
                                };
                            @endphp
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                {{ ucfirst($log->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="openDetail({{ $log->id }})"
                                class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-3 3v-3z"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No SMS logs found.</p>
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
            <div>{{ $logs->links() }}</div>
        </div>
    </div>
    @endif

    {{-- ── SMS Log Detail Slide-over ────────────────────────────────────────── --}}
    @if($showDetail && $this->detailLog)
    @php $l = $this->detailLog; @endphp
    <div x-data x-on:keydown.escape.window="$wire.set('showDetail', false)" class="fixed inset-0 z-40 flex items-start justify-end">
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>
        <div class="relative z-50 w-full max-w-lg h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">SMS Detail</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $l->created_at->format('d M Y, H:i') }}</p>
                </div>
                <button wire:click="$set('showDetail', false)" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 space-y-5">

                {{-- Status + event --}}
                <div class="flex flex-wrap gap-2">
                    @php $sb = match($l->status) { 'sent' => 'bg-green-100 text-green-700', 'failed' => 'bg-red-100 text-red-600', default => 'bg-yellow-100 text-yellow-700' }; @endphp
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $sb }}">{{ ucfirst($l->status) }}</span>
                    @if($l->event_type)
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-engis-100 text-engis-700 dark:bg-engis-900/40 dark:text-engis-300">
                        {{ ucwords(str_replace('_', ' ', $l->event_type)) }}
                    </span>
                    @endif
                </div>

                {{-- Message body --}}
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Message</p>
                    <p class="text-sm text-gray-800 dark:text-gray-100 leading-relaxed">{{ $l->message }}</p>
                    <p class="text-xs text-gray-400 mt-2">{{ strlen($l->message) }} characters</p>
                </div>

                {{-- Details --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">Details</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Recipient</dt><dd class="font-mono text-gray-800 dark:text-gray-100">{{ $l->recipient }}</dd></div>
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Provider</dt><dd class="capitalize text-gray-700 dark:text-gray-200">{{ $l->provider ?? '—' }}</dd></div>
                        @if($l->provider_message_id)
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Message ID</dt><dd class="font-mono text-xs text-gray-600 dark:text-gray-300">{{ $l->provider_message_id }}</dd></div>
                        @endif
                        <div class="flex justify-between px-4 py-2.5 text-sm"><dt class="text-gray-400">Sent At</dt><dd class="text-gray-700 dark:text-gray-200">{{ $l->created_at->format('d M Y, H:i:s') }}</dd></div>
                    </dl>
                </div>

                {{-- Provider response (if failed) --}}
                @if($l->status === 'failed' && $l->provider_response)
                <div class="bg-red-50 dark:bg-red-900/20 rounded-xl p-4 border border-red-200 dark:border-red-800">
                    <p class="text-xs font-semibold text-red-600 dark:text-red-400 uppercase tracking-wide mb-2">Provider Response</p>
                    <pre class="text-xs text-red-700 dark:text-red-300 overflow-x-auto">{{ json_encode($l->provider_response, JSON_PRETTY_PRINT) }}</pre>
                </div>
                @endif

            </div>
        </div>
    </div>
    @endif

</div>
