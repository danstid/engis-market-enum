/**
 * shopStore.js — Alpine.js global shop context store
 * Holds which market + line the enumerator is currently working in.
 */

document.addEventListener('alpine:init', () => {

    Alpine.store('shop', {
        market: null,
        line:   null,

        setContext(market, line = null) {
            this.market = market;
            this.line   = line;
        },

        clearContext() {
            this.market = null;
            this.line   = null;
        },
    });

});
