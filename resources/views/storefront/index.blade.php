@extends('layouts.store')

@section('title', 'Rollerdash — Skate your way')

@section('content')
    <section id="home" class="blade-style-170">
        <div class="blade-style-171">
            <div class="blade-style-009">
                <span class="blade-style-172">Your next ride starts here</span>
                <span class="blade-style-173">01 / 04</span>
            </div>
            <div class="blade-style-174">
                <p class="blade-style-175">Find your flow</p>
                <h1 class="blade-style-176">ROLL<br>YOUR<br><span class="blade-style-177">OWN WAY.</span></h1>
                <p class="blade-style-178">Gear that gets you moving. Find your first pair, your next upgrade, and everything in between.</p>
                <a class="blade-style-179" href="#shop">Shop the collection <span>↘</span></a>
            </div>
            <span class="blade-style-180">Skate shop for every kind of roll</span>
        </div>
        <div class="blade-style-181">
            <div class="storefront-hero-glow blade-style-182"></div>
            <div class="blade-style-183">Made<br>to move</div>
            <img class="storefront-hero-skate-shadow blade-style-184" src="{{ asset('images/roller-skate.svg') }}" alt="Ilustrasi sepatu roda Rollerdash">
            <div class="blade-style-185">
                <div>
                    <p class="blade-style-186">Est. for your next adventure</p>
                    <p class="blade-style-187">Move different.</p>
                </div>
                <span class="blade-style-188">✳</span>
            </div>
        </div>
    </section>

    <section id="story" class="blade-style-189">
        <div class="blade-style-190">
            <span class="blade-style-191">↗</span>
            <h2 class="blade-style-192">Find your flow</h2>
            <p class="blade-style-193">Pilih gear yang bikin kamu nyaman bergerak dengan cara sendiri.</p>
        </div>
        <div class="blade-style-190">
            <span class="blade-style-191">✳</span>
            <h2 class="blade-style-192">Built for every level</h2>
            <p class="blade-style-193">Dari first timer sampai yang sudah hafal setiap spot.</p>
        </div>
        <div class="blade-style-190">
            <span class="blade-style-191">♡</span>
            <h2 class="blade-style-192">Skate community first</h2>
            <p class="blade-style-193">Kami percaya ride terbaik adalah ride yang dibagi bareng.</p>
        </div>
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
