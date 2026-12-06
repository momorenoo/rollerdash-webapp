<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\OrderStatus;
use App\Services\ShoppingCart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create(ShoppingCart $cart): View
    {
        $items = $cart->items(session('cart', []));

        return view('storefront.checkout', [
            'items' => $items,
            'total' => $cart->total($items),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = session('cart', []);

        if ($cart === []) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang masih kosong.',
            ]);
        }

        $order = DB::transaction(function () use ($cart, $validated): Order {
            $reservedItems = [];
            $subtotal = 0;

            foreach ($cart as $variantId => $quantity) {
                $variant = ProductVariant::query()
                    ->with('product')
                    ->whereKey((int) $variantId)
                    ->lockForUpdate()
                    ->first();

                if ($variant === null || ! $variant->product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk sudah tidak tersedia. Perbarui keranjang dan coba lagi.',
                    ]);
                }

                $quantity = (int) $quantity;

                if ($quantity < 1 || $quantity > $variant->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$variant->product->name} ukuran {$variant->size} tidak mencukupi.",
                    ]);
                }

                $reservedItems[] = [$variant, $quantity];
                $subtotal += $variant->product->price * $quantity;
            }

            $order = Order::create([
                'order_number' => Str::upper('RD-'.Str::random(8)),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'phone' => $validated['phone'],
                'shipping_address' => $validated['shipping_address'],
                'notes' => $validated['notes'] ?? null,
                'status' => OrderStatus::Pending,
                'subtotal' => $subtotal,
            ]);

            foreach ($reservedItems as [$variant, $quantity]) {
                $variant->decrement('stock', $quantity);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'sku' => $variant->sku,
                    'variant_label' => "EU {$variant->size} / {$variant->color}",
                    'unit_price' => $variant->product->price,
                    'quantity' => $quantity,
                    'line_total' => $variant->product->price * $quantity,
                ]);

                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'order_id' => $order->id,
                    'quantity_change' => -$quantity,
                    'reason' => 'order',
                    'notes' => "Stok dialokasikan untuk {$order->order_number}.",
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order);
    }

    public function show(Order $order): View
    {
        $order->load('items');

        return view('storefront.order-confirmation', ['order' => $order]);
    }
}
