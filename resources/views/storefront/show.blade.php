@extends('layouts.store')

@section('title', $product->name.' — Rollerdash')

@section('content')
    @php
        $variantLabel = match ($product->category) {
            'Wheels' => 'Pilih diameter & kekerasan',
            'Frames' => 'Pilih ukuran & warna frame',
            'Helmets' => 'Pilih ukuran & warna helm',
            default => 'Pilih ukuran',
        };
    @endphp

    <section class="blade-style-216">
        <nav class="blade-style-217" aria-label="Breadcrumb">
            <a class="blade-style-218" href="{{ route('storefront.index') }}">Shop</a>
            <span aria-hidden="true">/</span>
            <a class="blade-style-218" href="{{ route('storefront.index') }}#shop">{{ $product->category }}</a>
            <span aria-hidden="true">/</span>
            <span class="blade-style-177">{{ $product->name }}</span>
        </nav>

        <div class="blade-style-219">
            {{-- Kolom Kiri: Gambar Produk --}}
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
                        <img class="blade-style-228" src="{{ $product->image_path ? asset($product->image_path) : asset('images/roller-skate.svg') }}" alt="">
                    </div>
                    <div class="blade-style-229">
                        <p class="blade-style-230">Made to keep you moving</p>
                        <p class="blade-style-231">{{ $product->tagline }}</p>
                    </div>
                </div>
            </div>

            {{-- Kolom Tengah: Info & Pilihan Varian Grid 2 Kolom --}}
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
                <p id="main-price-display" class="blade-style-239">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="blade-style-240">{{ $product->description }}</p>

                <div class="blade-style-241">
                    <div class="blade-style-242">
                        <h2 class="blade-style-173">{{ $variantLabel }}</h2>
                    </div>

                    {{-- Grid 2 kolom menyamping agar tidak memanjang ke bawah --}}
                    <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2" id="variant-selector">
                        @foreach ($product->variants as $variant)
                            @php($inStock = $variant->stock > 0)
                            <button
                                type="button"
                                data-variant-id="{{ $variant->id }}"
                                data-variant-label="{{ $variant->size }} · {{ $variant->color }}"
                                data-variant-stock="{{ $variant->stock }}"
                                data-variant-price="{{ $variant->effective_price }}"
                                @disabled(! $inStock)
                                class="variant-btn flex items-center justify-between rounded-xl border px-3 py-2.5 text-left text-xs transition {{ $inStock ? 'cursor-pointer border-black/15 bg-white hover:border-roller-orange' : 'cursor-not-allowed border-black/10 bg-stone-100 opacity-50' }}"
                            >
                                <span class="font-bold text-roller-ink">{{ $variant->size }}</span>
                                <span class="ml-2 shrink-0 text-[11px] font-medium text-black/55">{{ $variant->color }}</span>
                            </button>
                        @endforeach
                    </div>
                    <p id="variant-error" class="mt-2 hidden text-xs font-semibold text-roller-red">Silakan pilih ukuran/varian terlebih dahulu sebelum menambah ke keranjang.</p>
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

            {{-- Kolom Kanan: Rincian Order (Tanpa Dropdown) --}}
            <aside class="product-order-shadow blade-style-249">
                <div class="blade-style-009">
                    <h2 class="blade-style-250">Rincian order</h2>
                </div>
                <div class="blade-style-252">
                    <div>
                        <p class="blade-style-253">Produk</p>
                        <p class="blade-style-109">{{ $product->name }}</p>
                        <p id="selected-variant-summary" class="mt-1 text-xs font-semibold text-roller-orange">Belum ada varian dipilih</p>
                    </div>
                    <span id="order-unit-price" class="blade-style-173">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>

                <form id="add-to-cart-form" class="blade-style-254" method="POST" action="{{ route('cart.items.store') }}">
                    @csrf
                    <input type="hidden" id="selected-variant-id" name="variant_id" value="" required>

                    <div class="blade-style-257">
                        <label class="blade-style-255" for="quantity">Jumlah</label>
                        <input class="blade-style-258" id="quantity" type="number" name="quantity" value="1" min="1" max="20" required>
                    </div>
                    <div class="blade-style-259">
                        <span class="blade-style-260">Subtotal produk</span>
                        <span id="subtotal-display" class="blade-style-023">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <p class="blade-style-261">Ongkir dan pembayaran dikonfirmasi setelah tim menerima order.</p>
                    <button class="blade-style-262" type="submit" @disabled($product->variants->where('stock', '>', 0)->isEmpty())>Tambah ke keranjang <span class="blade-style-263">→</span></button>
                </form>
            </aside>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('.variant-btn');
            const hiddenInput = document.getElementById('selected-variant-id');
            const summaryText = document.getElementById('selected-variant-summary');
            const errorText = document.getElementById('variant-error');
            const form = document.getElementById('add-to-cart-form');
            const qtyInput = document.getElementById('quantity');
            const mainPriceDisplay = document.getElementById('main-price-display');
            const orderUnitPrice = document.getElementById('order-unit-price');
            const subtotalDisplay = document.getElementById('subtotal-display');

            let currentPrice = {{ (int) $product->price }};

            const formatRupiah = (angka) => 'Rp ' + angka.toLocaleString('id-ID');

            const updateAllPrices = () => {
                const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
                mainPriceDisplay.textContent = formatRupiah(currentPrice);
                orderUnitPrice.textContent = formatRupiah(currentPrice);
                subtotalDisplay.textContent = formatRupiah(currentPrice * qty);
            };

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    // Reset style semua tombol
                    buttons.forEach((b) => {
                        b.classList.remove('border-roller-orange', 'bg-roller-orange/10', 'ring-1', 'ring-roller-orange');
                        b.classList.add('border-black/15', 'bg-white');
                    });

                    // Tandai tombol aktif
                    btn.classList.remove('border-black/15', 'bg-white');
                    btn.classList.add('border-roller-orange', 'bg-roller-orange/10', 'ring-1', 'ring-roller-orange');

                    // Isi input hidden & update ringkasan di Rincian Order
                    hiddenInput.value = btn.dataset.variantId;
                    summaryText.textContent = `${btn.dataset.variantLabel} (Stok: ${btn.dataset.variantStock})`;
                    errorText.classList.add('hidden');

                    // Update harga sesuai varian yang dipilih
                    currentPrice = parseInt(btn.dataset.variantPrice, 10);
                    updateAllPrices();
                });
            });

            // Validasi jika user klik Tambah ke keranjang sebelum memilih varian
            form.addEventListener('submit', (e) => {
                if (!hiddenInput.value) {
                    e.preventDefault();
                    errorText.classList.remove('hidden');
                    document.getElementById('variant-selector').scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });

            // Update otomatis subtotal saat jumlah diubah
            qtyInput.addEventListener('input', updateAllPrices);
        });
    </script>
@endsection