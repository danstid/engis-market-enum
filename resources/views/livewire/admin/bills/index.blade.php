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
    @section('page-title', 'Bills Management')

    {{-- ── Toast ──────────────────────────────────────────────────────────── --}}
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
        {{-- Icon --}}
        <svg x-show="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type === 'error'"   class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        <svg x-show="toast.type === 'warning'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        <svg x-show="toast.type === 'info'"    class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span x-text="toast.message" class="flex-1"></span>
        <button @click="toast.show = false" class="ml-2 opacity-60 hover:opacity-100">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- ── Stat Cards ──────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3 mb-6">

        {{-- Total Bills --}}
        <div class="stat-card col-span-1">
            <div class="stat-icon bg-gray-100 dark:bg-gray-700">
                <svg class="w-6 h-6 text-gray-500 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Total</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($stats['total']) }}</p>
            </div>
        </div>

        {{-- Unpaid --}}
        <div class="stat-card col-span-1">
            <div class="stat-icon bg-yellow-50 dark:bg-yellow-900/30">
                <svg class="w-6 h-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Unpaid</p>
                <p class="text-xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($stats['unpaid']) }}</p>
            </div>
        </div>

        {{-- Partial --}}
        <div class="stat-card col-span-1">
            <div class="stat-icon bg-blue-50 dark:bg-blue-900/30">
                <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Partial</p>
                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($stats['partial']) }}</p>
            </div>
        </div>

        {{-- Paid --}}
        <div class="stat-card col-span-1">
            <div class="stat-icon bg-green-50 dark:bg-green-900/30">
                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Paid</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($stats['paid']) }}</p>
            </div>
        </div>

        {{-- Overdue --}}
        <div class="stat-card col-span-1">
            <div class="stat-icon bg-red-50 dark:bg-red-900/30">
                <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Overdue</p>
                <p class="text-xl font-bold text-red-600 dark:text-red-400">{{ number_format($stats['overdue']) }}</p>
            </div>
        </div>

        {{-- Total Billed --}}
        <div class="stat-card col-span-1 sm:col-span-1 lg:col-span-1">
            <div class="stat-icon bg-engis-50 dark:bg-engis-900/30">
                <svg class="w-6 h-6 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Billed</p>
                <p class="text-sm font-bold text-engis-600 dark:text-engis-400 truncate">₦{{ number_format($stats['total_amount'], 0) }}</p>
            </div>
        </div>

        {{-- Total Collected --}}
        <div class="stat-card col-span-1 sm:col-span-1 lg:col-span-1">
            <div class="stat-icon bg-emerald-50 dark:bg-emerald-900/30">
                <svg class="w-6 h-6 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wide">Collected</p>
                <p class="text-sm font-bold text-emerald-600 dark:text-emerald-400 truncate">₦{{ number_format($stats['total_paid'], 0) }}</p>
            </div>
        </div>

    </div>

    {{-- ── Panel Toggle ────────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center bg-gray-100 dark:bg-gray-800 rounded-xl p-1 gap-1">
            <button
                wire:click="$set('panel', 'table')"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150"
                :class="'{{ $panel }}' === 'table'
                    ? 'bg-white dark:bg-gray-700 text-engis-600 dark:text-engis-400 shadow-sm'
                    : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200'"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M10 6h11M10 18h11M3 6h.01M3 18h.01"/>
                </svg>
                Bills Table
            </button>
            <button
                wire:click="$set('panel', 'wizard')"
                class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150"
                :class="'{{ $panel }}' === 'wizard'
                    ? 'bg-white dark:bg-gray-700 text-engis-600 dark:text-engis-400 shadow-sm'
                    : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200'"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Generate Bills
            </button>
        </div>

        @if($panel === 'table')
        <button
            wire:click="exportBills"
            class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Export
        </button>
        @endif
    </div>

    {{-- ── Panel Content (Wizard or Table — built in next sections) ────────── --}}
    @if($panel === 'wizard')
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-6">

            {{-- ── Section 2: Step Indicator ──────────────────────────────── --}}
            <div class="flex items-center justify-center mb-8">

                {{-- Step 1 --}}
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-9 h-9 rounded-full border-2 text-sm font-bold transition-colors
                        {{ $wizardStep > 1 ? 'bg-engis-600 border-engis-600 text-white' : ($wizardStep === 1 ? 'border-engis-600 text-engis-600 dark:text-engis-400 dark:border-engis-400' : 'border-gray-300 text-gray-400 dark:border-gray-600') }}">
                        @if($wizardStep > 1)
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @else
                            1
                        @endif
                    </div>
                    <span class="ml-2 text-sm font-medium hidden sm:block
                        {{ $wizardStep === 1 ? 'text-engis-600 dark:text-engis-400' : 'text-gray-400 dark:text-gray-500' }}">
                        Select Criteria
                    </span>
                </div>

                {{-- Connector 1→2 --}}
                <div class="w-16 sm:w-24 h-0.5 mx-3 {{ $wizardStep > 1 ? 'bg-engis-600' : 'bg-gray-200 dark:bg-gray-700' }}"></div>

                {{-- Step 2 --}}
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-9 h-9 rounded-full border-2 text-sm font-bold transition-colors
                        {{ $wizardStep > 2 ? 'bg-engis-600 border-engis-600 text-white' : ($wizardStep === 2 ? 'border-engis-600 text-engis-600 dark:text-engis-400 dark:border-engis-400' : 'border-gray-300 text-gray-400 dark:border-gray-600') }}">
                        @if($wizardStep > 2)
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @else
                            2
                        @endif
                    </div>
                    <span class="ml-2 text-sm font-medium hidden sm:block
                        {{ $wizardStep === 2 ? 'text-engis-600 dark:text-engis-400' : 'text-gray-400 dark:text-gray-500' }}">
                        Review &amp; Configure
                    </span>
                </div>

                {{-- Connector 2→3 --}}
                <div class="w-16 sm:w-24 h-0.5 mx-3 {{ $wizardStep > 2 ? 'bg-engis-600' : 'bg-gray-200 dark:bg-gray-700' }}"></div>

                {{-- Step 3 --}}
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-9 h-9 rounded-full border-2 text-sm font-bold transition-colors
                        {{ $wizardStep === 3 ? 'border-engis-600 text-engis-600 dark:text-engis-400 dark:border-engis-400' : 'border-gray-300 text-gray-400 dark:border-gray-600' }}">
                        3
                    </div>
                    <span class="ml-2 text-sm font-medium hidden sm:block
                        {{ $wizardStep === 3 ? 'text-engis-600 dark:text-engis-400' : 'text-gray-400 dark:text-gray-500' }}">
                        Confirm &amp; Generate
                    </span>
                </div>

            </div>
            {{-- ── End Section 2 ──────────────────────────────────────────── --}}

            {{-- ── Section 3: Step 1 — Select Criteria ──────────────────────────── --}}
            @if($wizardStep === 1)
            <div class="max-w-3xl mx-auto space-y-6">

                {{-- Markets --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Markets <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-200 dark:border-gray-700 max-h-44 overflow-y-auto">
                        @foreach($this->markets as $market)
                        <label class="flex items-center gap-2 text-sm cursor-pointer hover:text-engis-600 dark:hover:text-engis-400">
                            <input type="checkbox" wire:model.live="wiz_markets" value="{{ $market->id }}"
                                class="rounded border-gray-300 dark:border-gray-600 text-engis-600 focus:ring-engis-500">
                            <span class="text-gray-700 dark:text-gray-300 truncate">{{ $market->name }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('wiz_markets') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Lines (cascading) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Market Lines <span class="text-xs font-normal text-gray-400">(optional — leave blank for all)</span>
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-200 dark:border-gray-700 max-h-44 overflow-y-auto">
                        @forelse($this->availableLines as $line)
                        <label class="flex items-center gap-2 text-sm cursor-pointer hover:text-engis-600 dark:hover:text-engis-400">
                            <input type="checkbox" wire:model="wiz_lines" value="{{ $line->id }}"
                                class="rounded border-gray-300 dark:border-gray-600 text-engis-600 focus:ring-engis-500">
                            <span class="text-gray-700 dark:text-gray-300 truncate">{{ $line->name }}</span>
                        </label>
                        @empty
                        <p class="text-xs text-gray-400 col-span-3 py-2">Select a market above to load lines.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Categories --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Categories <span class="text-xs font-normal text-gray-400">(optional — leave blank for all)</span>
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-200 dark:border-gray-700 max-h-44 overflow-y-auto">
                        @foreach($this->categories as $cat)
                        <label class="flex items-center gap-2 text-sm cursor-pointer hover:text-engis-600 dark:hover:text-engis-400">
                            <input type="checkbox" wire:model="wiz_categories" value="{{ $cat->id }}"
                                class="rounded border-gray-300 dark:border-gray-600 text-engis-600 focus:ring-engis-500">
                            <span class="text-gray-700 dark:text-gray-300 truncate">{{ $cat->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Year / Bill Type / Due Date / Penalty --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Year <span class="text-red-500">*</span></label>
                        <select wire:model="wiz_year"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            @foreach($years as $y)
                            <option value="{{ $y }}">{{ $y }}</option>
                            @endforeach
                        </select>
                        @error('wiz_year') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Bill Type <span class="text-red-500">*</span></label>
                        <select wire:model="wiz_bill_type"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                            <option value="">— Select —</option>
                            @foreach($this->billTypes as $bt)
                            <option value="{{ $bt->id }}">{{ $bt->name }}</option>
                            @endforeach
                        </select>
                        @error('wiz_bill_type') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Due Date <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="wiz_due_date"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                        @error('wiz_due_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Penalty %</label>
                        <input type="number" wire:model="wiz_penalty" min="0" max="100" step="0.5"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    </div>
                </div>

                {{-- Preview count badge --}}
                @if(!empty($wiz_markets) && !empty($wiz_bill_type))
                <div class="flex items-center gap-2 px-4 py-3 bg-engis-50 dark:bg-engis-900/20 border border-engis-200 dark:border-engis-800 rounded-xl text-sm text-engis-700 dark:text-engis-300">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Clicking Next will preview shops eligible for billing in {{ $wiz_year }}.
                </div>
                @endif

                {{-- Next button --}}
                <div class="flex justify-end pt-2">
                    <button wire:click="wizardNext" wire:loading.attr="disabled"
                        class="flex items-center gap-2 px-6 py-2.5 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-60">
                        <span wire:loading.remove wire:target="wizardNext">Next →</span>
                        <span wire:loading wire:target="wizardNext">Loading…</span>
                    </button>
                </div>

            </div>
            @endif
            {{-- ── End Section 3 ──────────────────────────────────────────────────── --}}

            {{-- ── Section 4: Step 2 — Review & Configure ──────────────────────────── --}}
            @if($wizardStep === 2)
            <div>
                @if(empty($wiz_preview))
                    <div class="text-center py-12 text-gray-400 dark:text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <p class="text-sm">No eligible shops found for the selected criteria.</p>
                    </div>
                @else
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-900/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Shop #</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Owner</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Market</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Line</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Category</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Amount (₦)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($wiz_preview as $row)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                <td class="px-4 py-2.5 font-mono text-xs text-gray-600 dark:text-gray-300">{{ $row['shop_number'] }}</td>
                                <td class="px-4 py-2.5 text-gray-700 dark:text-gray-200">{{ $row['owner_name'] }}</td>
                                <td class="px-4 py-2.5 text-gray-500 dark:text-gray-400">{{ $row['market'] }}</td>
                                <td class="px-4 py-2.5 text-gray-500 dark:text-gray-400">{{ $row['line'] ?? '—' }}</td>
                                <td class="px-4 py-2.5 text-gray-500 dark:text-gray-400">{{ $row['category'] }}</td>
                                <td class="px-4 py-2.5 text-right">
                                    <input
                                        type="number"
                                        wire:model="wiz_overrides.{{ $row['shop_id'] }}"
                                        min="0"
                                        step="0.01"
                                        class="w-32 text-right rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500"
                                    >
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 dark:bg-gray-900/50 border-t-2 border-gray-200 dark:border-gray-700">
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    {{ count($wiz_preview) }} shops
                                </td>
                                <td class="px-4 py-3 text-right text-sm font-bold text-engis-600 dark:text-engis-400">
                                    ₦{{ number_format(collect($wiz_overrides)->sum(), 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @endif

                @error('wiz_preview') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror

                <div class="flex items-center justify-between pt-5">
                    <button wire:click="wizardBack"
                        class="flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        ← Back
                    </button>
                    <button wire:click="wizardNext" @if(empty($wiz_preview)) disabled @endif
                        class="flex items-center gap-2 px-6 py-2.5 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-50">
                        Confirm &amp; Continue →
                    </button>
                </div>
            </div>
            @endif
            {{-- ── End Section 4 ──────────────────────────────────────────────────── --}}

            {{-- ── Section 5: Step 3 — Confirm & Generate ─────────────────────────── --}}
            @if($wizardStep === 3)
            <div class="max-w-2xl mx-auto space-y-6">

                {{-- Summary card --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-900/50 px-5 py-3 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Generation Summary</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-5 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Year</dt>
                            <dd class="font-semibold text-gray-800 dark:text-gray-100">{{ $wiz_year }}</dd>
                        </div>
                        <div class="flex justify-between px-5 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Bill Type</dt>
                            <dd class="font-semibold text-gray-800 dark:text-gray-100">
                                {{ $this->billTypes->firstWhere('id', $wiz_bill_type)?->name ?? '—' }}
                            </dd>
                        </div>
                        <div class="flex justify-between px-5 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Due Date</dt>
                            <dd class="font-semibold text-gray-800 dark:text-gray-100">{{ $wiz_due_date }}</dd>
                        </div>
                        <div class="flex justify-between px-5 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Total Shops</dt>
                            <dd class="font-semibold text-gray-800 dark:text-gray-100">{{ number_format(count($wiz_preview)) }}</dd>
                        </div>
                        <div class="flex justify-between px-5 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Total Amount</dt>
                            <dd class="font-bold text-engis-600 dark:text-engis-400">₦{{ number_format(collect($wiz_overrides)->sum(), 2) }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Processing / Progress --}}
                @if($wiz_processing)
                <div wire:poll.2000ms="pollBatch" class="space-y-4">
                    @php $batch = $this->activeBatch; @endphp
                    @if($batch)
                    @php
                        $pct = $batch->total_shops > 0
                            ? round(($batch->processed_count / $batch->total_shops) * 100)
                            : 0;
                    @endphp

                    {{-- Progress bar --}}
                    <div>
                        <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                            <span>Processing…</span>
                            <span>{{ $pct }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 overflow-hidden">
                            <div class="h-3 rounded-full bg-engis-600 transition-all duration-500"
                                style="width: {{ $pct }}%"></div>
                        </div>
                    </div>

                    {{-- Stats row --}}
                    <div class="grid grid-cols-4 gap-3">
                        @foreach([
                            ['label' => 'Processed', 'value' => $batch->processed_count, 'color' => 'text-gray-700 dark:text-gray-200'],
                            ['label' => 'Created',   'value' => $batch->created_count,   'color' => 'text-green-600 dark:text-green-400'],
                            ['label' => 'Skipped',   'value' => $batch->skipped_count,   'color' => 'text-yellow-600 dark:text-yellow-400'],
                            ['label' => 'Failed',    'value' => $batch->failed_count,    'color' => 'text-red-600 dark:text-red-400'],
                        ] as $stat)
                        <div class="text-center p-3 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-200 dark:border-gray-700">
                            <p class="text-xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $stat['label'] }}</p>
                        </div>
                        @endforeach
                    </div>

                    {{-- Error accordion --}}
                    @if($batch->failed_count > 0 && !empty($batch->errors))
                    <details class="rounded-xl border border-red-200 dark:border-red-800 overflow-hidden">
                        <summary class="px-4 py-3 bg-red-50 dark:bg-red-900/20 text-sm font-medium text-red-700 dark:text-red-400 cursor-pointer">
                            {{ $batch->failed_count }} error(s) — click to expand
                        </summary>
                        <ul class="divide-y divide-red-100 dark:divide-red-900/40 max-h-48 overflow-y-auto">
                            @foreach($batch->errors as $err)
                            <li class="px-4 py-2 text-xs text-red-600 dark:text-red-400 font-mono">{{ $err }}</li>
                            @endforeach
                        </ul>
                    </details>
                    @endif
                    @endif
                </div>

                {{-- Completion --}}
                @elseif($wiz_batch_id && $this->activeBatch)
                @php $batch = $this->activeBatch; @endphp
                <div class="rounded-xl border p-6 text-center space-y-3
                    {{ $batch->failed_count === 0 ? 'border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/20' : 'border-yellow-200 dark:border-yellow-800 bg-yellow-50 dark:bg-yellow-900/20' }}">
                    @if($batch->failed_count === 0)
                        <svg class="w-12 h-12 mx-auto text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-base font-semibold text-green-700 dark:text-green-300">Generation Complete!</p>
                        <p class="text-sm text-green-600 dark:text-green-400">{{ $batch->created_count }} bills created, {{ $batch->skipped_count }} skipped.</p>
                    @else
                        <svg class="w-12 h-12 mx-auto text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <p class="text-base font-semibold text-yellow-700 dark:text-yellow-300">Completed with errors</p>
                        <p class="text-sm text-yellow-600 dark:text-yellow-400">{{ $batch->created_count }} created · {{ $batch->failed_count }} failed · {{ $batch->skipped_count }} skipped.</p>
                    @endif
                    <div class="flex justify-center gap-3 pt-2">
                        <button wire:click="$set('panel', 'table')"
                            class="px-5 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors">
                            View Bills
                        </button>
                        <button wire:click="resetWizard"
                            class="px-5 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                            Start New
                        </button>
                    </div>
                </div>

                {{-- Action buttons (pre-dispatch) --}}
                @else
                <div class="flex items-center justify-between pt-2">
                    <button wire:click="wizardBack"
                        class="flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        ← Back
                    </button>
                    <button wire:click="dispatchGeneration" wire:loading.attr="disabled" wire:target="dispatchGeneration"
                        class="flex items-center gap-2 px-6 py-2.5 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-60">
                        <span wire:loading.remove wire:target="dispatchGeneration">🚀 Generate Bills</span>
                        <span wire:loading wire:target="dispatchGeneration">Dispatching…</span>
                    </button>
                </div>
                @endif

            </div>
            @endif
            {{-- ── End Section 5 ──────────────────────────────────────────────────── --}}

        </div>
    @else
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">

        {{-- ── Section 6: Toolbar + Filters + Bulk bar ─────────────────────────── --}}
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 space-y-3">

            {{-- Row 1: Search + Generate button --}}
            <div class="flex items-center gap-3">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search bill #, shop, owner, phone…"
                        class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500"
                    >
                </div>
                <button
                    wire:click="$set('panel', 'wizard')"
                    class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-lg transition-colors shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Generate Bills
                </button>
            </div>

            {{-- Row 2: Filters --}}
            <div class="flex flex-wrap items-center gap-2">

                {{-- Market --}}
                <select wire:model.live="filterMarket"
                    class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
                    <option value="">All Markets</option>
                    @foreach($this->markets as $m)
                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                </select>

                {{-- Status --}}
                <select wire:model.live="filterStatus"
                    class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
                    <option value="">All Statuses</option>
                    <option value="unpaid">Unpaid</option>
                    <option value="partial">Partial</option>
                    <option value="paid">Paid</option>
                    <option value="overdue">Overdue</option>
                    <option value="waived">Waived</option>
                    <option value="cancelled">Cancelled</option>
                </select>

                {{-- Year --}}
                <select wire:model.live="filterYear"
                    class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
                    <option value="">All Years</option>
                    @foreach($years as $y)
                    <option value="{{ $y }}">{{ $y }}</option>
                    @endforeach
                </select>

                {{-- Bill Type --}}
                <select wire:model.live="filterBillType"
                    class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
                    <option value="">All Bill Types</option>
                    @foreach($this->billTypes as $bt)
                    <option value="{{ $bt->id }}">{{ $bt->name }}</option>
                    @endforeach
                </select>

                {{-- Date From --}}
                <input type="date" wire:model.live="filterDateFrom"
                    class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">

                {{-- Date To --}}
                <input type="date" wire:model.live="filterDateTo"
                    class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">

                {{-- Clear filters --}}
                @if($search || $filterMarket || $filterStatus || $filterYear || $filterBillType || $filterDateFrom || $filterDateTo)
                <button
                    wire:click="$set('search',''); $set('filterMarket',''); $set('filterStatus',''); $set('filterYear',''); $set('filterBillType',''); $set('filterDateFrom',''); $set('filterDateTo','')"
                    class="text-xs text-red-500 hover:text-red-700 dark:hover:text-red-400 underline"
                >Clear filters</button>
                @endif

            </div>

            {{-- Bulk action bar --}}
            @if(count($selected) > 0)
            <div class="flex items-center gap-3 px-4 py-2.5 bg-engis-50 dark:bg-engis-900/20 border border-engis-200 dark:border-engis-800 rounded-xl">
                <span class="text-sm font-medium text-engis-700 dark:text-engis-300">{{ count($selected) }} selected</span>
                <div class="flex items-center gap-2 ml-auto">
                    <button wire:click="$set('bulkAction','mark_paid'); applyBulkAction()"
                        class="px-3 py-1.5 text-xs font-semibold bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                        Mark as Paid
                    </button>
                    <button wire:click="$set('bulkAction','send_reminders'); applyBulkAction()"
                        class="px-3 py-1.5 text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                        Send Reminders
                    </button>
                    <button wire:click="$set('bulkAction','export'); applyBulkAction()"
                        class="px-3 py-1.5 text-xs font-semibold bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        Export
                    </button>
                    <button wire:click="$set('bulkAction','delete'); applyBulkAction()"
                        class="px-3 py-1.5 text-xs font-semibold bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                        Delete
                    </button>
                    <button wire:click="$set('selected', []); $set('selectAll', false)"
                        class="text-xs text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 underline ml-1">
                        Clear
                    </button>
                </div>
            </div>
            @endif

        </div>
        {{-- ── End Section 6 ──────────────────────────────────────────────────── --}}

        {{-- ── Section 7: Table columns + rows + pagination ─────────────────────── --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        {{-- Select all --}}
                        <th class="w-10 px-4 py-3">
                            <input type="checkbox" wire:model.live="selectAll"
                                class="rounded border-gray-300 dark:border-gray-600 text-engis-600 focus:ring-engis-500">
                        </th>

                        @php
                            $th = fn($col, $label) => [
                                'col'   => $col,
                                'label' => $label,
                                'active' => $sortBy === $col,
                                'dir'   => $sortDir,
                            ];
                        @endphp

                        @foreach([
                            $th('bill_number',  'Bill #'),
                            $th('shop_id',      'Shop'),
                            $th('shop_id',      'Owner'),
                            $th('shop_id',      'Market'),
                            $th('year',         'Year'),
                            $th('amount',       'Amount'),
                            $th('penalty_amount','Penalty'),
                            $th('total_amount', 'Total'),
                            $th('amount_paid',  'Paid'),
                            $th('balance',      'Balance'),
                            $th('status',       'Status'),
                            $th('due_date',     'Due Date'),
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
                    @forelse($bills as $bill)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">

                        {{-- Checkbox --}}
                        <td class="px-4 py-3">
                            <input type="checkbox" wire:model.live="selected" value="{{ $bill->id }}"
                                class="rounded border-gray-300 dark:border-gray-600 text-engis-600 focus:ring-engis-500">
                        </td>

                        {{-- Bill # --}}
                        <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-300 whitespace-nowrap">
                            {{ $bill->bill_number }}
                        </td>

                        {{-- Shop --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 whitespace-nowrap">
                            {{ $bill->shop?->shop_number ?? '—' }}
                        </td>

                        {{-- Owner --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 whitespace-nowrap">
                            {{ $bill->shop?->owner_name ?? '—' }}
                        </td>

                        {{-- Market --}}
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            {{ $bill->shop?->market?->name ?? '—' }}
                        </td>

                        {{-- Year --}}
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $bill->year }}</td>

                        {{-- Amount --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 whitespace-nowrap">
                            ₦{{ number_format($bill->amount, 2) }}
                        </td>

                        {{-- Penalty --}}
                        <td class="px-4 py-3 whitespace-nowrap
                            {{ $bill->penalty_amount > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-400 dark:text-gray-500' }}">
                            {{ $bill->penalty_amount > 0 ? '₦'.number_format($bill->penalty_amount, 2) : '—' }}
                        </td>

                        {{-- Total --}}
                        <td class="px-4 py-3 font-semibold text-gray-800 dark:text-gray-100 whitespace-nowrap">
                            ₦{{ number_format($bill->total_amount, 2) }}
                        </td>

                        {{-- Paid --}}
                        <td class="px-4 py-3 text-green-600 dark:text-green-400 whitespace-nowrap">
                            {{ $bill->amount_paid > 0 ? '₦'.number_format($bill->amount_paid, 2) : '—' }}
                        </td>

                        {{-- Balance --}}
                        <td class="px-4 py-3 font-semibold whitespace-nowrap
                            {{ $bill->balance > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-400 dark:text-gray-500' }}">
                            {{ $bill->balance > 0 ? '₦'.number_format($bill->balance, 2) : '—' }}
                        </td>

                        {{-- Status badge --}}
                        <td class="px-4 py-3">
                            @php
                                $badge = match($bill->status) {
                                    'paid'      => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    'partial'   => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                                    'overdue'   => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
                                    'waived'    => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                                    'cancelled' => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                                    default     => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                {{ ucfirst($bill->status) }}
                            </span>
                        </td>

                        {{-- Due Date --}}
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap text-xs">
                            {{ $bill->due_date?->format('d M Y') ?? '—' }}
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                {{-- View --}}
                                <button wire:click="openDetail({{ $bill->id }})" title="View"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                                {{-- Edit --}}
                                <button wire:click="openEdit({{ $bill->id }})" title="Edit"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                {{-- SMS --}}
                                <button wire:click="confirmSms({{ $bill->id }})" title="Send SMS"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                </button>
                                {{-- Delete (unpaid only) --}}
                                @if($bill->status === 'unpaid')
                                <button wire:click="confirmDelete({{ $bill->id }})" title="Delete"
                                    class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                @endif
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="14" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No bills found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination + per-page --}}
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
            <div>{{ $bills->links() }}</div>
        </div>
        {{-- ── End Section 7 ──────────────────────────────────────────────────── --}}

    </div>
    @endif

    {{-- ── Section 8: Bill Detail Modal ─────────────────────────────────────── --}}
    @if($showDetail && $this->detailBill)
    @php $bill = $this->detailBill; @endphp
    <div
        x-data
        x-init="$nextTick(() => document.body.classList.add('overflow-hidden'))"
        x-on:keydown.escape.window="$wire.set('showDetail', false)"
        class="fixed inset-0 z-40 flex items-start justify-end"
    >
        {{-- Backdrop --}}
        <div wire:click="$set('showDetail', false)"
            class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>

        {{-- Slide-over panel --}}
        <div class="relative z-50 w-full max-w-2xl h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Bill Detail</h2>
                    <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $bill->bill_number }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="openEdit({{ $bill->id }})"
                        class="px-3 py-1.5 text-xs font-semibold bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800 rounded-lg hover:bg-yellow-100 transition-colors">
                        Edit
                    </button>
                    <button wire:click="confirmSms({{ $bill->id }})"
                        class="px-3 py-1.5 text-xs font-semibold bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-800 rounded-lg hover:bg-blue-100 transition-colors">
                        SMS
                    </button>
                    <button wire:click="$set('showDetail', false)"
                        class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Scrollable body --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-6">

                {{-- Shop info card --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Shop Information</h3>
                    </div>
                    <dl class="grid grid-cols-2 divide-x divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="px-4 py-3">
                            <dt class="text-xs text-gray-400 dark:text-gray-500">Shop #</dt>
                            <dd class="text-sm font-semibold text-gray-800 dark:text-gray-100 mt-0.5">{{ $bill->shop?->shop_number ?? '—' }}</dd>
                        </div>
                        <div class="px-4 py-3">
                            <dt class="text-xs text-gray-400 dark:text-gray-500">Owner</dt>
                            <dd class="text-sm font-semibold text-gray-800 dark:text-gray-100 mt-0.5">{{ $bill->shop?->owner_name ?? '—' }}</dd>
                        </div>
                        <div class="px-4 py-3">
                            <dt class="text-xs text-gray-400 dark:text-gray-500">Phone</dt>
                            <dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $bill->shop?->owner_phone ?? '—' }}</dd>
                        </div>
                        <div class="px-4 py-3">
                            <dt class="text-xs text-gray-400 dark:text-gray-500">Market</dt>
                            <dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $bill->shop?->market?->name ?? '—' }}</dd>
                        </div>
                        <div class="px-4 py-3">
                            <dt class="text-xs text-gray-400 dark:text-gray-500">Line</dt>
                            <dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $bill->shop?->line?->name ?? '—' }}</dd>
                        </div>
                        <div class="px-4 py-3">
                            <dt class="text-xs text-gray-400 dark:text-gray-500">Category</dt>
                            <dd class="text-sm text-gray-700 dark:text-gray-200 mt-0.5">{{ $bill->shop?->category?->name ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Bill breakdown --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Bill Breakdown</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Year</dt>
                            <dd class="font-semibold text-gray-800 dark:text-gray-100">{{ $bill->year }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Bill Type</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $bill->billType?->name ?? '—' }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Base Amount</dt>
                            <dd class="text-gray-700 dark:text-gray-200">₦{{ number_format($bill->amount, 2) }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Penalty</dt>
                            <dd class="{{ $bill->penalty_amount > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-400' }}">
                                {{ $bill->penalty_amount > 0 ? '₦'.number_format($bill->penalty_amount, 2) : '—' }}
                            </dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm font-bold border-t-2 border-gray-200 dark:border-gray-600">
                            <dt class="text-gray-700 dark:text-gray-200">Total</dt>
                            <dd class="text-gray-900 dark:text-white">₦{{ number_format($bill->total_amount, 2) }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Amount Paid</dt>
                            <dd class="text-green-600 dark:text-green-400 font-semibold">₦{{ number_format($bill->amount_paid, 2) }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Balance</dt>
                            <dd class="{{ $bill->balance > 0 ? 'text-red-600 dark:text-red-400 font-bold' : 'text-gray-400' }}">
                                {{ $bill->balance > 0 ? '₦'.number_format($bill->balance, 2) : 'Cleared' }}
                            </dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                            <dd>
                                @php
                                    $badge = match($bill->status) {
                                        'paid'      => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                        'partial'   => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                                        'overdue'   => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
                                        'waived'    => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                                        'cancelled' => 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400',
                                        default     => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                    };
                                @endphp
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{ ucfirst($bill->status) }}</span>
                            </dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Due Date</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $bill->due_date?->format('d M Y') ?? '—' }}</dd>
                        </div>
                        @if($bill->paid_at)
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Paid At</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ $bill->paid_at->format('d M Y H:i') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                {{-- Payment history --}}
                @if($bill->payments->isNotEmpty())
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Payment History</h3>
                    </div>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-900/50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-400">Date</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-400">Amount</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-400">Method</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-400">Collected By</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($bill->payments as $payment)
                            <tr>
                                <td class="px-4 py-2 text-gray-600 dark:text-gray-300 text-xs">{{ $payment->created_at->format('d M Y H:i') }}</td>
                                <td class="px-4 py-2 font-semibold text-green-600 dark:text-green-400">₦{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-4 py-2 text-gray-500 dark:text-gray-400 capitalize">{{ $payment->payment_method ?? '—' }}</td>
                                <td class="px-4 py-2 text-gray-500 dark:text-gray-400">{{ $payment->collectedBy?->name ?? '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                {{-- Audit trail --}}
                @if($bill->auditLogs && $bill->auditLogs->isNotEmpty())
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Audit Trail</h3>
                    </div>
                    <ul class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($bill->auditLogs->take(10) as $log)
                        <li class="px-4 py-3 flex items-start gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-engis-400 mt-1.5 shrink-0"></div>
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-gray-700 dark:text-gray-200">{{ $log->action }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $log->user?->name ?? 'System' }} &middot; {{ $log->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

            </div>
        </div>
    </div>
    @endif
    {{-- ── End Section 8 ──────────────────────────────────────────────────── --}}

    {{-- ── Section 9: Edit Bill Modal ───────────────────────────────────────── --}}
    @if($showEdit)
    <div
        x-data
        x-on:keydown.escape.window="$wire.set('showEdit', false)"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        {{-- Backdrop --}}
        <div wire:click="$set('showEdit', false)"
            class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>

        {{-- Modal --}}
        <div class="relative z-50 w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Edit Bill</h2>
                <button wire:click="$set('showEdit', false)"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-5 space-y-4">

                {{-- Amount --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Amount (₦) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" wire:model="editAmount" min="1" step="0.01"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('editAmount') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Due Date --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Due Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" wire:model="editDueDate"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500">
                    @error('editDueDate') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Reason --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Reason for Edit <span class="text-red-500">*</span>
                    </label>
                    <textarea wire:model="editReason" rows="3" placeholder="Minimum 10 characters…"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:ring-engis-500 focus:border-engis-500 resize-none"></textarea>
                    @error('editReason') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showEdit', false)"
                    class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="saveBillEdit" wire:loading.attr="disabled" wire:target="saveBillEdit"
                    class="px-5 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveBillEdit">Save Changes</span>
                    <span wire:loading wire:target="saveBillEdit">Saving…</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- ── End Section 9 ──────────────────────────────────────────────────── --}}

    {{-- ── Section 10: Delete Confirm Modal ───────────────────────────────────── --}}
    @if($showDeleteConfirm)
    @php $deleteBill = $deleteBillId ? \App\Models\Bill::find($deleteBillId) : null; @endphp
    <div
        x-data
        x-on:keydown.escape.window="$wire.set('showDeleteConfirm', false)"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        {{-- Backdrop --}}
        <div wire:click="$set('showDeleteConfirm', false)"
            class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>

        {{-- Modal --}}
        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            {{-- Body --}}
            <div class="px-6 py-6 text-center space-y-3">
                <div class="flex items-center justify-center w-14 h-14 mx-auto rounded-full bg-red-100 dark:bg-red-900/30">
                    <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Delete Bill?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    You are about to permanently delete bill
                    <span class="font-mono font-semibold text-gray-700 dark:text-gray-200">{{ $deleteBill?->bill_number ?? '#'.$deleteBillId }}</span>.
                    This action cannot be undone.
                </p>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-center gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showDeleteConfirm', false)"
                    class="px-5 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="deleteBill" wire:loading.attr="disabled" wire:target="deleteBill"
                    class="px-5 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition-colors disabled:opacity-60">
                    <span wire:loading.remove wire:target="deleteBill">Delete</span>
                    <span wire:loading wire:target="deleteBill">Deleting…</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- ── End Section 10 ──────────────────────────────────────────────────── --}}

    {{-- ── Section 11: SMS Confirm Modal ───────────────────────────────────────── --}}
    @if($showSmsConfirm)
    @php $smsBill = $smsBillId ? \App\Models\Bill::with('shop')->find($smsBillId) : null; @endphp
    <div
        x-data
        x-on:keydown.escape.window="$wire.set('showSmsConfirm', false)"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        {{-- Backdrop --}}
        <div wire:click="$set('showSmsConfirm', false)"
            class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>

        {{-- Modal --}}
        <div class="relative z-50 w-full max-w-sm bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Send SMS Reminder</h2>
                <button wire:click="$set('showSmsConfirm', false)"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="px-6 py-5 space-y-4">

                {{-- Recipient info --}}
                <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 shrink-0">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $smsBill?->shop?->owner_name ?? '—' }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-mono">{{ $smsBill?->shop?->owner_phone ?? 'No phone on record' }}</p>
                    </div>
                </div>

                {{-- Message preview --}}
                <div>
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1.5">Message Preview</p>
                    <div class="p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl text-sm text-gray-700 dark:text-gray-200 leading-relaxed">
                        Dear <span class="font-semibold">{{ $smsBill?->shop?->owner_name ?? 'Shop Owner' }}</span>,
                        your market bill of
                        <span class="font-semibold">₦{{ number_format($smsBill?->balance ?? 0, 2) }}</span>
                        for {{ $smsBill?->year }} is due on
                        <span class="font-semibold">{{ $smsBill?->due_date?->format('d M Y') ?? '—' }}</span>.
                        Please make payment promptly. Thank you.
                    </div>
                </div>

            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
                <button wire:click="$set('showSmsConfirm', false)"
                    class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </button>
                <button wire:click="sendSmsReminder" wire:loading.attr="disabled" wire:target="sendSmsReminder"
                    class="flex items-center gap-2 px-5 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors disabled:opacity-60">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    <span wire:loading.remove wire:target="sendSmsReminder">Send SMS</span>
                    <span wire:loading wire:target="sendSmsReminder">Sending…</span>
                </button>
            </div>

        </div>
    </div>
    @endif
    {{-- ── End Section 11 ──────────────────────────────────────────────────── --}}

</div>
