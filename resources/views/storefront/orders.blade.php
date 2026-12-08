@extends('layouts.store')

@section('title', 'My Orders — Rollerdash')

@section('content')
    <section class="storefront-orders" aria-labelledby="storefront-orders-title">
        <div class="storefront-orders__glow" aria-hidden="true"></div>
        <div class="storefront-orders__content">
            <header class="storefront-orders__heading">
                <p class="storefront-orders__eyebrow">Your account</p>
                <h1 id="storefront-orders-title">My Orders</h1>
                <p>Lihat status dan detail pesanan Rollerdash kamu.</p>
            </header>

            @if ($orders->isEmpty())
                <div class="storefront-orders__empty">
                    <span class="storefront-orders__empty-mark" aria-hidden="true">RD</span>
                    <h2>Belum ada riwayat order</h2>
                    <p>Pesanan yang kamu buat akan muncul di sini.</p>
                    <a class="storefront-orders__action storefront-orders__action--primary" href="{{ route('storefront.index') }}">
                        Jelajahi katalog
                    </a>
                </div>
            @else
                <div class="storefront-orders__list">
                    @foreach ($orders as $order)
                        <article class="storefront-orders__card">
                            <header class="storefront-orders__card-header">
                                <div>
                                    <p class="storefront-orders__label">Order number</p>
                                    <h2>{{ $order->order_number }}</h2>
                                    <time datetime="{{ $order->created_at->toIso8601String() }}">
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </time>
                                </div>
                                <span class="status-badge {{ $order->status->badgeClass() }}">
                                    {{ $order->status->label() }}
                                </span>
                            </header>

                            <div class="storefront-orders__items">
                                @foreach ($order->items as $item)
                                    <div class="storefront-orders__item">
                                        <span>
                                            {{ $item->product_name }} · {{ $item->variant_label }}
                                            <span class="storefront-orders__quantity">× {{ $item->quantity }}</span>
                                        </span>
                                        <span class="storefront-orders__amount">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <footer class="storefront-orders__card-footer">
                                <p class="storefront-orders__total">
                                    <span>Total produk</span>
                                    <strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                                </p>
                                <div class="storefront-orders__actions">
                                    <a
                                        class="storefront-orders__action storefront-orders__action--primary"
                                        href="{{ route('customer.orders.show', $order) }}"
                                    >Lihat detail</a>
                                    <a
                                        class="storefront-orders__action storefront-orders__action--secondary"
                                        href="https://wa.me/{{ config('services.whatsapp.admin_number') }}?text={{ rawurlencode('Halo Admin Rollerdash, saya ingin menanyakan pesanan '.$order->order_number.'.') }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >Chat WhatsApp Admin</a>
                                </div>
                            </footer>
                        </article>
                    @endforeach
                </div>

                @if ($orders->hasPages())
                    <nav class="storefront-orders__pagination" aria-label="Order history pages">
                        {{ $orders->links() }}
                    </nav>
                @endif
            @endif
        </div>
    </section>
@endsection
