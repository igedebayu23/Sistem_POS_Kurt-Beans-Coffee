# Kurt Beans Coffee — POS & Inventory System (Sprint 1 MVP)

Sistem Point of Sale (POS) dan manajemen penyimpanan bahan baku untuk operasional *coffee shop* (*Single-Operator MVP* — Owner).

## Tech Stack
- **Backend:** PHP 8.3+, Laravel, Laravel Breeze (Blade)
- **Frontend:** Blade + Tailwind CSS + Alpine.js (Vite)
- **Database:** SQLite (default lokal) / MySQL / MariaDB

## Fitur Sprint 1
1. **Autentikasi Owner & Navigasi Sidebar**
   - Akun default via seeder: `owner@coffeeshop.com` / `password`
   - Rute publik `/register` dinonaktifkan
   - Redirect setelah login langsung ke `/pos`
2. **Manajemen Menu & Kategori** (`/products`, `/categories`)
   - CRUD Kategori (cegah hapus jika kategori masih memiliki produk)
   - CRUD Produk dengan upload gambar (`storage/app/public/products`, maks 2MB, format `jpg, jpeg, png, webp`)
   - *Quick Toggle* status ketersediaan (**Tersedia / Habis**) secara instan
3. **Inventory & Catatan Belanja** (`/ingredients`, `/stock-ins`)
   - CRUD Master Bahan Baku beserta satuan (`gram`, `ml`, `pcs`, dll.)
   - Pencatatan Stok Masuk (*Restock Log*) yang menambah `current_stock` secara atomik via `DB::transaction()`
4. **Kasir POS Split-Screen** (`/pos`)
   - Katalog cepat khusus produk `is_available = true`, filter kategori, dan pencarian *real-time*
   - Keranjang dinamis (`+`/`-`, hapus item, catatan per item, kalkulasi total otomatis)
   - Pembayaran **Tunai** (tombol cepat Uang Pas, 20rb, 50rb, 100rb + validasi uang kurang) dan **QRIS** (konfirmasi manual)
   - Generator nomor invoice unik `INV-YYYYMMDD-XXXX` & modal Struk Digital

## Cara Instalasi Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Opsional — isi contoh kategori, menu kopi, dan bahan baku untuk uji coba:

```bash
php artisan db:seed --class=SampleCatalogSeeder
```

Jalankan server pengembangan:

```bash
php artisan serve
```

## Beralih dari SQLite ke MySQL / MariaDB
Ubah bagian konfigurasi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coffee_shop_pos
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:

```bash
php artisan migrate:fresh --seed
```

## Pengujian Otomatis

```bash
php artisan test
```
