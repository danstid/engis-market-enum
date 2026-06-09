<div x-data="syncScreen()" x-init="init()" class="pb-4">

    <div class="bg-gray-900 px-4 pt-4 pb-4 border-b border-gray-800">
        <h2 class="text-lg font-bold text-white">Sync Status</h2>
        <p class="text-xs text-gray-500 mt-0.5">Upload pending shops to the server</p>
    </div>

    <div class="px-4 py-4 space-y-4">

        {{-- Status card --}}
        <div class="bg-gray-900 rounded-2xl border border-gray-800 p-4">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Network</p>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full"
                            :class="$store.network.online ? 'bg-green-500' : 'bg-red-500'"></span>
                        <span class="text-sm font-semibold text-white"
                            x-text="$store.network.online ? 'Online' : 'Offline'"></span>
                    </div>
                </div>
                <button
                    @click="$store.sync.triggerSync()"
                    :disabled="$store.sync.syncing || !$store.network.online"
                    class="flex items-center gap-2 px-4 py-2 bg-engis-600 hover:bg-engis-700 disabled:opacity-50 text-white text-sm font-semibold rounded-xl transition-colors"
                >
                    <svg :class="$store.sync.syncing ? 'animate-spin' : ''" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span x-text="$store.sync.syncing ? 'Syncing...' : 'Sync Now'"></span>
                </button>
            </div>

            {{-- Progress bar --}}
            <div x-show="$store.sync.syncing" class="mb-4">
                <div class="flex justify-between text-xs text-gray-500 mb-1">
                    <span>Uploading...</span>
                    <span x-text="`${$store.sync.progress}%`"></span>
                </div>
                <div class="h-2 bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-2 bg-engis-500 rounded-full transition-all duration-300"
                        :style="`width: ${$store.sync.progress}%`"></div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-3 text-center">
                <div>
                    <p class="text-xl font-bold text-yellow-400" x-text="stats.pending"></p>
                    <p class="text-xs text-gray-500 mt-0.5">Pending</p>
                </div>
                <div>
                    <p class="text-xl font-bold text-green-400" x-text="stats.synced"></p>
                    <p class="text-xs text-gray-500 mt-0.5">Synced</p>
                </div>
                <div>
                    <p class="text-xl font-bold text-red-400" x-text="stats.failed"></p>
                    <p class="text-xs text-gray-500 mt-0.5">Failed</p>
                </div>
            </div>
        </div>

        {{-- Pending shops list --}}
        <div x-show="pendingShops.length > 0">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Pending Shops</h3>
            <div class="space-y-2">
                <template x-for="shop in pendingShops" :key="shop.local_id">
                    <div class="flex items-center gap-3 bg-gray-900 border border-yellow-900/40 rounded-xl p-3">
                        <div class="w-2 h-2 bg-yellow-400 rounded-full shrink-0"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-white truncate" x-text="shop.owner_name"></p>
                            <p class="text-xs text-gray-500" x-text="shop.owner_phone"></p>
                        </div>
                        <span class="text-xs text-yellow-400 font-medium">Pending</span>
                    </div>
                </template>
            </div>
        </div>

        {{-- Sync log --}}
        <div x-show="syncLog.length > 0">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Sync Log</h3>
            <div class="bg-gray-900 border border-gray-800 rounded-2xl divide-y divide-gray-800">
                <template x-for="entry in syncLog" :key="entry.id">
                    <div class="flex items-center justify-between px-4 py-3">
                        <div>
                            <p class="text-sm text-white" x-text="entry.message"></p>
                            <p class="text-xs text-gray-500" x-text="new Date(entry.timestamp).toLocaleString()"></p>
                        </div>
                        <span :class="entry.success ? 'text-green-400' : 'text-red-400'" class="text-xs font-semibold"
                            x-text="entry.success ? 'OK' : 'FAILED'"></span>
                    </div>
                </template>
            </div>
        </div>

    </div>
</div>

<script>
function syncScreen() {
    return {
        stats: { pending: 0, synced: 0, failed: 0 },
        pendingShops: [],
        syncLog: [],
        async init() {
            await this.load();
            this.$watch('$store.sync.syncing', () => this.load());
        },
        async load() {
            const shops = await imermsDB.shops.toArray();
            this.stats.pending = shops.filter(s => s.sync_status === 'pending').length;
            this.stats.synced  = shops.filter(s => s.sync_status === 'synced').length;
            this.stats.failed  = shops.filter(s => s.sync_status === 'failed').length;
            this.pendingShops  = shops.filter(s => s.sync_status === 'pending');
            this.syncLog       = (await imermsDB.syncLog.orderBy('timestamp').reverse().limit(20).toArray());
        }
    };
}
</script>
