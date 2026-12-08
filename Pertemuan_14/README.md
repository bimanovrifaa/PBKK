# TIKETIN – Online Ticket Booking & Management System

Platform pemesanan dan manajemen tiket acara berbasis web menggunakan **CodeIgniter 4**, **PHP 8.2+**, **MySQL 8 / MariaDB** (dengan dukungan **SQLite3** siap pakai untuk lokal), dan **Bootstrap 5**.

## Fitur Utama
- **Authentication & RBAC (4 Role)**: `super_admin`, `organizer`, `officer`, `customer` dengan CSRF protection, bcrypt password hashing, dan audit log.
- **Event & Ticket Management**: CRUD acara, upload poster dengan validasi MIME & nama acak, kategori tiket (`Early Bird`, `Regular`, `VIP`), kuota, batas maksimal per pesanan, dan periode penjualan.
- **5 Kategori Awal**: Seminar & Workshop, Konser & Pertunjukan, Kegiatan Pendidikan, Festival & Pameran, Kegiatan Komunitas.
- **Atomic Booking & Stock Reservation**: Reservasi stok atomik (`Available = Quota - Reserved - Sold`) untuk mencegah overselling, serta pelepasan stok otomatis saat booking kedaluwarsa (default 15 menit).
- **Payment & Signed Webhook**: Dukungan Virtual Account, QRIS, E-Wallet, Transfer Bank, simulator sandbox, verifikasi HMAC-SHA256 pada `POST /webhooks/payment`, dan idempotency via `gateway_event_id`.
- **E-Ticket & QR Code PDF**: Penerbitan e-ticket otomatis dengan `qr_token` kriptografis 64-hex dan unduhan PDF via **Dompdf** + **chillerlan/php-qrcode**.
- **QR Code Validation & Check-in**: Portal Ticket Officer dengan pemindai kamera (`html5-qrcode`) & input manual, transaksi atomik pencegah penggunaan ganda, dan rekap kehadiran.
- **Dashboard & Reporting**: Statistik & grafik Chart.js serta ekspor laporan **PDF** dan **Excel (.xlsx)** via **PhpSpreadsheet**.

## Cara Menjalankan (Lokal)

```powershell
# 1. Jalankan migrasi & seeder (SQLite3 aktif secara default di .env)
php -c php.ini spark migrate
php -c php.ini spark db:seed TiketinSeeder

# 2. Jalankan server lokal
php -c php.ini spark serve
```

Buka browser di `http://localhost:8080`.

### Beralih ke MySQL 8 / MariaDB
1. Import `database/tiketin_schema.sql` ke MySQL 8, atau buat database `tiketin_db`.
2. Edit `.env`: komentari blok `SQLite3` dan aktifkan blok `MySQLi`.
3. Jalankan `php -c php.ini spark migrate` dan `php -c php.ini spark db:seed TiketinSeeder`.

## Akun Demo (Password: `password123`)
| Role | Email | Portal |
|---|---|---|
| Super Admin | `admin@tiketin.id` | `/admin/dashboard` |
| Event Organizer | `organizer@tiketin.id` | `/admin/dashboard` |
| Ticket Officer | `officer@tiketin.id` | `/officer/checkin` |
| Customer | `customer@tiketin.id` | `/customer/dashboard` |

## Pengujian Otomatis
```powershell
php -c php.ini vendor/bin/phpunit
```
