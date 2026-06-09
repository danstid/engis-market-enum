/**
 * sync.js — Background sync engine
 * Processes pending shops from IndexedDB → POST /api/enumerator/shops/bulk-sync
 */

const imermsSync = {
    async run() {
        const store = Alpine.store('sync');
        if (store.syncing || !Alpine.store('network').online) return;

        const pending = await imermsDB.shops.getPending();
        if (pending.length === 0) return;

        store.syncing  = true;
        store.progress = 0;
        store.lastMessage = `Syncing ${pending.length} shops...`;

        let created = 0, failed = 0;

        try {
            // Build bulk payload — strip local-only fields
            const payload = pending.map(shop => ({
                local_id:           shop.local_id,
                market_id:          shop.market_id,
                market_line_id:     shop.market_line_id,
                shop_category_id:   shop.shop_category_id,
                owner_name:         shop.owner_name,
                owner_phone:        shop.owner_phone,
                owner_email:        shop.owner_email ?? null,
                owner_nin:          shop.owner_nin ?? null,
                business_name:      shop.business_name ?? null,
                dimensions_length:  shop.dimensions_length,
                dimensions_width:   shop.dimensions_width,
                lat:                shop.lat,
                lng:                shop.lng,
                enumeration_date:   shop.enumeration_date,
            }));

            const res = await imermsAPI.post('/api/enumerator/shops/bulk-sync', { shops: payload });
            const { created: createdShops, failed: failedItems } = res.data;

            // Update local records with server data
            for (const serverShop of createdShops) {
                const local = pending.find(p => p.local_id === serverShop.local_id);
                if (local) {
                    await imermsDB.shops.put({
                        ...local,
                        ...serverShop,
                        id:          serverShop.id,
                        shop_number: serverShop.shop_number,
                        sync_status: 'synced',
                    });
                    created++;
                }
            }

            // Mark failures
            for (const fail of failedItems) {
                const local = pending.find(p => p.local_id === fail.local_id);
                if (local) {
                    await imermsDB.shops.update(local.id, { sync_status: 'failed', sync_error: fail.error });
                    failed++;
                }
            }

            store.progress    = 100;
            store.lastSuccess = true;
            store.lastMessage = `Synced ${created} shops${failed ? `, ${failed} failed` : ''}.`;
            store.pendingCount = await imermsDB.shops.where('sync_status').equals('pending').count();

            // Log to sync log table
            await imermsDB.syncLog.add({
                message:   store.lastMessage,
                success:   failed === 0,
                timestamp: Date.now(),
            });

        } catch (err) {
            store.lastMessage = `Sync failed: ${err.response?.data?.message ?? err.message}`;
            store.lastSuccess = false;
            await imermsDB.syncLog.add({
                message:   store.lastMessage,
                success:   false,
                timestamp: Date.now(),
            });
        } finally {
            store.syncing = false;
        }
    },
};
