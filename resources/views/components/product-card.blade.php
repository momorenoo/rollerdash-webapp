@props(['product'])

@php
    $inStock = $product->variants->where('stock', '>', 0)->isNotEmpty();
    $isContain = str_contains(strtolower($product->category), 'wheels') || ! $product->image_path;
    $category = strtolower($product->category);
@endphp

<article
    class="product-card"
    data-category="{{ $category }}"
    data-product-category="{{ $product->category }}"
>
    <a href="{{ route('products.show', $product) }}" class="product-card__link" aria-label="Lihat detail {{ $product->name }}">
        <div class="product-card__shot">
            @if ($product->image_path)
                <img
                    src="{{ asset($product->image_path) }}"
                    alt="{{ $product->name }}"
                    class="product-card__image {{ $isContain ? 'product-card__image--contain' : 'product-card__image--cover' }}"
                    loading="lazy"
                >
            @else
                <img
                    src="{{ asset('images/roller-skate.svg') }}"
                    alt="{{ $product->name }}"
                    class="product-card__image product-card__image--contain"
                    loading="lazy"
                >
            @endif
        </div>

        <span class="product-card__stock {{ $inStock ? '' : 'product-card__stock--unavailable' }}" aria-label="{{ $inStock ? 'In stock' : 'Sold out' }}">
            <span aria-hidden="true"></span>
            {{ $inStock ? 'In stock' : 'Sold out' }}
        </span>

        <div class="product-card__glass">
            <p class="product-card__brand">ROLLERDASH · {{ $product->category }}</p>
            <h3 class="product-card__name">{{ $product->name }}</h3>
            <div class="product-card__row">
                <span class="product-card__price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <span class="product-card__cta">View <span aria-hidden="true">→</span></span>
            </div>
        </div>
    </a>
</article>
