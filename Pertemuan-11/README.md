# Pertemuan 11 — Tugas Authentication System & RBAC (ShopEase)

| Keterangan | Detail |
| --- | --- |
| **Nama** | Bima Novrifa Ananditya |
| **NRP** | 5025241194 |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja (D) |
| **Basis Proyek** | Pertemuan 10 — ShopEase (CodeIgniter 4 + MySQL) |

---

## 1. Tujuan Pembelajaran

1. **Registrasi Pengguna Aman:** Menerapkan pendaftaran akun customer dengan validasi input (nama, email unik `is_unique[users.email]`, password minimal 8 karakter, konfirmasi password) dan hashing kata sandi menggunakan `PASSWORD_BCRYPT`.
2. **Autentikasi Login & Session Management:** Memverifikasi kredensial menggunakan `password_verify()`, melakukan regenerasi session ID (`session()->regenerate(true)`), dan mengikat identitas (`isLoggedIn`, `user_id`, `user_name`, `user_email`, `user_role`) ke session server disertai redirect otomatis berdasarkan role.
3. **Mekanisme Logout & Keamanan Akun:** Menghancurkan session secara menyeluruh (`session()->destroy()`), ditambah halaman **Profil & Ubah Password** (`/profile`) dengan verifikasi password lama.
4. **Role-Based Access Control (RBAC) dengan Filter Terpisah:** Memisahkan `AuthFilter` (autentikasi + cek status `is_active`), `RoleFilter` (otorisasi berbasis peran `customer`, `operator`, `administrator`), dan `GuestFilter` (proteksi rute `/login` dan `/register`), serta panel **Manajemen Pengguna & RBAC** (`/admin/users`) untuk mengubah role dan membekukan/mengaktifkan akun.

---

## 2. Struktur Data Pengguna (Tabel `users`)

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | `INT UNSIGNED PK` | Identitas unik pengguna |
| `name` | `VARCHAR(120)` | Nama lengkap pengguna |
| `email` | `VARCHAR(150) UNIQUE` | Kredensial login utama (unik) |
| `password_hash` | `VARCHAR(255)` | Hash satu arah menggunakan `password_hash(..., PASSWORD_BCRYPT)` |
| `role` | `ENUM('customer','administrator','operator')` | Tingkat hak akses RBAC |
| `phone` | `VARCHAR(30)` | Nomor telepon pengguna |
| `is_active` | `TINYINT(1)` | Status akun (`1` = Aktif, `0` = Dibekukan) |
| `created_at`, `updated_at` | `DATETIME` | Audit waktu pembuatan & pembaruan |

---

## 3. Implementasi Kode Program

### A. Registrasi, Login, Session & Logout (`app/Controllers/AuthController.php`)
- **Registrasi:** Validasi `is_unique[users.email]`, `min_length[8]`, `matches[password]`, menyimpan `password_hash($password, PASSWORD_BCRYPT)` dengan default `role = 'customer'`.
- **Login:** Memeriksa `is_active` dan `password_verify()`, menolak dengan pesan generik (`Email atau password tidak sesuai.`) agar tidak membocorkan keberadaan email, memanggil `session()->regenerate(true)`, lalu mengarahkan `administrator` → `/admin/dashboard`, `operator` → `/admin/orders`, `customer` → `/`.
- **Logout:** `POST /logout` (terproteksi CSRF) memanggil `session()->destroy()`.

### B. Filter Proteksi Akses (`app/Filters/`)
- **`AuthFilter.php`:** Memastikan `session()->get('isLoggedIn')` bernilai `true` dan memverifikasi ke tabel `users` bahwa `is_active == 1` (jika akun dibekukan admin saat sedang login, sesi langsung dihancurkan).
- **`RoleFilter.php`:** Memeriksa `session()->get('user_role')` terhadap argumen filter (contoh: `role:administrator,operator` atau `role:administrator`).
- **`GuestFilter.php`:** Mengalihkan pengguna yang sudah login agar tidak membuka `/login` atau `/register` kembali.

### C. Penerapan Proteksi Rute (`app/Config/Routes.php`)
```php
// Guest-only
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'AuthController::loginForm');
    $routes->post('login', 'AuthController::login');
    $routes->get('register', 'AuthController::registerForm');
    $routes->post('register', 'AuthController::register');
});

// Semua role yang sudah login (Profil & Ubah Password)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'AuthController::logout');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::updateProfile');
    $routes->post('profile/password', 'ProfileController::updatePassword');
});

// Khusus Customer
$routes->group('', ['filter' => ['auth', 'role:customer']], static function ($routes) {
    $routes->get('cart', 'CartController::index');
    $routes->get('checkout', 'CheckoutController::index');
    $routes->get('orders', 'OrderController::index');
});

// Administrator & Operator
$routes->group('admin', ['filter' => ['auth', 'role:administrator,operator']], static function ($routes) {
    $routes->get('orders', 'Admin\OrderController::index');
});

// Khusus Administrator (termasuk Manajemen Pengguna & RBAC)
$routes->group('admin', ['filter' => ['auth', 'role:administrator']], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('users', 'Admin\UserController::index');
    $routes->post('users/(:num)/role', 'Admin\UserController::updateRole/$1');
    $routes->post('users/(:num)/toggle', 'Admin\UserController::toggleActive/$1');
});
```

---

## 4. Matriks Pengujian RBAC & Keamanan

| Skenario | Role | Rute Tujuan | Hasil yang Diharapkan |
| --- | --- | --- | --- |
| Akses halaman privat tanpa login | Guest | `/cart`, `/profile`, `/admin/dashboard` | Redirect ke `/login` oleh `AuthFilter` |
| Customer mengakses halaman admin | `customer` | `/admin/dashboard`, `/admin/users` | Ditolak `RoleFilter`, redirect ke `/` |
| Operator mengakses manajemen user | `operator` | `/admin/users`, `/admin/products` | Ditolak `RoleFilter`, hanya diizinkan ke `/admin/orders` |
| Akun dibekukan (`is_active = 0`) | Semua | Rute privat mana pun | Sesi dihancurkan otomatis oleh `AuthFilter` |
| Ubah password di `/profile` | Semua | `POST /profile/password` | Verifikasi password lama + hash ulang Bcrypt + regenerasi sesi |

---

## 5. Cara Menjalankan

```bash
cd Pertemuan-11/shopease
composer install
cp .env.example .env
# Sesuaikan database.default.password di .env jika MySQL memakai password
composer setup
php spark serve        # http://localhost:8080
```

**Akun Demo (password: `password123`):**
- Administrator: `admin@shopease.local`
- Operator: `operator@shopease.local`
- Customer: `bima@shopease.local`
