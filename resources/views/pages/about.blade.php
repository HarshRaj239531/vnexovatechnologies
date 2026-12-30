@extends('layouts.site')

@section('title', 'About — '.$company['name'])
@section('meta_description', 'Learn about '.$company['name'].', our engineering philosophy, core values, and how our corporate website stays cleanly separated from companion venture eline.ind.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">About {{ $company['short_name'] }}</p>
                <h1 class="page-title">
                    Thoughtful technology, built with <span class="editorial-italic">restraint</span> and rigor.
                </h1>
                <p class="lead page-hero__lead">
                    {{ $company['name'] }} exists to build dependable digital foundations—pairing clean PHP and Laravel engineering with calm, authoritative product presentation.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--paper">
        <div class="container">
            <div class="about-split">
                <div data-reveal>
                    <p class="eyebrow">Our Direction</p>
                    <h2 class="manifesto-copy">
                        Main company clarity on the front. Focused ventures underneath.
                    </h2>
                    <p class="about-body">
                        Many companies crowd their main website with unrelated product dashboards, cluttered experiments, and noisy marketing banners. We deliberately chose a different model. This repository is strictly our authoritative, informative company website—giving visitors, partners, and clients an immediate, clear view of who we are and how we operate.
                    </p>
                    <p class="about-body" style="margin-bottom: 0;">
                        Meanwhile, our companion project <strong>eline.ind</strong> lives independently on its own dedicated platform and roadmap. That separation keeps both initiatives sharp, maintainable, and fast.
                    </p>
                </div>

                <figure class="media-frame" style="margin: 0;" data-reveal>
                    <img
                        src="{{ asset('assets/images/studio-craft.jpg') }}"
                        alt="Calm architectural glass prism, matte ceramic block, and anodized titanium cylinder"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="media-caption">
                        <span>{{ $company['name'] }}</span>
                        <span>Editorial Philosophy</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section class="section section--paper-alt">
        <div class="container">
            <div class="section-header section-header--narrow" data-reveal>
                <div>
                    <p class="eyebrow">Guiding Principles</p>
                    <h2 class="section-title">What shapes every decision we make.</h2>
                </div>
            </div>

            <div class="values-grid" data-reveal>
                @foreach ($company['values'] as $value)
                    <article class="value-card">
                        <span class="pillar-item__idx">{{ $value['index'] }}</span>
                        <h3 class="value-card__title">{{ $value['title'] }}</h3>
                        <p class="value-card__desc">{{ $value['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--paper">
        <div class="container">
            <div class="cta-band" data-reveal>
                <h2 class="cta-band__title">
                    Want to explore our ventures or start a direct conversation?
                </h2>
                <div style="display: flex; flex-wrap: wrap; gap: 0.85rem;">
                    <a href="{{ route('ventures') }}" class="btn btn--ghost-light">Explore Ecosystem</a>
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
