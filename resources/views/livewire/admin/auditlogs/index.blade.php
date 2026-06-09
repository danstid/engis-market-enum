<div>
    @section('page-title', 'Audit Logs')

    {{-- ── Filter bar ─────────────────────────────────────────────────────────── --}}
    <div class="flex flex-wrap items-center gap-2 mb-5 p-4 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">

        {{-- Search --}}
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search action, model, user…"
                class="pl-9 pr-4 py-1.5 text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 w-56">
        </div>

        {{-- User --}}
        <select wire:model.live="filterUser" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
            <option value="">All Users</option>
            @foreach($this->users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        {{-- Action --}}
        <select wire:model.live="filterAction" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
            <option value="">All Actions</option>
            @foreach($this->actions as $action)
            <option value="{{ $action }}">{{ $action }}</option>
            @endforeach
        </select>

        {{-- Model type --}}
        <select wire:model.live="filterModel" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5">
            <option value="">All Models</option>
            @foreach($this->modelTypes as $model)
            <option value="{{ $model }}">{{ $model }}</option>
            @endforeach
        </select>

        {{-- Date range --}}
        <input type="date" wire:model.live="filterFrom" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5 px-3">
        <span class="text-xs text-gray-400">to</span>
        <input type="date" wire:model.live="filterTo" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1.5 px-3">

        {{-- Clear --}}
        @if($search || $filterUser || $filterAction || $filterModel || $filterFrom || $filterTo)
        <button wire:click="$set('search',''); $set('filterUser',''); $set('filterAction',''); $set('filterModel',''); $set('filterFrom',''); $set('filterTo','')"
            class="text-xs text-red-500 hover:text-red-700 underline whitespace-nowrap">Clear</button>
        @endif

        <div class="ml-auto text-xs text-gray-400">{{ $logs->total() }} {{ Str::plural('entry', $logs->total()) }}</div>
    </div>

    {{-- ── Table ────────────────────────────────────────────────────────────────── --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        @php
                            $th = fn($col, $label) => ['col' => $col, 'label' => $label];
                        @endphp
                        @foreach([
                            $th('created_at', 'Date'),
                            $th('user_id',    'User'),
                            $th('action',     'Action'),
                            $th('model_type', 'Model'),
                            $th('model_id',   'ID'),
                            $th('ip_address', 'IP'),
                        ] as $h)
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sort('{{ $h['col'] }}')"
                                class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wide
                                    {{ $sortBy === $h['col'] ? 'text-engis-600 dark:text-engis-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
                                {{ $h['label'] }}
                                @if($sortBy === $h['col'])
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    @if($sortDir === 'asc')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    @endif
                                </svg>
                                @endif
                            </button>
                        </th>
                        @endforeach
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Details</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">

                        {{-- Date --}}
                        <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            <span title="{{ $log->created_at->format('d M Y H:i:s') }}">
                                {{ $log->created_at->format('d M Y H:i') }}
                            </span>
                        </td>

                        {{-- User --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 whitespace-nowrap">
                            {!! $log->user?->name ?? '<span class="text-gray-400 italic">System</span>' !!}
                        </td>

                        {{-- Action --}}
                        <td class="px-4 py-3">
                            @php
                                $color = match(true) {
                                    str_contains($log->action, 'creat') => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    str_contains($log->action, 'delet') => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
                                    str_contains($log->action, 'updat') || str_contains($log->action, 'edit') => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                    str_contains($log->action, 'payment') || str_contains($log->action, 'paid') => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                                    default => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $color }}">
                                {{ $log->action }}
                            </span>
                        </td>

                        {{-- Model --}}
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                            {{ class_basename($log->model_type) }}
                        </td>

                        {{-- Model ID --}}
                        <td class="px-4 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">
                            {{ $log->model_id }}
                        </td>

                        {{-- IP --}}
                        <td class="px-4 py-3 font-mono text-xs text-gray-400 dark:text-gray-500">
                            {{ $log->ip_address ?? '—' }}
                        </td>

                        {{-- View button --}}
                        <td class="px-4 py-3 text-right">
                            <button wire:click="openDetail({{ $log->id }})" title="View details"
                                class="p-1.5 rounded-lg text-gray-400 hover:text-engis-600 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-16 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">No audit log entries found.</p>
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
                <select wire:model.live="perPage" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:ring-engis-500 focus:border-engis-500 py-1">
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div>{{ $logs->links() }}</div>
        </div>
    </div>

    {{-- ── Detail slide-over ────────────────────────────────────────────────────── --}}
    @if($showDetail && $this->detailLog)
    @php $log = $this->detailLog; @endphp
    <div
        x-data
        x-on:keydown.escape.window="$wire.set('showDetail', false)"
        class="fixed inset-0 z-40 flex items-start justify-end"
    >
        {{-- Backdrop --}}
        <div wire:click="$set('showDetail', false)" class="absolute inset-0 bg-black/40 dark:bg-black/60"></div>

        {{-- Panel --}}
        <div class="relative z-50 w-full max-w-lg h-full bg-white dark:bg-gray-900 shadow-2xl flex flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-100">Audit Entry #{{ $log->id }}</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $log->created_at->format('d M Y H:i:s') }}</p>
                </div>
                <button wire:click="$set('showDetail', false)"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-5">

                {{-- Meta --}}
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gray-50 dark:bg-gray-800 px-4 py-2.5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Event</h3>
                    </div>
                    <dl class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Action</dt>
                            <dd>
                                @php
                                    $color = match(true) {
                                        str_contains($log->action, 'creat') => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                        str_contains($log->action, 'delet') => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
                                        str_contains($log->action, 'updat') || str_contains($log->action, 'edit') => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                        str_contains($log->action, 'payment') || str_contains($log->action, 'paid') => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                                        default => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
                                    };
                                @endphp
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $color }}">{{ $log->action }}</span>
                            </dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Performed By</dt>
                            <dd class="font-semibold text-gray-800 dark:text-gray-100">{{ $log->user?->name ?? 'System' }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">Model</dt>
                            <dd class="text-gray-700 dark:text-gray-200">{{ class_basename($log->model_type) }} #{{ $log->model_id }}</dd>
                        </div>
                        <div class="flex justify-between px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400">IP Address</dt>
                            <dd class="font-mono text-xs text-gray-600 dark:text-gray-300">{{ $log->ip_address ?? '—' }}</dd>
                        </div>
                        @if($log->user_agent)
                        <div class="px-4 py-3 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400 mb-1">User Agent</dt>
                            <dd class="text-xs text-gray-500 dark:text-gray-400 break-all leading-relaxed">{{ $log->user_agent }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                {{-- Old values --}}
                @if(!empty($log->old_values))
                <div class="rounded-xl border border-red-200 dark:border-red-900/50 overflow-hidden">
                    <div class="bg-red-50 dark:bg-red-900/20 px-4 py-2.5 border-b border-red-200 dark:border-red-900/50">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-red-600 dark:text-red-400">Before</h3>
                    </div>
                    <dl class="divide-y divide-red-50 dark:divide-red-900/20">
                        @foreach($log->old_values as $key => $val)
                        <div class="flex gap-4 px-4 py-2.5 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400 font-mono text-xs w-32 shrink-0 pt-0.5">{{ $key }}</dt>
                            <dd class="text-red-700 dark:text-red-300 break-all">
                                {{ is_array($val) ? json_encode($val) : ($val ?? '<null>') }}
                            </dd>
                        </div>
                        @endforeach
                    </dl>
                </div>
                @endif

                {{-- New values --}}
                @if(!empty($log->new_values))
                <div class="rounded-xl border border-green-200 dark:border-green-900/50 overflow-hidden">
                    <div class="bg-green-50 dark:bg-green-900/20 px-4 py-2.5 border-b border-green-200 dark:border-green-900/50">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-green-600 dark:text-green-400">After</h3>
                    </div>
                    <dl class="divide-y divide-green-50 dark:divide-green-900/20">
                        @foreach($log->new_values as $key => $val)
                        <div class="flex gap-4 px-4 py-2.5 text-sm">
                            <dt class="text-gray-500 dark:text-gray-400 font-mono text-xs w-32 shrink-0 pt-0.5">{{ $key }}</dt>
                            <dd class="text-green-700 dark:text-green-300 break-all">
                                {{ is_array($val) ? json_encode($val) : ($val ?? '<null>') }}
                            </dd>
                        </div>
                        @endforeach
                    </dl>
                </div>
                @endif

                {{-- No changes recorded --}}
                @if(empty($log->old_values) && empty($log->new_values))
                <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 text-sm text-gray-400">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    No field changes recorded for this event.
                </div>
                @endif

            </div>
        </div>
    </div>
    @endif

</div>
