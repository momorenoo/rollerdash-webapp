@extends('layouts.admin')

@section('title', 'Inventory — Rollerdash')

@section('content')
    <div class="blade-style-001">
        <div>
            <p class="blade-style-002">Stock control</p>
            <h1 class="blade-style-003">Inventory.</h1>
            <p class="blade-style-004">Update stok per ukuran dan cek jejak perubahannya.</p>
        </div>
        <span class="blade-style-037">{{ $variants->total() }} variants</span>
    </div>

    <section class="blade-style-038">
        <div class="blade-style-039">
            <h2 class="blade-style-023">Stock by variant</h2>
            <p class="blade-style-024">Low-stock variants appear first.</p>
        </div>
        <form class="admin-inventory-search" method="GET" action="{{ route('admin.inventory.index') }}" role="search">
            <label class="admin-inventory-search__label" for="inventory-search">Cari item</label>
            <div class="admin-inventory-search__controls">
                <input
                    class="admin-inventory-search__input"
                    id="inventory-search"
                    name="search"
                    type="search"
                    value="{{ $search }}"
                    maxlength="100"
                    placeholder="Nama produk, kategori, SKU, ukuran, atau warna"
                    autocomplete="off"
                >
                <button class="admin-inventory-search__submit" type="submit">Cari</button>
                @if ($search !== '')
                    <a class="admin-inventory-search__reset" href="{{ route('admin.inventory.index') }}">Reset</a>
                @endif
            </div>
            <p class="admin-inventory-search__hint">Cari nama, kategori, SKU, ukuran, atau warna. Bisa gabungkan kata, misalnya "teana biru".</p>
        </form>
        @if ($variants->isEmpty())
            <p class="blade-style-026">
                @if ($search !== '')
                    Tidak ada item yang cocok dengan pencarian "{{ $search }}".
                @else
                    Belum ada produk di inventori.
                @endif
            </p>
        @else
            <form class="admin-inventory-batch" method="POST" action="{{ route('admin.inventory.update') }}">
                @csrf
                @method('PATCH')
                <div class="blade-style-027">
                    <table class="blade-style-040">
                        <thead class="blade-style-029">
                            <tr><th class="blade-style-041">Product</th><th class="blade-style-041">SKU / Variant</th><th class="blade-style-041">Available</th><th class="blade-style-041">Adjust stock</th></tr>
                        </thead>
                        <tbody class="blade-style-031">
                            @foreach ($variants as $variant)
                                <tr>
                                    <td class="blade-style-042">
                                        <p class="blade-style-023">{{ $variant->product->name }}</p>
                                        <p class="blade-style-024">{{ $variant->product->category }}</p>
                                    </td>
                                    <td class="blade-style-042">
                                        <p class="blade-style-043">{{ $variant->sku }}</p>
                                        <p class="blade-style-024">{{ $variant->size }} · {{ $variant->color }}</p>
                                    </td>
                                    <td class="blade-style-042">
                                        <span class="inventory-stock-badge blade-style-036 {{ $variant->stock <= $variant->low_stock_threshold ? 'inventory-stock-badge--low' : 'inventory-stock-badge--available' }}">{{ $variant->stock }} left</span>
                                        <p class="blade-style-044">Alert at {{ $variant->low_stock_threshold }}</p>
                                    </td>
                                    <td class="blade-style-042">
                                        <div class="blade-style-045">
                                            <input name="variants[{{ $loop->index }}][id]" type="hidden" value="{{ $variant->id }}">
                                            <label class="blade-style-046" for="stock-{{ $variant->id }}">Jumlah stok baru</label>
                                            <input class="blade-style-047" id="stock-{{ $variant->id }}" name="variants[{{ $loop->index }}][stock]" type="number" min="0" max="9999" value="{{ old('variants.'.$loop->index.'.stock', $variant->stock) }}" required>
                                            <label class="blade-style-046" for="reason-{{ $variant->id }}">Alasan perubahan</label>
                                            <select class="blade-style-048" id="reason-{{ $variant->id }}" name="variants[{{ $loop->index }}][reason]" required>
                                                <option value="restock" @selected(old('variants.'.$loop->index.'.reason', 'restock') === 'restock')>Restock</option>
                                                <option value="correction" @selected(old('variants.'.$loop->index.'.reason') === 'correction')>Koreksi</option>
                                            </select>
                                            <label class="blade-style-046" for="notes-{{ $variant->id }}">Catatan perubahan stok</label>
                                            <input class="blade-style-049" id="notes-{{ $variant->id }}" name="variants[{{ $loop->index }}][notes]" type="text" maxlength="500" value="{{ old('variants.'.$loop->index.'.notes') }}" placeholder="Catatan (opsional)">
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="admin-inventory-batch__actions">
                    <p class="admin-inventory-batch__hint">Perubahan baru diterapkan setelah tombol ini ditekan.</p>
                    <button class="admin-inventory-batch__submit" type="submit">Simpan semua perubahan</button>
                </div>
            </form>
        @endif
        <div class="blade-style-051">{{ $variants->links() }}</div>
    </section>

    <section class="blade-style-021">
        <div class="blade-style-039">
            <h2 class="blade-style-023">Recent stock movements</h2>
            <p class="blade-style-024">Riwayat perubahan stok terbaru.</p>
        </div>
        @if ($movements->isEmpty())
            <p class="blade-style-052">Belum ada perubahan stok.</p>
        @else
            <div class="blade-style-031">
                @foreach ($movements as $movement)
                    <div class="blade-style-053">
                        <div>
                            <p class="blade-style-054">{{ $movement->variant->product->name }} <span class="blade-style-055">· {{ $movement->variant->size }}</span></p>
                            <p class="blade-style-024">
                                {{ match ($movement->reason) {'order' => 'Pesanan', 'order_cancelled' => 'Pembatalan order', 'restock' => 'Restock', 'correction' => 'Koreksi stok', default => $movement->reason} }}
                                @if ($movement->notes) · {{ $movement->notes }} @endif
                                · {{ $movement->user?->name ?? 'Storefront' }}
                            </p>
                        </div>
                        <div class="blade-style-056">
                            <p class="blade-style-023 {{ $movement->quantity_change > 0 ? 'inventory-movement--increase' : 'inventory-movement--decrease' }}">{{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}</p>
                            <p class="blade-style-057">{{ $movement->created_at->format('d M Y · H:i') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
