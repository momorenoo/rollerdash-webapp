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
        @if ($variants->isEmpty())
            <p class="blade-style-026">Belum ada produk di inventori.</p>
        @else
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
                                    <p class="blade-style-024">EU {{ $variant->size }} · {{ $variant->color }}</p>
                                </td>
                                <td class="blade-style-042">
                                    <span class="inventory-stock-badge blade-style-036 {{ $variant->stock <= $variant->low_stock_threshold ? 'inventory-stock-badge--low' : 'inventory-stock-badge--available' }}">{{ $variant->stock }} left</span>
                                    <p class="blade-style-044">Alert at {{ $variant->low_stock_threshold }}</p>
                                </td>
                                <td class="blade-style-042">
                                    <form class="blade-style-045" method="POST" action="{{ route('admin.inventory.update', $variant) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label class="blade-style-046" for="stock-{{ $variant->id }}">Jumlah stok baru</label>
                                        <input class="blade-style-047" id="stock-{{ $variant->id }}" name="stock" type="number" min="0" max="9999" value="{{ $variant->stock }}" required>
                                        <label class="blade-style-046" for="reason-{{ $variant->id }}">Alasan perubahan</label>
                                        <select class="blade-style-048" id="reason-{{ $variant->id }}" name="reason" required>
                                            <option value="restock">Restock</option>
                                            <option value="correction">Koreksi</option>
                                        </select>
                                        <label class="blade-style-046" for="notes-{{ $variant->id }}">Catatan perubahan stok</label>
                                        <input class="blade-style-049" id="notes-{{ $variant->id }}" name="notes" type="text" maxlength="500" placeholder="Catatan (opsional)">
                                        <button class="blade-style-050" type="submit">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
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
                            <p class="blade-style-054">{{ $movement->variant->product->name }} <span class="blade-style-055">· EU {{ $movement->variant->size }}</span></p>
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
