/**
 * SPA Custom Theme — Main JavaScript
 *
 * Handles: mobile menu, sticky header scroll, back-to-top, HTMX events.
 * Zero jQuery. ~2kb minified.
 */

(function () {
    'use strict';

    /* ── Sticky Header Scroll State ── */
    var header = document.getElementById('site-header');
    var backToTop = document.getElementById('back-to-top');
    var scrollThreshold = 50;
    var ticking = false;

    function onScroll() {
        if (!ticking) {
            window.requestAnimationFrame(function () {
                var scrollY = window.scrollY;

                // Header scroll class
                if (header) {
                    if (scrollY > scrollThreshold) {
                        header.classList.add('scrolled');
                    } else {
                        header.classList.remove('scrolled');
                    }
                }

                // Back to top visibility
                if (backToTop) {
                    if (scrollY > 400) {
                        backToTop.classList.add('visible');
                    } else {
                        backToTop.classList.remove('visible');
                    }
                }

                ticking = false;
            });
            ticking = true;
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });

    /* ── Back to Top ── */
    if (backToTop) {
        backToTop.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ── Close mobile menu on link click ── */
    var menuCheckbox = document.getElementById('menu-toggle');

    function closeMobileMenu() {
        if (menuCheckbox && menuCheckbox.checked) {
            menuCheckbox.checked = false;
        }
    }

    document.querySelectorAll('.primary-nav .nav-menu a').forEach(function (link) {
        link.addEventListener('click', closeMobileMenu);
    });

    /* ── Smooth scroll for anchor links ── */
    document.addEventListener('click', function (e) {
        var link = e.target.closest('a[href^="#"]');
        if (!link) return;

        var targetId = link.getAttribute('href');
        if (targetId.length < 2) return;

        var target = document.querySelector(targetId);
        if (!target) return;

        e.preventDefault();
        closeMobileMenu();

        var headerHeight = header ? header.offsetHeight : 0;
        var targetPosition = target.getBoundingClientRect().top + window.scrollY - headerHeight;

        window.scrollTo({ top: targetPosition, behavior: 'smooth' });
    });

    /* ── HTMX Events ── */

    // After HTMX swaps content, re-run scroll state and close mobile menu
    document.body.addEventListener('htmx:afterSwap', function () {
        closeMobileMenu();
        // Re-check scroll position for header
        onScroll();
    });

    // Scroll to top on page navigation (HTMX)
    document.body.addEventListener('htmx:afterSettle', function () {
        // Content is settled, animation will play via CSS
    });

    // Handle page load animations
    document.body.addEventListener('htmx:beforeSwap', function () {
        // Trigger fade-out class if needed
    });

})();
