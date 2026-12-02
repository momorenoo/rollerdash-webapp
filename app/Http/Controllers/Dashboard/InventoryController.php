<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    public function index(): View
    {
        $variants = ProductVariant::query()
            ->with('product')
            ->orderBy('stock')
            ->orderBy('id')
            ->paginate(20);
        $movements = StockMovement::query()
            ->with(['variant.product', 'user'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.inventory.index', [
            'variants' => $variants,
            'movements' => $movements,
        ]);
    }

    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'reason' => ['required', Rule::in(['restock', 'correction'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $variant, $validated): void {
            $lockedVariant = ProductVariant::query()
                ->whereKey($variant->id)
                ->lockForUpdate()
                ->firstOrFail();
            $newStock = (int) $validated['stock'];
            $quantityChange = $newStock - $lockedVariant->stock;

            if ($quantityChange === 0) {
                throw ValidationException::withMessages([
                    'stock' => 'Jumlah stok tidak berubah.',
                ]);
            }

            if ($validated['reason'] === 'restock' && $quantityChange < 0) {
                throw ValidationException::withMessages([
                    'reason' => 'Pilih koreksi stok untuk mengurangi jumlah persediaan.',
                ]);
            }

            $lockedVariant->update(['stock' => $newStock]);

            StockMovement::create([
                'product_variant_id' => $lockedVariant->id,
                'user_id' => $request->user()->id,
                'quantity_change' => $quantityChange,
                'reason' => $validated['reason'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return back()->with('success', 'Stok dan riwayat persediaan berhasil diperbarui.');
    }
}
