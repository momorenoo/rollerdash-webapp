<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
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

        $orderItemsForSales = OrderItem::query()
            ->whereHas('order', fn ($query) => $query->where('status', '!=', OrderStatus::Cancelled->value));

        $topProducts = (clone $orderItemsForSales)
            ->selectRaw('product_name, SUM(quantity) as units_sold')
            ->groupBy('product_name')
            ->orderByDesc('units_sold')
            ->orderBy('product_name')
            ->limit(5)
            ->get();

        $totalUnitsSold = (clone $orderItemsForSales)->sum('quantity');
        $topProduct = $topProducts->first();
        $topProductShare = $topProduct !== null && $totalUnitsSold > 0
            ? round(((int) $topProduct->units_sold / $totalUnitsSold) * 100, 1)
            : 0;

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
            'topProducts' => $topProducts,
            'topProductShare' => $topProductShare,
        ]);
    }
}
