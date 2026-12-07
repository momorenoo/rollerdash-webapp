@extends('layouts.admin')

@section('title', 'Orders — Rollerdash')

@section('content')
    <div class="blade-style-001">
        <div>
            <p class="blade-style-002">Order management</p>
            <h1 class="blade-style-003">All orders.</h1>
            <p class="blade-style-004">Konfirmasi, proses, dan lacak order pelanggan.</p>
        </div>
        <span class="blade-style-037">{{ $orders->total() }} total orders</span>
    </div>

    <form class="admin-search admin-search--standalone" method="GET" action="{{ route('admin.orders.index') }}" role="search">
        <label class="admin-search__label" for="orders-search">Cari order</label>
        <div class="admin-search__controls">
            <input
                class="admin-search__input"
                id="orders-search"
                name="search"
                type="search"
                value="{{ $search }}"
                maxlength="100"
                placeholder="Nomor order, pelanggan, telepon, produk, atau SKU"
                autocomplete="off"
            >
            <button class="admin-search__submit" type="submit">Cari</button>
            @if ($search !== '')
                <a class="admin-search__reset" href="{{ route('admin.orders.index') }}">Reset</a>
            @endif
        </div>
        <p class="admin-search__hint">Cari berdasarkan nomor order, data pelanggan, status, nama produk, SKU, atau varian.</p>
    </form>

    <div class="blade-style-058">
        @forelse ($orders as $order)
            <article class="blade-style-059">
                <div class="blade-style-060">
                    <div>
                        <div class="blade-style-061">
                            <h2 class="blade-style-062">{{ $order->order_number }}</h2>
                            <span class="status-badge blade-style-036 {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
                        </div>
                        <p class="blade-style-063">{{ $order->created_at->format('d M Y · H:i') }}</p>
                    </div>
                    @if ($order->status->availableTransitions() !== [])
                        <form class="blade-style-064" method="POST" action="{{ route('admin.orders.update', $order) }}">
                            @csrf
                            @method('PATCH')
                            <label class="blade-style-046" for="status-{{ $order->id }}">Ubah status pesanan</label>
                            <select class="blade-style-065" id="status-{{ $order->id }}" name="status" required>
                                <option value="">Update status</option>
                                @foreach ($order->status->availableTransitions() as $status)
                                    <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                @endforeach
                            </select>
                            <button class="blade-style-066" type="submit">Save</button>
                        </form>
                    @endif
                </div>
                <div class="blade-style-067">
                    <div>
                        <p class="blade-style-068">Customer</p>
                        <p class="blade-style-069">{{ $order->customer_name }}</p>
                        <p class="blade-style-070">{{ $order->phone }}</p>
                        <p class="blade-style-071">{{ $order->shipping_address }}</p>
                        @if ($order->notes)
                            <p class="blade-style-072"><span class="blade-style-073">Catatan:</span> {{ $order->notes }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="blade-style-068">Items</p>
                        <ul class="blade-style-074">
                            @foreach ($order->items as $item)
                                <li class="blade-style-075">
                                    <span>{{ $item->product_name }} <span class="blade-style-076">· {{ $item->variant_label }} × {{ $item->quantity }}</span></span>
                                    <span class="blade-style-077">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="blade-style-078">
                        <p class="blade-style-068">Total produk</p>
                        <p class="blade-style-079">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                    </div>
                </div>
            </article>
        @empty
            <div class="blade-style-080">
                @if ($search !== '')
                    Tidak ada order yang cocok dengan pencarian "{{ $search }}".
                @else
                    Belum ada order.
                @endif
            </div>
        @endforelse
    </div>
    <div class="blade-style-081">{{ $orders->links() }}</div>
@endsection
