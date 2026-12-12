# Laporan Proyek: TIKETIN – Sistem Pemesanan & Manajemen Tiket Online

**Nama:** [Isi Nama Lengkap Anda]  
**NRP:** [Isi NRP Anda]  
**Mata kuliah:** Pemrograman Berbasis Kerangka Kerja  

Tulisan ini merupakan laporan pengerjaan proyek aplikasi **TIKETIN**, sebuah platform pemesanan dan pengelolaan tiket acara berbasis web yang dibangun menggunakan **CodeIgniter 4** dan **MySQL** (dengan dukungan **SQLite3** untuk pengujian lokal). Laporan ini mencakup latar belakang permasalahan, analisis kebutuhan, perancangan arsitektur dan basis data, hasil implementasi antarmuka per peran, pembahasan mekanisme teknis utama, hasil pengujian fungsional, kesimpulan dan saran, serta panduan menjalankan aplikasi secara lokal.

---

## 1. Pendahuluan

### Latar belakang

Pemesanan tiket acara secara konvensional masih menghadapi berbagai kendala operasional, antara lain proses transaksi yang dilakukan secara manual, keterbatasan informasi ketersediaan kuota tiket secara real-time, kesulitan penyelenggara dalam mengelola data pemesanan dan peserta, serta proses validasi tiket fisik di lokasi acara yang memakan waktu dan rentan terhadap pemalsuan atau penggunaan ganda. Kondisi tersebut berdampak langsung pada pengalaman calon peserta sekaligus meningkatkan beban administratif penyelenggara acara.

### Tujuan

Aplikasi **TIKETIN** dikembangkan untuk menyediakan platform pemesanan tiket berbasis web yang memungkinkan pengguna mencari acara, memilih kategori tiket, melakukan pemesanan, menyelesaikan pembayaran, dan memperoleh tiket elektronik (*e-ticket*) ber-QR Code secara otomatis. Dari sisi pengelola, aplikasi menyediakan portal dashboard untuk mengelola acara, kategori tiket, kuota, transaksi pemesanan, verifikasi pembayaran, validasi kehadiran di lokasi, manajemen pengguna, serta pelaporan penjualan dalam format PDF dan Excel.

### Ruang lingkup

Pada versi awal (MVP), aplikasi TIKETIN mengelola lima jenis kategori acara, yakni **Seminar & Workshop**, **Konser & Pertunjukan**, **Kegiatan Pendidikan**, **Festival & Pameran**, serta **Kegiatan Komunitas**. Integrasi pembayaran menggunakan mekanisme *payment gateway* tersimulasi yang menandatangani notifikasi *callback* menggunakan `HMAC-SHA256` dan diproses melalui *endpoint* webhook yang sama dengan integrasi produksi. Lingkungan eksekusi pada laporan ini difokuskan pada pengembangan dan pengujian lokal tanpa tahap *deployment* ke server produksi.

---

## 2. Analisis Kebutuhan

Sistem membagi pengguna ke dalam empat peran dengan hak akses berbasis *Role-Based Access Control* (RBAC) sebagaimana dirangkum pada tabel berikut.

| Aktor | Peran dalam sistem |
| :--- | :--- |
| **Super Admin** | Memiliki akses penuh terhadap seluruh data pengguna dan peran, kategori acara, seluruh acara, transaksi pemesanan, pembayaran, validasi QR, laporan global, serta pengaturan dan audit log sistem. |
| **Event Organizer** | Mengelola acara yang menjadi tanggung jawabnya beserta kategori tiket, kuota, penugasan petugas, pemesanan, pembayaran, validasi QR, dan laporan khusus untuk acaranya sendiri. |
| **Ticket Officer** | Melakukan login khusus petugas, memindai QR Code e-ticket pada acara yang ditugaskan, memvalidasi keaslian dan status penggunaan tiket, serta mencatat waktu check-in peserta. |
| **Customer** | Menjelajahi dan mencari acara, melihat detail acara dan sisa kuota, melakukan pemesanan tiket, memilih metode pembayaran, mengunduh e-ticket PDF, serta memantau riwayat transaksi dan profil akun. |

Kebutuhan fungsional sistem dibagi ke dalam delapan modul utama yang saling terintegrasi.

| Modul | Fitur |
| :--- | :--- |
| **Publik** | Beranda dengan *hero section*, pencarian acara, filter 5 kategori acara, daftar event populer, halaman panduan cara beli, serta halaman detail acara dengan perhitungan total biaya otomatis. |
| **Autentikasi** | Registrasi akun customer, login dan logout berbasis sesi, fitur lupa dan reset password dengan token kedaluwarsa, pengelolaan profil akun, serta pengalihan halaman sesuai peran pengguna. |
| **Pemesanan** | Pemilihan kategori dan jumlah tiket sesuai batas maksimal per pesanan, reservasi stok atomik, pembuatan kode booking unik (`TKT-...`), batas waktu pembayaran (15 menit), pembatalan, dan kedaluwarsa otomatis. |
| **Pembayaran** | Pemilihan metode pembayaran (Virtual Account, QRIS, E-Wallet, Transfer Bank), simulator pembayaran sandbox, *endpoint* webhook `POST /webhooks/payment` bertanda tangan HMAC-SHA256, pencatatan log callback, dan verifikasi manual admin. |
| **E-Ticket** | Penerbitan otomatis satu tiket per unit kuantitas setelah pembayaran terverifikasi, pembuatan kode tiket (`ETK-...`) dan token QR acak 64-karakter heksadesimal, tampilan daftar tiket, serta unduhan PDF. |
| **Pengelolaan** | Dashboard statistik dan grafik Chart.js, CRUD acara dan unggah poster tervalidasi, CRUD kategori tiket dan kuota, penugasan *Ticket Officer* per acara, manajemen pengguna, kategori acara, serta audit log aktivitas. |
| **Check-in** | Halaman validasi QR Code dengan pemindai kamera (`html5-qrcode`) dan input manual/barcode scanner, pengecekan status pembayaran dan keabsahan acara, penolakan tiket terpakai, serta riwayat check-in. |
| **Laporan** | Pelaporan daftar acara, penjualan tiket, transaksi pembayaran, penjualan per kategori tiket, serta daftar peserta dan kehadiran dengan filter rentang tanggal serta ekspor ke format PDF dan Excel (`.xlsx`). |

Dari sisi kebutuhan non-fungsional, sistem dirancang untuk menjamin konsistensi stok pada pemesanan bersamaan agar tidak terjadi *overselling*, memastikan pemrosesan *callback* pembayaran bersifat *idempotent* sehingga notifikasi berulang tidak menerbitkan tiket ganda, menjamin setiap tiket hanya dapat digunakan satu kali saat *check-in*, serta menerapkan otorisasi berbasis kepemilikan data pada setiap aksi.

---

## 3. Perancangan

### Arsitektur dan teknologi

Aplikasi menerapkan arsitektur *client-server* dengan pola **Model-View-Controller (MVC)** bawaan CodeIgniter 4 yang diperkuat dengan **Service Layer**. *Controller* bertanggung jawab menerima permintaan HTTP, menjalankan validasi masukan, dan mengembalikan respons atau tampilan, sementara logika bisnis kritis seperti reservasi stok, pemrosesan webhook pembayaran, penerbitan e-ticket, validasi check-in, dan ekspor laporan diisolasi pada lapisan `app/Services/`.

```mermaid
flowchart TD
    Client["Client Layer (Customer, Organizer, Officer, Super Admin)"]
    Pres["Presentation Layer (HTML5, CSS3, Bootstrap 5, Chart.js, html5-qrcode)"]
    Filter["Security & RBAC Filters (CSRF, InvalidChars, AuthFilter, RoleFilter)"]
    Ctrl["Controllers (Home, Auth, Event, Ticket, Booking, Payment, ETicket, Validation, Dashboard, Report)"]
    Svc["Service Layer (BookingService, PaymentService, TicketService, QRCodeService, ReportService)"]
    Model["Models (13 CI4 Models)"]
    DB[("Database Layer (MySQL 8 / SQLite3)")]
    Ext["External & Libraries (Payment Webhook HMAC, Dompdf, PhpSpreadsheet, php-qrcode)"]

    Client --> Pres
    Pres --> Filter
    Filter --> Ctrl
    Ctrl --> Svc
    Ctrl --> Model
    Svc --> Model
    Model --> DB
    Svc --> Ext
```
*Gambar 1. Arsitektur aplikasi TIKETIN berbasis CodeIgniter 4 dengan Service Layer.*

Rincian teknologi dan pustaka yang digunakan pada implementasi disajikan pada tabel berikut.

| Komponen | Teknologi |
| :--- | :--- |
| **Framework Backend** | CodeIgniter 4.7.7 (PHP 8.4.13) |
| **Basis Data** | MySQL 8 / MariaDB (`InnoDB`, `utf8mb4`) dan SQLite3 (mode uji lokal) |
| **Frontend** | HTML5, CSS3, JavaScript, Bootstrap 5.3, Bootstrap Icons, Chart.js 4 |
| **QR Code & Scanner** | `chillerlan/php-qrcode` v6.0 (server-side PNG/SVG) dan `html5-qrcode` (kamera web) |
| **Ekspor Dokumen** | `dompdf/dompdf` v3.1.6 (PDF) dan `phpoffice/phpspreadsheet` v5.12 (Excel `.xlsx`) |
| **Lingkungan Lokal** | PHP 8.4 CLI + `php spark serve` + Composer |

### Perancangan basis data

Skema basis data relasional terdiri atas **13 tabel utama** dengan *foreign key*, indeks unik (`email`, `slug`, `booking_code`, `payment_reference`, `ticket_code`, `qr_token`, `gateway_event_id`), serta *soft delete* pada data master (`users`, `event_categories`, `events`, `ticket_categories`). Pengelolaan ketersediaan stok disimpan pada tabel `ticket_categories` melalui kolom `quota`, `reserved_qty`, dan `sold_qty` dengan rumus ketersediaan `Available = quota - reserved_qty - sold_qty`. Harga tiket saat transaksi dibuat disimpan sebagai *snapshot* pada kolom `booking_items.unit_price` agar perubahan harga di kemudian hari tidak memengaruhi riwayat transaksi lama.

```mermaid
erDiagram
    ROLES ||--o{ USERS : "has"
    USERS ||--o{ EVENTS : "organizes"
    EVENT_CATEGORIES ||--o{ EVENTS : "categorizes"
    EVENTS ||--o{ TICKET_CATEGORIES : "offers"
    USERS ||--o{ BOOKINGS : "places"
    EVENTS ||--o{ BOOKINGS : "for"
    BOOKINGS ||--o{ BOOKING_ITEMS : "contains"
    TICKET_CATEGORIES ||--o{ BOOKING_ITEMS : "referenced_by"
    BOOKINGS ||--o{ PAYMENTS : "paid_via"
    PAYMENTS ||--o{ PAYMENT_LOGS : "logs"
    BOOKING_ITEMS ||--o{ E_TICKETS : "issues"
    E_TICKETS ||--o{ CHECK_INS : "validated_in"
    USERS ||--o{ CHECK_INS : "scanned_by"
    USERS ||--o{ ACTIVITY_LOGS : "records"
    EVENTS ||--o{ EVENT_OFFICERS : "assigned"
    USERS ||--o{ EVENT_OFFICERS : "officer"
```
*Gambar 2. Entity Relationship Diagram (ERD) 13 tabel utama TIKETIN.*

Siklus status transaksi pemesanan bergerak dari `pending` menuju `paid` (pembayaran terverifikasi), `expired` (melewati batas waktu pembayaran), `cancelled` (dibatalkan), atau `refunded`. Total pembayaran dihitung melalui rumus `total_amount = subtotal + admin_fee - discount`, dengan biaya admin default sebesar Rp5.000 yang dapat dikonfigurasi melalui berkas `.env` (`tiketin.adminFee`).

---

## 4. Implementasi

Implementasi antarmuka disusun berdasarkan peran pengguna menggunakan data demo hasil `TiketinSeeder`.

### Halaman publik

Portal publik mencakup halaman beranda (`/`) dengan *hero section*, kotak pencarian acara, filter lima kategori acara, dan kartu *Event Populer*; halaman katalog acara (`/events`) dengan pencarian kata kunci, filter kategori, dan indikator sisa kuota; halaman panduan cara beli (`/cara-beli`); serta halaman detail acara (`/events/{slug}`) yang menampilkan informasi jadwal, lokasi, daftar kategori tiket beserta sisa stok, dan formulir pemesanan dengan kalkulasi subtotal dan biaya admin secara langsung (*real-time*).

### Autentikasi

Modul autentikasi menyediakan halaman masuk (`/login`) lengkap dengan tombol pengisi cepat akun demo untuk empat peran, halaman pendaftaran customer (`/register`), serta alur lupa dan reset password (`/forgot-password` dan `/reset-password/{token}`). Setelah berhasil login, sistem melakukan regenerasi *session ID* dan mengarahkan pengguna ke portal sesuai perannya.

### Alur customer: memesan, membayar, dan menerima tiket

Customer yang telah login dapat memantau ringkasan transaksi di `/customer/dashboard`, memilih tiket pada detail acara, lalu diarahkan ke halaman detail booking (`/customer/bookings/{code}`) yang menampilkan rincian tagihan, batas waktu pembayaran, pilihan metode pembayaran (*Virtual Account*, *QRIS*, *E-Wallet*, *Transfer Bank*), instruksi kode bayar, serta tombol simulator pembayaran sandbox. Begitu pembayaran terverifikasi, status booking berubah menjadi `Paid`, kartu E-Ticket lengkap dengan QR Code muncul langsung pada halaman detail booking maupun halaman **Tiket Saya** (`/customer/tickets`), dan dapat diunduh sebagai dokumen PDF (`/customer/tickets/{code}/pdf`).

### Admin dan organizer

Super Admin dan Event Organizer mengakses portal manajemen melalui `/admin/dashboard` yang menampilkan kartu statistik (total acara, tiket terjual, pendapatan lunas, rekap check-in), grafik batang pendapatan per acara menggunakan Chart.js, daftar acara populer, dan transaksi terbaru. Pada menu samping tersedia pengelolaan acara (`/admin/events`), kategori tiket per acara (`/admin/events/{id}/tickets`), daftar pemesanan (`/admin/bookings`), daftar pembayaran dengan verifikasi manual (`/admin/payments`), daftar e-ticket (`/admin/tickets`), serta halaman laporan (`/admin/reports`) dengan ekspor PDF dan Excel. Khusus Super Admin, tersedia tambahan menu manajemen pengguna (`/admin/users`), kategori acara (`/admin/categories`), serta pengaturan dan audit log sistem (`/admin/settings`).

### Petugas validasi (check-in)

Ticket Officer (serta Organizer dan Super Admin) mengakses halaman `/officer/checkin` yang menyediakan filter acara yang ditugaskan, pemindai kamera QR Code berbasis `html5-qrcode`, kotak input manual untuk pembaca *barcode/QR scanner* USB, umpan balik visual berwarna hijau untuk tiket valid dan merah untuk tiket ditolak, serta tabel riwayat check-in terbaru.

---

## 5. Mekanisme Teknis Utama

### Pencegahan overselling

Seluruh proses pembuatan pemesanan pada `BookingService::createBooking()` dibungkus dalam transaksi basis data (`transException(true)->transStart()`). Pengurangan ketersediaan stok dilakukan secara atomik menggunakan kueri pembaruan bersyarat pada tabel `ticket_categories`, sehingga reservasi hanya berhasil apabila sisa stok memenuhi jumlah yang diminta (`affectedRows() === 1`):

```sql
UPDATE ticket_categories
SET reserved_qty = reserved_qty + ?, updated_at = ?
WHERE id = ?
  AND status = 'active'
  AND deleted_at IS NULL
  AND (quota - reserved_qty - sold_qty) >= ?
```

Apabila satu kategori tiket gagal memenuhi kondisi tersebut, transaksi dibatalkan (*rollback*) sehingga tidak ada stok yang menggantung ataupun melebihi kuota.

### Booking kedaluwarsa

Setiap pemesanan baru diberi batas waktu pembayaran `expired_at` selama 15 menit (dapat diubah lewat `tiketin.bookingExpiryMinutes` di `.env`). Fungsi `BookingService::expireOverdueBookings()` secara berkala dipanggil saat pengguna membuka katalog acara, detail acara, daftar pemesanan, atau proses pembayaran. Pemesanan berstatus `pending` yang telah melewati `expired_at` diubah secara atomik menjadi `expired`, nilai `reserved_qty` dikembalikan ke kuota tersedia, dan percobaan pembayaran yang masih `pending` turut ditandai `expired`.

### Pembayaran dan callback

*Payment gateway* tersimulasi maupun integrasi eksternal mengirimkan notifikasi ke `POST /webhooks/payment` dengan header `X-Tiketin-Signature` yang berisi tanda tangan `HMAC-SHA256` atas badan JSON mentah menggunakan kunci rahasia `tiketin.webhookSecret`. `PaymentService::handleWebhook()` mencatat setiap *callback* ke tabel `payment_logs`, memverifikasi tanda tangan dengan `hash_equals()`, mengecek *idempotency* melalui kolom unik `gateway_event_id`, mencocokkan nominal pembayaran, serta memindahkan stok dari `reserved_qty` ke `sold_qty` dalam satu transaksi atomik sebelum menerbitkan e-ticket.

```mermaid
flowchart LR
    GW["Payment Gateway / Simulator"] -->|"POST /webhooks/payment + X-Tiketin-Signature"| Verify["Verifikasi HMAC-SHA256 & Log payment_logs"]
    Verify -->|"Tidak Valid"| Reject["HTTP 400 (Ditolak)"]
    Verify -->|"Valid"| Idem["Cek Idempotency (gateway_event_id & status Paid)"]
    Idem -->|"Duplikat"| Ignore["Abaikan (Tidak Terbitkan Tiket Ganda)"]
    Idem -->|"Baru"| Match["Cocokkan payment_reference & nominal"]
    Match --> Tx["Transaksi Atomik: Booking Paid + reserved_qty -> sold_qty"]
    Tx --> Issue["TicketService::issueTicketsForBooking()"]
```
*Gambar 3. Alur pemrosesan callback pembayaran dan penerbitan e-ticket.*

### E-ticket dan QR

Setelah status booking berpindah menjadi `paid`, `TicketService::issueTicketsForBooking()` menerbitkan satu baris `e_tickets` untuk setiap unit `booking_items.quantity` (dengan penjagaan *idempotent* agar tidak terjadi duplikasi). Setiap tiket memperoleh `ticket_code` unik dan `qr_token` acak sepanjang 64 karakter heksadesimal hasil `bin2hex(random_bytes(32))`. QR Code yang dicetak oleh `QRCodeService` hanya menyimpan `qr_token` tanpa menyertakan data pribadi peserta, sehingga verifikasi sepenuhnya dilakukan di sisi server.

### Check-in atomik

Untuk mencegah dua petugas memindai tiket yang sama secara bersamaan, `TicketService::validateAndCheckIn()` memeriksa penugasan petugas pada acara terkait, memastikan booking berstatus `paid`, lalu mengeksekusi satu pembaruan bersyarat atomik pada tabel `e_tickets`:

```sql
UPDATE e_tickets
SET status = 'used', updated_at = ?
WHERE id = ? AND status = 'valid'
```

Hanya permintaan yang menghasilkan `affectedRows() === 1` yang dicatat sebagai `success` pada tabel `check_ins`. Pemindaian berikutnya otomatis gagal memenuhi klausa `status = 'valid'` dan dicatat sebagai `rejected_used`.

### Keamanan

Ringkasan mekanisme pengamanan yang diterapkan pada aplikasi disajikan pada tabel berikut.

| Aspek | Penerapan |
| :--- | :--- |
| **CSRF** | Filter `csrf` diaktifkan secara global pada `app/Config/Filters.php` dengan pengecualian khusus `webhooks/*` yang diamankan oleh verifikasi tanda tangan HMAC-SHA256. |
| **Autentikasi** | Password di-hash menggunakan `PASSWORD_BCRYPT`, regenerasi *session ID* saat login, pengecekan status akun aktif, serta token reset password bertenggat waktu. |
| **Otorisasi (RBAC)** | Filter `auth` dan `role` pada `Routes.php` ditambah verifikasi kepemilikan data pada *controller* dan *service* (Customer hanya mengakses pesanan/tiket miliknya; Organizer dan Officer hanya mengakses acara kewenangannya). |
| **Unggahan File** | Unggahan poster acara divalidasi tipe MIME-nya (`image/jpeg`, `image/png`, `image/webp`), ukuran maksimal 2 MB, dan disimpan dengan nama berkas acak via `$file->getRandomName()`. |
| **Injeksi & XSS** | Seluruh kueri menggunakan *Query Builder* dan *parameter binding* CI4, sedangkan seluruh keluaran antarmuka di-escape menggunakan fungsi `esc()`. |

---

## 6. Pengujian

Pengujian fungsional dilakukan pada lingkungan lokal (**CodeIgniter 4.7.7**, **PHP 8.4.13**, **SQLite3 / MySQL 8**) melalui verifikasi rute (`php -c php.ini spark routes`) serta eksekusi perintah uji otomatis terintegrasi `php -c php.ini spark tiketin:verify` yang menguji seluruh *Service Layer* secara *end-to-end*.

| No | Skenario | Hasil yang diharapkan | Status |
| :--- | :--- | :--- | :--- |
| 1 | Migrasi 13 tabel dan seeding data awal (`TiketinSeeder`) | Seluruh tabel, relasi FK, 4 akun demo, 5 kategori, dan 5 acara terbentuk tanpa galat. | Berhasil |
| 2 | Verifikasi konfigurasi rute & filter RBAC (`spark routes`) | Seluruh rute publik, customer, officer, admin, dan webhook terpetakan dengan filter tepat. | Berhasil |
| 3 | Pemesanan tiket dan reservasi stok atomik | Booking `pending` terbentuk, total = `subtotal + admin_fee`, `reserved_qty` bertambah 2. | Berhasil |
| 4 | Pemrosesan webhook pembayaran dengan signature HMAC tidak valid | Sistem menolak permintaan dengan galat signature dan mencatat `signature_valid = 0` di `payment_logs`. | Berhasil |
| 5 | Pemrosesan webhook pembayaran dengan signature HMAC valid | Booking menjadi `paid`, stok berpindah dari `reserved_qty` ke `sold_qty`, 2 e-ticket terbit. | Berhasil |
| 6 | Pengiriman ulang (*replay*) webhook dengan `gateway_event_id` sama | Sistem mengembalikan `ignored_duplicate` dan tidak menerbitkan e-ticket ganda. | Berhasil |
| 7 | Pembuatan QR Code PNG dan unduhan E-Ticket PDF | Data URI PNG valid (`data:image/png;base64,...`) dan berkas PDF valid (`%PDF-`, 27 KB) dihasilkan. | Berhasil |
| 8 | Validasi QR Code pertama kali oleh Ticket Officer | Check-in berhasil (`SUCCESS`), status e-ticket berubah menjadi `used`, tercatat di `check_ins`. | Berhasil |
| 9 | Pemindaian ulang QR Code tiket yang sudah digunakan | Sistem menolak (`ALREADY_USED`) dan mencatat percobaan pada `check_ins` (`rejected_used`). | Berhasil |
| 10 | Kedaluwarsa otomatis booking melewati batas waktu (`expired_at`) | Status booking menjadi `expired` dan `reserved_qty` dikembalikan ke kuota tersedia. | Berhasil |
| 11 | Ekspor laporan penjualan ke format PDF dan Excel (`.xlsx`) | Berkas PDF (`%PDF-`) dan Excel (`PK` ZIP OOXML) berhasil dibentuk tanpa galat. | Berhasil |

---

## 7. Kesimpulan dan Saran

Aplikasi **TIKETIN** telah berhasil dibangun menggunakan CodeIgniter 4 dan basis data relasional 13 tabel yang mencakup alur lengkap mulai dari pencarian acara, pemesanan tiket, pembayaran dengan verifikasi webhook bertanda tangan, penerbitan e-ticket ber-QR Code dalam bentuk PDF, validasi check-in di lokasi, hingga dashboard dan pelaporan PDF/Excel untuk pengelola. Permasalahan teknis utama seperti pencegahan *overselling*, *idempotency* callback pembayaran, dan *check-in* atomik telah diselesaikan pada *Service Layer* menggunakan transaksi basis data dan terverifikasi melalui pengujian otomatis.

Beberapa keterbatasan pada versi awal ini antara lain integrasi *payment gateway* yang masih menggunakan simulator lokal, belum tersedianya pengiriman e-ticket otomatis via email SMTP, belum adanya fitur kode promo/voucher dan *refund* otomatis, serta belum dilakukannya pengujian pemindai kamera lintas perangkat mobile secara luas.

Sebagai pengembangan lanjutan, disarankan untuk mengintegrasikan *payment gateway* resmi (seperti Midtrans atau Xendit) dengan memanfaatkan *handler* webhook yang sudah tersedia, menambahkan layanan pengiriman email e-ticket otomatis, menerapkan *rate limiting* pada halaman login dan webhook, serta menyiapkan *deployment* produksi berbasis HTTPS dengan pencadangan basis data terjadwal.

---

## 8. Cara Menjalankan

Pastikan PHP 8.2+ (dengan ekstensi `intl`, `mbstring`, `mysqli`, `sqlite3`, `gd`, `zip`, `openssl`, `curl`) telah terpasang, lalu jalankan perintah berikut pada direktori proyek `tiketin`:

```powershell
# 1. Jalankan migrasi basis data dan data awal (SQLite3 aktif secara default di .env)
php -c php.ini spark migrate
php -c php.ini spark db:seed TiketinSeeder

# 2. (Opsional) Jalankan pengujian end-to-end bawaan
php -c php.ini spark tiketin:verify

# 3. Jalankan server pengembangan lokal (set PHPRC agar proses server memuat php.ini)
$env:PHPRC = (Get-Location).Path
php spark serve
```

Setelah server aktif, buka **`http://localhost:8080`** melalui browser. Untuk beralih ke **MySQL 8 / MariaDB**, impor berkas `database/tiketin_schema.sql` atau buat basis data `tiketin_db`, aktifkan blok konfigurasi `MySQLi` pada berkas `.env`, lalu jalankan ulang perintah migrasi dan seeder.

**Akun Demo** (seluruh akun menggunakan password `password123`):
- **Super Admin:** `admin@tiketin.id`
- **Event Organizer:** `organizer@tiketin.id`
- **Ticket Officer:** `officer@tiketin.id`
- **Customer:** `customer@tiketin.id`
