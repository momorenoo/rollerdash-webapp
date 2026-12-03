@extends('layouts.store')

@section('title', 'Rollerdash — Skate your way')

@section('content')
    <section id="home" class="storefront-hero">
        <div class="storefront-hero__content">
            <div class="storefront-hero__eyebrow">
                <span class="storefront-hero__badge">Your next ride starts here</span>
                <span class="storefront-hero__edition">Made to move</span>
            </div>
            <div class="storefront-hero__copy">
                <p class="storefront-hero__kicker">Find your flow</p>
                <h1 class="storefront-hero__title">ROLL<br>YOUR<br><span>OWN WAY.</span></h1>
                <p class="storefront-hero__description">Gear that gets you moving. Find your first pair, your next upgrade, and everything in between.</p>
                <a class="storefront-hero__cta" href="#shop">
                    Shop the collection
                    <span aria-hidden="true">
                        <svg viewBox="0 0 20 20" fill="none">
                            <path d="M4.5 10h10m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </a>
            </div>
            <span class="storefront-hero__footnote">Skate shop for every kind of roll</span>
        </div>
        <div class="storefront-hero__visual">
            <div class="storefront-hero__orb" aria-hidden="true"></div>
            <div class="storefront-hero__visual-glow" aria-hidden="true"></div>
            <img class="storefront-hero__skate" src="{{ asset('images/roller-skate.svg') }}" alt="Sepatu roda Rollerdash">
            <div class="storefront-hero__visual-label">
                <div>
                    <p>Est. for your next adventure</p>
                    <strong>Move different.</strong>
                </div>
                <span aria-hidden="true">✳</span>
            </div>
        </div>
    </section>

    <section id="story" class="storefront-features" aria-label="Tentang Rollerdash">
        <article class="storefront-feature">
            <span aria-hidden="true">↗</span>
            <h2>Find your flow</h2>
            <p>Pilih gear yang bikin kamu nyaman bergerak dengan cara sendiri.</p>
        </article>
        <article class="storefront-feature">
            <span aria-hidden="true">✳</span>
            <h2>Built for every level</h2>
            <p>Dari first timer sampai yang sudah hafal setiap spot.</p>
        </article>
        <article class="storefront-feature">
            <span aria-hidden="true">♡</span>
            <h2>Skate community first</h2>
            <p>Kami percaya ride terbaik adalah ride yang dibagi bareng.</p>
        </article>
    </section>

    <section id="shop" class="blade-style-194">
        <div class="blade-style-195">
            <div>
                <p class="blade-style-132">The good stuff</p>
                <h2 class="blade-style-003">Pick your ride.</h2>
            </div>
            <span class="blade-style-196">{{ $products->count() }} items to get rolling</span>
        </div>
        @if ($products->isEmpty())
            <div class="blade-style-197">
                <p class="blade-style-151">Koleksi sedang disiapkan.</p>
                <p class="blade-style-198">Cek lagi sebentar ya.</p>
            </div>
        @else
            <div class="blade-style-199">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </section>

    <section id="contact" class="blade-style-200">
        <div class="blade-style-201">
            <div>
                <p class="blade-style-202">Still got questions?</p>
                <h2 class="blade-style-203">Your skate people are one DM away.</h2>
            </div>
            <a class="blade-style-204" href="https://www.instagram.com/rollerdash" target="_blank" rel="noreferrer">Chat on Instagram ↗</a>
        </div>
    </section>
@endsection
