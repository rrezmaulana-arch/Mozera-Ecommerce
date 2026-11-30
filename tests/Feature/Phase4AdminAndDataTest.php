<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Core\Models\Channel;
use App\Modules\Core\Models\Customer;
use App\Modules\Core\Models\Order;
use App\Modules\Core\Models\OrderItem;
use App\Modules\Core\Models\Product;
use App\Modules\Core\Models\Sku;
use App\Modules\Crm\Models\DsrRequest;
use App\Modules\Wms\Models\StockBalance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase4AdminAndDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_order_state_machine_allows_valid_transition_and_writes_audit_log(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $channel = Channel::firstOrFail();
        $customer = Customer::firstOrFail();

        $order = Order::create([
            'ulid' => (string) Str::ulid(),
            'channel_id' => $channel->id,
            'customer_id' => $customer->id,
            'order_number' => 'ORD-TEST-0001',
            'status' => 'pending_payment',
            'subtotal_idr' => 250000,
            'discount_idr' => 0,
            'shipping_cost_idr' => 15000,
            'grand_total_idr' => 265000,
            'customer_name' => 'Siti Khadijah',
            'customer_phone' => '081234567890',
            'customer_email' => 'siti@example.com',
            'shipping_address' => 'Jl. Tebet Barat No. 12, Jakarta',
            'shipping_city' => 'Jakarta Selatan',
            'shipping_courier' => 'JNE',
        ]);

        // Transition pending_payment -> paid
        $response = $this->actingAs($owner)->post(route('admin.store.orders.update-status', $order->id), [
            'status' => 'paid',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('paid', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->paid_at);

        // Check audit log
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $owner->id,
            'action' => 'order.status_update',
            'entity_type' => 'Order',
            'entity_id' => $order->id,
        ]);
    }

    public function test_admin_order_state_machine_rejects_illegal_transition(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $channel = Channel::firstOrFail();
        $customer = Customer::firstOrFail();

        $order = Order::create([
            'ulid' => (string) Str::ulid(),
            'channel_id' => $channel->id,
            'customer_id' => $customer->id,
            'order_number' => 'ORD-TEST-0002',
            'status' => 'delivered',
            'subtotal_idr' => 300000,
            'discount_idr' => 0,
            'shipping_cost_idr' => 0,
            'grand_total_idr' => 300000,
            'customer_name' => 'Fatimah Az-Zahra',
            'customer_phone' => '081298765432',
            'customer_email' => 'fatimah@example.com',
            'shipping_address' => 'Jl. Senopati No. 5, Jakarta',
        ]);

        // Illegal jump: delivered -> pending_payment
        $response = $this->actingAs($owner)->post(route('admin.store.orders.update-status', $order->id), [
            'status' => 'pending_payment',
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals('delivered', $order->fresh()->status);
    }

    public function test_admin_login_rate_limiter_blocks_targeted_brute_force(): void
    {
        $ip = '127.0.0.1';
        RateLimiter::clear(Str::transliterate(Str::lower('owner@itsfriday.id') . '|' . $ip));

        // 5 consecutive failed attempts
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/admin/login', [
                'email' => 'owner@itsfriday.id',
                'password' => 'wrong_password_' . $i,
            ]);
            $response->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak cocok.']);
        }

        // 6th attempt should trigger RateLimiter lock
        $lockResponse = $this->post('/admin/login', [
            'email' => 'owner@itsfriday.id',
            'password' => 'any_attempt',
        ]);

        $lockResponse->assertSessionHasErrors('email');
        $errorMsg = session('errors')->first('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', $errorMsg);
    }

    public function test_product_stock_update_preserves_reservations_and_creates_audit_log(): void
    {
        $staff = User::where('role', 'store_admin')->firstOrFail();
        $order = Order::where('order_number', 'ORD-20261115-002')->firstOrFail();
        $sku = $order->items()->firstOrFail()->sku;
        $balance = StockBalance::forStore()->where('sku_id', $sku->id)->firstOrFail();
        $this->assertGreaterThan(0, $balance->reserved_qty);

        $this->actingAs($staff)->get(route('admin.store.products.show', $sku->product_id))->assertOk();
        $this->patch(route('admin.store.products.stock', $sku->product_id), [
            'sku_id' => $sku->id,
            'available_qty' => 5,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('stock_balances', [
            'id' => $balance->id,
            'available_qty' => 5,
            'reserved_qty' => $balance->reserved_qty,
            'physical_qty' => 5 + $balance->reserved_qty,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $staff->id,
            'action' => 'product.stock_update',
            'entity_type' => 'Sku',
            'entity_id' => $sku->id,
        ]);
    }

    public function test_crm_loyalty_is_automatic_and_dsr_actions_create_audit_logs(): void
    {
        $crm = User::where('role', 'crm_marketer')->firstOrFail();
        $owner = User::where('role', 'owner')->firstOrFail();
        $channel = Channel::firstOrFail();

        $customer = Customer::create([
            'ulid' => (string) Str::ulid(),
            'name' => 'Aisyah Humaira',
            'email' => 'aisyah.test@example.com',
            'phone' => '081299998888',
        ]);

        // Manual loyalty adjustment endpoint is removed
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.crm.loyalty.adjust'));

        // Loyalty points are awarded automatically when an order is marked paid
        $order = Order::create([
            'ulid' => (string) Str::ulid(),
            'channel_id' => $channel->id,
            'customer_id' => $customer->id,
            'order_number' => 'ORD-LOYALTY-001',
            'status' => 'pending_payment',
            'subtotal_idr' => 350000,
            'discount_idr' => 0,
            'shipping_cost_idr' => 0,
            'grand_total_idr' => 350000,
            'customer_name' => $customer->name,
            'customer_phone' => $customer->phone,
            'customer_email' => $customer->email,
            'shipping_address' => 'Jl. Kemang No. 1',
        ]);

        $this->actingAs($owner)->post(route('admin.store.orders.update-status', $order->id), [
            'status' => 'paid',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('loyalty_ledgers', [
            'customer_id' => $customer->id,
            'transaction_type' => 'EARN_PURCHASE',
            'reference_id' => 'ORD-LOYALTY-001',
            'points' => 35,
        ]);

        // Create DSR Request
        $dsr = DsrRequest::create([
            'ulid' => (string) Str::ulid(),
            'customer_id' => $customer->id,
            'request_type' => 'erase_data',
            'reason' => 'Permintaan penghapusan data pengguna sesuai UU PDP',
            'status' => 'submitted',
        ]);

        // DSR Erasure Process
        $dsrResponse = $this->actingAs($crm)->post(route('admin.crm.dsr.process', $dsr->id));
        $dsrResponse->assertSessionHas('success');

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $crm->id,
            'action' => 'dsr.process_erase_data',
            'entity_type' => 'DsrRequest',
            'entity_id' => $dsr->id,
        ]);

        // Verify customer data was anonymized
        $customer->refresh();
        $this->assertStringContainsString('anonymized_', $customer->email);
        $this->assertNull($customer->phone);
    }

    public function test_admin_can_manage_storefront_looks_and_series(): void
    {
        $admin = User::where('role', 'store_admin')->firstOrFail();
        $product = Product::where('is_active', true)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.store.slides.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.store.looks.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.store.series.index'))->assertOk();

        $this->actingAs($admin)->post(route('admin.store.slides.store'), [
            'eyebrow' => 'Promo Akhir Pekan',
            'title' => 'Iklan Kampanye Baru',
            'cta_label' => 'Belanja',
            'cta_url' => '/collections',
            'display_mode' => 'contain',
            'media_path' => '/images/models/model-a-1-front.webp',
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.store.slides.index'));

        $resp = $this->actingAs($admin)->post(route('admin.store.looks.store'), [
            'title' => 'Look Uji Coba',
            'product_id' => $product->id,
            'front_image' => '/images/models/model-a-1-front.webp',
            'sort_order' => 5,
            'is_active' => 1,
        ]);
        $resp->assertRedirect(route('admin.store.looks.index'));

        $this->assertDatabaseHas('home_looks', [
            'title' => 'Look Uji Coba',
            'product_id' => $product->id,
            'is_active' => 1,
        ]);

        $this->get(route('shop.home'))->assertOk()->assertSee('Look Uji Coba');

        // Admin orders CSV export
        $export = $this->actingAs($admin)->get(route('admin.store.orders.export'));
        $export->assertOk();
        $this->assertStringContainsString('text/csv', (string) $export->headers->get('content-type'));

        // Public waitlist registration on PDP
        $sku = $product->skus()->where('is_active', true)->firstOrFail();
        $this->post(route('shop.product.waitlist', $product->slug), [
            'sku_id' => $sku->id,
            'name' => 'Nadia Waitlist',
            'email' => 'nadia.waitlist@example.com',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('waitlist_entries', [
            'sku_id' => $sku->id,
            'email' => 'nadia.waitlist@example.com',
        ]);

        // Public loyalty balance check requires matching phone (prevents enumeration)
        $customerWithPoints = \App\Modules\Crm\Models\LoyaltyLedger::with('customer')->firstOrFail()->customer;
        $this->postJson(route('shop.checkout.loyalty-check'), [
            'email' => $customerWithPoints->email,
            'phone' => '089999999999',
        ])->assertOk()->assertJsonPath('points', 0);

        $this->postJson(route('shop.checkout.loyalty-check'), [
            'email' => $customerWithPoints->email,
            'phone' => $customerWithPoints->phone,
        ])->assertOk()->assertJsonStructure(['points', 'point_value_idr', 'max_discount_idr']);

        // Voucher & Drop toggles
        $voucher = \App\Modules\Store\Models\Voucher::firstOrFail();
        $this->actingAs($admin)->patch(route('admin.store.vouchers.toggle', $voucher->id))->assertSessionHas('success');
        $drop = \App\Modules\Store\Models\Drop::firstOrFail();
        $this->actingAs($admin)->patch(route('admin.store.drops.toggle', $drop->id))->assertSessionHas('success');

        // Product review submission with height/fit
        $this->post(route('shop.product.reviews.store', $product->slug), [
            'customer_name' => 'Rina Uji',
            'customer_email' => 'rina.uji@example.com',
            'rating' => 5,
            'reviewer_height_cm' => 159,
            'size_worn' => 'All Size',
            'fit_feedback' => 'pas',
            'comment' => 'Bahannya dingin dan jatuhnya pas sekali di betis.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('product_reviews', [
            'product_id' => $product->id,
            'customer_email' => 'rina.uji@example.com',
            'reviewer_height_cm' => 159,
        ]);

        // Shipping rate calculation & Free Shipping threshold
        $this->assertSame(15000, \App\Modules\Store\Services\ShippingRateService::calculate('JNE', 'DKI Jakarta', 300000));
        $this->assertSame(0, \App\Modules\Store\Services\ShippingRateService::calculate('JNE', 'Papua', 550000));

        // Scheduled commands execute cleanly
        $this->artisan('orders:expire-pending')->assertSuccessful();
        $this->artisan('crm:process-flows')->assertSuccessful();

        // Admin review moderation
        $this->actingAs($admin)->get(route('admin.store.reviews.index'))->assertOk();
        $review = \App\Modules\Store\Models\ProductReview::where('customer_email', 'rina.uji@example.com')->firstOrFail();
        $this->actingAs($admin)->patch(route('admin.store.reviews.toggle', $review->id))->assertSessionHas('success');
        $this->assertFalse($review->fresh()->is_approved);

        // Verified tracking 1-click reorder
        $paidOrder = Order::where('status', 'paid')->whereHas('items')->firstOrFail();
        $this->withSession(['tracking_verified_' . $paidOrder->order_number => true])
            ->post(route('shop.tracking.reorder', $paidOrder->order_number))
            ->assertRedirect(route('shop.cart'));

        // Odoo ERP Finance/Margin & Orders Kanban view
        $owner = User::where('role', 'owner')->firstOrFail();
        $this->actingAs($owner)->get(route('admin.finance.index'))->assertOk()->assertSee('Accounting');
        $this->actingAs($admin)->get(route('admin.store.orders.index', ['view' => 'kanban']))->assertOk()->assertSee('Menunggu Bayar');

        // SEO tags on catalog & product pages
        $this->get(route('shop.catalog'))->assertOk()->assertSee('CollectionPage', false)->assertSee('og:title', false);
        $this->get(route('shop.product', $product->slug))->assertOk()->assertSee('BreadcrumbList', false);
    }
}
