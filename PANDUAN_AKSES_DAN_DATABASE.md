# Panduan Lengkap Akses, Database (Laragon), & Dataset — DoranMarketplace

Dokumen ini merangkum seluruh data akses aplikasi, cara membuka & mengelola database SQLite di **Laragon (HeidiSQL)**, daftar lengkap tabel & dataset awal (`DatabaseSeeder`), serta perintah penting untuk mengelola proyek **DoranMarketplace**.

---

## 1. Informasi Proyek & Server Lokal

| Item | Detail |
| :--- | :--- |
| **Folder Proyek** | `D:\ZAGHLUL\project\DoranMarketplace` |
| **URL Toko (Storefront)** | `http://127.0.0.1:8000` |
| **URL Panel Admin** | `http://127.0.0.1:8000/admin` |
| **URL Login** | `http://127.0.0.1:8000/login` |
| **URL Daftar Akun Baru** | `http://127.0.0.1:8000/daftar` |
| **PHP Runtime (Laragon)** | `D:\software\laragon\bin\php\php-8.3.38-Win32-vs16-x64\php.exe` |
| **Composer (Laragon)** | `D:\software\laragon\bin\composer\composer.phar` |
| **Driver Database** | SQLite (`DB_CONNECTION=sqlite`) |
| **File Database (Dataset)** | `D:\ZAGHLUL\project\DoranMarketplace\database\database.sqlite` |
| **Mode Pembayaran** | Dummy Mode (`STORE_DUMMY_MODE=true`, kedaluwarsa 24 jam) |
| **Webhook Secret (Default)** | `doranmarketplace-dummy-webhook-secret` (Header: `X-Webhook-Signature`, HMAC-SHA256) |

---

## 2. Akun Login Demo

| Peran | Nama | Email | Password | No. HP |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Admin DoranMarketplace | `admin@doranmarketplace.id` | `AdminDoranMarketplace123!` | `081234567890` |
| **Pembeli** | Reza Mahendra | `reza@doranmarketplace.id` | `Pembeli123!` | `081298765432` |

> Anda juga bisa mendaftar akun pembeli baru kapan saja melalui `http://127.0.0.1:8000/daftar` atau checkout langsung sebagai **tamu (guest)**.

---

## 3. Daftar Semua Halaman & Endpoint

### A. Storefront (Pembeli & Tamu)
| Halaman | URL |
| :--- | :--- |
| Beranda | `http://127.0.0.1:8000/` |
| Katalog Produk | `http://127.0.0.1:8000/katalog` |
| Katalog Promo | `http://127.0.0.1:8000/katalog?promo=1` |
| Detail Produk | `http://127.0.0.1:8000/produk/{slug}` |
| Keranjang Belanja | `http://127.0.0.1:8000/keranjang` |
| Checkout | `http://127.0.0.1:8000/checkout` |
| Pembayaran & Simulasi Dummy | `http://127.0.0.1:8000/pembayaran/{orderNumber}` |
| Konfirmasi Pesanan | `http://127.0.0.1:8000/pesanan/{orderNumber}/konfirmasi` |
| Webhook Pembayaran (`POST`) | `http://127.0.0.1:8000/webhook/pembayaran` |
| Info Toko (Tentang / FAQ / Kontak / Kebijakan) | `/tentang`, `/faq`, `/kontak`, `/kebijakan` |

### B. Akun Pembeli (Perlu Login Pembeli)
| Halaman | URL |
| :--- | :--- |
| Profil, Alamat, Riwayat Pesanan & Wishlist | `http://127.0.0.1:8000/akun` |
| Detail Pesanan Pembeli | `http://127.0.0.1:8000/akun/pesanan/{orderNumber}` |
| Lupa Password (Mode Dummy) | `http://127.0.0.1:8000/lupa-password` |

### C. Panel Admin (Perlu Login Admin)
| Menu Admin | URL |
| :--- | :--- |
| Dashboard Toko | `http://127.0.0.1:8000/admin` |
| Kelola Produk | `http://127.0.0.1:8000/admin/produk` |
| Kelola Kategori | `http://127.0.0.1:8000/admin/kategori` |
| Kelola Pesanan | `http://127.0.0.1:8000/admin/pesanan` |
| Kelola Voucher | `http://127.0.0.1:8000/admin/voucher` |
| Kelola Banner | `http://127.0.0.1:8000/admin/banner` |
| Data Pelanggan | `http://127.0.0.1:8000/admin/pelanggan` |
| Permintaan Retur | `http://127.0.0.1:8000/admin/retur` |
| Laporan Penjualan & Ekspor CSV | `http://127.0.0.1:8000/admin/laporan` |
| Pengaturan Toko | `http://127.0.0.1:8000/admin/pengaturan` |

---

## 4. Cara Membuka Dataset (Database SQLite) di Laragon

Database DoranMarketplace menggunakan **SQLite** yang tersimpan di satu file:
`D:\ZAGHLUL\project\DoranMarketplace\database\database.sqlite`

Di folder Laragon Anda (`D:\software\laragon`) sudah terpasang **HeidiSQL** (`heidisql.exe` bertanda tangan digital valid + `sqlite3.dll` bawaan), sehingga bisa langsung membuka SQLite tanpa install aplikasi tambahan.

### Cara 1: Buka lewat Laragon -> HeidiSQL (Paling Mudah & Rekomendasi)
1. Buka **Laragon** (`D:\software\laragon\laragon.exe`), lalu klik tombol **Database** (atau buka langsung `D:\software\laragon\bin\heidisql\heidisql.exe`).
2. Di jendela **Session manager** HeidiSQL, klik tombol **New** (pojok kiri bawah) untuk membuat sesi baru, lalu beri nama misalnya `DoranMarketplace SQLite`.
3. Pada kolom **Network type**, ubah menjadi **`SQLite`** (jangan pilih MariaDB/MySQL).
4. Pada kolom **Library**, biarkan `sqlite3.dll` (sudah tersedia di folder HeidiSQL).
5. Pada kolom **Database filename**, klik ikon folder lalu pilih file:
   ```
   D:\ZAGHLUL\project\DoranMarketplace\database\database.sqlite
   ```
6. Klik **Save**, lalu klik **Open**.
7. Di panel kiri akan tampil seluruh **22 tabel** database DoranMarketplace. Klik nama tabel lalu buka tab **Data** untuk melihat/edit isi dataset, atau tab **Query** untuk menjalankan perintah SQL.

### Cara 2: Lihat / Query Cepat lewat Terminal (Laravel Tinker)
Buka PowerShell atau Terminal Laragon (`Cmder`), lalu jalankan:
```powershell
cd D:\ZAGHLUL\project\DoranMarketplace
php artisan tinker
```
Contoh perintah di dalam Tinker:
```php
App\Models\Product::with('variants')->get();
App\Models\User::all(['id', 'name', 'email', 'role']);
App\Models\Order::with(['items', 'payment', 'shipment'])->get();
```

### Cara 3 (Opsional): Jika Ingin Pindah dari SQLite ke MySQL Laragon
Saat ini proyek berjalan cepat & portabel dengan **SQLite** (tanpa perlu menyalakan service MySQL). Jika nanti ingin memakai **MySQL Laragon**:
1. Buka Laragon -> klik **Start All** (agar MySQL aktif) -> klik **Database** -> buat database kosong bernama `doranmarketplace`.
2. Ubah file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=doranmarketplace
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan:
   ```powershell
   php artisan migrate:fresh --seed
   ```

---

## 5. Struktur Database (22 Tabel)

| No | Nama Tabel | Jumlah Baris Awal | Fungsi |
| :-: | :--- | :-: | :--- |
| 1 | `users` | 2 | Akun admin & pelanggan |
| 2 | `addresses` | 1 | Buku alamat pengiriman pelanggan |
| 3 | `categories` | 7 | Kategori & sub-kategori produk (`parent_id`) |
| 4 | `products` | 10 | Daftar produk utama |
| 5 | `product_images` | 16 | Galeri foto produk |
| 6 | `product_variants` | 21 | Varian (platform/edisi/warna), SKU, harga & stok |
| 7 | `carts` | 0 | Keranjang belanja (tamu & login) |
| 8 | `cart_items` | 0 | Item di dalam keranjang |
| 9 | `vouchers` | 2 | Kode kupon diskon & kuota |
| 10 | `orders` | 1 | Data pesanan / invoice |
| 11 | `order_items` | 1 | Rincian item per pesanan |
| 12 | `payments` | 1 | Transaksi pembayaran & status |
| 13 | `shipments` | 1 | Kurir, layanan & nomor resi |
| 14 | `reviews` | 1 | Ulasan & rating produk |
| 15 | `wishlists` | 0 | Daftar produk favorit pelanggan |
| 16 | `return_requests` | 0 | Pengajuan retur / komplain pesanan |
| 17 | `store_notifications` | 0 | Log notifikasi status pesanan |
| 18 | `banners` | 3 | Slider banner promo di beranda |
| 19 | `settings` | 10 | Konfigurasi toko (nama, WA, kurir, pembayaran) |
| 20 | `migrations` | 7 | Riwayat migrasi Laravel |
| 21 | `sessions` | dinamis | Penyimpanan sesi browser |
| 22 | `password_reset_tokens` | 0 | Token reset kata sandi |

---

## 6. Isi Dataset Awal (`DatabaseSeeder`)

### A. Kategori (5 Utama + 2 Sub-Kategori)
| ID | Nama Kategori | Slug | Parent |
| :-: | :--- | :--- | :--- |
| 1 | PS5 | `ps5` | - |
| 2 | PC Games | `pc-games` | - |
| 3 | Nintendo | `nintendo` | - |
| 4 | Top-Up | `topup` | - |
| 5 | Gaming Gear | `gaming-gear` | - |
| 6 | PS5 Disc Edition | `ps5-disc` | PS5 |
| 7 | PC Steam Key | `steam-key` | PC Games |

### B. Produk & Varian (10 Produk, 21 Varian)
| Produk | Varian | SKU | Harga | Stok |
| :--- | :--- | :--- | ---: | :-: |
| Elden Ring: Erdtree (PS5) | PS5 Disc | `ELDEN-PS5-DISC` | Rp 699.000 | 18 |
| Elden Ring: Erdtree (PS5) | PS5 Digital | `ELDEN-PS5-DIGI` | Rp 679.000 | 30 |
| Elden Ring: Erdtree (PS5) | PC Steam | `ELDEN-PC-STEAM` | Rp 649.000 | 25 |
| Elden Ring: Erdtree (PS5) | Deluxe | `ELDEN-DELUXE` | Rp 899.000 | 6 |
| Cyberpunk 2077 Ultimate (PC) | PC Steam Key | `CP2077-STEAM` | Rp 429.000 | 45 |
| Cyberpunk 2077 Ultimate (PC) | GOG Key | `CP2077-GOG` | Rp 419.000 | 20 |
| DualSense Controller Midnight | Midnight Black | `DS5-MIDNIGHT` | Rp 1.099.000 | 14 |
| DualSense Controller Midnight | Cobalt Blue | `DS5-COBALT` | Rp 1.149.000 | 4 |
| Steam Wallet Rp 250.000 | IDR 250.000 | `SW-IDR-250` | Rp 245.000 | 100 |
| Steam Wallet Rp 250.000 | IDR 500.000 | `SW-IDR-500` | Rp 489.000 | 60 |
| Black Myth: Wukong (PC) | Standard Edition | `WUKONG-STD` | Rp 649.000 | 30 |
| Black Myth: Wukong (PC) | Deluxe Edition | `WUKONG-DLX` | Rp 769.000 | 12 |
| EA Sports FC 26 (PS5) | PS5 Disc | `FC26-PS5-DISC` | Rp 799.000 | 22 |
| EA Sports FC 26 (PS5) | PS5 Digital | `FC26-PS5-DIGI` | Rp 779.000 | 15 |
| Zelda: Tears of the Kingdom | Switch Physical | `ZELDA-TOTK-PHY` | Rp 729.000 | 19 |
| Zelda: Tears of the Kingdom | eShop Digital | `ZELDA-TOTK-DIG` | Rp 709.000 | 25 |
| Headset Gaming Wireless Pro | Matte Black | `HGWP-BLK` | Rp 899.000 | 11 |
| Headset Gaming Wireless Pro | Arctic White | `HGWP-WHT` | Rp 899.000 | 3 |
| Nintendo Switch OLED White | OLED White | `NSW-OLED-WHT` | Rp 4.399.000 | 8 |
| Nintendo Switch OLED White | OLED Neon Red/Blue | `NSW-OLED-NEON` | Rp 4.399.000 | 5 |
| PlayStation Store Gift Card Rp 500.000 | IDR 500.000 | `PSN-IDR-500` | Rp 495.000 | 50 |

> Varian dengan stok <= 5 (`Cobalt Blue` = 4, `Arctic White` = 3, `OLED Neon Red/Blue` = 5) otomatis muncul pada widget **Stok Menipis** di Dashboard Admin.

### C. Voucher Promo
| Kode Voucher | Tipe | Nilai | Minimal Belanja | Kuota |
| :--- | :--- | :--- | ---: | :-: |
| `DORANMARKETPLACE10` | Persen | 10% | Rp 200.000 | 100 |
| `DISKON50K` | Nominal | Rp 50.000 | Rp 500.000 | 50 |

### D. Banner Beranda (3 Slide)
1. **Winter Game Sale** — *Level Up Koleksi Game Kamu* (`/katalog?promo=1`)
2. **Instan Delivery** — *Top-Up & Voucher Instan 24 Jam* (`/katalog?kategori=topup`)
3. **Pre-Order Resmi** — *Pre-Order Judul AAA Terbaru* (`/katalog?sort=terbaru`)

### E. Contoh Pesanan & Ulasan
- **No. Order:** `NP-20261220-0001` (Pembeli: Reza Mahendra)
- **Produk:** Elden Ring: Erdtree (PS5) — PS5 Disc (`x1`)
- **Total:** Rp 714.000 (Subtotal Rp 699.000 + Ongkir JNE Reguler Rp 15.000)
- **Pembayaran:** QRIS (`DUMMY-QRIS-0001`, status: `berhasil`)
- **Pengiriman:** JNE Reguler, Resi `JNE-NP-88990011` (`terkirim`), Status Pesanan: `selesai`
- **Ulasan:** Rating 5/5 pada produk Elden Ring

### F. Kurir & Metode Pembayaran Aktif (`config/store.php`)
- **Kurir:**
  - `digital` — DoranMarketplace Digital / Kirim Kode Instan (Rp 0)
  - `jne_reg` — JNE Reguler (mulai Rp 15.000, +Rp 9.000/kg)
  - `jnt_exp` — J&T Express (mulai Rp 18.000, +Rp 10.000/kg)
  - `sicepat_best` — SiCepat BEST (mulai Rp 24.000, +Rp 12.000/kg)
- **Metode Pembayaran:** `qris`, `va_bca`, `va_mandiri`, `ewallet_gopay`

---

## 7. Perintah Penting Sehari-hari

Jalankan di PowerShell / Terminal dari folder `D:\ZAGHLUL\project\DoranMarketplace`:

```powershell
# Menjalankan server lokal (atau cukup klik 2x mulai-toko.bat)
php artisan serve

# Menjalankan semua pengujian otomatis
php artisan test

# Reset ulang seluruh database & isi ulang dataset awal
php artisan migrate:fresh --seed

# Bersihkan cache tampilan / konfigurasi jika mengubah .env atau Blade
php artisan optimize:clear
```
