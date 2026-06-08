<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-engis-900 via-engis-800 to-engis-950">
    <div>
        {{ $logo }}
    </div>

    <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white dark:bg-gray-900 shadow-xl overflow-hidden sm:rounded-2xl">
        {{ $slot }}
    </div>

    <p class="mt-6 text-xs text-engis-300/60">&copy; {{ date('Y') }} IMERMS &mdash; Built by ENGIS</p>
</div>
