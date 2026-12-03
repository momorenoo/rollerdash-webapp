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
            <span class="storefront-feature__icon" aria-hidden="true">↗</span>
            <h2>Find your flow</h2>
            <p>Pilih gear yang bikin kamu nyaman bergerak dengan cara sendiri.</p>
        </article>
        <article class="storefront-feature">
            <span class="storefront-feature__icon" aria-hidden="true">✳</span>
            <h2>Built for every level</h2>
            <p>Dari first timer sampai yang sudah hafal setiap spot.</p>
        </article>
        <article class="storefront-feature">
            <span class="storefront-feature__icon" aria-hidden="true">♡</span>
            <h2>Skate community first</h2>
            <p>Kami percaya ride terbaik adalah ride yang dibagi bareng.</p>
        </article>
    </section>

    <section id="shop" class="storefront-catalog">
        <div class="storefront-catalog__header">
            <div class="storefront-catalog__title-group">
                <p class="storefront-catalog__eyebrow"><span aria-hidden="true"></span>THE GOOD STUFF</p>
                <h2>Pick your ride.</h2>
            </div>
            <div class="storefront-catalog__controls">
                @unless ($products->isEmpty())
                    <div class="storefront-catalog__filters" role="group" aria-label="Filter products by category">
                        <button class="storefront-filter-pill" type="button" data-product-filter="all" aria-pressed="true">All</button>
                        <button class="storefront-filter-pill" type="button" data-product-filter="boots" aria-pressed="false">Boots</button>
                        <button class="storefront-filter-pill" type="button" data-product-filter="wheels" aria-pressed="false">Wheels</button>
                        <button class="storefront-filter-pill" type="button" data-product-filter="frames" aria-pressed="false">Frames</button>
                        <button class="storefront-filter-pill" type="button" data-product-filter="helmets" aria-pressed="false">Helmets</button>
                    </div>
                @endunless
                <p class="storefront-catalog__count" data-product-count role="status" aria-live="polite">{{ $products->count() }} items to get rolling</p>
            </div>
        </div>
        @if ($products->isEmpty())
            <div class="storefront-catalog__empty">
                <p>Koleksi sedang disiapkan.</p>
                <p>Cek lagi sebentar ya.</p>
            </div>
        @else
            <div class="storefront-catalog__grid" data-product-catalog>
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </section>

    <section id="contact" class="storefront-contact">
        <div class="storefront-contact__banner">
            <div class="storefront-contact__copy">
                <p class="storefront-contact__eyebrow">Still got questions?</p>
                <h2>Your skate people are one DM away.</h2>
                <p class="storefront-contact__description">Konsultasi ukuran boot, setup frame, sampai rekomendasi wheel langsung dengan tim Rollerdash.</p>
            </div>
            <div class="storefront-contact__actions">
                <a class="storefront-contact__primary" href="https://www.instagram.com/rollerdash" target="_blank" rel="noreferrer">
                    Chat on Instagram <span aria-hidden="true">↗</span>
                </a>
                <a class="storefront-contact__secondary" href="#shop">Explore Gear <span aria-hidden="true">↑</span></a>
            </div>
        </div>
    </section>
@endsection
