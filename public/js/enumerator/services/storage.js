/**
 * storage.js — Dexie.js IndexedDB wrapper
 * All offline data lives here. Schema versioning keeps upgrades safe.
 */

const imermsDB = new Dexie('imerms_enumerator');

imermsDB.version(1).stores({
    // Shops pending/synced — local_id is the offline key
    shops:      '++id, local_id, sync_status, market_id, market_line_id, owner_phone, created_at',

    // Reference data cached from API
    markets:    'id, status',
    lines:      'id, market_id, status',
    categories: 'id, status',

    // Offline operation queue (for generic deferred API calls)
    queue:      '++id, type, status, created_at',

    // Sync log for the sync screen
    syncLog:    '++id, timestamp, success',

    // Auth token cache
    auth:       'key',
});

// Convenience helpers
imermsDB.shops.getPending = function () {
    return this.where('sync_status').equals('pending').toArray();
};

imermsDB.queue.enqueue = async function (type, payload) {
    return this.add({ type, payload, status: 'pending', created_at: Date.now(), attempts: 0 });
};
