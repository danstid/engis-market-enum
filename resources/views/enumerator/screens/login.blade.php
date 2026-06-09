<div
    x-data="loginScreen()"
    class="min-h-screen bg-gray-950 flex flex-col items-center justify-center px-6 py-12"
>
    {{-- Logo --}}
    <div class="mb-8 text-center">
        <div class="w-16 h-16 rounded-2xl bg-engis-600 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white">IMERMS</h1>
        <p class="text-sm text-gray-400 mt-1">Field Enumeration App</p>
    </div>

    {{-- Login card --}}
    <div class="w-full max-w-sm bg-gray-900 rounded-2xl border border-gray-800 p-6 space-y-4">

        <h2 class="text-base font-semibold text-white">Sign In</h2>

        {{-- Error --}}
        <div x-show="error" x-cloak class="flex items-center gap-2 p-3 bg-red-900/40 border border-red-800 rounded-xl text-red-300 text-sm">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            <span x-text="error"></span>
        </div>

        {{-- Phone/Email --}}
        <div>
            <label class="block text-xs font-semibold text-gray-400 mb-1.5 uppercase tracking-wide">Phone or Email</label>
            <input
                type="text"
                x-model="form.login"
                inputmode="tel"
                autocomplete="username"
                placeholder="08012345678"
                @keydown.enter="submit()"
                class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 text-sm focus:outline-none focus:border-engis-500 focus:ring-1 focus:ring-engis-500"
            >
        </div>

        {{-- Password --}}
        <div>
            <label class="block text-xs font-semibold text-gray-400 mb-1.5 uppercase tracking-wide">Password</label>
            <div class="relative">
                <input
                    :type="showPassword ? 'text' : 'password'"
                    x-model="form.password"
                    autocomplete="current-password"
                    @keydown.enter="submit()"
                    class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 pr-10 text-white placeholder-gray-600 text-sm focus:outline-none focus:border-engis-500 focus:ring-1 focus:ring-engis-500"
                >
                <button type="button" @click="showPassword = !showPassword"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300">
                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg x-show="showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                </button>
            </div>
        </div>

        {{-- Submit --}}
        <button
            @click="submit()"
            :disabled="loading"
            class="w-full bg-engis-600 hover:bg-engis-700 disabled:opacity-60 text-white font-semibold py-3 rounded-xl transition-colors text-sm"
        >
            <span x-show="!loading">Sign In</span>
            <span x-show="loading" class="flex items-center justify-center gap-2">
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
                Signing in...
            </span>
        </button>

    </div>

    <p class="mt-6 text-xs text-gray-600">IMERMS v1.0 · Powered by ENGIS</p>
</div>

<script>
function loginScreen() {
    return {
        form: { login: '', password: '' },
        loading: false,
        error: '',
        showPassword: false,
        async submit() {
            this.error = '';
            if (!this.form.login || !this.form.password) {
                this.error = 'Please enter your phone/email and password.';
                return;
            }
            this.loading = true;
            try {
                await Alpine.store('auth').login(this.form.login, this.form.password);
                // Navigate to dashboard on success (handled by appShell)
            } catch (e) {
                this.error = e.message || 'Login failed. Please try again.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
