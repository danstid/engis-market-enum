<div
    x-show="!$store.network.online"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    class="bg-yellow-500 text-yellow-950 text-xs font-semibold text-center py-1.5 px-4 flex items-center justify-center gap-2 z-50 shrink-0"
>
    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636a9 9 0 010 12.728M15.536 8.464a5 5 0 010 7.072M12 12h.01M3 3l18 18"/>
    </svg>
    Offline — data saved locally, will sync when connected
</div>
