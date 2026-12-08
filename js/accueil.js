/* Page d'accueil INPTIC — interactions (sans librairie) */
(function () {
    'use strict';
    var reduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $ = function (s, ctx) { return (ctx || document).querySelector(s); };
    var $$ = function (s, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(s)); };

    /* ---------- Navigation : fond au défilement, progression, retour en haut ---------- */
    var nav = $('.hnav'), progress = $('.progress'), toTop = $('.to-top');
    function onScroll() {
        var y = window.scrollY, h = document.documentElement.scrollHeight - window.innerHeight;
        nav.classList.toggle('is-scrolled', y > 40);
        progress.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
        toTop.classList.toggle('is-on', y > 700);
        remplirChronologie();
        reveler();
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduit ? 'auto' : 'smooth' }); });

    /* Menu mobile */
    $('.hnav__burger').addEventListener('click', function () {
        var ouvert = nav.classList.toggle('menu-open');
        this.setAttribute('aria-expanded', ouvert);
        this.innerHTML = ouvert ? '<i class="fas fa-xmark"></i>' : '<i class="fas fa-bars"></i>';
    });
    $$('.hnav__links a').forEach(function (a) {
        a.addEventListener('click', function () { nav.classList.remove('menu-open'); });
    });

    /* Lien actif selon la section visible */
    var liens = $$('.hnav__links a[href^="#"]');
    if ('IntersectionObserver' in window) {
        var obsSections = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                liens.forEach(function (l) { l.classList.toggle('is-current', l.getAttribute('href') === '#' + e.target.id); });
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        liens.forEach(function (l) { var s = $(l.getAttribute('href')); if (s) obsSections.observe(s); });
    }

    /* ---------- Mot qui change dans le titre ---------- */
    var rot = $('.rotator__word');
    if (rot && !reduit) {
        var mots = rot.getAttribute('data-words').split('|'), i = 0;
        setInterval(function () {
            rot.classList.add('is-out');
            setTimeout(function () {
                i = (i + 1) % mots.length;
                rot.textContent = mots[i];
                rot.classList.remove('is-out');
                rot.classList.add('is-in');
                void rot.offsetWidth; // force le navigateur à appliquer la position de départ
                setTimeout(function () { rot.classList.remove('is-in'); }, 30);
            }, 380);
        }, 2400);
    }

    /* ---------- Effet de profondeur du visuel (souris) ---------- */
    var stage = $('.stage');
    if (stage && !reduit && window.matchMedia('(pointer: fine)').matches) {
        var couches = $$('[data-depth]', stage);
        document.querySelector('.hero2').addEventListener('mousemove', function (ev) {
            var r = stage.getBoundingClientRect();
            var x = (ev.clientX - (r.left + r.width / 2)) / r.width;
            var y = (ev.clientY - (r.top + r.height / 2)) / r.height;
            couches.forEach(function (c) {
                var d = parseFloat(c.getAttribute('data-depth'));
                c.style.transform = 'translate3d(' + (-x * d) + 'px,' + (-y * d) + 'px,0)';
            });
        });
    }

    /* ---------- Apparition au défilement + compteurs ---------- */
    function compter(el) {
        var cible = parseFloat(el.getAttribute('data-count')), duree = 1600, debut = null;
        var fmt = function (n) { return Math.round(n).toLocaleString('fr-FR'); };
        if (reduit) { el.textContent = fmt(cible); return; }
        function pas(t) {
            if (!debut) debut = t;
            var p = Math.min(1, (t - debut) / duree), e = 1 - Math.pow(1 - p, 3);
            el.textContent = fmt(cible * e);
            if (p < 1) requestAnimationFrame(pas);
        }
        requestAnimationFrame(pas);
    }
    // Fait apparaître les éléments arrivés dans l'écran (appelé au chargement et à chaque défilement)
    var aReveler = $$('.reveal');
    function reveler() {
        var limite = window.innerHeight * 0.92;
        aReveler = aReveler.filter(function (el) {
            if (el.getBoundingClientRect().top > limite) return true; // pas encore visible
            el.classList.add('is-visible');
            $$('[data-count]', el).forEach(compter);
            return false;
        });
    }

    /* ---------- Onglets (modules, formations), chaque groupe indépendant, clavier compris ---------- */
    $$('[role="tablist"]').forEach(function (liste) {
        var tabs = $$('.tab', liste);
        function activer(tab, focus) {
            tabs.forEach(function (t) {
                var actif = t === tab;
                t.setAttribute('aria-selected', actif);
                t.tabIndex = actif ? 0 : -1;
                var p = document.getElementById(t.getAttribute('aria-controls'));
                p.hidden = !actif;
                if (actif) { p.classList.remove('is-anim'); void p.offsetWidth; p.classList.add('is-anim'); }
            });
            if (focus) tab.focus();
        }
        tabs.forEach(function (t, idx) {
            t.addEventListener('click', function () { activer(t); });
            t.addEventListener('keydown', function (ev) {
                var n = null;
                if (ev.key === 'ArrowDown' || ev.key === 'ArrowRight') n = tabs[(idx + 1) % tabs.length];
                if (ev.key === 'ArrowUp' || ev.key === 'ArrowLeft') n = tabs[(idx - 1 + tabs.length) % tabs.length];
                if (n) { ev.preventDefault(); activer(n, true); }
            });
        });
    });

    /* ---------- Chronologie qui se remplit ---------- */
    var tl = $('.timeline'), fill = $('.timeline__fill');
    function remplirChronologie() {
        if (!tl) return;
        var r = tl.getBoundingClientRect(), vh = window.innerHeight;
        var p = Math.min(1, Math.max(0, (vh * 0.6 - r.top) / r.height));
        fill.style.height = (p * 100) + '%';
    }

    /* ---------- Plateforme : mise en avant tour à tour ---------- */
    var items = $$('.platform__item');
    if (items.length && !reduit) {
        var k = 0, pause = false;
        items.forEach(function (it) {
            it.addEventListener('mouseenter', function () { pause = true; items.forEach(function (x) { x.classList.remove('is-on'); }); });
            it.addEventListener('mouseleave', function () { pause = false; });
        });
        setInterval(function () {
            if (pause) return;
            items.forEach(function (x, j) { x.classList.toggle('is-on', j === k); });
            k = (k + 1) % items.length;
        }, 2200);
    }

    /* Une seule question ouverte à la fois dans la FAQ */
    $$('.faq details').forEach(function (d) {
        d.addEventListener('toggle', function () {
            if (d.open) $$('.faq details').forEach(function (o) { if (o !== d) o.open = false; });
        });
    });

    onScroll();
    window.addEventListener("load", onScroll);
    window.addEventListener("resize", onScroll);
    // Filet de sécurité si un défilement (ancre, retour arrière) n'a pas déclenché d'événement
    var veille = setInterval(function () { onScroll(); if (!aReveler.length) clearInterval(veille); }, 400);
})();
