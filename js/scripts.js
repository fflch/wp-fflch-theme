/**
 * Scripts do Tema wp-fflch-theme
 * - Menu mobile (botão hambúrguer)
 * - Submenus de múltiplos níveis: hover no desktop, clique no mobile, teclado em ambos
 * - Cabeçalho com sombra ao rolar
 * - Botão "Voltar ao topo"
 */
(function () {
    'use strict';

    var MOBILE_QUERY = window.matchMedia('(max-width: 960px)');

    function ready(fn) {
        if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
    }

    ready(function () {
        var body = document.body;
        var header = document.querySelector('.site-header');
        var nav = document.querySelector('.site-nav');
        var navToggle = document.querySelector('.nav-toggle');
        var btt = document.querySelector('.btn-btt');

        /* ---------- Submenus ---------- */

        function setOpen(li, open) {
            li.classList.toggle('open', open);
            var btn = li.querySelector(':scope > .submenu-toggle');
            if (btn) { btn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
            if (!open) {
                li.querySelectorAll('.open').forEach(function (child) { setOpen(child, false); });
            }
        }

        function closeSiblings(li) {
            var parent = li.parentElement;
            if (!parent) { return; }
            Array.prototype.forEach.call(parent.children, function (sib) {
                if (sib !== li && sib.classList.contains('open')) { setOpen(sib, false); }
            });
        }

        function closeAll() {
            if (!nav) { return; }
            nav.querySelectorAll('.menu-item-has-children.open').forEach(function (li) { setOpen(li, false); });
        }

        if (nav) {
            nav.querySelectorAll('.submenu-toggle').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var li = btn.parentElement;
                    var willOpen = !li.classList.contains('open');
                    closeSiblings(li);
                    setOpen(li, willOpen);
                });
            });

            // Desktop: hover abre/fecha
            nav.querySelectorAll('.menu-item-has-children').forEach(function (li) {
                var timer;
                li.addEventListener('mouseenter', function () {
                    if (MOBILE_QUERY.matches) { return; }
                    clearTimeout(timer);
                    closeSiblings(li);
                    setOpen(li, true);
                });
                li.addEventListener('mouseleave', function () {
                    if (MOBILE_QUERY.matches) { return; }
                    timer = setTimeout(function () { setOpen(li, false); }, 150);
                });
            });

            // Teclado: Esc fecha o submenu atual
            nav.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') { return; }
                var li = e.target.closest('.menu-item-has-children.open') || e.target.closest('.sub-menu') && e.target.closest('.sub-menu').parentElement;
                if (li) {
                    setOpen(li, false);
                    var btn = li.querySelector(':scope > .submenu-toggle');
                    if (btn) { btn.focus(); }
                }
            });

            // Fecha ao clicar fora / ao tirar o foco do menu
            document.addEventListener('click', function (e) {
                if (!e.target.closest('.site-nav') && !e.target.closest('.nav-toggle')) { closeAll(); }
            });
            nav.addEventListener('focusout', function (e) {
                if (!MOBILE_QUERY.matches && e.relatedTarget && !nav.contains(e.relatedTarget)) { closeAll(); }
            });
        }

        /* ---------- Menu mobile ---------- */

        function setNavOpen(open) {
            body.classList.toggle('nav-open', open);
            if (navToggle) { navToggle.setAttribute('aria-expanded', open ? 'true' : 'false'); }
            if (!open) { closeAll(); }
        }

        if (navToggle) {
            navToggle.addEventListener('click', function () {
                setNavOpen(!body.classList.contains('nav-open'));
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && body.classList.contains('nav-open')) {
                    setNavOpen(false);
                    navToggle.focus();
                }
            });
        }

        var onBreakpoint = function () { setNavOpen(false); };
        if (MOBILE_QUERY.addEventListener) { MOBILE_QUERY.addEventListener('change', onBreakpoint); }

        /* ---------- Rolagem ---------- */

        var ticking = false;
        function onScroll() {
            var y = window.scrollY || window.pageYOffset;
            if (header) { header.classList.toggle('is-scrolled', y > 8); }
            if (btt) { btt.classList.toggle('is-visible', y > 400); }
            ticking = false;
        }
        window.addEventListener('scroll', function () {
            if (!ticking) { window.requestAnimationFrame(onScroll); ticking = true; }
        }, { passive: true });
        onScroll();

        if (btt) {
            btt.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
                var target = document.getElementById('main-content');
                if (target) { target.setAttribute('tabindex', '-1'); target.focus({ preventScroll: true }); }
            });
        }
    });
})();
