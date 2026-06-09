/**
 * app.js — IMERMS Enumerator PWA entry point
 * Registers service worker, bootstraps Alpine stores and shell component.
 */

// ── Service Worker registration ───────────────────────────────────────────────
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/js/enumerator/sw.js', { scope: '/enumerator/' })
            .then(reg => {
                console.log('[SW] Registered, scope:', reg.scope);
                // Check for updates every 60s
                setInterval(() => reg.update(), 60_000);
            })
            .catch(err => console.warn('[SW] Registration failed:', err));
    });
}

// ── Root Alpine component: appShell ──────────────────────────────────────────
function appShell() {
    return {
        screen: 'login',

        init() {
            // Wire shell store → component screen property
            Alpine.store('shell', {
                navigate: (screen) => { this.screen = screen; },
            });

            // Initialise all stores
            Alpine.store('auth').init();
            Alpine.store('sync').init();

            // Start network monitor
            imermsNetwork.init();

            // Auto-sync on foreground resume (Android WebView fires visibilitychange)
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible' && Alpine.store('network').online) {
                    Alpine.store('sync').triggerSync();
                }
            });

            // Listen for SW background sync trigger message
            navigator.serviceWorker?.addEventListener('message', event => {
                if (event.data?.type === 'TRIGGER_SYNC') {
                    Alpine.store('sync').triggerSync();
                }
            });

            // Register background sync tag when coming back online
            window.addEventListener('online', () => {
                navigator.serviceWorker?.ready.then(reg => {
                    reg.sync?.register('sync-shops').catch(() => {
                        Alpine.store('sync').triggerSync();
                    });
                });
            });
        },

        navigate(screen) {
            this.screen = screen;
        },
    };
}

