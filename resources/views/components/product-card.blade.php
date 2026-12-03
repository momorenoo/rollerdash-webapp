@props(['product'])

<article class="product-card" data-product-category="{{ $product->category }}">
    <a class="product-card__media" href="{{ route('products.show', $product) }}" aria-label="View {{ $product->name }}">
        <div class="product-card__studio-light" aria-hidden="true"></div>
        @if ($product->image_path)
            <img class="product-card__image product-card__image--cover" src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
        @else
            <img class="product-card__image product-card__image--contain" src="{{ asset('images/roller-skate.svg') }}" alt="">
        @endif
        <span class="product-card__category">{{ $product->category }}</span>
        @if ($product->variants->isNotEmpty())
            <span class="product-card__stock product-card__stock--available" aria-label="In stock">
                <span aria-hidden="true"></span>In stock
            </span>
        @else
            <span class="product-card__stock product-card__stock--unavailable" aria-label="Out of stock">
                <span aria-hidden="true"></span>Sold out
            </span>
        @endif
    </a>
    <div class="product-card__footer">
        <div class="product-card__details">
            <a class="product-card__name" href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
            <p class="product-card__price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        </div>
    </div>
</article>
