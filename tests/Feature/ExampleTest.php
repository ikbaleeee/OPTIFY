<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test homepage loads successfully.
     */
    public function test_homepage_returns_successful_response(): void
    {
        Product::create([
            'nama_produk' => 'Optify Horizon Pro',
            'deskripsi' => 'Kacamata pintar audio berkualitas tinggi.',
            'harga' => 2499000,
            'stok' => 10,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('A SMARTER LOOK AT');
        $response->assertSee('Optify Horizon Pro');
    }

    /**
     * Test products catalog page.
     */
    public function test_products_catalog_returns_successful_response(): void
    {
        Product::create([
            'nama_produk' => 'Optify Titanium Aero',
            'deskripsi' => 'Bingkai titanium ultra ringan.',
            'harga' => 1250000,
            'stok' => 15,
        ]);

        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee('Koleksi Kacamata Optify');
        $response->assertSee('Optify Titanium Aero');
    }

    /**
     * Test single product detail page.
     */
    public function test_product_detail_returns_successful_response(): void
    {
        $product = Product::create([
            'nama_produk' => 'Optify Mirage Smoke',
            'deskripsi' => 'Lensa polarized matte black.',
            'harga' => 1050000,
            'stok' => 8,
        ]);

        $response = $this->get('/products/' . $product->id);
        $response->assertStatus(200);
        $response->assertSee('Optify Mirage Smoke');
        $response->assertSee('Lensa polarized matte black');
    }

    /**
     * Test guest cannot checkout without logging in first.
     */
    public function test_guest_is_redirected_to_login_when_accessing_checkout(): void
    {
        $response = $this->get('/checkout');
        $response->assertRedirect('/login');
    }

    /**
     * Test full order flow: subtotal >= 1.000.000 gets free shipping.
     */
    public function test_customer_gets_free_shipping_for_orders_one_million_and_above(): void
    {
        $customer = User::create([
            'name' => 'Budi Pembeli',
            'email' => 'budi@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $product = Product::create([
            'nama_produk' => 'Optify Horizon Pro',
            'deskripsi' => 'Kacamata pintar audio.',
            'harga' => 1250000,
            'stok' => 10,
        ]);

        // Add to cart
        $this->post('/cart/add', [
            'product_id' => $product->id,
            'jumlah' => 1,
        ])->assertSessionHas('cart');

        // Checkout with mandatory address (without wilayah dropdown)
        $response = $this->actingAs($customer)->post('/checkout', [
            'alamat_lengkap' => 'Jl. Sudirman No. 45, Kebayoran Baru, Jakarta Selatan',
            'no_hp' => '081234567890',
            'metode_pembayaran' => 'Transfer Bank BCA',
            'catatan' => 'Pesanan express',
        ]);

        $response->assertRedirect();

        // Total should be exactly 1.250.000 (Ongkir is 0)
        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'total_harga' => 1250000,
            'status' => 'menunggu',
        ]);

        $order = Order::where('user_id', $customer->id)->first();
        $this->assertEquals(0, $order->ongkir);
        $this->assertEquals('GRATIS ONGKIR', $order->formatted_ongkir);
    }

    /**
     * Test order below 1.000.000 incurs standard shipping fee.
     */
    public function test_order_below_one_million_incurs_shipping_fee(): void
    {
        $customer = User::create([
            'name' => 'Siti Pelanggan',
            'email' => 'siti@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $product = Product::create([
            'nama_produk' => 'Optify Lucid Clear',
            'deskripsi' => 'Lensa anti radiasi komputer.',
            'harga' => 750000,
            'stok' => 10,
        ]);

        // Add 1 item = Rp 750.000 (< 1.000.000)
        $this->post('/cart/add', [
            'product_id' => $product->id,
            'jumlah' => 1,
        ]);

        // Checkout
        $this->actingAs($customer)->post('/checkout', [
            'alamat_lengkap' => 'Jl. Thamrin No. 10, Menteng, Jakarta Pusat',
            'no_hp' => '081299887766',
            'metode_pembayaran' => 'Transfer Bank BCA',
        ]);

        // Total should be 750.000 + 20.000 = 770.000
        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'total_harga' => 770000,
            'status' => 'menunggu',
        ]);

        $order = Order::where('user_id', $customer->id)->first();
        $this->assertEquals(20000, $order->ongkir);
    }

    /**
     * Test buy now does not pollute cart, and quantity can be modified in checkout.
     */
    public function test_buy_now_does_not_pollute_cart_and_can_update_qty_in_checkout(): void
    {
        $customer = User::create([
            'name' => 'Rian Pembeli',
            'email' => 'rian@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $product1 = Product::create([
            'nama_produk' => 'Optify Classic Amber',
            'deskripsi' => 'Frame amber vintage.',
            'harga' => 500000,
            'stok' => 10,
        ]);

        $product2 = Product::create([
            'nama_produk' => 'Optify Titanium Aero',
            'deskripsi' => 'Bingkai titanium ringan.',
            'harga' => 1200000,
            'stok' => 10,
        ]);

        // Add product 1 to regular cart
        $this->post('/cart/add', [
            'product_id' => $product1->id,
            'jumlah' => 1,
        ]);

        $this->assertCount(1, session('cart'));

        // Click Buy Now on product 2
        $this->post('/cart/add', [
            'product_id' => $product2->id,
            'jumlah' => 1,
            'buy_now' => '1',
        ])->assertRedirect('/checkout');

        // Cart should STILL only contain product 1 (untouched and unaccumulated!)
        $this->assertCount(1, session('cart'));
        $this->assertArrayHasKey($product1->id, session('cart'));
        $this->assertEquals(1, session('cart')[$product1->id]['jumlah']);

        // Direct checkout session contains product 2
        $this->assertArrayHasKey($product2->id, session('direct_checkout'));

        // Test modifying quantity directly in checkout page (Gambar 2)
        $response = $this->actingAs($customer)->postJson('/checkout/update-qty', [
            'product_id' => $product2->id,
            'action' => 'increase',
        ]);

        $response->assertJson(['success' => true, 'qty' => 2]);
        $this->assertEquals(2, session('direct_checkout')[$product2->id]['jumlah']);
    }

    /**
     * Test admin and owner do not access customer orders page.
     */
    public function test_admin_and_staff_cannot_access_customer_orders_page(): void
    {
        $admin = User::create([
            'name' => 'Admin Optify',
            'email' => 'admin_orders@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $owner = User::create([
            'name' => 'Owner Optify',
            'email' => 'owner_orders@test.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // Admin is redirected to admin dashboard
        $this->actingAs($admin)->get('/customer/orders')
            ->assertRedirect(route('admin.dashboard'));

        // Owner is redirected to owner dashboard
        $this->actingAs($owner)->get('/customer/orders')
            ->assertRedirect(route('owner.dashboard'));
    }

    /**
     * Test only Admin/Finance can confirm payment as Lunas, customer cannot self-approve.
     */
    public function test_customer_cannot_self_approve_payment_and_only_staff_can_verify(): void
    {
        $customer = User::create([
            'name' => 'Budi Customer',
            'email' => 'customer2@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $admin = User::create([
            'name' => 'Admin Operasional',
            'email' => 'admin_op@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tanggal_pesanan' => now()->toDateString(),
            'total_harga' => 750000,
            'status' => 'menunggu',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'jumlah_bayar' => 750000,
            'status_pembayaran' => 'menunggu',
        ]);

        // Customer clicks pay notification
        $this->actingAs($customer)->post('/customer/orders/' . $order->id . '/pay');

        // Payment status must STILL be 'menunggu' (customer cannot self-approve)
        $this->assertEquals('menunggu', $payment->fresh()->status_pembayaran);

        // Admin verifies the payment
        $this->actingAs($admin)->post('/admin/payments/' . $payment->id . '/verify');

        // Now payment is 'lunas' and order is 'diproses'
        $this->assertEquals('lunas', $payment->fresh()->status_pembayaran);
        $this->assertEquals('diproses', $order->fresh()->status);
    }

    /**
     * Test Admin role view.
     */
    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Optify',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Optify Admin Center');
    }

    /**
     * Test Owner role view (executive dashboard).
     */
    public function test_staff_can_access_staff_dashboard(): void
    {
        $owner = User::create([
            'name' => 'Bapak Hartono',
            'email' => 'owner_dash@test.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        $response = $this->actingAs($owner)->get('/owner/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ringkasan Eksekutif Pemilik');
        $response->assertSee('Total Pendapatan');
        $response->assertSee('Data Penjualan');
        $response->assertSee('Laporan Transaksi');
        $response->assertSee('Kondisi Stok');
        $response->assertSee('Data Pesanan');
    }

    /**
     * Test Customer role view.
     */
    public function test_customer_can_access_their_orders(): void
    {
        $customer = User::create([
            'name' => 'Customer Budi',
            'email' => 'budi3@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->get('/customer/orders');
        $response->assertStatus(200);
        $response->assertSee('Riwayat Pesanan Kacamata');
    }

    /**
     * Test editorial pages (about & technology).
     */
    public function test_about_and_technology_pages_return_successful_response(): void
    {
        $this->get('/about')->assertStatus(200)->assertSee('Tentang Kami');
        $this->get('/technology')->assertStatus(200)->assertSee('Teknologi Kacamata Generasi Berikutnya');
    }

    /**
     * Test COD is rejected due to customer non-payment risk.
     */
    public function test_cod_payment_is_rejected_due_to_non_payment_risk(): void
    {
        $customer = User::create([
            'name' => 'Doni Customer',
            'email' => 'doni@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $product = Product::create([
            'nama_produk' => 'Optify Classic Gold',
            'deskripsi' => 'Frame kacamata elegan.',
            'harga' => 750000,
            'stok' => 5,
        ]);

        $this->post('/cart/add', ['product_id' => $product->id, 'jumlah' => 1]);

        $response = $this->actingAs($customer)->post('/checkout', [
            'alamat_lengkap' => 'Jl. Merdeka No. 12, Gambir, Jakarta Pusat',
            'no_hp' => '081234567890',
            'metode_pembayaran' => 'COD (Bayar di Tempat)',
        ]);

        $response->assertSessionHasErrors('metode_pembayaran');
    }

    /**
     * Test admin courier dispatch and Shopee-like tracking checkpoints.
     */
    public function test_courier_dispatch_and_shopee_tracking_checkpoints(): void
    {
        $customer = User::create([
            'name' => 'Maya Pelanggan',
            'email' => 'maya@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $admin = User::create([
            'name' => 'Admin Logistik',
            'email' => 'admin_logistik@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tanggal_pesanan' => now()->toDateString(),
            'total_harga' => 770000,
            'status' => 'diproses',
        ]);

        // Admin dispatches to courier
        $this->actingAs($admin)->post('/admin/orders/' . $order->id . '/ship', [
            'courier' => 'J&T Express',
            'tracking_number' => 'OPT-JT998877',
        ]);

        $this->assertEquals('dikirim', $order->fresh()->status);
        $this->assertEquals('J&T Express', $order->fresh()->courier_name);
        $this->assertEquals('OPT-JT998877', $order->fresh()->tracking_number);

        // Admin updates tracking position (checkpoint)
        $this->actingAs($admin)->post('/admin/orders/' . $order->id . '/checkpoint', [
            'title' => 'Paket Transit Hub Jakarta',
            'desc' => 'Paket telah tiba di fasilitas sortir dan siap diberangkatkan.',
        ]);

        $checkpoints = $order->fresh()->tracking_checkpoints;
        $this->assertNotEmpty($checkpoints);

        // Customer can view Shopee tracking timeline on order page
        $response = $this->actingAs($customer)->get('/customer/orders/' . $order->id);
        $response->assertStatus(200);
        $response->assertSee('OPT-JT998877');
        $response->assertSee('Pelacakan Perjalanan Paket');
        $response->assertSee('Paket Transit Hub Jakarta');
    }

    /**
     * Test admin confirms package arrival and customer can write a review.
     */
    public function test_courier_confirms_package_arrival_and_customer_submits_review(): void
    {
        $customer = User::create([
            'name' => 'Eka Pembeli',
            'email' => 'eka@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $admin = User::create([
            'name' => 'Admin Kurir',
            'email' => 'admin_kurir@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $product = Product::create([
            'nama_produk' => 'Optify Titanium Shield',
            'deskripsi' => 'Kacamata frame titanium.',
            'harga' => 850000,
            'stok' => 5,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tanggal_pesanan' => now()->toDateString(),
            'total_harga' => 870000,
            'status' => 'dikirim',
        ]);

        \App\Models\OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'jumlah' => 1,
            'harga' => 850000,
            'subtotal' => 850000,
        ]);

        // Admin confirms package has arrived at customer's address
        $this->actingAs($admin)->post('/admin/orders/' . $order->id . '/confirm-arrival');

        $this->assertEquals('tiba', $order->fresh()->status);
        $this->assertTrue($order->fresh()->is_arrived);
        $this->assertNotNull($order->fresh()->arrived_at);

        // Customer submits product review
        $response = $this->actingAs($customer)->post('/customer/orders/' . $order->id . '/review', [
            'product_id' => $product->id,
            'rating' => 5,
            'comment' => 'Kacamata sangat presisi dan nyaman dipakai seharian!',
        ]);

        $response->assertSessionHas('success');

        // Review is visible on customer order page
        $showResponse = $this->actingAs($customer)->get('/customer/orders/' . $order->id);
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Kacamata sangat presisi dan nyaman dipakai seharian!');
    }

    /**
     * Test order auto-completes after 1 week (7 days) since courier confirmed arrival.
     */
    public function test_order_auto_completes_after_one_week_since_courier_arrival_confirmation(): void
    {
        $customer = User::create([
            'name' => 'Dewi Pelanggan',
            'email' => 'dewi@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tanggal_pesanan' => now()->subDays(10)->toDateString(),
            'total_harga' => 500000,
            'status' => 'dikirim',
        ]);

        // Courier confirmed arrival
        \App\Services\OrderTrackingService::confirmArrival($order);
        $this->assertEquals('tiba', $order->fresh()->status);

        // Simulate 1 week passed (8 days elapsed since arrival)
        \App\Services\OrderTrackingService::simulateWeekPassed($order);

        // Status is automatically 'selesai'
        $this->assertEquals('selesai', $order->fresh()->status);
    }

    /**
     * Test all roles and core models use UUID as primary key.
     */
    public function test_all_models_use_uuid_primary_keys(): void
    {
        $admin = User::create([
            'name' => 'Admin UUID',
            'email' => 'admin_uuid@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $customer = User::create([
            'name' => 'Customer UUID',
            'email' => 'customer_uuid@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $product = Product::create([
            'nama_produk' => 'Optify Cyber Vision',
            'deskripsi' => 'Lensa cyber modern.',
            'harga' => 1200000,
            'stok' => 10,
            'bonus_kelengkapan' => 'Free Hardcase & Microfiber Cloth',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tanggal_pesanan' => now()->toDateString(),
            'total_harga' => 1200000,
            'status' => 'menunggu',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'jumlah_bayar' => 1200000,
            'status_pembayaran' => 'menunggu',
        ]);

        // Validate UUID regex format (8-4-4-4-12 hex chars)
        $uuidPattern = '/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/';
        $this->assertMatchesRegularExpression($uuidPattern, $admin->id);
        $this->assertMatchesRegularExpression($uuidPattern, $customer->id);
        $this->assertMatchesRegularExpression($uuidPattern, $product->id);
        $this->assertMatchesRegularExpression($uuidPattern, $order->id);
        $this->assertMatchesRegularExpression($uuidPattern, $payment->id);
    }

    /**
     * Test admin cannot order or buy products and is redirected to admin dashboard.
     */
    public function test_admin_cannot_buy_or_order_products(): void
    {
        $admin = User::create([
            'name' => 'Admin Belanja',
            'email' => 'admin_belanja@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $product = Product::create([
            'nama_produk' => 'Optify Titanium Pro',
            'deskripsi' => 'Frame kacamata premium.',
            'harga' => 1500000,
            'stok' => 10,
        ]);

        // Admin attempting to add to cart is blocked
        $response = $this->actingAs($admin)->post('/cart/add', [
            'product_id' => $product->id,
            'jumlah' => 1,
        ]);
        $response->assertRedirect(route('admin.dashboard'));

        // Admin accessing cart is blocked
        $this->actingAs($admin)->get('/cart')
            ->assertRedirect(route('admin.dashboard'));

        // Admin accessing checkout is blocked
        $this->actingAs($admin)->get('/checkout')
            ->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Test admin can store products with manual customizable specs and manage stock.
     */
    public function test_admin_can_manage_products_specs_and_stock(): void
    {
        $admin = User::create([
            'name' => 'Admin Katalog',
            'email' => 'admin_katalog@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Admin creates product with manual specs and optional bonus hardcase
        $response = $this->actingAs($admin)->post('/admin/products', [
            'nama_produk' => 'Optify Falcon Carbon',
            'kategori' => 'Carbon Fiber Series',
            'deskripsi' => 'Frame serat karbon aerospace ultra-ringan.',
            'harga' => 1750000,
            'stok' => 12,
            'material_frame' => 'Real Carbon Fiber 3K',
            'teknologi_lensa' => 'UV400 Polarized Blue',
            'bobot_frame' => '12 Gram',
            'bonus_kelengkapan' => 'Free Hardcase & Pouch Kulit',
            'garansi' => '24 Bulan Garansi Resmi',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('products', [
            'nama_produk' => 'Optify Falcon Carbon',
            'bonus_kelengkapan' => 'Free Hardcase & Pouch Kulit',
            'stok' => 12,
        ]);

        $product = Product::where('nama_produk', 'Optify Falcon Carbon')->first();

        // Admin quick updates stock
        $this->actingAs($admin)->post('/admin/products/' . $product->id . '/stock', [
            'stok' => 30,
        ]);

        $this->assertEquals(30, $product->fresh()->stok);
    }

    /**
     * Test admin can view customer UUID data and confirm payment to lunas.
     */
    public function test_admin_can_view_customer_uuids_and_confirm_payment(): void
    {
        $admin = User::create([
            'name' => 'Admin Verification',
            'email' => 'admin_verify@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $customer = User::create([
            'name' => 'Customer Rina',
            'email' => 'rina@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tanggal_pesanan' => now()->toDateString(),
            'total_harga' => 850000,
            'status' => 'menunggu',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'metode_pembayaran' => 'Transfer Bank Mandiri',
            'jumlah_bayar' => 850000,
            'status_pembayaran' => 'menunggu',
        ]);

        // Admin dashboard displays customer list with UUID
        $dashboardResponse = $this->actingAs($admin)->get('/admin/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee($customer->id);
        $dashboardResponse->assertSee('Customer Rina');

        // Admin confirms payment to lunas
        $this->actingAs($admin)->post('/admin/payments/' . $payment->id . '/status', [
            'status_pembayaran' => 'lunas',
        ]);

        $this->assertEquals('lunas', $payment->fresh()->status_pembayaran);
        $this->assertEquals('diproses', $order->fresh()->status);
    }

    /**
     * Test eager loading Order with payment does not trigger PostgreSQL max(uuid) error.
     */
    public function test_order_with_payment_eager_loading_works_with_uuid(): void
    {
        $customer = User::create([
            'name' => 'UUID Payment Tester',
            'email' => 'uuid_payment@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tanggal_pesanan' => now()->toDateString(),
            'total_harga' => 950000,
            'status' => 'menunggu',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'jumlah_bayar' => 950000,
            'status_pembayaran' => 'menunggu',
        ]);

        $orders = Order::with('payment')->where('id', $order->id)->get();

        $this->assertCount(1, $orders);
        $this->assertNotNull($orders->first()->payment);
        $this->assertEquals($payment->id, $orders->first()->payment->id);
    }

    /**
     * Test admin view has dedicated features and does not show customer pages or storefront links.
     */
    public function test_admin_view_has_no_customer_links_and_only_admin_features(): void
    {
        $admin = User::create([
            'name' => 'Admin UI Tester',
            'email' => 'admin_ui@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 1. Admin dashboard should only show admin console features and NO customer navigation
        $dashboard = $this->actingAs($admin)->get('/admin/dashboard');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Ringkasan');
        $dashboard->assertSee('Produk & Stok', false);
        $dashboard->assertSee('Data Customer');
        $dashboard->assertSee('Kelola Pesanan');
        $dashboard->assertSee('Verifikasi Bayar');
        $dashboard->assertSee('+ Tambah Kacamata');
        $dashboard->assertSee('Logout');

        // Should not see customer storefront navigation
        $dashboard->assertDontSee('Shop Now');
        $dashboard->assertDontSee('Keranjang Belanja');
        $dashboard->assertDontSee('Tentang Kami');

        // 2. Admin visiting customer public routes is redirected to admin dashboard
        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/products')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/about')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/technology')->assertRedirect(route('admin.dashboard'));

        // 3. Guest/customer still sees normal storefront navigation
        $this->post('/logout');
        $guestResponse = $this->get('/');
        $guestResponse->assertStatus(200);
        $guestResponse->assertSee('Beranda');
        $guestResponse->assertSee('Koleksi Kacamata');
        $guestResponse->assertSee('Shop Now');
    }

    /**
     * Test customer views do not display raw UUID on product cards.
     */
    public function test_customer_views_do_not_display_product_uuid(): void
    {
        $product = Product::create([
            'nama_produk' => 'Optify Test Eyewear',
            'harga' => 600000,
            'stok' => 10,
        ]);

        // Customer visiting home and product catalog should NOT see raw UUID badge (e.g. OPT-01a1...)
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertDontSee('OPT-' . $product->id);

        $catalog = $this->get('/products');
        $catalog->assertStatus(200);
        $catalog->assertDontSee('OPT-' . $product->id);
    }

    /**
     * Test owner role and the 6 required executive oversight features:
     * 1. Melakukan login
     * 2. Melihat data penjualan
     * 3. Melihat laporan transaksi
     * 4. Melihat total pendapatan
     * 5. Melihat kondisi stok
     * 6. Melihat data pesanan
     */
    public function test_owner_role_and_six_business_oversight_features(): void
    {
        $owner = User::create([
            'name' => 'Owner Optify Global',
            'email' => 'owner_global@test.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        $this->assertTrue($owner->isOwner());

        // 1. Owner cannot buy or add to cart (redirected to owner dashboard)
        $this->actingAs($owner)->get('/checkout')->assertRedirect(route('owner.dashboard'));
        $this->actingAs($owner)->get('/cart')->assertRedirect(route('owner.dashboard'));

        // 2. Legacy /staff/dashboard redirects to owner dashboard
        $this->actingAs($owner)->get('/staff/dashboard')->assertRedirect(route('owner.dashboard'));

        // Create sample product, order, detail, and payment
        $product = Product::create([
            'nama_produk' => 'Optify Executive Titanium',
            'deskripsi' => 'Kacamata seri executive.',
            'harga' => 2500000,
            'stok' => 8,
        ]);

        $customer = User::create([
            'name' => 'VIP Client',
            'email' => 'vip_client@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tanggal_pesanan' => now()->toDateString(),
            'total_harga' => 2500000,
            'status' => 'selesai',
        ]);

        \App\Models\OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'jumlah' => 2,
            'harga' => 2500000,
            'subtotal' => 5000000,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'metode_pembayaran' => 'Transfer Bank Mandiri',
            'jumlah_bayar' => 5000000,
            'status_pembayaran' => 'lunas',
        ]);

        // 3. Access Owner Executive Dashboard
        $dashboard = $this->actingAs($owner)->get('/owner/dashboard');
        $dashboard->assertStatus(200);

        // Feature 1: Login verified (shows Owner profile name)
        $dashboard->assertSee('Owner Optify Global');
        $dashboard->assertSee('Executive Owner Board');

        // Feature 2: Melihat Total Pendapatan
        $dashboard->assertSee('Total Pendapatan');
        $dashboard->assertSee('Total Omset Bersih');

        // Feature 3: Melihat Data Penjualan
        $dashboard->assertSee('Data Penjualan Kacamata');
        $dashboard->assertSee('Top 5 Kacamata Paling Diminati');
        $dashboard->assertSee('Optify Executive Titanium');

        // Feature 4: Melihat Laporan Transaksi
        $dashboard->assertSee('Laporan Transaksi Pembayaran');
        $dashboard->assertSee('Semua Status');
        $dashboard->assertSee('lunas');

        // Feature 5: Melihat Kondisi Stok
        $dashboard->assertSee('Kondisi Stok Kacamata');
        $dashboard->assertSee('Stok Aman', false);
        $dashboard->assertSee('Stok Menipis', false);
        $dashboard->assertSee('Stok Habis', false);
        $dashboard->assertSee('Nilai Aset Stok');

        // Feature 6: Melihat Data Pesanan
        $dashboard->assertSee('Data Pesanan Pelanggan');
        $dashboard->assertSee('ORDER MONITORING');
        $dashboard->assertSee('VIP Client');
    }

    /**
     * Test customer can upload proof of payment (receipt/struk) and admin can view and verify it.
     */
    public function test_customer_can_upload_payment_receipt_and_admin_can_view_and_verify_it(): void
    {
        $customer = User::create([
            'name' => 'Doni Pembeli',
            'email' => 'doni_struk@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $admin = User::create([
            'name' => 'Admin Verifikasi Struk',
            'email' => 'admin_struk@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'tanggal_pesanan' => now()->toDateString(),
            'total_harga' => 1250000,
            'status' => 'menunggu',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'jumlah_bayar' => 1250000,
            'status_pembayaran' => 'menunggu',
        ]);

        // 1. Customer uploads receipt image
        $receiptFile = UploadedFile::fake()->image('struk_transfer_bca.jpg', 600, 800);
        $response = $this->actingAs($customer)->post('/customer/orders/' . $order->id . '/pay', [
            'bukti_transfer' => $receiptFile,
            'catatan_transfer' => 'Transfer via BCA KlikPay a.n. Doni',
        ]);

        $response->assertSessionHas('success');

        // Check payment record updated
        $freshPayment = $payment->fresh();
        $this->assertNotNull($freshPayment->bukti_transfer);
        $this->assertEquals('Transfer via BCA KlikPay a.n. Doni', $freshPayment->catatan_transfer);

        // Check file exists in public/uploads/payments
        $uploadedFilePath = public_path('uploads/payments/' . $freshPayment->bukti_transfer);
        $this->assertTrue(File::exists($uploadedFilePath));

        // 2. Customer view shows uploaded receipt status
        $orderPage = $this->actingAs($customer)->get('/customer/orders/' . $order->id);
        $orderPage->assertStatus(200);
        $orderPage->assertSee('Struk Transfer Telah Terkirim');
        $orderPage->assertSee('Transfer via BCA KlikPay a.n. Doni');

        // 3. Admin dashboard shows pending payment with receipt thumbnail and Cek Struk button
        $adminDashboard = $this->actingAs($admin)->get('/admin/dashboard');
        $adminDashboard->assertStatus(200);
        $adminDashboard->assertSee('Struk Terlampir');
        $adminDashboard->assertSee('Cek Struk');
        $adminDashboard->assertSee('Transfer via BCA KlikPay a.n. Doni');

        // 4. Admin confirms payment to lunas
        $this->actingAs($admin)->post('/admin/payments/' . $payment->id . '/status', [
            'status_pembayaran' => 'lunas',
        ]);

        $this->assertEquals('lunas', $payment->fresh()->status_pembayaran);
        $this->assertEquals('diproses', $order->fresh()->status);

        // Clean up uploaded test file
        if (File::exists($uploadedFilePath)) {
            File::delete($uploadedFilePath);
        }
    }
}
