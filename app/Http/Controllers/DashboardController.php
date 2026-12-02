<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductVariant;
use App\OrderStatus;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $recentOrders = Order::query()
            ->with('items')
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'ordersToday' => Order::query()->whereDate('created_at', today())->count(),
            'pendingOrders' => Order::query()->where('status', OrderStatus::Pending->value)->count(),
            'lowStockCount' => ProductVariant::query()
                ->whereColumn('stock', '<=', 'low_stock_threshold')
                ->whereHas('product', fn ($query) => $query->where('is_active', true))
                ->count(),
            'monthlyRevenue' => Order::query()
                ->where('status', OrderStatus::Completed->value)
                ->whereMonth('updated_at', now()->month)
                ->whereYear('updated_at', now()->year)
                ->sum('subtotal'),
            'recentOrders' => $recentOrders,
        ]);
    }
}
