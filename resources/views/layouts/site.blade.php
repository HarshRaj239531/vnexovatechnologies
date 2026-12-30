<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', $company['subtagline'] ?? 'Vnexova Technologies — Independent technology company building dependable software and digital ventures.')">
    <meta name="theme-color" content="#090a0d">
    <meta property="og:title" content="@yield('title', $company['name'] ?? 'Vnexova Technologies')">
    <meta property="og:description" content="@yield('meta_description', $company['subtagline'] ?? '')">
    <meta property="og:type" content="website">
    <title>@yield('title', ($company['name'] ?? 'Vnexova Technologies').' — Engineering Digital Foundations')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    @include('partials.header', ['company' => $company])

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer', ['company' => $company])

    <script src="{{ asset('assets/js/site.js') }}" defer></script>
</body>
</html>
