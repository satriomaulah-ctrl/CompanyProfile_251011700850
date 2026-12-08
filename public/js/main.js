document.documentElement.classList.add('js');

(function () {
    // Hamburger menu
    var btn = document.getElementById('hamburgerBtn');
    var menu = document.getElementById('mobileMenu');
    if (btn && menu) {
        btn.addEventListener('click', function () {
            var open = btn.classList.toggle('open');
            menu.classList.toggle('open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                btn.classList.remove('open');
                menu.classList.remove('open');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Back to top
    var top = document.getElementById('backTop');
    if (top) {
        top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        var toggle = function () { top.classList.toggle('show', window.scrollY > 300); };
        window.addEventListener('scroll', toggle, { passive: true });
        toggle();
    }

    // Clear button on tracking input
    var input = document.getElementById('kodeInput');
    var clear = document.getElementById('clearBtn');
    if (input && clear) {
        clear.addEventListener('click', function () { input.value = ''; input.focus(); });
    }

    // Scroll-in animation
    var items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12 });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('visible'); });
    }
})();
