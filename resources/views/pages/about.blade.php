@extends('layouts.site')

@section('page_key', 'about')
@section('title', 'About — '.$company['name'])
@section('meta_description', 'Learn about '.$company['name'].', our multi-service vision, core values, flagship project Elite, and companion venture eline.ind.')

@section('seo_fallback')
    <main>
        <h1>About {{ $company['name'] }}</h1>
        <p>Thoughtful technology, built with clarity and purpose.</p>
    </main>
@endsection
