@extends('layouts.site')

@section('title', 'Terms of Use — '.$company['name'])
@section('meta_description', 'Terms governing use of the '.$company['name'].' informative corporate website.')

@section('content')
    <section class="page-hero">
        <div class="hero__grid-bg" aria-hidden="true"></div>
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">Legal</p>
                <h1 class="page-title">Terms of Use</h1>
                <p class="page-hero__lead">
                    Straightforward terms for browsing and using the {{ $company['name'] }} informative corporate website.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--alabaster">
        <div class="container">
            <div class="legal-layout">
                <aside class="legal-summary" data-reveal>
                    <p class="eyebrow">At a Glance</p>
                    <h2 style="margin: 0; font-size: 1.25rem; font-weight: 600;">Informative corporate hub.</h2>
                    <p style="margin: 0.65rem 0 0; font-size: 0.9rem; color: var(--ink-muted);">
                        Content here introduces {{ $company['name'] }}, Project Elite, and eline.ind for general informational purposes.
                    </p>
                    <nav class="legal-nav" aria-label="Terms sections">
                        <a href="#terms-purpose">Informative Purpose</a>
                        <a href="#terms-use">Acceptable Use</a>
                        <a href="#terms-initiatives">Separate Initiatives</a>
                        <a href="#terms-contact">Updates &amp; Contact</a>
                    </nav>
                    <div style="margin-top: 1.15rem; padding-top: 1rem; border-top: 1px solid var(--stone-border); font-size: 0.85rem; color: var(--ink-soft);">
                        Contact: <a href="mailto:{{ $company['email'] }}" style="color: var(--sapphire); font-weight: 600;">{{ $company['email'] }}</a>
                    </div>
                </aside>

                <div class="legal-cards" data-reveal>
                    <article class="legal-card" id="terms-purpose">
                        <h2>Informative Purpose</h2>
                        <p>
                            All content published on this website is provided for general informational purposes regarding {{ $company['name'] }}, what our company does, flagship project <strong style="color: var(--ink);">Elite</strong>, and companion venture <strong style="color: var(--ink);">eline.ind</strong>. Nothing here constitutes a binding service agreement unless formalized in writing.
                        </p>
                    </article>

                    <article class="legal-card" id="terms-use">
                        <h2>Acceptable Use</h2>
                        <ul style="padding-left: 1.2rem; margin: 0.5rem 0 0;">
                            <li>Do not attempt to disrupt, overload, probe, or bypass security controls on this website.</li>
                            <li>Do not submit automated spam or misleading inquiries through the contact form.</li>
                            <li>Do not reproduce brand graphics or proprietary copy without permission.</li>
                        </ul>
                    </article>

                    <article class="legal-card" id="terms-initiatives">
                        <h2>Separate Initiatives</h2>
                        <p>
                            References to <strong style="color: var(--ink);">Elite</strong> and <strong style="color: var(--ink);">eline.ind</strong> describe distinct initiatives operated outside this corporate website. Specific services, engagements, or terms for those platforms are governed separately.
                        </p>
                    </article>

                    <article class="legal-card" id="terms-contact">
                        <h2>Updates &amp; Contact</h2>
                        <p>
                            Questions regarding these terms may be directed to
                            <a href="mailto:{{ $company['email'] }}" style="color: var(--sapphire); text-decoration: underline;">{{ $company['email'] }}</a>.
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
