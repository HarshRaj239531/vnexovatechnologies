@extends('layouts.site')

@section('page_key', 'privacy')
@section('title', 'Privacy Policy — '.$company['name'])
@section('meta_description', 'Privacy policy describing how '.$company['name'].' handles information submitted through this informative corporate website.')

@section('seo_fallback')
    <main>
        <h1>Privacy Policy — {{ $company['name'] }}</h1>
    </main>
@endsection
