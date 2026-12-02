<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f9fffe">
        <title>@yield('title', 'Rollerdash — Skate shop')</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="blade-style-113">
    <header class="blade-style-114">
        <div class="blade-style-115">
            <a class="blade-style-116" href="{{ route('storefront.index') }}">
                ROLLER<span class="blade-style-101">DASH</span><span class="blade-style-101">.</span>
            </a>
            <nav class="blade-style-117">
                <a class="blade-style-118" href="{{ route('storefront.index') }}#home">Home</a>
                <a class="blade-style-118" href="{{ route('storefront.index') }}#shop">Product</a>
                <a class="blade-style-118" href="{{ route('storefront.index') }}#contact">Contact Us</a>
            </nav>
            <div class="blade-style-119">
                @auth
                    @if (auth()->user()->is_admin)
                        <a class="blade-style-120" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @endif
                @else
                    <a class="blade-style-120" href="{{ route('login') }}">Admin</a>
                @endauth
                <a class="blade-style-121" href="{{ route('cart.index') }}">
                    Bag <span class="blade-style-122">({{ array_sum(session('cart', [])) }})</span>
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
    </body>
</html>
