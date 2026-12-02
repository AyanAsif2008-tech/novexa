/* Home hero: the laptop tilts gently towards the pointer. */
(function () {
    'use strict';
    var wrap = document.querySelector('.hero-laptop');
    var tilt = wrap && wrap.querySelector('.laptop-tilt');
    var hero = wrap && wrap.closest('.hero');
    if (!tilt || !hero) { return; }
    if (!window.matchMedia('(pointer: fine)').matches) { return; }
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }

    var raf = null, tx = 0, ty = 0;
    function apply() {
        raf = null;
        tilt.style.transform = 'rotateY(' + (-8 + tx * 14) + 'deg) rotateX(' + (4 - ty * 10) + 'deg)';
    }
    tilt.style.transform = 'rotateY(-8deg) rotateX(4deg)';

    hero.addEventListener('pointermove', function (e) {
        var r = hero.getBoundingClientRect();
        tx = (e.clientX - r.left) / r.width - 0.5;
        ty = (e.clientY - r.top) / r.height - 0.5;
        if (!raf) { raf = requestAnimationFrame(apply); }
    });
    hero.addEventListener('pointerleave', function () {
        tx = 0; ty = 0;
        if (!raf) { raf = requestAnimationFrame(apply); }
    });
})();
