# Pertemuan 13 — Instalasi Laravel 13 & Implementasi Program Hello World

| Keterangan | Detail |
| --- | --- |
| **Nama** | Bima Novrifa Ananditya |
| **NRP** | 5025241194 |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja (D) |
| **Pertemuan** | Week 13 |
| **Topik** | Membuat Hello World dengan Laravel 13 |

---

## 1. Ringkasan Proyek

Proyek `hello-app` dibangun menggunakan **Laravel Framework 13.46.0**, **PHP 8.4**, dan **Composer**, dijalankan melalui server pengembangan bawaan Artisan dengan 3 endpoint:
- `/` (`welcome`) — halaman beranda bawaan Laravel.
- `/hello` (`hello`) — mengembalikan respons teks polos `Hello World` dengan header `Content-Type: text/plain` melalui closure.
- `/halo-juga` (`hello.blade`) — merender tampilan HTML melalui pola **Controller** (`HelloController::show`) dan **Blade View** (`resources/views/site/halo-juga.blade.php`).

---

## 2. Instalasi & Konfigurasi

```powershell
cd Pertemuan-13/hello-app
composer install
cp .env.example .env
php artisan key:generate
```

Konfigurasi `.env` agar dapat berjalan lokal tanpa database eksternal:
```ini
APP_URL=http://127.0.0.1:8000
SESSION_DRIVER=file
CACHE_STORE=file
```

---

## 3. Implementasi Utama

- **Routing (`routes/web.php`):** Mendefinisikan named routes `welcome`, `hello` (`text/plain`), dan `hello.blade` (`HelloController@show`).
- **Controller (`app/Http/Controllers/HelloController.php`):** Method `show(): View` mengirimkan variabel `message => 'Hello World'` ke Blade view `site.halo-juga`.
- **Blade View (`resources/views/site/halo-juga.blade.php`):** Menggunakan escaping otomatis `{{ $message }}` dan helper `route('hello')` serta `route('welcome')` dengan desain editorial minimal.
- **Feature Test (`tests/Feature/HelloTest.php`):** Memverifikasi HTTP 200, header `Content-Type: text/plain; charset=UTF-8`, isi `Hello World`, nama view `site.halo-juga`, variabel `message`, dan tag `<h1 lang="en">Hello World</h1>`.

---

## 4. Menjalankan & Pengujian

```powershell
cd Pertemuan-13/hello-app
php artisan route:list --except-vendor
php artisan test
php artisan serve --host=127.0.0.1 --port=8000
```

Buka browser:
- `http://127.0.0.1:8000/`
- `http://127.0.0.1:8000/hello`
- `http://127.0.0.1:8000/halo-juga`
