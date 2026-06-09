<div x-data="marketSelectionScreen()" x-init="init()" class="pb-4">

    <div class="bg-gray-900 px-4 pt-4 pb-4 border-b border-gray-800">
        <h2 class="text-lg font-bold text-white">Markets</h2>
        <p class="text-xs text-gray-500 mt-0.5">Select a market to enumerate shops</p>
    </div>

    {{-- Loading --}}
    <div x-show="loading" class="flex items-center justify-center py-16">
        <svg class="w-6 h-6 animate-spin text-engis-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
    </div>

    <div x-show="!loading" class="px-4 py-4 space-y-3">
        <template x-for="market in markets" :key="market.id">
            <button
                @click="selectMarket(market)"
                class="w-full text-left bg-gray-900 hover:bg-gray-800 border border-gray-800 rounded-2xl p-4 transition-colors"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-mono font-bold text-engis-400 bg-engis-900/40 px-2 py-0.5 rounded-md" x-text="market.code"></span>
                            <h3 class="font-semibold text-white text-sm" x-text="market.name"></h3>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <span x-text="`${market.lines_count ?? 0} lines`"></span>
                            <span>·</span>
                            <span x-text="`${market.shops_count ?? 0} shops`"></span>
                            <span x-show="market.lga">·</span>
                            <span x-text="market.lga"></span>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                {{-- Lines sub-list --}}
                <div x-show="selectedMarket?.id === market.id" x-cloak class="mt-3 pt-3 border-t border-gray-800 space-y-1.5">
                    <template x-for="line in lines" :key="line.id">
                        <button
                            @click.stop="selectLine(line)"
                            class="w-full flex items-center justify-between px-3 py-2 bg-gray-800 hover:bg-gray-700 rounded-xl text-left transition-colors"
                        >
                            <div>
                                <span class="text-xs font-mono text-engis-400 mr-2" x-text="line.code"></span>
                                <span class="text-sm text-white" x-text="line.name"></span>
                            </div>
                            <span class="text-xs text-gray-500" x-text="`${line.shops_count ?? 0} shops`"></span>
                        </button>
                    </template>
                    <div x-show="loadingLines" class="text-center py-2">
                        <svg class="w-4 h-4 animate-spin text-engis-500 mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
                    </div>
                </div>
            </button>
        </template>

        <div x-show="markets.length === 0 && !loading" class="text-center py-12">
            <p class="text-sm text-gray-500">No markets assigned to your account.</p>
        </div>
    </div>
</div>

<script>
function marketSelectionScreen() {
    return {
        markets: [],
        lines: [],
        selectedMarket: null,
        loading: true,
        loadingLines: false,
        async init() {
            // Try cache first, then API
            const cached = await imermsDB.markets.toArray();
            if (cached.length) {
                this.markets = cached;
                this.loading = false;
            }
            if (Alpine.store('network').online) {
                try {
                    const res = await imermsAPI.get('/api/enumerator/markets');
                    this.markets = res.data.data;
                    await imermsDB.markets.bulkPut(this.markets);
                } catch (e) { /* use cache */ }
            }
            this.loading = false;
        },
        async selectMarket(market) {
            if (this.selectedMarket?.id === market.id) {
                this.selectedMarket = null;
                this.lines = [];
                return;
            }
            this.selectedMarket = market;
            this.loadingLines = true;
            const cached = await imermsDB.lines.where('market_id').equals(market.id).toArray();
            if (cached.length) this.lines = cached;
            if (Alpine.store('network').online) {
                try {
                    const res = await imermsAPI.get(`/api/enumerator/markets/${market.id}/lines`);
                    this.lines = res.data.data;
                    await imermsDB.lines.bulkPut(this.lines.map(l => ({ ...l, market_id: market.id })));
                } catch (e) { /* use cache */ }
            }
            this.loadingLines = false;
        },
        selectLine(line) {
            Alpine.store('shop').setContext(this.selectedMarket, line);
            Alpine.store('shell').navigate('shop-form');
        }
    };
}
</script>
