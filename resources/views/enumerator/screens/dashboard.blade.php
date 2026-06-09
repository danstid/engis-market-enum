<div x-data="dashboardScreen()" x-init="init()" class="pb-4">

    {{-- Header --}}
    <div class="bg-gray-900 px-4 pt-4 pb-5 border-b border-gray-800">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">Welcome back</p>
                <h2 class="text-lg font-bold text-white" x-text="$store.auth.user?.name ?? 'Enumerator'"></h2>
            </div>
            <button @click="Alpine.store('auth').logout()"
                class="p-2 rounded-xl bg-gray-800 text-gray-400 hover:text-red-400">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </button>
        </div>
        {{-- Assigned markets --}}
        <div class="mt-3 flex flex-wrap gap-1.5">
            <template x-for="market in $store.auth.user?.enumerator?.assigned_markets_data ?? []" :key="market.id">
                <span class="text-xs px-2.5 py-0.5 bg-engis-900/60 text-engis-300 rounded-full border border-engis-800"
                    x-text="market.name"></span>
            </template>
        </div>
    </div>

    {{-- Stats cards --}}
    <div class="px-4 py-4 grid grid-cols-2 gap-3">
        <div class="bg-gray-900 rounded-2xl border border-gray-800 p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Today</p>
            <p class="text-2xl font-bold text-white" x-text="stats.today"></p>
            <p class="text-xs text-gray-500 mt-0.5">shops enumerated</p>
        </div>
        <div class="bg-gray-900 rounded-2xl border border-gray-800 p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Total</p>
            <p class="text-2xl font-bold text-engis-400" x-text="stats.total"></p>
            <p class="text-xs text-gray-500 mt-0.5">all time</p>
        </div>
        <div class="bg-gray-900 rounded-2xl border border-gray-800 p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Pending</p>
            <p class="text-2xl font-bold text-yellow-400" x-text="$store.sync.pendingCount"></p>
            <p class="text-xs text-gray-500 mt-0.5">awaiting sync</p>
        </div>
        <div class="bg-gray-900 rounded-2xl border border-gray-800 p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Synced</p>
            <p class="text-2xl font-bold text-green-400" x-text="stats.synced"></p>
            <p class="text-xs text-gray-500 mt-0.5">this week</p>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="px-4 space-y-3">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Quick Actions</h3>

        <button @click="navigate('shop-form')"
            class="w-full flex items-center gap-4 bg-engis-600 hover:bg-engis-700 rounded-2xl p-4 transition-colors">
            <div class="w-10 h-10 bg-engis-500 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            </div>
            <div class="text-left">
                <p class="font-semibold text-white text-sm">Enumerate New Shop</p>
                <p class="text-xs text-engis-200">Register a new shop with GPS + photos</p>
            </div>
            <svg class="w-5 h-5 text-engis-300 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>

        <button @click="navigate('sync'); $store.sync.triggerSync()"
            class="w-full flex items-center gap-4 bg-gray-900 hover:bg-gray-800 border border-gray-800 rounded-2xl p-4 transition-colors">
            <div class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-engis-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </div>
            <div class="text-left">
                <p class="font-semibold text-white text-sm">Sync Data</p>
                <p class="text-xs text-gray-500">
                    <span x-show="$store.sync.pendingCount > 0" x-text="`${$store.sync.pendingCount} records pending`"></span>
                    <span x-show="$store.sync.pendingCount === 0">All data synced</span>
                </p>
            </div>
            <svg class="w-5 h-5 text-gray-600 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
    </div>

    {{-- Recent shops --}}
    <div class="px-4 mt-5">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Recently Enumerated</h3>
        <div class="space-y-2">
            <template x-if="recentShops.length === 0">
                <p class="text-sm text-gray-600 text-center py-6">No shops enumerated yet.</p>
            </template>
            <template x-for="shop in recentShops" :key="shop.id ?? shop.local_id">
                @include('enumerator.components.shop-card')
            </template>
        </div>
    </div>

</div>

<script>
function dashboardScreen() {
    return {
        stats: { today: 0, total: 0, synced: 0 },
        recentShops: [],
        async init() {
            await this.loadStats();
        },
        navigate(screen) { Alpine.store('shell').navigate(screen); },
        async loadStats() {
            const shops = await imermsDB.shops.toArray();
            const today = new Date().toDateString();
            this.stats.today  = shops.filter(s => new Date(s.created_at).toDateString() === today).length;
            this.stats.total  = shops.length;
            this.stats.synced = shops.filter(s => s.sync_status === 'synced').length;
            this.recentShops  = shops.sort((a, b) => b.created_at - a.created_at).slice(0, 5);
        }
    };
}
</script>
