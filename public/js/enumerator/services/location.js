/**
 * location.js — GPS via Android WebView bridge or browser Geolocation API
 */

const imermsLocation = {
    _bridgeResolve: null,
    _bridgeReject:  null,

    // Android bridge (injected by WebView addJavascriptInterface)
    getFromBridge() {
        return new Promise((resolve, reject) => {
            if (!window.Android?.requestLocation) {
                return reject(new Error('Android bridge not available.'));
            }
            this._bridgeResolve = resolve;
            this._bridgeReject  = reject;
            window.Android.requestLocation();
            setTimeout(() => reject(new Error('Location timeout.')), 10_000);
        });
    },

    // Called by Android WebView bridge
    onLocation(lat, lng) {
        this._bridgeResolve?.({ lat: parseFloat(lat), lng: parseFloat(lng) });
    },

    onLocationError(message) {
        this._bridgeReject?.(new Error(message));
    },

    // Browser Geolocation API fallback
    getFromBrowser() {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                return reject(new Error('Geolocation not supported.'));
            }
            navigator.geolocation.getCurrentPosition(
                resolve,
                err => reject(new Error(this._geoError(err))),
                { enableHighAccuracy: true, timeout: 10_000, maximumAge: 0 }
            );
        });
    },

    _geoError(err) {
        const messages = {
            1: 'Location permission denied.',
            2: 'Location unavailable.',
            3: 'Location request timed out.',
        };
        return messages[err.code] ?? 'Unknown location error.';
    },
};

window.imermsLocation = imermsLocation;
