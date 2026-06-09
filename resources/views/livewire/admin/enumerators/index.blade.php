<div
    x-data="{
        toast: { show: false, type: 'success', message: '' },
        showToast(type, msg) { this.toast = { show: true, type, message: msg }; setTimeout(() => this.toast.show = false, 4000); }
    }"
    x-on:notify.window="showToast($event.detail.type, $event.detail.message)"
>

{{-- Toast --}}
<div x-show="toast.show" x-cloak
    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150" x-transition:leave-end="opacity-0 translate-y-2"
    class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium min-w-[260px]"
    :class="toast.type === 'success'
        ? 'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/40 dark:border-green-700 dark:text-green-300'
        : 'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/40 dark:border-red-700 dark:text-red-300'">
    <svg x-show="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    <svg x-show="toast.type !== 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    <span x-text="toast.message" class="flex-1"></span>
    <button @click="toast.show = false" class="opacity-60 hover:opacity-100">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>

{{-- Page header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-xl font-bold text-gray-900 dark:text-white">Enumerators</h1>
        <p class="text-xs text-gray-400 mt-0.5">Daily assignments and field agent roster</p>
    </div>
    @if($tab === 'assignments')
    <a href="{{ route('admin.enumerators.assign') }}"
        class="inline-flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        New Assignment
    </a>
    @endif
</div>

{{-- Tabs --}}
<div class="flex gap-1 mb-5 bg-gray-100 dark:bg-gray-800 p-1 rounded-xl w-fit">
    @foreach(['assignments' => 'Daily Assignments', 'enumerators' => 'Enumerator Roster'] as $key => $label)
    <button wire:click="$set('tab', '{{ $key }}')"
        class="px-4 py-2 rounded-lg text-sm font-semibold transition-all
        {{ $tab === $key
            ? 'bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm'
            : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
        {{ $label }}
    </button>
    @endforeach
</div>

{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- TAB: DAILY ASSIGNMENTS                                                     --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
@if($tab === 'assignments')

    {{-- Date navigator --}}
    <div class="flex items-center gap-3 mb-5">
        <button wire:click="prevDay"
            class="p-2 rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 hover:text-gray-800 dark:hover:text-gray-100 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <div class="flex items-center gap-2 flex-1">
            <input type="date" wire:model.live="viewDate"
                class="text-sm font-semibold rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-3 py-2 focus:ring-2 focus:ring-engis-500 focus:border-engis-500">
            <span class="text-sm text-gray-500 dark:text-gray-400 hidden sm:inline">{{ $viewDateLabel }}</span>
        </div>
        <button wire:click="goToday"
            class="px-3 py-2 text-xs font-semibold rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-engis-600 dark:text-engis-400 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
            Today
        </button>
        <button wire:click="nextDay"
            class="p-2 rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 hover:text-gray-800 dark:hover:text-gray-100 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
    </div>

    {{-- Stats bar --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-5">
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Enumerators on duty</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $enumeratorCount }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Total assignments</p>
            <p class="text-2xl font-bold text-engis-600 dark:text-engis-400">{{ $assignmentCount }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-4 col-span-2 sm:col-span-1">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Date status</p>
            @php $isPast = \Carbon\Carbon::parse($viewDate)->isPast() && !\Carbon\Carbon::parse($viewDate)->isToday(); @endphp
            <span class="inline-flex items-center gap-1.5 text-sm font-semibold
                {{ \Carbon\Carbon::parse($viewDate)->isToday() ? 'text-green-600 dark:text-green-400' : ($isPast ? 'text-gray-400' : 'text-blue-600 dark:text-blue-400') }}">
                <span class="w-2 h-2 rounded-full {{ \Carbon\Carbon::parse($viewDate)->isToday() ? 'bg-green-500 animate-pulse' : ($isPast ? 'bg-gray-400' : 'bg-blue-500') }}"></span>
                {{ \Carbon\Carbon::parse($viewDate)->isToday() ? 'Active today' : ($isPast ? 'Expired' : 'Upcoming') }}
            </span>
        </div>
    </div>

    {{-- Flash success from CreateAssignment page --}}
    @if(session('assignment_success'))
    <div class="flex items-center gap-3 px-4 py-3 mb-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 rounded-xl text-sm text-green-800 dark:text-green-300">
        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ session('assignment_success') }}
    </div>
    @endif

    {{-- Assignments list --}}
    @if($assignmentsByCluster->isEmpty())
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-12 text-center">
            <svg class="w-10 h-10 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">No assignments for this day</p>
            <p class="text-xs text-gray-400 mt-1 mb-4">Click "New Assignment" to assign enumerators to markets and lines.</p>
            <a href="{{ route('admin.enumerators.assign') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 text-white text-sm font-semibold rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                New Assignment
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($assignmentsByCluster as $clusterId => $assignments)
            @php
                $enumerators  = $assignments->pluck('enumerator')->unique('id')->filter();
                $markets      = $assignments->pluck('market')->unique('id')->filter();
                $clusterNotes = $assignments->first()?->notes;
            @endphp
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">

                {{-- Cluster header --}}
                <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500 mr-1">Cluster</span>
                        {{-- Enumerator avatars --}}
                        <div class="flex -space-x-2">
                            @foreach($enumerators->take(5) as $e)
                            <div class="w-7 h-7 rounded-full bg-engis-100 dark:bg-engis-900/40 border-2 border-white dark:border-gray-800 flex items-center justify-center text-engis-700 dark:text-engis-300 font-bold text-xs shrink-0"
                                title="{{ $e->user?->name }}">
                                {{ strtoupper(substr($e->user?->name ?? '?', 0, 1)) }}
                            </div>
                            @endforeach
                            @if($enumerators->count() > 5)
                            <div class="w-7 h-7 rounded-full bg-gray-200 dark:bg-gray-700 border-2 border-white dark:border-gray-800 flex items-center justify-center text-xs font-semibold text-gray-500">+{{ $enumerators->count() - 5 }}</div>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-1.5 ml-1">
                            @foreach($enumerators as $e)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-engis-50 dark:bg-engis-900/20 text-engis-700 dark:text-engis-300 text-xs font-semibold border border-engis-200 dark:border-engis-800">
                                {{ $e->user?->name ?? '—' }}
                            </span>
                            @endforeach
                        </div>
                        @if($clusterNotes)
                        <span class="text-xs text-gray-400 italic ml-1">{{ $clusterNotes }}</span>
                        @endif
                    </div>
                    <button wire:click="confirmDeleteCluster('{{ $clusterId }}')"
                        class="text-xs text-red-500 hover:text-red-700 dark:hover:text-red-400 font-medium px-2 py-1 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors shrink-0 ml-3">
                        Remove
                    </button>
                </div>

                {{-- Assignments grid: grouped by market --}}
                @php $byMarket = $assignments->groupBy('market_id'); @endphp
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($byMarket as $marketId => $mktAssignments)
                    @php $market = $mktAssignments->first()->market; @endphp
                    <div class="flex items-start gap-4 px-5 py-3">

                        {{-- Market --}}
                        <div class="flex items-center gap-2 w-48 shrink-0">
                            <svg class="w-4 h-4 text-engis-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $market?->name }}</p>
                                <p class="text-xs text-gray-400 font-mono">{{ $market?->code }}</p>
                            </div>
                        </div>

                        {{-- Lines --}}
                        <div class="flex-1 flex flex-wrap gap-1.5">
                            @php $lines = $mktAssignments->filter(fn($a) => $a->line)->pluck('line')->unique('id'); @endphp
                            @if($lines->isNotEmpty())
                                @foreach($lines as $line)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 text-xs font-semibold">
                                    {{ $line->code }} — {{ $line->name }}
                                </span>
                                @endforeach
                            @else
                                <span class="text-xs text-gray-400 italic">All lines</span>
                            @endif
                        </div>

                        {{-- Remove single row --}}
                        <button wire:click="confirmDelete({{ $mktAssignments->first()->id }})"
                            class="p-1.5 rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>

                    </div>
                    @endforeach
                </div>

            </div>
            @endforeach
        </div>
    @endif

@endif
{{-- end assignments tab --}}

{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- TAB: ENUMERATOR ROSTER                                                     --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
@if($tab === 'enumerators')

    <div class="flex flex-wrap items-center gap-3 mb-4">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search name, phone, staff ID..."
                class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-engis-500 focus:border-engis-500">
        </div>
        <select wire:model.live="filterStatus"
            class="text-sm rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 px-3 py-2 focus:ring-2 focus:ring-engis-500">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="suspended">Suspended</option>
        </select>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Enumerator</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Staff ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Shops</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($enumerators as $enumerator)
                    @php
                        $statusColor = match($enumerator->status) {
                            'active'    => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                            'suspended' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                            default     => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-engis-100 dark:bg-engis-900/40 flex items-center justify-center text-engis-700 dark:text-engis-300 font-bold text-sm shrink-0">
                                    {{ strtoupper(substr($enumerator->user?->name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $enumerator->user?->name ?? '—' }}</p>
                                    <p class="text-xs text-gray-400">{{ $enumerator->user?->email ?? '—' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $enumerator->staff_id ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400">{{ $enumerator->phone }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-200">{{ number_format($enumerator->shops_count) }}</td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleStatus({{ $enumerator->id }})"
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold hover:opacity-80 transition-opacity {{ $statusColor }}">
                                {{ ucfirst($enumerator->status) }}
                            </button>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.enumerators.assign') }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-engis-600 hover:bg-engis-700 text-white text-xs font-semibold rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                Assign Today
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-16 text-center text-sm text-gray-400">No enumerators found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($enumerators?->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $enumerators->links() }}
        </div>
        @endif
    </div>

@endif
{{-- end enumerators tab --}}

{{-- Delete confirm modal --}}
@if($deleteId)
<div class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="cancelDelete"></div>
    <div class="relative bg-white dark:bg-gray-900 rounded-2xl shadow-xl p-6 w-full max-w-sm text-center">
        <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-1">Remove assignment?</h3>
        <p class="text-sm text-gray-500 mb-5">This will remove this specific market/line assignment.</p>
        <div class="flex gap-3">
            <button wire:click="cancelDelete" class="flex-1 px-4 py-2 text-sm font-semibold border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">Cancel</button>
            <button wire:click="deleteAssignment" class="flex-1 px-4 py-2 text-sm font-semibold bg-red-600 hover:bg-red-700 text-white rounded-xl transition-colors">Remove</button>
        </div>
    </div>
</div>
@endif

{{-- Cluster delete confirm modal --}}
@if($deleteClusterId)
<div class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="$set('deleteClusterId', null)"></div>
    <div class="relative bg-white dark:bg-gray-900 rounded-2xl shadow-xl p-6 w-full max-w-sm text-center">
        <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </div>
        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-1">Remove entire cluster?</h3>
        <p class="text-sm text-gray-500 mb-5">All enumerator assignments in this cluster will be removed.</p>
        <div class="flex gap-3">
            <button wire:click="$set('deleteClusterId', null)" class="flex-1 px-4 py-2 text-sm font-semibold border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">Cancel</button>
            <button wire:click="clearCluster" class="flex-1 px-4 py-2 text-sm font-semibold bg-red-600 hover:bg-red-700 text-white rounded-xl transition-colors">Remove Cluster</button>
        </div>
    </div>
</div>
@endif

</div>
