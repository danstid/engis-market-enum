<div
    x-show="$store.sync.syncing || $store.sync.lastMessage"
    x-cloak
    class="bg-engis-900 text-engis-200 text-xs py-1 px-4 flex items-center gap-2 shrink-0 z-40"
>
    <svg x-show="$store.sync.syncing" class="w-3 h-3 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
    </svg>
    <svg x-show="!$store.sync.syncing && $store.sync.lastSuccess" class="w-3 h-3 shrink-0 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
    </svg>
    <span x-text="$store.sync.lastMessage"></span>
    <span x-show="$store.sync.pendingCount > 0" class="ml-auto">
        <span x-text="$store.sync.pendingCount"></span> pending
    </span>
</div>
