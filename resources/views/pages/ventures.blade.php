@extends('layouts.site')

@section('title', 'Ecosystem & Ventures — '.$company['name'])
@section('meta_description', 'How '.$company['name'].' organizes its corporate informative hub alongside independent companion project eline.ind and future R&D initiatives.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">Ecosystem &amp; Ventures</p>
                <h1 class="page-title">
                    Separate platforms, united by <span class="editorial-italic">one</span> standard.
                </h1>
                <p class="lead page-hero__lead">
                    {{ $company['name'] }} acts as the parent company hub—giving our main corporate website room to remain crisp and informative while companion projects like <strong>eline.ind</strong> operate independently.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--dark">
        <div class="container">
            @php
                $featuredVenture = collect($company['ventures'])->firstWhere('featured', true);
                $secondaryVentures = collect($company['ventures'])->where('featured', false)->values();
            @endphp

            @if ($featuredVenture)
                <article class="venture-featured" id="eline-ind" data-reveal>
                    <div class="venture-featured__body">
                        <span class="venture-badge">{{ $featuredVenture['label'] }}</span>
                        <h2 class="venture-featured__name">{{ $featuredVenture['name'] }}</h2>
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
                                    Open {{ $featuredVenture['name'] }}
                                    <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M4.5 11.5L11.5 4.5M11.5 4.5H6M11.5 4.5V10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            @endif
                            <a href="{{ route('contact', ['topic' => 'eline']) }}" class="btn btn--light">
                                Inquire About eline.ind
                                <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="venture-featured__media">
                        <img
                            src="{{ asset('assets/images/venture-eline.jpg') }}"
                            alt="Layered translucent glass plates symbolizing the decoupled architecture of eline.ind"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </article>
            @endif

            <div class="arch-diagram" aria-label="Company and venture separation architecture" data-reveal>
                <div class="arch-diagram__root">
                    <div class="arch-diagram__root-label">Parent Company</div>
                    <div class="arch-diagram__root-title">{{ $company['name'] }}</div>
                </div>
                <div class="arch-diagram__connector" aria-hidden="true"></div>
                <div class="arch-diagram__branches">
                    <div class="arch-node">
                        <div class="arch-node__tag">Active &middot; This Site</div>
                        <div class="arch-node__name">Corporate Hub</div>
                        <p class="arch-node__desc">Pure PHP/Laravel informative website covering company identity, capabilities, standards, and contact.</p>
                    </div>
                    <div class="arch-node arch-node--accent">
                        <div class="arch-node__tag">Second Project</div>
                        <div class="arch-node__name">eline.ind</div>
                        <p class="arch-node__desc">Separate platform and codebase operated independently with its own dedicated roadmap and experience.</p>
                    </div>
                    <div class="arch-node">
                        <div class="arch-node__tag">Future &middot; R&amp;D</div>
                        <div class="arch-node__name">Next Initiatives</div>
                        <p class="arch-node__desc">Upcoming internal tools and digital ventures spun out into clean dedicated homes when ready.</p>
                    </div>
                </div>
            </div>

            <div class="venture-secondary-grid" style="margin-top: 2rem;" data-reveal>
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
@endsection
