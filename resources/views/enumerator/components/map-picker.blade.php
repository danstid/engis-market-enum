<div x-data="mapPicker()" x-init="init()">
    {{-- GPS button --}}
    <button type="button" @click="getGPS()"
        :disabled="locating"
        class="w-full flex items-center gap-3 bg-gray-900 hover:bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 transition-colors mb-3"
    >
        <svg :class="locating ? 'animate-pulse text-engis-400' : 'text-engis-500'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <div class="text-left">
            <p class="text-sm font-semibold text-white" x-text="locating ? 'Getting location...' : 'Use Current GPS Location'"></p>
            <p class="text-xs text-gray-500" x-show="lat && lng" x-text="`${lat?.toFixed(6)}, ${lng?.toFixed(6)}`"></p>
            <p class="text-xs text-gray-500" x-show="!lat && !lng && !locating">Tap to get your GPS coordinates</p>
        </div>
        <svg x-show="lat && lng" class="w-4 h-4 text-green-400 ml-auto shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </button>

    {{-- Map container --}}
    <div x-show="lat && lng" x-cloak class="rounded-xl overflow-hidden border border-gray-700 h-48" id="shopMapPicker"></div>

    {{-- Error --}}
    <p x-show="locationError" x-text="locationError" class="text-xs text-red-400 mt-1"></p>
</div>

<script>
function mapPicker() {
    return {
        lat: null, lng: null,
        locating: false,
        locationError: '',
        map: null,
        marker: null,
        async init() {
            // Pre-fill from Android bridge if available
            if (window.Android?.getLastLocation) {
                const loc = JSON.parse(window.Android.getLastLocation() || '{}');
                if (loc.lat && loc.lng) this.setLocation(loc.lat, loc.lng);
            }
        },
        async getGPS() {
            this.locating = true;
            this.locationError = '';
            try {
                // Try Android WebView bridge first
                if (window.Android?.getCurrentLocation) {
                    const loc = await imermsLocation.getFromBridge();
                    this.setLocation(loc.lat, loc.lng);
                } else {
                    // Fallback to browser Geolocation API
                    const pos = await imermsLocation.getFromBrowser();
                    this.setLocation(pos.coords.latitude, pos.coords.longitude);
                }
            } catch (e) {
                this.locationError = e.message || 'Could not get location. Please try again.';
            } finally {
                this.locating = false;
            }
        },
        setLocation(lat, lng) {
            this.lat = lat;
            this.lng = lng;
            window.dispatchEvent(new CustomEvent('location-picked', { detail: { lat, lng } }));
            this.$nextTick(() => this.initMap());
        },
        initMap() {
            if (!this.lat || !this.lng) return;
            if (this.map) { this.map.remove(); this.map = null; }
            this.map = L.map('shopMapPicker', { zoomControl: true, dragging: true }).setView([this.lat, this.lng], 18);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(this.map);
            this.marker = L.marker([this.lat, this.lng], { draggable: true }).addTo(this.map);
            this.marker.on('dragend', e => {
                const p = e.target.getLatLng();
                this.setLocation(p.lat, p.lng);
            });
            this.map.on('click', e => this.setLocation(e.latlng.lat, e.latlng.lng));
        }
    };
}
</script>
