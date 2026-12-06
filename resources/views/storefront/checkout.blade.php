@extends('layouts.store')

@section('title', 'Checkout — Rollerdash')

@section('content')
    <section class="storefront-checkout blade-style-131">
        <p class="blade-style-132">Almost there</p>
        <h1 class="blade-style-133">Make it yours.</h1>
        @if ($items->isEmpty())
            <div class="blade-style-157">
                <p class="blade-style-023">Keranjangmu masih kosong.</p>
                <a class="blade-style-158" href="{{ route('storefront.index') }}#shop">Kembali ke shop →</a>
            </div>
        @else
            <div class="blade-style-159">
                <form class="blade-style-160" method="POST" action="{{ route('checkout.store') }}">
                    @csrf
                    <div>
                        <h2 class="blade-style-151">Data penerima</h2>
                        <p class="blade-style-070">Tim Rollerdash akan menghubungi untuk konfirmasi pesanan.</p>
                    </div>
                    <div>
                        <label class="blade-style-089" for="customer_name">Nama lengkap</label>
                        <input class="blade-style-090" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" autocomplete="name" required>
                        @error('customer_name') <p class="field-error blade-style-091">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="blade-style-089" for="customer_email">Email</label>
                        <input class="blade-style-090" id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', auth()->user()?->email) }}" autocomplete="email" required>
                        @error('customer_email') <p class="field-error blade-style-091">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="blade-style-089" for="phone">Nomor WhatsApp</label>
                        <input class="blade-style-090" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" required>
                        @error('phone') <p class="field-error blade-style-091">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="blade-style-089" for="shipping_address">Alamat pengiriman</label>
                        <textarea class="blade-style-090" id="shipping_address" name="shipping_address" rows="4" autocomplete="street-address" required>{{ old('shipping_address') }}</textarea>
                        @error('shipping_address') <p class="field-error blade-style-091">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="blade-style-089" for="notes">Catatan <span class="blade-style-055">(opsional)</span></label>
                        <textarea class="blade-style-090" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                    </div>
                    <button class="blade-style-161" type="submit">Kirim pesanan · Rp {{ number_format($total, 0, ',', '.') }}</button>
                    <p class="blade-style-162">Stok akan ditahan saat pesanan dibuat. Pembayaran dikonfirmasi manual oleh tim Rollerdash.</p>
                </form>
                <aside class="blade-style-163">
                    <h2 class="blade-style-164">Your order</h2>
                    <div class="blade-style-165">
                        @foreach ($items as $item)
                            <div class="blade-style-166">
                                <div>
                                    <p class="blade-style-073">{{ $item['variant']->product->name }}</p>
                                    <p class="blade-style-167">EU {{ $item['variant']->size }} · Qty {{ $item['quantity'] }}</p>
                                </div>
                                <span class="blade-style-077">Rp {{ number_format($item['line_total'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="blade-style-168">
                        <span>Total produk</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <a class="blade-style-169" href="{{ route('cart.index') }}">← Edit keranjang</a>
                </aside>
            </div>
        @endif
    </section>
@endsection
