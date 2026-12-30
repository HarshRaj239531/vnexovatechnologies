@extends('layouts.site')

@section('title', 'Services & Capabilities — '.$company['name'])
@section('meta_description', 'Explore what '.$company['name'].' does across digital product engineering, cloud and platform systems, strategy, multi-service solutions, security, and venture advisory.')

@section('content')
    <section class="page-hero">
        <div class="hero__grid-bg" aria-hidden="true"></div>
        <div class="hero__glow" aria-hidden="true"></div>
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">What We Do</p>
                <h1 class="page-title">
                    Multi-service capabilities built for <span class="editorial-italic" style="color: #fff;">lasting value.</span>
                </h1>
                <p class="page-hero__lead">
                    Every area below reflects what {{ $company['name'] }} delivers—combining clear strategy, thoughtful design, dependable engineering, and long-term vision.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--alabaster">
        <div class="container">
            <nav class="services-jump" aria-label="Jump to capability" data-reveal>
                @foreach ($company['capabilities'] as $capability)
                    <a href="#{{ $capability['slug'] }}" class="services-jump__link">
                        {{ $capability['title'] }}
                    </a>
                @endforeach
            </nav>

            <div class="service-detail-list">
                @foreach ($company['capabilities'] as $capability)
                    <article class="service-detail-card" id="{{ $capability['slug'] }}" data-reveal>
                        <div style="display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                            <span class="cap-btn__icon" style="width: 44px; height: 44px;">
                                @include('partials.icon', ['name' => $capability['icon']])
                            </span>
                            <a href="{{ route('contact', ['topic' => 'project']) }}" class="text-link" style="font-size: 0.82rem; width: fit-content;">
                                Inquire
                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                        <div>
                            <h2 style="margin: 0; font-size: 1.5rem; font-weight: 600; letter-spacing: -0.02em;">{{ $capability['title'] }}</h2>
                            <p style="margin: 0.75rem 0 0; color: var(--ink-muted);">{{ $capability['summary'] }}</p>
                            <p class="cap-panel__fit" style="margin-top: 1.25rem;">
                                <strong>Best fit:</strong> {{ $capability['ideal_for'] }}
                            </p>
                        </div>
                        <div>
                            <h3 style="margin: 0 0 0.85rem; font-family: var(--font-mono); font-size: 0.68rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--ink-subtle);">
                                Key Deliverables
                            </h3>
                            <ul class="check-grid" style="grid-template-columns: 1fr;">
                                @foreach ($capability['deliverables'] as $item)
                                    <li>
                                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M3.2 8.2L6.5 11.5L12.8 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--stone">
        <div class="container">
            <div class="domains-box" style="margin-top: 0;" data-reveal>
                <span class="domains-box__kicker">Core Domains Across All Capabilities</span>
                <div style="margin-top: 1.25rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem;">
                    @foreach ($company['stack'] as $group)
                        <div>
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

            <div class="cta-band" data-reveal>
                <h2>Interested in our services or learning how they power Project Elite?</h2>
                <a href="{{ route('contact', ['topic' => 'project']) }}" class="btn btn--primary">
                    Start a Conversation
                    <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endsection
