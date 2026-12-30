@extends('layouts.site')

@section('title', 'Privacy Policy — '.$company['name'])
@section('meta_description', 'Privacy policy describing how '.$company['name'].' handles information submitted through this informative corporate website.')

@section('content')
    <section class="page-hero">
        <div class="hero__grid-bg" aria-hidden="true"></div>
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">Legal</p>
                <h1 class="page-title">Privacy Policy</h1>
                <p class="page-hero__lead">
                    How {{ $company['name'] }} collects, uses, and protects information submitted through this informative website.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--alabaster">
        <div class="container">
            <div class="legal-layout">
                <aside class="legal-summary" data-reveal>
                    <p class="eyebrow">At a Glance</p>
                    <h2 style="margin: 0; font-size: 1.25rem; font-weight: 600;">Minimal data, zero tracking.</h2>
                    <p style="margin: 0.65rem 0 0; font-size: 0.9rem; color: var(--ink-muted);">
                        This corporate website collects only what you voluntarily enter in the inquiry form so our team can respond.
                    </p>
                    <nav class="legal-nav" aria-label="Privacy sections">
                        <a href="#privacy-overview">Overview</a>
                        <a href="#privacy-submitted">Information You Submit</a>
                        <a href="#privacy-projects">Separate Projects</a>
                        <a href="#privacy-contact">Contact Regarding Privacy</a>
                    </nav>
                    <div style="margin-top: 1.15rem; padding-top: 1rem; border-top: 1px solid var(--stone-border); font-size: 0.85rem; color: var(--ink-soft);">
                        Questions? <a href="mailto:{{ $company['email'] }}" style="color: var(--sapphire); font-weight: 600;">{{ $company['email'] }}</a>
                    </div>
                </aside>

                <div class="legal-cards" data-reveal>
                    <article class="legal-card" id="privacy-overview">
                        <h2>Overview</h2>
                        <p>
                            This website is an informative corporate property operated by {{ $company['name'] }}. It does not create public user accounts, run advertising trackers, or sell visitor data to third parties.
                        </p>
                    </article>

                    <article class="legal-card" id="privacy-submitted">
                        <h2>Information You Submit</h2>
                        <p>
                            When you voluntarily submit the inquiry form, we store the details you provide (name, email address, optional organization name, inquiry topic, and message) solely so our team can review and respond to your request.
                        </p>
                    </article>

                    <article class="legal-card" id="privacy-projects">
                        <h2>Separate Projects</h2>
                        <p>
                            Our flagship project <strong style="color: var(--ink);">Elite</strong> and companion venture <strong style="color: var(--ink);">eline.ind</strong> operate on dedicated platforms separate from this informative company website.
                        </p>
                    </article>

                    <article class="legal-card" id="privacy-contact">
                        <h2>Contact Regarding Privacy</h2>
                        <p>
                            To request correction or deletion of an inquiry you submitted, please contact us at
                            <a href="mailto:{{ $company['email'] }}" style="color: var(--sapphire); text-decoration: underline;">{{ $company['email'] }}</a>.
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
