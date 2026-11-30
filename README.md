# SIAMAG

**Sistem Informasi Absensi dan Logbook Magang BMKG Banyuwangi.**

SIAMAG adalah aplikasi web untuk mengelola kegiatan magang di BMKG Banyuwangi. Admin mengelola data mahasiswa dan kelompok magang, memantau absensi serta logbook, melihat pengajuan izin/sakit yang langsung tercatat, dan membuat laporan. Mahasiswa menggunakan aplikasi untuk absen, mengisi dan mengekspor logbook, mengajukan atau membatalkan izin/sakit, serta melihat profil magang.

Aplikasi ini tidak memiliki halaman registrasi mandiri. Akun mahasiswa dibuat dan dikelola oleh admin.

## Peran Pengguna

| Peran | Akses utama |
| --- | --- |
| **Admin** | Mengelola mahasiswa, kelompok magang, akun admin, absensi, logbook, izin/sakit, hari libur, pengumuman, laporan, dan pengaturan kantor. |
| **Mahasiswa** | Melakukan absensi, mengisi dan mengekspor logbook (PDF/Word), mengajukan serta membatalkan izin/sakit, dan memperbarui profil termasuk foto profil dan password. |

Akun yang dinonaktifkan admin tidak dapat login atau mengakses halaman aplikasi.

## Alur Penggunaan

1. Admin membuat kelompok magang (atau kelompok mandiri), lalu membuat akun mahasiswa dengan memilih kelompok aktif. Institusi, pembimbing, nomor pembimbing, dan periode magang terisi otomatis dari kelompok; jurusan dan semester diisi manual.
2. Mahasiswa login, lalu melakukan absen masuk dan absen pulang dengan kamera selfie serta validasi lokasi sesuai pengaturan admin.
3. Mahasiswa mengisi logbook maksimal satu entri per tanggal di dalam periode magang. Entri langsung tersimpan; tidak ada status draf atau pengiriman untuk review.
4. Mahasiswa mengajukan izin atau sakit. Pengajuan langsung dicatat tanpa persetujuan admin, dan absensi pada hari kerja dalam rentangnya otomatis diisi.
5. Admin memantau absensi, logbook, dan pengajuan izin/sakit; melihat detail foto; serta mengoreksi absensi jika diperlukan.
6. Admin mengekspor laporan bulanan ke PDF, Excel, atau Word. Mahasiswa dapat mengekspor logbook sendiri ke PDF atau Word setelah jendela ekspor dibuka.

## Fitur

### Administrator

- Dashboard berisi statistik mahasiswa aktif dan kehadiran hari ini, jumlah sakit yang belum ditutup, grafik tujuh hari terakhir, pengumuman aktif, serta daftar absensi dan logbook terbaru.
- Manajemen mahasiswa: tambah, lihat detail, edit, aktif/nonaktifkan, dan hapus data.
- Manajemen kelompok magang: tambah, edit, dan hapus kelompok reguler atau mandiri. Perubahan data bersama kelompok diperbarui ke anggotanya; kelompok yang masih memiliki anggota tidak bisa dihapus.
- Profil magang mahasiswa: institusi, jurusan, semester, tanggal mulai/selesai, pembimbing, dan nomor telepon pembimbing.
- Monitoring absensi dengan filter tanggal, status, dan pencarian mahasiswa.
- Melihat detail absensi, termasuk foto selfie, lokasi, jarak dari kantor, dan akurasi GPS.
- Koreksi absensi: mengubah status, jam masuk/pulang, dan catatan. Jam hanya boleh diisi untuk status Hadir atau Terlambat; keterlambatan dan pulang awal dihitung ulang.
- Monitoring logbook: melihat, memfilter, dan membuka detail logbook beserta dokumentasinya. Tidak tersedia aksi setujui, tolak, atau catatan revisi.
- Pencatatan izin/sakit: melihat daftar dan detail pengajuan yang langsung tercatat. Tidak tersedia aksi setujui/tolak atau catatan review.
- Pengelolaan hari libur per tahun, baik input manual maupun sinkronisasi dari API utama/cadangan yang dijadwalkan tiap tanggal 1.
- Pengelolaan pengumuman: tambah, edit, aktif/nonaktifkan, dan hapus.
- Pengelolaan akun admin: tambah dan edit admin lain.
- Laporan bulanan per mahasiswa atau seluruh mahasiswa, lengkap dengan persentase kehadiran dan jumlah seluruh logbook yang tercatat pada periode tersebut.
- Export laporan ke **PDF**, **Excel**, dan **Word**.
- Pengaturan kantor: nama, alamat, koordinat, radius geofence, batas akurasi GPS, jam kerja, toleransi keterlambatan, hari kerja, kewajiban selfie, kewajiban validasi lokasi, dan batas hari pembukaan ekspor logbook mahasiswa.

### Mahasiswa

- Dashboard berisi progres logbook per pekan, absensi hari ini, statistik bulan ini, logbook terakhir, dan pengumuman.
- Absensi masuk/pulang dengan kamera selfie dan validasi lokasi sesuai pengaturan admin.
- Status **hadir** atau **terlambat** dihitung otomatis berdasarkan jam kerja dan toleransi keterlambatan.
- Riwayat absensi.
- Logbook harian: buat, edit, atau hapus entri sendiri dalam periode magang. Maksimal satu entri per tanggal; dokumentasi foto wajib saat membuat entri baru; entri terkunci setelah periode magang berakhir.
- Ekspor logbook sendiri ke PDF atau Word. Tombol ekspor dibuka mulai sejumlah hari sebelum tanggal selesai magang yang diatur admin (default H-7, atau sejak awal magang jika periode lebih pendek).
- Pengajuan izin/sakit dengan alasan 10–1000 karakter dan lampiran opsional berupa JPG, PNG, atau PDF maksimal 4 MB.
- Melihat riwayat pengajuan izin/sakit yang tercatat dan membatalkannya dengan syarat: belum ada absen masuk; izin belum lewat atau sakit masih berlangsung.
- Profil: ubah nama, email, nomor telepon, dan foto profil (JPG/PNG/WEBP maksimal 2 MB); lihat data magang; serta ubah password.

### Aturan otomatis dan keamanan

- Akses dibatasi berdasarkan role `admin` dan `mahasiswa`, serta status akun aktif.
- Login dibatasi maksimal 5 percobaan per menit per kombinasi email dan IP, serta maksimal 20 percobaan per menit per IP.
- Endpoint selfie hanya untuk mahasiswa aktif, dibatasi 10 unggahan per menit, dengan payload foto maksimal 2.000.000 karakter.
- Absen masuk hanya dapat dilakukan jika profil magang tersedia, tanggal berada dalam periode magang, dan hari termasuk hari kerja serta bukan libur. Absen pulang mensyaratkan absen masuk pada hari yang sama.
- Radius kantor, GPS, dan selfie divalidasi sesuai pengaturan admin dan dapat dinonaktifkan. Mahasiswa tidak dapat absen pada tanggal yang sudah tercatat izin/sakit, kecuali proses pemulihan sakit.
- Pengajuan izin/sakit langsung tercatat dengan status `Approved`. Absensi pada hari kerja sesuai pengaturan (bukan sekadar hari bukan akhir pekan) dalam rentangnya otomatis diisi, dengan batas akhir periode magang dan melewati tanggal yang sudah memiliki absen masuk. Untuk sakit berlangsung tanpa tanggal selesai, pencatatan diperbarui harian sampai kesembuhan dikonfirmasi.
- Foto selfie absensi, lampiran izin, dokumentasi logbook, dan foto profil disimpan secara privat di disk `local`. Lampiran izin, dokumentasi logbook, dan foto profil hanya dapat diakses oleh pemilik data atau admin; foto selfie absensi hanya dapat diakses admin dan dihapus otomatis setelah 30 hari saat scheduler berjalan.
- Nilai **alpha** pada laporan dihitung dari jumlah hari kerja sesuai pengaturan (dikurangi hari libur) dalam periode magang sampai hari ini, dikurangi jumlah catatan absensi berstatus hadir, terlambat, izin, atau sakit.

## Teknologi

| Komponen | Teknologi |
| --- | --- |
| Framework | Laravel 13 |
| Bahasa | PHP 8.3+ |
| UI | Livewire 4, Blade, Tailwind CSS 4, Alpine.js 3, Cropper.js, MapLibre GL |
| Build tool | Vite 8 |
| Database | MariaDB/MySQL; SQLite didukung untuk pengembangan dan pengujian |
| Grafik | Chart.js 4 |
| Export | barryvdh/laravel-dompdf, phpoffice/phpspreadsheet (melalui maatwebsite/excel), phpoffice/phpword |
| Pengolahan gambar | Intervention Image 4 |
| Testing | PHPUnit 12 |
| Format kode | Laravel Pint |

## Kebutuhan Sistem

- PHP 8.3 atau lebih baru dengan ekstensi `ctype`, `dom`, `fileinfo`, `filter`, `gd`, `hash`, `iconv`, `json`, `libxml`, `mbstring`, `openssl`, `session`, `simplexml`, `tokenizer`, `xml`, `xmlreader`, `xmlwriter`, `zip`, dan `zlib`, serta `pdo_mysql` untuk MariaDB/MySQL atau `pdo_sqlite` untuk SQLite.
- Ekstensi `curl` dan `intl` disarankan. Ekstensi `pcntl` diperlukan agar Pail ikut berjalan pada Linux/macOS.
- Composer 2.
- Node.js `^20.19.0` atau `>=22.12.0` dan npm. Untuk `composer run dev` di Linux/macOS, sebaiknya Node.js `>=22.13.0` karena `@laravel/multiplex`; di Windows Laravel memakai `concurrently`.
- MariaDB/MySQL (disarankan) atau SQLite.
- Browser modern dengan izin kamera dan lokasi.

Untuk penggunaan di server, aplikasi sebaiknya dijalankan melalui HTTPS. Browser umumnya hanya mengizinkan akses lokasi pada HTTPS atau `localhost`.

## Instalasi

### 1. Ambil proyek dan install dependensi

```bash
git clone https://github.com/nandarbq/SIAMAG.git
cd SIAMAG
composer install
npm install
```

### 2. Siapkan file environment

Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

macOS/Linux:

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Siapkan database

Buat database bernama `siamag`, lalu sesuaikan konfigurasi berikut di `.env`:

```dotenv
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siamag
DB_USERNAME=root
DB_PASSWORD=
```

Nilai `.env.example` memakai `mariadb`. Jika `DB_CONNECTION` tidak diset, fallback konfigurasi Laravel adalah `sqlite`. Pengujian memakai SQLite in-memory.

Jika ingin memakai SQLite untuk pengembangan lokal:

```dotenv
DB_CONNECTION=sqlite
```

Lalu buat file `database/database.sqlite`.

### 4. Jalankan migrasi dan seeder

```bash
php artisan migrate --seed
```

Perintah tersebut menjalankan `SettingSeeder`, `HolidaySeeder`, dan `UserSeeder`, sehingga aplikasi memiliki pengaturan awal, enam tanggal libur statis 2026/2027, serta satu akun untuk setiap role. Password lokal default adalah `password`, atau mengikuti `SEED_DEFAULT_PASSWORD` bila diisi.

Untuk mengulang database dari awal:

```bash
php artisan migrate:fresh --seed
```

### 5. Build asset frontend

```bash
npm run build
```

### 6. Jalankan aplikasi

```bash
php artisan serve
```

Buka `http://localhost:8000`.

Aplikasi web sudah berjalan, tetapi tugas otomatis belum aktif. Lihat bagian **Scheduler dan Tugas Otomatis** untuk mengaktifkan sinkronisasi izin/sakit, pembersihan foto, dan sinkronisasi hari libur.

## Mode Pengembangan

Satu perintah untuk menjalankan server Laravel, queue listener, Vite, dan Pail:

```bash
composer run dev
```

`composer run dev` memanggil `php artisan dev`, yang menjalankan `serve`, `queue:listen --tries=1 --timeout=0`, `vite`, dan `pail --timeout=0` jika Pail terpasang serta `pcntl` tersedia (umumnya Linux/macOS). Scheduler tidak termasuk.

Alternatif dengan terminal terpisah:

```bash
php artisan serve
npm run dev
php artisan queue:listen --tries=1 --timeout=0
```

Tambahkan `php artisan pail --timeout=0` di terminal lain jika ingin melihat log dan environment mendukung Pail. Alternatif dua terminal pertama tidak menjalankan queue listener bila perintah queue tidak ditambahkan.

Jika halaman tampil tanpa gaya atau JavaScript, pastikan `npm run dev` sedang berjalan atau jalankan `npm run build`.

## Scheduler dan Tugas Otomatis

Aplikasi memiliki tiga tugas terjadwal di `routes/console.php`. Seluruh jam mengikuti `APP_TIMEZONE` (`Asia/Jakarta` pada `.env.example`).

| Tugas | Jadwal | Fungsi |
| --- | --- | --- |
| `attendance:prune-photos` | Setiap hari pukul `02:00` | Menghapus file foto absensi di disk `local` dan mengosongkan kolom foto pada data absensi yang lebih lama dari 30 hari. Batas hari dapat diubah dengan opsi `--days`. |
| `attendance:sync-ongoing-sick-leaves` | Setiap hari pukul `00:05` | Mencatat absensi Sakit untuk pengajuan sakit berlangsung yang belum memiliki tanggal selesai. |
| `holidays:sync` | Tanggal 1 tiap bulan pukul `01:00` | Menyinkronkan hari libur tahun berjalan dan tahun berikutnya dari API utama/cadangan. Data manual dilewati kecuali memakai opsi `--force`. Tugas ini memakai `withoutOverlapping()`. |

Jadwal ini **tidak langsung aktif** setelah repo di-clone. Laravel hanya menyimpan definisi jadwal; pemicunya harus dijalankan di komputer atau server.

### Menjalankan Scheduler di Lokal

Jalankan di terminal terpisah dan biarkan terminal tetap terbuka:

```bash
php artisan schedule:work
```

`composer run dev` tidak menjalankan scheduler. Jika terminal ditutup, tugas otomatis berhenti.

Untuk menjalankan tugas tertentu secara manual:

```bash
php artisan attendance:sync-recorded-leaves
php artisan attendance:sync-ongoing-sick-leaves
php artisan attendance:prune-photos
php artisan attendance:prune-photos --days=30
php artisan holidays:sync
php artisan holidays:sync 2026 --force
```

`attendance:sync-recorded-leaves` tersedia untuk sinkronisasi seluruh pengajuan yang sudah tercatat, tetapi tidak dijadwalkan otomatis. `holidays:sync` tanpa argumen menyinkronkan tahun berjalan dan tahun depan; tahun yang diterima adalah 2020–2100.

### Menjalankan Scheduler di Server Linux

Tambahkan cron yang memanggil scheduler setiap menit:

```bash
* * * * * cd /path/ke/SIAMAG && php artisan schedule:run >> /dev/null 2>&1
```

### Menjalankan Scheduler di Windows

Gunakan `php artisan schedule:work` di terminal yang tetap terbuka, atau buat Task Scheduler yang menjalankan `php artisan schedule:run` setiap menit. Pastikan task diarahkan ke `php.exe` dan folder proyek yang benar.

### Jika Scheduler Tidak Berjalan

- Absensi Sakit harian tidak dibuat otomatis. Data tetap bisa terisi saat mahasiswa menekan tombol kesembuhan atau saat command sync dijalankan manual.
- Foto absensi lama tidak terhapus otomatis. Jalankan `php artisan attendance:prune-photos` secara manual.
- Hari libur tidak diperbarui otomatis. Jalankan `php artisan holidays:sync` secara manual dan periksa koneksi keluar serta `HOLIDAY_API_PRIMARY_URL`/`HOLIDAY_API_FALLBACK_URL` bila diperlukan.
- Gunakan `php artisan schedule:list` untuk melihat daftar tugas dan jadwalnya.

## Akun Demo

Seeder membuat dua akun berikut pada lingkungan lokal:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@bmkg.go.id` | `password` |
| Mahasiswa | `mahasiswa@bmkg.go.id` | `password` |

Password tersebut adalah nilai default lokal. Password sebenarnya mengikuti `SEED_DEFAULT_PASSWORD` bila env tersebut diisi.

Kredensial demo sengaja tidak ditampilkan di halaman login. Gunakan tabel di atas untuk masuk.

Akun dibuat oleh `UserSeeder` dengan `updateOrCreate` dan ditetapkan aktif. Di production, `UserSeeder` dilewati bila `SEED_DEFAULT_PASSWORD` kosong. Karena seeder memakai `updateOrCreate`, menjalankan ulang seeder dapat menimpa password dan status aktif yang diubah manual.

Sebelum digunakan di lingkungan produksi:

- Tentukan `SEED_DEFAULT_PASSWORD` hanya jika akun awal memang ingin dibuat oleh seeder.
- Ganti password akun tersebut.
- Nonaktifkan akun yang tidak dipakai.
- Hindari menjalankan ulang seeder setelah kredensial diubah manual.

## Pengujian dan Pemeriksaan

```bash
php artisan test
```

Test menggunakan SQLite in-memory dan tidak mengubah database pengembangan. Cakupan test meliputi autentikasi, otorisasi, manajemen akun admin/mahasiswa/kelompok, absensi, koreksi absensi admin, kamera/selfie dan pembatasan laju, logbook, izin, pengaturan, pengumuman, hari libur dan sinkronisasi API, laporan/export, validasi export laporan dan logbook, akses file privat, command sinkronisasi/pembersihan foto, hari kerja, profil, dashboard, serta rendering halaman.

Pemeriksaan format kode PHP:

```bash
php vendor/bin/pint --test
```

Build frontend untuk memastikan asset dapat dikompilasi:

```bash
npm run build
```

## Struktur Proyek

```text
app/
  Console/Commands/            attendance:*, holidays:sync
  Enums/                       AttendanceStatus, LeaveStatus, LeaveType, UserRole
  Http/Controllers/
    Admin/ReportExportController.php
    Mahasiswa/LogbookExportController.php
    AttendancePhotoController.php
    AttendanceSelfieController.php
    AuthController.php
    LeaveAttachmentController.php
    LogbookPhotoController.php
    ProfilePhotoController.php
  Http/Middleware/             EnsureRole, EnsureUserIsActive
  Livewire/Admin/              Komponen UI admin
  Livewire/Mahasiswa/          Komponen UI mahasiswa
  Models/                      Model Eloquent
  Services/                    AttendanceService, GeofenceService, HolidaySyncService,
                               InternshipWeekService, LogbookExportService,
                               LogbookProgressService, ReportService,
                               StudentFileCleaner, WorkdayService
database/
  factories/                   Factory data uji
  migrations/                  Skema database
  seeders/                     Data awal
resources/
  css/                         Tailwind CSS
  js/                          app.js, attendance-camera, avatar-cropper,
                               confirm-dialog, documentation-picker, office-map
  views/                       Blade dan komponen Livewire
routes/
  web.php                      Auth, redirect awal, selfie, file privat, dan halaman aplikasi
  console.php                  Jadwal tugas otomatis
tests/                         Unit dan feature test
```

## Catatan Operasional

- Zona waktu aplikasi diatur melalui `APP_TIMEZONE`. Nilai default di `.env.example` adalah `Asia/Jakarta`.
- Tugas terjadwal tidak aktif otomatis setelah repo di-clone. Lihat bagian **Scheduler dan Tugas Otomatis** untuk setup di lokal, Linux, dan Windows.
- Jam kerja, hari kerja, radius geofence, batas akurasi GPS, toleransi keterlambatan, kewajiban selfie/geofence, dan batas ekspor logbook dapat diubah dari menu **Pengaturan** admin.
- Pengajuan izin/sakit dicatat langsung dengan status `Approved` saat mahasiswa mengirim; admin hanya melihat/meninjau. Pencatatan tidak menimpa absensi yang sudah memiliki `check_in_at`, dan pembatalan juga ditolak jika sudah ada jam masuk.
- Foto selfie absensi, lampiran izin, dokumentasi logbook, dan foto profil disimpan di `storage/app/private` dan disajikan melalui route terproteksi. `php artisan storage:link` tidak diperlukan untuk file privat ini.
- Export laporan hanya untuk admin dan memakai query `month`, `year`, dan `student_id`. Bulan harus 1–12, tahun 2000–2100, dan `student_id` harus pengguna berrole mahasiswa. Nilai tidak valid ditolak; `student_id` kosong berarti semua mahasiswa.
- Export logbook PDF/Word hanya untuk mahasiswa dan memakai logbook milik sendiri di dalam periode magang. Export dibuka pada tanggal akhir magang dikurangi `logbook_export_lead_days` (default 7, dibatasi 1–30 hari) dan tetap tersedia setelah periode berakhir. Tanpa profil magang atau sebelum jendela ekspor terbuka, responsnya 403.
- Setelah mengubah konfigurasi `.env`, jalankan `php artisan optimize:clear` agar konfigurasi dan cache diperbarui.
- Pada server Linux, pastikan direktori `storage/` dan `bootstrap/cache/` dapat ditulis oleh web server.

## Troubleshooting Singkat

- **Absensi ditolak karena lokasi:** periksa izin lokasi browser, pastikan aplikasi diakses melalui HTTPS atau `localhost`, lalu cocokkan koordinat dan radius kantor di menu **Pengaturan**. Jika pesan menunjukkan akurasi GPS terlalu rendah, periksa atau naikkan batas `max_accuracy_m`. Jika `require_geofence` dimatikan, seluruh validasi lokasi dilewati.
- **Selfie tidak bisa diambil:** pastikan izin kamera diberikan dan browser mendukung akses kamera. Endpoint selfie hanya untuk mahasiswa aktif, maksimal 10 unggahan per menit, dengan payload maksimal 2.000.000 karakter. Error 429 juga dapat berasal dari pembatasan login.
- **Gaya halaman tidak muncul:** jalankan `npm run build`, atau gunakan `composer run dev` saat pengembangan.
- **Data awal tidak muncul:** pastikan migrasi dijalankan dengan `--seed` atau jalankan `php artisan db:seed`. Di production, `UserSeeder` dilewati bila `SEED_DEFAULT_PASSWORD` kosong.
- **Tombol ekspor logbook belum muncul:** export dibuka pada H-7 sebelum tanggal selesai magang secara default. Nilai tersebut dapat diubah admin lewat pengaturan `logbook_export_lead_days`.
- **Tidak bisa daftar akun:** memang tidak ada registrasi mandiri. Hubungi admin untuk pembuatan akun.

## Lisensi

Proyek internal BMKG Banyuwangi. Hubungi pemilik repositori untuk informasi penggunaan dan distribusi.
