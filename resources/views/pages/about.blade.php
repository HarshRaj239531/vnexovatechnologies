@extends('layouts.site')

@section('title', 'About — '.$company['name'])
@section('meta_description', 'Learn about '.$company['name'].', our multi-service vision, core values, flagship project Elite, and companion venture eline.ind.')

@section('content')
    <section class="page-hero">
        <div class="hero__grid-bg" aria-hidden="true"></div>
        <div class="hero__glow" aria-hidden="true"></div>
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">About {{ $company['short_name'] }}</p>
                <h1 class="page-title">
                    Thoughtful technology, built with <span class="editorial-italic" style="color: #fff;">clarity.</span>
                </h1>
                <p class="page-hero__lead">
                    {{ $company['name'] }} is a multi-service technology company designing dependable digital products, scalable platforms, and focused independent ventures.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--alabaster">
        <div class="container">
            <div class="about-split">
                <div data-reveal>
                    <p class="eyebrow">Our Direction</p>
                    <h2 class="manifesto-copy">Company clarity on the front. Focused initiatives underneath.</h2>
                    <p class="about-body">
                        Rather than crowding one website with unrelated dashboards and cluttered menus, {{ $company['name'] }} keeps this corporate website strictly informative—clearly presenting what our company does, our capabilities, our guiding standards, and how to connect with us.
                    </p>
                    <p class="about-body">
                        Our flagship project <strong style="color: var(--ink);">Elite</strong> and companion venture <strong style="color: var(--ink);">eline.ind</strong> each hold their own focused scope and dedicated roadmap, allowing every initiative to evolve cleanly while representing Vnexova’s commitment to quality.
                    </p>

                    <div class="about-callout">
                        <strong style="color: var(--ink);">Built for longevity:</strong> Clear roles across corporate communication, flagship platforms, and independent ventures prevent clutter as the organization grows.
                    </div>
                </div>

                <figure class="media-frame" data-reveal>
                    <img
                        src="{{ asset('assets/images/studio-craft.jpg') }}"
                        alt="Calm architectural glass prism, matte ceramic block, and anodized titanium cylinder"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="media-caption">
                        <span>{{ $company['name'] }}</span>
                        <span>Company Philosophy</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section class="section section--dark">
        <div class="container">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow eyebrow--dark">How Our Organization Is Structured</p>
                    <h2 class="section-title" style="color: #fff;">
                        Three clear roles, zero <span class="editorial-italic">overlap.</span>
                    </h2>
                </div>
                <p class="section-desc">
                    Each part of {{ $company['name'] }} has a distinct purpose so visitors, clients, and venture stakeholders always know where they are.
                </p>
            </div>

            <div class="ecosystem-trio" data-reveal>
                <article class="ecosystem-trio__card">
                    <span class="venture-card__label">Corporate Hub</span>
                    <h3 style="margin: 0.75rem 0 0; font-size: 1.25rem; color: #fff;">{{ $company['name'] }}</h3>
                    <p style="margin: 0.55rem 0 0; font-size: 0.9rem; color: var(--ink-light-muted);">
                        Our informative company website presenting services, standards, direction, and direct contact channels.
                    </p>
                </article>
                <article class="ecosystem-trio__card" style="border-color: rgba(90, 129, 255, 0.45);">
                    <span class="venture-card__label" style="color: #8ea8ff;">Flagship Project</span>
                    <h3 style="margin: 0.75rem 0 0; font-size: 1.25rem; color: #fff;">Project Elite</h3>
                    <p style="margin: 0.55rem 0 0; font-size: 0.9rem; color: var(--ink-light-muted);">
                        Our flagship multi-service digital platform initiative—introduced informatively here while operated on its own dedicated platform.
                    </p>
                </article>
                <article class="ecosystem-trio__card">
                    <span class="venture-card__label">Companion Venture</span>
                    <h3 style="margin: 0.75rem 0 0; font-size: 1.25rem; color: #fff;">eline.ind</h3>
                    <p style="margin: 0.55rem 0 0; font-size: 0.9rem; color: var(--ink-light-muted);">
                        Our independent second project operating under its own scope, domain identity, and development lifecycle.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--stone">
        <div class="container">
            <div style="max-width: 700px; margin-bottom: 2.5rem;" data-reveal>
                <p class="eyebrow">Guiding Principles</p>
                <h2 class="section-title">What shapes every decision we make.</h2>
            </div>

            @php $valIcons = ['compass', 'layers', 'cube', 'handshake']; @endphp

            <div class="values-grid" data-reveal>
                @foreach ($company['values'] as $idx => $value)
                    <article class="value-card">
                        <div class="standard-card__top">
                            <span class="standard-card__icon">
                                @include('partials.icon', ['name' => $valIcons[$idx % count($valIcons)]])
                            </span>
                            <span class="standard-card__tag">Principle</span>
                        </div>
                        <h3 style="margin-top: 1.25rem;">{{ $value['title'] }}</h3>
                        <p>{{ $value['description'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="cta-band" data-reveal>
                <h2>Explore Project Elite and eline.ind, or start a direct conversation.</h2>
                <div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
                    <a href="{{ route('ventures') }}" class="btn btn--ghost-light">View Projects</a>
                    <a href="{{ route('contact') }}" class="btn btn--primary">
                        Contact Us
                        <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
