# Student Management System (WPF + MVVM + SQL Server)

| Keterangan | Detail |
| --- | --- |
| **Nama** | Bima Novrifa Ananditya |
| **NRP** | 5025241194 |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja (D) |

Aplikasi desktop berbasis **WPF (.NET 8)** untuk mengelola data mahasiswa dengan pola arsitektur **MVVM (Model–View–ViewModel)**, **WPF Data Binding**, dan akses database **SQL Server Express** menggunakan **ADO.NET (`Microsoft.Data.SqlClient`)**.

---

## 1. Deskripsi Studi Kasus

Student Management System dirancang sebagai aplikasi registri data mahasiswa yang memisahkan tampilan antarmuka (`View`), logika interaksi dan state (`ViewModel`), representasi data (`Model`), serta operasi database (`Repository`). Antarmuka terdiri dari panel **Input Mahasiswa**, **Statistik & Proporsi Jurusan**, **Pencarian**, dan **DataGrid** dengan aksi **Edit** dan **Hapus** per baris.

---

## 2. Teknologi yang Digunakan

| Layer | Teknologi |
| --- | --- |
| Bahasa Pemrograman | C# |
| Framework | .NET 8 WPF (`net8.0-windows`) |
| Antarmuka (UI) | XAML (Custom `ControlTemplate` & `ResourceDictionary`) |
| Arsitektur | MVVM (`INotifyPropertyChanged`, `ICommand`, `ObservableCollection`) |
| Data Binding | WPF Two-Way & One-Way Data Binding |
| Database | SQL Server Express (`.\SQLEXPRESS`) / SQL Server LocalDB |
| Akses Data | ADO.NET (`SqlConnection`, `SqlCommand`, `SqlDataReader`) |
| SQL Provider | `Microsoft.Data.SqlClient` (v5.2.2) |
| IDE | Visual Studio / .NET CLI |

---

## 3. Fitur Aplikasi

- **Input & Edit Mahasiswa:** Mengelola data `NIM`, `Nama`, `Jurusan`, `Gender`, dan `Email` dengan indikator mode (`INPUT BARU` / `EDIT`) serta validasi input sebelum disimpan.
- **Statistik & Proporsi Real-Time:** Menampilkan `Total Mahasiswa`, `Informatika`, `Sistem Informasi`, `Laki-laki`, `Perempuan`, beserta bar proporsi jurusan yang otomatis diperbarui setiap operasi CRUD atau pencarian.
- **Pencarian Data:** Memfilter mahasiswa berdasarkan `NIM`, `Nama`, atau `Jurusan` (mendukung tombol **Cari** maupun tombol **Enter**).
- **Tabel DataGrid Interaktif:** Menampilkan seluruh data mahasiswa beserta tombol aksi **Edit** dan **Hapus** langsung pada setiap baris (dengan konfirmasi penghapusan).
- **Reset & Feedback State:** Tombol **Reset** mengembalikan formulir ke kondisi input baru; dilengkapi indikator *loading*, *empty state*, pesan sukses, dan banner error inline jika koneksi database terganggu.

---

## 4. Arsitektur MVVM

```mermaid
flowchart TD
    U["User"] --> V["View (MainWindow.xaml / App.xaml)"]
    V <-->|"Data Binding & ICommand"| VM["ViewModel (StudentViewModel & RelayCommand)"]
    VM --> M["Model (Student)"]
    VM --> R["Repository (StudentRepository — ADO.NET)"]
    R <-->|"Microsoft.Data.SqlClient"| DB["SQL Server (StudentDB)"]
```

### Tanggung Jawab Setiap Layer
- **View (`MainWindow.xaml`, `App.xaml`):** Menyajikan layout, gaya kontrol, dan binding ke properti serta command ViewModel tanpa logika bisnis di code-behind (`MainWindow.xaml.cs` hanya menginisialisasi `DataContext = new StudentViewModel()`).
- **ViewModel (`StudentViewModel.cs`, `RelayCommand.cs`):** Mengelola `ObservableCollection<Student>`, `SelectedStudent`, `SearchText`, properti statistik, validasi form, dan command (`SaveCommand`, `DeleteCommand`, `ResetCommand`, `SearchCommand`, `EditRowCommand`, `DeleteRowCommand`).
- **Model (`Student.cs`):** Merepresentasikan entitas mahasiswa (`Id`, `NIM`, `Nama`, `Jurusan`, `Gender`, `Email`) dengan `INotifyPropertyChanged` dan metode `Clone()` agar perubahan di form tidak mengubah baris tabel sebelum disimpan.
- **Repository (`StudentRepository.cs`):** Menangani koneksi SQL Server dan query parameterized untuk `GetAll`, `Insert`, `Update`, `Delete`, `Search`, serta inisialisasi otomatis database (`EnsureDatabaseInitialized`).

---

## 5. Struktur Project

```text
StudentManager/
├── DESIGN.md                  # Panduan sistem desain UI (palet, tipografi, komponen)
├── README.md                  # Dokumentasi & laporan proyek
├── StudentManager.csproj      # Konfigurasi proyek .NET 8 WPF & NuGet Microsoft.Data.SqlClient
├── App.xaml                   # Resource tokens warna, tipografi, dan custom ControlTemplate
├── App.xaml.cs
├── MainWindow.xaml            # Tampilan utama (Header, Form Rail, Telemetry Strip, Search, DataGrid)
├── MainWindow.xaml.cs         # Pengaturan DataContext ke StudentViewModel
├── Database/
│   └── StudentDB.sql          # Script pembuatan database StudentDB, tabel Students, dan data awal
├── Models/
│   └── Student.cs             # Entity model mahasiswa
├── ViewModels/
│   ├── RelayCommand.cs        # Implementasi ICommand (tanpa parameter & generik)
│   └── StudentViewModel.cs    # State, statistik, validasi, dan command MVVM
└── Data/
    └── StudentRepository.cs   # Operasi CRUD & Search menggunakan ADO.NET
```

---

## 6. Skema Database

Database `StudentDB` memiliki tabel `Students` dengan struktur berikut (tersedia lengkap di `Database/StudentDB.sql`):

```sql
CREATE TABLE dbo.Students
(
    Id INT IDENTITY(1,1) PRIMARY KEY,
    NIM VARCHAR(20) NOT NULL,
    Nama VARCHAR(100) NOT NULL,
    Jurusan VARCHAR(100) NOT NULL,
    Gender VARCHAR(20) NOT NULL,
    Email VARCHAR(100) NULL
);
```

### Data Sample Awal

| NIM | Nama | Jurusan | Gender | Email |
| --- | --- | --- | --- | --- |
| `23001` | Budi Santoso | Informatika | Laki-laki | budi@gmail.com |
| `23002` | Siti Aminah | Sistem Informasi | Perempuan | siti@gmail.com |
| `23003` | Andi Wijaya | Informatika | Laki-laki | andi@gmail.com |
| `23004` | Rina Sari | Sistem Informasi | Perempuan | rina@gmail.com |

---

## 7. Desain Antarmuka (UI/UX)

Desain antarmuka mengikuti spesifikasi pada `DESIGN.md` dengan pendekatan **Academic Registrar Console**:
- **Tata Letak Asimetris 2 Kolom:** Rail kiri (`340px`) khusus formulir *Input Mahasiswa* dan area kanan untuk *Cohort Telemetry Strip*, pencarian, serta *DataGrid*.
- **Palet Warna Terkontrol:** Latar kertas slate (`#F8FAFC`), permukaan putih (`#FFFFFF`), teks charcoal (`#0F172A`), dan satu aksen utama Cobalt Academic (`#1D4ED8`) tanpa gradien mencolok.
- **Tipografi Fungsional:** `Segoe UI Variable` untuk teks UI dan `Cascadia Mono` / `Consolas` untuk seluruh angka statistik dan `NIM` agar sejajar saat dipindai.
- **Elemen Pembeda:** *Cohort Telemetry Strip & Proportional Split Bar* di atas tabel yang menampilkan jumlah dan rasio jurusan secara langsung, selaras dengan badge jurusan pada tiap baris DataGrid.

---

## 8. Cara Instalasi & Menjalankan

### Prasyarat
- Windows 10 / 11
- [.NET 8 SDK](https://dotnet.microsoft.com/download/dotnet/8.0) (atau lebih baru dengan .NET 8 Windows Desktop Runtime)
- **SQL Server Express (`.\SQLEXPRESS`)** dalam status *Running*

### Langkah Menjalankan
1. **Inisialisasi Database** (opsional — aplikasi juga otomatis membuat database saat pertama kali dijalankan jika `.\SQLEXPRESS` aktif):
   ```powershell
   sqlcmd -S ".\SQLEXPRESS" -E -C -i "Database\StudentDB.sql"
   ```
   *(Jika menggunakan SQL Server LocalDB, ubah `Server=.\SQLEXPRESS;` di `Data/StudentRepository.cs` menjadi `Server=(localdb)\MSSQLLocalDB;`.)*

2. **Restore & Build Proyek:**
   ```powershell
   dotnet restore
   dotnet build
   ```

3. **Jalankan Aplikasi:**
   ```powershell
   dotnet run
   ```
   Atau buka `StudentManager.csproj` di **Visual Studio** lalu tekan **F5**.

---

## 9. Skenario Pengujian

| No | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Status |
| --- | --- | --- | --- | --- |
| 1 | **READ** | Jalankan aplikasi pertama kali | 4 data sample (`23001`–`23004`) muncul di DataGrid beserta statistiknya | Lulus |
| 2 | **CREATE** | Isi NIM, Nama, Jurusan, Gender, Email → klik **Simpan Data** | Data baru tersimpan ke SQL Server, muncul di tabel, form ter-reset | Lulus |
| 3 | **UPDATE** | Klik baris atau tombol **Edit** → ubah data → klik **Perbarui Data** | Perubahan tersimpan ke SQL Server dan diperbarui di DataGrid | Lulus |
| 4 | **DELETE** | Klik tombol **Hapus** pada baris → konfirmasi **Yes** | Data terhapus dari database, tabel dan statistik diperbarui | Lulus |
| 5 | **SEARCH** | Ketik NIM/Nama/Jurusan di kotak cari → klik **Cari** atau tekan **Enter** | Data terfilter sesuai kata kunci; klik **Tampilkan Semua** untuk reset filter | Lulus |
| 6 | **STATISTICS** | Lakukan tambah/ubah/hapus data mahasiswa | Angka Total, Informatika, Sistem Informasi, Laki-laki, Perempuan, dan bar proporsi ikut berubah | Lulus |
| 7 | **RESET** | Pilih salah satu baris mahasiswa → klik **Reset** | Formulir kembali kosong dengan mode `INPUT BARU` | Lulus |

---

## 10. Pengembangan Lanjutan

Beberapa peningkatan yang dapat diterapkan pada tahap berikutnya:
- Validasi per-field menggunakan `INotifyDataErrorInfo` dan validasi format email / keunikan NIM.
- Pemanggilan query database secara asynchronous (`async`/`await`) agar UI tetap responsif pada volume data besar.
- Penerapan *Dependency Injection* dan *Service Layer* atau migrasi ke *Entity Framework Core*.
- Penambahan fitur sorting, pagination pada DataGrid, serta ekspor data ke CSV/Excel.

---

## 11. Kesimpulan

Studi kasus ini menunjukkan bahwa kekuatan WPF terletak pada kombinasi **XAML**, **Data Binding**, **Command**, pola **MVVM**, serta pemisahan akses data melalui **Repository (ADO.NET)**. Dengan arsitektur ini, aplikasi *Student Management System* menjadi terstruktur, mudah diuji, dan siap dikembangkan lebih lanjut.
