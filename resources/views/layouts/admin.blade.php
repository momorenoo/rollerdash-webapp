<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#000000">
        <title>@yield('title', 'Dashboard — Rollerdash')</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="admin-shell">
        @include('components.page-transition')
        <header class="admin-topbar">
            <div class="admin-topbar__inner admin-glass">
                <a class="admin-topbar__brand" href="{{ route('admin.dashboard') }}">ROLLER<span>DASH.</span></a>
                <nav class="admin-topbar__nav" aria-label="Admin navigation">
                    <a class="admin-topbar__link {{ request()->routeIs('admin.dashboard') ? 'admin-topbar__link--active' : '' }}" href="{{ route('admin.dashboard') }}">Overview</a>
                    <a class="admin-topbar__link {{ request()->routeIs('admin.orders.*') ? 'admin-topbar__link--active' : '' }}" href="{{ route('admin.orders.index') }}">Orders</a>
                    <a class="admin-topbar__link {{ request()->routeIs('admin.inventory.*') ? 'admin-topbar__link--active' : '' }}" href="{{ route('admin.inventory.index') }}">Inventory</a>
                </nav>
                <div class="admin-topbar__actions">
                    <a class="admin-topbar__store" href="{{ route('storefront.index') }}">View store <span aria-hidden="true"></span></a>
                    <span class="admin-topbar__user">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="admin-topbar__signout" type="submit">Sign out</button>
                    </form>
                </div>
            </div>
        </header>
        <main class="admin-shell__main">
            @if (session('success'))
                <div class="notice--success blade-style-112">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="notice--error blade-style-112">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            @yield('content')
        </main>
    </body>
</html>
