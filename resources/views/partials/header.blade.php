@php
    $navItems = [
        ['label' => 'Home', 'route' => 'home', 'num' => '01'],
        ['label' => 'About', 'route' => 'about', 'num' => '02'],
        ['label' => 'Services', 'route' => 'services', 'num' => '03'],
        ['label' => 'Projects', 'route' => 'ventures', 'num' => '04'],
        ['label' => 'Contact', 'route' => 'contact', 'num' => '05'],
    ];
@endphp

<header class="site-header" data-site-header>
    <div class="container site-header__inner">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $company['name'] }} Home">
            <span class="brand__mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M4.5 5.5L10.9 18.5H13.1L19.5 5.5H16.2L12 14.3L7.8 5.5H4.5Z" fill="#F4F3EF"/>
                    <rect x="10.4" y="4" width="3.2" height="3.2" rx="0.6" fill="#1E50FF"/>
                </svg>
            </span>
            <span class="brand__text">
                <span class="brand__name">{{ $company['short_name'] }}</span>
                <span class="brand__sub">Technologies</span>
            </span>
        </a>

        <nav class="site-nav" aria-label="Primary navigation">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="site-nav__link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}"
                    @if (request()->routeIs($item['route'])) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="site-header__actions">
            <a href="{{ request()->routeIs('home') ? '#contact' : route('contact') }}" class="btn btn--light btn--sm">
                Start a Conversation
                <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

            <button
                type="button"
                class="nav-toggle"
                data-nav-toggle
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="Toggle navigation menu"
            >
                <span class="nav-toggle__bars" aria-hidden="true">
                    <span></span>
                    <span></span>
                </span>
            </button>
        </div>
    </div>
</header>

<div id="mobile-menu" class="mobile-menu" data-mobile-menu aria-label="Mobile navigation">
    <nav class="mobile-menu__links" aria-label="Mobile primary links">
        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                class="mobile-menu__link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}"
            >
                <span>{{ $item['label'] }}</span>
                <span>{{ $item['num'] }}</span>
            </a>
        @endforeach
    </nav>

    <div>
        <a href="{{ route('contact') }}" class="btn btn--primary" style="width: 100%;">
            Start a Conversation
            <svg class="arrow-move" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
    </div>
</div>
