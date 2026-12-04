<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f9fffe">
        <title>@yield('title', 'Rollerdash — Skate shop')</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="blade-style-113">
    <header class="storefront-nav-wrap">
        <div class="storefront-nav">
            <a class="storefront-nav__brand" href="{{ route('storefront.index') }}">
                ROLLERDASH<span>.</span>
            </a>
            <nav class="storefront-nav__links" aria-label="Navigasi utama">
                <a href="{{ route('storefront.index') }}#home">Home</a>
                <a href="{{ route('storefront.index') }}#shop">Product</a>
                <a href="{{ route('storefront.index') }}#contact">Contact</a>
            </nav>
            <div class="storefront-nav__actions">
                <a class="storefront-nav__bag" href="{{ route('cart.index') }}">
                    Bag <span>({{ array_sum(session('cart', [])) }})</span>
                </a>
            </div>
        </div>
    </header>

        @if (session('success'))
            <div class="blade-style-123">
                <p class="notice--success blade-style-124">{{ session('success') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="blade-style-123">
                <div class="notice--error blade-style-124">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <main>
            @yield('content')
        </main>

        <footer class="storefront-footer">
            <div class="storefront-footer__main">
                <div class="storefront-footer__contacts" aria-label="Informasi kontak">
                    <div class="storefront-footer__contact">
                        <span class="storefront-footer__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                                <circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <a href="https://maps.app.goo.gl/UUZZik7eg7GS7rMM7" target="_blank" rel="noreferrer" aria-label="Kunjungi lokasi Rollerdash di Google Maps">
                            Offline Store &amp; Fitting<br><strong>Rollerdash, Yogyakarta - Indonesia</strong>
                        </a>
                    </div>
                    <div class="storefront-footer__contact">
                        <span class="storefront-footer__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 4h4l2 5-2.5 1.5a15 15 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <a href="tel:+6281234567890">+62 812-3456-7890</a>
                    </div>
                    <div class="storefront-footer__contact">
                        <span class="storefront-footer__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                                <path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <a href="mailto:hello@rollerdash.id">hello@rollerdash.id</a>
                    </div>
                </div>

                <div class="storefront-footer__about">
                    <h2>About Rollerdash</h2>
                    <p>Built for the ones who find their own rhythm. Temukan gear skating pilihan dan tumbuh bersama komunitas skate.</p>
                    <a class="storefront-footer__instagram" href="https://www.instagram.com/rollerdash" target="_blank" rel="noreferrer" aria-label="Kunjungi Instagram Rollerdash">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/>
                            <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/>
                            <circle cx="17.4" cy="6.6" r="1.2" fill="currentColor"/>
                        </svg>
                    </a>
                </div>
            </div>
            <p class="storefront-footer__copyright">© {{ now()->year }} Rollerdash. All rights reserved.</p>
        </footer>
        @stack('scripts')
    </body>
</html>
