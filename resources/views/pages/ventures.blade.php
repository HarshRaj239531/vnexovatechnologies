@extends('layouts.site')

@section('title', 'Projects & Ecosystem — '.$company['name'])
@section('meta_description', 'Informative overview of '.$company['name'].' projects—featuring flagship multi-service initiative Elite and companion venture eline.ind.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">Projects &amp; Ecosystem</p>
                <h1 class="page-title">
                    Distinct projects, united under <span class="editorial-italic">one</span> company standard.
                </h1>
                <p class="lead page-hero__lead">
                    An informative look at how {{ $company['name'] }} organizes its main corporate website alongside flagship project <strong>Elite</strong> and companion venture <strong>eline.ind</strong>.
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
                <article class="venture-featured" id="elite" data-reveal>
                    <div class="venture-featured__body">
                        <span class="venture-badge">{{ $elite['label'] }}</span>
                        <h2 class="venture-featured__name">{{ $elite['name'] }}</h2>
                        <p class="venture-featured__summary">{{ $elite['summary'] }}</p>
                        <p class="venture-featured__note">{{ $elite['details'] }}</p>

                        <ul class="venture-highlights">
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

                    <div class="venture-featured__media">
                        <img
                            src="{{ asset('assets/images/venture-eline.jpg') }}"
                            alt="Layered translucent glass plates symbolizing the modular architecture of Project Elite"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </article>

                <div class="elite-modules-grid" data-reveal>
                    @foreach ($elite['modules'] as $module)
                        <article class="elite-module-card">
                            <span class="elite-module-card__idx">{{ $module['index'] }}</span>
                            <h3 class="elite-module-card__title">{{ $module['title'] }}</h3>
                            <p class="elite-module-card__desc">{{ $module['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="arch-diagram" aria-label="Company and project structure" data-reveal>
                <div class="arch-diagram__root">
                    <div class="arch-diagram__root-label">Parent Company</div>
                    <div class="arch-diagram__root-title">{{ $company['name'] }}</div>
                </div>
                <div class="arch-diagram__connector" aria-hidden="true"></div>
                <div class="arch-diagram__branches">
                    <div class="arch-node">
                        <div class="arch-node__tag">Active &middot; This Site</div>
                        <div class="arch-node__name">Corporate Hub</div>
                        <p class="arch-node__desc">Our informative company website presenting who we are, our services, and ecosystem overview.</p>
                    </div>
                    <div class="arch-node arch-node--accent">
                        <div class="arch-node__tag">Flagship Project</div>
                        <div class="arch-node__name">Elite</div>
                        <p class="arch-node__desc">Dedicated multi-service platform initiative guided by Vnexova Technologies with an independent roadmap.</p>
                    </div>
                    <div class="arch-node">
                        <div class="arch-node__tag">Second Project</div>
                        <div class="arch-node__name">eline.ind</div>
                        <p class="arch-node__desc">Independent companion venture operating separately with its own dedicated platform and identity.</p>
                    </div>
                </div>
            </div>

            <div class="venture-secondary-grid" style="margin-top: 2rem;" data-reveal>
                @foreach ($ventures as $venture)
                    <article class="venture-card" id="{{ $venture['slug'] }}">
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
