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
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use PHPUnit\Framework\Attributes\DataProvider;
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

    public function test_guest_is_redirected_to_storefront_and_prompted_to_sign_in_for_product_details(): void
    {
        $product = Product::factory()->create(['slug' => 'street-runner-80']);
        $productUrl = route('products.show', $product);

        $this->get($productUrl)
            ->assertRedirect(route('storefront.index'))
            ->assertSessionHas('open_login_modal', $productUrl);

        $this->get(route('storefront.index'))
            ->assertOk()
            ->assertSee('data-requires-customer-auth', false)
            ->assertSee('data-intended="'.$productUrl.'"', false);
    }

    public function test_guest_can_access_and_manage_session_cart_but_cannot_checkout(): void
    {
        $product = Product::factory()->create(['is_active' => true]);
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 3]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Your bag.');

        $this->post(route('cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('cart', [$variant->id => 2]);

        $this->get(route('checkout.create'))
            ->assertRedirect(route('storefront.index'));

        $this->post(route('checkout.store'), [])
            ->assertRedirect(route('storefront.index'));

        $this->patch(route('cart.items.update', $variant), ['quantity' => 1])
            ->assertRedirect()
            ->assertSessionHas('cart', [$variant->id => 1]);

        $this->delete(route('cart.items.destroy', $variant))
            ->assertRedirect()
            ->assertSessionHas('cart', []);
    }

    public function test_google_callback_creates_a_customer_and_redirects_to_the_intended_url(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-customer-123',
            'name' => 'Rani Santoso',
            'email' => 'rani@example.com',
            'avatar' => 'https://example.com/rani.jpg',
        ]));
        $intendedUrl = route('products.show', ['product' => 'street-runner-80']);

        $this->get(route('auth.google', ['intended' => $intendedUrl]))
            ->assertRedirect('https://socialite.fake/google/authorize');

        $this->get(route('auth.google.callback'))
            ->assertRedirect($intendedUrl);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Rani Santoso',
            'email' => 'rani@example.com',
            'google_id' => 'google-customer-123',
            'avatar' => 'https://example.com/rani.jpg',
            'is_admin' => false,
        ]);
    }

    public function test_google_sign_in_cannot_authenticate_an_admin_account(): void
    {
        $admin = $this->createAdmin();
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-admin-123',
            'name' => $admin->name,
            'email' => $admin->email,
        ]));

        $this->get(route('auth.google.callback'))
            ->assertForbidden();

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'google_id' => null,
            'is_admin' => true,
        ]);
    }

    public function test_google_redirect_does_not_store_an_external_intended_url(): void
    {
        Socialite::fake('google', SocialiteUser::fake());

        $this->get(route('auth.google', ['intended' => 'https://attacker.example/']))
            ->assertRedirect('https://socialite.fake/google/authorize')
            ->assertSessionMissing('url.intended');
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

        $this->actingAs(User::factory()->create())
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Rincian order')
            ->assertSee('Pilih ukuran')
            ->assertSee('40')
            ->assertSee('Tambah ke keranjang');
    }

    public function test_checkout_creates_order_and_reserves_inventory(): void
    {
        config(['services.whatsapp.admin_number' => '6281234567890']);

        $customer = User::factory()->create(['email' => 'rani@example.com']);
        $product = Product::factory()->create(['price' => 1500000]);
        $variant = ProductVariant::factory()->for($product)->create([
            'size' => '40',
            'stock' => 5,
        ]);

        $response = $this->actingAs($customer)
            ->withSession(['cart' => [$variant->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rani Santoso',
                'customer_email' => 'checkout@example.com',
                'phone' => '08123456789',
                'shipping_address' => 'Jl. Skatepark No. 8, Jakarta',
                'notes' => 'Hubungi sore hari',
            ]);

        $order = Order::query()->firstOrFail();
        $whatsappMessage = implode("\n", [
            "Order Number: {$order->order_number}",
            'Nama customer: Rani Santoso',
            'No. Telp: 08123456789',
            'Alamat pengiriman: Jl. Skatepark No. 8, Jakarta',
            '',
            'Daftar pesanan:',
            '- '.$product->name.' (40 / Black) | Qty: 2 | Subtotal: Rp 3.000.000',
            '',
            'Total produk: Rp 3.000.000',
            'Mohon konfirmasi stok, ongkir, dan pembayaran untuk pesanan ini.',
        ]);
        $whatsappUrl = 'https://wa.me/6281234567890?text='.rawurlencode($whatsappMessage);

        $response
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('whatsapp_redirect_url', $whatsappUrl);
        $this->assertDatabaseHas('orders', [
            'order_number' => $order->order_number,
            'customer_email' => $customer->email,
            'status' => OrderStatus::Pending->value,
            'subtotal' => 3000000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'variant_label' => '40 / Black',
            'quantity' => 2,
            'line_total' => 3000000,
        ]);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 3]);
        $this->assertDatabaseHas('stock_movements', [
            'order_id' => $order->id,
            'quantity_change' => -2,
            'reason' => 'order',
        ]);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Halaman ini sedang mengarahkanmu ke WhatsApp Admin.')
            ->assertSee('window.location.assign', false)
            ->assertSee('Lanjut ke WhatsApp Admin')
            ->assertSee($whatsappUrl, false);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Lanjut ke WhatsApp Admin')
            ->assertSee($whatsappUrl, false)
            ->assertDontSee('window.location.assign', false);
    }

    public function test_customer_can_view_their_order_history_and_details(): void
    {
        $customer = User::factory()->create(['email' => 'customer@example.com']);
        $order = Order::factory()->create([
            'customer_email' => $customer->email,
            'order_number' => 'RD-CUSTOMER-001',
            'subtotal' => 1200000,
        ]);
        OrderItem::factory()->for($order)->create();
        Order::factory()->create([
            'customer_email' => 'other@example.com',
            'order_number' => 'RD-OTHER-001',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.orders.index'))
            ->assertOk()
            ->assertSee('RD-CUSTOMER-001')
            ->assertSee('Street Runner 80')
            ->assertSee('Chat WhatsApp Admin')
            ->assertSee('My Orders')
            ->assertDontSee('RD-OTHER-001');

        $this->assertSame([$order->id], $customer->orders()->pluck('id')->all());

        $this->get(route('customer.orders.show', $order))
            ->assertRedirect(route('orders.show', $order));

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('RD-CUSTOMER-001')
            ->assertSee('Street Runner 80');
    }

    public function test_customer_receives_forbidden_response_for_another_customers_order(): void
    {
        $customer = User::factory()->create(['email' => 'customer@example.com']);
        $order = Order::factory()->create([
            'customer_email' => 'other@example.com',
            'order_number' => 'RD-OTHER-002',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order))
            ->assertForbidden();

        $this->get(route('orders.show', $order))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_customer_order_routes(): void
    {
        $order = Order::factory()->create(['order_number' => 'RD-GUEST-001']);

        $this->get(route('customer.orders.index'))
            ->assertRedirect(route('login'));

        $this->get(route('customer.orders.show', $order))
            ->assertRedirect(route('login'));
    }

    public function test_customer_sees_catalog_call_to_action_when_order_history_is_empty(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('customer.orders.index'))
            ->assertOk()
            ->assertSee('Belum ada riwayat order')
            ->assertSee('Jelajahi katalog')
            ->assertSee(route('storefront.index'), false);
    }

    public function test_order_pages_hide_legacy_eu_prefix_from_variant_labels(): void
    {
        $customer = User::factory()->create(['email' => 'customer@example.com']);
        $order = Order::factory()->create(['customer_email' => $customer->email]);
        OrderItem::factory()->for($order)->create([
            'variant_label' => 'EU 40 / Black',
        ]);

        $this->actingAs($customer)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('40 / Black')
            ->assertDontSee('EU 40');

        $this->actingAs($this->createAdmin())
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('40 / Black')
            ->assertDontSee('EU 40');
    }

    public function test_checkout_rejects_cart_when_stock_is_no_longer_available(): void
    {
        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 1]);

        $this->actingAs(User::factory()->create())
            ->withSession(['cart' => [$variant->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rani Santoso',
                'customer_email' => 'rani@example.com',
                'phone' => '08123456789',
                'shipping_address' => 'Jl. Skatepark No. 8, Jakarta',
            ])
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 1]);
    }

    public function test_checkout_prefills_customer_name_and_email_from_the_signed_in_account(): void
    {
        $customer = User::factory()->create([
            'name' => 'Rani Santoso',
            'email' => 'rani@example.com',
        ]);
        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 1]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$variant->id => 1]])
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('value="Rani Santoso"', false)
            ->assertSee('value="rani@example.com"', false)
            ->assertSee('storefront-profile__trigger', false)
            ->assertSee('My Orders')
            ->assertSee('Edit profile')
            ->assertSee('Log out');
    }

    public function test_customer_can_update_their_profile_name(): void
    {
        $customer = User::factory()->create([
            'name' => 'Rani Santoso',
            'email' => 'rani@example.com',
        ]);

        $this->from(route('storefront.index'))
            ->actingAs($customer)
            ->patch(route('account.profile.update'), ['name' => 'Rani Purnama'])
            ->assertRedirect(route('storefront.index'))
            ->assertSessionHas('profile_updated', true);

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Rani Purnama',
            'email' => 'rani@example.com',
        ]);

        $this->get(route('storefront.index'))
            ->assertOk()
            ->assertSee('storefront-profile__notice', false)
            ->assertSee('Profile updated.')
            ->assertDontSee('class="notice--success blade-style-124"', false);
    }

    public function test_admin_cannot_update_a_customer_profile(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->patch(route('account.profile.update'), ['name' => 'Not Allowed'])
            ->assertForbidden();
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

    public function test_admin_dashboard_ranks_products_by_units_sold_and_ignores_cancelled_orders(): void
    {
        $completedOrder = Order::factory()->create(['status' => OrderStatus::Completed]);
        $pendingOrder = Order::factory()->create(['status' => OrderStatus::Pending]);
        $cancelledOrder = Order::factory()->create(['status' => OrderStatus::Cancelled]);

        OrderItem::factory()->for($completedOrder)->create([
            'product_variant_id' => null,
            'product_name' => 'Velocity Skate',
            'quantity' => 5,
        ]);
        OrderItem::factory()->for($pendingOrder)->create([
            'product_variant_id' => null,
            'product_name' => 'Velocity Skate',
            'quantity' => 3,
        ]);
        OrderItem::factory()->for($pendingOrder)->create([
            'product_variant_id' => null,
            'product_name' => 'Street Skate',
            'quantity' => 4,
        ]);
        OrderItem::factory()->for($cancelledOrder)->create([
            'product_variant_id' => null,
            'product_name' => 'Cancelled Skate',
            'quantity' => 100,
        ]);

        $this->actingAs($this->createAdmin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('8 unit terjual')
            ->assertSee('66,7%')
            ->assertSeeTextInOrder(['Velocity Skate', 'Street Skate'])
            ->assertDontSee('Cancelled Skate');
    }

    public function test_admin_can_adjust_multiple_inventory_items_and_records_changed_movements(): void
    {
        $admin = $this->createAdmin();
        $product = Product::factory()->create();
        $restockedVariant = ProductVariant::factory()->for($product)->create(['stock' => 3]);
        $correctedVariant = ProductVariant::factory()->for($product)->create(['stock' => 7]);
        $unchangedVariant = ProductVariant::factory()->for($product)->create(['stock' => 5]);

        $this->actingAs($admin)
            ->patch(route('admin.inventory.update'), [
                'variants' => [
                    [
                        'id' => $restockedVariant->id,
                        'stock' => 8,
                        'reason' => 'restock',
                        'notes' => 'Barang masuk',
                    ],
                    [
                        'id' => $correctedVariant->id,
                        'stock' => 4,
                        'reason' => 'correction',
                        'notes' => 'Koreksi stok',
                    ],
                    [
                        'id' => $unchangedVariant->id,
                        'stock' => 5,
                        'reason' => 'restock',
                        'notes' => '',
                    ],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('product_variants', ['id' => $restockedVariant->id, 'stock' => 8]);
        $this->assertDatabaseHas('product_variants', ['id' => $correctedVariant->id, 'stock' => 4]);
        $this->assertDatabaseHas('product_variants', ['id' => $unchangedVariant->id, 'stock' => 5]);
        $this->assertDatabaseCount('stock_movements', 2);
        $this->assertDatabaseHas('stock_movements', [
            'product_variant_id' => $restockedVariant->id,
            'user_id' => $admin->id,
            'quantity_change' => 5,
            'reason' => 'restock',
            'notes' => 'Barang masuk',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_variant_id' => $correctedVariant->id,
            'user_id' => $admin->id,
            'quantity_change' => -3,
            'reason' => 'correction',
            'notes' => 'Koreksi stok',
        ]);
    }

    public function test_admin_batch_inventory_update_rolls_back_when_a_decrease_uses_restock_reason(): void
    {
        $admin = $this->createAdmin();
        $product = Product::factory()->create();
        $firstVariant = ProductVariant::factory()->for($product)->create(['stock' => 3]);
        $secondVariant = ProductVariant::factory()->for($product)->create(['stock' => 7]);

        $this->from(route('admin.inventory.index'))
            ->actingAs($admin)
            ->patch(route('admin.inventory.update'), [
                'variants' => [
                    ['id' => $firstVariant->id, 'stock' => 5, 'reason' => 'restock'],
                    ['id' => $secondVariant->id, 'stock' => 4, 'reason' => 'restock'],
                ],
            ])
            ->assertInvalid([
                'variants.1.reason' => 'Pilih koreksi stok untuk mengurangi jumlah persediaan.',
            ]);

        $this->assertDatabaseHas('product_variants', ['id' => $firstVariant->id, 'stock' => 3]);
        $this->assertDatabaseHas('product_variants', ['id' => $secondVariant->id, 'stock' => 7]);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_admin_batch_inventory_update_rejects_a_submission_without_changes(): void
    {
        $admin = $this->createAdmin();
        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 5]);

        $this->from(route('admin.inventory.index'))
            ->actingAs($admin)
            ->patch(route('admin.inventory.update'), [
                'variants' => [
                    ['id' => $variant->id, 'stock' => 5, 'reason' => 'restock'],
                ],
            ])
            ->assertInvalid([
                'variants' => 'Tidak ada perubahan stok untuk disimpan.',
            ]);

        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 5]);
        $this->assertDatabaseCount('stock_movements', 0);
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

    public function test_admin_can_sign_in_from_the_custom_login_url(): void
    {
        $admin = $this->createAdmin();

        $this->get('/loginkan.rollerdash')
            ->assertOk()
            ->assertDontSee('<footer class="storefront-footer">', false)
            ->assertSee('Staff access')
            ->assertSee('Sign in to dashboard')
            ->assertDontSee('Continue with Google');

        $this->get('/login')->assertNotFound();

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
        $product = Product::factory()->create();
        ProductVariant::factory()->for($product)->create();

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('All orders.')
            ->assertSee('Cari order');

        $this->get(route('admin.inventory.index'))
            ->assertOk()
            ->assertSee('Inventory.')
            ->assertSee('Simpan semua perubahan')
            ->assertSee('variants[0][stock]', false)
            ->assertDontSee('name="stock"', false);
    }

    public static function orderSearchTerms(): array
    {
        return [
            'order number' => ['RD-SEARCH-001'],
            'customer name' => ['Rani Santoso'],
            'customer email' => ['rani@example.com'],
            'phone number' => ['08123456789'],
            'shipping address' => ['Skatepark'],
            'status' => ['pending'],
            'item name' => ['Velocity Pro'],
            'item SKU' => ['RD-VELOCITY-42'],
            'item variant' => ['Carbon Red'],
        ];
    }

    #[DataProvider('orderSearchTerms')]
    public function test_admin_can_search_orders_by_order_customer_and_item_details(string $search): void
    {
        $admin = $this->createAdmin();
        $order = Order::factory()->create([
            'order_number' => 'RD-SEARCH-001',
            'customer_name' => 'Rani Santoso',
            'customer_email' => 'rani@example.com',
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Skatepark No. 8, Jakarta',
            'status' => OrderStatus::Pending,
        ]);
        OrderItem::factory()->for($order)->create([
            'product_name' => 'Velocity Pro',
            'sku' => 'RD-VELOCITY-42',
            'variant_label' => '42 / Carbon Red',
        ]);
        Order::factory()->create([
            'order_number' => 'RD-OTHER-002',
            'customer_name' => 'Dimas Wicaksono',
            'customer_email' => 'dimas@example.com',
            'phone' => '08987654321',
            'shipping_address' => 'Jl. Lain No. 1, Jakarta',
            'status' => OrderStatus::Confirmed,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['search' => $search]))
            ->assertOk()
            ->assertSee('RD-SEARCH-001')
            ->assertDontSee('RD-OTHER-002')
            ->assertSee('value="'.$search.'"', false);
    }

    public function test_admin_order_search_matches_terms_across_order_and_item_fields(): void
    {
        $admin = $this->createAdmin();
        $order = Order::factory()->create([
            'order_number' => 'RD-SEARCH-001',
            'customer_name' => 'Rani Santoso',
        ]);
        OrderItem::factory()->for($order)->create([
            'product_name' => 'Velocity Pro',
            'sku' => 'RD-VELOCITY-42',
        ]);
        Order::factory()->create([
            'order_number' => 'RD-OTHER-002',
            'customer_name' => 'Rani Santoso',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['search' => 'Rani RD-VELOCITY']))
            ->assertOk()
            ->assertSee('RD-SEARCH-001')
            ->assertDontSee('RD-OTHER-002');
    }

    public function test_admin_order_search_shows_empty_state_when_no_order_matches(): void
    {
        $admin = $this->createAdmin();
        $order = Order::factory()->create([
            'order_number' => 'RD-OTHER-001',
            'customer_name' => 'Dimas Wicaksono',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['search' => 'No matching order']))
            ->assertOk()
            ->assertSee('Tidak ada order yang cocok dengan pencarian')
            ->assertDontSee($order->order_number);
    }

    public function test_admin_order_search_keeps_search_term_in_pagination_links(): void
    {
        $admin = $this->createAdmin();

        for ($index = 1; $index <= 13; $index++) {
            Order::factory()->create([
                'order_number' => sprintf('RD-SEARCH-%03d', $index),
                'customer_name' => 'Searchable Customer',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['search' => 'Searchable']))
            ->assertOk()
            ->assertSee('13 total orders')
            ->assertSee('search=Searchable', false)
            ->assertSee('page=2', false);
    }

    public function test_admin_order_search_rejects_terms_longer_than_100_characters(): void
    {
        $admin = $this->createAdmin();

        $this->from(route('admin.orders.index'))
            ->actingAs($admin)
            ->get(route('admin.orders.index', ['search' => str_repeat('x', 101)]))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHasErrors('search');
    }

    public static function inventorySearchTerms(): array
    {
        return [
            'product name' => ['Velocity'],
            'category' => ['Inline'],
            'SKU' => ['RD-ALPHA-42'],
            'size' => ['42'],
            'color' => ['Carbon Red'],
        ];
    }

    #[DataProvider('inventorySearchTerms')]
    public function test_admin_can_search_inventory_by_item_details(string $search): void
    {
        $admin = $this->createAdmin();
        $product = Product::factory()->create([
            'name' => 'Velocity Pro',
            'category' => 'Inline skate',
        ]);
        ProductVariant::factory()->for($product)->create([
            'sku' => 'RD-ALPHA-42',
            'size' => '42',
            'color' => 'Carbon Red',
        ]);
        $otherProduct = Product::factory()->create([
            'name' => 'Street Wheels',
            'category' => 'Accessories',
        ]);
        ProductVariant::factory()->for($otherProduct)->create([
            'sku' => 'RD-BETA-38',
            'size' => '38',
            'color' => 'Blue',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inventory.index', ['search' => $search]))
            ->assertOk()
            ->assertSee('Velocity Pro')
            ->assertDontSee('Street Wheels')
            ->assertSee('value="'.$search.'"', false);
    }

    public function test_admin_can_search_inventory_by_product_name_and_variant_color_together(): void
    {
        $admin = $this->createAdmin();
        $teanaProduct = Product::factory()->create([
            'name' => 'Boots Sugatti Teana S3 50% Carbon',
        ]);
        ProductVariant::factory()->for($teanaProduct)->create([
            'sku' => 'RD-TEANA-BIRU',
            'size' => '255mm',
            'color' => 'Biru',
        ]);
        ProductVariant::factory()->for($teanaProduct)->create([
            'sku' => 'RD-TEANA-HITAM',
            'size' => '255mm',
            'color' => 'Hitam',
        ]);
        $otherProduct = Product::factory()->create([
            'name' => 'Boots Cityrun Vulcan',
        ]);
        ProductVariant::factory()->for($otherProduct)->create([
            'sku' => 'RD-CITY-BIRU',
            'size' => '255mm',
            'color' => 'Biru',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inventory.index', ['search' => 'teana biru']))
            ->assertOk()
            ->assertSee('RD-TEANA-BIRU')
            ->assertDontSee('RD-TEANA-HITAM')
            ->assertDontSee('RD-CITY-BIRU')
            ->assertSee('value="teana biru"', false);
    }

    public static function inventoryVariantSuffixSearches(): array
    {
        return [
            'plus sign' => ['+', 'RD-PEGASUS-PLUS', ['RD-PEGASUS-T', 'RD-PEGASUS-V']],
            'T suffix' => ['T', 'RD-PEGASUS-T', ['RD-PEGASUS-PLUS', 'RD-PEGASUS-V']],
            'V suffix' => ['V', 'RD-PEGASUS-V', ['RD-PEGASUS-PLUS', 'RD-PEGASUS-T']],
        ];
    }

    #[DataProvider('inventoryVariantSuffixSearches')]
    public function test_admin_search_matches_single_character_variant_suffix_as_a_separate_word(
        string $suffix,
        string $matchingSku,
        array $nonMatchingSkus,
    ): void {
        $admin = $this->createAdmin();
        $product = Product::factory()->create([
            'name' => 'Frame IS Pegasus Ultrasonic 4x110mm',
            'category' => 'Inline Skate',
        ]);
        ProductVariant::factory()->for($product)->create([
            'sku' => 'RD-PEGASUS-PLUS',
            'color' => 'Ultra +',
        ]);
        ProductVariant::factory()->for($product)->create([
            'sku' => 'RD-PEGASUS-T',
            'color' => 'Ultra T',
        ]);
        ProductVariant::factory()->for($product)->create([
            'sku' => 'RD-PEGASUS-V',
            'color' => 'Ultra V',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.inventory.index', ['search' => "IS Pegasus Ultra {$suffix}"]))
            ->assertOk()
            ->assertSee($matchingSku);

        foreach ($nonMatchingSkus as $nonMatchingSku) {
            $response->assertDontSee($nonMatchingSku);
        }
    }

    public function test_admin_search_does_not_match_a_longer_word_containing_the_search_term(): void
    {
        $admin = $this->createAdmin();
        $xfirmProduct = Product::factory()->create([
            'name' => 'Xfirm Wheels',
            'category' => 'Wheels',
        ]);
        ProductVariant::factory()->for($xfirmProduct)->create([
            'sku' => 'RD-WHEEL-XFIRM',
            'color' => 'Xfirm',
        ]);
        $xxfirmProduct = Product::factory()->create([
            'name' => 'XXfirm Wheels',
            'category' => 'Wheels',
        ]);
        ProductVariant::factory()->for($xxfirmProduct)->create([
            'sku' => 'RD-WHEEL-XXFIRM',
            'color' => 'XXfirm',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.inventory.index', ['search' => 'Xfirm']))
            ->assertOk()
            ->assertSee('Xfirm Wheels')
            ->assertSee('RD-WHEEL-XFIRM')
            ->assertDontSee('XXfirm Wheels')
            ->assertDontSee('RD-WHEEL-XXFIRM');
    }

    public function test_admin_inventory_search_shows_empty_state_when_no_item_matches(): void
    {
        $admin = $this->createAdmin();
        $product = Product::factory()->create(['name' => 'Velocity Pro']);
        ProductVariant::factory()->for($product)->create();

        $this->actingAs($admin)
            ->get(route('admin.inventory.index', ['search' => 'No matching item']))
            ->assertOk()
            ->assertSee('Tidak ada item yang cocok dengan pencarian')
            ->assertDontSee('Velocity Pro');
    }

    public function test_admin_inventory_search_keeps_search_term_in_pagination_links(): void
    {
        $admin = $this->createAdmin();
        $product = Product::factory()->create(['name' => 'Velocity Pro']);
        ProductVariant::factory()->count(21)->for($product)->create();

        $this->actingAs($admin)
            ->get(route('admin.inventory.index', ['search' => 'Velocity']))
            ->assertOk()
            ->assertSee('21 variants')
            ->assertSee('search=Velocity', false)
            ->assertSee('page=2', false);
    }

    public function test_admin_inventory_search_rejects_terms_longer_than_100_characters(): void
    {
        $admin = $this->createAdmin();

        $this->from(route('admin.inventory.index'))
            ->actingAs($admin)
            ->get(route('admin.inventory.index', ['search' => str_repeat('x', 101)]))
            ->assertRedirect(route('admin.inventory.index'))
            ->assertSessionHasErrors('search');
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

    public function test_storefront_and_admin_render_skeleton_loading_markup(): void
    {
        $product = Product::factory()->create([
            'name' => 'Street Runner 80',
            'slug' => 'street-runner-80',
        ]);
        $variant = ProductVariant::factory()->for($product)->create(['stock' => 4]);

        $this->get(route('storefront.index'))
            ->assertOk()
            ->assertSee('data-page-transition', false)
            ->assertSee('data-page-transition-layout="default"', false)
            ->assertSee('data-page-transition-layout="product"', false)
            ->assertSee('data-page-transition-layout="cart"', false)
            ->assertSee('data-page-transition-layout="orders"', false)
            ->assertSee('data-page-transition-layout="admin"', false)
            ->assertSee('data-skeleton-media="video"', false)
            ->assertSee('data-skeleton-media="image"', false)
            ->assertSee('data-skeleton-media="iframe"', false);

        $this->post(route('cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('data-page-transition', false)
            ->assertSee('data-skeleton-media="image"', false);

        $customer = User::factory()->create();
        $this->actingAs($customer)
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('data-page-transition', false)
            ->assertSee('data-skeleton-media="image"', false);

        $admin = $this->createAdmin();
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-page-transition', false)
            ->assertSee('data-page-transition-layout="admin"', false);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }
}
