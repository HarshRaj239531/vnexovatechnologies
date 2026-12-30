import { motion } from 'framer-motion';
import { ArrowRight, ArrowUpRight, CapabilityIcon, Check } from './Icons';
import { InquiryForm } from './InquiryForm';
import { ARCHITECTURAL_EASE, Reveal, StaggerGroup, StaggerItem } from './MotionPrimitives';

function SubPageHero({ eyebrow, title, italicWord, lead }) {
    return (
        <section className="relative overflow-hidden border-b border-white/10 bg-[#0b0c0e] pt-[124px] pb-16 text-[#f4f3ef] sm:pt-[144px] sm:pb-20">
            <div
                aria-hidden="true"
                className="hairline-grid-dark pointer-events-none absolute inset-0"
                style={{
                    maskImage: 'radial-gradient(ellipse 68% 80% at 75% 30%, #000 0%, transparent 75%)',
                    WebkitMaskImage: 'radial-gradient(ellipse 68% 80% at 75% 30%, #000 0%, transparent 75%)',
                }}
            />
            <div className="relative z-10 mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                <div className="max-w-[780px]">
                    <motion.p
                        initial={{ opacity: 0, y: 10 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.45, ease: ARCHITECTURAL_EASE }}
                        className="mb-4 inline-flex items-center gap-2.5 font-mono text-[0.72rem] tracking-[0.14em] text-[#9398a4] uppercase"
                    >
                        <span className="h-px w-5 bg-current opacity-55" />
                        <span>{eyebrow}</span>
                    </motion.p>
                    <motion.h1
                        initial={{ opacity: 0, y: 16 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.55, delay: 0.06, ease: ARCHITECTURAL_EASE }}
                        className="text-[clamp(2.25rem,5vw,4.15rem)] font-bold leading-[1.05] tracking-[-0.036em] text-white"
                    >
                        {title} {italicWord && <span className="editorial-italic text-[1.1em]">{italicWord}</span>}
                    </motion.h1>
                    <motion.p
                        initial={{ opacity: 0, y: 14 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.55, delay: 0.12, ease: ARCHITECTURAL_EASE }}
                        className="mt-5 max-w-[60ch] text-base leading-relaxed text-[#c9cbd1] sm:text-lg"
                    >
                        {lead}
                    </motion.p>
                </div>
            </div>
        </section>
    );
}

export function AboutPage({ company, routes }) {
    return (
        <>
            <SubPageHero
                eyebrow={`About ${company.short_name}`}
                title="Thoughtful technology, built with"
                italicWord="clarity."
                lead={`${company.name} is a multi-service technology company designing dependable digital products, scalable platforms, and focused independent ventures.`}
            />

            <section className="bg-[#f9f8f6] py-20 text-[#111216] sm:py-24">
                <div className="mx-auto grid max-w-[1480px] items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14 lg:px-8">
                    <Reveal>
                        <p className="mb-3 font-mono text-xs tracking-[0.14em] text-[#555963] uppercase">Our Direction</p>
                        <h2 className="text-[clamp(1.6rem,2.8vw,2.35rem)] font-medium leading-[1.22] tracking-[-0.025em]">
                            Company clarity on the front. Focused initiatives underneath.
                        </h2>
                        <p className="mt-4 text-base leading-relaxed text-[#555963]">
                            Rather than crowding one website with unrelated dashboards and cluttered menus, {company.name} keeps this corporate website strictly informative—clearly presenting what our company does, our capabilities, our guiding standards, and how to connect with us.
                        </p>
                        <p className="mt-4 text-base leading-relaxed text-[#555963]">
                            Our flagship project <strong className="font-semibold text-[#111216]">Elite</strong> and companion venture{' '}
                            <strong className="font-semibold text-[#111216]">eline.ind</strong> each hold their own focused scope and dedicated roadmap, allowing every initiative to evolve cleanly while representing Vnexova’s commitment to quality.
                        </p>
                    </Reveal>

                    <Reveal delay={0.08}>
                        <figure className="overflow-hidden rounded-3xl border border-black/10 bg-[#efede7]">
                            <img
                                src="/assets/images/studio-craft.jpg"
                                alt="Calm architectural glass prism, matte ceramic block, and anodized titanium cylinder"
                                className="aspect-[4/3] w-full object-cover"
                            />
                            <figcaption className="flex items-center justify-between border-t border-black/10 bg-[#f9f8f6] px-5 py-3.5 font-mono text-[0.68rem] tracking-[0.12em] text-[#555963] uppercase">
                                <span>{company.name}</span>
                                <span>Company Philosophy</span>
                            </figcaption>
                        </figure>
                    </Reveal>
                </div>
            </section>

            <section className="border-y border-black/10 bg-[#efede7] py-20 text-[#111216] sm:py-24">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <Reveal className="mb-10 max-w-[700px]">
                        <p className="mb-3 font-mono text-xs tracking-[0.14em] text-[#555963] uppercase">Guiding Principles</p>
                        <h2 className="text-[clamp(1.8rem,3.3vw,2.85rem)] font-semibold tracking-[-0.03em]">
                            What shapes every decision we make.
                        </h2>
                    </Reveal>

                    <StaggerGroup className="grid gap-5 md:grid-cols-2">
                        {(company.values || []).map((val) => (
                            <StaggerItem key={val.index}>
                                <article className="h-full rounded-2xl border border-black/10 bg-white p-7">
                                    <span className="font-mono text-xs text-[#1a4bff]">{val.index}</span>
                                    <h3 className="mt-2.5 text-xl font-semibold tracking-tight">{val.title}</h3>
                                    <p className="mt-2 text-sm leading-relaxed text-[#555963]">{val.description}</p>
                                </article>
                            </StaggerItem>
                        ))}
                    </StaggerGroup>

                    <Reveal className="mt-14 flex flex-wrap items-center justify-between gap-6 rounded-3xl border border-white/10 bg-[#0b0c0e] p-8 text-white sm:p-10">
                        <h2 className="max-w-[26ch] text-2xl font-semibold tracking-tight sm:text-3xl">
                            Explore Project Elite and eline.ind, or start a direct conversation.
                        </h2>
                        <div className="flex flex-wrap gap-3">
                            <a
                                href={routes.ventures}
                                className="rounded-full border border-white/20 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10"
                            >
                                View Projects
                            </a>
                            <a
                                href={routes.contact}
                                className="inline-flex items-center gap-2 rounded-full bg-[#1a4bff] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#123ee0]"
                            >
                                <span>Contact Us</span>
                                <ArrowRight className="h-4 w-4" />
                            </a>
                        </div>
                    </Reveal>
                </div>
            </section>
        </>
    );
}

export function ServicesPage({ company, routes }) {
    return (
        <>
            <SubPageHero
                eyebrow="What We Do"
                title="Multi-service capabilities built for"
                italicWord="lasting value."
                lead={`Every area below reflects what ${company.name} delivers—combining clear strategy, thoughtful design, dependable engineering, and long-term vision.`}
            />

            <section className="bg-[#f9f8f6] py-20 text-[#111216] sm:py-24">
                <div className="mx-auto max-w-[1480px] space-y-5 px-4 sm:px-6 lg:px-8">
                    {(company.capabilities || []).map((cap) => (
                        <Reveal key={cap.slug}>
                            <article
                                id={cap.slug}
                                className="grid gap-6 rounded-3xl border border-black/10 bg-white p-7 shadow-[0_18px_46px_-28px_rgba(11,12,14,0.16)] lg:grid-cols-[80px_1.15fr_0.95fr] lg:p-9"
                            >
                                <div className="flex items-start justify-between lg:flex-col lg:justify-start lg:gap-4">
                                    <span className="font-mono text-sm font-medium text-[#1a4bff]">{cap.index}</span>
                                    <span className="grid h-10 w-10 place-items-center rounded-xl border border-black/10 bg-[#f9f8f6]">
                                        <CapabilityIcon name={cap.icon} className="h-5 w-5" />
                                    </span>
                                </div>

                                <div>
                                    <h2 className="text-2xl font-semibold tracking-tight">{cap.title}</h2>
                                    <p className="mt-3 text-sm leading-relaxed text-[#555963] sm:text-base">{cap.summary}</p>
                                    <p className="mt-4 rounded-xl border border-black/8 bg-[#f9f8f6] px-4 py-3 text-sm text-[#3c4049]">
                                        <strong className="font-semibold text-[#111216]">Best fit: </strong>
                                        {cap.ideal_for}
                                    </p>
                                </div>

                                <div>
                                    <h3 className="font-mono text-[0.68rem] tracking-[0.14em] text-[#767b86] uppercase">
                                        Key Deliverables
                                    </h3>
                                    <ul className="mt-4 space-y-2.5">
                                        {cap.deliverables.map((item) => (
                                            <li key={item} className="flex items-start gap-2.5 text-sm text-[#111216]">
                                                <Check className="mt-0.5 h-4 w-4 shrink-0 text-[#1a4bff]" />
                                                <span>{item}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            </article>
                        </Reveal>
                    ))}
                </div>
            </section>

            <section className="border-t border-black/10 bg-[#efede7] py-20 text-[#111216]">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <Reveal className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        {(company.stack || []).map((group) => (
                            <div key={group.category}>
                                <div className="font-mono text-[0.68rem] tracking-[0.14em] text-[#1a4bff] uppercase">
                                    {group.category}
                                </div>
                                <div className="mt-1.5 text-sm font-medium leading-relaxed">{group.items}</div>
                            </div>
                        ))}
                    </Reveal>

                    <Reveal className="mt-12 flex flex-wrap items-center justify-between gap-6 rounded-3xl bg-[#0b0c0e] p-8 text-white sm:p-10">
                        <h2 className="max-w-[26ch] text-2xl font-semibold tracking-tight sm:text-3xl">
                            Interested in our services or learning how they power Project Elite?
                        </h2>
                        <a
                            href={`${routes.contact}?topic=project`}
                            className="inline-flex items-center gap-2 rounded-full bg-[#1a4bff] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#123ee0]"
                        >
                            <span>Start a Conversation</span>
                            <ArrowRight className="h-4 w-4" />
                        </a>
                    </Reveal>
                </div>
            </section>
        </>
    );
}

export function VenturesPage({ company, routes }) {
    const elite = company.elite_project;
    const ventures = company.ventures || [];

    return (
        <>
            <SubPageHero
                eyebrow="Projects & Ecosystem"
                title="Distinct projects, united under"
                italicWord="one standard."
                lead={`An informative look at how ${company.name} organizes its main corporate website alongside flagship project Elite and companion venture eline.ind.`}
            />

            <section className="bg-[#0b0c0e] py-20 text-[#f4f3ef] sm:py-24">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    {elite && (
                        <Reveal>
                            <article
                                id="elite"
                                className="rounded-3xl border border-white/10 bg-gradient-to-br from-[#131620] to-[#0d0f14] p-7 sm:p-10 lg:p-12"
                            >
                                <div className="grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr]">
                                    <div>
                                        <span className="inline-flex rounded-full border border-[#5a81ff]/35 bg-[#1a4bff]/15 px-3 py-1 font-mono text-[0.66rem] tracking-[0.14em] text-[#b8c9ff] uppercase">
                                            {elite.label}
                                        </span>
                                        <h2 className="mt-5 text-[clamp(2.1rem,3.8vw,3.2rem)] font-bold tracking-[-0.035em] text-white">
                                            {elite.name}
                                        </h2>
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
                                            {elite.url && (
                                                <a
                                                    href={elite.url}
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    className="inline-flex items-center gap-2 rounded-full bg-[#1a4bff] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#123ee0]"
                                                >
                                                    <span>Open {elite.name}</span>
                                                    <ArrowUpRight className="h-4 w-4" />
                                                </a>
                                            )}
                                            <a
                                                href={`${routes.contact}?topic=elite`}
                                                className="inline-flex items-center gap-2 rounded-full bg-[#f4f3ef] px-5 py-3 text-sm font-semibold text-[#0b0c0e] transition hover:bg-white"
                                            >
                                                <span>Inquire About Project Elite</span>
                                                <ArrowRight className="h-4 w-4" />
                                            </a>
                                        </div>
                                    </div>

                                    <div className="overflow-hidden rounded-2xl border border-white/10 bg-[#090a0d]">
                                        <img
                                            src="/assets/images/venture-eline.jpg"
                                            alt="Layered translucent glass plates symbolizing the modular architecture of Project Elite"
                                            className="aspect-[16/10] w-full object-cover"
                                        />
                                    </div>
                                </div>

                                <div className="mt-10 grid gap-4 border-t border-white/10 pt-8 sm:grid-cols-2 lg:grid-cols-4">
                                    {(elite.modules || []).map((mod) => (
                                        <div key={mod.index} className="rounded-2xl border border-white/10 bg-white/[0.03] p-5">
                                            <span className="font-mono text-xs text-[#5a81ff]">{mod.index}</span>
                                            <h3 className="mt-2 text-base font-semibold text-white">{mod.title}</h3>
                                            <p className="mt-1.5 text-sm leading-relaxed text-[#9398a4]">{mod.description}</p>
                                        </div>
                                    ))}
                                </div>
                            </article>
                        </Reveal>
                    )}

                    {/* Parent Company Architecture */}
                    <Reveal className="mt-8 rounded-3xl border border-white/10 bg-white/[0.02] p-7 sm:p-10">
                        <div className="mx-auto max-w-sm rounded-xl border border-[#5a81ff]/45 bg-[#1a4bff]/15 px-5 py-4 text-center">
                            <span className="font-mono text-[0.65rem] tracking-[0.14em] text-[#b8c9ff] uppercase">
                                Parent Company
                            </span>
                            <div className="mt-1 text-lg font-bold text-white">{company.name}</div>
                        </div>

                        <div className="mx-auto h-7 w-px bg-white/20" aria-hidden="true" />

                        <div className="grid gap-4 md:grid-cols-3">
                            <div className="rounded-xl border border-white/10 bg-[#121418] p-5">
                                <span className="font-mono text-[0.65rem] tracking-[0.12em] text-[#9398a4] uppercase">
                                    Active &middot; This Site
                                </span>
                                <h3 className="mt-1.5 text-lg font-semibold text-white">Corporate Hub</h3>
                                <p className="mt-1.5 text-sm text-[#9398a4]">
                                    Our informative company website presenting who we are, our services, and ecosystem overview.
                                </p>
                            </div>
                            <div className="rounded-xl border border-[#5a81ff]/40 bg-[#121418] p-5">
                                <span className="font-mono text-[0.65rem] tracking-[0.12em] text-[#8ea8ff] uppercase">
                                    Flagship Project
                                </span>
                                <h3 className="mt-1.5 text-lg font-semibold text-white">Elite</h3>
                                <p className="mt-1.5 text-sm text-[#9398a4]">
                                    Dedicated multi-service platform initiative guided by Vnexova Technologies with an independent roadmap.
                                </p>
                            </div>
                            <div className="rounded-xl border border-white/10 bg-[#121418] p-5">
                                <span className="font-mono text-[0.65rem] tracking-[0.12em] text-[#9398a4] uppercase">
                                    Second Project
                                </span>
                                <h3 className="mt-1.5 text-lg font-semibold text-white">eline.ind</h3>
                                <p className="mt-1.5 text-sm text-[#9398a4]">
                                    Independent companion venture operating separately with its own dedicated platform and identity.
                                </p>
                            </div>
                        </div>
                    </Reveal>

                    <div className="mt-6 grid gap-6 md:grid-cols-2">
                        {ventures.map((venture) => (
                            <article
                                key={venture.slug}
                                id={venture.slug}
                                className="rounded-2xl border border-white/10 bg-[#121418] p-7"
                            >
                                <div className="flex items-center justify-between gap-4">
                                    <span className="font-mono text-[0.68rem] tracking-[0.12em] text-[#9398a4] uppercase">
                                        {venture.label}
                                    </span>
                                    <span className="rounded-full border border-white/20 px-2.5 py-0.5 font-mono text-[0.64rem] text-[#c9cbd1] uppercase">
                                        {venture.status}
                                    </span>
                                </div>
                                <h3 className="mt-4 text-xl font-semibold text-white">{venture.name}</h3>
                                <p className="mt-2 text-sm leading-relaxed text-[#9398a4]">{venture.summary}</p>
                            </article>
                        ))}
                    </div>
                </div>
            </section>
        </>
    );
}

export function ContactPage({ company, formState, routes }) {
    return (
        <>
            <SubPageHero
                eyebrow="Contact"
                title="Start a direct"
                italicWord="conversation."
                lead={`Reach out regarding ${company.name}, our services, partnerships, flagship project Elite, or companion venture eline.ind.`}
            />

            <section className="bg-[#f9f8f6] py-20 text-[#111216] sm:py-24">
                <div className="mx-auto grid max-w-[1480px] items-start gap-12 px-4 sm:px-6 lg:grid-cols-[0.92fr_1.08fr] lg:gap-14 lg:px-8">
                    <Reveal>
                        <p className="mb-3 font-mono text-xs tracking-[0.14em] text-[#555963] uppercase">Direct Channels</p>
                        <h2 className="text-[clamp(1.8rem,3.3vw,2.85rem)] font-semibold tracking-[-0.03em]">
                            Clear, human communication.
                        </h2>
                        <p className="mt-4 max-w-[44ch] text-base leading-relaxed text-[#555963]">
                            Every message submitted here is reviewed directly by our team. We aim to reply{' '}
                            {(company.response_window || 'Within 1 business day').toLowerCase()}.
                        </p>

                        <div className="mt-8 border-t border-black/15">
                            {company.email && (
                                <div className="border-b border-black/10 py-4">
                                    <span className="block font-mono text-[0.68rem] tracking-[0.14em] text-[#767b86] uppercase">
                                        Email
                                    </span>
                                    <a
                                        href={`mailto:${company.email}`}
                                        className="mt-1 inline-block text-base font-medium text-[#111216] hover:text-[#1a4bff]"
                                    >
                                        {company.email}
                                    </a>
                                </div>
                            )}
                            {company.phone && (
                                <div className="border-b border-black/10 py-4">
                                    <span className="block font-mono text-[0.68rem] tracking-[0.14em] text-[#767b86] uppercase">
                                        Phone
                                    </span>
                                    <a
                                        href={`tel:${company.phone.replace(/\s+/g, '')}`}
                                        className="mt-1 inline-block text-base font-medium text-[#111216] hover:text-[#1a4bff]"
                                    >
                                        {company.phone}
                                    </a>
                                </div>
                            )}
                            <div className="border-b border-black/10 py-4">
                                <span className="block font-mono text-[0.68rem] tracking-[0.14em] text-[#767b86] uppercase">
                                    Location
                                </span>
                                <span className="mt-1 block text-base font-medium text-[#111216]">{company.location}</span>
                            </div>
                            <div className="border-b border-black/10 py-4">
                                <span className="block font-mono text-[0.68rem] tracking-[0.14em] text-[#767b86] uppercase">
                                    Working Hours
                                </span>
                                <span className="mt-1 block text-base font-medium text-[#111216]">{company.hours}</span>
                            </div>
                        </div>
                    </Reveal>

                    <Reveal delay={0.08}>
                        <InquiryForm
                            company={company}
                            formState={formState}
                            routes={routes}
                            sourcePage="contact"
                            theme="light"
                        />
                    </Reveal>
                </div>
            </section>
        </>
    );
}

export function PrivacyPage({ company }) {
    return (
        <>
            <SubPageHero
                eyebrow="Legal"
                title="Privacy Policy"
                lead={`How ${company.name} collects, uses, and protects information submitted through this informative website.`}
            />

            <section className="bg-[#f9f8f6] py-20 text-[#111216]">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <div className="max-w-[70ch] space-y-8 text-base leading-relaxed text-[#555963]">
                        <div>
                            <h2 className="text-xl font-semibold text-[#111216]">Overview</h2>
                            <p className="mt-2">
                                This website is an informative corporate property operated by {company.name}. It does not create public user accounts, run advertising trackers, or sell visitor data to third parties.
                            </p>
                        </div>
                        <div>
                            <h2 className="text-xl font-semibold text-[#111216]">Information You Submit</h2>
                            <p className="mt-2">
                                When you voluntarily submit the inquiry form, we store the details you provide (name, email address, optional organization name, inquiry topic, and message) solely so our team can review and respond to your request.
                            </p>
                        </div>
                        <div>
                            <h2 className="text-xl font-semibold text-[#111216]">Separate Projects</h2>
                            <p className="mt-2">
                                Our flagship project <strong className="text-[#111216]">Elite</strong> and companion venture{' '}
                                <strong className="text-[#111216]">eline.ind</strong> operate on dedicated platforms separate from this informative company website.
                            </p>
                        </div>
                        <div>
                            <h2 className="text-xl font-semibold text-[#111216]">Contact Regarding Privacy</h2>
                            <p className="mt-2">
                                To request correction or deletion of an inquiry you submitted, please contact us at{' '}
                                <a href={`mailto:${company.email}`} className="font-medium text-[#1a4bff] underline">
                                    {company.email}
                                </a>
                                .
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </>
    );
}

export function TermsPage({ company }) {
    return (
        <>
            <SubPageHero
                eyebrow="Legal"
                title="Terms of Use"
                lead={`Straightforward terms for browsing and using the ${company.name} informative corporate website.`}
            />

            <section className="bg-[#f9f8f6] py-20 text-[#111216]">
                <div className="mx-auto max-w-[1480px] px-4 sm:px-6 lg:px-8">
                    <div className="max-w-[70ch] space-y-8 text-base leading-relaxed text-[#555963]">
                        <div>
                            <h2 className="text-xl font-semibold text-[#111216]">Informative Purpose</h2>
                            <p className="mt-2">
                                All content published on this website is provided for general informational purposes regarding {company.name}, what our company does, flagship project <strong className="text-[#111216]">Elite</strong>, and companion venture <strong className="text-[#111216]">eline.ind</strong>. Nothing here constitutes a binding service agreement unless formalized in writing.
                            </p>
                        </div>
                        <div>
                            <h2 className="text-xl font-semibold text-[#111216]">Acceptable Use</h2>
                            <ul className="mt-2 list-disc space-y-1.5 pl-5">
                                <li>Do not attempt to disrupt, overload, probe, or bypass security controls on this website.</li>
                                <li>Do not submit automated spam or misleading inquiries through the contact form.</li>
                                <li>Do not reproduce brand graphics or proprietary copy without permission.</li>
                            </ul>
                        </div>
                        <div>
                            <h2 className="text-xl font-semibold text-[#111216]">Updates &amp; Contact</h2>
                            <p className="mt-2">
                                Questions regarding these terms may be directed to{' '}
                                <a href={`mailto:${company.email}`} className="font-medium text-[#1a4bff] underline">
                                    {company.email}
                                </a>
                                .
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </>
    );
}
