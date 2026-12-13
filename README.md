# eTally - Sistem Informasi Kehadiran Siswa (UAS Bahasa Pemrograman III)

Tema 1: Sistem Informasi Kehadiran Siswa. Laravel 10+ / PHP / MySQL.

> Paket ini berisi **file aplikasi saja** (migration, model, controller, view, route, seeder).
> Tempel ke project Laravel baru dengan langkah di bawah. Kode belum dijalankan di mesin pembuat
> (tidak ada PHP di sana), jadi jalankan dan uji dulu, lalu perbaiki bila ada error kecil.

## 1. Pasang di lokal
```bash
composer create-project laravel/laravel etally        # Laravel 10 / 11 / 12
cd etally
composer require barryvdh/laravel-dompdf               # untuk laporan PDF
```
Salin **seluruh isi folder paket ini** (app, database, resources, routes) ke project, timpa file yang sama
(`app/Models/User.php`, `routes/web.php`, `database/seeders/DatabaseSeeder.php`).

## 2. Konfigurasi `.env`
```
APP_NAME=eTally
APP_LOCALE=id          # Laravel 10: ubah 'locale' => 'id' di config/app.php
APP_TIMEZONE=Asia/Jakarta   # Laravel 10: ubah 'timezone' di config/app.php
DB_CONNECTION=mysql
DB_DATABASE=etally
DB_USERNAME=root
DB_PASSWORD=
```
Buat database `etally` di phpMyAdmin, lalu:
```bash
php artisan migrate --seed
php artisan storage:link      # agar foto & bukti upload bisa diakses
php artisan serve
```
Login demo (password semua `password`):
- admin@sekolah.test (admin: semua menu)
- guru1@sekolah.test / guru2@sekolah.test (guru: hanya kelas yang diwalikan)

## 3. Pemenuhan syarat minimal
| Syarat | Implementasi |
|---|---|
| 4 tabel berelasi | users, kelas, siswa, kehadiran (kelas->wali users, siswa->kelas, kehadiran->siswa & users) |
| 2 modul CRUD | Kelas, Siswa, Kehadiran, Guru |
| Login/logout | AuthController |
| Middleware/hak akses | `auth`, RoleMiddleware (admin), data guru dibatasi ke kelasnya |
| Upload file | Foto siswa + bukti surat sakit/izin |
| Laporan PDF | Rekap kehadiran per kelas per bulan (DomPDF) |
| Cari, filter, pagination | Siswa, Kehadiran, Kelas, Guru |
| Hosting | Lihat bagian 5 |

## 4. Fitur inovasi (nilai bonus)
- Dashboard grafik Chart.js: donat status hari ini, tren 7 hari, % per kelas
- Scan QR presensi (html5-qrcode) + cetak kartu QR siswa
- Rekap & persentase otomatis, penanda "perlu perhatian" (alpa >= 3x atau < 75%)
- Notifikasi ke wali murid lewat tautan WhatsApp berisi pesan otomatis
- Pencarian/filter dinamis tanpa reload (fetch), input presensi massal + "tandai semua hadir"
- Preview/lihat bukti dokumen langsung dari tabel

## 5. Hosting & pengumpulan
- Hosting harus mendukung Laravel + MySQL (shared hosting cPanel PHP 8.2+, atau VPS/PaaS).
  Cek syarat versi PHP di dokumentasi Laravel versi yang kamu pakai dan fitur di penyedia hosting-nya.
- Di cPanel: arahkan document root ke folder `public`, import database dari file `.sql`,
  isi `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`), jalankan `php artisan storage:link`
  (atau buat symlink manual bila tidak ada SSH).
- Kamera scan QR butuh **HTTPS**.
- Ekspor database untuk pengumpulan: phpMyAdmin > Export (SQL) atau `mysqldump etally > etally.sql`.
- Push ke GitHub: `git init && git add . && git commit -m "UAS" && git remote add origin <url> && git push -u origin main`
  (jangan commit `.env`; sudah ada di `.gitignore` bawaan Laravel).

## 6. Skrip demo (Pertemuan 16)
1. Tema, tujuan, manfaat -> 2. Login (admin) + dashboard -> 3. Struktur DB & relasi (tunjukkan ERD)
-> 4. CRUD Kelas & Siswa (tambah/edit/hapus) -> 5. Input presensi + upload surat -> 6. Rekap + unduh PDF
-> 7. Cari/filter/pagination -> 8. Scan QR + kirim WA -> 9. Tunjukkan link hosting.
Pastikan semua anggota paham alur kode (route -> controller -> model -> view).
