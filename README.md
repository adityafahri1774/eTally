<div align="center">

# eTally

**Sistem Informasi Kehadiran Siswa** · *Student Attendance Information System*

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-%5E8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-7-646CFF?logo=vite&logoColor=white)

🇮🇩 [Bahasa Indonesia](#-bahasa-indonesia) · 🇬🇧 [English](#-english)

![Landing eTally](docs/screenshots/01-landing.png)

</div>

---

# 🇮🇩 Bahasa Indonesia

eTally adalah aplikasi web untuk mencatat dan memantau kehadiran siswa di sekolah. Guru dapat mengambil absen per kelas, sedangkan admin mengelola seluruh data master dan laporan. Antarmukanya bertema "map dokumen" yang hangat, dengan dashboard ringkas, rekap bulanan, dan notifikasi ke wali murid lewat WhatsApp.

## Daftar Isi

- [Showcase Tampilan](#showcase-tampilan)
- [Fitur Utama](#fitur-utama)
- [Hak Akses](#hak-akses)
- [Teknologi](#teknologi)
- [Cara Menggunakan Project Ini](#cara-menggunakan-project-ini)
- [Alur Penggunaan](#alur-penggunaan)
- [Kontributor](#kontributor)

## Showcase Tampilan

### Halaman Awal dan Login

| Pilih peran | Login |
| :---: | :---: |
| ![Pilih login Guru atau Admin](docs/screenshots/02-pilih-login.png) | ![Halaman login](docs/screenshots/03-login.png) |

### Dashboard

![Dashboard](docs/screenshots/04-dashboard.png)

### Data Master

| Data Siswa | Data Kelas |
| :---: | :---: |
| ![Data Siswa](docs/screenshots/05-data-siswa.png) | ![Data Kelas](docs/screenshots/06-data-kelas.png) |

![Data Guru](docs/screenshots/07-data-guru.png)

### Presensi dan Laporan

| Ambil Absen | Riwayat Absen |
| :---: | :---: |
| ![Input Presensi](docs/screenshots/08-input-presensi.png) | ![Riwayat Kehadiran](docs/screenshots/09-riwayat.png) |

| Rekap / Laporan | Konfirmasi Logout |
| :---: | :---: |
| ![Rekap dan Laporan](docs/screenshots/10-rekap.png) | ![Konfirmasi Logout](docs/screenshots/11-logout.png) |

## Fitur Utama

- **Login terpisah untuk Guru dan Admin** dengan opsi "Ingat saya" dan konfirmasi logout.
- **Dashboard kehadiran** berisi total siswa, total kelas, siswa hadir hari ini, dan persentase kehadiran keseluruhan. Dilengkapi donut chart status hari ini, grafik kehadiran 7 hari terakhir, serta grafik kehadiran per kelas bulan ini.
- **Peringatan otomatis** untuk siswa yang alpa 3 kali atau lebih dalam satu bulan, plus pengingat jika ada siswa yang belum dicatat kehadirannya hari ini.
- **Ambil absen per kelas dan tanggal** dengan status Hadir, Sakit, Izin, dan Alpa. Tersedia kolom keterangan, unggah bukti surat, dan tombol "Tandai semua Hadir".
- **Riwayat kehadiran** dengan pencarian nama/NIS serta filter kelas, status, dan rentang tanggal. Setiap catatan bisa diedit atau dihapus.
- **Rekap dan laporan bulanan** per kelas, lengkap dengan persentase kehadiran, penanda *Perlu perhatian* (alpa 3x atau lebih, atau kehadiran di bawah 75%), dan **unduh PDF**.
- **Kirim WA ke wali murid** dengan pesan yang sudah terisi otomatis, memakai tautan `wa.me` (tidak perlu API berbayar).
- **Manajemen data master** untuk siswa (termasuk foto dan nomor telepon wali), kelas (tahun ajaran, wali kelas, kuota), dan guru.

## Hak Akses

| Kemampuan | Guru | Admin |
| --- | :---: | :---: |
| Ambil dan edit absensi | ✅ (hanya kelas yang diampu) | ✅ |
| Lihat data kelas | ✅ (hanya kelas yang diampu) | ✅ |
| Lihat data siswa | ✅ (hanya kelas yang diampu) | ✅ |
| Lihat data guru lain | ✅ (hanya baca) | ✅ |
| Tambah, edit, hapus siswa | ❌ | ✅ |
| Tambah, edit, hapus kelas | ❌ | ✅ |
| Buat akun guru, edit, hapus | ❌ | ✅ |
| Ekspor rekap PDF | ✅ | ✅ |

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 12, PHP ^8.2 |
| Database | MySQL / MariaDB |
| Frontend | Blade, Tailwind CSS 4, Vite 7 |
| Grafik | Chart.js 4 (dimuat lewat CDN, butuh koneksi internet) |
| PDF | [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) |
| Notifikasi | Tautan WhatsApp (`wa.me`) |

## Cara Menggunakan Project

### Prasyarat

- PHP 8.2 atau lebih baru (dengan ekstensi umum Laravel seperti `mbstring`, `pdo_mysql`, `gd`, `fileinfo`)
- [Composer](https://getcomposer.org/)
- Node.js dan npm
- MySQL atau MariaDB

### Instalasi

1. **Clone repository**

   ```bash
   git clone https://github.com/adityafahri1774/eTally.git
   cd eTally
   ```

2. **Pasang dependensi**

   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Buat database** di MySQL/MariaDB, misalnya bernama `etally`:

   ```sql
   CREATE DATABASE etally CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Atur koneksi database** di file `.env`. Bawaan `.env.example` memakai SQLite, jadi ubah menjadi:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=etally
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan migrasi dan seeder** (membuat tabel, akun demo, dan data contoh):

   ```bash
   php artisan migrate --seed
   ```

7. **Hubungkan folder storage** agar foto siswa dan bukti surat bisa tampil:

   ```bash
   php artisan storage:link
   ```

8. **Build aset frontend**

   ```bash
   npm run build
   ```

   Untuk pengembangan, gunakan `npm run dev` di terminal terpisah.

9. **Jalankan aplikasi**

   ```bash
   php artisan serve
   ```

   Buka <http://127.0.0.1:8000> di browser.

### Akun Demo

Seeder membuat akun berikut. Semuanya memakai password `password`.

| Peran | Email | Password |
| --- | --- | --- |
| Admin | `admin@sekolah.test` | `password` |
| Guru | `guru1@sekolah.test` | `password` |
| Guru | `guru2@sekolah.test` | `password` |

> ⚠️ **Penting:** ganti semua password demo sebelum aplikasi dipakai di server sungguhan.

## Alur Penggunaan

**Sebagai Admin**

1. Login lewat pilihan **Login untuk Admin**.
2. Isi **Data Guru**, **Data Kelas** (tentukan wali kelas, tahun ajaran, dan kuota), lalu **Data Siswa**.
3. Pantau kondisi sekolah dari **Dashboard**.
4. Koreksi catatan lewat **Riwayat Absen** bila diperlukan.
5. Buka **Rekap / Laporan**, pilih kelas dan bulan, lalu unduh PDF.

**Sebagai Guru**

1. Login lewat pilihan **Login untuk Guru**.
2. Buka **Ambil Absen**, pilih kelas dan tanggal, lalu klik **Tampilkan Siswa**.
3. Pilih status tiap siswa (atau klik **Tandai semua Hadir** lalu ubah yang tidak hadir). Tambahkan keterangan atau unggah bukti surat bila perlu.
4. Klik **Simpan Presensi**.
5. Di **Rekap / Laporan**, siswa bertanda *Perlu perhatian* bisa langsung dihubungi walinya lewat tombol **Kirim WA**.

## Kontributor

Project ini dikerjakan bersama. Seluruh kode dikembangkan secara kolaboratif dan baru di-commit ke repository setelah project selesai.

| Kontributor | Peran |
| --- | --- |
| [@adityafahri1774](https://github.com/adityafahri1774) | Backend, Frontend, UI Design, Testing |
| [@aurynlarissa58](https://github.com/aurynlarissa58) | Backend, Frontend, Testing |

---

# 🇬🇧 English

eTally is a web application for recording and monitoring student attendance at school. Teachers take attendance per class, while admins manage all master data and reports. The interface uses a warm "document folder" theme, with a compact dashboard, monthly recaps, and WhatsApp notifications to guardians.

## Table of Contents

- [Screenshots](#screenshots)
- [Key Features](#key-features)
- [Roles and Permissions](#roles-and-permissions)
- [Tech Stack](#tech-stack)
- [Getting Started](#getting-started)
- [Usage](#usage)
- [Contributors](#contributors)

## Screenshots

The images are shown in the [Indonesian section](#showcase-tampilan) above. The files live in `docs/screenshots/`:

| File | Screen |
| --- | --- |
| `01-landing.png` | Landing page |
| `02-pilih-login.png` | Choose Teacher or Admin login |
| `03-login.png` | Login page |
| `04-dashboard.png` | Dashboard |
| `05-data-siswa.png` | Students |
| `06-data-kelas.png` | Classes |
| `07-data-guru.png` | Teachers |
| `08-input-presensi.png` | Take attendance |
| `09-riwayat.png` | Attendance history |
| `10-rekap.png` | Monthly recap and report |
| `11-logout.png` | Logout confirmation |

## Key Features

- **Separate login for Teachers and Admins**, with "Remember me" and a logout confirmation.
- **Attendance dashboard** with total students, total classes, students present today, and overall attendance rate. It includes a donut chart of today's status, a 7-day attendance trend, and attendance per class for the current month.
- **Automatic alerts** for students absent (Alpa) 3 or more times in a month, plus a reminder when some students have not been recorded today.
- **Take attendance by class and date** with Present, Sick, Excused, and Absent statuses. Supports notes, proof-of-absence uploads, and a "Mark all Present" shortcut.
- **Attendance history** with name/ID search and filters for class, status, and date range. Every record can be edited or deleted.
- **Monthly recap and report** per class with attendance percentages, a *Needs attention* flag (3+ absences, or attendance below 75%), and **PDF export**.
- **Send WhatsApp messages to guardians** with a pre-filled text, using a `wa.me` link (no paid API required).
- **Master data management** for students (with photo and guardian phone number), classes (academic year, homeroom teacher, quota), and teachers.

## Roles and Permissions

| Capability | Teacher | Admin |
| --- | :---: | :---: |
| Take and edit attendance | ✅ (own classes only) | ✅ |
| View classes | ✅ (own classes only) | ✅ |
| View students | ✅ (own classes only) | ✅ |
| View other teachers | ✅ (read-only) | ✅ |
| Add, edit, delete students | ❌ | ✅ |
| Add, edit, delete classes | ❌ | ✅ |
| Create, edit, delete teacher accounts | ❌ | ✅ |
| Export PDF recap | ✅ | ✅ |

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 12, PHP ^8.2 |
| Database | MySQL / MariaDB |
| Frontend | Blade, Tailwind CSS 4, Vite 7 |
| Charts | Chart.js 4 (loaded via CDN, requires internet access) |
| PDF | [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) |
| Notifications | WhatsApp link (`wa.me`) |

## Getting Started

### Requirements

- PHP 8.2 or newer (with the usual Laravel extensions such as `mbstring`, `pdo_mysql`, `gd`, `fileinfo`)
- [Composer](https://getcomposer.org/)
- Node.js and npm
- MySQL or MariaDB

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/adityafahri1774/eTally.git
cd eTally

# 2. Install dependencies
composer install
npm install

# 3. Prepare the environment file
cp .env.example .env
php artisan key:generate
```

4. Create a MySQL/MariaDB database, for example `etally`:

   ```sql
   CREATE DATABASE etally CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. Configure the database in `.env`. The default `.env.example` uses SQLite, so change it to:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=etally
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Run the remaining setup:

   ```bash
   # Create tables, demo accounts, and sample data
   php artisan migrate --seed

   # Expose uploaded photos and proof documents
   php artisan storage:link

   # Build frontend assets (use `npm run dev` during development)
   npm run build

   # Start the app
   php artisan serve
   ```

Then open <http://127.0.0.1:8000>.

### Demo Accounts

The seeder creates these accounts. All use the password `password`.

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@sekolah.test` | `password` |
| Teacher | `guru1@sekolah.test` | `password` |
| Teacher | `guru2@sekolah.test` | `password` |

> ⚠️ **Important:** change every demo password before deploying to a real server.

## Usage

**As an Admin**

1. Log in via **Login untuk Admin**.
2. Fill in **Teachers**, **Classes** (homeroom teacher, academic year, quota), then **Students**.
3. Monitor the school from the **Dashboard**.
4. Correct records in **Attendance History** when needed.
5. Open **Recap / Report**, choose a class and month, then download the PDF.

**As a Teacher**

1. Log in via **Login untuk Guru**.
2. Open **Take Attendance** (*Ambil Absen*), choose a class and date, then click **Tampilkan Siswa**.
3. Set each student's status (or click **Mark all Present** and change the exceptions). Add notes or upload proof if needed.
4. Click **Simpan Presensi**.
5. In **Recap / Report**, students flagged *Needs attention* can be reached through their guardian with the **Kirim WA** button.

## Contributors

This project was built together. All of the code was developed collaboratively and committed to the repository once the project was finished.

| Contributor | Role |
| --- | --- |
| [@adityafahri1774](https://github.com/adityafahri1774) | Backend, Frontend, UI Design, Testing |
| [@aurynlarissa58](https://github.com/aurynlarissa58) | Backend, Frontend, Testing |
