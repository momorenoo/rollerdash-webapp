@extends('layouts.store')

@section('title', $product->name.' — Rollerdash')

@section('content')
    @php
        $isWheels = str_contains(strtolower($product->category), 'wheels');

        $primaryLabel = match (true) {
            str_contains(strtolower($product->category), 'frames') => 'Pilih warna frame',
            str_contains(strtolower($product->category), 'helmets') => 'Pilih warna helm',
            default => 'Pilih warna',
        };

        $secondaryLabel = match (true) {
            str_contains(strtolower($product->category), 'frames') => 'Pilih ukuran frame',
            str_contains(strtolower($product->category), 'helmets') => 'Pilih ukuran helm',
            default => 'Pilih ukuran',
        };

        // Filter nilai kosong/null agar tidak muncul tombol kosong
        $uniqueColors = $product->variants
            ->pluck('color')
            ->filter(fn ($c) => filled($c) && strtolower(trim($c)) !== 'standard')
            ->unique()
            ->values();

        $uniqueSizes = $product->variants
            ->pluck('size')
            ->filter(fn ($s) => filled($s))
            ->unique()
            ->values();

        $hasColorOptions = $uniqueColors->isNotEmpty();

        $variantsJson = $product->variants->map(fn ($v) => [
            'id' => $v->id,
            'color' => filled($v->color) && strtolower(trim($v->color)) !== 'standard' ? $v->color : '',
            'size' => $v->size,
            'stock' => $v->stock,
            'price' => $v->effective_price,
        ])->values();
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

            {{-- Kolom Tengah: Info & Pilihan Varian --}}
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

                <div class="blade-style-241 space-y-4" id="variant-selector">
                    @if ($isWheels)
                        {{-- Khusus Wheels: Ukuran dulu, baru Kekerasan (jika ada) --}}
                        <div>
                            <h2 class="blade-style-173">Pilih ukuran</h2>
                            <div class="mt-2.5 flex flex-wrap gap-2" id="size-options">
                                @foreach ($uniqueSizes as $size)
                                    <button
                                        type="button"
                                        data-size="{{ $size }}"
                                        class="size-btn cursor-pointer rounded-xl border border-black/15 bg-white px-4 py-2 text-xs font-bold text-roller-ink transition hover:border-roller-orange"
                                    >
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        @if ($hasColorOptions)
                            <div>
                                <h2 class="blade-style-173">Pilih kekerasan</h2>
                                <div class="mt-2.5 flex flex-wrap gap-2" id="color-options">
                                    @foreach ($uniqueColors as $color)
                                        <button
                                            type="button"
                                            data-color="{{ $color }}"
                                            class="color-btn cursor-pointer rounded-xl border border-black/15 bg-white px-4 py-2 text-xs font-bold text-roller-ink transition hover:border-roller-orange"
                                        >
                                            {{ $color }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <p id="variant-error" class="hidden text-xs font-semibold text-roller-red">
                            {{ $hasColorOptions ? 'Silakan pilih ukuran dan kekerasan terlebih dahulu sebelum menambah ke keranjang.' : 'Silakan pilih ukuran terlebih dahulu sebelum menambah ke keranjang.' }}
                        </p>
                    @else
                        {{-- Boots, Frames, Helmets: Warna tampil hanya jika tersedia --}}
                        @if ($hasColorOptions)
                            <div>
                                <h2 class="blade-style-173">{{ $primaryLabel }}</h2>
                                <div class="mt-2.5 flex flex-wrap gap-2" id="color-options">
                                    @foreach ($uniqueColors as $color)
                                        <button
                                            type="button"
                                            data-color="{{ $color }}"
                                            class="color-btn cursor-pointer rounded-xl border border-black/15 bg-white px-4 py-2 text-xs font-bold text-roller-ink transition hover:border-roller-orange"
                                        >
                                            {{ $color }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div>
                            <h2 class="blade-style-173">{{ $secondaryLabel }}</h2>
                            <div class="mt-2.5 grid grid-cols-1 gap-2 sm:grid-cols-2" id="size-options">
                                @foreach ($uniqueSizes as $size)
                                    <button
                                        type="button"
                                        data-size="{{ $size }}"
                                        class="size-btn cursor-pointer rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-left text-xs font-bold text-roller-ink transition hover:border-roller-orange"
                                    >
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <p id="variant-error" class="hidden text-xs font-semibold text-roller-red">
                            {{ $hasColorOptions ? 'Silakan pilih warna dan ukuran terlebih dahulu sebelum menambah ke keranjang.' : 'Silakan pilih ukuran terlebih dahulu sebelum menambah ke keranjang.' }}
                        </p>
                    @endif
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

            {{-- Kolom Kanan: Rincian Order --}}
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
            const variants = @json($variantsJson);
            const isWheels = @json($isWheels);
            const hasColorOptions = @json($hasColorOptions);
            const colorBtns = document.querySelectorAll('.color-btn');
            const sizeBtns = document.querySelectorAll('.size-btn');
            const hiddenInput = document.getElementById('selected-variant-id');
            const summaryText = document.getElementById('selected-variant-summary');
            const errorText = document.getElementById('variant-error');
            const form = document.getElementById('add-to-cart-form');
            const qtyInput = document.getElementById('quantity');
            const mainPriceDisplay = document.getElementById('main-price-display');
            const orderUnitPrice = document.getElementById('order-unit-price');
            const subtotalDisplay = document.getElementById('subtotal-display');

            let selectedColor = hasColorOptions ? null : '';
            let selectedSize = null;
            let currentPrice = {{ (int) $product->price }};

            const formatRupiah = (angka) => 'Rp ' + angka.toLocaleString('id-ID');

            const updateAllPrices = () => {
                const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
                mainPriceDisplay.textContent = formatRupiah(currentPrice);
                orderUnitPrice.textContent = formatRupiah(currentPrice);
                subtotalDisplay.textContent = formatRupiah(currentPrice * qty);
            };

            const setActiveStyle = (buttons, activeBtn) => {
                buttons.forEach((b) => {
                    b.classList.remove('border-roller-orange', 'bg-roller-orange/10', 'ring-1', 'ring-roller-orange');
                    b.classList.add('border-black/15', 'bg-white');
                });
                if (activeBtn) {
                    activeBtn.classList.remove('border-black/15', 'bg-white');
                    activeBtn.classList.add('border-roller-orange', 'bg-roller-orange/10', 'ring-1', 'ring-roller-orange');
                }
            };

            const syncAvailabilityAndVariant = () => {
                sizeBtns.forEach((btn) => {
                    const sizeVal = btn.dataset.size;
                    const matching = variants.filter((v) => v.size === sizeVal && (!hasColorOptions || !selectedColor || v.color === selectedColor));
                    const hasStock = matching.some((v) => v.stock > 0);

                    btn.disabled = !hasStock;
                    btn.classList.toggle('opacity-40', !hasStock);
                    btn.classList.toggle('cursor-not-allowed', !hasStock);
                    btn.classList.toggle('bg-stone-100', !hasStock);

                    if (!hasStock && selectedSize === sizeVal) {
                        selectedSize = null;
                        setActiveStyle(sizeBtns, null);
                    }
                });

                const isReady = hasColorOptions ? (selectedColor && selectedSize) : Boolean(selectedSize);

                if (isReady) {
                    const match = variants.find((v) =>
                        (!hasColorOptions || v.color === selectedColor) &&
                        v.size === selectedSize &&
                        v.stock > 0
                    );
                    if (match) {
                        hiddenInput.value = match.id;
                        summaryText.textContent = match.color
                            ? `${match.size} · ${match.color} (Stok: ${match.stock})`
                            : `${match.size} (Stok: ${match.stock})`;
                        errorText.classList.add('hidden');
                        currentPrice = parseInt(match.price, 10);
                        updateAllPrices();
                        return;
                    }
                }

                hiddenInput.value = '';
                if (hasColorOptions && selectedColor && !selectedSize) {
                    summaryText.textContent = isWheels
                        ? `Kekerasan: ${selectedColor} — pilih ukuran`
                        : `Warna: ${selectedColor} — pilih ukuran`;
                } else if (hasColorOptions && !selectedColor && selectedSize) {
                    summaryText.textContent = isWheels
                        ? `Ukuran: ${selectedSize} — pilih kekerasan`
                        : `Ukuran: ${selectedSize} — pilih warna`;
                } else {
                    summaryText.textContent = 'Belum ada varian dipilih';
                }
            };

            colorBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    selectedColor = btn.dataset.color;
                    setActiveStyle(colorBtns, btn);
                    syncAvailabilityAndVariant();
                });
            });

            sizeBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (btn.disabled) return;
                    selectedSize = btn.dataset.size;
                    setActiveStyle(sizeBtns, btn);
                    syncAvailabilityAndVariant();
                });
            });

            form.addEventListener('submit', (e) => {
                if (!hiddenInput.value) {
                    e.preventDefault();
                    errorText.classList.remove('hidden');
                    document.getElementById('variant-selector').scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });

            qtyInput.addEventListener('input', updateAllPrices);
            syncAvailabilityAndVariant();
        });
    </script>
@endsection