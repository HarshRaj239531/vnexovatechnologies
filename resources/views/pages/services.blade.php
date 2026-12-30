@extends('layouts.site')

@section('page_key', 'services')
@section('title', 'Services & Capabilities — '.$company['name'])
@section('meta_description', 'Explore what '.$company['name'].' does across digital product engineering, cloud and platform systems, strategy, multi-service solutions, security, and venture advisory.')

@section('seo_fallback')
    <main>
        <h1>Services &amp; Capabilities — {{ $company['name'] }}</h1>
        <p>Multi-service capabilities built for lasting value.</p>
    </main>
@endsection
