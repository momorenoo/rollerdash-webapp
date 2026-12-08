@extends('layouts.store')

@section('title', 'Keranjang — Rollerdash')

@section('content')
    <section class="storefront-cart blade-style-131">
        <p class="blade-style-132">Your picks</p>
        <h1 class="blade-style-133">Your bag.</h1>
        @if ($items->isEmpty())
            <div class="blade-style-134">
                <p class="blade-style-135">Nothing in your bag yet.</p>
                <p class="blade-style-136">Ada banyak ride seru yang menunggu.</p>
                <a class="blade-style-137" href="{{ route('storefront.index') }}#shop">Explore the shop</a>
            </div>
        @else
            <div class="blade-style-138">
                <div class="blade-style-139">
                    @foreach ($items as $item)
                        @php($variant = $item['variant'])
                        <article class="blade-style-140">
                            <div class="blade-style-141" data-skeleton-media="image">
                                @if ($variant->product->image_path)
                                    <img class="blade-style-223" src="{{ asset($variant->product->image_path) }}" alt="{{ $variant->product->name }}">
                                @else
                                    <img class="roller-skate-shadow blade-style-224" src="{{ asset('images/roller-skate.svg') }}" alt="Ilustrasi {{ $variant->product->name }}">
                                @endif
                            </div>
                            <div class="blade-style-143">
                                <a class="blade-style-144" href="{{ route('products.show', $variant->product) }}">{{ $variant->product->name }}</a>
                                <p class="blade-style-070">{{ $variant->size }} · {{ $variant->color }} · SKU {{ $variant->sku }}</p>
                                <p class="blade-style-145">Rp {{ number_format($variant->product->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="blade-style-146">
                                <form class="blade-style-045" method="POST" action="{{ route('cart.items.update', $variant) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="blade-style-046" for="quantity-{{ $variant->id }}">Jumlah {{ $variant->product->name }}</label>
                                    <input class="blade-style-147" id="quantity-{{ $variant->id }}" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ min(20, $variant->stock) }}">
                                    <button class="blade-style-148" type="submit">Update</button>
                                </form>
                                <form method="POST" action="{{ route('cart.items.destroy', $variant) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="blade-style-149" type="submit">Remove</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
                <aside class="blade-style-150">
                    <h2 class="blade-style-151">Order summary</h2>
                    <div class="blade-style-152">
                        <span class="blade-style-153">Subtotal</span>
                        <span class="blade-style-023">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <p class="blade-style-154">Ongkir dan konfirmasi pembayaran akan dibicarakan setelah pesanan dikirim.</p>
                    <a class="blade-style-155" href="{{ route('checkout.create') }}">Checkout <span class="blade-style-006">↗</span></a>
                    <a class="blade-style-156" href="{{ route('storefront.index') }}#shop">Continue shopping</a>
                </aside>
            </div>
        @endif
    </section>
@endsection
