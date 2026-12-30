@php
    $pageKey = trim($__env->yieldContent('page_key', 'home'));
    $bootstrap = [
        'page' => $pageKey,
        'company' => $company,
        'routes' => [
            'home' => route('home'),
            'about' => route('about'),
            'services' => route('services'),
            'ventures' => route('ventures'),
            'contact' => route('contact'),
            'contactStore' => route('contact.store'),
            'privacy' => route('privacy'),
            'terms' => route('terms'),
        ],
        'formState' => [
            'csrfToken' => csrf_token(),
            'success' => session('inquiry_success'),
            'selectedTopic' => request('topic', 'general'),
            'old' => [
                'name' => old('name'),
                'email' => old('email'),
                'organization' => old('organization'),
                'topic' => old('topic'),
                'message' => old('message'),
            ],
            'errors' => $errors->getMessages(),
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', $company['subtagline'] ?? '')">
    <meta name="theme-color" content="#0b0c0e">
    <meta property="og:title" content="@yield('title', $company['name'] ?? 'Vnexova Technologies')">
    <meta property="og:description" content="@yield('meta_description', $company['subtagline'] ?? '')">
    <meta property="og:type" content="website">
    <title>@yield('title', ($company['name'] ?? 'Vnexova Technologies').' — Technology Company & Project Elite Overview')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body>
    <div id="app">
        @yield('seo_fallback')
    </div>

    <script id="app-bootstrap" type="application/json">{!! json_encode($bootstrap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
</body>
</html>
