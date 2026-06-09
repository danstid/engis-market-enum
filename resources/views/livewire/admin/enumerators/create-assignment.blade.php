<div>

{{-- Page header --}}
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.enumerators') }}"
        class="p-2 rounded-xl text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <div class="flex-1">
        <h1 class="text-xl font-bold text-gray-900 dark:text-white">New Daily Assignment</h1>
        <p class="text-xs text-gray-400 mt-0.5">Build clusters of enumerators + markets/lines, then save all at once</p>
    </div>
    {{-- Date + Notes --}}
    <div class="flex items-center gap-3">
        <div>
            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Date</label>
            <input type="date" wire:model.live="form_date"
                class="text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-3 py-2 focus:ring-2 focus:ring-engis-500 focus:border-engis-500">
            @error('form_date') <p class="text-xs text-red-500 mt-0.5">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Notes</label>
            <input type="text" wire:model="form_notes" placeholder="Optional notes..."
                class="text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-3 py-2 w-52 focus:ring-2 focus:ring-engis-500 focus:border-engis-500">
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════════════════ --}}
{{-- STEP 1 — Build a cluster                                                    --}}
{{-- ════════════════════════════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">

    {{-- LEFT: Enumerators pool --}}
    <div x-data="{ search: '' }" class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col" style="height:500px">

        <div class="px-4 pt-3 pb-2 border-b border-gray-200 dark:border-gray-700 shrink-0">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <p class="text-sm font-bold text-gray-800 dark:text-gray-100">Enumerators</p>
                    <p class="text-xs text-gray-400">{{ count($sel_enumerators) }} selected</p>
                </div>
                <div class="flex gap-1.5 text-xs">
                    <button wire:click="selectAllEnumerators" type="button"
                        class="px-2.5 py-1 rounded-lg bg-engis-50 dark:bg-engis-900/20 text-engis-600 dark:text-engis-400 font-semibold hover:bg-engis-100 transition-colors">All</button>
                    <button wire:click="clearEnumerators" type="button"
                        class="px-2.5 py-1 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-500 font-semibold hover:bg-gray-200 transition-colors">None</button>
                </div>
            </div>
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
                <input x-model="search" type="search" placeholder="Search by name or staff ID..."
                    class="w-full pl-8 pr-3 py-1.5 text-sm rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:border-engis-400 focus:ring-1 focus:ring-engis-400">
            </div>
            @error('sel_enumerators') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex-1 overflow-y-auto p-3 space-y-1">
            @foreach($allEnumerators as $e)
            @php $sel = in_array($e->id, $sel_enumerators); @endphp
            <div x-show="search === '' || '{{ strtolower($e->user?->name ?? '') }}'.includes(search.toLowerCase()) || '{{ strtolower($e->staff_id ?? $e->phone) }}'.includes(search.toLowerCase())">
                <button wire:click="toggleEnumerator({{ $e->id }})" type="button"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl border text-left transition-all
                    {{ $sel ? 'border-engis-400 dark:border-engis-500 bg-engis-50 dark:bg-engis-900/20' : 'border-gray-100 dark:border-gray-700 hover:border-gray-300 dark:hover:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700/40' }}">
                    <div class="w-5 h-5 rounded border-2 flex items-center justify-center shrink-0
                        {{ $sel ? 'bg-engis-600 border-engis-600' : 'border-gray-300 dark:border-gray-600' }}">
                        @if($sel)<svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>@endif
                    </div>
                    <div class="w-7 h-7 rounded-full bg-engis-100 dark:bg-engis-900/40 flex items-center justify-center text-engis-700 dark:text-engis-300 text-xs font-bold shrink-0">
                        {{ strtoupper(substr($e->user?->name ?? '?', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $e->user?->name }}</p>
                        <p class="text-xs text-gray-400">{{ $e->staff_id ?? $e->phone }}</p>
                    </div>
                    @if($sel)
                    <svg class="w-4 h-4 text-engis-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    @endif
                </button>
            </div>
            @endforeach
            @if($allEnumerators->isEmpty())
            <p class="text-sm text-gray-400 text-center py-8">No active enumerators.</p>
            @endif
        </div>
    </div>

    {{-- RIGHT: Markets + Lines --}}
    <div class="flex flex-col gap-3">

        {{-- Markets --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col" style="height:240px">
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <div>
                    <p class="text-sm font-bold text-gray-800 dark:text-gray-100">Markets</p>
                    <p class="text-xs text-gray-400">{{ count($sel_markets) }} selected</p>
                </div>
                <div class="flex gap-1.5 text-xs">
                    <button wire:click="selectAllMarkets" type="button"
                        class="px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-semibold hover:bg-blue-100 transition-colors">All</button>
                    <button wire:click="clearMarkets" type="button"
                        class="px-2.5 py-1 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-500 font-semibold hover:bg-gray-200 transition-colors">None</button>
                </div>
            </div>
            @error('sel_markets') <p class="text-xs text-red-500 px-4 pt-1.5 shrink-0">{{ $message }}</p> @enderror
            <div class="flex-1 overflow-y-auto p-3 space-y-1">
                @foreach($allMarkets as $market)
                @php $sel = in_array($market->id, $sel_markets); @endphp
                <button wire:click="toggleMarket({{ $market->id }})" type="button"
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-xl border text-left transition-all
                    {{ $sel ? 'border-blue-400 dark:border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-100 dark:border-gray-700 hover:border-gray-300 dark:hover:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700/40' }}">
                    <div class="w-4 h-4 rounded border-2 flex items-center justify-center shrink-0
                        {{ $sel ? 'bg-blue-600 border-blue-600' : 'border-gray-300 dark:border-gray-600' }}">
                        @if($sel)<svg class="w-2.5 h-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>@endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $market->name }}</p>
                        <p class="text-xs text-gray-400">{{ $market->code }}{{ $market->lga ? ' · '.$market->lga : '' }}</p>
                    </div>
                </button>
                @endforeach
                @if($allMarkets->isEmpty())
                <p class="text-sm text-gray-400 text-center py-4">No active markets.</p>
                @endif
            </div>
        </div>

        {{-- Lines --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm flex flex-col flex-1" style="height:245px">
            <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 shrink-0">
                <p class="text-sm font-bold text-gray-800 dark:text-gray-100">Lines / Sections
                    <span class="font-normal text-gray-400 text-xs ml-1">(optional)</span>
                </p>
                <p class="text-xs text-gray-400 mt-0.5">
                    @if(empty($sel_markets)) Select a market first
                    @elseif(empty($availableLines)) No lines — whole market assigned
                    @else {{ count($sel_lines) }} / {{ count($availableLines) }} selected
                    @endif
                </p>
            </div>
            <div class="flex-1 overflow-y-auto p-3">
                @if(empty($sel_markets))
                <p class="text-sm text-gray-400 text-center py-6">Select a market first.</p>
                @elseif(empty($availableLines))
                <p class="text-sm text-gray-400 text-center py-6">No active lines — whole market will be assigned.</p>
                @else
                @php $linesByMarket = collect($availableLines)->groupBy('market_id'); @endphp
                <div class="space-y-4">
                    @foreach($linesByMarket as $mktId => $lines)
                    @php $mkt = $allMarkets->firstWhere('id', $mktId); @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ $mkt?->name }}</p>
                            <div class="flex gap-1.5 text-xs">
                                <button wire:click="selectAllLines({{ $mktId }})" type="button"
                                    class="text-purple-600 dark:text-purple-400 hover:underline font-medium">All</button>
                                <span class="text-gray-300 dark:text-gray-600">|</span>
                                <button wire:click="clearLinesByMarket({{ $mktId }})" type="button"
                                    class="text-gray-500 hover:underline">None</button>
                            </div>
                        </div>
                        <div class="space-y-1">
                            @foreach($lines as $line)
                            @php $lSel = in_array($line['id'], $sel_lines); @endphp
                            <button wire:click="toggleLine({{ $line['id'] }})" type="button"
                                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl border text-left transition-all
                                {{ $lSel ? 'border-purple-400 dark:border-purple-500 bg-purple-50 dark:bg-purple-900/20' : 'border-gray-100 dark:border-gray-700 hover:border-gray-300 dark:hover:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700/40' }}">
                                <div class="w-4 h-4 rounded border-2 flex items-center justify-center shrink-0
                                    {{ $lSel ? 'bg-purple-600 border-purple-600' : 'border-gray-300 dark:border-gray-600' }}">
                                    @if($lSel)<svg class="w-2.5 h-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>@endif
                                </div>
                                <span class="text-sm text-gray-800 dark:text-gray-100 truncate">{{ $line['label'] }}</span>
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- Add to Cluster button --}}
<div class="flex items-center justify-between gap-4 mb-6 p-3 bg-gray-50 dark:bg-gray-800/60 rounded-2xl border border-dashed border-gray-300 dark:border-gray-600">
    <p class="text-sm text-gray-500 dark:text-gray-400">
        @if(count($sel_enumerators) > 0 && count($sel_markets) > 0)
            <span class="font-semibold text-gray-800 dark:text-gray-100">{{ count($sel_enumerators) }}</span> enumerator{{ count($sel_enumerators) > 1 ? 's' : '' }}
            → <span class="font-semibold text-gray-800 dark:text-gray-100">{{ count($sel_markets) }}</span> market{{ count($sel_markets) > 1 ? 's' : '' }}
            @if(count($sel_lines) > 0)
            , <span class="font-semibold text-gray-800 dark:text-gray-100">{{ count($sel_lines) }}</span> line{{ count($sel_lines) > 1 ? 's' : '' }}
            @endif
            — ready to add as a cluster
        @else
            Select enumerators on the left and markets on the right, then add as a cluster
        @endif
    </p>
    <button wire:click="addCluster" type="button"
        @if(count($sel_enumerators) === 0 || count($sel_markets) === 0) disabled @endif
        class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 disabled:opacity-40 disabled:cursor-not-allowed rounded-xl transition-colors shadow-sm shrink-0">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Add Cluster
    </button>
</div>

{{-- ════════════════════════════════════════════════════════════════════════════ --}}
{{-- STEP 2 — Review clusters                                                    --}}
{{-- ════════════════════════════════════════════════════════════════════════════ --}}
@if(!empty($clusters))
<div class="mb-6">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-sm font-bold text-gray-800 dark:text-gray-100">
            Assignment Clusters
            <span class="ml-2 px-2 py-0.5 rounded-full bg-engis-100 dark:bg-engis-900/30 text-engis-700 dark:text-engis-300 text-xs font-semibold">{{ count($clusters) }}</span>
        </h2>
        @error('clusters') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-3">
        @foreach($clusters as $ci => $cluster)
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">

            {{-- Cluster header --}}
            <div class="flex items-center justify-between px-4 py-3 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                    Cluster {{ $ci + 1 }}
                    <span class="font-normal normal-case ml-2 text-gray-400">
                        {{ count($cluster['enumerators']) }} enumerator{{ count($cluster['enumerators']) > 1 ? 's' : '' }}
                        · {{ count($cluster['markets']) }} market{{ count($cluster['markets']) > 1 ? 's' : '' }}
                        @if(count($cluster['lines']) > 0)· {{ count($cluster['lines']) }} line{{ count($cluster['lines']) > 1 ? 's' : '' }}@endif
                    </span>
                </p>
                <button wire:click="removeCluster({{ $ci }})" type="button"
                    class="text-xs text-red-500 hover:text-red-700 font-medium px-2 py-1 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                    Remove cluster
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-gray-100 dark:divide-gray-700">

                {{-- Enumerators side --}}
                <div class="p-4">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Enumerators</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($cluster['enumerators'] as $eid)
                        @php $e = $enumeratorMap->get($eid); @endphp
                        <span class="inline-flex items-center gap-1.5 pl-2.5 pr-1.5 py-1 rounded-full bg-engis-50 dark:bg-engis-900/20 border border-engis-200 dark:border-engis-700 text-xs font-semibold text-engis-700 dark:text-engis-300">
                            {{ $e?->user?->name ?? 'ID:'.$eid }}
                            <button wire:click="removeEnumeratorFromCluster({{ $ci }}, {{ $eid }})" type="button"
                                class="w-4 h-4 rounded-full flex items-center justify-center text-engis-400 hover:text-white hover:bg-engis-500 transition-colors">
                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </span>
                        @endforeach
                    </div>
                </div>

                {{-- Markets + Lines side --}}
                <div class="p-4">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Markets &amp; Lines</p>
                    <div class="space-y-2">
                        @foreach($cluster['markets'] as $mid)
                        @php $m = $marketMap->get($mid); @endphp
                        <div>
                            {{-- Market pill --}}
                            <span class="inline-flex items-center gap-1.5 pl-2.5 pr-1.5 py-1 rounded-full bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 text-xs font-semibold text-blue-700 dark:text-blue-300">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                {{ $m?->name ?? 'ID:'.$mid }}
                                <button wire:click="removeMarketFromCluster({{ $ci }}, {{ $mid }})" type="button"
                                    class="w-4 h-4 rounded-full flex items-center justify-center text-blue-400 hover:text-white hover:bg-blue-500 transition-colors">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </span>
                            {{-- Lines for this market --}}
                            @php
                                $clusterLines = collect($cluster['lines'])
                                    ->filter(fn($lid) => $lineMap->has($lid) && $lineMap->get($lid)->market_id === $mid);
                            @endphp
                            @if($clusterLines->isNotEmpty())
                            <div class="flex flex-wrap gap-1.5 mt-1.5 ml-2">
                                @foreach($clusterLines as $lid)
                                @php $l = $lineMap->get($lid); @endphp
                                <span class="inline-flex items-center gap-1 pl-2 pr-1 py-0.5 rounded-full bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-700 text-xs text-purple-700 dark:text-purple-300">
                                    {{ $l?->code }} — {{ $l?->name }}
                                    <button wire:click="removeLineFromCluster({{ $ci }}, {{ $lid }})" type="button"
                                        class="w-3.5 h-3.5 rounded-full flex items-center justify-center text-purple-400 hover:text-white hover:bg-purple-500 transition-colors">
                                        <svg class="w-2 h-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </span>
                                @endforeach
                            </div>
                            @else
                            <p class="text-xs text-gray-400 ml-2 mt-1 italic">All lines</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Save bar --}}
<div class="flex items-center justify-between gap-4 p-4 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm">
    <p class="text-sm text-gray-500 dark:text-gray-400">
        @if(!empty($clusters))
            <span class="font-semibold text-gray-800 dark:text-gray-100">{{ count($clusters) }}</span>
            cluster{{ count($clusters) > 1 ? 's' : '' }} ready to save for
            <span class="font-semibold text-gray-800 dark:text-gray-100">{{ \Carbon\Carbon::parse($form_date)->format('d M Y') }}</span>.
            Duplicates are skipped automatically.
        @else
            Build at least one cluster above before saving.
        @endif
    </p>
    <div class="flex gap-3 shrink-0">
        <a href="{{ route('admin.enumerators') }}"
            class="px-4 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
            Cancel
        </a>
        <button wire:click="save" type="button"
            wire:loading.attr="disabled"
            @if(empty($clusters)) disabled @endif
            class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 disabled:opacity-40 disabled:cursor-not-allowed rounded-xl transition-colors shadow-sm">
            <svg wire:loading wire:target="save" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
            Save All Clusters
        </button>
    </div>
</div>

</div>
