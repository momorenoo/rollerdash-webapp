<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        $variantQuery = ProductVariant::query()->with('product');

        if ($search !== '') {
            $searchTerms = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            foreach ($searchTerms as $searchTerm) {
                $matchesSearchTerm = static function (Builder $query, string $column) use ($searchTerm): void {
                    $query->where(function (Builder $termQuery) use ($column, $searchTerm): void {
                        $termQuery->where($column, 'like', $searchTerm)
                            ->orWhere($column, 'like', "{$searchTerm} %")
                            ->orWhere($column, 'like', "% {$searchTerm}")
                            ->orWhere($column, 'like', "% {$searchTerm} %");
                    });
                };

                $variantQuery->where(function (Builder $query) use ($matchesSearchTerm): void {
                    $query->whereHas('product', function (Builder $productQuery) use ($matchesSearchTerm): void {
                        $productQuery->where(function (Builder $query) use ($matchesSearchTerm): void {
                            $query->where(function (Builder $fieldQuery) use ($matchesSearchTerm): void {
                                $matchesSearchTerm($fieldQuery, 'name');
                            })->orWhere(function (Builder $fieldQuery) use ($matchesSearchTerm): void {
                                $matchesSearchTerm($fieldQuery, 'category');
                            });
                        });
                    })->orWhere(function (Builder $fieldQuery) use ($matchesSearchTerm): void {
                        $matchesSearchTerm($fieldQuery, 'sku');
                    })->orWhere(function (Builder $fieldQuery) use ($matchesSearchTerm): void {
                        $matchesSearchTerm($fieldQuery, 'size');
                    })->orWhere(function (Builder $fieldQuery) use ($matchesSearchTerm): void {
                        $matchesSearchTerm($fieldQuery, 'color');
                    });
                });
            }
        }

        $variants = $variantQuery
            ->orderBy('stock')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();
        $movements = StockMovement::query()
            ->with(['variant.product', 'user'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.inventory.index', [
            'variants' => $variants,
            'movements' => $movements,
            'search' => $search,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'variants' => ['required', 'array', 'min:1'],
            'variants.*' => ['required', 'array:id,stock,reason,notes'],
            'variants.*.id' => ['required', 'integer', 'distinct'],
            'variants.*.stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'variants.*.reason' => ['required', Rule::in(['restock', 'correction'])],
            'variants.*.notes' => ['nullable', 'string', 'max:500'],
        ]);
        $variantIds = collect($validated['variants'])
            ->pluck('id')
            ->map(static fn (mixed $id): int => (int) $id);

        DB::transaction(function () use ($request, $validated, $variantIds): void {
            $lockedVariants = ProductVariant::query()
                ->whereKey($variantIds->all())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($lockedVariants->count() !== $variantIds->count()) {
                throw ValidationException::withMessages([
                    'variants' => 'Satu atau beberapa item inventori sudah tidak tersedia. Muat ulang halaman lalu coba lagi.',
                ]);
            }

            $changedVariants = 0;

            foreach ($validated['variants'] as $index => $attributes) {
                $lockedVariant = $lockedVariants->get((int) $attributes['id']);
                $newStock = (int) $attributes['stock'];
                $quantityChange = $newStock - $lockedVariant->stock;

                if ($quantityChange === 0) {
                    continue;
                }

                if ($attributes['reason'] === 'restock' && $quantityChange < 0) {
                    throw ValidationException::withMessages([
                        "variants.{$index}.reason" => 'Pilih koreksi stok untuk mengurangi jumlah persediaan.',
                    ]);
                }

                $lockedVariant->update(['stock' => $newStock]);

                StockMovement::create([
                    'product_variant_id' => $lockedVariant->id,
                    'user_id' => $request->user()->id,
                    'quantity_change' => $quantityChange,
                    'reason' => $attributes['reason'],
                    'notes' => $attributes['notes'] ?? null,
                ]);
                $changedVariants++;
            }

            if ($changedVariants === 0) {
                throw ValidationException::withMessages([
                    'variants' => 'Tidak ada perubahan stok untuk disimpan.',
                ]);
            }
        });

        return back()->with('success', 'Perubahan stok berhasil disimpan.');
    }
}
