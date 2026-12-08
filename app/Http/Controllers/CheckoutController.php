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

        $customerEmail = auth()->check() ? auth()->user()->email : $validated['customer_email'];

        $order = DB::transaction(function () use ($cart, $validated, $customerEmail): Order {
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
                'customer_email' => $customerEmail,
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
                    'variant_label' => "{$variant->size} / {$variant->color}",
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

        return redirect()->route('orders.show', $order)
            ->with('whatsapp_redirect_url', $this->whatsappRedirectUrl($order));
    }

    public function show(Order $order): View
    {
        abort_unless($order->customer_email === auth()->user()->email, 403);

        $order->load('items');

        return view('storefront.order-confirmation', [
            'order' => $order,
            'whatsappRedirectUrl' => session('whatsapp_redirect_url') ?? $this->whatsappRedirectUrl($order),
        ]);
    }

    private function whatsappRedirectUrl(Order $order): string
    {
        $order->loadMissing('items');

        $messageLines = [
            "Order Number: {$order->order_number}",
            "Nama customer: {$order->customer_name}",
            "No. Telp: {$order->phone}",
            "Alamat pengiriman: {$order->shipping_address}",
            '',
            'Daftar pesanan:',
        ];

        foreach ($order->items as $item) {
            $messageLines[] = sprintf(
                '- %s (%s) | Qty: %d | Subtotal: Rp %s',
                $item->product_name,
                $item->variant_label,
                $item->quantity,
                number_format($item->line_total, 0, ',', '.'),
            );
        }

        $messageLines[] = '';
        $messageLines[] = 'Total produk: Rp '.number_format($order->subtotal, 0, ',', '.');
        $messageLines[] = 'Mohon konfirmasi stok, ongkir, dan pembayaran untuk pesanan ini.';

        return 'https://wa.me/'.config('services.whatsapp.admin_number').'?text='.rawurlencode(implode("\n", $messageLines));
    }
}
