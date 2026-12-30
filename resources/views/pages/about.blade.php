@extends('layouts.site')

@section('title', 'About — '.$company['name'])
@section('meta_description', 'Learn about '.$company['name'].', our multi-service vision, core values, flagship project Elite, and companion venture eline.ind.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">About {{ $company['short_name'] }}</p>
                <h1 class="page-title">
                    Thoughtful technology, built with <span class="editorial-italic">clarity</span> and purpose.
                </h1>
                <p class="lead page-hero__lead">
                    {{ $company['name'] }} is a multi-service technology company designing dependable digital products, scalable platforms, and focused independent ventures.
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
                        Company clarity on the front. Focused initiatives underneath.
                    </h2>
                    <p class="about-body">
                        Rather than crowding one website with unrelated dashboards and cluttered menus, {{ $company['name'] }} keeps this corporate website strictly informative—clearly presenting what our company does, our capabilities, our guiding standards, and how to connect with us.
                    </p>
                    <p class="about-body" style="margin-bottom: 0;">
                        Our flagship project <strong>Elite</strong> and companion venture <strong>eline.ind</strong> each hold their own focused scope and dedicated roadmap, allowing every initiative to evolve cleanly while representing Vnexova’s commitment to quality.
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
                        <span>Company Philosophy</span>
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
                    Explore Project Elite and eline.ind, or start a direct conversation.
                </h2>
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
