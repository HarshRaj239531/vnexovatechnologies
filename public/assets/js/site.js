(function () {
    'use strict';

    const header = document.querySelector('[data-site-header]');
    const progressBar = document.querySelector('[data-scroll-progress]');
    const navToggle = document.querySelector('[data-nav-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const onScroll = () => {
        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 24);
        }
        if (progressBar) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = docHeight > 0 ? Math.min(1, Math.max(0, window.scrollY / docHeight)) : 0;
            progressBar.style.transform = `scaleX(${progress})`;
        }
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Mobile drawer
    if (navToggle && mobileMenu) {
        const setOpen = (open) => {
            mobileMenu.classList.toggle('is-open', open);
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.classList.toggle('menu-open', open);
        };

        navToggle.addEventListener('click', () => {
            setOpen(!mobileMenu.classList.contains('is-open'));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
                setOpen(false);
                navToggle.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 960 && mobileMenu.classList.contains('is-open')) {
                setOpen(false);
            }
        });
    }

    // Subtle Hero 3D tilt + light sheen (desktop pointer only)
    const heroSection = document.querySelector('[data-hero-section]');
    const heroFrame = document.querySelector('[data-hero-tilt]');
    if (heroSection && heroFrame && !prefersReducedMotion) {
        heroSection.addEventListener('mousemove', (e) => {
            const rect = heroSection.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            heroFrame.style.transform = `rotateX(${(-y * 5).toFixed(2)}deg) rotateY(${(x * 5).toFixed(2)}deg)`;

            const frameRect = heroFrame.getBoundingClientRect();
            const fx = ((e.clientX - frameRect.left) / frameRect.width) * 100;
            const fy = ((e.clientY - frameRect.top) / frameRect.height) * 100;
            heroFrame.style.setProperty('--mx', `${fx.toFixed(1)}%`);
            heroFrame.style.setProperty('--my', `${fy.toFixed(1)}%`);
        });
        heroSection.addEventListener('mouseleave', () => {
            heroFrame.style.transform = 'rotateX(0deg) rotateY(0deg)';
        });
    }

    // Generic interactive tab/panel switcher
    const initTabs = (btnSelector, panelSelector, activeAttr) => {
        const buttons = document.querySelectorAll(btnSelector);
        const panels = document.querySelectorAll(panelSelector);
        if (!buttons.length || !panels.length) {
            return;
        }
        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute(activeAttr);
                buttons.forEach((b) => {
                    const isMatch = b === btn;
                    b.classList.toggle('is-active', isMatch);
                    b.setAttribute('aria-selected', isMatch ? 'true' : 'false');
                });
                panels.forEach((panel) => {
                    const isMatch = panel.getAttribute(activeAttr) === target;
                    panel.hidden = !isMatch;
                });
            });
        });
    };

    initTabs('[data-cap-btn]', '[data-cap-panel]', 'data-cap-key');
    initTabs('[data-elite-tab]', '[data-elite-panel]', 'data-elite-key');
    initTabs('[data-process-btn]', '[data-process-banner]', 'data-process-key');

    // Sync top progress track with How We Work cards
    const processBtns = document.querySelectorAll('[data-process-btn]');
    const processTrackBars = document.querySelectorAll('[data-process-track]');
    if (processBtns.length && processTrackBars.length) {
        processBtns.forEach((btn, index) => {
            btn.addEventListener('click', () => {
                processTrackBars.forEach((bar, barIdx) => {
                    bar.classList.toggle('is-active', barIdx === index);
                });
            });
        });
    }

    // Contact page quick topic pills (bidirectional sync with select)
    const topicPills = document.querySelectorAll('[data-topic-pill]');
    const topicSelect = document.querySelector('select[name="topic"]');
    if (topicPills.length && topicSelect) {
        const syncPills = () => {
            const current = topicSelect.value;
            topicPills.forEach((p) => {
                p.classList.toggle('is-active', p.getAttribute('data-topic-pill') === current);
            });
        };

        syncPills();
        topicSelect.addEventListener('change', syncPills);

        topicPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                const topic = pill.getAttribute('data-topic-pill');
                if (topic) {
                    topicSelect.value = topic;
                    syncPills();
                }
            });
        });
    }

    // FAQ single-open accordion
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

    // Scroll reveal observer
    const reveals = document.querySelectorAll('[data-reveal]');
    if (reveals.length) {
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            reveals.forEach((el) => el.classList.add('is-visible'));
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
                { threshold: 0.14, rootMargin: '0px 0px -30px 0px' }
            );
            reveals.forEach((el) => observer.observe(el));
        }
    }

    const alertEl = document.querySelector('[data-scroll-alert]');
    if (alertEl) {
        alertEl.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'center' });
    }
})();
