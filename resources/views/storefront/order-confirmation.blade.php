@extends('layouts.store')

@section('title', 'Order '.$order->order_number.' — Rollerdash')

@section('content')
    <section class="blade-style-205">
        <div class="blade-style-206">✓</div>
        <p class="blade-style-207">Order received</p>
        <h1 class="blade-style-208">You’re on your way.</h1>
        <p class="blade-style-209">Pesananmu sudah masuk. Tim kami akan menghubungi lewat WhatsApp untuk konfirmasi stok, ongkir, dan pembayaran.</p>
        <div class="blade-style-210">
            <div class="blade-style-211">
                <div>
                    <p class="blade-style-212">Order number</p>
                    <p class="blade-style-213">{{ $order->order_number }}</p>
                </div>
                <span class="status-badge blade-style-036 {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
            </div>
            <div class="blade-style-214">
                @foreach ($order->items as $item)
                    <div class="blade-style-166">
                        <span>{{ $item->product_name }} · {{ $item->variant_label }} <span class="blade-style-076">× {{ $item->quantity }}</span></span>
                        <span class="blade-style-077">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="blade-style-168">
                <span>Total produk</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        <a class="blade-style-215" href="{{ route('storefront.index') }}">Back to the shop</a>
    </section>
@endsection
