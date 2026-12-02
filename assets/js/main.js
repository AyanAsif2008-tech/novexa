(function () {
    'use strict';

    // Glass navbar: tighten + darken on scroll
    var navbar = document.getElementById('navbar');
    function onScroll() {
        if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 24);
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Mobile menu
    var toggle = document.getElementById('navToggle');
    var links = document.getElementById('navLinks');
    if (toggle && links) {
        toggle.addEventListener('click', function () {
            var open = links.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        links.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                links.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Reveal on scroll
    var revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('in');
                    io.unobserve(en.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach(function (el) { io.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('in'); });
    }

    // Animated counters
    var counters = document.querySelectorAll('[data-count]');
    function runCounter(el) {
        var target = parseFloat(el.getAttribute('data-count'));
        var suffix = el.getAttribute('data-suffix') || '';
        var dur = 1600, start = null;
        function tick(ts) {
            if (!start) start = ts;
            var p = Math.min((ts - start) / dur, 1);
            var eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased) + suffix;
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }
    if ('IntersectionObserver' in window) {
        var co = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { runCounter(en.target); co.unobserve(en.target); }
            });
        }, { threshold: 0.6 });
        counters.forEach(function (c) { co.observe(c); });
    } else {
        counters.forEach(function (c) { c.textContent = c.getAttribute('data-count') + (c.getAttribute('data-suffix') || ''); });
    }

    // Cursor-following glow on cards
    document.querySelectorAll('.card').forEach(function (card) {
        card.addEventListener('pointermove', function (e) {
            var r = card.getBoundingClientRect();
            card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
            card.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
    });

    // Hero: interactive 3D tilt following the pointer
    var visual = document.querySelector('.hero-visual');
    if (visual && window.matchMedia('(pointer: fine)').matches) {
        var layers = visual.querySelectorAll('.browser');
        var hero = visual.closest('.hero');
        hero.addEventListener('pointermove', function (e) {
            var r = hero.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            layers.forEach(function (l, i) {
                var depth = (i + 1) * 6;
                l.style.transform = 'rotateY(' + (x * depth) + 'deg) rotateX(' + (-y * depth) + 'deg) translate(' + (x * depth * 2) + 'px,' + (y * depth * 2) + 'px)';
            });
        });
        hero.addEventListener('pointerleave', function () {
            layers.forEach(function (l) { l.style.transform = ''; });
        });
    }

    // Portfolio filters
    var filterBtns = document.querySelectorAll('.filter-btn');
    var projects = document.querySelectorAll('.project[data-category]');
    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterBtns.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            var f = btn.getAttribute('data-filter');
            projects.forEach(function (p) {
                var show = f === 'all' || p.getAttribute('data-category') === f;
                p.classList.toggle('hide', !show);
            });
        });
    });

    // FAQ: only one open at a time
    var faqs = document.querySelectorAll('.faq details');
    faqs.forEach(function (d) {
        d.addEventListener('toggle', function () {
            if (d.open) faqs.forEach(function (o) { if (o !== d) o.open = false; });
        });
    });

    // Contact form: prevent double submit
    var cf = document.getElementById('contactForm');
    if (cf) {
        cf.addEventListener('submit', function () {
            var b = cf.querySelector('button[type=submit]');
            if (b) { b.disabled = true; b.style.opacity = .7; b.firstChild.textContent = 'Sending… '; }
        });
    }
})();
