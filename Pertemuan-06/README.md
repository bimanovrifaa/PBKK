# Pertemuan 6 — Student Registration dengan SQL Server, WPF & ADO.NET

| Keterangan | Detail |
| --- | --- |
| **Nama** | Bima Novrifa Ananditya |
| **NRP** | 5025241194 |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja (D) |

---

## Isi Folder

| Path | Keterangan |
| --- | --- |
| `Database/01_CreateDatabase.sql` | Membuat database `StudentRegistrationDB` dan 4 tabel relasional beserta `PK`, `FK`, `UNIQUE`, `CHECK`, dan `ON DELETE CASCADE` |
| `Database/02_SeedData.sql` | Data contoh Program Studi, Mata Kuliah, Mahasiswa, dan KRS (`Registrations`) |
| `Database/03_Queries.sql` | Contoh query T-SQL: `JOIN`, agregasi per prodi, serta `INSERT`/`UPDATE`/`DELETE` dalam transaksi |
| `DESIGN.md` | Spesifikasi sistem desain antarmuka WPF (palet, tipografi, komponen, dan state) |
| `StudentRegistrationApp.sln` | Solution WPF (.NET 8) |
| `StudentRegistrationApp/App.config` | Konfigurasi **connection string** SQL Server (`StudentRegistrationDB`) |
| `StudentRegistrationApp/Data/StudentRepository.cs` | Akses data ADO.NET murni (`SqlConnection`, `SqlCommand`, `SqlDataReader`) |
| `StudentRegistrationApp/MainWindow.xaml(.cs)` | Antarmuka WPF dan event handler CRUD, validasi, serta pencarian |
| `StudentRegistrationApp/Models/` | Model `Student` dan `StudyProgram` |

---

## Skema Database Relasional

```mermaid
erDiagram
    StudyPrograms ||--o{ Students : "ProgramId"
    Students ||--o{ Registrations : "StudentId (ON DELETE CASCADE)"
    Courses ||--o{ Registrations : "CourseId"

    StudyPrograms {
        int ProgramId PK
        varchar Code UK
        nvarchar Name
    }
    Students {
        int StudentId PK
        char Nim UK
        nvarchar FullName
        varchar Email UK
        char Gender
        date BirthDate
        int ProgramId FK
    }
    Courses {
        int CourseId PK
        varchar Code UK
        nvarchar Name
        tinyint Credits
    }
    Registrations {
        int RegistrationId PK
        int StudentId FK
        int CourseId FK
        varchar Semester
    }
```

---

## Fitur Aplikasi

- **Tes Koneksi Otomatis & Telemetry:** Saat dibuka, aplikasi menguji koneksi ke `StudentRegistrationDB`, memuat daftar Program Studi ke `ComboBox`, lalu menampilkan daftar mahasiswa hasil `JOIN` dengan Program Studi dan jumlah mata kuliah (`CourseCount`) dari tabel `Registrations`.
- **CRUD Lengkap ke SQL Server:** Tambah, tampilkan, ubah, dan hapus data mahasiswa langsung ke SQL Server Express (`ON DELETE CASCADE` ikut membersihkan KRS saat mahasiswa dihapus).
- **Pencarian di Database:** Filter berdasarkan `NIM` atau `FullName` menggunakan `LIKE` berparameter dengan *escaping* karakter wildcard (`%`, `_`, `[`).

### Keamanan & Penanganan Error

- **Parameterized Query:** Seluruh operasi `SELECT`, `INSERT`, `UPDATE`, dan `DELETE` memakai parameter bertipe (`SqlDbType`) untuk mencegah SQL Injection.
- **Manajemen Resource:** `SqlConnection`, `SqlCommand`, dan `SqlDataReader` selalu dibungkus `using` agar koneksi tertutup otomatis meskipun terjadi exception.
- **Validasi Input:** Memastikan `NIM` tepat 10 digit angka, nama minimal 2 karakter, format email valid, Program Studi terpilih, jenis kelamin `L`/`P`, dan tanggal lahir valid sebelum query dijalankan.
- **Translasi Error SQL Server (`StudentRepository.Describe`):**

| Kode SQL Server | Pesan Ramah Pengguna |
| --- | --- |
| `2627` / `2601` | NIM atau email sudah terdaftar |
| `547` | Data melanggar relasi atau constraint database |
| `4060` | Database `StudentRegistrationDB` belum dibuat |
| `-2` / `-1` / `2` / `26` / `53` | Tidak dapat terhubung ke SQL Server (aplikasi tetap terbuka dan form dinonaktifkan sementara) |

---

## Cara Menjalankan

1. **Siapkan Database di SQL Server Express (`.\SQLEXPRESS`):**
   Jalankan berurutan lewat **SSMS** atau `sqlcmd`:
   ```powershell
   sqlcmd -S ".\SQLEXPRESS" -E -C -i "Database\01_CreateDatabase.sql"
   sqlcmd -S ".\SQLEXPRESS" -E -C -i "Database\02_SeedData.sql"
   sqlcmd -S ".\SQLEXPRESS" -E -C -i "Database\03_Queries.sql"
   ```
2. **Sesuaikan Connection String (jika perlu):**
   Default pada `StudentRegistrationApp/App.config` adalah `Server=.\SQLEXPRESS;Database=StudentRegistrationDB;...`. Jika memakai LocalDB, ganti menjadi `Server=(localdb)\MSSQLLocalDB`.
3. **Jalankan Aplikasi (.NET 8 SDK):**
   ```powershell
   dotnet run --project StudentRegistrationApp
   ```
