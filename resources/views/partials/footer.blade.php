<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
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
                <p class="footer-brand__copy">
                    The main informative corporate website for {{ $company['name'] }}. Focused on clear software engineering, digital foundations, and independent ventures including eline.ind.
                </p>
            </div>

            <div>
                <h2 class="footer-col__title">Company</h2>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('services') }}">Capabilities</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <div>
                <h2 class="footer-col__title">Ecosystem</h2>
                <ul class="footer-links">
                    <li><a href="{{ route('ventures') }}">Ventures Overview</a></li>
                    <li><a href="{{ route('ventures') }}#eline-ind">eline.ind (Companion Project)</a></li>
                    <li><a href="{{ route('home') }}#process">Engineering Process</a></li>
                    <li><a href="{{ route('home') }}#faq">FAQ</a></li>
                </ul>
            </div>

            <div>
                <h2 class="footer-col__title">Connect</h2>
                <ul class="footer-links">
                    @if (! empty($company['email']))
                        <li><a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a></li>
                    @endif
                    @if (! empty($company['phone']))
                        <li><a href="tel:{{ preg_replace('/\s+/', '', $company['phone']) }}">{{ $company['phone'] }}</a></li>
                    @endif
                    <li style="color: var(--ink-light-muted); font-size: 0.9rem;">{{ $company['location'] }}</li>
                    <li style="color: var(--ink-light-muted); font-size: 0.84rem;">{{ $company['hours'] }}</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <span data-current-year>{{ date('Y') }}</span> {{ $company['name'] }}. All rights reserved.</span>
            <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
                <a href="{{ route('privacy') }}">Privacy Policy</a>
                <a href="{{ route('terms') }}">Terms of Use</a>
            </div>
        </div>

        <div class="footer-wordmark" aria-hidden="true">{{ $company['short_name'] }}</div>
    </div>
</footer>
