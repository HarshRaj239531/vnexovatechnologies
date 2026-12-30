import { AnimatePresence, motion } from 'framer-motion';
import { useEffect, useState } from 'react';
import { ARCHITECTURAL_EASE } from './MotionPrimitives';
import { ArrowRight, Menu, X } from './Icons';

export function BrandMark({ shortName = 'VNEXOVA' }) {
    return (
        <span className="inline-flex items-center gap-3">
            <span className="grid h-9 w-9 place-items-center rounded-lg border border-white/15 bg-white/[0.05] transition-colors group-hover:border-[#1a4bff] group-hover:bg-[#1a4bff]/15">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4.5 5.5L10.9 18.5H13.1L19.5 5.5H16.2L12 14.3L7.8 5.5H4.5Z" fill="#F4F3EF" />
                    <rect x="10.4" y="4" width="3.2" height="3.2" rx="0.6" fill="#1A4BFF" />
                </svg>
            </span>
            <span className="flex flex-col leading-none">
                <span className="text-[0.92rem] font-bold tracking-[0.1em] text-[#f4f3ef] uppercase">{shortName}</span>
                <span className="mt-1 font-mono text-[0.58rem] tracking-[0.18em] text-[#9398a4] uppercase">Technologies</span>
            </span>
        </span>
    );
}

export function Navbar({ company, currentPage, routes }) {
    const [scrolled, setScrolled] = useState(false);
    const [mobileOpen, setMobileOpen] = useState(false);

    useEffect(() => {
        const onScroll = () => setScrolled(window.scrollY > 24);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    useEffect(() => {
        const onKey = (e) => {
            if (e.key === 'Escape') {
                setMobileOpen(false);
            }
        };
        const onResize = () => {
            if (window.innerWidth > 960) {
                setMobileOpen(false);
            }
        };
        window.addEventListener('keydown', onKey);
        window.addEventListener('resize', onResize);
        return () => {
            window.removeEventListener('keydown', onKey);
            window.removeEventListener('resize', onResize);
        };
    }, []);

    useEffect(() => {
        document.body.style.overflow = mobileOpen ? 'hidden' : '';
        return () => {
            document.body.style.overflow = '';
        };
    }, [mobileOpen]);

    const navItems = [
        { key: 'home', label: 'Home', href: routes.home, num: '01' },
        { key: 'about', label: 'About', href: routes.about, num: '02' },
        { key: 'services', label: 'Services', href: routes.services, num: '03' },
        { key: 'ventures', label: 'Projects', href: routes.ventures, num: '04' },
        { key: 'contact', label: 'Contact', href: routes.contact, num: '05' },
    ];

    return (
        <>
            <header
                className={`fixed inset-x-0 top-0 z-50 h-[76px] border-b transition-all duration-300 ${
                    scrolled
                        ? 'border-white/10 bg-[#0b0c0e]/85 backdrop-blur-xl'
                        : 'border-transparent bg-transparent'
                }`}
            >
                <div className="mx-auto flex h-full max-w-[1480px] items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
                    <a href={routes.home} className="group shrink-0" aria-label={`${company.name} Home`}>
                        <BrandMark shortName={company.short_name} />
                    </a>

                    <nav
                        aria-label="Primary navigation"
                        className="hidden items-center gap-1 rounded-full border border-white/10 bg-white/[0.04] p-1 lg:flex"
                    >
                        {navItems.map((item) => {
                            const active = currentPage === item.key;
                            return (
                                <a
                                    key={item.key}
                                    href={item.href}
                                    aria-current={active ? 'page' : undefined}
                                    className={`relative rounded-full px-4 py-1.5 text-[0.84rem] font-medium transition-colors ${
                                        active ? 'text-white' : 'text-[#c9cbd1] hover:text-white'
                                    }`}
                                >
                                    {active && (
                                        <motion.span
                                            layoutId="nav-active-pill"
                                            transition={{ type: 'spring', stiffness: 380, damping: 32 }}
                                            className="absolute inset-0 rounded-full bg-white/12"
                                        />
                                    )}
                                    <span className="relative z-10">{item.label}</span>
                                </a>
                            );
                        })}
                    </nav>

                    <div className="flex items-center gap-3">
                        <a
                            href={currentPage === 'home' ? '#contact' : routes.contact}
                            className="group hidden items-center gap-2 rounded-full bg-[#f4f3ef] px-4 py-2 text-[0.84rem] font-semibold text-[#0b0c0e] transition-all hover:-translate-y-0.5 hover:bg-white lg:inline-flex"
                        >
                            <span>Start a Conversation</span>
                            <ArrowRight className="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" strokeWidth={2} />
                        </a>

                        <button
                            type="button"
                            onClick={() => setMobileOpen((prev) => !prev)}
                            aria-expanded={mobileOpen}
                            aria-label="Toggle navigation menu"
                            className="grid h-10 w-10 place-items-center rounded-full border border-white/15 bg-white/[0.05] text-white lg:hidden"
                        >
                            {mobileOpen ? <X className="h-4.5 w-4.5" /> : <Menu className="h-4.5 w-4.5" />}
                        </button>
                    </div>
                </div>
            </header>

            <AnimatePresence>
                {mobileOpen && (
                    <motion.div
                        initial={{ opacity: 0, y: -12 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={{ opacity: 0, y: -12 }}
                        transition={{ duration: 0.28, ease: ARCHITECTURAL_EASE }}
                        className="fixed inset-0 z-40 flex flex-col justify-center bg-[#0b0c0e]/98 px-6 pt-20 pb-10 backdrop-blur-2xl lg:hidden"
                    >
                        <nav aria-label="Mobile navigation" className="mb-10 flex flex-col">
                            {navItems.map((item) => {
                                const active = currentPage === item.key;
                                return (
                                    <a
                                        key={item.key}
                                        href={item.href}
                                        onClick={() => setMobileOpen(false)}
                                        className={`flex items-baseline justify-between border-b border-white/10 py-4 text-2xl font-semibold tracking-tight ${
                                            active ? 'text-[#5a81ff]' : 'text-[#f4f3ef]'
                                        }`}
                                    >
                                        <span>{item.label}</span>
                                        <span className="font-mono text-xs tracking-widest text-[#9398a4]">{item.num}</span>
                                    </a>
                                );
                            })}
                        </nav>

                        <a
                            href={routes.contact}
                            onClick={() => setMobileOpen(false)}
                            className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#1a4bff] px-5 py-3.5 text-sm font-semibold text-white"
                        >
                            <span>Start a Conversation</span>
                            <ArrowRight className="h-4 w-4" />
                        </a>
                    </motion.div>
                )}
            </AnimatePresence>
        </>
    );
}
