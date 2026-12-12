# Pertemuan 10 — ShopEase (Aplikasi Toko Online Berbasis CodeIgniter 4)

| Keterangan | Detail |
| --- | --- |
| **Nama** | Bima Novrifa Ananditya |
| **NRP** | 5025241194 |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja (D) |

---

## 1. Ringkasan Produk

**ShopEase** adalah aplikasi toko online berbasis web menggunakan **CodeIgniter 4**, **PHP 8**, **MySQL**, dan **Bootstrap 5** dengan pola arsitektur **MVC** dan **Role-Based Access Control (RBAC)** untuk 3 peran: `customer`, `administrator`, dan `operator`.

### Cakupan Fitur (FR-001 s.d. FR-020)
- **Autentikasi & RBAC:** Registrasi, login (bcrypt + regenerasi session + pesan error generik), logout, serta `AuthFilter` pembatasan akses per role (`customer`, `administrator`, `operator`).
- **Katalog & Detail Produk:** Pencarian nama/deskripsi, filter kategori, sorting harga/nama, pagination, dan hanya menampilkan produk berstatus `active`.
- **Keranjang & Checkout Transaksional:** Tambah/ubah/hapus item keranjang dengan validasi stok di server; checkout berjalan dalam **database transaction** (re-validasi stok, snapshot `product_name` dan `price` ke `order_items`, hitung ulang total di backend, dan pengurangan stok atomik).
- **Pembayaran Manual & Verifikasi:** Customer mengunggah bukti pembayaran (validasi ekstensi/MIME/ukuran + nama acak); hanya `administrator` yang dapat menerima/menolak bukti pembayaran (`verified_by`, `verified_at`).
- **Pengiriman & Pelacakan:** `administrator` dan `operator` memperbarui kurir, nomor resi, dan status pengiriman; status pesanan, pembayaran, dan pengiriman dicatat terpisah sesuai BR-008.
- **Admin Dashboard & Manajemen Katalog:** Ringkasan jumlah produk, pelanggan, pesanan, penjualan terverifikasi, rekap status pesanan, serta CRUD kategori dan produk (termasuk upload gambar aman dan nonaktifkan produk jika sudah pernah dipesan).

---

## 2. Rancangan Database (`db_shopease`)

Skema lengkap dan data awal tersedia di `database/db_shopease.sql` mencakup 10 tabel inti:
`users`, `categories`, `products`, `carts`, `cart_items`, `addresses`, `orders`, `order_items`, `payments`, dan `shipments` dengan `DECIMAL(12,2)` untuk seluruh nilai uang, primary key, foreign key, dan indeks pencarian.

```mermaid
erDiagram
    users ||--o{ addresses : "memiliki"
    users ||--o| carts : "memiliki"
    users ||--o{ orders : "membuat"
    categories ||--o{ products : "mengelompokkan"
    carts ||--o{ cart_items : "berisi"
    products ||--o{ cart_items : "dipilih"
    orders ||--o{ order_items : "snapshot"
    orders ||--|| payments : "dibayar"
    orders ||--|| shipments : "dikirim"
```

---

## 3. Cara Instalasi & Menjalankan

### Prasyarat
- **PHP 8.1+** (pastikan ekstensi `intl`, `mbstring`, `mysqli`, dan `fileinfo` aktif di `php.ini`)
- **MySQL 8.0 / MariaDB**

> **Catatan PHP di Windows (`C:\php-8.4.13`):** Jika `php.ini` belum ada, salin `php.ini-development` menjadi `php.ini` lalu hapus tanda `;` pada `extension_dir = "ext"`, `extension=intl`, `extension=mbstring`, `extension=mysqli`, dan `extension=fileinfo`.

### Langkah Menjalankan
```bash
cd Pertemuan-10/shopease
composer install
cp .env.example .env
# Isi database.default.password di .env jika MySQL memakai password
composer setup         # Otomatis membuat database db_shopease, 10 tabel, dan data demo
php spark serve        # Buka http://localhost:8080
```

### Akun Demo (Seed Data)
Semua akun demo menggunakan password: **`password123`**

| Role | Email | Akses Utama |
| --- | --- | --- |
| **Administrator** | `admin@shopease.local` | Dashboard, Kategori, Produk, Pesanan, Verifikasi Pembayaran, Pengiriman |
| **Operator** | `operator@shopease.local` | Kelola Pesanan & Pengiriman (kurir/resi) |
| **Customer** | `bima@shopease.local` | Katalog, Keranjang, Checkout, Upload Bukti Bayar, Riwayat Pesanan |

---

## 4. Pengujian & Acceptance Criteria (AC-01 s.d. AC-14)

- Registrasi & Login dengan password bcrypt (`AC-01`, `AC-02`).
- CRUD kategori dan produk oleh admin; produk `inactive` tidak tampil di katalog customer (`AC-03`, `AC-04`).
- Pencarian, filter, detail produk, dan manajemen keranjang (`AC-05`, `AC-06`).
- Checkout menolak kuantitas > stok, menyimpan snapshot harga ke `order_items`, dan menghitung total di backend dalam transaksi (`AC-07`, `AC-08`, `AC-09`).
- Isolasi pesanan customer dan otorisasi verifikasi pembayaran/pengiriman lintas role (`AC-10`, `AC-11`, `AC-12`, `AC-14`).
- Antarmuka responsif desktop & mobile mengikuti standar `DESIGN.md` (`AC-13`).
