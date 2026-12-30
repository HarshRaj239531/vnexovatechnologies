@extends('layouts.site')

@section('page_key', 'ventures')
@section('title', 'Projects & Ecosystem — '.$company['name'])
@section('meta_description', 'Informative overview of '.$company['name'].' projects—featuring flagship multi-service initiative Elite and companion venture eline.ind.')

@section('seo_fallback')
    <main>
        <h1>Projects &amp; Ecosystem — {{ $company['name'] }}</h1>
        <p>Featuring flagship project Elite and companion venture eline.ind.</p>
    </main>
@endsection
