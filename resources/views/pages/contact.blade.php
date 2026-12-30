@extends('layouts.site')

@section('title', 'Contact — '.$company['name'])
@section('meta_description', 'Get in touch with '.$company['name'].' for general inquiries, multi-service solutions, partnerships, Project Elite, or eline.ind.')

@section('content')
    <section class="page-hero">
        <div class="hero__grid-bg" aria-hidden="true"></div>
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">Contact</p>
                <h1 class="page-title">
                    Start a direct <span class="editorial-italic" style="color: #fff;">conversation.</span>
                </h1>
                <p class="page-hero__lead">
                    Reach out regarding {{ $company['name'] }}, our services, partnerships, flagship project <strong style="color: #fff;">Elite</strong>, or companion venture <strong style="color: #fff;">eline.ind</strong>.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--alabaster">
        <div class="container">
            <div class="contact-grid">
                <div data-reveal>
                    <p class="eyebrow">Direct Channels</p>
                    <h2 class="section-title">Clear, human communication.</h2>
                    <p class="section-desc" style="margin-top: 1rem; max-width: 44ch;">
                        Every message submitted here is reviewed directly by our team. We aim to reply {{ strtolower($company['response_window']) }}.
                    </p>

                    <div class="contact-meta contact-meta--light">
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
                    <div class="topic-pills" aria-label="Quick topic selection">
                        <button type="button" class="topic-pill is-active" data-topic-pill="general">
                            <span>Company</span>
                            <strong>General Inquiry</strong>
                        </button>
                        <button type="button" class="topic-pill" data-topic-pill="elite">
                            <span>Flagship</span>
                            <strong>Project Elite</strong>
                        </button>
                        <button type="button" class="topic-pill" data-topic-pill="eline">
                            <span>Venture</span>
                            <strong>eline.ind</strong>
                        </button>
                    </div>
                    @include('partials.inquiry-form', [
                        'company' => $company,
                        'sourcePage' => 'contact',
                        'theme' => 'light',
                    ])
                </div>
            </div>
        </div>
    </section>
@endsection
