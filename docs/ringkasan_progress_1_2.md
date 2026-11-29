# Ringkasan Progress 1 & 2 — DriveEase

**Nama Aplikasi:** DriveEase — Sistem Informasi Rental Kendaraan Mobil Berbasis Web dengan Pengelolaan RBAC Dinamis  
**Tahap Saat Ini:** Selesai Progress 1 (Perancangan & Wireframe) dan Progress 2 (Fondasi, Database 7 Tabel, Autentikasi & RBAC Dinamis)  
**Tech Stack:** Laravel 11 (PHP 8.2+), MySQL / MariaDB (`db_rental_mobil`), Laravel Blade, Tailwind CSS, Alpine.js  

---

## 1. Ringkasan Eksekutif (Executive Summary)

**DriveEase** adalah aplikasi web manajemen penyewaan kendaraan mobil yang dirancang untuk mendigitalisasi proses bisnis rental secara menyeluruh—mulai dari katalog armada, pemesanan dan unggah bukti pembayaran, verifikasi transaksi, hingga pengembalian kendaraan beserta perhitungan denda keterlambatan otomatis. Konsep utama yang membedakan aplikasi ini adalah penerapan **Role-Based Access Control (RBAC) Dinamis berbasis database** melalui tiga tabel khusus (`roles`, `permissions`, dan `role_permissions`), sehingga hak akses setiap peran tidak ditulis secara statis (*hardcode*) di dalam kode program, melainkan dapat ditambah, diubah, atau dicabut sewaktu-waktu melalui antarmuka web dan langsung berlaku pada proteksi *middleware route* maupun tampilan menu navigasi.

Aplikasi ini melibatkan tiga aktor utama dengan pembagian wewenang yang jelas. **Super Admin** berperan sebagai pengelola tertinggi yang memiliki akses penuh terhadap seluruh modul, termasuk manajemen akun pengguna dan pengaturan matriks hak akses RBAC. **Staff Rental** berperan sebagai operator harian yang mengelola kategori mobil, data armada, serta memverifikasi pembayaran dan memproses serah terima hingga pengembalian kendaraan. Sementara itu, **Customer** merupakan penyewa yang dapat mendaftar secara mandiri, menelusuri katalog kendaraan tersedia, melakukan pemesanan sewa, mengunggah bukti pembayaran, serta memantau riwayat transaksi pribadinya.

Secara fungsional, DriveEase mencakup empat modul CRUD inti—yaitu **Kategori Mobil**, **Armada Mobil**, **Transaksi Penyewaan & Pengembalian**, serta **Pengguna & Manajemen RBAC**—yang didukung oleh arsitektur MVC Laravel 11 yang ringan, sinkron, dan kompatibel dengan *shared hosting* (cPanel). Hingga penyelesaian **Progress 1 dan Progress 2**, seluruh rancangan sistem, 4 wireframe *low-fidelity* monokrom, skema 7 tabel relasional beserta *seeder* data awal, sistem autentikasi berbasis sesi, *middleware* otorisasi kustom dengan halaman **403 Forbidden** informatif, sidebar dinamis, serta **Modul Manajemen RBAC (`/rbac`) secara penuh** telah berhasil dibangun dan diverifikasi berjalan tanpa kesalahan, siap dilanjutkan ke implementasi CRUD operasional pada Progress 3 dan 4.

---

## 2. Ringkasan Capaian Progress 1 (Perancangan & Desain Wireframe)

Pada tahap perancangan, fokus utama adalah memastikan arsitektur data, hak akses, dan tata letak antarmuka terdefinisi dengan rapi sebelum penulisan kode backend:

- **Skema 7 Tabel Relasional:** `roles`, `permissions`, `role_permissions`, `users`, `car_categories`, `cars`, dan `rentals` dengan aturan integritas referensial (`CASCADE`, `RESTRICT`, dan `SET NULL`).
- **Matriks RBAC Dinamis (3 Role × 11 Permission):**
  - *Kategori:* `categories.manage`
  - *Armada:* `cars.read`, `cars.create`, `cars.update`, `cars.delete` *(nonaktif default untuk Staff Rental sebagai skenario demo RBAC)*
  - *Transaksi:* `rentals.create`, `rentals.read_own`, `rentals.manage_all`, `rentals.delete`
  - *Pengguna & RBAC:* `users.manage`, `rbac.manage`
- **4 Wireframe Low-Fidelity Hitam-Putih (1280px Desktop)** di folder `docs/wireframes/`:
  1. `01_login_register.html` — Halaman Login & Registrasi Customer.
  2. `02_katalog_booking.html` — Katalog Mobil Customer (filter kategori, grid 3 kartu mobil, panel/modal Form Booking & estimasi biaya).
  3. `03_dashboard_armada.html` — Dashboard & CRUD Armada Mobil (sidebar RBAC dinamis, 4 kartu statistik, pencarian, tabel armada).
  4. `04_manajemen_rbac.html` — Manajemen RBAC Super Admin (pemilihan role, matriks 11 permission per modul, proteksi *lockout*).

---

## 3. Ringkasan Capaian Progress 2 (Fondasi, Database, Auth & RBAC Dinamis)

Pada tahap implementasi fondasi, seluruh komponen inti autentikasi dan kontrol akses dinamis telah dibangun di atas **Laravel 11**:

1. **Setup Proyek & Konfigurasi Hosting-Friendly:**
   - Database MySQL `db_rental_mobil` dikonfigurasi dengan collation `utf8mb4_unicode_ci` agar kompatibel dengan XAMPP MariaDB maupun cPanel phpMyAdmin.
   - Menggunakan `SESSION_DRIVER=file`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync` (tanpa Redis/queue worker), serta folder upload lokal `public/uploads/cars` dan `public/uploads/payments`.
2. **Database 7 Tabel, Models & Seeder:**
   - Seluruh 7 migrasi dan 6 Eloquent Model (`Role`, `Permission`, `User`, `CarCategory`, `Car`, `Rental`) beserta relasinya telah dibuat dan dijalankan dengan `php artisan migrate:fresh --seed`.
   - Model `User` dilengkapi helper `hasPermission(string $slug)` dan `hasAnyPermission(array $slugs)` dengan *per-request caching* agar pengecekan izin di sidebar/route efisien.
   - `DatabaseSeeder` mengisi 3 role, 11 permission, matriks default `role_permissions`, 3 akun demo (`admin@rentalmobil.test`, `staff@rentalmobil.test`, `customer@rentalmobil.test` dengan password `password`), serta 3 kategori dan 3 unit mobil awal.
3. **Sistem Autentikasi & Layout Dinamis:**
   - Fitur Login, Register publik khusus Customer (otomatis menetapkan role `Customer`), dan Logout dengan hashing `bcrypt`.
   - Redirect otomatis pasca-login: `Super Admin` & `Staff Rental` ke `/dashboard`, sedangkan `Customer` ke `/catalog`.
   - Layout utama (`layouts/app.blade.php`) merender menu sidebar secara dinamis menggunakan Blade directive `@permission('slug')` dan `@anypermission([...])`.
4. **Proteksi RBAC & Modul Manajemen RBAC (`/rbac`):**
   - Middleware `CheckPermission` (alias `permission`) melindungi seluruh route sensitif dan mengembalikan halaman kustom `403.blade.php` yang menampilkan slug permission yang dibutuhkan serta role aktif pengguna.
   - Modul `/rbac` menyediakan **CRUD Role** dan halaman **Atur Hak Akses Role** (checkbox 11 permission dikelompokkan per modul, disinkronkan via `$role->permissions()->sync(...)`).
   - **Lockout Protection:** Role `Super Admin` tidak dapat dihapus/diubah namanya, role yang masih dipakai pengguna ditolak penghapusannya, dan izin `rbac.manage` pada `Super Admin` dikunci agar tidak dapat dicabut.
   - Menu modul Progress 3 & 4 (`Kategori`, `Armada`, `Pengguna`, `Katalog`, `Transaksi`) sudah tersedia sebagai halaman *placeholder* berproteksi middleware sehingga seluruh skenario RBAC dapat langsung didemonstrasikan.
5. **Verifikasi Otomatis:**
   - Pengujian otomatis (`tests/Feature/RbacProgress2Test.php`) lulus 5/5 skenario (38 assertions), mencakup validasi data seeder, proteksi 403 untuk Staff & Customer, *lockout protection* Super Admin, efek instan sinkronisasi permission dinamis (`cars.delete`), dan registrasi Customer.

---

## 4. Antisipasi Pertanyaan Dosen (Poin Kunci Presentasi)

- **Apa keunggulan RBAC dinamis dibanding pengecekan `if ($user->role == 'admin')`?**  
  Pada pengecekan *hardcode*, menambah role baru (misal *Supervisor* atau *Auditor*) atau mengubah wewenang *Staff* mengharuskan programmer mengubah kode dan deploy ulang. Dengan RBAC dinamis berbasis 3 tabel (`roles`, `permissions`, `role_permissions`), Super Admin cukup mencentang/menghapus centang izin di halaman `/rbac` dan perubahan langsung aktif di seluruh *middleware* dan tampilan menu tanpa menyentuh kode.
- **Bagaimana cara kerja proteksi jika pengguna mengetik URL langsung di browser?**  
  Meskipun tombol/menu sudah disembunyikan di tampilan Blade menggunakan `@permission`, setiap route tetap diproteksi di sisi server oleh middleware `permission:<slug>`. Jika pengguna menembak URL langsung (misal Staff/Customer mengakses `/rbac`), server langsung memblokir dengan status HTTP **403 Forbidden** dan menampilkan izin apa yang tidak dimiliki.
- **Bagaimana cara mencegah Super Admin tidak sengaja mengunci dirinya sendiri?**  
  Sistem menerapkan *lockout protection* pada dua lapis (UI dan Controller): role `Super Admin` tidak bisa dihapus, dan pada saat sinkronisasi permission, izin `rbac.manage` milik `Super Admin` selalu dipertahankan secara otomatis di sisi backend.
- **Mengapa pada relasi database digunakan kombinasi `RESTRICT`, `CASCADE`, dan `SET NULL`?**  
  - `RESTRICT` dipakai pada `users.role_id`, `cars.category_id`, dan `rentals.car_id` agar data master (role, kategori, atau mobil) tidak bisa terhapus jika masih dipakai data lain demi menjaga integritas riwayat.
  - `CASCADE` dipakai pada `role_permissions` agar relasi pivot otomatis bersih saat role dihapus.
  - `SET NULL` dipakai pada `rentals.verified_by` agar riwayat transaksi tetap utuh meskipun akun staff verifikator dihapus di kemudian hari.
- **Bagaimana cara mendemonstrasikan RBAC dinamis secara langsung saat presentasi?**  
  Login sebagai `Staff Rental` (`staff@rentalmobil.test`) → buka `/cars/test-delete` → sistem menolak dengan **403 Forbidden (`cars.delete`)**. Lalu login sebagai `Super Admin` (`admin@rentalmobil.test`) → buka `/rbac` → pilih `Staff Rental` → centang `cars.delete` → klik **Simpan Hak Akses**. Login kembali sebagai `Staff Rental` → tombol uji hapus muncul di halaman `/cars` dan akses ke `/cars/test-delete` langsung diizinkan.
