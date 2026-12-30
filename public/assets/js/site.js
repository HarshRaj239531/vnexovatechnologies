(function () {
    'use strict';

    const header = document.querySelector('[data-site-header]');
    const navToggle = document.querySelector('[data-nav-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    const updateHeaderState = () => {
        if (!header) {
            return;
        }
        const isScrolled = window.scrollY > 24;
        header.classList.toggle('is-scrolled', isScrolled);
    };

    updateHeaderState();
    window.addEventListener('scroll', updateHeaderState, { passive: true });

    if (navToggle && mobileMenu) {
        const closeMenu = () => {
            mobileMenu.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('menu-open');
        };

        const openMenu = () => {
            mobileMenu.classList.add('is-open');
            navToggle.setAttribute('aria-expanded', 'true');
            document.body.classList.add('menu-open');
        };

        navToggle.addEventListener('click', () => {
            const expanded = navToggle.getAttribute('aria-expanded') === 'true';
            if (expanded) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
                closeMenu();
                navToggle.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 960 && mobileMenu.classList.contains('is-open')) {
                closeMenu();
            }
        });
    }

    const revealElements = document.querySelectorAll('[data-reveal]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (revealElements.length > 0) {
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealElements.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver(
                (entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.12, rootMargin: '0px 0px -36px 0px' }
            );

            revealElements.forEach((el) => observer.observe(el));
        }
    }

    const yearTargets = document.querySelectorAll('[data-current-year]');
    const currentYear = String(new Date().getFullYear());
    yearTargets.forEach((node) => {
        node.textContent = currentYear;
    });

    const faqItems = document.querySelectorAll('[data-faq-item]');
    faqItems.forEach((item) => {
        item.addEventListener('toggle', () => {
            if (!item.open) {
                return;
            }
            faqItems.forEach((other) => {
                if (other !== item && other.open) {
                    other.open = false;
                }
            });
        });
    });

    const errorAlert = document.querySelector('[data-scroll-alert]');
    if (errorAlert) {
        errorAlert.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'center' });
    }
})();
