<div class="flex items-center gap-3 bg-gray-900 border rounded-2xl p-3 transition-colors"
    :class="shop.sync_status === 'pending' ? 'border-yellow-900/40' : (shop.sync_status === 'failed' ? 'border-red-900/40' : 'border-gray-800')">

    {{-- Status dot --}}
    <div class="w-2 h-2 rounded-full shrink-0 mt-0.5"
        :class="shop.sync_status === 'synced' ? 'bg-green-500' : (shop.sync_status === 'failed' ? 'bg-red-500' : 'bg-yellow-400')">
    </div>

    {{-- Info --}}
    <div class="flex-1 min-w-0">
        <div class="flex items-center gap-2">
            <span x-show="shop.shop_number" class="text-xs font-mono font-bold text-engis-400"
                x-text="shop.shop_number"></span>
            <span x-show="!shop.shop_number" class="text-xs font-mono text-gray-600"
                x-text="shop.local_id ?? 'Local'"></span>
        </div>
        <p class="text-sm font-semibold text-white truncate" x-text="shop.owner_name"></p>
        <p class="text-xs text-gray-500 truncate" x-text="shop.owner_phone"></p>
    </div>

    {{-- Sync badge --}}
    <span class="text-xs font-semibold px-2 py-0.5 rounded-full shrink-0"
        :class="shop.sync_status === 'synced'
            ? 'bg-green-900/40 text-green-400'
            : (shop.sync_status === 'failed'
                ? 'bg-red-900/40 text-red-400'
                : 'bg-yellow-900/40 text-yellow-400')"
        x-text="shop.sync_status ?? 'pending'">
    </span>
</div>
