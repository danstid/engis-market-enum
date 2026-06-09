<div x-data="shopListScreen()" x-init="init()" class="pb-4">

    <div class="bg-gray-900 px-4 pt-4 pb-4 border-b border-gray-800">
        <h2 class="text-lg font-bold text-white mb-3">My Shops</h2>
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <input type="search" x-model="search" inputmode="search" placeholder="Search by name, phone, number..."
                class="w-full bg-gray-800 border border-gray-700 rounded-xl pl-9 pr-4 py-2.5 text-white text-sm placeholder-gray-600 focus:outline-none focus:border-engis-500">
        </div>
        {{-- Filter tabs --}}
        <div class="flex gap-2 mt-3">
            <template x-for="tab in ['all', 'pending', 'synced']" :key="tab">
                <button @click="activeTab = tab"
                    :class="activeTab === tab ? 'bg-engis-600 text-white' : 'bg-gray-800 text-gray-400'"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold capitalize transition-colors"
                    x-text="tab"></button>
            </template>
        </div>
    </div>

    <div class="px-4 py-3 space-y-2">
        <template x-if="filteredShops.length === 0">
            <div class="text-center py-12">
                <p class="text-sm text-gray-500">No shops found.</p>
            </div>
        </template>
        <template x-for="shop in filteredShops" :key="shop.id ?? shop.local_id">
            @include('enumerator.components.shop-card')
        </template>
    </div>
</div>

<script>
function shopListScreen() {
    return {
        shops: [],
        search: '',
        activeTab: 'all',
        get filteredShops() {
            return this.shops.filter(s => {
                const matchTab = this.activeTab === 'all' || s.sync_status === this.activeTab;
                const q = this.search.toLowerCase();
                const matchSearch = !q ||
                    (s.owner_name ?? '').toLowerCase().includes(q) ||
                    (s.owner_phone ?? '').toLowerCase().includes(q) ||
                    (s.shop_number ?? '').toLowerCase().includes(q);
                return matchTab && matchSearch;
            });
        },
        async init() {
            await this.load();
            window.addEventListener('shop-saved', () => this.load());
        },
        async load() {
            this.shops = (await imermsDB.shops.toArray())
                .sort((a, b) => b.created_at - a.created_at);
        }
    };
}
</script>
