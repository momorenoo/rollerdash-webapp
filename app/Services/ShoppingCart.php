<?php

namespace App\Services;

use App\Models\ProductVariant;
use Illuminate\Support\Collection;

class ShoppingCart
{
    /**
     * @param  array<int|string, int|string>  $cart
     * @return Collection<int, array{variant: ProductVariant, quantity: int, line_total: int}>
     */
    public function items(array $cart): Collection
    {
        if ($cart === []) {
            return collect();
        }

        $variants = ProductVariant::query()
            ->with('product')
            ->whereKey(array_map('intval', array_keys($cart)))
            ->get()
            ->keyBy('id');

        return collect($cart)
            ->map(function (int|string $quantity, int|string $variantId) use ($variants): ?array {
                $variant = $variants->get((int) $variantId);

                if ($variant === null) {
                    return null;
                }

                $quantity = (int) $quantity;

                return [
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'line_total' => $variant->product->price * $quantity,
                ];
            })
            ->filter()
            ->values();
    }

    /**
     * @param  Collection<int, array{variant: ProductVariant, quantity: int, line_total: int}>  $items
     */
    public function total(Collection $items): int
    {
        return (int) $items->sum('line_total');
    }
}
