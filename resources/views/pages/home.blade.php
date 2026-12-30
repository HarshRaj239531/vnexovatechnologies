@extends('layouts.site')

@section('title', $company['name'].' — Engineering Digital Foundations')
@section('meta_description', $company['subtagline'])

@section('content')
    {{-- Hero --}}
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero__backdrop" aria-hidden="true">
            <img
                src="{{ asset('assets/images/hero-monolith.jpg') }}"
                alt=""
                class="hero__visual"
                fetchpriority="high"
                decoding="async"
            >
            <div class="hero__scrim"></div>
            <div class="hero__grid"></div>
            <div class="hero__glow"></div>
        </div>

        <div class="container hero__container">
            <div class="hero__content">
                <span class="eyebrow-pill">
                    <span class="pulse-dot" aria-hidden="true"></span>
                    {{ $company['name'] }} &middot; Informative Corporate Hub
                </span>

                <h1 id="hero-title" class="display-title hero__title">
                    Engineering digital foundations built to <span class="editorial-italic">endure</span>.
                </h1>

                <p class="lead hero__lead">
                    {{ $company['subtagline'] }} Home to our corporate identity, engineering standards, and ecosystem ventures—including our separate companion project, <strong style="color: #fff; font-weight: 600;">eline.ind</strong>.
                </p>

                <div class="hero__actions">
                    <a href="#capabilities" class="btn btn--primary">
                        Explore Capabilities
                        <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <a href="#ventures" class="btn btn--ghost-light">
                        View eline.ind Venture
                    </a>
                </div>
            </div>
        </div>

        <div class="hero__rail">
            <div class="container hero__rail-grid">
                <a href="#about" class="hero__rail-item">
                    <span class="hero__rail-idx">01</span>
                    <span class="hero__rail-label">Company &amp; Philosophy</span>
                </a>
                <a href="#capabilities" class="hero__rail-item">
                    <span class="hero__rail-idx">02</span>
                    <span class="hero__rail-label">Core Capabilities</span>
                </a>
                <a href="#ventures" class="hero__rail-item">
                    <span class="hero__rail-idx">03</span>
                    <span class="hero__rail-label">Ecosystem &amp; eline.ind</span>
                </a>
                <a href="#contact" class="hero__rail-item">
                    <span class="hero__rail-idx">04</span>
                    <span class="hero__rail-label">Direct Inquiries</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Who We Are --}}
    <section id="about" class="section section--paper" aria-labelledby="about-heading">
        <div class="container">
            <div class="about-split">
                <div data-reveal>
                    <p class="eyebrow">01 / Who We Are</p>
                    <h2 id="about-heading" class="manifesto-copy">
                        Quiet engineering discipline for organizations that value <span class="editorial-italic">clarity</span> over hype.
                    </h2>
                    <p class="about-body">
                        {{ $company['name'] }} is the parent company behind our technology practice and independent digital ventures. This website serves purely as our informative corporate home—documenting who we are, how we design and build dependable PHP/Laravel software, and how our ecosystem stays thoughtfully separated across projects like <strong>eline.ind</strong>.
                    </p>
                    <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: center;">
                        <a href="{{ route('about') }}" class="text-link">
                            Read our full story
                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('ventures') }}" class="text-link">
                            Explore ecosystem structure
                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <figure class="media-frame" style="margin: 0;" data-reveal>
                    <img
                        src="{{ asset('assets/images/studio-craft.jpg') }}"
                        alt="Minimalist optical glass prism resting on warm stone ceramic and brushed titanium"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="media-caption">
                        <span>Precision &middot; Simplicity &middot; Longevity</span>
                        <span>{{ $company['short_name'] }}</span>
                    </figcaption>
                </figure>
            </div>

            <div class="pillars-strip" data-reveal>
                @foreach ($company['pillars'] as $pillar)
                    <article class="pillar-item">
                        <span class="pillar-item__idx">{{ $pillar['index'] }}</span>
                        <h3 class="pillar-item__title">{{ $pillar['title'] }}</h3>
                        <p class="pillar-item__text">{{ $pillar['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Core Capabilities --}}
    <section id="capabilities" class="section section--paper-alt" aria-labelledby="capabilities-heading">
        <div class="container">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow">02 / Capabilities</p>
                    <h2 id="capabilities-heading" class="section-title">
                        End-to-end engineering, designed for <span class="editorial-italic">real</span> operations.
                    </h2>
                </div>
                <p class="section-header__desc">
                    From clean informative company websites to structured backend APIs and long-term technical stewardship, every engagement emphasizes readability, security, and maintainability.
                </p>
            </div>

            <div class="cap-grid" data-reveal>
                @foreach ($company['capabilities'] as $capability)
                    <article class="cap-card">
                        <div class="cap-card__top">
                            <span class="cap-card__icon">
                                @include('partials.icon', ['name' => $capability['icon']])
                            </span>
                            <span class="cap-card__idx">{{ $capability['index'] }}</span>
                        </div>
                        <h3 class="cap-card__title">{{ $capability['title'] }}</h3>
                        <p class="cap-card__summary">{{ $capability['summary'] }}</p>
                        <ul class="cap-card__list">
                            @foreach ($capability['deliverables'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>

            <div style="margin-top: 2.25rem; display: flex; justify-content: flex-end;" data-reveal>
                <a href="{{ route('services') }}" class="btn btn--ghost-dark">
                    View Detailed Capabilities
                    <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Ventures & eline.ind Spotlight --}}
    <section id="ventures" class="section section--dark" aria-labelledby="ventures-heading">
        <div class="container">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow eyebrow--dark">03 / Ecosystem &amp; Ventures</p>
                    <h2 id="ventures-heading" class="section-title" style="color: #fff;">
                        One parent company. <span class="editorial-italic">Distinct</span> platforms.
                    </h2>
                </div>
                <p class="section-header__desc">
                    This site represents {{ $company['name'] }} as an informative corporate hub. Operational projects and dedicated products live in separate environments so each stays focused and uncluttered.
                </p>
            </div>

            @php
                $featuredVenture = collect($company['ventures'])->firstWhere('featured', true);
                $secondaryVentures = collect($company['ventures'])->where('featured', false)->values();
            @endphp

            @if ($featuredVenture)
                <article class="venture-featured" id="eline-ind" data-reveal>
                    <div class="venture-featured__body">
                        <span class="venture-badge">{{ $featuredVenture['label'] }}</span>
                        <h3 class="venture-featured__name">{{ $featuredVenture['name'] }}</h3>
                        <p class="venture-featured__summary">{{ $featuredVenture['summary'] }}</p>
                        <p class="venture-featured__note">{{ $featuredVenture['details'] }}</p>

                        <ul class="venture-highlights">
                            @foreach ($featuredVenture['highlights'] as $highlight)
                                <li>
                                    <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M3.2 8.2L6.5 11.5L12.8 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>{{ $highlight }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
                            @if (! empty($featuredVenture['url']))
                                <a href="{{ $featuredVenture['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn--primary">
                                    Visit {{ $featuredVenture['name'] }}
                                    <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H6M11.5 4.5V10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            @else
                                <a href="{{ route('ventures') }}" class="btn btn--light">
                                    Explore Ecosystem Details
                                    <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            @endif
                            <a href="{{ route('contact', ['topic' => 'eline']) }}" class="btn btn--ghost-light">
                                Ask About eline.ind
                            </a>
                        </div>
                    </div>

                    <div class="venture-featured__media">
                        <img
                            src="{{ asset('assets/images/venture-eline.jpg') }}"
                            alt="Layered translucent dark glass plates representing the independent eline.ind platform architecture"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </article>
            @endif

            <div class="venture-secondary-grid" data-reveal>
                @foreach ($secondaryVentures as $venture)
                    <article class="venture-card">
                        <div class="venture-card__meta">
                            <span class="venture-card__label">{{ $venture['label'] }}</span>
                            <span class="status-chip {{ $venture['status'] === 'Live Hub' ? 'status-chip--live' : '' }}">{{ $venture['status'] }}</span>
                        </div>
                        <h3 class="venture-card__title">{{ $venture['name'] }}</h3>
                        <p class="venture-card__text">{{ $venture['summary'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Engineering Process --}}
    <section id="process" class="section section--paper" aria-labelledby="process-heading">
        <div class="container">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow">04 / How We Work</p>
                    <h2 id="process-heading" class="section-title">
                        A calm, structured path from <span class="editorial-italic">idea</span> to launch.
                    </h2>
                </div>
                <p class="section-header__desc">
                    Predictable delivery starts with clear scope and disciplined architecture. Every stage leaves behind tangible decisions and readable documentation.
                </p>
            </div>

            <div class="process-list" data-reveal>
                @foreach ($company['process'] as $step)
                    <article class="process-row">
                        <span class="process-row__step">{{ $step['step'] }}</span>
                        <h3 class="process-row__title">{{ $step['title'] }}</h3>
                        <p class="process-row__summary">{{ $step['summary'] }}</p>
                        <div class="process-row__outputs">
                            @foreach ($step['outputs'] as $output)
                                <span class="output-chip">{{ $output }}</span>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Standards & Technology Foundation --}}
    <section id="standards" class="section section--paper-alt" aria-labelledby="standards-heading">
        <div class="container">
            <div class="section-header section-header--narrow" data-reveal>
                <div>
                    <p class="eyebrow">05 / Engineering Standards</p>
                    <h2 id="standards-heading" class="section-title">
                        Foundations you can trust without chasing every <span class="editorial-italic">trend</span>.
                    </h2>
                </div>
            </div>

            <div class="standards-grid" data-reveal>
                @foreach ($company['standards'] as $standard)
                    <article class="standard-card">
                        <h3 class="standard-card__title">{{ $standard['title'] }}</h3>
                        <p class="standard-card__desc">{{ $standard['description'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="stack-table" data-reveal>
                @foreach ($company['stack'] as $group)
                    <div>
                        <div class="stack-col__cat">{{ $group['category'] }}</div>
                        <div class="stack-col__items">{{ $group['items'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="section section--paper" aria-labelledby="faq-heading">
        <div class="container">
            <div class="faq-layout">
                <div data-reveal>
                    <p class="eyebrow">06 / Questions</p>
                    <h2 id="faq-heading" class="section-title">
                        Clear answers upfront.
                    </h2>
                    <p class="section-header__desc" style="margin-top: 1.1rem; max-width: 38ch;">
                        Key details about {{ $company['name'] }}, how this informative website fits alongside <strong>eline.ind</strong>, and how to connect with us.
                    </p>
                </div>

                <div class="faq-list" data-reveal>
                    @foreach ($company['faqs'] as $index => $faq)
                        <details class="faq-item" data-faq-item @if ($index === 0) open @endif>
                            <summary>
                                <span>{{ $faq['question'] }}</span>
                                <span class="faq-item__icon" aria-hidden="true"></span>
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

    {{-- Contact / Inquiry Section --}}
    <section id="contact" class="section section--dark" aria-labelledby="contact-heading">
        <div class="container">
            <div class="contact-grid">
                <div data-reveal>
                    <p class="eyebrow eyebrow--dark">07 / Start a Conversation</p>
                    <h2 id="contact-heading" class="section-title" style="color: #fff;">
                        Let's talk about what you're <span class="editorial-italic">building</span>.
                    </h2>
                    <p class="section-header__desc" style="margin-top: 1.15rem; max-width: 44ch;">
                        Whether you have a general question about {{ $company['name'] }}, want to discuss a new web platform, or want to connect regarding our companion project <strong>eline.ind</strong>, send a note below.
                    </p>

                    <div class="contact-meta">
                        @if (! empty($company['email']))
                            <div class="contact-meta__row">
                                <span class="contact-meta__label">Email</span>
                                <a href="mailto:{{ $company['email'] }}" class="contact-meta__value">{{ $company['email'] }}</a>
                            </div>
                        @endif
                        @if (! empty($company['phone']))
                            <div class="contact-meta__row">
                                <span class="contact-meta__label">Phone</span>
                                <a href="tel:{{ preg_replace('/\s+/', '', $company['phone']) }}" class="contact-meta__value">{{ $company['phone'] }}</a>
                            </div>
                        @endif
                        <div class="contact-meta__row">
                            <span class="contact-meta__label">Location</span>
                            <span class="contact-meta__value">{{ $company['location'] }}</span>
                        </div>
                        <div class="contact-meta__row">
                            <span class="contact-meta__label">Working Hours</span>
                            <span class="contact-meta__value">{{ $company['hours'] }}</span>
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
