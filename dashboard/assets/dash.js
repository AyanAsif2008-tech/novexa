(function () {
    'use strict';
    var root = document.documentElement;

    // ----- light / dark mode -----
    function setTheme(t) {
        if (t === 'dark') { root.setAttribute('data-theme', 'dark'); } else { root.removeAttribute('data-theme'); }
        try { localStorage.setItem('novexa_dash_theme', t); } catch (e) {}
    }
    document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
        b.addEventListener('click', function () { setTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'); });
    });

    // ----- sidebar: remembered collapsed state on desktop -----
    try { if (localStorage.getItem('novexa_dash_side') === '1' && window.innerWidth > 960) { document.body.classList.add('side-collapsed'); } } catch (e) {}

    // ----- mobile sidebar -----
    document.querySelectorAll('[data-side-toggle]').forEach(function (b) {
        b.addEventListener('click', function () {
            if (window.innerWidth > 960) {
                var c = document.body.classList.toggle('side-collapsed');
                try { localStorage.setItem('novexa_dash_side', c ? '1' : '0'); } catch (e) {}
            } else { document.body.classList.toggle('side-open'); }
        });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { document.body.classList.remove('side-open'); } });

    // ----- confirm before destructive actions -----
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) { if (!window.confirm(f.getAttribute('data-confirm'))) { e.preventDefault(); } });
    });

    // ----- show / hide password -----
    document.querySelectorAll('[data-pw-toggle]').forEach(function (b) {
        b.addEventListener('click', function () {
            var i = document.getElementById(b.getAttribute('data-pw-toggle'));
            if (!i) { return; }
            i.type = i.type === 'password' ? 'text' : 'password';
            b.classList.toggle('on', i.type === 'text');
        });
    });

    // ----- flash messages fade out -----
    document.querySelectorAll('.alert[data-autohide]').forEach(function (a) {
        setTimeout(function () { a.classList.add('gone'); }, 6500);
    });

    // ----- disable submit buttons after click (no double posts) -----
    document.querySelectorAll('form[data-once]').forEach(function (f) {
        f.addEventListener('submit', function () {
            var b = f.querySelector('button[type=submit]');
            if (b) { setTimeout(function () { b.disabled = true; }, 0); }
        });
    });
})();
