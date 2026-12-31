<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_catalog_and_product_detail_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('DoranMarketplace');
        $this->get('/katalog')->assertOk()->assertSee('Elden Ring');

        $product = Product::firstOrFail();
        $this->get('/produk/'.$product->slug)->assertOk()->assertSee($product->name);
    }

    public function test_guest_checkout_deducts_stock_and_expiry_restores_stock(): void
    {
        $product = Product::where('slug', 'elden-ring-shadow-of-the-erdtree-ps5')->firstOrFail();
        $variant = $product->variants()->firstOrFail();
        $initialStock = $variant->stock;

        $this->post('/keranjang/tambah', [
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'qty' => 2,
            'action' => 'cart',
        ])->assertRedirect('/keranjang');

        $this->post('/keranjang/voucher', ['code' => 'DORANMARKETPLACE10'])
            ->assertSessionHas('applied_voucher_code', 'DORANMARKETPLACE10');

        $checkoutRes = $this->post('/checkout', [
            'penerima' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta Selatan',
            'kecamatan' => 'Setiabudi',
            'kode_pos' => '12910',
            'alamat_lengkap' => 'Jl. Sudirman Kav 10',
            'courier' => 'jne_reg',
            'payment_method' => 'qris',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $checkoutRes->assertRedirect('/pembayaran/'.$order->order_number);

        $this->assertEquals($initialStock - 2, $variant->fresh()->stock);
        $this->assertTrue($order->discount > 0);

        // Simulasi kedaluwarsa mengembalikan stok
        $this->post('/pembayaran/'.$order->order_number.'/simulasi', ['action' => 'expire'])
            ->assertRedirect('/pembayaran/'.$order->order_number);

        $this->assertEquals(Order::STATUS_DIBATALKAN, $order->fresh()->status);
        $this->assertEquals($initialStock, $variant->fresh()->stock);
    }

    public function test_payment_webhook_verifies_signature_and_marks_order_paid(): void
    {
        $product = Product::firstOrFail();
        $variant = ProductVariant::where('product_id', $product->id)->firstOrFail();

        $this->post('/keranjang/tambah', [
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'qty' => 1,
        ]);

        $this->post('/checkout', [
            'penerima' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '081111222333',
            'provinsi' => 'Jawa Barat',
            'kota' => 'Bandung',
            'kecamatan' => 'Coblong',
            'kode_pos' => '40132',
            'alamat_lengkap' => 'Jl. Dago No. 12',
            'courier' => 'jne_reg',
            'payment_method' => 'va_bca',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $payload = json_encode([
            'order_number' => $order->order_number,
            'status' => 'berhasil',
            'provider_ref' => 'MIDTRANS-TEST-123',
        ]);
        $signature = hash_hmac('sha256', $payload, config('store.webhook_secret'));

        $this->withHeaders(['X-Webhook-Signature' => 'invalid'])
            ->postJson('/webhook/pembayaran', json_decode($payload, true))
            ->assertStatus(401);

        $this->call('POST', '/webhook/pembayaran', [], [], [], [
            'HTTP_X-Webhook-Signature' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertOk();

        $this->assertEquals(Order::STATUS_DIBAYAR, $order->fresh()->status);
    }

    public function test_payment_page_renders_distinct_dummy_ui_for_all_four_methods(): void
    {
        $product = Product::firstOrFail();
        $variant = ProductVariant::where('product_id', $product->id)->firstOrFail();

        $cases = [
            'qris' => ['Scan Kode QRIS', 'NMID:', 'Unduh Kode QR'],
            'va_bca' => ['Bank Central Asia (BCA)', 'Nomor Virtual Account BCA', 'm-BCA (BCA Mobile)'],
            'va_mandiri' => ['Bank Mandiri', 'Nomor Virtual Account Mandiri', "Livin' by Mandiri"],
            'ewallet_gopay' => ['Pembayaran E-Wallet Instan', 'GoPay', 'OVO', 'DANA', 'Kirim Permintaan Bayar'],
        ];

        foreach ($cases as $method => $expectedTexts) {
            $this->post('/keranjang/tambah', [
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'qty' => 1,
            ]);

            $this->post('/checkout', [
                'penerima' => 'Tester Payment',
                'email' => 'tester@example.com',
                'phone' => '081234567890',
                'provinsi' => 'DKI Jakarta',
                'kota' => 'Jakarta Pusat',
                'kecamatan' => 'Menteng',
                'kode_pos' => '10310',
                'alamat_lengkap' => 'Jl. MH Thamrin No. 1',
                'courier' => 'jne_reg',
                'payment_method' => $method,
            ]);

            $order = Order::latest('id')->firstOrFail();
            $response = $this->get('/pembayaran/'.$order->order_number)->assertOk();

            foreach ($expectedTexts as $text) {
                $response->assertSee($text);
            }
        }
    }
}
