@extends('layouts.site')

@section('title', $company['name'].' — Technology Company & Project Elite Overview')
@section('meta_description', $company['subtagline'])

@section('content')
    {{-- SPLIT ARCHITECTURAL HERO --}}
    <section class="hero" aria-labelledby="hero-title" data-hero-section>
        <div class="hero__grid-bg" aria-hidden="true"></div>
        <div class="hero__glow" aria-hidden="true"></div>

        <div class="container hero__main">
            <div class="hero__split">
                <div>
                    <span class="eyebrow-pill hero-anim hero-anim--1">
                        <span class="eyebrow-pill__dot" aria-hidden="true"></span>
                        {{ $company['name'] }} &middot; Corporate &amp; Ventures Hub
                    </span>

                    <h1 id="hero-title" class="hero__title hero-anim hero-anim--2">
                        Building modern technology platforms that move ideas <span class="editorial-italic" style="color: #fff;">forward</span>.
                    </h1>

                    <p class="hero__lead hero-anim hero-anim--3">
                        {{ $company['subtagline'] }} Explore what we do across digital services, our flagship project <strong style="color: #fff; font-weight: 600;">Elite</strong>, and our companion venture <strong style="color: #fff; font-weight: 600;">eline.ind</strong>.
                    </p>

                    <div class="hero__actions hero-anim hero-anim--4">
                        <a href="#capabilities" class="btn btn--primary">
                            Explore What We Do
                            <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="#elite" class="btn btn--ghost-light">
                            Discover Project Elite
                        </a>
                    </div>

                    <div class="hero__meta-strip">
                        <div>
                            <span class="hero__meta-label">Corporate Hub</span>
                            <span class="hero__meta-value">{{ $company['name'] }}</span>
                        </div>
                        <div class="hero__meta-divider" aria-hidden="true"></div>
                        <div>
                            <span class="hero__meta-label">Flagship Project</span>
                            <span class="hero__meta-value">Project Elite</span>
                        </div>
                        <div class="hero__meta-divider" aria-hidden="true"></div>
                        <div>
                            <span class="hero__meta-label">Companion Venture</span>
                            <span class="hero__meta-value">eline.ind</span>
                        </div>
                    </div>
                </div>

                <div class="hero-frame-wrap hero-anim hero-anim--5">
                    <div class="hero-frame" data-hero-tilt>
                        <div class="hero-frame__sheen" aria-hidden="true"></div>
                        <div class="hero-frame__media">
                            <img
                                src="{{ asset('assets/images/hero-monolith.jpg') }}"
                                alt="Architectural smoked-glass monoliths representing Vnexova Technologies digital platforms"
                                fetchpriority="high"
                                decoding="async"
                            >
                            <div class="hero-frame__scrim" aria-hidden="true"></div>
                            <div class="hero-frame__overlay">
                                <div>
                                    <span class="hero-frame__kicker">Multi-Service Ecosystem</span>
                                    <div class="hero-frame__caption">Platforms Built for Longevity</div>
                                </div>
                                <a href="{{ route('ventures') }}" class="hero-frame__btn" aria-label="Explore Projects and Ecosystem">
                                    <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H6M11.5 4.5V10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="hero-frame__bar">
                            <a href="#about">
                                <span>Company</span>
                                <span>Vnexova</span>
                            </a>
                            <a href="#elite">
                                <span style="color: #8ea8ff;">Flagship</span>
                                <span style="color: #fff;">Elite</span>
                            </a>
                            <a href="#eline-ind">
                                <span>Venture</span>
                                <span>eline.ind</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero__rail">
            <div class="container hero__rail-grid">
                @foreach ([
                    ['label' => 'Who We Are', 'sub' => 'Company Overview', 'href' => '#about'],
                    ['label' => 'What We Do', 'sub' => 'Six Disciplines', 'href' => '#capabilities'],
                    ['label' => 'Project Elite', 'sub' => 'Flagship Initiative', 'href' => '#elite'],
                    ['label' => 'Direct Inquiries', 'sub' => 'Reach Our Team', 'href' => '#contact'],
                ] as $rail)
                    <a href="{{ $rail['href'] }}" class="hero__rail-item">
                        <span class="hero__rail-left">
                            <span class="hero__rail-dot" aria-hidden="true"></span>
                            <span>
                                <span class="hero__rail-title">{{ $rail['label'] }}</span>
                                <span class="hero__rail-sub">{{ $rail['sub'] }}</span>
                            </span>
                        </span>
                        <svg class="hero__rail-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- WHO WE ARE --}}
    <section id="about" class="section section--alabaster" aria-labelledby="about-heading">
        <div class="container">
            <div class="about-split">
                <div data-reveal>
                    <p class="eyebrow">Who We Are</p>
                    <h2 id="about-heading" class="manifesto-copy">
                        One company focused on <span class="editorial-italic">clarity</span>, multi-service capability, and lasting digital platforms.
                    </h2>
                    <p class="about-body">
                        {{ $company['name'] }} is the parent company behind our technology services and independent digital initiatives. This website serves strictly as our informative corporate hub—giving clients, partners, and visitors a clear picture of what we do, how we operate, and the vision behind projects like <strong style="color: var(--ink);">Elite</strong> and <strong style="color: var(--ink);">eline.ind</strong>.
                    </p>

                    <div class="about-callout">
                        <strong style="color: var(--ink);">Focused separation:</strong> Corporate clarity on this site, while <strong>Project Elite</strong> and <strong>eline.ind</strong> evolve in dedicated product environments.
                    </div>

                    <div style="margin-top: 2rem; display: flex; flex-wrap: wrap; gap: 1.75rem;">
                        <a href="{{ route('about') }}" class="text-link">
                            Read our full story
                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('ventures') }}" class="text-link">
                            View projects &amp; ecosystem
                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <figure class="media-frame" data-reveal>
                    <img
                        src="{{ asset('assets/images/studio-craft.jpg') }}"
                        alt="Minimalist optical glass prism resting on warm stone ceramic and brushed titanium"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="media-caption">
                        <span>Clarity &middot; Strategy &middot; Longevity</span>
                        <span>{{ $company['short_name'] }}</span>
                    </figcaption>
                </figure>
            </div>

            @php $pillarIcons = ['layers', 'compass', 'cube', 'shield']; @endphp
            <div class="pillars-strip" data-reveal>
                @foreach ($company['pillars'] as $idx => $pillar)
                    <article class="pillar-item">
                        <span class="pillar-item__icon">
                            @include('partials.icon', ['name' => $pillarIcons[$idx % count($pillarIcons)]])
                        </span>
                        <h3>{{ $pillar['title'] }}</h3>
                        <p>{{ $pillar['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- INTERACTIVE CAPABILITIES EXPLORER --}}
    <section id="capabilities" class="section section--stone" aria-labelledby="capabilities-heading">
        <div class="container">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow">What We Do</p>
                    <h2 id="capabilities-heading" class="section-title">
                        Versatile capabilities built for <span class="editorial-italic">real</span> business growth.
                    </h2>
                </div>
                <p class="section-desc">
                    Select a discipline below to inspect deliverables and ideal applications. Every engagement is structured around dependable outcomes, clean architecture, and long-term maintainability.
                </p>
            </div>

            <div class="cap-explorer" data-reveal>
                <div class="cap-list" role="tablist" aria-label="Core disciplines">
                    @foreach ($company['capabilities'] as $idx => $cap)
                        <button
                            type="button"
                            role="tab"
                            class="cap-btn {{ $idx === 0 ? 'is-active' : '' }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            data-cap-btn
                            data-cap-key="{{ $cap['slug'] }}"
                        >
                            <span class="cap-btn__left">
                                <span class="cap-btn__icon">
                                    @include('partials.icon', ['name' => $cap['icon']])
                                </span>
                                <span class="cap-btn__title">{{ $cap['title'] }}</span>
                            </span>
                            <svg class="cap-btn__arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    @endforeach
                </div>

                <div>
                    @foreach ($company['capabilities'] as $idx => $cap)
                        <article
                            class="cap-panel"
                            role="tabpanel"
                            data-cap-panel
                            data-cap-key="{{ $cap['slug'] }}"
                            @if ($idx !== 0) hidden @endif
                        >
                            <div class="cap-panel__top">
                                <span class="cap-panel__tag">Core Discipline</span>
                                <span class="cap-panel__icon">
                                    @include('partials.icon', ['name' => $cap['icon']])
                                </span>
                            </div>

                            <h3 class="cap-panel__title">{{ $cap['title'] }}</h3>
                            <p class="cap-panel__summary">{{ $cap['summary'] }}</p>

                            <div class="cap-panel__deliverables">
                                <h4>Key Deliverables</h4>
                                <ul class="check-grid">
                                    @foreach ($cap['deliverables'] as $item)
                                        <li>
                                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                <path d="M3.2 8.2L6.5 11.5L12.8 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="cap-panel__fit">
                                <strong>Best fit:</strong> {{ $cap['ideal_for'] }}
                            </div>

                            <div class="cap-panel__footer">
                                <a href="{{ route('services') }}" class="text-link">
                                    View all services in detail
                                    <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                                <a href="{{ route('contact', ['topic' => 'project']) }}" class="btn btn--dark btn--sm">
                                    Discuss this capability
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- PROJECT ELITE & ECOSYSTEM --}}
    <section id="elite" class="section section--dark" aria-labelledby="elite-heading">
        <div class="container">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow eyebrow--dark">Projects &amp; Ecosystem</p>
                    <h2 id="elite-heading" class="section-title" style="color: #fff;">
                        Flagship project <span class="editorial-italic">Elite</span> &amp; our broader ecosystem.
                    </h2>
                </div>
                <p class="section-desc">
                    This site provides a clear, informative overview of what {{ $company['name'] }} builds. Operational platforms—including <strong style="color: var(--ink-light);">Elite</strong> and companion venture <strong style="color: var(--ink-light);">eline.ind</strong>—live in dedicated spaces so every initiative stays focused.
                </p>
            </div>

            @php
                $elite = $company['elite_project'] ?? null;
                $ventures = $company['ventures'] ?? [];
            @endphp

            @if ($elite)
                <article class="elite-card" data-reveal>
                    <div class="elite-card__grid">
                        <div>
                            <span class="elite-badge">{{ $elite['label'] }}</span>
                            <h3 class="elite-card__title">{{ $elite['name'] }}</h3>
                            <p class="elite-card__summary">{{ $elite['summary'] }}</p>
                            <p class="elite-card__note">{{ $elite['details'] }}</p>

                            <ul class="elite-highlights">
                                @foreach ($elite['highlights'] as $highlight)
                                    <li>
                                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M3.2 8.2L6.5 11.5L12.8 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>{{ $highlight }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
                                @if (! empty($elite['url']))
                                    <a href="{{ $elite['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn--primary">
                                        Visit {{ $elite['name'] }}
                                        <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M4.5 11.5L11.5 4.5M11.5 4.5H6M11.5 4.5V10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                @else
                                    <a href="{{ route('ventures') }}" class="btn btn--light">
                                        Explore Full Project Overview
                                        <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                @endif
                                <a href="{{ route('contact', ['topic' => 'elite']) }}" class="btn btn--ghost-light">
                                    Ask About Project Elite
                                </a>
                            </div>
                        </div>

                        <div class="elite-media">
                            <img
                                src="{{ asset('assets/images/venture-eline.jpg') }}"
                                alt="Layered translucent dark glass plates representing the modular architecture of Project Elite"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    </div>

                    <div class="elite-tabs-wrap">
                        <div class="elite-tabs" role="tablist" aria-label="Project Elite pillars">
                            @foreach ($elite['modules'] as $idx => $mod)
                                <button
                                    type="button"
                                    role="tab"
                                    class="elite-tab {{ $idx === 0 ? 'is-active' : '' }}"
                                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                    data-elite-tab
                                    data-elite-key="mod-{{ $idx }}"
                                >
                                    {{ $mod['title'] }}
                                </button>
                            @endforeach
                        </div>

                        @foreach ($elite['modules'] as $idx => $mod)
                            <div
                                class="elite-tab-panel"
                                role="tabpanel"
                                data-elite-panel
                                data-elite-key="mod-{{ $idx }}"
                                @if ($idx !== 0) hidden @endif
                            >
                                <strong style="color: #fff;">{{ $mod['title'] }}:</strong> {{ $mod['description'] }}
                            </div>
                        @endforeach
                    </div>
                </article>
            @endif

            <div class="venture-grid" id="ventures" data-reveal>
                @foreach ($ventures as $venture)
                    <article class="venture-card" id="{{ $venture['slug'] }}">
                        <div class="venture-card__top">
                            <span class="venture-card__label">{{ $venture['label'] }}</span>
                            <span class="status-chip {{ $venture['status'] === 'Live Hub' ? 'status-chip--live' : '' }}">
                                {{ $venture['status'] }}
                            </span>
                        </div>
                        <h3>{{ $venture['name'] }}</h3>
                        <p>{{ $venture['summary'] }}</p>

                        @if (! empty($venture['highlights']))
                            <ul class="venture-card__list">
                                @foreach ($venture['highlights'] as $item)
                                    <li>
                                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M3.2 8.2L6.5 11.5L12.8 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- HOW WE WORK — REDESIGNED INTERACTIVE DELIVERY FRAMEWORK --}}
    <section id="process" class="section section--alabaster" aria-labelledby="process-heading">
        <div class="container">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow">How We Work</p>
                    <h2 id="process-heading" class="section-title">
                        A calm, structured path from <span class="editorial-italic">idea</span> to launch.
                    </h2>
                </div>
                <p class="section-desc">
                    Predictable delivery begins with clear priorities and disciplined planning. Explore each phase of our delivery lifecycle below.
                </p>
            </div>

            @php $processIcons = ['compass', 'layers', 'shield', 'rocket']; @endphp

            <div class="process-track" aria-hidden="true" data-reveal>
                @foreach ($company['process'] as $idx => $step)
                    <div class="process-track__bar {{ $idx === 0 ? 'is-active' : '' }}" data-process-track></div>
                @endforeach
            </div>

            <div class="process-cards" data-reveal>
                @foreach ($company['process'] as $idx => $step)
                    <button
                        type="button"
                        class="process-card {{ $idx === 0 ? 'is-active' : '' }}"
                        aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                        data-process-btn
                        data-process-key="step-{{ $idx }}"
                    >
                        <div>
                            <div class="process-card__top">
                                <span class="process-card__icon">
                                    @include('partials.icon', ['name' => $processIcons[$idx % count($processIcons)]])
                                </span>
                                <span class="process-card__dot" aria-hidden="true"></span>
                            </div>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['summary'] }}</p>
                        </div>

                        <div class="process-card__tags">
                            @foreach ($step['outputs'] as $output)
                                <span class="process-chip">{{ $output }}</span>
                            @endforeach
                        </div>
                    </button>
                @endforeach
            </div>

            @foreach ($company['process'] as $idx => $step)
                <div
                    class="process-banner"
                    data-process-banner
                    data-process-key="step-{{ $idx }}"
                    @if ($idx !== 0) hidden @endif
                >
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; font-size: 0.92rem;">
                        <span class="process-banner__pill">Active Phase</span>
                        <strong>{{ $step['title'] }}</strong>
                        <span style="color: var(--ink-muted);">&mdash; {{ $step['summary'] }}</span>
                    </div>
                    <a href="{{ route('contact', ['topic' => 'project']) }}" class="text-link" style="color: var(--sapphire); border-bottom-color: transparent;">
                        Start at discovery
                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- OUR STANDARDS — REDESIGNED STICKY SPLIT & CORE DOMAINS --}}
    <section id="standards" class="section section--stone" aria-labelledby="standards-heading">
        <div class="container">
            <div class="standards-split">
                <div class="standards-sticky" data-reveal>
                    <p class="eyebrow">Our Standards</p>
                    <h2 id="standards-heading" class="section-title">
                        Foundations you can rely on without chasing every <span class="editorial-italic">trend</span>.
                    </h2>
                    <p class="section-desc" style="margin-top: 1rem; max-width: 44ch;">
                        Every platform and corporate initiative we build is held to practical, enduring engineering standards—prioritizing security, speed, and readable structure.
                    </p>

                    <div class="domains-box">
                        <span class="domains-box__kicker">Core Domains</span>
                        <div class="domains-list">
                            @foreach ($company['stack'] as $group)
                                <div class="domains-item">
                                    <div class="domains-item__cat">{{ $group['category'] }}</div>
                                    <div class="domains-pills">
                                        @foreach (explode(' · ', $group['items']) as $pill)
                                            <span class="domain-pill">{{ $pill }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                @php $standardIcons = ['check-circle', 'lock', 'gauge', 'handshake']; @endphp

                <div>
                    <div class="standards-grid" data-reveal>
                        @foreach ($company['standards'] as $idx => $std)
                            <article class="standard-card">
                                <div>
                                    <div class="standard-card__top">
                                        <span class="standard-card__icon">
                                            @include('partials.icon', ['name' => $standardIcons[$idx % count($standardIcons)]])
                                        </span>
                                        <span class="standard-card__tag">{{ $std['tag'] ?? 'Standard' }}</span>
                                    </div>
                                    <h3>{{ $std['title'] }}</h3>
                                    <p>{{ $std['description'] }}</p>
                                </div>
                                <div class="standard-card__rule" aria-hidden="true"></div>
                            </article>
                        @endforeach
                    </div>

                    <div class="commitment-bar" data-reveal>
                        <div style="font-size: 0.92rem; color: var(--ink-soft);">
                            <strong style="color: var(--ink);">Consistent execution across every initiative:</strong> Corporate Hub, Project Elite, and eline.ind.
                        </div>
                        <a href="{{ route('about') }}" class="text-link">
                            Read our principles
                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="section section--alabaster" aria-labelledby="faq-heading">
        <div class="container">
            <div class="faq-layout">
                <div data-reveal>
                    <p class="eyebrow">Questions</p>
                    <h2 id="faq-heading" class="section-title">Clear answers upfront.</h2>
                    <p class="section-desc" style="margin-top: 1rem; max-width: 38ch;">
                        Key details about {{ $company['name'] }}, what our company does, and how <strong style="color: var(--ink);">Elite</strong> and <strong style="color: var(--ink);">eline.ind</strong> fit into our ecosystem.
                    </p>

                    <div class="faq-cta-card">
                        <div style="font-size: 0.94rem; font-weight: 600; color: var(--ink);">Need something more specific?</div>
                        <p style="margin: 0.35rem 0 1rem; font-size: 0.86rem; color: var(--ink-muted);">
                            Reach out directly and expect a reply {{ strtolower($company['response_window']) }}.
                        </p>
                        <a href="#contact" class="text-link">
                            Send a direct inquiry
                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="faq-list" data-reveal>
                    @foreach ($company['faqs'] as $index => $faq)
                        <details class="faq-item" data-faq-item @if ($index === 0) open @endif>
                            <summary>
                                <span>{{ $faq['question'] }}</span>
                                <span class="faq-item__icon" aria-hidden="true">
                                    <svg viewBox="0 0 16 16" fill="none">
                                        <path d="M8 3.2V12.8M3.2 8H12.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                    </svg>
                                </span>
                            </summary>
                            <div class="faq-item__body">
                                <p>{{ $faq['answer'] }}</p>
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- CONTACT --}}
    <section id="contact" class="section section--dark" aria-labelledby="contact-heading">
        <div class="container">
            <div class="contact-grid">
                <div data-reveal>
                    <p class="eyebrow eyebrow--dark">Start a Conversation</p>
                    <h2 id="contact-heading" class="section-title" style="color: #fff;">
                        Let's talk about what you're <span class="editorial-italic">building</span>.
                    </h2>
                    <p class="section-desc" style="margin-top: 1rem; max-width: 44ch;">
                        Have a question about {{ $company['name'] }}, our services, flagship project <strong style="color: var(--ink-light);">Elite</strong>, or companion venture <strong style="color: var(--ink-light);">eline.ind</strong>? Send us a direct note.
                    </p>

                    <div class="contact-meta">
                        @if (! empty($company['email']))
                            <div class="contact-row">
                                <span class="contact-row__icon">@include('partials.icon', ['name' => 'mail'])</span>
                                <div>
                                    <span class="contact-meta__label">Email</span>
                                    <a href="mailto:{{ $company['email'] }}" class="contact-meta__value">{{ $company['email'] }}</a>
                                </div>
                            </div>
                        @endif
                        @if (! empty($company['phone']))
                            <div class="contact-row">
                                <span class="contact-row__icon">@include('partials.icon', ['name' => 'terminal'])</span>
                                <div>
                                    <span class="contact-meta__label">Phone</span>
                                    <a href="tel:{{ preg_replace('/\s+/', '', $company['phone']) }}" class="contact-meta__value">{{ $company['phone'] }}</a>
                                </div>
                            </div>
                        @endif
                        <div class="contact-row">
                            <span class="contact-row__icon">@include('partials.icon', ['name' => 'map-pin'])</span>
                            <div>
                                <span class="contact-meta__label">Location</span>
                                <span class="contact-meta__value">{{ $company['location'] }}</span>
                            </div>
                        </div>
                        <div class="contact-row">
                            <span class="contact-row__icon">@include('partials.icon', ['name' => 'clock'])</span>
                            <div>
                                <span class="contact-meta__label">Working Hours</span>
                                <span class="contact-meta__value">{{ $company['hours'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-reveal>
                    @include('partials.inquiry-form', [
                        'company' => $company,
                        'sourcePage' => 'home',
                        'theme' => 'dark',
                    ])
                </div>
            </div>
        </div>
    </section>
@endsection
