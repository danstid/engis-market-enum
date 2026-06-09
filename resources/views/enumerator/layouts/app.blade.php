<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#0066CC">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IMERMS Enumerator</title>

    <link rel="manifest" href="/enumerator/manifest.json">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    {{-- Tailwind CDN (uses same compiled CSS as admin since we share the build) --}}
    @if(app()->environment('local') && file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @else
        <link rel="stylesheet" href="/css/app.css">
    @endif

    <style>
        /* Safe area insets for notched phones */
        body { padding-bottom: env(safe-area-inset-bottom); }
        .safe-bottom { padding-bottom: calc(0.5rem + env(safe-area-inset-bottom)); }
        /* Prevent tap highlight on buttons */
        button, a { -webkit-tap-highlight-color: transparent; }
        /* Smooth page transitions */
        [x-show] { transition: opacity 0.15s ease; }
        /* Prevent overscroll bounce */
        html, body { overscroll-behavior: none; height: 100%; }
        /* Hide scrollbar on mobile panels */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="font-sans bg-gray-950 text-gray-100 h-full overflow-hidden">

{{-- Root app container --}}
<div
    id="app"
    x-data="appShell()"
    x-init="init()"
    class="h-full flex flex-col"
>

    {{-- Offline banner --}}
    @include('enumerator.partials.offline-banner')

    {{-- Sync status bar --}}
    @include('enumerator.partials.sync-status')

    {{-- Screen router --}}
    <div class="flex-1 overflow-hidden relative">

        {{-- Login screen --}}
        <div x-show="screen === 'login'" x-cloak class="absolute inset-0 overflow-y-auto">
            @include('enumerator.screens.login')
        </div>

        {{-- Dashboard --}}
        <div x-show="screen === 'dashboard'" x-cloak class="absolute inset-0 overflow-y-auto scrollbar-hide">
            @include('enumerator.screens.dashboard')
        </div>

        {{-- Market selection --}}
        <div x-show="screen === 'markets'" x-cloak class="absolute inset-0 overflow-y-auto scrollbar-hide">
            @include('enumerator.screens.market-selection')
        </div>

        {{-- Shop form (create / edit) --}}
        <div x-show="screen === 'shop-form'" x-cloak class="absolute inset-0 overflow-y-auto scrollbar-hide">
            @include('enumerator.screens.shop-form')
        </div>

        {{-- Shop list --}}
        <div x-show="screen === 'shop-list'" x-cloak class="absolute inset-0 overflow-y-auto scrollbar-hide">
            @include('enumerator.screens.shop-list')
        </div>

        {{-- Sync status screen --}}
        <div x-show="screen === 'sync'" x-cloak class="absolute inset-0 overflow-y-auto scrollbar-hide">
            @include('enumerator.screens.sync-status')
        </div>

    </div>

    {{-- Bottom nav (hidden on login) --}}
    <nav x-show="screen !== 'login'" x-cloak
        class="bg-gray-900 border-t border-gray-800 flex items-center safe-bottom shrink-0 z-20">
        @foreach([
            ['screen' => 'dashboard',  'icon' => 'home',    'label' => 'Home'],
            ['screen' => 'markets',    'icon' => 'map',     'label' => 'Markets'],
            ['screen' => 'shop-form',  'icon' => 'plus',    'label' => 'Enumerate'],
            ['screen' => 'shop-list',  'icon' => 'list',    'label' => 'Shops'],
            ['screen' => 'sync',       'icon' => 'sync',    'label' => 'Sync'],
        ] as $nav)
        <button
            @click="navigate('{{ $nav['screen'] }}')"
            class="flex-1 flex flex-col items-center py-2 px-1 transition-colors"
            :class="screen === '{{ $nav['screen'] }}'
                ? 'text-engis-400'
                : 'text-gray-500 hover:text-gray-300'"
        >
            {{-- Icons --}}
            @if($nav['icon'] === 'home')
            <svg class="w-6 h-6 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            @elseif($nav['icon'] === 'map')
            <svg class="w-6 h-6 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            @elseif($nav['icon'] === 'plus')
            <svg class="w-6 h-6 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            @elseif($nav['icon'] === 'list')
            <svg class="w-6 h-6 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            @elseif($nav['icon'] === 'sync')
            <svg class="w-6 h-6 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            @endif
            <span class="text-[10px] font-medium">{{ $nav['label'] }}</span>
            {{-- Pending badge on Sync --}}
            @if($nav['screen'] === 'sync')
            <span x-show="$store.sync.pendingCount > 0" x-cloak
                x-text="$store.sync.pendingCount"
                class="absolute -top-0.5 right-1/4 bg-red-500 text-white text-[9px] font-bold rounded-full px-1 min-w-[16px] text-center">
            </span>
            @endif
        </button>
        @endforeach
    </nav>

</div>

{{-- Alpine.js CDN --}}
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
{{-- Leaflet --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
{{-- Dexie.js (IndexedDB) --}}
<script src="https://unpkg.com/dexie@3.2.4/dist/dexie.min.js"></script>
{{-- Axios --}}
<script src="https://unpkg.com/axios@1.6.8/dist/axios.min.js"></script>

{{-- App JS modules (load order matters) --}}
<script src="/js/enumerator/services/network.js"></script>
<script src="/js/enumerator/services/storage.js"></script>
<script src="/js/enumerator/services/api.js"></script>
<script src="/js/enumerator/services/sync.js"></script>
<script src="/js/enumerator/services/location.js"></script>
<script src="/js/enumerator/services/camera.js"></script>
<script src="/js/enumerator/stores/authStore.js"></script>
<script src="/js/enumerator/stores/shopStore.js"></script>
<script src="/js/enumerator/stores/syncStore.js"></script>
<script src="/js/enumerator/app.js"></script>

</body>
</html>
