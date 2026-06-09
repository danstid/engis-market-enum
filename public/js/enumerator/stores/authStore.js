/**
 * authStore.js — Alpine.js global auth store
 * Persists token and user in IndexedDB.
 */

document.addEventListener('alpine:init', () => {

    Alpine.store('auth', {
        user:  null,
        token: null,
        ready: false,

        async init() {
            const tokenRow = await imermsDB.auth.get('token');
            const userRow  = await imermsDB.auth.get('user');
            if (tokenRow?.value && userRow?.value) {
                this.token = tokenRow.value;
                this.user  = userRow.value;
                Alpine.store('shell').navigate('dashboard');
            } else {
                Alpine.store('shell').navigate('login');
            }
            this.ready = true;
        },

        async login(login, password) {
            const res = await imermsAPI.post('/api/auth/login', {
                login,
                password,
                device_name: 'enumerator-pwa',
            });

            const { token, user } = res.data;

            if (!user.roles?.some(r => ['enumerator','engis_official','super_admin'].includes(r.name ?? r))) {
                throw new Error('Your account does not have enumerator access.');
            }

            this.token = token;
            this.user  = user;

            await imermsDB.auth.put({ key: 'token', value: token });
            await imermsDB.auth.put({ key: 'user',  value: user  });

            // Pre-cache reference data
            Alpine.store('sync').pendingCount = await imermsDB.shops
                .where('sync_status').equals('pending').count();

            Alpine.store('shell').navigate('dashboard');
        },

        async logout() {
            try {
                await imermsAPI.post('/api/auth/logout');
            } catch (e) { /* ignore network errors on logout */ }
            await this.clear();
            Alpine.store('shell').navigate('login');
        },

        async clear() {
            this.token = null;
            this.user  = null;
            await imermsDB.auth.clear();
        },
    });

});
