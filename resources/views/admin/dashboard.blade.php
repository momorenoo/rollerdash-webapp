@extends('layouts.admin')

@section('title', 'Overview — Rollerdash')

@section('content')
    <div class="admin-dashboard">
        <header class="admin-dashboard__heading">
            <div>
                <p class="admin-dashboard__eyebrow">Store overview</p>
                <h1 class="admin-dashboard__title">Store overview.</h1>
            </div>
            <p class="admin-dashboard__date">{{ now()->format('l, d F Y') }}</p>
        </header>

        <div class="admin-dashboard__grid">
            <aside class="admin-dashboard__side" aria-label="Store metrics and shortcuts">
                <article class="admin-dashboard__stat admin-glass">
                    <div class="admin-dashboard__stat-top">
                        <p class="admin-dashboard__stat-label">Pesanan hari ini</p>
                        <span class="admin-dashboard__stat-tag">Hari ini</span>
                    </div>
                    <p class="admin-dashboard__stat-value">{{ number_format($ordersToday) }}</p>
                    <p class="admin-dashboard__stat-note">Order masuk hari ini</p>
                </article>

                <article class="admin-dashboard__stat admin-glass">
                    <div class="admin-dashboard__stat-top">
                        <p class="admin-dashboard__stat-label">Perlu diproses</p>
                        <span class="admin-dashboard__stat-tag admin-dashboard__stat-tag--alert">Aksi</span>
                    </div>
                    <p class="admin-dashboard__stat-value">{{ number_format($pendingOrders) }}</p>
                    <p class="admin-dashboard__stat-note">Menunggu konfirmasi admin</p>
                </article>

                <a class="admin-dashboard__stat admin-dashboard__stat--link admin-glass" href="{{ route('admin.inventory.index') }}">
                    <div class="admin-dashboard__stat-top">
                        <p class="admin-dashboard__stat-label">Stok menipis</p>
                        <span class="admin-dashboard__stat-tag admin-dashboard__stat-tag--alert">Periksa</span>
                    </div>
                    <p class="admin-dashboard__stat-value">{{ number_format($lowStockCount) }}</p>
                    <span class="admin-dashboard__stat-note">Lihat persediaan <span aria-hidden="true">→</span></span>
                </a>

            </aside>

            <section class="admin-dashboard__center" aria-label="Revenue and store actions">
                <article class="admin-dashboard__revenue admin-glass" aria-labelledby="admin-dashboard-revenue-title">
                    <div class="admin-dashboard__revenue-top">
                        <div>
                            <p class="admin-dashboard__eyebrow">Rollerdash · Store pulse</p>
                            <h2 id="admin-dashboard-revenue-title" class="admin-dashboard__revenue-title">Omzet selesai bulan ini</h2>
                        </div>
                        <span class="admin-dashboard__revenue-mark" aria-hidden="true">RD</span>
                    </div>
                    <p class="admin-dashboard__revenue-value">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                    <div class="admin-dashboard__revenue-footer">
                        <span class="admin-dashboard__revenue-dot" aria-hidden="true"></span>
                        <p>Dari order yang sudah selesai</p>
                    </div>
                    <span class="admin-dashboard__revenue-glow" aria-hidden="true"></span>
                </article>

                <section class="admin-dashboard__sales admin-glass" aria-labelledby="admin-dashboard-sales-title">
                    <div class="admin-dashboard__sales-heading">
                        <div>
                            <p class="admin-dashboard__eyebrow">Product performance</p>
                            <h2 id="admin-dashboard-sales-title" class="admin-dashboard__panel-title">Produk paling banyak dibeli</h2>
                        </div>
                        <span class="admin-dashboard__sales-tag">Order non-batal</span>
                    </div>

                    @if ($topProducts->isEmpty())
                        <p class="admin-dashboard__empty admin-dashboard__sales-empty">Belum ada data penjualan untuk ditampilkan.</p>
                    @else
                        @php($topProduct = $topProducts->first())

                        <div class="admin-dashboard__sales-chart">
                            <svg viewBox="0 0 220 120" role="img" aria-labelledby="admin-dashboard-sales-chart-title admin-dashboard-sales-chart-description">
                                <title id="admin-dashboard-sales-chart-title">Grafik produk terlaris</title>
                                <desc id="admin-dashboard-sales-chart-description">{{ $topProduct->product_name }} terjual sebanyak {{ number_format((int) $topProduct->units_sold) }} unit, {{ number_format($topProductShare, 1, ',', '.') }}% dari total unit di order yang tidak dibatalkan.</desc>
                                <path class="admin-dashboard__sales-track" d="M 12 108 A 98 98 0 0 1 208 108" pathLength="100" />
                                <path class="admin-dashboard__sales-progress" d="M 12 108 A 98 98 0 0 1 208 108" pathLength="100" stroke-dasharray="{{ $topProductShare }} 100" />
                            </svg>
                            <div class="admin-dashboard__sales-chart-copy">
                                <p class="admin-dashboard__sales-chart-label">Produk terlaris</p>
                                <p class="admin-dashboard__sales-chart-name">{{ $topProduct->product_name }}</p>
                                <p class="admin-dashboard__sales-chart-units">{{ number_format((int) $topProduct->units_sold) }} unit terjual</p>
                            </div>
                        </div>
                        <p class="admin-dashboard__sales-share">{{ number_format($topProductShare, 1, ',', '.') }}% dari unit di order non-batal</p>

                        <ol class="admin-dashboard__sales-list" aria-label="Peringkat produk berdasarkan unit terjual">
                            @foreach ($topProducts as $product)
                                <li class="admin-dashboard__sales-item">
                                    <span class="admin-dashboard__sales-rank" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="admin-dashboard__sales-name">{{ $product->product_name }}</span>
                                    <span class="admin-dashboard__sales-units">{{ number_format((int) $product->units_sold) }} unit</span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </section>
            </section>

            <section class="admin-dashboard__activity admin-glass" aria-labelledby="admin-dashboard-activity-title">
                <div class="admin-dashboard__activity-heading">
                    <div>
                        <p class="admin-dashboard__eyebrow">Store activity</p>
                        <h2 id="admin-dashboard-activity-title" class="admin-dashboard__panel-title">Riwayat transaksi</h2>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" aria-label="Lihat semua pesanan">↗</a>
                </div>

                @if ($recentOrders->isEmpty())
                    <p class="admin-dashboard__empty">Belum ada pesanan. Order baru akan muncul di sini.</p>
                @else
                    <div class="admin-dashboard__transactions">
                        @foreach ($recentOrders as $order)
                            <article class="admin-dashboard__transaction">
                                <div class="admin-dashboard__transaction-main">
                                    <span class="admin-dashboard__transaction-icon" aria-hidden="true">RD</span>
                                    <div class="admin-dashboard__transaction-copy">
                                        <p class="admin-dashboard__transaction-customer">{{ $order->customer_name }}</p>
                                        <p class="admin-dashboard__transaction-meta">{{ $order->order_number }}</p>
                                        <p class="admin-dashboard__transaction-meta">{{ $order->created_at->format('d M Y · H:i') }}</p>
                                    </div>
                                </div>
                                <div class="admin-dashboard__transaction-total">
                                    <p>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                                    <span class="admin-dashboard__status {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
