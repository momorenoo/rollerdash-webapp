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
    <body class="blade-style-097">
        <aside class="blade-style-098">
            <div class="blade-style-099">
                <a class="blade-style-100" href="{{ route('admin.dashboard') }}">ROLLER<span class="blade-style-101">DASH.</span></a>
                <a class="blade-style-102" href="{{ route('storefront.index') }}">View store ↗</a>
            </div>
            <nav class="blade-style-103">
                <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'admin-nav-link--active' : 'admin-nav-link--inactive' }}" href="{{ route('admin.dashboard') }}"><span class="admin-nav-icon">◫</span>Overview</a>
                <a class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'admin-nav-link--active' : 'admin-nav-link--inactive' }}" href="{{ route('admin.orders.index') }}"><span class="admin-nav-icon">↗</span>Orders</a>
                <a class="admin-nav-link {{ request()->routeIs('admin.inventory.*') ? 'admin-nav-link--active' : 'admin-nav-link--inactive' }}" href="{{ route('admin.inventory.index') }}"><span class="admin-nav-icon">▦</span>Inventory</a>
            </nav>
            <div class="blade-style-104">
                <a class="blade-style-105" href="{{ route('storefront.index') }}">← Open storefront</a>
            </div>
        </aside>
        <div class="blade-style-106">
            <header class="blade-style-107">
                <div>
                    <p class="blade-style-108">Rollerdash / Admin</p>
                    <p class="blade-style-109">{{ auth()->user()->name }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="blade-style-110" type="submit">Sign out</button>
                </form>
            </header>
            <main class="blade-style-111">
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
        </div>
    </body>
</html>
