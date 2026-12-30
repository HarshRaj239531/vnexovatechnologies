@extends('layouts.site')

@section('title', 'Terms of Use — '.$company['name'])
@section('meta_description', 'Terms governing use of the '.$company['name'].' informative corporate website.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">Legal</p>
                <h1 class="page-title">Terms of Use</h1>
                <p class="lead page-hero__lead">
                    Straightforward terms for browsing and using the {{ $company['name'] }} informative corporate website.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--paper">
        <div class="container">
            <div class="prose">
                <h2>Informative Purpose</h2>
                <p>
                    All content published on this website is provided for general informational purposes regarding {{ $company['name'] }}, its capabilities, engineering approach, and ecosystem ventures including <strong>eline.ind</strong>. Nothing here constitutes a binding service agreement unless formalized in writing.
                </p>

                <h2>Acceptable Use</h2>
                <ul>
                    <li>Do not attempt to disrupt, overload, probe, or bypass security controls on this website.</li>
                    <li>Do not submit automated spam or misleading inquiries through the contact form.</li>
                    <li>Do not reproduce brand graphics or proprietary copy without permission.</li>
                </ul>

                <h2>Separate Ventures</h2>
                <p>
                    References to <strong>eline.ind</strong> describe an independent companion project operated outside this corporate website. Specific services, transactions, or terms for companion ventures are governed separately on their respective platforms.
                </p>

                <h2>Updates &amp; Contact</h2>
                <p>
                    We may update these terms as the website evolves. Questions may be directed to
                    <a href="mailto:{{ $company['email'] }}" style="color: var(--accent); text-decoration: underline;">{{ $company['email'] }}</a>.
                </p>
            </div>
        </div>
    </section>
@endsection
