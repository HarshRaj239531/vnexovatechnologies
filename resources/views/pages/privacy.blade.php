@extends('layouts.site')

@section('title', 'Privacy Policy — '.$company['name'])
@section('meta_description', 'Privacy policy describing how '.$company['name'].' handles information submitted through this informative corporate website.')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="page-hero__inner">
                <p class="eyebrow eyebrow--dark">Legal</p>
                <h1 class="page-title">Privacy Policy</h1>
                <p class="lead page-hero__lead">
                    How {{ $company['name'] }} collects, uses, and protects information submitted through this informative website.
                </p>
            </div>
        </div>
    </section>

    <section class="section section--paper">
        <div class="container">
            <div class="prose">
                <h2>Overview</h2>
                <p>
                    This website is an informative corporate property operated by {{ $company['name'] }}. It does not create public user accounts, run advertising trackers, or sell visitor data to third parties.
                </p>

                <h2>Information You Submit</h2>
                <p>
                    When you voluntarily submit the inquiry form, we store the details you provide (name, email address, optional organization name, inquiry topic, and message) solely so our team can review and respond to your request.
                </p>

                <h2>Separate Projects</h2>
                <p>
                    Our flagship project <strong>Elite</strong> and companion venture <strong>eline.ind</strong> operate on dedicated platforms separate from this informative company website. When visiting those external properties, please review any policies specific to each platform.
                </p>

                <h2>Data Protection &amp; Retention</h2>
                <p>
                    We apply standard web security safeguards to protect submitted information and retain inquiry records only as long as reasonably required to manage communication or fulfill legal obligations.
                </p>

                <h2>Contact Regarding Privacy</h2>
                <p>
                    To request correction or deletion of an inquiry you submitted, please contact us at
                    <a href="mailto:{{ $company['email'] }}" style="color: var(--accent); text-decoration: underline;">{{ $company['email'] }}</a>.
                </p>
            </div>
        </div>
    </section>
@endsection
