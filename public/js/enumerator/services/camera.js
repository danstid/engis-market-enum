/**
 * camera.js — Camera via Android WebView bridge or file input fallback
 */

const imermsCamera = {
    _resolve: null,

    // Android bridge capture — calls window.imermsCamera.onPhoto(base64)
    captureFromBridge() {
        return new Promise((resolve, reject) => {
            if (!window.Android?.takePhoto) {
                return reject(new Error('Android camera bridge not available.'));
            }
            this._resolve = resolve;
            window.Android.takePhoto();
            setTimeout(() => reject(new Error('Camera timeout.')), 30_000);
        });
    },

    // Called by Android bridge with base64 image data
    onPhoto(base64DataUrl) {
        this._resolve?.(base64DataUrl);
    },

    // Convert File object to base64 data URL
    fileToBase64(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload  = e => resolve(e.target.result);
            reader.onerror = () => reject(new Error('File read failed.'));
            reader.readAsDataURL(file);
        });
    },

    // Compress image before storing (reduce IndexedDB size)
    async compress(dataUrl, maxWidth = 1024, quality = 0.75) {
        return new Promise(resolve => {
            const img    = new Image();
            img.onload   = () => {
                const canvas  = document.createElement('canvas');
                const ratio   = Math.min(1, maxWidth / img.width);
                canvas.width  = img.width  * ratio;
                canvas.height = img.height * ratio;
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                resolve(canvas.toDataURL('image/jpeg', quality));
            };
            img.src = dataUrl;
        });
    },
};

window.imermsCamera = imermsCamera;
