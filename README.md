# My Duit Gwe

Aplikasi pencatat pengeluaran sederhana berbasis web untuk mahasiswa. Dibangun menggunakan **Laravel 11**, **Blade**, **Tailwind CSS (CDN)**, dan **MySQL/MariaDB**.

## Tugas Mata Kuliah Komputasi Awan

| | |
|---|---|
| **Nama** | Kadek Gandhi Wahyu Jaya Suastika |
| **NIM** | 1202230017 |
| **Kelas/Prodi** | IT 06-01 |
| **Mata Kuliah** | Komputasi Awan |
| **Universitas** | Telkom University |

## Fitur

- Catat pengeluaran harian dengan kategori
- Atur kategori custom (Makanan, Transportasi, Tugas, dll.)
- Lihat total pengeluaran per bulan
- Riwayat pengeluaran lengkap dengan pagination
- Dashboard interaktif dengan animasi

## Tech Stack

- **Backend**: Laravel 11 (PHP 8.4)
- **Frontend**: Blade + Tailwind CSS v3 (CDN, zero build step)
- **Database**: MySQL / MariaDB (SQLite untuk local development)
- **Fonts**: Fredoka (headings) + Nunito (body) via Google Fonts
- **Icons**: Heroicons SVG inline

## Persyaratan

- PHP 8.2+
- Composer 2.x
- MySQL 8.0+ / MariaDB 10.6+
- Web server (Nginx / Apache) atau `php artisan serve`

## Instalasi Lokal

```bash
# Clone repositori
git clone https://github.com/Gandeeee/myduitgwe-cloud.git
cd myduitgwe-cloud

# Install dependencies
composer install

# Copy .env dan atur database
cp .env.example .env
# Edit .env: atur DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Generate APP_KEY
php artisan key:generate

# Jalankan migrasi dan seeder
php artisan migrate --seed

# Jalankan development server
php artisan serve --port=8080
```

Akses di `http://localhost:8080`.

## Deploy ke Google Cloud Platform

1. Siapkan Cloud SQL (MySQL) dan App Engine / Compute Engine
2. Update `.env` dengan kredensial Cloud SQL
3. Set `APP_ENV=production`, `APP_DEBUG=false`
4. Upload project ke server
5. Jalankan `composer install --optimize-autoloader --no-dev`
6. Jalankan `php artisan migrate --seed`

## Keamanan

> **Catatan**: Aplikasi ini dibuat untuk tujuan pembelajaran dan tidak memiliki sistem autentikasi. Siapa pun yang mengakses URL dapat mengelola data pengeluaran. Jangan gunakan untuk data sensitif di production tanpa menambahkan sistem autentikasi.

## Lisensi

Hak cipta milik Kadek Gandhi Wahyu Jaya Suastika — Tugas Mata Kuliah Komputasi Awan, Telkom University 2026.
