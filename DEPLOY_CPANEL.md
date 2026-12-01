# Panduan Deployment DriveEase ke Shared Hosting (cPanel / Subdomain)

Aplikasi **DriveEase (Laravel 11)** telah dirancang khusus agar ringan dan 100% kompatibel dengan *shared hosting* cPanel tanpa memerlukan Redis, *queue worker*, *websocket*, Node.js build di server, ataupun `php artisan storage:link`.

---

## 1. Persyaratan Hosting

- **PHP:** Minimal **PHP 8.2** (atur di menu **Select PHP Version** / **MultiPHP Manager** cPanel).
- **Ekstensi PHP Aktif:** `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `ctype`, `xml`, `bcmath`, `json`.
- **Database:** MySQL / MariaDB (menggunakan collation universal `utf8mb4_unicode_ci`).

---

## 2. Langkah 1 — Buat Database & Import File SQL

1. Login ke **cPanel** → buka **MySQL® Database Wizard**.
2. Buat database baru (contoh: `cpaneluser_rental_mobil`), buat user database + password kuat, lalu centang **ALL PRIVILEGES** → simpan.
3. Buka **phpMyAdmin** dari cPanel → pilih database yang baru dibuat → klik tab **Import**.
4. Pilih file SQL bersih:
   `UAS_07TPLP002_231011402053_FAHRI-HARDIANSYAH.sql`
5. Klik **Go / Import** dan pastikan seluruh 7 tabel (`roles`, `permissions`, `role_permissions`, `users`, `car_categories`, `cars`, `rentals`) beserta data awal berhasil masuk tanpa error.

---

## 3. Langkah 2 — Upload Proyek ke Subdomain cPanel

> **Penting:** Pastikan folder **`vendor/` ikut di-upload** (karena sebagian shared hosting tidak menyediakan SSH/Composer), sedangkan folder **`.git/`**, **`node_modules/`**, dan file **`.env` lokal** **tidak** perlu ikut di-upload.

Tersedia dua metode struktur folder di cPanel — pilih salah satu sesuai kebijakan hosting Anda:

### Metode A (Paling Mudah & Direkomendasikan): Upload Utuh ke Folder Subdomain

1. Buat subdomain di menu **Domains** cPanel (contoh: `driveease.domainanda.com`).
2. Upload file ZIP proyek ke folder subdomain tersebut (misal `/home/cpaneluser/driveease.domainanda.com/`) lalu klik **Extract**.
3. **Jika cPanel mengizinkan mengubah Document Root subdomain:**
   - Ubah Document Root subdomain di menu **Domains** menjadi:
     `/home/cpaneluser/driveease.domainanda.com/public`
   - Selesai! Tidak perlu mengubah `index.php` maupun membuat `.htaccess` tambahan.
4. **Jika Document Root TIDAK bisa diarahkan ke `/public`:**
   - Buat file baru bernama `.htaccess` tepat di folder root subdomain (`/home/cpaneluser/driveease.domainanda.com/.htaccess`) dengan isi berikut agar seluruh request otomatis diteruskan ke `/public` sekaligus memblokir akses langsung ke `.env`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On

    # Blokir akses langsung ke file sensitif di root
    RewriteRule ^(\.env|composer\.json|composer\.lock|artisan|phpunit\.xml) - [F,L,NC]

    # Arahkan seluruh permintaan ke folder public/
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

---

### Metode B (Alternatif Terpisah): Core di Luar Root & Isi `public/` di `public_html` / Subdomain

Gunakan metode ini jika Anda ingin meletakkan kode inti Laravel di luar direktori web publik:

1. Upload seluruh isi proyek **kecuali isi folder `public/`** ke `/home/cpaneluser/driveease_core/`.
2. Pindahkan **seluruh isi folder `public/`** (termasuk `.htaccess`, `index.php`, `images/`, `uploads/`) ke folder web subdomain (misal `/home/cpaneluser/public_html/driveease/`).
3. Edit file `index.php` di folder web subdomain tersebut menjadi seperti berikut (perhatikan pemanggilan `usePublicPath(__DIR__)` agar `public/uploads/cars` & `public/uploads/payments` tetap mengarah ke folder web publik):

```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../../driveease_core/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../../driveease_core/vendor/autoload.php';

$app = require_once __DIR__.'/../../driveease_core/bootstrap/app.php';
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
```

*(Sesuaikan jumlah `../` pada path dengan kedalaman folder subdomain Anda terhadap `/home/cpaneluser/driveease_core/`).*

---

## 4. Langkah 3 — Konfigurasi File `.env` Production

Salin `.env.example` menjadi `.env` di folder root aplikasi (sejajar dengan `artisan`), lalu sesuaikan nilai berikut:

```env
APP_NAME="DriveEase"
APP_ENV=production
APP_KEY=base64:ISI_DENGAN_HASIL_PHP_ARTISAN_KEY_GENERATE_SHOW
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://driveease.domainanda.com

APP_LOCALE=id
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cpaneluser_rental_mobil
DB_USERNAME=cpaneluser_dbuser
DB_PASSWORD=PASSWORD_DATABASE_CPANEL_ANDA
DB_COLLATION=utf8mb4_unicode_ci

SESSION_DRIVER=file
SESSION_LIFETIME=120
QUEUE_CONNECTION=sync
CACHE_STORE=file
```

> **Catatan Keamanan:**
> - Pastikan `APP_DEBUG=false` dan `APP_ENV=production` di server live agar stack trace kode tidak pernah terekspos ke publik.
> - Sebaiknya ganti `APP_KEY` baru jika memiliki akses terminal cPanel (`php artisan key:generate --show`).

---

## 5. Langkah 4 — Cek Permission Folder & Upload Gambar

Pastikan hak akses folder berikut minimal **`0755`** (atau **`0775`** jika hosting membutuhkannya) melalui **File Manager → Change Permissions**:

- `storage/` (beserta subfolder `storage/framework/cache`, `storage/framework/sessions`, `storage/framework/views`, `storage/logs`)
- `bootstrap/cache/`
- `public/uploads/cars/`
- `public/uploads/payments/`

**Verifikasi Path Gambar:**
Seluruh foto armada (`public/uploads/cars`), bukti pembayaran (`public/uploads/payments`), dan aset logo (`public/images`) dipanggil menggunakan helper `asset(...)` tanpa ketergantungan pada symlink `storage:link`, sehingga langsung tampil normal baik di lokal maupun di subdomain cPanel.

---

## 6. Akun Demo Pengujian (Seeder / SQL Default)

Karena kartu akun demo telah dihapus dari halaman Login publik demi keamanan *production*, gunakan tabel kredensial berikut saat pengujian oleh dosen/penguji (seluruh password default: **`password`**):

| Role | Nama Akun | Email | Password | Akses Utama |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin** | Admin Utama | `admin@rentalmobil.test` | `password` | Akses penuh 11/11 izin, Manajemen Pengguna & RBAC |
| **Staff Rental** | Budi Staff | `staff@rentalmobil.test` | `password` | Dashboard, Kategori, Armada (tanpa `cars.delete`), Transaksi Sewa |
| **Customer** | Andi Customer | `customer@rentalmobil.test` | `password` | Katalog Mobil, Booking Sewa, Upload Bukti Bayar & Riwayat Pribadi |

---

## 7. Troubleshooting Cepat cPanel

- **Muncul HTTP Error 500:**
  1. Cek versi PHP di **MultiPHP Manager** — pastikan sudah **PHP 8.2 atau 8.3**.
  2. Hapus file cache lokal (jika sempat terbawa) di `bootstrap/cache/config.php` dan `bootstrap/cache/routes-v7.php`.
  3. Periksa log detail di `storage/logs/laravel.log`.
- **Error `Unknown collation: utf8mb4_0900_ai_ci`:** Pastikan `DB_COLLATION=utf8mb4_unicode_ci` terisi di `.env` (file `.sql` kita juga sudah bersih menggunakan `utf8mb4_unicode_ci`).
- **Session login tidak tersimpan / CSRF 419:** Pastikan folder `storage/framework/sessions/` writable (`0755`/`0775`) dan `APP_URL` sesuai protokol (`https://` jika memakai SSL).
