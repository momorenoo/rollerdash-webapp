@extends('layouts.store')

@section('title', 'Rollerdash — Skate your way')

@section('content')
    <section id="home" class="storefront-hero" data-skeleton-media="video">
        <video class="storefront-hero__video" autoplay loop muted playsinline aria-hidden="true">
            <source src="{{ asset('videos/hero-video.mp4') }}" type="video/mp4">
        </video>
        <div class="storefront-hero__content">
            <div class="storefront-hero__copy">
                <a
                    class="storefront-hero__eyebrow"
                    href="https://www.youtube.com/live/Bq6_wLQnbzE?si=fB4nXpAcN4IjHqOR"
                    target="_blank"
                    rel="noreferrer"
                    aria-label="Watch SPEED TRACK | WS GAMES ASUNCIÓN 2026 on YouTube"
                >
                    <svg class="storefront-hero__youtube-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="1" y="4" width="22" height="16" rx="4" fill="#ff0033"/>
                        <path d="M10 8.5v7l6-3.5-6-3.5Z" fill="#fff"/>
                    </svg>
                    <span>SPEED TRACK | WS GAMES ASUNCIÓN 2026</span>
                </a>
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
            <p class="storefront-contact__eyebrow">Still Got Questions?</p>
            <h2>Build Your Strongest Gear</h2>

            <x-glow-button
                href="#shop"
                trigger="hover"
                duration="5.4"
                color1="#ff0108"
                color2="#ff6b3d"
                class="glow-button--primary"
            >
                Get Your Gear <span aria-hidden="true">→</span>
            </x-glow-button>

            <div class="storefront-contact__secondary-row">
                <x-glow-button
                    href="https://www.instagram.com/rollerdash"
                    target="_blank"
                    rel="noreferrer"
                    trigger="hover"
                    duration="4"
                    color1="#0a6cff"
                    color2="#2fe0c4"
                >
                    <svg class="glow-button__icon" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/>
                        <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/>
                        <circle cx="17.4" cy="6.6" r="1.2" fill="currentColor"/>
                    </svg>
                    Instagram
                </x-glow-button>

                <x-glow-button
                    href="#location"
                    trigger="hover"
                    duration="7"
                    color1="#ff4d2e"
                    color2="#ffc23d"
                >
                    Visit Us
                </x-glow-button>

                <x-glow-button
                    href="https://wa.me/6281234567890"
                    target="_blank"
                    rel="noreferrer"
                    trigger="hover"
                    duration="5.4"
                    color1="#3b2cff"
                    color2="#f050ff"
                >
                    <svg class="glow-button__icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.4-4.7A8.5 8.5 0 1 1 20.5 11.7Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8.2 7.4c.2-.5.5-.5.8-.5h.6c.2 0 .4.1.5.4l.7 1.7c.1.3.1.5-.1.7l-.5.6c-.2.2-.1.4 0 .6.7 1.3 1.7 2.3 3 3 .2.1.4.2.6-.1l.7-.9c.2-.2.4-.3.7-.2l1.7.8c.3.1.4.3.4.6 0 .4-.2 1.2-.7 1.6-.5.5-1.2.8-2 .7-1.1-.1-2.4-.5-4-1.7-1.3-1-2.3-2.2-2.8-3.4-.5-1.1-.5-2.1-.1-3.9Z" fill="currentColor"/>
                    </svg>
                    WhatsApp
                </x-glow-button>
            </div>
        </div>
    </section>

    <section id="location" class="storefront-location" aria-labelledby="storefront-location-title">
        <div class="storefront-location__layout">
            <div class="storefront-location__map-card" data-skeleton-media="iframe">
                {{-- Replace this URL with the store's exact Google Maps location when available. --}}
                <iframe
                    src="https://maps.google.com/maps?q=Rollerdash%20Yogyakarta&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    title="Rollerdash Yogyakarta on Google Maps"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>

            <div class="storefront-location__info">
                <p class="storefront-location__eyebrow"><span aria-hidden="true"></span>Offline Store &amp; Fitting</p>

                <div class="storefront-location__details">
                    <div class="storefront-location__detail">
                        <span class="storefront-location__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                                <circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <div>
                            <h3>Alamat</h3>
                            <p>Jl. Cenderawasih No.17, Mrican, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281, Indonesia</p>
                            <p>Fitting boots, konsultasi setup frame &amp; wheel langsung di store</p>
                        </div>
                    </div>

                    <div class="storefront-location__detail">
                        <span class="storefront-location__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/>
                                <path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <div>
                            <h3>Jam Operasional</h3>
                            <p>Buka setiap hari untuk fitting &amp; pickup order</p>
                        </div>
                    </div>

                    <div class="storefront-location__detail">
                        <span class="storefront-location__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 8h16l-1 12H5L4 8Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"/>
                                <path d="M9 9V6a3 3 0 0 1 6 0v3" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/>
                            </svg>
                        </span>
                        <div>
                            <h3>Layanan</h3>
                            <p>In-Store Fitting • Custom Setup • Direct Pickup &amp; Pengiriman</p>
                        </div>
                    </div>
                </div>

                <div class="storefront-location__hours">
                    <h3>Jam Operasional Lengkap</h3>
                    <div class="storefront-location__schedule">
                        <span>Senin - Jumat</span>
                        <strong>10:00 - 20:00 WIB</strong>
                    </div>
                    <div class="storefront-location__schedule">
                        <span>Sabtu - Minggu</span>
                        <strong>09:00 - 21:00 WIB</strong>
                    </div>
                    <p class="storefront-location__footnote">*Jadwal fitting dapat dikonfirmasi terlebih dahulu via DM Instagram @rollerdash</p>
                </div>
            </div>
        </div>
    </section>

    <section class="storefront-partnership" aria-labelledby="storefront-partnership-title">
        <div class="storefront-partnership__inner">
            <div class="storefront-partnership__heading">
                <p class="storefront-partnership__eyebrow">Partnerships</p>
                <h2 id="storefront-partnership-title">Growing the skate community together.</h2>
            </div>
            <div class="storefront-partnership__logos" aria-label="Partner logo placeholders">
                <div class="storefront-partnership__logos-track">
                    <div class="storefront-partnership__logos-group">
                        <div class="storefront-partnership__logo">
                            <span aria-hidden="true">✳</span>
                            <p>Partner Logo</p>
                            <small>Placeholder</small>
                        </div>
                        <div class="storefront-partnership__logo">
                            <span aria-hidden="true">✳</span>
                            <p>Partner Logo</p>
                            <small>Placeholder</small>
                        </div>
                        <div class="storefront-partnership__logo">
                            <span aria-hidden="true">✳</span>
                            <p>Partner Logo</p>
                            <small>Placeholder</small>
                        </div>
                        <div class="storefront-partnership__logo">
                            <span aria-hidden="true">✳</span>
                            <p>Partner Logo</p>
                            <small>Placeholder</small>
                        </div>
                    </div>
                    <div class="storefront-partnership__logos-group" aria-hidden="true">
                        <div class="storefront-partnership__logo">
                            <span>✳</span>
                            <p>Partner Logo</p>
                            <small>Placeholder</small>
                        </div>
                        <div class="storefront-partnership__logo">
                            <span>✳</span>
                            <p>Partner Logo</p>
                            <small>Placeholder</small>
                        </div>
                        <div class="storefront-partnership__logo">
                            <span>✳</span>
                            <p>Partner Logo</p>
                            <small>Placeholder</small>
                        </div>
                        <div class="storefront-partnership__logo">
                            <span>✳</span>
                            <p>Partner Logo</p>
                            <small>Placeholder</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
