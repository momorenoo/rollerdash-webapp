<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\OrderStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        $ordersQuery = Order::query()->with('items');

        if ($search !== '') {
            $searchTerms = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            foreach ($searchTerms as $searchTerm) {
                $searchPattern = "%{$searchTerm}%";

                $ordersQuery->where(function (Builder $query) use ($searchPattern): void {
                    $query->where('order_number', 'like', $searchPattern)
                        ->orWhere('customer_name', 'like', $searchPattern)
                        ->orWhere('customer_email', 'like', $searchPattern)
                        ->orWhere('phone', 'like', $searchPattern)
                        ->orWhere('shipping_address', 'like', $searchPattern)
                        ->orWhere('notes', 'like', $searchPattern)
                        ->orWhere('status', 'like', $searchPattern)
                        ->orWhereHas('items', function (Builder $itemQuery) use ($searchPattern): void {
                            $itemQuery
                                ->where('product_name', 'like', $searchPattern)
                                ->orWhere('sku', 'like', $searchPattern)
                                ->orWhere('variant_label', 'like', $searchPattern);
                        });
                });
            }
        }

        $orders = $ordersQuery
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'search' => $search,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);

        DB::transaction(function () use ($request, $order, $validated): void {
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();
            $nextStatus = OrderStatus::from($validated['status']);

            if (! $lockedOrder->status->canTransitionTo($nextStatus)) {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan tidak bisa diubah ke pilihan tersebut.',
                ]);
            }

            if ($nextStatus === OrderStatus::Cancelled) {
                $lockedOrder->load('items');

                foreach ($lockedOrder->items as $item) {
                    if ($item->product_variant_id === null) {
                        continue;
                    }

                    $variant = ProductVariant::query()
                        ->whereKey($item->product_variant_id)
                        ->lockForUpdate()
                        ->first();

                    if ($variant === null) {
                        continue;
                    }

                    $variant->increment('stock', $item->quantity);

                    StockMovement::create([
                        'product_variant_id' => $variant->id,
                        'order_id' => $lockedOrder->id,
                        'user_id' => $request->user()->id,
                        'quantity_change' => $item->quantity,
                        'reason' => 'order_cancelled',
                        'notes' => "Stok dikembalikan dari {$lockedOrder->order_number}.",
                    ]);
                }
            }

            $lockedOrder->update(['status' => $nextStatus]);
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
