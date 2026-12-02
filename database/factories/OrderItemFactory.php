<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'product_variant_id' => ProductVariant::factory(),
            'product_name' => 'Street Runner 80',
            'sku' => 'RD-TEST-01',
            'variant_label' => 'EU 40 / Black',
            'unit_price' => 1200000,
            'quantity' => 1,
            'line_total' => 1200000,
        ];
    }
}
