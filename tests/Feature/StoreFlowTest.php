<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use App\OrderStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_lists_active_products(): void
    {
        $product = Product::factory()->create([
            'name' => 'Street Runner 80',
            'slug' => 'street-runner-80',
        ]);
        ProductVariant::factory()->for($product)->create(['stock' => 4]);

        $this->get(route('storefront.index'))
            ->assertOk()
            ->assertSee('Street Runner 80');
    }

    public function test_product_detail_displays_variant_selection_and_order_summary(): void
    {
        $product = Product::factory()->create([
            'name' => 'Street Runner 80',
            'slug' => 'street-runner-80',
        ]);
        ProductVariant::factory()->for($product)->create([
            'size' => '40',
            'stock' => 3,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Rincian order')
            ->assertSee('Pilih ukuran')
            ->assertSee('EU 40')
            ->assertSee('Tambah ke keranjang');
    }

    public function test_checkout_creates_order_and_reserves_inventory(): void
    {
        $product = Product::factory()->create(['price' => 1500000]);
        $variant = ProductVariant::factory()->for($product)->create([
            'size' => '40',
            'stock' => 5,
        ]);

        $response = $this->withSession(['cart' => [$variant->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rani Santoso',
                'phone' => '08123456789',
                'shipping_address' => 'Jl. Skatepark No. 8, Jakarta',
                'notes' => 'Hubungi sore hari',
            ]);

        $order = Order::query()->firstOrFail();

        $response->assertRedirect(route('orders.show', $order));
        $this->assertDatabaseHas('orders', [
            'order_number' => $order->order_number,
            'status' => OrderStatus::Pending->value,
            'subtotal' => 3000000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
            'line_total' => 3000000,
        ]);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 3]);
        $this->assertDatabaseHas('stock_movements', [
            'order_id' => $order->id,
            'quantity_change' => -2,
            'reason' => 'order',
        ]);
    }

    public function test_checkout_rejects_cart_when_stock_is_no_longer_available(): void
    {
        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 1]);

        $this->withSession(['cart' => [$variant->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rani Santoso',
                'phone' => '08123456789',
                'shipping_address' => 'Jl. Skatepark No. 8, Jakarta',
            ])
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 1]);
    }

    public function test_admin_dashboard_requires_an_admin_account(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_adjust_inventory_and_records_movement(): void
    {
        $admin = $this->createAdmin();
        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 3]);

        $this->actingAs($admin)
            ->patch(route('admin.inventory.update', $variant), [
                'stock' => 8,
                'reason' => 'restock',
                'notes' => 'Barang masuk',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 8]);
        $this->assertDatabaseHas('stock_movements', [
            'product_variant_id' => $variant->id,
            'user_id' => $admin->id,
            'quantity_change' => 5,
            'reason' => 'restock',
        ]);
    }

    public function test_cancelling_order_returns_reserved_stock_once(): void
    {
        $admin = $this->createAdmin();
        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 3]);
        $order = Order::factory()->create();
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
            'sku' => $variant->sku,
            'quantity' => 2,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => OrderStatus::Cancelled->value])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => OrderStatus::Cancelled->value,
        ]);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 5]);
        $this->assertDatabaseHas('stock_movements', [
            'order_id' => $order->id,
            'user_id' => $admin->id,
            'quantity_change' => 2,
            'reason' => 'order_cancelled',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => OrderStatus::Cancelled->value])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 5]);
        $this->assertSame(1, StockMovement::query()->where('reason', 'order_cancelled')->count());
    }

    public function test_admin_can_sign_in_and_view_the_store_dashboard(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Store overview.');
    }

    public function test_admin_order_and_inventory_pages_render(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('All orders.');

        $this->get(route('admin.inventory.index'))
            ->assertOk()
            ->assertSee('Inventory.');
    }

    public function test_non_admin_cannot_sign_in_to_the_dashboard(): void
    {
        $customer = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $customer->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }
}
