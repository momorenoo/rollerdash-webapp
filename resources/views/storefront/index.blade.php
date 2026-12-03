@extends('layouts.store')

@section('title', 'Rollerdash — Skate your way')

@section('content')
    <section id="home" class="storefront-hero">
        <video class="storefront-hero__video" autoplay loop muted playsinline aria-hidden="true">
            <source src="{{ asset('videos/hero-video.mp4') }}" type="video/mp4">
        </video>
        <div class="storefront-hero__content">
            <div class="storefront-hero__copy">
                <p class="storefront-hero__eyebrow">ROLLERDASH · TRACK EDITION</p>
                <h1 class="storefront-hero__title">Roll your own way.</h1>
            </div>
            <aside class="storefront-hero__hud" aria-label="Rollerdash gear overview">
                <p class="storefront-hero__hud-eyebrow">READY TO ROLL</p>
                <h2 class="storefront-hero__hud-title">Explore our gear</h2>
                <p class="storefront-hero__metric">{{ $products->count() }}</p>
                <p class="storefront-hero__status"><span aria-hidden="true"></span>items ready in stock</p>
                <p class="storefront-hero__caption">Track &amp; street setup</p>
                <div class="storefront-hero__divider" aria-hidden="true"></div>
                <div class="storefront-hero__specs">
                    <div>
                        <span>CATEGORIES</span>
                        <strong>{{ $products->pluck('category')->unique()->count() ?: 4 }}</strong>
                    </div>
                    <div>
                        <span>MOUNTING</span>
                        <strong>165 / 195</strong>
                    </div>
                    <div>
                        <span>ORDER</span>
                        <strong>Direct DM</strong>
                    </div>
                </div>
                <a class="storefront-hero__cta" href="#shop">Explore the collection</a>
            </aside>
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
