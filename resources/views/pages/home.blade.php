@extends('layouts.site')

@section('page_key', 'home')
@section('title', $company['name'].' — Technology Company & Project Elite Overview')
@section('meta_description', $company['subtagline'])

@section('seo_fallback')
    <main>
        <h1>{{ $company['name'] }} — {{ $company['tagline'] }}</h1>
        <p>{{ $company['subtagline'] }}</p>
    </main>
@endsection
