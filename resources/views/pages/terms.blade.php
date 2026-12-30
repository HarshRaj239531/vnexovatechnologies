@extends('layouts.site')

@section('page_key', 'terms')
@section('title', 'Terms of Use — '.$company['name'])
@section('meta_description', 'Terms governing use of the '.$company['name'].' informative corporate website.')

@section('seo_fallback')
    <main>
        <h1>Terms of Use — {{ $company['name'] }}</h1>
    </main>
@endsection
