<?php

namespace Database\Factories;

use App\Models\Order;
use App\OrderStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => Str::upper('RD-'.Str::random(8)),
            'customer_name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'shipping_address' => fake()->address(),
            'notes' => null,
            'status' => OrderStatus::Pending,
            'subtotal' => 0,
        ];
    }
}
