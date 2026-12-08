@extends('layouts.store')

@section('title', 'Order '.$order->order_number.' — Rollerdash')

@section('content')
    <section class="storefront-order-confirmation">
        <div class="storefront-order-confirmation__mark" aria-hidden="true">✓</div>
        <p class="storefront-order-confirmation__eyebrow">Order received</p>
        <h1 class="storefront-order-confirmation__title">You’re on your way.</h1>
        <p class="storefront-order-confirmation__message">Pesananmu sudah tercatat. Konfirmasi stok, ongkir, dan pembayaran akan dilakukan melalui WhatsApp Admin.</p>
        @if (session()->has('whatsapp_redirect_url'))
            <p class="storefront-order-confirmation__message" role="status">
                Halaman ini sedang mengarahkanmu ke WhatsApp Admin. Jika tidak terbuka, gunakan tombol di bawah.
            </p>
            <script>
                window.setTimeout(() => {
                    window.location.assign({{ Illuminate\Support\Js::from(session('whatsapp_redirect_url')) }});
                }, 1300);
            </script>
        @endif
        <div class="storefront-order-confirmation__card">
            <div class="storefront-order-confirmation__header">
                <div>
                    <p class="storefront-order-confirmation__label">Order number</p>
                    <p class="storefront-order-confirmation__number">{{ $order->order_number }}</p>
                </div>
                <span class="status-badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
            </div>
            <div class="storefront-order-confirmation__items">
                @foreach ($order->items as $item)
                    <div class="storefront-order-confirmation__item">
                        <span>{{ $item->product_name }} · {{ $item->variant_label }} <span class="storefront-order-confirmation__quantity">× {{ $item->quantity }}</span></span>
                        <span class="storefront-order-confirmation__amount">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="storefront-order-confirmation__total">
                <span>Total produk</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        <a
            class="storefront-order-confirmation__link"
            href="{{ $whatsappRedirectUrl }}"
            target="_blank"
            rel="noopener noreferrer"
        >Lanjut ke WhatsApp Admin</a>
        <a class="storefront-order-confirmation__link" href="{{ route('storefront.index') }}">Back to the shop</a>
    </section>
@endsection
