<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="adminShell()" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'IMERMS' }} — ENGIS Admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @if(app()->environment('local') && file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="/css/app.css">
        <script src="/js/app.js" defer></script>
    @endif
    @livewireStyles
</head>
<body class="font-sans bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen">

{{-- Mobile overlay --}}
<div x-show="sidebarOpen && isMobile"
     x-cloak
     @click="sidebarOpen = false"
     class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

<div class="flex h-screen overflow-hidden">

    {{-- ── Sidebar ──────────────────────────────────────────────────────── --}}
    <aside x-cloak
           :class="[
               'fixed lg:relative inset-y-0 left-0 z-30 flex flex-col bg-engis-900 transition-all duration-300 ease-in-out overflow-hidden shrink-0',
               sidebarOpen ? 'w-64' : (isMobile ? 'w-0' : 'w-[4.5rem]')
           ]">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-4 py-5 border-b border-engis-800 shrink-0">
            <div class="w-9 h-9 rounded-lg bg-engis-500 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                </svg>
            </div>
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity duration-200 delay-100"
                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity duration-100" x-transition:leave-end="opacity-0"
                 class="overflow-hidden whitespace-nowrap">
                <p class="text-white font-bold text-sm leading-tight">IMERMS</p>
                <p class="text-engis-300 text-xs">ENGIS Platform</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto overflow-x-hidden py-4 px-2 space-y-0.5">
            <x-admin.nav-item route="admin.dashboard"    icon="home"         label="Dashboard" />
            <x-admin.nav-item route="admin.markets"      icon="map"          label="Markets" />
            <x-admin.nav-item route="admin.lines"        icon="view-list"    label="Lines / Sections" />
            <x-admin.nav-item route="admin.categories"   icon="tag"          label="Shop Categories" />
            <x-admin.nav-item route="admin.shops"        icon="store"        label="Shops" />
            <x-admin.nav-item route="admin.enumerators"  icon="users"        label="Enumerators" />

            <div class="my-2 border-t border-engis-800"></div>

            <x-admin.nav-item route="admin.bills"        icon="document-text" label="Bills" />
            <x-admin.nav-item route="admin.payments"     icon="credit-card"   label="Payments" />
            <x-admin.nav-item route="admin.insurance"    icon="shield-check"  label="Insurance" />

            <div class="my-2 border-t border-engis-800"></div>

            <x-admin.nav-item route="admin.notifications" icon="bell"         label="Notifications" />
            <x-admin.nav-item route="admin.reports"       icon="chart-bar"    label="Reports" />
            <x-admin.nav-item route="admin.audit-logs"    icon="clipboard-list" label="Audit Logs" />
            <x-admin.nav-item route="admin.users"         icon="user-group"   label="Users & Roles" />
            <x-admin.nav-item route="admin.settings"      icon="cog"          label="Settings" />
        </nav>

        {{-- Collapse toggle (desktop) --}}
        <button @click="sidebarOpen = !sidebarOpen"
                class="hidden lg:flex items-center justify-center h-10 border-t border-engis-800 text-engis-300 hover:text-white hover:bg-engis-800 transition-colors shrink-0">
            <svg :class="sidebarOpen ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-300"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
            </svg>
        </button>
    </aside>

    {{-- ── Main column ──────────────────────────────────────────────────── --}}
    <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

        {{-- Top bar --}}
        <x-admin.topbar />

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-4 lg:p-6">
            {{ $slot }}
        </main>
    </div>
</div>

@stack('modals')
@stack('scripts')
@livewireScripts

<script>
function adminShell() {
    const stored = localStorage.getItem('sidebar');
    const dark   = localStorage.getItem('darkMode') === 'true';
    const open   = window.innerWidth >= 1024 ? (stored !== 'false') : false;

    // Register store so nav-item components can read it
    Alpine.store('sidebar', { open });

    return {
        sidebarOpen: open,
        isMobile: window.innerWidth < 1024,
        darkMode: dark,
        init() {
            window.addEventListener('resize', () => {
                this.isMobile = window.innerWidth < 1024;
                if (!this.isMobile && !this.sidebarOpen) this.sidebarOpen = true;
            });
            this.$watch('sidebarOpen', v => {
                localStorage.setItem('sidebar', v);
                Alpine.store('sidebar').open = v;
            });
            this.$watch('darkMode', v => localStorage.setItem('darkMode', v));
        },
        toggleDark() { this.darkMode = !this.darkMode; },
    };
}
</script>
</body>
</html>
