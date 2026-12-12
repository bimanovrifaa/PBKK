# Pertemuan 12 — Product Management & CRUD dalam CodeIgniter 4 (ShopEase)

| Keterangan | Detail |
| --- | --- |
| **Nama** | Bima Novrifa Ananditya |
| **NRP** | 5025241194 |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja (D) |
| **Basis Proyek** | Lanjutan Pertemuan 11 — ShopEase (CodeIgniter 4 + MySQL) |

---

## 1. Gambaran Umum & Pembagian Tugas Role

Pada Pertemuan 12, modul **Product Management (CRUD Kategori & Produk + Upload Gambar)** dilengkapi dengan **Dashboard khusus untuk setiap role** serta siklus transaksi end-to-end (katalog, keranjang, checkout transaksional, pembatalan pesanan belum dibayar dengan pengembalian stok, pembayaran manual, verifikasi admin, pengemasan & input resi operator, hingga konfirmasi diterima customer).

| Role | Hak Akses & Aktivitas Utama |
| --- | --- |
| **Customer** | Dashboard ringkasan pesanan (`/customer/dashboard`), melihat katalog, mengelola keranjang, checkout, mengunggah bukti pembayaran, memantau timeline status, membatalkan pesanan yang belum dibayar (stok otomatis kembali), dan mengonfirmasi pesanan diterima. |
| **Administrator** | Dashboard penjualan (`/admin/dashboard`), CRUD kategori & produk, manajemen pengguna & RBAC (`/admin/users`), serta verifikasi/penolakan bukti pembayaran. |
| **Operator** | Dashboard antrean operasional (`/operator/dashboard`), memantau stok menipis, mengelola produk & stok (`/admin/products`), mengemas pesanan, dan mencatat kurir beserta nomor resi pengiriman. |

---

## 2. Konsep CRUD & Penyesuaian CodeIgniter 3 ke CodeIgniter 4

| Operasi | Arti | Method di Controller | Query SQL |
| --- | --- | --- | --- |
| **Create** | Menambah data baru | `create()`, `store()` | `INSERT` |
| **Read** | Menampilkan daftar / detail | `index()`, `show()` | `SELECT` |
| **Update** | Mengubah data yang ada | `edit()`, `update()` | `UPDATE` |
| **Delete** | Menghapus / menonaktifkan data | `delete()` | `DELETE` / `UPDATE status` |

### Penyesuaian dari Tutorial CodeIgniter 3 ke CodeIgniter 4

| Kebutuhan | CodeIgniter 3 (Referensi) | CodeIgniter 4 (ShopEase) |
| --- | --- | --- |
| Kelas Controller | `extends CI_Controller` | `extends BaseController` dengan `namespace App\Controllers` |
| Memuat Model | `$this->load->model('m_data')` | `new ProductModel()` |
| Mengambil Input Form | `$this->input->post('nama')` | `$this->request->getPost('name')` |
| Menyimpan Data | `$this->db->insert($table, $data)` | `$model->insert($data)` |
| Validasi Input | Manual / tidak ada | `$this->validate($rules)` + CSRF protection |

---

## 3. Alur Proses & Status Pesanan

```text
Katalog -> Keranjang -> Checkout -> Unggah Bukti Bayar -> Admin Verifikasi -> Operator Kemas & Input Resi -> Customer Terima
```

Visualisasi progres 5 tahap tersedia melalui partial `app/Views/partials/order_timeline.php` pada halaman detail pesanan Customer, Admin, dan Operator.

| Status Pesanan | Label di Aplikasi | Diubah Oleh |
| --- | --- | --- |
| `pending_payment` | Menunggu Pembayaran | Sistem saat checkout |
| `waiting_verification` | Menunggu Verifikasi | Customer saat unggah bukti bayar |
| `processing` | Diproses | Admin (setelah verifikasi) / Operator (dikemas) |
| `shipped` | Dikirim | Operator / Admin setelah input kurir & resi |
| `completed` | Selesai | Customer saat konfirmasi pesanan diterima |
| `cancelled` | Dibatalkan | Customer (sebelum bayar, stok otomatis kembali) / Admin |

---

## 4. Model Data (`db_shopease`)

Skema lengkap tersedia di `shopease/database/db_shopease.sql` mencakup 10 tabel berelasi:
- `users` (Pertemuan 11 — Auth & RBAC)
- `categories`, `products` (Pertemuan 12 — Product Management dengan `ON DELETE RESTRICT`)
- `carts`, `cart_items`, `addresses`, `orders`, `order_items` (snapshot nama & harga saat checkout), `payments`, `shipments`

---

## 5. Cara Menjalankan

```bash
cd Pertemuan-12/shopease
composer install
cp .env.example .env
# Sesuaikan database.default.password di .env jika MySQL memakai password
composer setup
php spark serve        # http://localhost:8080
```

**Akun Demo (password: `password123`):**
- **Administrator:** `admin@shopease.local` → `/admin/dashboard`
- **Operator:** `operator@shopease.local` → `/operator/dashboard`
- **Customer:** `bima@shopease.local` → `/customer/dashboard`
