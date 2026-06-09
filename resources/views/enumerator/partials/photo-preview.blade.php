<div class="grid grid-cols-3 gap-2">
    <template x-for="(photo, index) in photos" :key="index">
        <div class="relative rounded-xl overflow-hidden bg-gray-800 aspect-square">
            <img :src="photo.preview" class="w-full h-full object-cover">
            <button
                @click="removePhoto(index)"
                class="absolute top-1 right-1 w-5 h-5 bg-red-600 rounded-full flex items-center justify-center"
            >
                <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <span x-show="photo.uploading" class="absolute inset-0 bg-black/50 flex items-center justify-center">
                <svg class="w-5 h-5 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                </svg>
            </span>
        </div>
    </template>
</div>
