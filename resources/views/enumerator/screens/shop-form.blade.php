<div x-data="shopFormScreen()" x-init="init()" class="pb-24">

    {{-- Header --}}
    <div class="bg-gray-900 px-4 pt-4 pb-4 border-b border-gray-800 flex items-center gap-3">
        <button @click="navigate('markets')" class="p-2 -ml-1 text-gray-400 hover:text-white">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <div>
            <h2 class="text-base font-bold text-white" x-text="editingId ? 'Edit Shop' : 'Enumerate Shop'"></h2>
            <p class="text-xs text-gray-500">
                <span x-text="$store.shop.market?.name ?? 'No market selected'"></span>
                <span x-show="$store.shop.line"> · <span x-text="$store.shop.line?.name"></span></span>
            </p>
        </div>
    </div>

    {{-- No context warning --}}
    <div x-show="!$store.shop.market" class="px-4 py-8 text-center">
        <p class="text-sm text-gray-500 mb-4">Please select a market and line first.</p>
        <button @click="navigate('markets')" class="px-5 py-2.5 bg-engis-600 text-white text-sm font-semibold rounded-xl">
            Select Market
        </button>
    </div>

    {{-- Form --}}
    <div x-show="$store.shop.market" class="px-4 py-4 space-y-5">

        {{-- Section: Owner Details --}}
        <div class="space-y-3">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Owner Details</h3>

            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Full Name <span class="text-red-400">*</span></label>
                <input type="text" x-model="form.owner_name" inputmode="text" autocomplete="name"
                    placeholder="e.g. Chukwuemeka Obi"
                    class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-engis-500">
                <p x-show="errors.owner_name" x-text="errors.owner_name" class="text-xs text-red-400 mt-1"></p>
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Phone <span class="text-red-400">*</span></label>
                <input type="tel" x-model="form.owner_phone" inputmode="tel"
                    placeholder="08012345678"
                    class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-engis-500">
                <p x-show="errors.owner_phone" x-text="errors.owner_phone" class="text-xs text-red-400 mt-1"></p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">NIN (optional)</label>
                    <input type="text" x-model="form.owner_nin" inputmode="numeric" maxlength="11"
                        placeholder="11-digit NIN"
                        class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-engis-500">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Email (optional)</label>
                    <input type="email" x-model="form.owner_email" inputmode="email"
                        class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-engis-500">
                </div>
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Business Name (optional)</label>
                <input type="text" x-model="form.business_name"
                    placeholder="e.g. Obi Traders"
                    class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-engis-500">
            </div>
        </div>

        {{-- Section: Shop Details --}}
        <div class="space-y-3">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Shop Details</h3>

            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Category <span class="text-red-400">*</span></label>
                <select x-model="form.shop_category_id"
                    class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-engis-500">
                    <option value="">-- Select Category --</option>
                    <template x-for="cat in categories" :key="cat.id">
                        <option :value="cat.id" x-text="`${cat.name} (${cat.code})`"></option>
                    </template>
                </select>
                <p x-show="errors.shop_category_id" x-text="errors.shop_category_id" class="text-xs text-red-400 mt-1"></p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Length (m) <span class="text-red-400">*</span></label>
                    <input type="number" x-model="form.dimensions_length" inputmode="decimal" min="0.1" step="0.1"
                        class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-engis-500">
                    <p x-show="errors.dimensions_length" x-text="errors.dimensions_length" class="text-xs text-red-400 mt-1"></p>
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Width (m) <span class="text-red-400">*</span></label>
                    <input type="number" x-model="form.dimensions_width" inputmode="decimal" min="0.1" step="0.1"
                        class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-engis-500">
                    <p x-show="errors.dimensions_width" x-text="errors.dimensions_width" class="text-xs text-red-400 mt-1"></p>
                </div>
            </div>
        </div>

        {{-- Section: GPS Location --}}
        <div class="space-y-3">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide">GPS Location</h3>
            @include('enumerator.components.map-picker')
            <p x-show="errors.location" x-text="errors.location" class="text-xs text-red-400"></p>
        </div>

        {{-- Section: Photos --}}
        <div class="space-y-3">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Photos</h3>
            @include('enumerator.components.photo-capture')
        </div>

        {{-- Submit button --}}
        <div class="fixed bottom-0 left-0 right-0 bg-gray-950 border-t border-gray-800 px-4 py-3 safe-bottom z-10">
            <button
                @click="submit()"
                :disabled="submitting"
                class="w-full bg-engis-600 hover:bg-engis-700 disabled:opacity-60 text-white font-bold py-3.5 rounded-2xl transition-colors text-sm"
            >
                <span x-show="!submitting" x-text="editingId ? 'Update Shop' : 'Save Shop'"></span>
                <span x-show="submitting" class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
                    Saving...
                </span>
            </button>
        </div>

    </div>
</div>

<script>
function shopFormScreen() {
    return {
        form: {
            owner_name: '', owner_phone: '', owner_nin: '', owner_email: '',
            business_name: '', shop_category_id: '',
            dimensions_length: '', dimensions_width: '',
            lat: null, lng: null,
        },
        photos: [],
        categories: [],
        errors: {},
        submitting: false,
        editingId: null,
        navigate(screen) { Alpine.store('shell').navigate(screen); },
        async init() {
            // Load categories from cache or API
            const cached = await imermsDB.categories.toArray();
            this.categories = cached.length ? cached : [];
            if (Alpine.store('network').online) {
                try {
                    const res = await imermsAPI.get('/api/categories');
                    this.categories = res.data.data;
                    await imermsDB.categories.bulkPut(this.categories);
                } catch (e) {}
            }
            // Listen for map location updates
            window.addEventListener('location-picked', e => {
                this.form.lat = e.detail.lat;
                this.form.lng = e.detail.lng;
            });
            // Listen for photo captures
            window.addEventListener('photo-captured', e => {
                this.photos.push({ preview: e.detail.dataUrl, file: e.detail.file, uploading: false });
            });
        },
        removePhoto(index) { this.photos.splice(index, 1); },
        validate() {
            this.errors = {};
            if (!this.form.owner_name)       this.errors.owner_name = 'Name is required.';
            if (!this.form.owner_phone)      this.errors.owner_phone = 'Phone is required.';
            if (!this.form.shop_category_id) this.errors.shop_category_id = 'Category is required.';
            if (!this.form.dimensions_length) this.errors.dimensions_length = 'Length is required.';
            if (!this.form.dimensions_width)  this.errors.dimensions_width = 'Width is required.';
            if (!this.form.lat || !this.form.lng) this.errors.location = 'GPS location is required.';
            return Object.keys(this.errors).length === 0;
        },
        async submit() {
            if (!this.validate()) return;
            this.submitting = true;
            const market = Alpine.store('shop').market;
            const line   = Alpine.store('shop').line;
            const shopData = {
                ...this.form,
                market_id:      market.id,
                market_line_id: line?.id,
                local_id:       `local_${Date.now()}`,
                sync_status:    'pending',
                enumeration_date: new Date().toISOString(),
                created_at:     Date.now(),
                photos_base64:  this.photos.map(p => p.preview),
            };
            try {
                // Always save locally first
                await imermsDB.shops.put(shopData);
                Alpine.store('sync').incrementPending();
                // Attempt immediate sync if online
                if (Alpine.store('network').online) {
                    await Alpine.store('sync').triggerSync();
                }
                // Reset form
                this.form = { owner_name: '', owner_phone: '', owner_nin: '', owner_email: '',
                    business_name: '', shop_category_id: '', dimensions_length: '', dimensions_width: '',
                    lat: null, lng: null };
                this.photos = [];
                this.errors = {};
                window.dispatchEvent(new CustomEvent('shop-saved'));
                Alpine.store('shell').navigate('dashboard');
            } catch (e) {
                this.errors.general = 'Failed to save shop. Please try again.';
            } finally {
                this.submitting = false;
            }
        }
    };
}
</script>
