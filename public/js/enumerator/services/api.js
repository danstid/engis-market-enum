/**
 * api.js — Axios wrapper with offline queue and token injection
 */

const imermsAPI = (() => {
    const client = axios.create({
        baseURL: '/',
        timeout: 15000,
        headers: {
            'Accept':       'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
        },
    });

    // ── Request interceptor: inject Bearer token ──────────────────────────
    client.interceptors.request.use(async config => {
        const tokenRow = await imermsDB.auth.get('token');
        if (tokenRow?.value) {
            config.headers['Authorization'] = `Bearer ${tokenRow.value}`;
        }
        return config;
    });

    // ── Response interceptor: handle 401 (token expired) ─────────────────
    client.interceptors.response.use(
        res => res,
        async err => {
            if (err.response?.status === 401) {
                await imermsDB.auth.clear();
                Alpine.store('auth').clear();
                Alpine.store('shell').navigate('login');
            }
            return Promise.reject(err);
        }
    );

    // ── Offline-aware request ─────────────────────────────────────────────
    // If offline, enqueue the request and return a synthetic response
    const request = async (method, url, data = null, options = {}) => {
        if (!Alpine.store('network').online && options.queueOffline) {
            await imermsDB.queue.enqueue(method.toUpperCase(), { url, data });
            return { data: { queued: true }, status: 202 };
        }
        return client.request({ method, url, data, ...options });
    };

    return {
        get:    (url, options = {}) => request('GET', url, null, options),
        post:   (url, data, options = {}) => request('POST', url, data, options),
        put:    (url, data, options = {}) => request('PUT', url, data, options),
        patch:  (url, data, options = {}) => request('PATCH', url, data, options),
        delete: (url, options = {}) => request('DELETE', url, null, options),

        // Multipart for photo uploads
        postForm: (url, formData) => client.post(url, formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        }),

        // Raw axios instance for edge cases
        raw: client,
    };
})();
