<div>
    @include('enumerator.partials.photo-preview')

    <div class="flex gap-2 mt-3">
        {{-- Camera capture --}}
        <button type="button" @click="$refs.cameraInput.click()"
            class="flex-1 flex items-center justify-center gap-2 bg-gray-900 border border-gray-700 rounded-xl py-3 text-sm font-semibold text-gray-300 hover:bg-gray-800 transition-colors">
            <svg class="w-5 h-5 text-engis-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Camera
        </button>

        {{-- Gallery --}}
        <button type="button" @click="$refs.galleryInput.click()"
            class="flex-1 flex items-center justify-center gap-2 bg-gray-900 border border-gray-700 rounded-xl py-3 text-sm font-semibold text-gray-300 hover:bg-gray-800 transition-colors">
            <svg class="w-5 h-5 text-engis-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Gallery
        </button>
    </div>

    {{-- Hidden inputs --}}
    <input x-ref="cameraInput"  type="file" accept="image/*" capture="environment" class="hidden" @change="handleFile($event)">
    <input x-ref="galleryInput" type="file" accept="image/*" multiple class="hidden" @change="handleFile($event)">

    <p class="text-xs text-gray-600 mt-2 text-center">Max 3 photos · JPEG/PNG · 5MB each</p>
</div>

<script>
function handleFile(event) {
    const files = Array.from(event.target.files);
    files.forEach(file => {
        if (this.photos.length >= 3) return;
        const reader = new FileReader();
        reader.onload = e => {
            window.dispatchEvent(new CustomEvent('photo-captured', {
                detail: { dataUrl: e.target.result, file }
            }));
        };
        reader.readAsDataURL(file);
    });
    event.target.value = '';
}
</script>
