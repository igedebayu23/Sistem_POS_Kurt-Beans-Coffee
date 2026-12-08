# Product Requirements Document (PRD) — Sprint 1: Coffee Shop POS & Inventory MVP

## 1. Ringkasan Proyek
* **Nama Produk:** Coffee Shop POS & Inventory System (Single-Operator MVP)
* **Tech Stack:** PHP 8.3+, Laravel 11/12, MySQL/MariaDB, Blade + Tailwind CSS (atau Livewire 3 / Alpine.js untuk interaktivitas halaman POS), Laravel Breeze (Authentication).
* **Aktor Pengguna:** **Owner** (Single Actor — bertindak sekaligus sebagai pemilik, kasir, dan pengelola gudang).
* **Tujuan Sprint 1:** Membangun fondasi operasional inti sehingga Owner dapat login, mengelola daftar menu kopi, mencatat stok belanja bahan baku, dan memproses transaksi kasir (POS) hingga tersimpan menjadi nota.
* **Out of Scope (Dilarang Dikerjakan di Sprint 1):**
  * Pemotongan stok bahan baku otomatis berdasarkan resep (*BOM / auto-deduct*).
  * Manajemen multi-role / akun kasir terpisah.
  * Halaman laporan keuangan, grafik bulanan, atau rekap penjualan harian (*Daily Closing*).
  * Integrasi payment gateway otomatis (QRIS menggunakan konfirmasi manual).

---

## 2. Arsitektur Database (Schema & Relasi)

Gunakan tipe data `decimal(12, 2)` untuk seluruh nilai mata uang (Rupiah) agar presisi.

### 2.1. `users`
* `id` (PK)
* `name` (string)
* `email` (string, unique)
* `password` (string)
* `role` (string, default: `'owner'`) — *disiapkan untuk skalabilitas masa depan, namun belum dipakai untuk pembatasan akses kompleks di Sprint 1.*
* `timestamps`

### 2.2. `categories`
* `id` (PK)
* `name` (string, unique) — contoh: *Espresso Based, Non-Coffee, Manual Brew, Snack*.
* `slug` (string, unique)
* `timestamps`

### 2.3. `products`
* `id` (PK)
* `category_id` (FK -> `categories.id`, `onDelete('cascade')`)
* `name` (string)
* `price` (decimal 12, 2)
* `image` (string, nullable) — path penyimpanan foto menu di `storage/app/public/products`.
* `is_available` (boolean, default: `true`) — penanda status **Tersedia / Habis**.
* `timestamps`

### 2.4. `ingredients` (Master Item Penyimpanan)
* `id` (PK)
* `name` (string) — contoh: *Biji Kopi Arabika, Susu UHT Full Cream, Sirup Caramel, Cup 16oz*.
* `unit` (string) — contoh: `gram`, `ml`, `pcs`.
* `current_stock` (decimal 10, 2, default: `0`)
* `timestamps`

### 2.5. `stock_ins` (Catatan Belanja / Stok Masuk)
* `id` (PK)
* `ingredient_id` (FK -> `ingredients.id`, `onDelete('cascade')`)
* `quantity` (decimal 10, 2) — jumlah stok yang dibeli.
* `purchase_cost` (decimal 12, 2) — nominal biaya belanja dalam Rupiah.
* `purchase_date` (date)
* `notes` (text, nullable) — keterangan supplier atau catatan belanja.
* `timestamps`

### 2.6. `orders` (Header Transaksi POS)
* `id` (PK)
* `user_id` (FK -> `users.id`)
* `invoice_number` (string, unique) — format: `INV-YYYYMMDD-XXXX` (contoh: `INV-20261208-0001`).
* `customer_name` (string, nullable) — nama panggilan pelanggan untuk pemanggilan pesanan.
* `total_amount` (decimal 12, 2)
* `payment_method` (enum: `'cash'`, `'qris'`)
* `cash_received` (decimal 12, 2, nullable) — wajib terisi jika `payment_method === 'cash'`.
* `change_amount` (decimal 12, 2, default: `0`) — kembalian (`cash_received - total_amount`).
* `timestamps`

### 2.7. `order_items` (Detail Item Transaksi)
* `id` (PK)
* `order_id` (FK -> `orders.id`, `onDelete('cascade')`)
* `product_id` (FK -> `products.id`, `onDelete('restrict')`)
* `quantity` (integer)
* `unit_price` (decimal 12, 2) — menyimpan snapshot harga saat transaksi terjadi.
* `subtotal` (decimal 12, 2)
* `notes` (string, nullable) — catatan pesanan per item (contoh: *"less ice, extra shot"*).
* `timestamps`

---

## 3. Spesifikasi Fungsional per Modul

### Modul 1: Fondasi Aplikasi & Autentikasi Owner
* **F1.1 Seeder Akun Default:** Buat `DatabaseSeeder` yang otomatis membuat 1 akun Owner (`owner@coffeeshop.com` / `password`).
* **F1.2 Autentikasi:** Pasang Laravel Breeze. Nonaktifkan rute `/register` agar tidak ada pihak luar yang bisa membuat akun. Redirect setelah login langsung diarahkan ke halaman **Kasir POS** (`/pos`).
* **F1.3 Navigasi Terpadu:** Satu layout utama yang memiliki menu navigasi sederhana:
  1. **Kasir POS** (`/pos`)
  2. **Menu & Kategori** (`/products` & `/categories`)
  3. **Inventory & Belanja** (`/ingredients` & `/stock-ins`)
  4. **Logout**

### Modul 2: Manajemen Menu & Kategori (*Product Catalog*)
* **F2.1 CRUD Kategori:** Tambah, ubah, dan hapus kategori menu. Cegah penghapusan kategori jika masih memiliki produk aktif (tampilkan pesan validasi).
* **F2.2 CRUD Produk:** Tambah, ubah, dan hapus menu beserta upload gambar (validasi maks 2MB, format `jpg, jpeg, png, webp`).
* **F2.3 Quick Toggle Ketersediaan:** Di halaman daftar produk, sediakan tombol *toggle switch* (AJAX/Livewire atau form ringan) untuk mengubah status `is_available` (Tersedia / Habis) secara instan tanpa perlu masuk ke halaman edit.

### Modul 3: Inventory Penyimpanan & Catatan Belanja (*Stock In*)
* **F3.1 CRUD Master Bahan Baku:** Tambah, ubah, dan hapus item penyimpanan beserta satuannya (`gram`, `ml`, `pcs`).
* **F3.2 Pencatatan Stok Masuk (*Restock Log*):**
  * Form input memilih `ingredient_id`, memasukkan `quantity`, `purchase_cost`, `purchase_date` (default hari ini), dan `notes`.
  * **Aturan Bisnis (Database Transaction):** Setiap kali record `stock_ins` berhasil disimpan, sistem **wajib** menambahkan nilai `quantity` ke kolom `current_stock` pada tabel `ingredients` terkait secara atomik menggunakan `DB::transaction()`.
  * Tampilkan tabel riwayat belanja bahan baku di bawah atau di tab terpisah yang diurutkan dari tanggal terbaru.

### Modul 4: Halaman Kasir Utama (POS / Input Pesanan)
* **F4.1 Katalog Cepat (Panel Kiri):**
  * Hanya menampilkan produk dengan `is_available = true`.
  * Sediakan tombol filter per kategori (*Semua, Espresso Based, Non-Coffee, dll.*) dan input *real-time search* nama produk.
* **F4.2 Keranjang Pesanan (Panel Kanan):**
  * Klik kartu produk akan menambahkan item ke keranjang (atau menambah `quantity` jika sudah ada).
  * Setiap baris item di keranjang memiliki tombol `+` / `-` untuk ubah jumlah, tombol hapus, dan input teks kecil untuk `notes` (misalnya: *less sugar*).
  * Total tagihan (`total_amount`) dihitung otomatis secara dinamis.
* **F4.3 Checkout & Pembayaran:**
  * Input opsional `customer_name`.
  * Pilih metode bayar: **Tunai (`cash`)** atau **QRIS (`qris`)**.
  * Jika memilih **Tunai**, tampilkan input `cash_received` (dengan tombol cepat uang pas / pecahan Rp 20.000, Rp 50.000, Rp 100.000) dan tampilkan kalkulasi `change_amount` secara langsung. Validasi: tombol bayar nonaktif jika `cash_received < total_amount`.
  * Jika memilih **QRIS**, `cash_received` diset otomatis sama dengan `total_amount` dan `change_amount = 0`.
  * Simpan data ke `orders` dan `order_items` di dalam `DB::transaction()`, lalu tampilkan modal/halaman **Struk Digital Sederhana** dengan tombol *Transaksi Baru*.

---

## 4. Urutan Eksekusi Pengerjaan untuk AI
Instruksikan AI untuk mengerjakan secara bertahap dan memverifikasi setiap langkah sebelum lanjut ke langkah berikutnya:
1. **Tahap 1:** Buat seluruh file migrasi database dan model Eloquent beserta relasinya sesuai Bagian 2, jalankan `php artisan migrate`, dan buat `UserSeeder` untuk akun Owner.
2. **Tahap 2:** Konfigurasi Laravel Breeze (hapus route registrasi), buat layout navigasi utama, dan selesaikan Modul 2 (CRUD Kategori & Produk + Quick Toggle `is_available`).
3. **Tahap 3:** Selesaikan Modul 3 (CRUD Master Bahan Baku + Form `Stock In` dengan penambahan stok otomatis via `DB::transaction()`).
4. **Tahap 4:** Bangun Modul 4 (Halaman Kasir POS split-screen, manajemen keranjang, kalkulasi kembalian Tunai/QRIS, penyimpanan transaksi, dan modal struk).

---

## 5. Kriteria Penerimaan (*Acceptance Criteria*)
* Owner dapat login dengan akun seeder dan tidak ada rute `/register` yang dapat diakses publik.
* Produk yang diubah statusnya menjadi *Habis* (`is_available = false`) langsung hilang dari katalog pilihan di halaman Kasir POS.
* Menambahkan data di form *Stok Masuk* otomatis menambah angka `current_stock` pada bahan baku yang bersangkutan.
* Transaksi tunai menolak penyimpanan jika nominal uang diterima kurang dari total belanja, dan berhasil menyimpan nota dengan format nomor invoice yang unik.