# Pertemuan 9 — SISFO Akademik & Toko Online (CodeIgniter 4)

| Keterangan | Detail |
| --- | --- |
| **Nama** | Bima Novrifa Ananditya |
| **NRP** | 5025241194 |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja (D) |

Folder ini berisi implementasi dua studi kasus aplikasi web dari seri **Framework Indonesia** yang dibangun ulang menggunakan **CodeIgniter 4.7**, **PHP 8**, **MySQL**, dan **Bootstrap 5** dengan sistem desain anti-slop (`DESIGN.md` masing-masing proyek).

---

## 1. `sisfo-akademik` — Sistem Informasi Akademik
Referensi: *Tutorial Sistem Informasi Akademik dengan CodeIgniter (Framework Indonesia)*

### Fitur Utama
- **Autentikasi & Dashboard:** Login admin/mahasiswa, ringkasan KPI (Mahasiswa, Prodi, Mata Kuliah, Dosen), Tahun Akademik Aktif, serta Pengumuman Kampus.
- **Master Data:** CRUD **Jurusan**, **Program Studi**, **Mata Kuliah**, **Mahasiswa**, **Dosen**, dan **Tahun Akademik** (dengan aktivasi semester aktif).
- **Transaksi Akademik:**
  - **KRS:** Pilih NIM & Tahun Akademik → tambah/hapus mata kuliah dengan total SKS otomatis.
  - **Input Nilai:** Pilih Mata Kuliah & Tahun Akademik → simpan nilai huruf (`A` s.d. `E`) peserta kelas.
  - **KHS:** Hitung otomatis Bobot, Mutu, dan **IP Semester (IPS)**.
  - **Transkrip Nilai:** Rekap seluruh mata kuliah lintas semester beserta **IPK Kumulatif**.

### Cara Menjalankan
```bash
cd Pertemuan-09/sisfo-akademik
composer install
cp .env.example .env
# Isi database.default.password di .env jika MySQL memakai password
composer setup         # Otomatis buat db_sisfo_akademik + 9 tabel + data demo
php spark serve        # Buka http://localhost:8080
```
- **Akun Demo:** `admin` / `password123` (atau `bima` / `password123`)

---

## 2. `toko-online` — Aplikasi Toko Online
Referensi: *Tutorial Membuat Toko Online dengan CodeIgniter (Framework Indonesia)*

### Fitur Utama
- **Katalog & Filter 5 Kategori:** `Elektronik`, `Pakaian Pria`, `Pakaian Wanita`, `Pakaian Anak`, `Peralatan Olahraga` + pencarian nama/keterangan dan halaman detail barang.
- **Keranjang & Checkout Transaksional:** Tambah barang ke keranjang (validasi stok), kosongkan keranjang, dan proses pembayaran (jasa pengiriman + bank) yang menyimpan `tb_invoice` & `tb_pesanan` dalam transaksi database sekaligus mengurangi stok.
- **Autentikasi & Panel Admin (`role_id = 1`):** Registrasi customer, login, CRUD **Data Barang** (dengan upload gambar aman), serta **Daftar Invoice & Detail Invoice**.

### Cara Menjalankan
```bash
cd Pertemuan-09/toko-online
composer install
cp .env.example .env
# Isi database.default.password di .env jika MySQL memakai password
composer setup         # Otomatis buat db_toko_online + 4 tabel + data demo
php spark serve        # Buka http://localhost:8080
```
- **Akun Demo:** Admin `admin` / `password123` | Customer `bima` / `password123`
