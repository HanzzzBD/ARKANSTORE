# Arkanstore

Arkanstore adalah aplikasi toko kebutuhan harian berbasis Laravel. Proyek ini menyediakan katalog produk, keranjang belanja, checkout dengan metode COD atau Midtrans, pelacakan status pesanan, serta panel admin untuk mengelola produk, pesanan, dan laporan.

## Fitur Utama
- Katalog produk dengan filter kategori dan stok.
- Keranjang belanja berbasis session.
- Checkout dengan metode pembayaran COD dan Midtrans.
- Halaman status pesanan dan detail pesanan.
- Pembatalan pesanan untuk status pending dan belum lunas.
- Admin dashboard dengan ringkasan pesanan, revenue, dan stok menipis.
- CRUD produk termasuk upload gambar.
- Manajemen pesanan dan perubahan status.
- Laporan harian, bulanan, dan tahunan (endpoint JSON).
- Integrasi Midtrans (Snap token + redirect_url) dan webhook pembayaran.
- Rate limiting percobaan pembayaran via middleware.

## Teknologi
- PHP 8.2, Laravel 12
- Vite 7, Tailwind CSS 4
- Database: SQLite/MySQL (sesuai konfigurasi `.env`)
- Midtrans Payment Gateway

## Struktur Singkat
- `routes/web.php` rute user dan admin.
- `app/Http/Controllers/UserController.php` alur katalog, keranjang, checkout, dan pembayaran.
- `app/Http/Controllers/AdminController.php` dashboard dan laporan.
- `app/Http/Controllers/ProductController.php` CRUD produk.
- `app/Http/Controllers/OrderController.php` manajemen pesanan.
- `app/Services/PaymentService.php` integrasi Midtrans.
- `database/migrations` skema database.
- `database/seeders` data contoh.

## Rute Penting
- `/` halaman utama.
- `/products` katalog produk.
- `/cart` keranjang belanja.
- `/order-status` cek status pesanan.
- `/admin/dashboard` dashboard admin (wajib login).
- `POST /payment/webhook` endpoint webhook Midtrans.

## Menjalankan Lokal
1. Install dependency backend.
   `composer install`
2. Install dependency frontend.
   `npm install`
3. Salin `.env.example` ke `.env`.
   Contoh PowerShell: `Copy-Item .env.example .env`
4. Generate app key.
   `php artisan key:generate`
5. Siapkan database lalu jalankan migrasi.
   `php artisan migrate`
6. Buat storage link untuk gambar produk dan bukti pembayaran.
   `php artisan storage:link`
7. (Opsional) Seed data contoh.
   `php artisan db:seed --class=AdminSeeder`
   `php artisan db:seed --class=ProductSeeder`
8. Jalankan aplikasi.
   `composer run dev`

Catatan: Perintah `composer run dev` menjalankan server, queue listener, pail, dan Vite secara bersamaan.

## Akun Admin (Seeder)
Jika menjalankan `AdminSeeder`, akun default:
- Email: `admin@warungsembako.com`
- Password: `password`

Segera ubah password untuk penggunaan nyata.

## Konfigurasi Midtrans
Tambahkan variabel berikut ke `.env`:

```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
MIDTRANS_WEBHOOK_ENDPOINT=/payment/webhook
MIDTRANS_VERIFY_SIGNATURE=true
```

Pengaturan pembayaran tersedia di `config/midtrans.php`. Detail integrasi dan flow dapat dilihat di `MIDTRANS_INTEGRATION.md`.

## Catatan Perilaku Sistem
- Stok produk berkurang saat checkout dan akan dikembalikan saat pesanan dibatalkan.
- Status pesanan yang dipakai: `pending`, `ready`, `completed`, `cancelled`.
- Pembatalan hanya bisa untuk status `pending` dan pembayaran belum `paid`.
- Upload gambar produk dan bukti pembayaran disimpan di `storage/app/public`.

## Lisensi
Project ini mengikuti lisensi yang dipakai Laravel (MIT), kecuali jika ditentukan lain.
