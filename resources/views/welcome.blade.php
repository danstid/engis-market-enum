<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', mobileMenu: false }"
    x-init="$watch('darkMode', v => localStorage.setItem('darkMode', v))"
    :class="{ 'dark': darkMode }"
    class="scroll-smooth"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="IMERMS — Integrated Market Enumeration, Revenue & Management System. Digitising formal market governance across Nigeria.">
    <meta property="og:title" content="IMERMS — ENGIS Market Management Platform">
    <meta property="og:description" content="Digitising market governance in Nigeria — shop enumeration, billing, payments, GIS mapping and reporting in one platform.">
    <meta property="og:type" content="website">

    <title>IMERMS — ENGIS Market Management Platform</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @if(app()->environment('local') && file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="/css/app.css">
    @endif
</head>
<body class="font-sans antialiased bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 transition-colors duration-300">

    {{-- Section 2: Navbar --}}
    <nav
        x-data="{ scrolled: false }"
        x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
        :class="scrolled ? 'bg-white/95 dark:bg-gray-950/95 shadow-sm' : 'bg-transparent'"
        class="fixed top-0 inset-x-0 z-50 backdrop-blur-md border-b border-transparent transition-all duration-300"
        :style="scrolled ? 'border-color: rgb(229 231 235 / 0.6)' : ''"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="/" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-8 h-8 rounded-lg bg-engis-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <p class="text-sm font-bold text-gray-900 dark:text-white tracking-tight">IMERMS</p>
                        <p class="text-[10px] text-gray-400 dark:text-gray-500 font-medium">ENGIS Platform</p>
                    </div>
                </a>

                {{-- Desktop nav links --}}
                <div class="hidden md:flex items-center gap-6">
                    @foreach([
                        ['#features',   'Features'],
                        ['#how-it-works','How It Works'],
                        ['#modules',    'Modules'],
                    ] as [$href, $label])
                    <a href="{{ $href }}"
                        class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-engis-600 dark:hover:text-engis-400 transition-colors">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>

                {{-- Right actions --}}
                <div class="flex items-center gap-2">

                    {{-- Dark mode toggle --}}
                    <button
                        @click="darkMode = !darkMode"
                        class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                        :title="darkMode ? 'Switch to light mode' : 'Switch to dark mode'"
                    >
                        <svg x-show="!darkMode" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>

                    {{-- Login --}}
                    <a href="{{ route('login') }}"
                        class="hidden sm:inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm">
                        Login
                    </a>

                    {{-- Dashboard (authenticated users) --}}
                    @auth
                    <a href="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white bg-engis-600 hover:bg-engis-700 rounded-xl transition-colors shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </a>
                    @endauth

                    {{-- Mobile hamburger --}}
                    <button
                        @click="mobileMenu = !mobileMenu"
                        class="md:hidden p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                    >
                        <svg x-show="!mobileMenu" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileMenu" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>

                </div>
            </div>
        </div>

        {{-- Mobile drawer --}}
        <div
            x-show="mobileMenu"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden bg-white dark:bg-gray-950 border-t border-gray-200 dark:border-gray-800 px-4 py-4 space-y-1"
        >
            @foreach([
                ['#features',    'Features'],
                ['#how-it-works','How It Works'],
                ['#modules',     'Modules'],
            ] as [$href, $label])
            <a href="{{ $href }}" @click="mobileMenu = false"
                class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                {{ $label }}
            </a>
            @endforeach
            <div class="pt-2 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('login') }}"
                    class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-engis-600 dark:text-engis-400 hover:bg-engis-50 dark:hover:bg-engis-900/20 transition-colors">
                    Login
                </a>
            </div>
        </div>
    </nav>
    {{-- End Section 2 --}}
    {{-- Section 3: Hero --}}
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-engis-900 via-engis-800 to-engis-950 dark:from-gray-950 dark:via-engis-950 dark:to-gray-950">

        {{-- Background grid pattern --}}
        <div class="absolute inset-0 opacity-10" style="background-image: url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\");"></div>

        {{-- Glowing orbs --}}
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-engis-500/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center pt-24 pb-16">

            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-white text-xs font-semibold mb-8 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-engis-400 animate-pulse"></span>
                Powered by ENGIS GIS Platform
            </div>

            {{-- Headline --}}
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight mb-6">
                Digitising Market Governance
                <span class="block text-engis-300">Across Nigeria</span>
            </h1>

            {{-- Subheadline --}}
            <p class="max-w-2xl mx-auto text-lg text-engis-100/80 leading-relaxed mb-10">
                IMERMS is a complete platform for market authorities to enumerate shops,
                generate bills, collect payments, and track revenue — all in one place,
                with full GIS mapping and audit trail.
            </p>

            {{-- CTA Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-engis-700 font-bold text-sm rounded-2xl hover:bg-engis-50 transition-colors shadow-lg shadow-black/20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Get Started
                </a>
                <a href="#features"
                    class="inline-flex items-center gap-2 px-8 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold text-sm rounded-2xl border border-white/20 transition-colors backdrop-blur-sm">
                    Learn More
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </a>
            </div>

            {{-- Feature pills --}}
            <div class="flex flex-wrap items-center justify-center gap-2">
                @foreach([
                    'Shop Enumeration', 'Automated Billing', 'Payment Collection',
                    'GIS Heatmaps', 'SMS Notifications', 'Audit Trail',
                ] as $pill)
                <span class="px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-white/70 text-xs font-medium backdrop-blur-sm">
                    {{ $pill }}
                </span>
                @endforeach
            </div>

        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-1 text-white/40">
            <span class="text-xs font-medium">Scroll</span>
            <svg class="w-4 h-4 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

    </section>
    {{-- End Section 3 --}}
    {{-- Section 4: Stats Bar --}}
    <section class="bg-engis-900 dark:bg-gray-900 border-y border-engis-800 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                $statsData = [
                    ['value' => \App\Models\Market::count(),                                          'label' => 'Markets Managed',    'suffix' => '',  'format' => false, 'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064'],
                    ['value' => \App\Models\Shop::count(),                                           'label' => 'Shops Enumerated',   'suffix' => '+', 'format' => false, 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
                    ['value' => \App\Models\Bill::count(),                                           'label' => 'Bills Generated',    'suffix' => '+', 'format' => false, 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['value' => \App\Models\Payment::where('status','completed')->sum('amount'),     'label' => 'Revenue Collected',  'suffix' => '',  'format' => true,  'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                ];
                @endphp

                @foreach($statsData as $stat)
                <div
                    x-data="{ count: 0, target: {{ (int) $stat['value'] }} }"
                    x-intersect.once="
                        let start = 0;
                        const step = Math.max(1, Math.ceil(target / 60));
                        const timer = setInterval(() => {
                            start += step;
                            if (start >= target) { count = target; clearInterval(timer); }
                            else { count = start; }
                        }, 20);
                    "
                    class="text-center"
                >
                    <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 rounded-2xl bg-engis-800 dark:bg-gray-800">
                        <svg class="w-6 h-6 text-engis-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/>
                        </svg>
                    </div>
                    <p class="text-3xl sm:text-4xl font-extrabold text-white mb-1">
                        @if($stat['format'])
                        <span x-text="'\u20a6' + Intl.NumberFormat('en').format(count)">₦{{ number_format((int)$stat['value']) }}</span>
                        @else
                        <span x-text="Intl.NumberFormat('en').format(count) + '{{ $stat['suffix'] }}'">
                            {{ number_format((float)$stat['value'], 2) . $stat['suffix'] }}
                        </span>
                        @endif
                    </p>
                    <p class="text-sm font-medium text-engis-300 dark:text-gray-400">{{ $stat['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- End Section 4 --}}
    {{-- Section 5: Features Grid --}}
    <section id="features" class="py-20 bg-white dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-engis-50 dark:bg-engis-900/20 text-engis-600 dark:text-engis-400 text-xs font-semibold mb-4">Features</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white mb-4">Everything you need to manage formal markets</h2>
                <p class="max-w-2xl mx-auto text-gray-500 dark:text-gray-400 text-base">One platform covering the full lifecycle of market governance — from field enumeration to revenue reporting.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['color'=>'engis',  'title'=>'Shop Enumeration',    'desc'=>'Field agents register shops with GPS coordinates, QR codes, owner details, dimensions, and photo capture — all from a mobile device.',                                                          'icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['color'=>'blue',   'title'=>'Automated Billing',   'desc'=>'Bulk bill generation wizard creates dimension-adjusted rent bills across markets, lines, and categories in seconds — with per-shop overrides.',                                              'icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['color'=>'green',  'title'=>'Payment Collection',  'desc'=>'Accept payments via Paystack, Flutterwave, or cash. Partial payments supported. PDF receipts generated and sent automatically.',                                                              'icon'=>'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                    ['color'=>'purple', 'title'=>'GIS Mapping',         'desc'=>'Spatial shop registry with MySQL geometry columns. Interactive Leaflet heatmaps show shop density, overdue bills, and unenumerated areas.',                                                   'icon'=>'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'],
                    ['color'=>'yellow', 'title'=>'Reports & Exports',   'desc'=>'Excel exports for bills and shops, PDF receipt generation, full audit trail on every financial action, and real-time dashboard KPIs.',                                                       'icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['color'=>'red',    'title'=>'SMS Notifications',   'desc'=>'Automated SMS reminders for overdue bills, payment receipts, and custom broadcasts to shop owners — with full delivery logs.',                                                               'icon'=>'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                ] as $feature)
                @php
                    $bg = ['engis'=>'bg-engis-50 dark:bg-engis-900/20','blue'=>'bg-blue-50 dark:bg-blue-900/20','green'=>'bg-green-50 dark:bg-green-900/20','purple'=>'bg-purple-50 dark:bg-purple-900/20','yellow'=>'bg-yellow-50 dark:bg-yellow-900/20','red'=>'bg-red-50 dark:bg-red-900/20'][$feature['color']];
                    $ic = ['engis'=>'text-engis-600 dark:text-engis-400','blue'=>'text-blue-600 dark:text-blue-400','green'=>'text-green-600 dark:text-green-400','purple'=>'text-purple-600 dark:text-purple-400','yellow'=>'text-yellow-600 dark:text-yellow-400','red'=>'text-red-600 dark:text-red-400'][$feature['color']];
                    $parts = explode(' M', $feature['icon']);
                @endphp
                <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-engis-300 dark:hover:border-engis-700 hover:shadow-lg transition-all duration-200">
                    <div class="w-12 h-12 rounded-2xl {{ $bg }} flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 {{ $ic }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            @foreach($parts as $i => $part)
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $i === 0 ? $part : 'M'.$part }}"/>
                            @endforeach
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mb-2">{{ $feature['title'] }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- End Section 5 --}}
    {{-- Section 6: How It Works --}}
    <section id="how-it-works" class="py-20 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Heading --}}
            <div class="text-center mb-16">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-engis-50 dark:bg-engis-900/20 text-engis-600 dark:text-engis-400 text-xs font-semibold mb-4">How It Works</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white mb-4">Simple 3-step process</h2>
                <p class="max-w-xl mx-auto text-gray-500 dark:text-gray-400 text-base">From field registration to revenue collection — IMERMS handles every step.</p>
            </div>

            {{-- Steps --}}
            <div class="relative">

                {{-- Connector line (desktop only) --}}
                <div class="hidden lg:block absolute top-16 left-1/6 right-1/6 h-0.5 bg-gradient-to-r from-engis-200 via-engis-400 to-engis-200 dark:from-engis-900 dark:via-engis-600 dark:to-engis-900"></div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    @foreach([
                        [
                            'step'  => '01',
                            'color' => 'engis',
                            'title' => 'Enumerate',
                            'sub'   => 'Field Registration',
                            'desc'  => 'Enumerators visit markets and register each shop using the mobile-friendly admin panel. GPS coordinates, QR codes, owner details, dimensions, and photos are captured on-site.',
                            'icon'  => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
                            'points'=> ['GPS + QR code per shop', 'Owner KYC details', 'Dimension-based categorisation'],
                        ],
                        [
                            'step'  => '02',
                            'color' => 'blue',
                            'title' => 'Generate Bills',
                            'sub'   => 'Automated Billing',
                            'desc'  => 'Finance officers use the bulk bill generation wizard to create annual or periodic bills across selected markets, lines, and categories — with per-shop amount overrides.',
                            'icon'  => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                            'points'=> ['Dimension-adjusted rent formula', 'Insurance auto-calculated at 10%', 'Background queue processing'],
                        ],
                        [
                            'step'  => '03',
                            'color' => 'green',
                            'title' => 'Collect & Track',
                            'sub'   => 'Payments & Reporting',
                            'desc'  => 'Payments are recorded via Paystack, Flutterwave, or cash. PDF receipts are issued instantly. Revenue dashboards and Excel exports give full visibility.',
                            'icon'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                            'points'=> ['Multi-channel payment support', 'Instant PDF receipt generation', 'Full audit trail on every action'],
                        ],
                    ] as $step)
                    @php
                        $ring  = ['engis'=>'ring-engis-200 dark:ring-engis-800',  'blue'=>'ring-blue-200 dark:ring-blue-800',  'green'=>'ring-green-200 dark:ring-green-800' ][$step['color']];
                        $bg    = ['engis'=>'bg-engis-600',                         'blue'=>'bg-blue-600',                        'green'=>'bg-green-600'                        ][$step['color']];
                        $light = ['engis'=>'bg-engis-50 dark:bg-engis-900/20',    'blue'=>'bg-blue-50 dark:bg-blue-900/20',    'green'=>'bg-green-50 dark:bg-green-900/20'   ][$step['color']];
                        $text  = ['engis'=>'text-engis-600 dark:text-engis-400',  'blue'=>'text-blue-600 dark:text-blue-400',  'green'=>'text-green-600 dark:text-green-400' ][$step['color']];
                        $dot   = ['engis'=>'bg-engis-500', 'blue'=>'bg-blue-500', 'green'=>'bg-green-500'][$step['color']];
                        $parts = explode(' M', $step['icon']);
                    @endphp
                    <div class="flex flex-col items-center text-center lg:items-center">

                        {{-- Step circle --}}
                        <div class="relative mb-6">
                            <div class="w-16 h-16 rounded-2xl {{ $bg }} flex items-center justify-center shadow-lg ring-4 {{ $ring }}">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    @foreach($parts as $i => $part)
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $i === 0 ? $part : 'M'.$part }}"/>
                                    @endforeach
                                </svg>
                            </div>
                            <span class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-white dark:bg-gray-900 border-2 {{ str_replace('ring-','border-',$ring) }} flex items-center justify-center text-xs font-bold {{ $text }}">{{ $step['step'] }}</span>
                        </div>

                        {{-- Content --}}
                        <span class="text-xs font-semibold uppercase tracking-widest {{ $text }} mb-1">{{ $step['sub'] }}</span>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ $step['title'] }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed mb-5 max-w-xs">{{ $step['desc'] }}</p>

                        {{-- Bullet points --}}
                        <ul class="space-y-2 text-left w-full max-w-xs">
                            @foreach($step['points'] as $point)
                            <li class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dot }} shrink-0"></span>
                                {{ $point }}
                            </li>
                            @endforeach
                        </ul>

                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- End Section 6 --}}
    {{-- Section 7: Modules Showcase --}}
    <section id="modules" class="py-20 bg-white dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Heading --}}
            <div class="text-center mb-12">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-engis-50 dark:bg-engis-900/20 text-engis-600 dark:text-engis-400 text-xs font-semibold mb-4">Platform</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white mb-4">A complete admin platform</h2>
                <p class="max-w-xl mx-auto text-gray-500 dark:text-gray-400 text-base">Every module you need, built into one cohesive system.</p>
            </div>

            <div x-data="{ tab: 'dashboard' }" class="flex flex-col lg:flex-row gap-6">

                {{-- Tab list --}}
                <div class="flex lg:flex-col gap-2 overflow-x-auto lg:overflow-visible lg:w-52 shrink-0">
                    @foreach([
                        ['dashboard', 'Dashboard',  'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['bills',     'Bills',      'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ['shops',     'Shops',      'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
                        ['payments',  'Payments',   'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                        ['reports',   'Reports',    'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ] as [$val, $label, $icon])
                    <button
                        @click="tab = '{{ $val }}'"
                        :class="tab === '{{ $val }}' ? 'bg-engis-600 text-white shadow-sm' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700'"
                        class="flex items-center gap-2.5 px-4 py-3 rounded-xl text-sm font-semibold transition-all whitespace-nowrap"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/>
                        </svg>
                        {{ $label }}
                    </button>
                    @endforeach
                </div>

                {{-- Tab panels --}}
                <div class="flex-1 min-w-0">

                    {{-- Dashboard panel --}}
                    <div x-show="tab === 'dashboard'" x-cloak class="bg-gray-50 dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                        <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wide mb-4">Analytics Dashboard</p>
                        <div class="grid grid-cols-3 gap-3 mb-4">
                            @foreach([['Total Revenue','\u20a6 4.2M','green'],['Active Shops','1,284','engis'],['Pending Bills','342','yellow']] as [$l,$v,$c])
                            <div class="bg-white dark:bg-gray-800 rounded-xl p-3 border border-gray-200 dark:border-gray-700">
                                <p class="text-xs text-gray-400 mb-1">{{ $l }}</p>
                                <p class="text-lg font-bold {{ $c === 'green' ? 'text-green-600' : ($c === 'yellow' ? 'text-yellow-600' : 'text-engis-600') }} dark:{{ $c === 'green' ? 'text-green-400' : ($c === 'yellow' ? 'text-yellow-400' : 'text-engis-400') }}">{{ $v }}</p>
                            </div>
                            @endforeach
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-4 h-28 flex items-end gap-1">
                            @foreach([40,65,50,80,60,90,75,85,70,95,88,100] as $h)
                            <div class="flex-1 bg-engis-500/80 rounded-t" style="height: {{ $h }}%"></div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-2 text-center">Monthly Revenue Trend</p>
                    </div>

                    {{-- Bills panel --}}
                    <div x-show="tab === 'bills'" x-cloak class="bg-gray-50 dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                        <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wide mb-4">Bills Management</p>
                        <div class="space-y-2">
                            @foreach([
                                ['BILL-MKT-001-2025','Emeka Okafor','\u20a6 45,000','paid'],
                                ['BILL-MKT-002-2025','Ngozi Adeyemi','\u20a6 32,500','unpaid'],
                                ['BILL-MKT-003-2025','Chukwudi Eze','\u20a6 28,000','overdue'],
                                ['BILL-MKT-004-2025','Amaka Obi','\u20a6 51,000','partial'],
                            ] as [$num,$owner,$amt,$status])
                            @php $badge = match($status){ 'paid'=>'bg-green-100 text-green-700','unpaid'=>'bg-yellow-100 text-yellow-700','overdue'=>'bg-red-100 text-red-700',default=>'bg-blue-100 text-blue-700'}; @endphp
                            <div class="flex items-center gap-3 bg-white dark:bg-gray-800 rounded-xl px-4 py-2.5 border border-gray-200 dark:border-gray-700">
                                <span class="font-mono text-xs text-gray-400 w-36 truncate">{{ $num }}</span>
                                <span class="flex-1 text-sm text-gray-700 dark:text-gray-200 truncate">{{ $owner }}</span>
                                <span class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $amt }}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{ ucfirst($status) }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Shops panel --}}
                    <div x-show="tab === 'shops'" x-cloak class="bg-gray-50 dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                        <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wide mb-4">Shop Registry</p>
                        <div class="space-y-2">
                            @foreach([
                                ['SHP-0001','Emeka Okafor','Ogbete Main Market','Provisions','active'],
                                ['SHP-0002','Ngozi Adeyemi','Kenyatta Market','Electronics','active'],
                                ['SHP-0003','Chukwudi Eze','Ogbete Main Market','Clothing','inactive'],
                                ['SHP-0004','Amaka Obi','New Market','Food & Beverages','active'],
                            ] as [$num,$owner,$market,$cat,$status])
                            <div class="flex items-center gap-3 bg-white dark:bg-gray-800 rounded-xl px-4 py-2.5 border border-gray-200 dark:border-gray-700">
                                <span class="font-mono text-xs text-gray-400 w-20 shrink-0">{{ $num }}</span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-200 truncate">{{ $owner }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ $market }} &middot; {{ $cat }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ ucfirst($status) }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Payments panel --}}
                    <div x-show="tab === 'payments'" x-cloak class="bg-gray-50 dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                        <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wide mb-4">Payment Records</p>
                        <div class="space-y-2">
                            @foreach([
                                ['PAY-8821','Emeka Okafor','\u20a6 45,000','Paystack','2 mins ago'],
                                ['PAY-8820','Ngozi Adeyemi','\u20a6 32,500','Cash','1 hr ago'],
                                ['PAY-8819','Chukwudi Eze','\u20a6 15,000','Flutterwave','3 hrs ago'],
                                ['PAY-8818','Amaka Obi','\u20a6 51,000','Cash','Yesterday'],
                            ] as [$ref,$owner,$amt,$method,$ago])
                            <div class="flex items-center gap-3 bg-white dark:bg-gray-800 rounded-xl px-4 py-2.5 border border-gray-200 dark:border-gray-700">
                                <div class="w-7 h-7 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-200 truncate">{{ $owner }}</p>
                                    <p class="text-xs text-gray-400">{{ $ref }} &middot; {{ $method }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-sm font-bold text-green-600 dark:text-green-400">{{ $amt }}</p>
                                    <p class="text-xs text-gray-400">{{ $ago }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Reports panel --}}
                    <div x-show="tab === 'reports'" x-cloak class="bg-gray-50 dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-5 shadow-sm">
                        <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wide mb-4">Reports & Exports</p>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach([
                                ['Bills Export','Excel (.xlsx)','Download all bills with filters applied','green'],
                                ['Shops Export','Excel (.xlsx)','Full shop registry with owner details','engis'],
                                ['Revenue Report','PDF','Monthly revenue summary by market','blue'],
                                ['Audit Log','CSV','Complete action history with timestamps','purple'],
                            ] as [$title,$format,$desc,$color])
                            @php $ic = ['green'=>'text-green-600','engis'=>'text-engis-600','blue'=>'text-blue-600','purple'=>'text-purple-600'][$color]; @endphp
                            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-gray-200 dark:border-gray-700 flex flex-col gap-2">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $title }}</p>
                                    <span class="text-xs font-mono {{ $ic }}">{{ $format }}</span>
                                </div>
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ $desc }}</p>
                                <div class="flex items-center gap-1 text-xs {{ $ic }} font-semibold mt-auto">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Export
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    {{-- End Section 7 --}}
    {{-- Section 8: Testimonials --}}
    <section class="py-20 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Heading --}}
            <div class="text-center mb-14">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-engis-50 dark:bg-engis-900/20 text-engis-600 dark:text-engis-400 text-xs font-semibold mb-4">Testimonials</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white mb-4">Trusted by market authorities</h2>
                <p class="max-w-xl mx-auto text-gray-500 dark:text-gray-400 text-base">Hear from the officials and officers using IMERMS every day.</p>
            </div>

            {{-- Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    [
                        'quote'  => 'Before IMERMS, we tracked everything on paper. Now we can generate bills for 800 shops in minutes and see exactly who has paid. The audit trail alone has transformed how we handle disputes.',
                        'name'   => 'Chukwuemeka Obi',
                        'role'   => 'Market Authority Director',
                        'market' => 'Ogbete Main Market, Enugu',
                        'initials'=> 'CO',
                        'color'  => 'engis',
                    ],
                    [
                        'quote'  => 'The bulk bill generation wizard is incredible. I select the market, the year, and the bill type — and within seconds I have a preview of every shop with calculated amounts I can adjust individually.',
                        'name'   => 'Ngozi Adaeze',
                        'role'   => 'Finance Officer',
                        'market' => 'Kenyatta Market, Enugu',
                        'initials'=> 'NA',
                        'color'  => 'blue',
                    ],
                    [
                        'quote'  => 'As an enumerator, the mobile interface makes field registration fast. GPS coordinates and QR codes are captured automatically. I can register 30 shops in a single morning shift.',
                        'name'   => 'Ifeanyi Nwosu',
                        'role'   => 'Senior Enumerator',
                        'market' => 'New Market, Enugu',
                        'initials'=> 'IN',
                        'color'  => 'green',
                    ],
                ] as $t)
                @php
                    $border   = ['engis'=>'border-engis-400 dark:border-engis-600', 'blue'=>'border-blue-400 dark:border-blue-600', 'green'=>'border-green-400 dark:border-green-600'][$t['color']];
                    $avatar   = ['engis'=>'bg-engis-600', 'blue'=>'bg-blue-600', 'green'=>'bg-green-600'][$t['color']];
                    $quote_ic = ['engis'=>'text-engis-200 dark:text-engis-800', 'blue'=>'text-blue-200 dark:text-blue-800', 'green'=>'text-green-200 dark:text-green-800'][$t['color']];
                @endphp
                <div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 border-l-4 {{ $border }} p-6 shadow-sm hover:shadow-md transition-shadow">

                    {{-- Quote icon --}}
                    <svg class="absolute top-4 right-5 w-10 h-10 {{ $quote_ic }}" fill="currentColor" viewBox="0 0 32 32">
                        <path d="M10 8C6.686 8 4 10.686 4 14v10h10V14H7.5c0-1.38 1.12-2.5 2.5-2.5V8zm14 0c-3.314 0-6 2.686-6 6v10h10V14h-6.5c0-1.38 1.12-2.5 2.5-2.5V8z"/>
                    </svg>

                    {{-- Quote text --}}
                    <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed mb-6 relative z-10">&ldquo;{{ $t['quote'] }}&rdquo;</p>

                    {{-- Author --}}
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full {{ $avatar }} flex items-center justify-center text-white text-sm font-bold shrink-0">
                            {{ $t['initials'] }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $t['name'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $t['role'] }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500 truncate">{{ $t['market'] }}</p>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>

        </div>
    </section>
    {{-- End Section 8 --}}
    {{-- Section 9: CTA Banner --}}
    <section class="relative overflow-hidden bg-engis-600 dark:bg-engis-800">

        {{-- Background decoration --}}
        <div class="absolute inset-0 opacity-10" style="background-image: url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\");"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">

            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 border border-white/25 text-white text-xs font-semibold mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                IMERMS Platform
            </div>

            {{-- Headline --}}
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-4">
                Ready to digitise your
                <span class="block text-engis-200">market operations?</span>
            </h2>

            {{-- Subtext --}}
            <p class="max-w-xl mx-auto text-engis-100/80 text-base leading-relaxed mb-10">
                Join market authorities already using IMERMS to enumerate shops, generate bills,
                collect payments, and track revenue — all in one platform.
            </p>

            {{-- Actions --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-engis-700 font-bold text-sm rounded-2xl hover:bg-engis-50 transition-colors shadow-lg shadow-black/20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Login to Dashboard
                </a>
                <a href="#features"
                    class="inline-flex items-center gap-2 px-8 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold text-sm rounded-2xl border border-white/25 transition-colors">
                    Explore Features
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </a>
            </div>

            {{-- Trust badges --}}
            <div class="flex flex-wrap items-center justify-center gap-6 mt-12">
                @foreach([
                    ['M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'Secure & Audited'],
                    ['M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z', 'Cloud Ready'],
                    ['M12 18h.01M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z', 'Mobile Friendly'],
                ] as [$icon, $label])
                <div class="flex items-center gap-2 text-white/70 text-xs font-medium">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/>
                    </svg>
                    {{ $label }}
                </div>
                @endforeach
            </div>

        </div>
    </section>
    {{-- End Section 9 --}}
    {{-- Section 10: Footer --}}
    <footer class="bg-gray-900 text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                {{-- Brand --}}
                <div>
                    <a href="/" class="flex items-center gap-2.5 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-engis-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <p class="text-sm font-bold text-white tracking-tight">IMERMS</p>
                            <p class="text-[10px] text-gray-500 font-medium">ENGIS Platform</p>
                        </div>
                    </a>
                    <p class="text-sm leading-relaxed text-gray-400 max-w-xs">
                        Integrated Market Enumeration, Revenue &amp; Management System — digitising formal market governance across Nigeria.
                    </p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-widest text-gray-500 mb-4">Quick Links</h3>
                    <ul class="space-y-2.5">
                        @foreach([
                            ['#features',    'Features'],
                            ['#how-it-works','How It Works'],
                            ['#modules',     'Modules'],
                            [route('login'), 'Login'],
                        ] as [$href, $label])
                        <li>
                            <a href="{{ $href }}" class="text-sm text-gray-400 hover:text-white transition-colors">{{ $label }}</a>
                        </li>
                        @endforeach
                        @auth
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-400 hover:text-white transition-colors">Dashboard</a>
                        </li>
                        @endauth
                    </ul>
                </div>

                {{-- Contact / Support --}}
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-widest text-gray-500 mb-4">Contact &amp; Support</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2.5 text-sm">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>support@engis.gov.ng</span>
                        </li>
                        <li class="flex items-start gap-2.5 text-sm">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>+234 (0) 800 ENGIS NG</span>
                        </li>
                        <li class="flex items-start gap-2.5 text-sm">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-engis-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Enugu State, Nigeria</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-gray-500">&copy; {{ date('Y') }} IMERMS. All rights reserved.</p>
                <p class="text-xs text-gray-500">Built by <span class="text-engis-400 font-semibold">ENGIS</span></p>
            </div>
        </div>
    </footer>
    {{-- End Section 10 --}}

</body>
</html>
