<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class StorefrontController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->with(['variants' => fn ($query) => $query->where('stock', '>', 0)->orderBy('size')])
            ->orderBy('name')
            ->get();

        return view('storefront.index', ['products' => $products]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['variants' => fn ($query) => $query->orderBy('size')]);

        return view('storefront.show', ['product' => $product]);
    }
}
