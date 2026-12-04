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

        <footer class="blade-style-125">
            <div class="blade-style-126">
                <div>
                    <p class="blade-style-127">ROLLERDASH<span class="blade-style-101">.</span></p>
                    <p class="blade-style-128">Built for the ones who find their own rhythm. Skate your way.</p>
                </div>
                <div class="blade-style-129">
                    <a class="blade-style-130" href="https://www.instagram.com/rollerdash" target="_blank" rel="noreferrer">Instagram ↗</a>
                    <a class="blade-style-130" href="{{ route('storefront.index') }}#shop">Shop</a>
                    <span>© {{ now()->year }} Rollerdash</span>
                </div>
            </div>
        </footer>
        @stack('scripts')
    </body>
</html>
