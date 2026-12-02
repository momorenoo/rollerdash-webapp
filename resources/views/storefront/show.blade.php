@extends('layouts.store')

@section('title', $product->name.' — Rollerdash')

@section('content')
    <section class="blade-style-216">
        <nav class="blade-style-217" aria-label="Breadcrumb">
            <a class="blade-style-218" href="{{ route('storefront.index') }}">Shop</a>
            <span aria-hidden="true">/</span>
            <a class="blade-style-218" href="{{ route('storefront.index') }}#shop">{{ $product->category }}</a>
            <span aria-hidden="true">/</span>
            <span class="blade-style-177">{{ $product->name }}</span>
        </nav>

        <div class="blade-style-219">
            <div class="blade-style-220">
                <div class="blade-style-221">
                    <div class="product-detail-glow blade-style-182"></div>
                    <span class="blade-style-222">{{ $product->category }}</span>
                    @if ($product->image_path)
                        <img class="blade-style-223" src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <img class="roller-skate-shadow blade-style-224" src="{{ asset('images/roller-skate.svg') }}" alt="Ilustrasi {{ $product->name }}">
                    @endif
                    <span class="blade-style-225">ROLLERDASH · PRODUCT VIEW</span>
                </div>
                <div class="blade-style-226" aria-label="Product details">
                    <div class="blade-style-227">
                    <img class="blade-style-228" src="{{ $product->image_path ? asset($product->image_path) : asset('images/roller-skate.svg') }}" alt="">                    </div>
                    <div class="blade-style-229">
                        <p class="blade-style-230">Made to keep you moving</p>
                        <p class="blade-style-231">{{ $product->tagline }}</p>
                    </div>
                </div>
            </div>

            <div class="blade-style-232">
                <div class="blade-style-064">
                    <span class="blade-style-233">Rollerdash pick</span>
                    @if ($product->variants->where('stock', '>', 0)->isNotEmpty())
                        <span class="blade-style-234"><span class="blade-style-235">●</span> Ready to roll</span>
                    @else
                        <span class="blade-style-236"><span class="blade-style-235">●</span> Sold out</span>
                    @endif
                </div>
                <p class="blade-style-237">{{ $product->tagline }}</p>
                <h1 class="blade-style-238">{{ $product->name }}</h1>
                <p class="blade-style-239">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="blade-style-240">{{ $product->description }}</p>

                <div class="blade-style-241">
                    <div class="blade-style-242">
                        <h2 class="blade-style-173">Pilih ukuran</h2>
                    </div>
                    <div class="blade-style-244">
                        @foreach ($product->variants as $variant)
                            @php($inStock = $variant->stock > 0)
                            <span class="product-variant {{ $inStock ? 'product-variant--available' : 'product-variant--unavailable' }}">
                                {{ $variant->size }} <span class="blade-style-245">{{ $variant->color }}</span>
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="blade-style-241">
                    <h2 class="blade-style-173">Why Rollerdash?</h2>
                    <ul class="blade-style-246">
                        <li class="blade-style-247"><span class="blade-style-248">✓</span>Barang dicek sebelum dikirim</li>
                        <li class="blade-style-247"><span class="blade-style-248">✓</span>Konfirmasi ukuran dan stok langsung dengan tim</li>
                        <li class="blade-style-247"><span class="blade-style-248">✓</span>Pembayaran dikonfirmasi manual setelah order</li>
                    </ul>
                </div>
            </div>

            <aside class="product-order-shadow blade-style-249">
                <div class="blade-style-009">
                    <h2 class="blade-style-250">Rincian order</h2>
                    <span class="blade-style-251">⌁</span>
                </div>
                <div class="blade-style-252">
                    <div>
                        <p class="blade-style-253">Produk</p>
                        <p class="blade-style-109">{{ $product->name }}</p>
                    </div>
                    <span class="blade-style-173">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>

                <form class="blade-style-254" method="POST" action="{{ route('cart.items.store') }}">
                    @csrf
                    <div>
                        <label class="blade-style-255" for="variant">Ukuran & warna</label>
                        <select class="blade-style-256" id="variant" name="variant_id" required>
                            <option value="">Pilih varian</option>
                            @foreach ($product->variants as $variant)
                                <option value="{{ $variant->id }}" @disabled($variant->stock < 1)>
                                    EU {{ $variant->size }} · {{ $variant->color }} · {{ $variant->stock > 0 ? $variant->stock.' tersedia' : 'Habis' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="blade-style-257">
                        <label class="blade-style-255" for="quantity">Jumlah</label>
                        <input class="blade-style-258" id="quantity" type="number" name="quantity" value="1" min="1" max="20" required>
                    </div>
                    <div class="blade-style-259">
                        <span class="blade-style-260">Subtotal produk</span>
                        <span class="blade-style-023">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <p class="blade-style-261">Ongkir dan pembayaran dikonfirmasi setelah tim menerima order.</p>
                    <button class="blade-style-262" type="submit" @disabled($product->variants->where('stock', '>', 0)->isEmpty())>Tambah ke keranjang <span class="blade-style-263">→</span></button>
                </form>

                <a class="blade-style-264" href="https://www.instagram.com/rollerdash" target="_blank" rel="noreferrer">
                    Chat via Instagram <span>↗</span>
                </a>
                <p class="blade-style-265">Order online · konfirmasi manual oleh Rollerdash</p>
            </aside>
        </div>
    </section>
@endsection
