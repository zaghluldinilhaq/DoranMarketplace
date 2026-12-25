<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengaturan Toko (settings)
        $settings = [
            'store_name' => 'DoranMarketplace',
            'store_tagline' => 'Toko game digital, kaset konsol original, dan perlengkapan gaming terpercaya di Indonesia.',
            'store_address' => 'Jl. Senopati No. 88, Jakarta Selatan',
            'whatsapp' => '+62 812-3456-7890',
            'email' => 'support@doranmarketplace.id',
            'instagram' => 'https://instagram.com/doranmarketplace.id',
            'discord' => 'https://discord.gg/doranmarketplace',
            'youtube' => 'https://youtube.com/@doranmarketplace',
            'active_couriers' => json_encode(['digital', 'jne_reg', 'jnt_exp', 'sicepat_best']),
            'active_payments' => json_encode(['qris', 'va_bca', 'va_mandiri', 'ewallet_gopay']),
        ];

        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        // 2. Pengguna (Admin & Pembeli Contoh)
        $admin = User::updateOrCreate(
            ['email' => 'admin@doranmarketplace.id'],
            [
                'name' => 'Admin DoranMarketplace',
                'phone' => '081234567890',
                'password' => Hash::make('AdminDoranMarketplace123!'),
                'role' => 'admin',
            ]
        );

        $buyer = User::updateOrCreate(
            ['email' => 'reza@doranmarketplace.id'],
            [
                'name' => 'Reza Mahendra',
                'phone' => '081298765432',
                'password' => Hash::make('Pembeli123!'),
                'role' => 'pelanggan',
            ]
        );

        Address::firstOrCreate(
            ['user_id' => $buyer->id, 'penerima' => 'Reza Mahendra'],
            [
                'phone' => '081298765432',
                'provinsi' => 'DKI Jakarta',
                'kota' => 'Jakarta Selatan',
                'kecamatan' => 'Kebayoran Baru',
                'kode_pos' => '12190',
                'alamat_lengkap' => 'Jl. Gunawarman No. 42, RT 04/RW 02',
                'is_default' => true,
            ]
        );

        // 3. Kategori & Sub-Kategori (categories)
        $ps5 = Category::updateOrCreate(['slug' => 'ps5'], ['name' => 'PS5', 'icon' => 'sports_esports']);
        $pc = Category::updateOrCreate(['slug' => 'pc-games'], ['name' => 'PC Games', 'icon' => 'desktop_windows']);
        $switch = Category::updateOrCreate(['slug' => 'nintendo'], ['name' => 'Nintendo', 'icon' => 'stadia_controller']);
        $topup = Category::updateOrCreate(['slug' => 'topup'], ['name' => 'Top-Up', 'icon' => 'confirmation_number']);
        $gear = Category::updateOrCreate(['slug' => 'gaming-gear'], ['name' => 'Gaming Gear', 'icon' => 'headset_mic']);

        // Sub-kategori bertingkat (parent_id)
        Category::updateOrCreate(['slug' => 'ps5-disc'], ['name' => 'PS5 Disc Edition', 'parent_id' => $ps5->id, 'icon' => 'album']);
        Category::updateOrCreate(['slug' => 'steam-key'], ['name' => 'PC Steam Key', 'parent_id' => $pc->id, 'icon' => 'key']);

        // 4. Banner Slider Beranda (banners)
        $heroImage = 'images/banners/hero-winter.svg';
        $heroTopup = 'images/banners/hero-topup.svg';
        $heroPreorder = 'images/banners/hero-preorder.svg';

        $banners = [
            [
                'title' => 'Level Up Koleksi Game Kamu',
                'subtitle' => 'Diskon hingga 35% untuk game PS5, PC Steam key instan, dan perangkat gaming resmi.',
                'badge_text' => 'Winter Game Sale',
                'image' => $heroImage,
                'link' => '/katalog?promo=1',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Top-Up & Voucher Instan 24 Jam',
                'subtitle' => 'Steam Wallet, PlayStation Plus, dan Nintendo eShop masuk otomatis dalam hitungan detik.',
                'badge_text' => 'Instan Delivery',
                'image' => $heroTopup,
                'link' => '/katalog?kategori=topup',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Pre-Order Judul AAA Terbaru',
                'subtitle' => 'Dapatkan bonus DLC eksklusif dan pengiriman hari pertama ke seluruh Indonesia.',
                'badge_text' => 'Pre-Order Resmi',
                'image' => $heroPreorder,
                'link' => '/katalog?sort=terbaru',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $b) {
            Banner::updateOrCreate(['title' => $b['title']], $b);
        }

        // 5. Produk, Foto, dan Varian (products, product_images, product_variants)
        $imgElden = 'images/products/elden-ring.svg';
        $imgCyberpunk = 'images/products/cyberpunk-2077.svg';
        $imgDualSense = 'images/products/dualsense-midnight.svg';
        $imgSteam = 'images/products/steam-wallet.svg';
        $imgWukong = 'images/products/black-myth-wukong.svg';
        $imgFc26 = 'images/products/fc-26.svg';
        $imgZelda = 'images/products/zelda-totk.svg';
        $imgHeadset = 'images/products/headset-pro.svg';
        $imgSwitch = 'images/products/switch-oled.svg';
        $imgPsn = 'images/products/psn-gift-card.svg';

        $productsData = [
            [
                'category_id' => $ps5->id,
                'name' => 'Elden Ring: Erdtree (PS5)',
                'slug' => 'elden-ring-shadow-of-the-erdtree-ps5',
                'description' => 'Jelajahi Land of Shadow dalam ekspansi terbesar Elden Ring. Edisi ini mencakup game utama beserta ekspansi Shadow of the Erdtree dengan dukungan resolusi 4K 60fps dan fitur haptic feedback DualSense penuh.',
                'price' => 849000,
                'discount_price' => 699000,
                'weight_gram' => 200,
                'is_featured' => true,
                'images' => [$imgElden, $heroImage, $imgDualSense, $imgWukong],
                'variants' => [
                    ['name' => 'PS5 Disc', 'sku' => 'ELDEN-PS5-DISC', 'price' => 699000, 'stock' => 18],
                    ['name' => 'PS5 Digital', 'sku' => 'ELDEN-PS5-DIGI', 'price' => 679000, 'stock' => 30],
                    ['name' => 'PC Steam', 'sku' => 'ELDEN-PC-STEAM', 'price' => 649000, 'stock' => 25],
                    ['name' => 'Deluxe', 'sku' => 'ELDEN-DELUXE', 'price' => 899000, 'stock' => 6],
                ],
            ],
            [
                'category_id' => $pc->id,
                'name' => 'Cyberpunk 2077 Ultimate (PC)',
                'slug' => 'cyberpunk-2077-ultimate-pc',
                'description' => 'Paket lengkap Cyberpunk 2077 beserta ekspansi Phantom Liberty untuk PC Steam Key Region Global. Aktivasi instan dengan pembaruan 2.1 penuh.',
                'price' => 649000,
                'discount_price' => 429000,
                'weight_gram' => 0,
                'is_featured' => true,
                'images' => [$imgCyberpunk, $heroImage],
                'variants' => [
                    ['name' => 'PC Steam Key', 'sku' => 'CP2077-STEAM', 'price' => 429000, 'stock' => 45],
                    ['name' => 'GOG Key', 'sku' => 'CP2077-GOG', 'price' => 419000, 'stock' => 20],
                ],
            ],
            [
                'category_id' => $gear->id,
                'name' => 'DualSense Controller Midnight',
                'slug' => 'dualsense-controller-midnight',
                'description' => 'Kontroler nirkabel resmi PlayStation 5 warna Midnight Black dengan adaptive trigger, haptic feedback presisi tinggi, dan garansi resmi Sony Indonesia 1 tahun.',
                'price' => 1299000,
                'discount_price' => 1099000,
                'weight_gram' => 450,
                'is_featured' => true,
                'images' => [$imgDualSense, $heroImage],
                'variants' => [
                    ['name' => 'Midnight Black', 'sku' => 'DS5-MIDNIGHT', 'price' => 1099000, 'stock' => 14],
                    ['name' => 'Cobalt Blue', 'sku' => 'DS5-COBALT', 'price' => 1149000, 'stock' => 4],
                ],
            ],
            [
                'category_id' => $topup->id,
                'name' => 'Steam Wallet Rp 250.000',
                'slug' => 'steam-wallet-250k',
                'description' => 'Kode voucher Steam Wallet nominal Rp 250.000 resmi Region Indonesia (IDR). Kode dikirim otomatis setelah pembayaran terkonfirmasi.',
                'price' => 265000,
                'discount_price' => 245000,
                'weight_gram' => 0,
                'is_featured' => true,
                'images' => [$imgSteam],
                'variants' => [
                    ['name' => 'IDR 250.000', 'sku' => 'SW-IDR-250', 'price' => 245000, 'stock' => 100],
                    ['name' => 'IDR 500.000', 'sku' => 'SW-IDR-500', 'price' => 489000, 'stock' => 60],
                ],
            ],
            [
                'category_id' => $pc->id,
                'name' => 'Black Myth: Wukong (PC)',
                'slug' => 'black-myth-wukong-pc',
                'description' => 'Action RPG bertema mitologi Journey to the West dengan grafis Unreal Engine 5 memukau. Aktivasi resmi Steam Key Indonesia.',
                'price' => 799000,
                'discount_price' => 649000,
                'weight_gram' => 0,
                'is_featured' => false,
                'images' => [$imgWukong, $heroImage],
                'variants' => [
                    ['name' => 'Standard Edition', 'sku' => 'WUKONG-STD', 'price' => 649000, 'stock' => 30],
                    ['name' => 'Deluxe Edition', 'sku' => 'WUKONG-DLX', 'price' => 769000, 'stock' => 12],
                ],
            ],
            [
                'category_id' => $ps5->id,
                'name' => 'EA Sports FC 26 (PS5)',
                'slug' => 'ea-sports-fc-26-ps5',
                'description' => 'Rasakan pengalaman sepak bola generasi terbaru dengan HyperMotion V, mode Career terbaru, dan Ultimate Team lintas platform.',
                'price' => 999000,
                'discount_price' => 799000,
                'weight_gram' => 180,
                'is_featured' => false,
                'images' => [$imgFc26],
                'variants' => [
                    ['name' => 'PS5 Disc', 'sku' => 'FC26-PS5-DISC', 'price' => 799000, 'stock' => 22],
                    ['name' => 'PS5 Digital', 'sku' => 'FC26-PS5-DIGI', 'price' => 779000, 'stock' => 15],
                ],
            ],
            [
                'category_id' => $switch->id,
                'name' => 'Zelda: Tears of the Kingdom',
                'slug' => 'zelda-tears-of-the-kingdom',
                'description' => 'Petualangan epik Link melintasi langit dan daratan Hyrule dengan kemampuan Ultrahand dan Fuse di Nintendo Switch.',
                'price' => 849000,
                'discount_price' => 729000,
                'weight_gram' => 120,
                'is_featured' => false,
                'images' => [$imgZelda],
                'variants' => [
                    ['name' => 'Switch Physical', 'sku' => 'ZELDA-TOTK-PHY', 'price' => 729000, 'stock' => 19],
                    ['name' => 'eShop Digital', 'sku' => 'ZELDA-TOTK-DIG', 'price' => 709000, 'stock' => 25],
                ],
            ],
            [
                'category_id' => $gear->id,
                'name' => 'Headset Gaming Wireless Pro',
                'slug' => 'headset-gaming-wireless-pro',
                'description' => 'Headset gaming nirkabel 2.4GHz ultra-low latency dengan driver 50mm surround 7.1, mikrofon noise-canceling, dan baterai 40 jam.',
                'price' => 1150000,
                'discount_price' => 899000,
                'weight_gram' => 600,
                'is_featured' => false,
                'images' => [$imgHeadset],
                'variants' => [
                    ['name' => 'Matte Black', 'sku' => 'HGWP-BLK', 'price' => 899000, 'stock' => 11],
                    ['name' => 'Arctic White', 'sku' => 'HGWP-WHT', 'price' => 899000, 'stock' => 3],
                ],
            ],
            [
                'category_id' => $switch->id,
                'name' => 'Nintendo Switch OLED White',
                'slug' => 'nintendo-switch-oled-white',
                'description' => 'Konsol Nintendo Switch model OLED 7-inch dengan dock LAN port, penyimpanan internal 64GB, dan garansi toko resmi 1 tahun.',
                'price' => 4899000,
                'discount_price' => 4399000,
                'weight_gram' => 1400,
                'is_featured' => true,
                'images' => [$imgSwitch],
                'variants' => [
                    ['name' => 'OLED White', 'sku' => 'NSW-OLED-WHT', 'price' => 4399000, 'stock' => 8],
                    ['name' => 'OLED Neon Red/Blue', 'sku' => 'NSW-OLED-NEON', 'price' => 4399000, 'stock' => 5],
                ],
            ],
            [
                'category_id' => $topup->id,
                'name' => 'PlayStation Store Gift Card Rp 500.000',
                'slug' => 'psn-gift-card-500k',
                'description' => 'Voucher saldo PSN Region 3 Indonesia resmi senilai Rp 500.000 untuk beli game PS5 & langganan PS Plus.',
                'price' => 520000,
                'discount_price' => 495000,
                'weight_gram' => 0,
                'is_featured' => false,
                'images' => [$imgPsn],
                'variants' => [
                    ['name' => 'IDR 500.000', 'sku' => 'PSN-IDR-500', 'price' => 495000, 'stock' => 50],
                ],
            ],
        ];

        $seededProducts = [];
        foreach ($productsData as $pData) {
            $product = Product::updateOrCreate(
                ['slug' => $pData['slug']],
                [
                    'category_id' => $pData['category_id'],
                    'name' => $pData['name'],
                    'description' => $pData['description'],
                    'price' => $pData['price'],
                    'discount_price' => $pData['discount_price'],
                    'weight_gram' => $pData['weight_gram'],
                    'is_active' => true,
                    'is_featured' => $pData['is_featured'],
                ]
            );

            if ($product->images()->count() === 0) {
                foreach ($pData['images'] as $idx => $imgUrl) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $imgUrl,
                        'is_primary' => $idx === 0,
                        'sort_order' => $idx + 1,
                    ]);
                }
            }

            foreach ($pData['variants'] as $v) {
                ProductVariant::updateOrCreate(
                    ['sku' => $v['sku']],
                    [
                        'product_id' => $product->id,
                        'name' => $v['name'],
                        'price' => $v['price'],
                        'stock' => $v['stock'],
                    ]
                );
            }

            $seededProducts[] = $product;
        }

        // 6. Voucher Promo (vouchers)
        Voucher::updateOrCreate(
            ['code' => 'DORANMARKETPLACE10'],
            [
                'type' => 'persen',
                'value' => 10,
                'min_purchase' => 200000,
                'quota' => 100,
                'start_at' => now()->subDays(7),
                'end_at' => now()->addMonths(6),
            ]
        );

        Voucher::updateOrCreate(
            ['code' => 'DISKON50K'],
            [
                'type' => 'nominal',
                'value' => 50000,
                'min_purchase' => 500000,
                'quota' => 50,
                'start_at' => now()->subDays(7),
                'end_at' => now()->addMonths(6),
            ]
        );

        // 7. Contoh Pesanan Selesai + Review (untuk menampilkan ulasan asli & statistik dashboard)
        $elden = $seededProducts[0];
        $eldenVariant = $elden->variants()->first();

        $sampleOrder = Order::firstOrCreate(
            ['order_number' => 'NP-20261220-0001'],
            [
                'user_id' => $buyer->id,
                'address' => [
                    'penerima' => 'Reza Mahendra',
                    'phone' => '081298765432',
                    'email' => 'reza@doranmarketplace.id',
                    'provinsi' => 'DKI Jakarta',
                    'kota' => 'Jakarta Selatan',
                    'kecamatan' => 'Kebayoran Baru',
                    'kode_pos' => '12190',
                    'alamat_lengkap' => 'Jl. Gunawarman No. 42, RT 04/RW 02',
                ],
                'subtotal' => 699000,
                'shipping_cost' => 15000,
                'discount' => 0,
                'total' => 714000,
                'status' => Order::STATUS_SELESAI,
                'payment_deadline_at' => now()->subDays(3),
            ]
        );

        if ($sampleOrder->items()->count() === 0) {
            OrderItem::create([
                'order_id' => $sampleOrder->id,
                'product_id' => $elden->id,
                'variant_id' => $eldenVariant?->id,
                'product_name' => $elden->name,
                'variant_name' => $eldenVariant?->name,
                'price' => 699000,
                'qty' => 1,
            ]);

            Payment::create([
                'order_id' => $sampleOrder->id,
                'method' => 'qris',
                'provider_ref' => 'DUMMY-QRIS-0001',
                'amount' => 714000,
                'status' => Payment::STATUS_BERHASIL,
                'paid_at' => now()->subDays(4),
            ]);

            Shipment::create([
                'order_id' => $sampleOrder->id,
                'courier' => 'JNE',
                'service' => 'Reguler',
                'tracking_number' => 'JNE-NP-88990011',
                'status' => 'terkirim',
                'shipped_at' => now()->subDays(3),
            ]);
        }

        Review::firstOrCreate(
            [
                'product_id' => $elden->id,
                'user_id' => $buyer->id,
                'order_id' => $sampleOrder->id,
            ],
            [
                'rating' => 5,
                'comment' => 'Segel asli Region 3, packing aman pakai bubble wrap tebal dan langsung sampai hari itu juga.',
            ]
        );
    }
}
