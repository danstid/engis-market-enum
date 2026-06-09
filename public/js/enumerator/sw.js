/**
 * sw.js — IMERMS Enumerator Service Worker
 * Strategy:
 *   - App shell (HTML, CSS, JS)  → Cache First
 *   - API GET requests           → Network First with cache fallback
 *   - API POST/PUT/PATCH         → Network only (handled by app-level offline queue)
 */

const CACHE_VERSION  = 'imerms-v1';
const SHELL_CACHE    = `${CACHE_VERSION}-shell`;
const API_CACHE      = `${CACHE_VERSION}-api`;

// App shell files to pre-cache on install
const SHELL_ASSETS = [
    '/enumerator/app',
    '/css/app.css',
    '/js/enumerator/app.js',
    '/js/enumerator/services/network.js',
    '/js/enumerator/services/storage.js',
    '/js/enumerator/services/api.js',
    '/js/enumerator/services/sync.js',
    '/js/enumerator/services/location.js',
    '/js/enumerator/services/camera.js',
    '/js/enumerator/stores/authStore.js',
    '/js/enumerator/stores/shopStore.js',
    '/js/enumerator/stores/syncStore.js',
    // CDN assets (pre-cache key versions)
    'https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js',
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
    'https://unpkg.com/dexie@3.2.4/dist/dexie.min.js',
    'https://unpkg.com/axios@1.6.8/dist/axios.min.js',
];

// ── Install: pre-cache shell ──────────────────────────────────────────────────
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(SHELL_CACHE)
            .then(cache => cache.addAll(SHELL_ASSETS))
            .then(() => self.skipWaiting())
    );
});

// ── Activate: clean old caches ────────────────────────────────────────────────
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(
                keys
                    .filter(k => k.startsWith('imerms-') && k !== SHELL_CACHE && k !== API_CACHE)
                    .map(k => caches.delete(k))
            )
        ).then(() => self.clients.claim())
    );
});

// ── Fetch: routing strategies ─────────────────────────────────────────────────
self.addEventListener('fetch', event => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip non-GET for API (app-level offline queue handles those)
    if (request.method !== 'GET') return;

    // Skip browser-extension and non-http requests
    if (!url.protocol.startsWith('http')) return;

    // ── 1. API GET requests → Network First ──────────────────────────────
    if (url.pathname.startsWith('/api/')) {
        event.respondWith(networkFirstWithCache(request, API_CACHE));
        return;
    }

    // ── 2. Enumerator app shell → Cache First ─────────────────────────────
    if (url.pathname.startsWith('/enumerator/') || SHELL_ASSETS.includes(request.url)) {
        event.respondWith(cacheFirstWithNetwork(request, SHELL_CACHE));
        return;
    }

    // ── 3. Everything else → Network with cache fallback ──────────────────
    event.respondWith(networkFirstWithCache(request, SHELL_CACHE));
});

// ── Strategy: Network First ───────────────────────────────────────────────────
async function networkFirstWithCache(request, cacheName) {
    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(cacheName);
            cache.put(request, response.clone());
        }
        return response;
    } catch {
        const cached = await caches.match(request);
        return cached ?? offlineFallback(request);
    }
}

// ── Strategy: Cache First ─────────────────────────────────────────────────────
async function cacheFirstWithNetwork(request, cacheName) {
    const cached = await caches.match(request);
    if (cached) {
        // Refresh cache in background (stale-while-revalidate)
        fetch(request).then(response => {
            if (response.ok) {
                caches.open(cacheName).then(c => c.put(request, response));
            }
        }).catch(() => {});
        return cached;
    }
    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(cacheName);
            cache.put(request, response.clone());
        }
        return response;
    } catch {
        return offlineFallback(request);
    }
}

// ── Offline fallback ──────────────────────────────────────────────────────────
async function offlineFallback(request) {
    // For navigation requests, serve the app shell
    if (request.mode === 'navigate') {
        const shell = await caches.match('/enumerator/app');
        if (shell) return shell;
    }
    return new Response(
        JSON.stringify({ error: 'offline', message: 'You are offline.' }),
        { status: 503, headers: { 'Content-Type': 'application/json' } }
    );
}

// ── Background sync (Web Background Sync API) ─────────────────────────────────
self.addEventListener('sync', event => {
    if (event.tag === 'sync-shops') {
        // Notify clients to trigger sync (they have access to IndexedDB)
        event.waitUntil(
            self.clients.matchAll().then(clients => {
                clients.forEach(client => client.postMessage({ type: 'TRIGGER_SYNC' }));
            })
        );
    }
});
