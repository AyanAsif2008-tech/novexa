/* Novexa loading screen: counts up, then smoothly fades out. */
(function () {
    'use strict';

    var root = document.documentElement;
    var pl = document.getElementById('preloader');

    function cleanup() {
        if (pl && pl.parentNode) { pl.parentNode.removeChild(pl); }
        root.classList.remove('is-loading');
    }

    if (!pl || root.classList.contains('no-loader')) { root.classList.remove('is-loading'); return; }

    // Back/forward cache: never show a stale loader
    window.addEventListener('pageshow', function (e) { if (e.persisted) { cleanup(); } });

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { cleanup(); return; }

    var MIN_MS = 2300;                 // minimum time the loader is shown
    var nums = pl.querySelectorAll('.pl-num');
    var start = performance.now();
    var last = start, shown = 0, ready = false, done = false;

    function markReady() { ready = true; }
    var loaded = new Promise(function (res) {
        if (document.readyState === 'complete') { res(); } else { window.addEventListener('load', res, { once: true }); }
    });
    var fonts = (document.fonts && document.fonts.ready) ? document.fonts.ready : Promise.resolve();
    Promise.all([loaded, fonts]).then(markReady, markReady);
    setTimeout(markReady, 6000);       // failsafe: never wait forever

    function render(p) {
        pl.style.setProperty('--p', (p / 100).toFixed(4));
        var n = Math.round(p);
        for (var i = 0; i < nums.length; i++) { nums[i].textContent = n; }
    }

    function finish() {
        if (done) { return; }
        done = true;
        render(100);

        // 1. 100% par counter/bar fade honge
        pl.classList.add('is-complete');

        // 2. Thode pause ke baad poora preloader fade out hoga
        setTimeout(function () {
            root.classList.remove('is-loading');         // page animations start as loader fades
            pl.classList.add('is-open');                 // smooth fade out
        }, 250);

        setTimeout(cleanup, 250 + 800);
    }

    function tick(now) {
        var dt = now - last; last = now;
        var t = Math.min((now - start) / MIN_MS, 1);
        var eased = t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;   // ease-in-out
        var target = eased * 100;
        if (!ready) { target = Math.min(target, 92); }   // hold near the end until the page is truly ready
        shown += (target - shown) * Math.min(1, dt / 90);
        if (target >= 100 && shown > 99.4) { finish(); return; }
        render(shown);
        requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
})();