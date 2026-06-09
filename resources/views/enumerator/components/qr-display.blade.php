<div x-data="{ copied: false }" class="text-center">
    <div x-show="shop.qr_code_path" class="bg-white rounded-2xl p-4 inline-block mx-auto mb-3">
        <img :src="shop.qr_code_path" :alt="`QR for ${shop.shop_number}`" class="w-40 h-40">
    </div>
    <div x-show="!shop.qr_code_path" class="bg-gray-800 rounded-2xl p-8 inline-block mb-3">
        <svg class="w-16 h-16 text-gray-600 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
        </svg>
        <p class="text-xs text-gray-500 mt-2">QR available after sync</p>
    </div>
    <p class="font-mono text-sm text-engis-300 font-semibold" x-text="shop.shop_number"></p>
    <button x-show="shop.shop_number" @click="navigator.clipboard?.writeText(shop.shop_number); copied = true; setTimeout(() => copied = false, 2000)"
        class="mt-2 text-xs text-gray-500 hover:text-gray-300">
        <span x-show="!copied">Copy number</span>
        <span x-show="copied" class="text-green-400">Copied!</span>
    </button>
</div>
