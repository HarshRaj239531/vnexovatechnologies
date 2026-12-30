@extends('layouts.site')

@section('title', 'Projects & Ecosystem — '.$company['name'])
@section('meta_description', 'Informative overview of '.$company['name'].' projects—featuring flagship multi-service initiative Elite and companion venture eline.ind.')

@section('content')
    <section class="page-hero">
        <div class="hero__grid-bg" aria-hidden="true"></div>
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">Projects &amp; Ecosystem</p>
                <h1 class="page-title">
                    Distinct projects, united under <span class="editorial-italic" style="color: #fff;">one standard.</span>
                </h1>
                <p class="page-hero__lead">
                    An informative look at how {{ $company['name'] }} organizes its main corporate website alongside flagship project <strong style="color: #fff;">Elite</strong> and companion venture <strong style="color: #fff;">eline.ind</strong>.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--dark">
        <div class="container">
            @php
                $elite = $company['elite_project'] ?? null;
                $ventures = $company['ventures'] ?? [];
            @endphp

            @if ($elite)
                <article class="elite-card" id="elite" data-reveal>
                    <div class="elite-card__grid">
                        <div>
                            <span class="elite-badge">{{ $elite['label'] }}</span>
                            <h2 class="elite-card__title">{{ $elite['name'] }}</h2>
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
                                        Open {{ $elite['name'] }}
                                        <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M4.5 11.5L11.5 4.5M11.5 4.5H6M11.5 4.5V10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                @endif
                                <a href="{{ route('contact', ['topic' => 'elite']) }}" class="btn btn--light">
                                    Inquire About Project Elite
                                    <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="elite-media">
                            <img
                                src="{{ asset('assets/images/venture-eline.jpg') }}"
                                alt="Layered translucent glass plates symbolizing the modular architecture of Project Elite"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    </div>

                    <div class="elite-tabs-wrap">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                            @foreach ($elite['modules'] as $mod)
                                <div style="padding: 1.25rem; border-radius: 16px; border: 1px solid var(--carbon-border); background: rgba(255,255,255,0.03);">
                                    <h3 style="margin: 0; font-size: 1rem; font-weight: 600; color: #fff;">{{ $mod['title'] }}</h3>
                                    <p style="margin: 0.45rem 0 0; font-size: 0.88rem; color: var(--ink-light-muted);">{{ $mod['description'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>
            @endif

            <div class="arch-diagram" aria-label="Company and project separation architecture" data-reveal>
                <div class="arch-root">
                    <span style="font-family: var(--font-mono); font-size: 0.64rem; letter-spacing: 0.14em; text-transform: uppercase; color: #b8c9ff;">Parent Company</span>
                    <div style="margin-top: 0.25rem; font-size: 1.1rem; font-weight: 700; color: #fff;">{{ $company['name'] }}</div>
                </div>
                <div class="arch-connector" aria-hidden="true"></div>
                <div class="arch-branches">
                    <div class="arch-node">
                        <span style="font-family: var(--font-mono); font-size: 0.64rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--ink-light-muted);">Active &middot; This Site</span>
                        <h3 style="margin: 0.4rem 0 0; font-size: 1.08rem; color: #fff;">Corporate Hub</h3>
                        <p style="margin: 0.4rem 0 0; font-size: 0.88rem; color: var(--ink-light-muted);">Our informative company website presenting who we are, our services, and ecosystem overview.</p>
                    </div>
                    <div class="arch-node arch-node--accent">
                        <span style="font-family: var(--font-mono); font-size: 0.64rem; letter-spacing: 0.12em; text-transform: uppercase; color: #8ea8ff;">Flagship Project</span>
                        <h3 style="margin: 0.4rem 0 0; font-size: 1.08rem; color: #fff;">Elite</h3>
                        <p style="margin: 0.4rem 0 0; font-size: 0.88rem; color: var(--ink-light-muted);">Dedicated multi-service platform initiative guided by Vnexova Technologies with an independent roadmap.</p>
                    </div>
                    <div class="arch-node">
                        <span style="font-family: var(--font-mono); font-size: 0.64rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--ink-light-muted);">Second Project</span>
                        <h3 style="margin: 0.4rem 0 0; font-size: 1.08rem; color: #fff;">eline.ind</h3>
                        <p style="margin: 0.4rem 0 0; font-size: 0.88rem; color: var(--ink-light-muted);">Independent companion venture operating separately with its own dedicated platform and identity.</p>
                    </div>
                </div>
            </div>

            <div class="venture-grid" data-reveal>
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

            <div class="cta-band" style="background: var(--carbon-card); border: 1px solid var(--carbon-border);" data-reveal>
                <h2>Have a question about Project Elite or eline.ind?</h2>
                <div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
                    <a href="{{ route('contact', ['topic' => 'elite']) }}" class="btn btn--light">Inquire About Elite</a>
                    <a href="{{ route('contact', ['topic' => 'eline']) }}" class="btn btn--ghost-light">Inquire About eline.ind</a>
                </div>
            </div>
        </div>
    </section>
@endsection
