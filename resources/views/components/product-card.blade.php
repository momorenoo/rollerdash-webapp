@props(['product'])

<article class="group overflow-hidden rounded-[1.5rem] border border-black/10 bg-white">
    <a class="relative block aspect-[4/3] overflow-hidden bg-roller-sand" href="{{ route('products.show', $product) }}">
        <div class="product-card-glow absolute inset-0"></div>
        @if ($product->image_path)
            <img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
        @else
            <img class="absolute inset-0 m-auto h-[82%] w-[82%] object-contain transition duration-500 group-hover:scale-105" src="{{ asset('images/roller-skate.svg') }}" alt="">
        @endif
        <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em]">{{ $product->category }}</span>
    </a>
    <div class="p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <a class="font-bold tracking-tight hover:text-roller-orange" href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                <p class="mt-1 text-sm text-black/55">{{ $product->tagline }}</p>
            </div>
            <p class="shrink-0 text-sm font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        </div>
    </div>
</article>
