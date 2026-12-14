# crud_uas_251011700280 — Smart Parking (Data Kendaraan Parkir)

UAS Rekayasa Web — Universitas Pamulang, Program Studi Sistem Informasi S-1

| | |
|---|---|
| Nama | Darmawan Gautama |
| NIM | 251011700280 (digit terakhir **0**) |
| Kategori | **Data Kendaraan Parkir** |
| Kolom wajib | ID Parkir, Gambar, Nomor Plat, Jenis Kendaraan, Nama Pemilik, Jam Masuk, Jam Keluar |
| Framework | Laravel 13 (>= 12), PHP 8.3+, MySQL |
| Nama database | `db_uas_251011700280` |

## Fitur
- **Frontend publik** (tanpa login): Beranda (hero, statistik, jenis kendaraan, data terbaru), Data Parkir (kartu + pencarian + filter + pagination), Detail kendaraan, Tentang. Bootstrap 5.
- **Backend admin** (wajib login): Dashboard, CRUD lengkap data parkir (Create, Read, Update, Delete), tabel **DataTables**, upload & preview gambar.
- **Validasi input** di Controller (plat nomor format & unik, jenis kendaraan, nama pemilik, jam keluar >= jam masuk, gambar JPG/PNG maks 2 MB).
- **Export PDF** (DomPDF): laporan seluruh data & laporan per kendaraan.
- **Login** memakai tabel `users` dengan kolom `username` dan `password` (password di-hash).
- Tanpa Filament / Livewire / Jetstream / Breeze / Nova / Voyager.

## Cara menjalankan (Laragon / XAMPP)
1. Ekstrak folder ke `C:\laragon\www\crud_uas_251011700280` (atau `htdocs`).
2. Nyalakan Apache/MySQL, lalu buat database kosong bernama **`db_uas_251011700280`** (phpMyAdmin / HeidiSQL).
3. Buka terminal di folder project:
   ```bash
   composer install
   php artisan migrate --seed
   php artisan serve
   ```
   File `.env` sudah disertakan (MySQL, user `root`, tanpa password). Jika berbeda, sesuaikan `DB_USERNAME` / `DB_PASSWORD`. Jika `.env` tidak ada: `copy .env.example .env` lalu `php artisan key:generate`.
4. Buka http://localhost:8000

## Akun login admin
- URL: http://localhost:8000/login
- Username: `darmawan`
- Password: `darmawan123`

## Struktur penting
- Migration: `database/migrations/2026_12_14_000001_create_parkir_table.php`
- Model: `app/Models/Parkir.php`
- Controller admin (CRUD + PDF): `app/Http/Controllers/ParkirController.php`
- View admin: `resources/views/admin/parkir/*`
- View publik: `resources/views/page/*`
- Gambar upload: `public/uploads/parkir/`

## Catatan
Bootstrap, Font Awesome, jQuery, dan DataTables dimuat lewat CDN, jadi komputer penguji perlu terhubung internet saat membuka aplikasi (tidak perlu `npm install`).
