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

    <section class="product-show">
        <nav class="product-show__breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('storefront.index') }}">Shop</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('storefront.index') }}#shop">{{ $product->category }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $product->name }}</span>
        </nav>

        <div class="product-show__layout">
            <div class="product-show__gallery">
                <div class="product-show__media">
                    <div class="product-show__glow" aria-hidden="true"></div>
                    <span class="product-show__category">{{ $product->category }}</span>
                    @if ($product->image_path)
                        <img class="product-show__image" src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <img class="product-show__image product-show__image--fallback roller-skate-shadow" src="{{ asset('images/roller-skate.svg') }}" alt="Ilustrasi {{ $product->name }}">
                    @endif
                    <span class="product-show__mark">ROLLERDASH · PRODUCT VIEW</span>
                </div>
                <div class="product-show__note">
                    <span class="product-show__note-icon" aria-hidden="true">✳</span>
                    <div>
                        <p class="product-show__note-title">Made to keep you moving</p>
                        <p class="product-show__note-copy">{{ $product->tagline }}</p>
                    </div>
                </div>
            </div>

            <div class="product-show__details">
                <div class="product-show__meta">
                    <span class="product-show__eyebrow">THE GOOD STUFF</span>
                    @if ($product->variants->where('stock', '>', 0)->isNotEmpty())
                        <span class="product-show__availability product-show__availability--available"><span aria-hidden="true"></span>Ready to roll</span>
                    @else
                        <span class="product-show__availability product-show__availability--unavailable"><span aria-hidden="true"></span>Sold out</span>
                    @endif
                </div>
                <h1 class="product-show__title">{{ $product->name }}</h1>
                <p id="main-price-display" class="product-show__price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="product-show__description">{{ $product->description }}</p>

                <div class="product-show__variants" id="variant-selector">
                    @if ($isWheels)
                        <div class="product-show__variant-group">
                            <h2 class="product-show__section-title">Pilih ukuran</h2>
                            <div class="product-show__options" id="size-options">
                                @foreach ($uniqueSizes as $size)
                                    <button
                                        type="button"
                                        data-size="{{ $size }}"
                                        class="product-show__option size-btn"
                                        aria-pressed="false"
                                    >
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        @if ($hasColorOptions)
                            <div class="product-show__variant-group">
                                <h2 class="product-show__section-title">Pilih kekerasan</h2>
                                <div class="product-show__options" id="color-options">
                                    @foreach ($uniqueColors as $color)
                                        <button
                                            type="button"
                                            data-color="{{ $color }}"
                                            class="product-show__option color-btn"
                                            aria-pressed="false"
                                        >
                                            {{ $color }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <p id="variant-error" class="product-show__error hidden">
                            {{ $hasColorOptions ? 'Silakan pilih ukuran dan kekerasan terlebih dahulu sebelum menambah ke keranjang.' : 'Silakan pilih ukuran terlebih dahulu sebelum menambah ke keranjang.' }}
                        </p>
                    @else
                        @if ($hasColorOptions)
                            <div class="product-show__variant-group">
                                <h2 class="product-show__section-title">{{ $primaryLabel }}</h2>
                                <div class="product-show__options" id="color-options">
                                    @foreach ($uniqueColors as $color)
                                        <button
                                            type="button"
                                            data-color="{{ $color }}"
                                            class="product-show__option color-btn"
                                            aria-pressed="false"
                                        >
                                            {{ $color }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="product-show__variant-group">
                            <h2 class="product-show__section-title">{{ $secondaryLabel }}</h2>
                            <div class="product-show__options product-show__options--sizes" id="size-options">
                                @foreach ($uniqueSizes as $size)
                                    <button
                                        type="button"
                                        data-size="{{ $size }}"
                                        class="product-show__option size-btn"
                                        aria-pressed="false"
                                    >
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <p id="variant-error" class="product-show__error hidden">
                            {{ $hasColorOptions ? 'Silakan pilih warna dan ukuran terlebih dahulu sebelum menambah ke keranjang.' : 'Silakan pilih ukuran terlebih dahulu sebelum menambah ke keranjang.' }}
                        </p>
                    @endif
                </div>

                <div class="product-show__assurances">
                    <h2 class="product-show__section-title">Why Rollerdash?</h2>
                    <ul>
                        <li><span aria-hidden="true">✓</span>Barang dicek sebelum dikirim</li>
                        <li><span aria-hidden="true">✓</span>Konfirmasi ukuran dan stok langsung dengan tim</li>
                        <li><span aria-hidden="true">✓</span>Pembayaran dikonfirmasi manual setelah order</li>
                    </ul>
                </div>
            </div>

            <aside class="product-show__order">
                <header class="product-show__order-header">
                    <p class="product-show__order-eyebrow">YOUR NEXT RIDE</p>
                    <h2>Rincian order</h2>
                </header>
                <div class="product-show__summary">
                    <div>
                        <p class="product-show__summary-label">Produk</p>
                        <p class="product-show__summary-name">{{ $product->name }}</p>
                        <p id="selected-variant-summary" class="product-show__selected-variant">Belum ada varian dipilih</p>
                    </div>
                    <span id="order-unit-price" class="product-show__unit-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>

                <form id="add-to-cart-form" class="product-show__form" method="POST" action="{{ route('cart.items.store') }}">
                    @csrf
                    <input type="hidden" id="selected-variant-id" name="variant_id" value="" required>

                    <div class="product-show__quantity">
                        <label for="quantity">Jumlah</label>
                        <input id="quantity" type="number" name="quantity" value="1" min="1" max="20" required>
                    </div>
                    <div class="product-show__subtotal">
                        <span>Subtotal produk</span>
                        <span id="subtotal-display">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <p class="product-show__note-text">Ongkir dan pembayaran dikonfirmasi setelah tim menerima order.</p>
                    <button class="product-show__submit" type="submit" @disabled($product->variants->where('stock', '>', 0)->isEmpty())>Tambah ke keranjang</button>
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
                buttons.forEach((button) => {
                    const isActive = button === activeBtn;
                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-pressed', String(isActive));
                });
            };

            const syncAvailabilityAndVariant = () => {
                sizeBtns.forEach((btn) => {
                    const sizeVal = btn.dataset.size;
                    const matching = variants.filter((v) => v.size === sizeVal && (!hasColorOptions || !selectedColor || v.color === selectedColor));
                    const hasStock = matching.some((v) => v.stock > 0);

                    btn.disabled = !hasStock;
                    btn.classList.toggle('is-unavailable', !hasStock);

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