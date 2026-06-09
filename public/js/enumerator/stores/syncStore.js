/**
 * syncStore.js — Alpine.js global sync state store
 */

document.addEventListener('alpine:init', () => {

    Alpine.store('sync', {
        syncing:      false,
        progress:     0,
        pendingCount: 0,
        lastMessage:  '',
        lastSuccess:  false,

        async init() {
            this.pendingCount = await imermsDB.shops
                .where('sync_status').equals('pending').count();
        },

        incrementPending() {
            this.pendingCount++;
        },

        async triggerSync() {
            await imermsSync.run();
            // Refresh count after sync
            this.pendingCount = await imermsDB.shops
                .where('sync_status').equals('pending').count();
        },
    });

    Alpine.store('network', {
        online: navigator.onLine,
    });

});
