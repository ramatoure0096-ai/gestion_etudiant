/* Page d'accueil INPTIC — interactions (sans librairie) */
(function () {
    'use strict';
    var reduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $ = function (s, ctx) { return (ctx || document).querySelector(s); };
    var $$ = function (s, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(s)); };

    var nav = $('.h-nav'), progress = $('.h-progress'), toTop = $('.h-top');

    /* ---------- Menu mobile ---------- */
    var burger = $('.h-nav__burger');
    burger.addEventListener('click', function () {
        var ouvert = nav.classList.toggle('menu-open');
        burger.setAttribute('aria-expanded', ouvert);
        burger.innerHTML = ouvert ? '<i class="fas fa-xmark"></i>' : '<i class="fas fa-bars"></i>';
    });
    $$('.h-nav__links a').forEach(function (a) {
        a.addEventListener('click', function () {
            nav.classList.remove('menu-open');
            burger.innerHTML = '<i class="fas fa-bars"></i>';
        });
    });
    toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduit ? 'auto' : 'smooth' }); });

    /* ---------- Lien actif selon la section visible ---------- */
    var liens = $$('.h-nav__links a[href^="#"]');
    if ('IntersectionObserver' in window) {
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                liens.forEach(function (l) { l.classList.toggle('is-current', l.getAttribute('href') === '#' + e.target.id); });
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        liens.forEach(function (l) { var s = $(l.getAttribute('href')); if (s) obs.observe(s); });
    }

    /* ---------- Compteurs animés ---------- */
    function compter(el) {
        var cible = parseFloat(el.getAttribute('data-count')), duree = 1600, debut = null;
        var fmt = function (n) { return Math.round(n).toLocaleString('fr-FR'); };
        if (reduit) { el.textContent = fmt(cible); return; }
        (function pas(t) {
            if (t === undefined) return requestAnimationFrame(pas);
            if (!debut) debut = t;
            var p = Math.min(1, (t - debut) / duree);
            el.textContent = fmt(cible * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(pas);
        })();
    }

    /* ---------- Apparition des blocs au défilement ---------- */
    var aReveler = $$('.reveal');
    function reveler() {
        var limite = window.innerHeight * 0.9;
        aReveler = aReveler.filter(function (el) {
            if (el.getBoundingClientRect().top > limite) return true;
            el.classList.add('is-visible');
            $$('[data-count]', el).forEach(compter);
            return false;
        });
    }

    /* ---------- Phrase dont les mots s'allument au fil du défilement ---------- */
    var scrub = $('[data-scrub]'), mots = [], compteScrub = false;
    if (scrub) {
        // Découpe uniquement les nœuds texte en mots ; les pastilles et icônes restent des blocs entiers
        Array.prototype.slice.call(scrub.childNodes).forEach(function (n) {
            if (n.nodeType === 3) {
                var frag = document.createDocumentFragment();
                n.textContent.split(/(\s+)/).forEach(function (part) {
                    if (!part) return;
                    if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
                    var s = document.createElement('span'); s.className = 'w'; s.textContent = part;
                    frag.appendChild(s);
                });
                scrub.replaceChild(frag, n);
            } else if (n.nodeType === 1) {
                n.classList.add('w', 'w--el');
            }
        });
        mots = $$('.w', scrub);
    }
    function allumerMots() {
        if (!scrub) return;
        var r = scrub.getBoundingClientRect(), vh = window.innerHeight;
        var p = Math.min(1, Math.max(0, (vh * 0.85 - r.top) / (r.height + vh * 0.35)));
        var n = Math.round(p * mots.length);
        mots.forEach(function (m, i) { m.classList.toggle('is-lit', i < n); });
        if (!compteScrub && p > 0) { compteScrub = true; $$('[data-count]', scrub).forEach(compter); }
    }

    /* ---------- Logos flottants qui suivent un peu la souris ---------- */
    var blobs = $$('[data-depth]');
    if (blobs.length && !reduit && window.matchMedia('(pointer: fine)').matches) {
        window.addEventListener('mousemove', function (ev) {
            var x = ev.clientX / window.innerWidth - 0.5, y = ev.clientY / window.innerHeight - 0.5;
            blobs.forEach(function (b) {
                var d = parseFloat(b.getAttribute('data-depth'));
                b.style.transform = 'translate3d(' + (x * d) + 'px,' + (y * d) + 'px,0)';
            });
        }, { passive: true });
    }

    /* ---------- FAQ et formations : une seule entrée ouverte à la fois ---------- */
    ['.h-faq__list details', '.h-acc__item'].forEach(function (sel) {
        var items = $$(sel);
        items.forEach(function (d) {
            d.addEventListener('toggle', function () {
                if (d.open) items.forEach(function (o) { if (o !== d) o.open = false; });
            });
        });
    });

    /* ---------- Boucle commune au défilement ---------- */
    function onScroll() {
        var y = window.scrollY, h = document.documentElement.scrollHeight - window.innerHeight;
        nav.classList.toggle('is-scrolled', y > 20);
        progress.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
        toTop.classList.toggle('is-on', y > 700);
        reveler();
        allumerMots();
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    window.addEventListener('load', onScroll);
    onScroll();
    // Filet de sécurité si un saut d'ancre ou un retour arrière n'a pas déclenché d'événement
    var veille = setInterval(function () { onScroll(); if (!aReveler.length) clearInterval(veille); }, 400);
})();
