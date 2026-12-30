@extends('layouts.site')

@section('page_key', 'contact')
@section('title', 'Contact — '.$company['name'])
@section('meta_description', 'Get in touch with '.$company['name'].' for general inquiries, multi-service solutions, partnerships, Project Elite, or eline.ind.')

@section('seo_fallback')
    <main>
        <h1>Contact {{ $company['name'] }}</h1>
        <p>Direct Channels &amp; Inquiry Form.</p>
    </main>
@endsection
