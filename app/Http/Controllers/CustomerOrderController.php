<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CustomerOrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->where('customer_email', auth()->user()->email)
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('storefront.orders', ['orders' => $orders]);
    }

    public function show(Order $order): RedirectResponse
    {
        abort_unless($order->customer_email === auth()->user()->email, 403);

        return redirect()->route('orders.show', $order);
    }
}
