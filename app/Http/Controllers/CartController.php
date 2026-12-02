<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use App\Services\ShoppingCart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(ShoppingCart $cart): View
    {
        $items = $cart->items(session('cart', []));

        return view('storefront.cart', [
            'items' => $items,
            'total' => $cart->total($items),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $variant = ProductVariant::query()
            ->with('product')
            ->findOrFail($validated['variant_id']);

        if (! $variant->product->is_active || $variant->stock < 1) {
            return back()->withErrors(['cart' => 'Varian ini sedang tidak tersedia.']);
        }

        $cart = session('cart', []);
        $quantity = (int) ($cart[$variant->id] ?? 0) + $validated['quantity'];

        if ($quantity > $variant->stock) {
            return back()->withErrors(['cart' => 'Jumlah yang dipilih melebihi stok tersedia.']);
        }

        $cart[$variant->id] = $quantity;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $cart = session('cart', []);

        if (! array_key_exists($variant->id, $cart)) {
            abort(404);
        }

        if ($validated['quantity'] > $variant->stock) {
            return back()->withErrors(['cart' => 'Jumlah yang dipilih melebihi stok tersedia.']);
        }

        $cart[$variant->id] = $validated['quantity'];
        session()->put('cart', $cart);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(ProductVariant $variant): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$variant->id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
