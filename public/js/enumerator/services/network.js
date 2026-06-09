/**
 * network.js — Connectivity detection
 * Updates Alpine.store('network').online on change.
 * Triggers sync when connection is restored.
 */

const imermsNetwork = {
    init() {
        window.addEventListener('online',  () => this._onChange(true));
        window.addEventListener('offline', () => this._onChange(false));
        // Periodic check (navigator.onLine can be stale in WebViews)
        setInterval(() => this._check(), 30_000);
    },

    async _check() {
        try {
            await fetch('/ping', { method: 'HEAD', cache: 'no-cache', signal: AbortSignal.timeout(3000) });
            this._onChange(true);
        } catch {
            this._onChange(false);
        }
    },

    _onChange(online) {
        const store = Alpine.store('network');
        const wasOffline = !store.online;
        store.online = online;
        // Auto-sync when coming back online
        if (online && wasOffline) {
            setTimeout(() => imermsSync.run(), 1000);
        }
    },
};
