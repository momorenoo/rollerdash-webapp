@extends('layouts.admin')

@section('title', 'Overview — Rollerdash')

@section('content')
    <div class="blade-style-001">
        <div>
            <p class="blade-style-002">{{ now()->format('l, d F Y') }}</p>
            <h1 class="blade-style-003">Store overview.</h1>
            <p class="blade-style-004">A quick look at how the shop is rolling.</p>
        </div>
        <a class="blade-style-005" href="{{ route('admin.orders.index') }}">Manage orders <span class="blade-style-006">↗</span></a>
    </div>

    <section class="blade-style-007">
        <article class="blade-style-008">
            <div class="blade-style-009">
                <p class="blade-style-010">Pesanan hari ini</p><span class="blade-style-011">↗</span>
            </div>
            <p class="blade-style-012">{{ number_format($ordersToday) }}</p>
            <p class="blade-style-013">Order masuk hari ini</p>
        </article>
        <article class="blade-style-008">
            <div class="blade-style-009">
                <p class="blade-style-010">Perlu diproses</p><span class="dashboard-metric-icon blade-style-014">◷</span>
            </div>
            <p class="blade-style-012">{{ number_format($pendingOrders) }}</p>
            <p class="blade-style-013">Menunggu konfirmasi admin</p>
        </article>
        <article class="blade-style-008">
            <div class="blade-style-009">
                <p class="blade-style-010">Stok menipis</p><span class="dashboard-metric-icon dashboard-metric-icon--alert blade-style-014">!</span>
            </div>
            <p class="blade-style-012">{{ number_format($lowStockCount) }}</p>
            <a class="blade-style-015" href="{{ route('admin.inventory.index') }}">Lihat persediaan →</a>
        </article>
        <article class="blade-style-016">
            <div class="blade-style-009">
                <p class="blade-style-017">Omzet selesai bulan ini</p><span class="blade-style-018">↗</span>
            </div>
            <p class="blade-style-019">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
            <p class="blade-style-020">Dari order berstatus selesai</p>
        </article>
    </section>

    <section class="blade-style-021">
        <div class="blade-style-022">
            <div>
                <h2 class="blade-style-023">Latest orders</h2>
                <p class="blade-style-024">Pesanan terbaru dari storefront</p>
            </div>
            <a class="blade-style-025" href="{{ route('admin.orders.index') }}">All orders →</a>
        </div>
        @if ($recentOrders->isEmpty())
            <p class="blade-style-026">Belum ada pesanan. Order baru akan muncul di sini.</p>
        @else
            <div class="blade-style-027">
                <table class="blade-style-028">
                    <thead class="blade-style-029">
                        <tr><th class="blade-style-030">Order</th><th class="blade-style-030">Customer</th><th class="blade-style-030">Items</th><th class="blade-style-030">Total</th><th class="blade-style-030">Status</th></tr>
                    </thead>
                    <tbody class="blade-style-031">
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td class="blade-style-032">{{ $order->order_number }}<p class="blade-style-033">{{ $order->created_at->format('d M, H:i') }}</p></td>
                                <td class="blade-style-034">{{ $order->customer_name }}</td>
                                <td class="blade-style-034">{{ $order->items->sum('quantity') }} item</td>
                                <td class="blade-style-035">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                <td class="blade-style-034"><span class="status-badge blade-style-036 {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
