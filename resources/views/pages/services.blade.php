@extends('layouts.site')

@section('title', 'Services & Capabilities — '.$company['name'])
@section('meta_description', 'Explore what '.$company['name'].' does across digital product engineering, cloud and platform systems, strategy, multi-service solutions, security, and venture advisory.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">What We Do</p>
                <h1 class="page-title">
                    Multi-service capabilities built for <span class="editorial-italic">lasting</span> value.
                </h1>
                <p class="lead page-hero__lead">
                    Every area below reflects what {{ $company['name'] }} delivers—combining clear strategy, thoughtful design, dependable engineering, and long-term vision.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--paper">
        <div class="container">
            <div class="service-detail-list">
                @foreach ($company['capabilities'] as $capability)
                    <article class="service-detail-card" id="{{ $capability['slug'] }}" data-reveal>
                        <div class="service-detail-card__idx">{{ $capability['index'] }}</div>
                        <div>
                            <h2 class="service-detail-card__title">{{ $capability['title'] }}</h2>
                            <p class="service-detail-card__desc">{{ $capability['summary'] }}</p>
                            <p class="service-detail-card__fit"><strong>Best fit:</strong> {{ $capability['ideal_for'] }}</p>
                        </div>
                        <div class="service-detail-card__deliverables">
                            <h3>Key Deliverables</h3>
                            <ul class="cap-card__list" style="border-top: 0; padding-top: 0; margin: 0;">
                                @foreach ($capability['deliverables'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--paper-alt">
        <div class="container">
            <div class="section-header section-header--narrow" data-reveal>
                <div>
                    <p class="eyebrow">Areas of Expertise</p>
                    <h2 class="section-title">Structured domains that power modern platforms.</h2>
                </div>
            </div>

            <div class="stack-table" style="margin-top: 0;" data-reveal>
                @foreach ($company['stack'] as $group)
                    <div>
                        <div class="stack-col__cat">{{ $group['category'] }}</div>
                        <div class="stack-col__items">{{ $group['items'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="cta-band" style="margin-top: 3.5rem;" data-reveal>
                <h2 class="cta-band__title">
                    Interested in our services or learning how they power Project Elite?
                </h2>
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
