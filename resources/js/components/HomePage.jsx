import { AnimatePresence, motion, useScroll, useTransform } from 'framer-motion';
import {
    ArrowRight,
    ArrowUpRight,
    Check,
    CheckCircle2,
    Compass,
    Gauge,
    Handshake,
    Layers,
    Lock,
    Plus,
    Rocket,
    ShieldCheck,
} from 'lucide-react';
import { useRef, useState } from 'react';
import { CapabilityIcon } from './Icons';
import { InquiryForm } from './InquiryForm';
import { ARCHITECTURAL_EASE, Reveal, StaggerGroup, StaggerItem } from './MotionPrimitives';

const PROCESS_ICONS = [Compass, Layers, ShieldCheck, Rocket];
const STANDARD_ICONS = [CheckCircle2, Lock, Gauge, Handshake];

function SectionEyebrow({ children, dark = false }) {
    return (
        <p
            className={`mb-4 inline-flex items-center gap-2.5 font-mono text-[0.72rem] font-medium tracking-[0.14em] uppercase ${
                dark ? 'text-[#9398a4]' : 'text-[#555963]'
            }`}
        >
            <span className="h-px w-5 bg-current opacity-55" aria-hidden="true" />
            <span>{children}</span>
        </p>
    );
}

export function HomePage({ company, formState, routes }) {
    const heroRef = useRef(null);
    const { scrollYProgress } = useScroll({
        target: heroRef,
        offset: ['start start', 'end start'],
    });
    const monolithY = useTransform(scrollYProgress, [0, 1], ['0%', '14%']);
    const monolithScale = useTransform(scrollYProgress, [0, 1], [1, 1.06]);

    const capabilities = company.capabilities || [];
    const [activeCapIndex, setActiveCapIndex] = useState(0);
    const activeCap = capabilities[activeCapIndex] || capabilities[0];

    const elite = company.elite_project;
    const eliteModules = elite?.modules || [];
    const [activeModuleIndex, setActiveModuleIndex] = useState(0);
    const activeModule = eliteModules[activeModuleIndex] || eliteModules[0];

    const processSteps = company.process || [];
    const [activeProcessIndex, setActiveProcessIndex] = useState(0);
    const activeProcess = processSteps[activeProcessIndex] || processSteps[0];

    const faqs = company.faqs || [];
    const [openFaq, setOpenFaq] = useState(0);

    return (
        <>
            {/* HERO */}
            <section
                ref={heroRef}
                aria-labelledby="hero-title"
                className="relative flex min-h-[min(94svh,880px)] flex-col justify-between overflow-hidden bg-[#0b0c0e] pt-[76px] text-[#f4f3ef]"
            >
                <div className="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                    <motion.img
                        src="/assets/images/hero-monolith.jpg"
                        alt=""
                        style={{ y: monolithY, scale: monolithScale }}
                        className="h-full w-full object-cover object-[78%_center] opacity-90 will-change-transform"
                        fetchPriority="high"
                    />
                    <div
                        className="absolute inset-0"
                        style={{
                            background:
                                'linear-gradient(180deg, rgba(11,12,14,0.75) 0%, rgba(11,12,14,0.3) 44%, rgba(11,12,14,0.92) 100%), linear-gradient(90deg, rgba(11,12,14,0.96) 0%, rgba(11,12,14,0.72) 45%, rgba(11,12,14,0.18) 78%, rgba(11,12,14,0.45) 100%)',
                        }}
                    />
                    <div
                        className="hairline-grid-dark absolute inset-0"
                        style={{
                            maskImage: 'radial-gradient(ellipse 75% 70% at 65% 45%, #000 0%, transparent 78%)',
                            WebkitMaskImage: 'radial-gradient(ellipse 75% 70% at 65% 45%, #000 0%, transparent 78%)',
                        }}
                    />
                </div>

                <div className="relative z-10 mx-auto my-auto w-full max-w-[1480px] px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
                    <div className="max-w-[780px]">
                        <motion.div
                            initial={{ opacity: 0, y: 12 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ duration: 0.5, ease: ARCHITECTURAL_EASE }}
                        >
                            <span className="inline-flex items-center gap-2.5 rounded-full border border-white/15 bg-white/[0.04] px-3.5 py-1.5 font-mono text-[0.68rem] tracking-[0.14em] text-[#c9cbd1] uppercase backdrop-blur-md">
                                <span className="h-1.5 w-1.5 rounded-full bg-[#5a81ff] shadow-[0_0_0_4px_rgba(90,129,255,0.22)]" />
                                {company.name} &middot; Corporate &amp; Ventures Hub
                            </span>
                        </motion.div>

                        <motion.h1
                            id="hero-title"
                            initial={{ opacity: 0, y: 18 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ duration: 0.65, delay: 0.08, ease: ARCHITECTURAL_EASE }}
                            className="mt-6 text-[clamp(2.65rem,5.8vw,5.35rem)] font-bold leading-[1.02] tracking-[-0.038em] text-[#f4f3ef]"
                        >
                            Building modern technology platforms that move ideas{' '}
                            <span className="editorial-italic text-[1.1em]">forward</span>.
                        </motion.h1>

                        <motion.p
                            initial={{ opacity: 0, y: 16 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ duration: 0.65, delay: 0.16, ease: ARCHITECTURAL_EASE }}
                            className="mt-6 max-w-[58ch] text-base leading-relaxed text-[#c9cbd1] sm:text-lg"
                        >
                            {company.subtagline} Explore what we do across digital services, our flagship project{' '}
                            <strong className="font-semibold text-white">Elite</strong>, and our companion venture{' '}
                            <strong className="font-semibold text-white">eline.ind</strong>.
                        </motion.p>

                        <motion.div
                            initial={{ opacity: 0, y: 14 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ duration: 0.6, delay: 0.24, ease: ARCHITECTURAL_EASE }}
                            className="mt-9 flex flex-wrap items-center gap-3.5"
                        >
                            <a
                                href="#capabilities"
                                className="group inline-flex items-center gap-2 rounded-full bg-[#1a4bff] px-6 py-3.5 text-sm font-semibold text-white shadow-[0_12px_30px_-10px_rgba(26,75,255,0.75)] transition-all hover:-translate-y-0.5 hover:bg-[#123ee0]"
                            >
                                <span>Explore What We Do</span>
                                <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                            </a>
                            <a
                                href="#elite"
                                className="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/[0.03] px-6 py-3.5 text-sm font-semibold text-[#f4f3ef] transition-all hover:-translate-y-0.5 hover:border-white/40 hover:bg-white/[0.08]"
                            >
                                Discover Project Elite
                            </a>
                        </motion.div>
                    </div>
                </div>

                <div className="relative z-10 border-t border-white/10 bg-[#0b0c0e]/65 backdrop-blur-md">
                    <div className="mx-auto grid max-w-[1480px] grid-cols-1 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
                        {[
                            { label: 'Who We Are', href: '#about' },
                            { label: 'What We Do', href: '#capabilities' },
                            { label: 'Project Elite', href: '#elite' },
                            { label: 'Direct Inquiries', href: '#contact' },
                        ].map((rail, i) => (
                            <a
                                key={rail.label}
                                href={rail.href}
                                className={`group flex items-center gap-3 border-white/10 py-4 transition-colors hover:text-white ${
                                    i < 3 ? 'border-b lg:border-r lg:border-b-0' : ''
                                } ${i > 0 ? 'lg:pl-5' : ''} ${i % 2 === 1 ? 'sm:pl-5 lg:pl-5' : ''}`}
                            >
                                <span className="h-1.5 w-1.5 rounded-full bg-[#5a81ff]/80 transition-transform group-hover:scale-125" />
                                <span className="text-sm font-medium text-[#c9cbd1] transition-colors group-hover:text-white">
                                    {rail.label}
                                </span>
                            </a>
                        ))}
                    </div>
                </div>
            </section>

            {/* WHO WE ARE */}
            <section id="about" className="bg-[#f9f8f6] py-20 text-[#111216] sm:py-24">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <div className="grid items-center gap-10 lg:grid-cols-[1.15fr_0.85fr] lg:gap-14">
                        <Reveal>
                            <SectionEyebrow>Who We Are</SectionEyebrow>
                            <h2 className="text-[clamp(1.7rem,3vw,2.55rem)] font-medium leading-[1.18] tracking-[-0.028em] text-[#111216]">
                                One company focused on <span className="editorial-italic">clarity</span>, multi-service capability, and lasting digital platforms.
                            </h2>
                            <p className="mt-5 max-w-[60ch] text-base leading-relaxed text-[#555963]">
                                {company.name} is the parent company behind our technology services and independent digital initiatives. This website serves strictly as our informative corporate hub—giving clients, partners, and visitors a clear picture of what we do, how we operate, and the vision behind projects like{' '}
                                <strong className="font-semibold text-[#111216]">Elite</strong> and{' '}
                                <strong className="font-semibold text-[#111216]">eline.ind</strong>.
                            </p>

                            <div className="mt-8 flex flex-wrap items-center gap-7">
                                <a
                                    href={routes.about}
                                    className="group inline-flex items-center gap-2 border-b border-black/25 pb-1 text-sm font-semibold text-[#111216] transition-colors hover:border-[#1a4bff] hover:text-[#1a4bff]"
                                >
                                    <span>Read our full story</span>
                                    <ArrowRight className="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                                </a>
                                <a
                                    href={routes.ventures}
                                    className="group inline-flex items-center gap-2 border-b border-black/25 pb-1 text-sm font-semibold text-[#111216] transition-colors hover:border-[#1a4bff] hover:text-[#1a4bff]"
                                >
                                    <span>View projects &amp; ecosystem</span>
                                    <ArrowRight className="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                                </a>
                            </div>
                        </Reveal>

                        <Reveal delay={0.08}>
                            <figure className="overflow-hidden rounded-3xl border border-black/10 bg-[#efede7] shadow-[0_18px_46px_-28px_rgba(11,12,14,0.2)]">
                                <img
                                    src="/assets/images/studio-craft.jpg"
                                    alt="Minimalist optical glass prism resting on warm stone ceramic and brushed titanium"
                                    loading="lazy"
                                    className="aspect-[4/3] w-full object-cover transition-transform duration-700 hover:scale-[1.02]"
                                />
                                <figcaption className="flex items-center justify-between border-t border-black/10 bg-[#f9f8f6] px-5 py-3.5 font-mono text-[0.68rem] tracking-[0.12em] text-[#555963] uppercase">
                                    <span>Clarity &middot; Strategy &middot; Longevity</span>
                                    <span>{company.short_name}</span>
                                </figcaption>
                            </figure>
                        </Reveal>
                    </div>

                    <StaggerGroup className="mt-14 grid gap-7 border-t border-black/10 pt-10 sm:grid-cols-2 lg:grid-cols-4">
                        {(company.pillars || []).map((pillar) => (
                            <StaggerItem key={pillar.title}>
                                <h3 className="text-[1.05rem] font-semibold tracking-tight text-[#111216]">
                                    {pillar.title}
                                </h3>
                                <p className="mt-2 text-sm leading-relaxed text-[#555963]">{pillar.description}</p>
                            </StaggerItem>
                        ))}
                    </StaggerGroup>
                </div>
            </section>

            {/* INTERACTIVE CAPABILITIES EXPLORER */}
            <section id="capabilities" className="border-y border-black/10 bg-[#efede7] py-20 text-[#111216] sm:py-24">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <Reveal className="mb-10 grid items-end gap-6 lg:grid-cols-[1fr_1.1fr] lg:gap-12">
                        <div>
                            <SectionEyebrow>What We Do</SectionEyebrow>
                            <h2 className="text-[clamp(1.9rem,3.5vw,3rem)] font-semibold leading-[1.08] tracking-[-0.03em]">
                                Versatile capabilities built for <span className="editorial-italic">real</span> business growth.
                            </h2>
                        </div>
                        <p className="text-base leading-relaxed text-[#555963]">
                            Select a discipline below to inspect deliverables and ideal applications. Every engagement is structured around dependable outcomes, clean architecture, and long-term maintainability.
                        </p>
                    </Reveal>

                    <div className="grid gap-6 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
                        <div className="divide-y divide-black/10 overflow-hidden rounded-3xl border border-black/10 bg-white">
                            {capabilities.map((cap, idx) => {
                                const isActive = idx === activeCapIndex;
                                return (
                                    <button
                                        key={cap.slug}
                                        type="button"
                                        onClick={() => setActiveCapIndex(idx)}
                                        className={`relative flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4.5 text-left transition-colors sm:px-6 ${
                                            isActive ? 'bg-[#111216] text-white' : 'bg-white text-[#111216] hover:bg-[#f9f8f6]'
                                        }`}
                                    >
                                        <span className="flex items-center gap-3.5">
                                            <span
                                                className={`grid h-9 w-9 shrink-0 place-items-center rounded-lg border ${
                                                    isActive
                                                        ? 'border-white/15 bg-[#1a4bff] text-white'
                                                        : 'border-black/10 bg-[#f9f8f6] text-[#111216]'
                                                }`}
                                            >
                                                <CapabilityIcon name={cap.icon} className="h-4.5 w-4.5" />
                                            </span>
                                            <span className="block text-[0.96rem] font-semibold tracking-tight">
                                                {cap.title}
                                            </span>
                                        </span>
                                        <ArrowRight
                                            className={`h-4 w-4 shrink-0 transition-transform ${
                                                isActive ? 'translate-x-0.5 text-white' : 'text-[#767b86]'
                                            }`}
                                        />
                                    </button>
                                );
                            })}
                        </div>

                        {activeCap && (
                            <div className="rounded-3xl border border-black/10 bg-white p-7 shadow-[0_20px_50px_-32px_rgba(11,12,14,0.2)] sm:p-10">
                                <AnimatePresence mode="wait">
                                    <motion.div
                                        key={activeCap.slug}
                                        initial={{ opacity: 0, y: 10 }}
                                        animate={{ opacity: 1, y: 0 }}
                                        exit={{ opacity: 0, y: -8 }}
                                        transition={{ duration: 0.28, ease: ARCHITECTURAL_EASE }}
                                    >
                                        <div className="flex items-center justify-between gap-4">
                                            <span className="font-mono text-xs tracking-[0.14em] text-[#1a4bff] uppercase">
                                                Core Discipline
                                            </span>
                                            <span className="grid h-11 w-11 place-items-center rounded-xl border border-black/10 bg-[#f9f8f6] text-[#111216]">
                                                <CapabilityIcon name={activeCap.icon} className="h-5 w-5" />
                                            </span>
                                        </div>

                                        <h3 className="mt-5 text-2xl font-semibold tracking-tight text-[#111216] sm:text-[1.75rem]">
                                            {activeCap.title}
                                        </h3>
                                        <p className="mt-3 text-base leading-relaxed text-[#555963]">{activeCap.summary}</p>

                                        <div className="mt-7 border-t border-black/10 pt-6">
                                            <h4 className="font-mono text-[0.68rem] tracking-[0.14em] text-[#767b86] uppercase">
                                                Key Deliverables
                                            </h4>
                                            <ul className="mt-4 grid gap-2.5 sm:grid-cols-2">
                                                {activeCap.deliverables.map((item) => (
                                                    <li key={item} className="flex items-start gap-2.5 text-sm text-[#111216]">
                                                        <Check className="mt-0.5 h-4 w-4 shrink-0 text-[#1a4bff]" />
                                                        <span>{item}</span>
                                                    </li>
                                                ))}
                                            </ul>
                                        </div>

                                        <div className="mt-7 rounded-2xl border border-black/8 bg-[#f9f8f6] p-4 text-sm text-[#3c4049]">
                                            <strong className="font-semibold text-[#111216]">Best fit: </strong>
                                            {activeCap.ideal_for}
                                        </div>

                                        <div className="mt-7 flex flex-wrap items-center justify-between gap-4">
                                            <a
                                                href={routes.services}
                                                className="group inline-flex items-center gap-2 text-sm font-semibold text-[#111216] hover:text-[#1a4bff]"
                                            >
                                                <span>View all services in detail</span>
                                                <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                                            </a>
                                            <a
                                                href={`${routes.contact}?topic=project`}
                                                className="inline-flex items-center gap-2 rounded-full bg-[#111216] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#1a4bff]"
                                            >
                                                Discuss this capability
                                            </a>
                                        </div>
                                    </motion.div>
                                </AnimatePresence>
                            </div>
                        )}
                    </div>
                </div>
            </section>

            {/* PROJECT ELITE & ECOSYSTEM */}
            <section id="elite" className="bg-[#0b0c0e] py-20 text-[#f4f3ef] sm:py-24">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <Reveal className="mb-10 grid items-end gap-6 lg:grid-cols-[1fr_1.1fr] lg:gap-12">
                        <div>
                            <SectionEyebrow dark>Projects &amp; Ecosystem</SectionEyebrow>
                            <h2 className="text-[clamp(1.9rem,3.5vw,3rem)] font-semibold leading-[1.08] tracking-[-0.03em] text-white">
                                Flagship project <span className="editorial-italic">Elite</span> &amp; our broader ecosystem.
                            </h2>
                        </div>
                        <p className="text-base leading-relaxed text-[#9398a4]">
                            This site provides a clear, informative overview of what {company.name} builds. Operational platforms—including{' '}
                            <strong className="font-semibold text-[#f4f3ef]">Elite</strong> and companion venture{' '}
                            <strong className="font-semibold text-[#f4f3ef]">eline.ind</strong>—live in dedicated spaces so every initiative stays focused.
                        </p>
                    </Reveal>

                    {elite && (
                        <Reveal>
                            <article className="relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-[#131620] to-[#0d0f14] p-6 shadow-[0_28px_64px_-32px_rgba(0,0,0,0.75)] sm:p-10 lg:p-11">
                                <div className="grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr]">
                                    <div>
                                        <span className="inline-flex items-center rounded-full border border-[#5a81ff]/35 bg-[#1a4bff]/15 px-3 py-1 font-mono text-[0.66rem] tracking-[0.14em] text-[#b8c9ff] uppercase">
                                            {elite.label}
                                        </span>
                                        <h3 className="mt-5 text-[clamp(2.1rem,3.8vw,3.25rem)] font-bold tracking-[-0.035em] text-white">
                                            {elite.name}
                                        </h3>
                                        <p className="mt-4 text-base leading-relaxed text-[#c9cbd1]">{elite.summary}</p>
                                        <p className="mt-3 text-sm leading-relaxed text-[#9398a4]">{elite.details}</p>

                                        <ul className="mt-6 space-y-2.5">
                                            {elite.highlights.map((item) => (
                                                <li key={item} className="flex items-center gap-2.5 text-sm text-[#e5e6eb]">
                                                    <Check className="h-4 w-4 shrink-0 text-[#5a81ff]" />
                                                    <span>{item}</span>
                                                </li>
                                            ))}
                                        </ul>

                                        <div className="mt-8 flex flex-wrap gap-3">
                                            {elite.url ? (
                                                <a
                                                    href={elite.url}
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    className="inline-flex items-center gap-2 rounded-full bg-[#1a4bff] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#123ee0]"
                                                >
                                                    <span>Visit {elite.name}</span>
                                                    <ArrowUpRight className="h-4 w-4" />
                                                </a>
                                            ) : (
                                                <a
                                                    href={routes.ventures}
                                                    className="group inline-flex items-center gap-2 rounded-full bg-[#f4f3ef] px-5 py-3 text-sm font-semibold text-[#0b0c0e] transition hover:bg-white"
                                                >
                                                    <span>Explore Full Project Overview</span>
                                                    <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                                                </a>
                                            )}
                                            <a
                                                href={`${routes.contact}?topic=elite`}
                                                className="inline-flex items-center gap-2 rounded-full border border-white/20 px-5 py-3 text-sm font-semibold text-[#f4f3ef] transition hover:border-white/40 hover:bg-white/[0.06]"
                                            >
                                                Ask About Project Elite
                                            </a>
                                        </div>
                                    </div>

                                    <div className="overflow-hidden rounded-2xl border border-white/10 bg-[#090a0d]">
                                        <img
                                            src="/assets/images/venture-eline.jpg"
                                            alt="Layered translucent dark glass plates representing the modular architecture of Project Elite"
                                            loading="lazy"
                                            className="aspect-[16/10] w-full object-cover"
                                        />
                                    </div>
                                </div>

                                {/* Interactive Elite Architecture Pillars */}
                                <div className="mt-10 border-t border-white/10 pt-8">
                                    <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                        {eliteModules.map((mod, idx) => {
                                            const active = idx === activeModuleIndex;
                                            return (
                                                <button
                                                    key={mod.title}
                                                    type="button"
                                                    onClick={() => setActiveModuleIndex(idx)}
                                                    className={`cursor-pointer rounded-2xl border p-4 text-left transition-all ${
                                                        active
                                                            ? 'border-[#5a81ff]/50 bg-white/[0.07]'
                                                            : 'border-white/10 bg-white/[0.02] hover:border-white/20 hover:bg-white/[0.04]'
                                                    }`}
                                                >
                                                    <h4 className="text-sm font-semibold text-white">{mod.title}</h4>
                                                </button>
                                            );
                                        })}
                                    </div>

                                    {activeModule && (
                                        <AnimatePresence mode="wait">
                                            <motion.div
                                                key={activeModule.title}
                                                initial={{ opacity: 0, y: 6 }}
                                                animate={{ opacity: 1, y: 0 }}
                                                exit={{ opacity: 0, y: -6 }}
                                                transition={{ duration: 0.22, ease: ARCHITECTURAL_EASE }}
                                                className="mt-4 rounded-2xl border border-white/10 bg-black/25 px-5 py-4 text-sm leading-relaxed text-[#c9cbd1]"
                                            >
                                                <strong className="font-semibold text-white">{activeModule.title}: </strong>
                                                {activeModule.description}
                                            </motion.div>
                                        </AnimatePresence>
                                    )}
                                </div>
                            </article>
                        </Reveal>
                    )}

                    <StaggerGroup className="mt-6 grid gap-6 md:grid-cols-2" id="ventures">
                        {(company.ventures || []).map((venture) => (
                            <StaggerItem key={venture.slug}>
                                <article
                                    id={venture.slug}
                                    className="flex h-full flex-col rounded-2xl border border-white/10 bg-[#121418] p-7 transition-colors hover:border-white/20"
                                >
                                    <div className="flex items-center justify-between gap-4">
                                        <span className="font-mono text-[0.68rem] tracking-[0.12em] text-[#9398a4] uppercase">
                                            {venture.label}
                                        </span>
                                        <span
                                            className={`rounded-full border px-2.5 py-0.5 font-mono text-[0.64rem] tracking-wider uppercase ${
                                                venture.status === 'Live Hub'
                                                    ? 'border-emerald-400/35 bg-emerald-500/10 text-emerald-300'
                                                    : 'border-white/20 text-[#c9cbd1]'
                                            }`}
                                        >
                                            {venture.status}
                                        </span>
                                    </div>
                                    <h3 className="mt-4 text-xl font-semibold tracking-tight text-white">{venture.name}</h3>
                                    <p className="mt-2.5 text-sm leading-relaxed text-[#9398a4]">{venture.summary}</p>
                                </article>
                            </StaggerItem>
                        ))}
                    </StaggerGroup>
                </div>
            </section>

            {/* HOW WE WORK — REDESIGNED INTERACTIVE DELIVERY FRAMEWORK */}
            <section id="process" className="bg-[#f9f8f6] py-20 text-[#111216] sm:py-24">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <Reveal className="mb-10 grid items-end gap-6 lg:grid-cols-[1fr_1.1fr] lg:gap-12">
                        <div>
                            <SectionEyebrow>How We Work</SectionEyebrow>
                            <h2 className="text-[clamp(1.9rem,3.5vw,3rem)] font-semibold leading-[1.08] tracking-[-0.03em]">
                                A calm, structured path from <span className="editorial-italic">idea</span> to launch.
                            </h2>
                        </div>
                        <p className="text-base leading-relaxed text-[#555963]">
                            Predictable delivery begins with clear priorities and disciplined planning. Explore each phase of our delivery lifecycle below.
                        </p>
                    </Reveal>

                    {/* Connected Stage Cards */}
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {processSteps.map((step, idx) => {
                            const IconComp = PROCESS_ICONS[idx % PROCESS_ICONS.length];
                            const isActive = idx === activeProcessIndex;
                            return (
                                <button
                                    key={step.title}
                                    type="button"
                                    onClick={() => setActiveProcessIndex(idx)}
                                    className={`group relative flex cursor-pointer flex-col justify-between rounded-3xl border p-6 text-left transition-all ${
                                        isActive
                                            ? 'border-[#111216] bg-[#111216] text-white shadow-[0_22px_50px_-28px_rgba(11,12,14,0.45)]'
                                            : 'border-black/10 bg-white text-[#111216] hover:border-black/25 hover:-translate-y-0.5'
                                    }`}
                                >
                                    <div>
                                        <div className="flex items-center justify-between">
                                            <span
                                                className={`grid h-10 w-10 place-items-center rounded-xl border ${
                                                    isActive
                                                        ? 'border-white/15 bg-[#1a4bff] text-white'
                                                        : 'border-black/10 bg-[#f9f8f6] text-[#111216]'
                                                }`}
                                            >
                                                <IconComp className="h-5 w-5" strokeWidth={1.65} />
                                            </span>
                                            <span
                                                className={`h-2 w-2 rounded-full transition-colors ${
                                                    isActive ? 'bg-[#5a81ff]' : 'bg-black/15 group-hover:bg-[#1a4bff]'
                                                }`}
                                            />
                                        </div>
                                        <h3 className="mt-5 text-lg font-semibold tracking-tight">{step.title}</h3>
                                        <p
                                            className={`mt-2 text-sm leading-relaxed ${
                                                isActive ? 'text-[#c9cbd1]' : 'text-[#555963]'
                                            }`}
                                        >
                                            {step.summary}
                                        </p>
                                    </div>

                                    <div className="mt-6 flex flex-wrap gap-1.5 border-t border-current/10 pt-4">
                                        {step.outputs.map((out) => (
                                            <span
                                                key={out}
                                                className={`rounded-full px-2.5 py-1 font-mono text-[0.65rem] ${
                                                    isActive
                                                        ? 'bg-white/10 text-[#e5e6eb]'
                                                        : 'bg-[#f9f8f6] text-[#3c4049]'
                                                }`}
                                            >
                                                {out}
                                            </span>
                                        ))}
                                    </div>
                                </button>
                            );
                        })}
                    </div>

                    {activeProcess && (
                        <AnimatePresence mode="wait">
                            <motion.div
                                key={activeProcess.title}
                                initial={{ opacity: 0, y: 8 }}
                                animate={{ opacity: 1, y: 0 }}
                                exit={{ opacity: 0, y: -6 }}
                                transition={{ duration: 0.25, ease: ARCHITECTURAL_EASE }}
                                className="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-black/10 bg-white px-6 py-4"
                            >
                                <div className="flex flex-wrap items-center gap-3 text-sm">
                                    <span className="rounded-full bg-[#1a4bff]/10 px-3 py-1 font-mono text-xs font-medium text-[#1a4bff]">
                                        Active Phase
                                    </span>
                                    <strong className="font-semibold text-[#111216]">{activeProcess.title}</strong>
                                    <span className="text-[#555963]">— {activeProcess.summary}</span>
                                </div>
                                <a
                                    href={`${routes.contact}?topic=project`}
                                    className="group inline-flex items-center gap-1.5 text-sm font-semibold text-[#1a4bff]"
                                >
                                    <span>Start at discovery</span>
                                    <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                                </a>
                            </motion.div>
                        </AnimatePresence>
                    )}
                </div>
            </section>

            {/* STANDARDS & AREAS OF EXPERTISE — REDESIGNED ARCHITECTURAL MATRIX */}
            <section id="standards" className="border-y border-black/10 bg-[#efede7] py-20 text-[#111216] sm:py-24">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <div className="grid gap-10 lg:grid-cols-[0.88fr_1.12fr] lg:items-start lg:gap-14">
                        <Reveal className="lg:sticky lg:top-28">
                            <SectionEyebrow>Our Standards</SectionEyebrow>
                            <h2 className="text-[clamp(1.9rem,3.5vw,3rem)] font-semibold leading-[1.08] tracking-[-0.03em]">
                                Foundations you can rely on without chasing every <span className="editorial-italic">trend</span>.
                            </h2>
                            <p className="mt-4 max-w-[44ch] text-base leading-relaxed text-[#555963]">
                                Every platform and corporate initiative we build is held to practical, enduring engineering standards—prioritizing security, speed, and readable structure.
                            </p>

                            <div className="mt-8 rounded-3xl border border-white/10 bg-[#0b0c0e] p-6 text-[#f4f3ef]">
                                <span className="font-mono text-[0.68rem] tracking-[0.14em] text-[#5a81ff] uppercase">
                                    Core Domains
                                </span>
                                <div className="mt-4 space-y-4">
                                    {(company.stack || []).map((group) => (
                                        <div key={group.category} className="border-b border-white/10 pb-3.5 last:border-b-0 last:pb-0">
                                            <div className="text-xs font-semibold tracking-wide text-white uppercase">
                                                {group.category}
                                            </div>
                                            <div className="mt-1 text-sm text-[#9398a4]">{group.items}</div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </Reveal>

                        <StaggerGroup className="grid gap-5 sm:grid-cols-2">
                            {(company.standards || []).map((std, idx) => {
                                const IconComp = STANDARD_ICONS[idx % STANDARD_ICONS.length];
                                return (
                                    <StaggerItem key={std.title}>
                                        <article className="group flex h-full flex-col justify-between rounded-3xl border border-black/10 bg-white p-7 transition-all hover:-translate-y-0.5 hover:border-[#1a4bff]/35 hover:shadow-[0_22px_50px_-30px_rgba(11,12,14,0.22)]">
                                            <div>
                                                <span className="grid h-11 w-11 place-items-center rounded-xl border border-black/10 bg-[#f9f8f6] text-[#111216] transition-colors group-hover:border-[#1a4bff] group-hover:bg-[#1a4bff] group-hover:text-white">
                                                    <IconComp className="h-5 w-5" strokeWidth={1.65} />
                                                </span>
                                                <h3 className="mt-6 text-lg font-semibold tracking-tight text-[#111216]">
                                                    {std.title}
                                                </h3>
                                                <p className="mt-2.5 text-sm leading-relaxed text-[#555963]">
                                                    {std.description}
                                                </p>
                                            </div>
                                            <div className="mt-6 h-px w-full bg-black/8 transition-colors group-hover:bg-[#1a4bff]/30" />
                                        </article>
                                    </StaggerItem>
                                );
                            })}
                        </StaggerGroup>
                    </div>
                </div>
            </section>

            {/* FAQ */}
            <section id="faq" className="bg-[#f9f8f6] py-20 text-[#111216] sm:py-24">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <div className="grid items-start gap-12 lg:grid-cols-[0.82fr_1.18fr] lg:gap-14">
                        <Reveal>
                            <SectionEyebrow>Questions</SectionEyebrow>
                            <h2 className="text-[clamp(1.9rem,3.5vw,3rem)] font-semibold leading-[1.08] tracking-[-0.03em]">
                                Clear answers upfront.
                            </h2>
                            <p className="mt-4 max-w-[38ch] text-base leading-relaxed text-[#555963]">
                                Key details about {company.name}, what our company does, and how{' '}
                                <strong className="font-semibold text-[#111216]">Elite</strong> and{' '}
                                <strong className="font-semibold text-[#111216]">eline.ind</strong> fit into our ecosystem.
                            </p>
                        </Reveal>

                        <Reveal className="border-t border-black/15">
                            {faqs.map((faq, idx) => {
                                const isOpen = openFaq === idx;
                                return (
                                    <div key={faq.question} className="border-b border-black/10">
                                        <button
                                            type="button"
                                            onClick={() => setOpenFaq(isOpen ? -1 : idx)}
                                            aria-expanded={isOpen}
                                            className="flex w-full cursor-pointer items-center justify-between gap-6 py-5 text-left text-base font-semibold tracking-tight text-[#111216] transition-colors hover:text-[#1a4bff] sm:text-[1.06rem]"
                                        >
                                            <span>{faq.question}</span>
                                            <span
                                                className={`grid h-8 w-8 shrink-0 place-items-center rounded-full border transition-all ${
                                                    isOpen
                                                        ? 'rotate-45 border-[#1a4bff] bg-[#1a4bff] text-white'
                                                        : 'border-black/20 text-[#111216]'
                                                }`}
                                            >
                                                <Plus className="h-4 w-4" />
                                            </span>
                                        </button>

                                        <AnimatePresence initial={false}>
                                            {isOpen && (
                                                <motion.div
                                                    initial={{ height: 0, opacity: 0 }}
                                                    animate={{ height: 'auto', opacity: 1 }}
                                                    exit={{ height: 0, opacity: 0 }}
                                                    transition={{ duration: 0.25, ease: ARCHITECTURAL_EASE }}
                                                    className="overflow-hidden"
                                                >
                                                    <p className="pb-5 pr-10 text-sm leading-relaxed text-[#555963] sm:text-[0.95rem]">
                                                        {faq.answer}
                                                    </p>
                                                </motion.div>
                                            )}
                                        </AnimatePresence>
                                    </div>
                                );
                            })}
                        </Reveal>
                    </div>
                </div>
            </section>

            {/* CONTACT */}
            <section id="contact" className="bg-[#0b0c0e] py-20 text-[#f4f3ef] sm:py-24">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <div className="grid items-start gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:gap-14">
                        <Reveal>
                            <SectionEyebrow dark>Start a Conversation</SectionEyebrow>
                            <h2 className="text-[clamp(1.9rem,3.5vw,3rem)] font-semibold leading-[1.08] tracking-[-0.03em] text-white">
                                Let&apos;s talk about what you&apos;re <span className="editorial-italic">building</span>.
                            </h2>
                            <p className="mt-4 max-w-[44ch] text-base leading-relaxed text-[#9398a4]">
                                Have a question about {company.name}, our services, flagship project{' '}
                                <strong className="font-semibold text-[#f4f3ef]">Elite</strong>, or companion venture{' '}
                                <strong className="font-semibold text-[#f4f3ef]">eline.ind</strong>? Send us a direct note.
                            </p>

                            <div className="mt-9 border-t border-white/10">
                                {company.email && (
                                    <div className="border-b border-white/10 py-4">
                                        <span className="block font-mono text-[0.68rem] tracking-[0.14em] text-[#9398a4] uppercase">
                                            Email
                                        </span>
                                        <a
                                            href={`mailto:${company.email}`}
                                            className="mt-1 inline-block text-base font-medium text-[#f4f3ef] hover:text-[#5a81ff]"
                                        >
                                            {company.email}
                                        </a>
                                    </div>
                                )}
                                {company.phone && (
                                    <div className="border-b border-white/10 py-4">
                                        <span className="block font-mono text-[0.68rem] tracking-[0.14em] text-[#9398a4] uppercase">
                                            Phone
                                        </span>
                                        <a
                                            href={`tel:${company.phone.replace(/\s+/g, '')}`}
                                            className="mt-1 inline-block text-base font-medium text-[#f4f3ef] hover:text-[#5a81ff]"
                                        >
                                            {company.phone}
                                        </a>
                                    </div>
                                )}
                                <div className="border-b border-white/10 py-4">
                                    <span className="block font-mono text-[0.68rem] tracking-[0.14em] text-[#9398a4] uppercase">
                                        Location
                                    </span>
                                    <span className="mt-1 block text-base font-medium text-[#f4f3ef]">{company.location}</span>
                                </div>
                                <div className="border-b border-white/10 py-4">
                                    <span className="block font-mono text-[0.68rem] tracking-[0.14em] text-[#9398a4] uppercase">
                                        Working Hours
                                    </span>
                                    <span className="mt-1 block text-base font-medium text-[#f4f3ef]">{company.hours}</span>
                                </div>
                            </div>
                        </Reveal>

                        <Reveal delay={0.08}>
                            <InquiryForm
                                company={company}
                                formState={formState}
                                routes={routes}
                                sourcePage="home"
                                theme="dark"
                            />
                        </Reveal>
                    </div>
                </div>
            </section>
        </>
    );
}
