# Product Requirements Document (PRD)

## Sistem Informasi Rental Kendaraan Mobil Berbasis Web dengan Pengelolaan RBAC Dinamis

### 1. Ringkasan Proyek & Tujuan

- **Nama Aplikasi:** DriveEase — Sistem Rental Kendaraan Mobil
- **Tujuan:** Membangun aplikasi web manajemen penyewaan mobil yang mencakup katalog armada, transaksi penyewaan hingga pengembalian + denda otomatis, serta pengelolaan hak akses dinamis berbasis **Role-Based Access Control (RBAC)** dari database (bukan _hardcode_).
- **Standar Kelulusan Proyek (Wajib Terpenuhi):**
  1. Minimal 3 fitur CRUD lengkap (Target aplikasi ini: **4 modul CRUD utama** — Kategori Mobil, Armada Mobil, Transaksi Penyewaan, Pengguna & RBAC).
  2. Minimal 3 Role (**Super Admin**, **Staff Rental**, **Customer**).
  3. Pengelolaan **RBAC Dinamis** (tambah/edit role dan centang/hapus centang _permission_ langsung lewat antarmuka web, langsung berlaku via _middleware_ dan tampilan menu).
  4. Siap dideploy ke _shared hosting_ (cPanel / subdomain) dan memiliki ekspor file `.sql` yang bersih.
  5. Dikembangkan **bertahap per progress** (Agent dilarang melompat mengerjakan fitur di luar fase yang diminta).

---

### 2. Tech Stack & Arsitektur

- **Backend:** Laravel 11 (PHP 8.2+), arsitektur MVC standar.
- **Database:** MySQL / MariaDB (kompatibel dengan XAMPP lokal & cPanel phpMyAdmin).
- **Frontend:** Laravel Blade + Tailwind CSS (via CDN atau Vite _pre-built_ agar ringan di _shared hosting_) + Alpine.js ringan untuk interaksi modal/dropdown.
- **Autentikasi:** Session-based Auth standar Laravel (`bcrypt` hashing), tanpa dependensi berat.
- **Penyimpanan File:** Lokal `storage/app/public` (atau langsung `public/uploads` agar 100% aman di _shared hosting_ tanpa kendala `storage:link`). **Gunakan `public/uploads/cars` dan `public/uploads/payments`**.
- **Aturan Hosting:** Tidak menggunakan _queue worker_, Redis, atau _websocket_. Semua proses sinkron.

---

### 3. Spesifikasi Role & Matriks RBAC Dinamis

Sistem menggunakan 3 tabel khusus RBAC (`roles`, `permissions`, `role_permissions`). Setiap route sensitif WAJIB melewati middleware `permission:<slug>` dan setiap tombol/menu di Blade WAJIB mengecek helper `@canPermission('slug')` atau `$user->hasPermission('slug')`.

| No  | Permission Slug      | Modul     | Deskripsi Aksi                              | Super Admin | Staff Rental | Customer |
| :-: | :------------------- | :-------- | :------------------------------------------ | :---------: | :----------: | :------: |
|  1  | `categories.manage`  | Kategori  | CRUD kategori mobil                         |     ✅      |      ✅      |    ❌    |
|  2  | `cars.read`          | Armada    | Lihat katalog & detail mobil                |     ✅      |      ✅      |    ✅    |
|  3  | `cars.create`        | Armada    | Tambah unit mobil baru                      |     ✅      |      ✅      |    ❌    |
|  4  | `cars.update`        | Armada    | Edit detail, tarif, status mobil            |     ✅      |      ✅      |    ❌    |
|  5  | `cars.delete`        | Armada    | Hapus unit mobil                            |     ✅      |     ❌\*     |    ❌    |
|  6  | `rentals.create`     | Transaksi | Buat pesanan sewa & upload bukti bayar      |     ✅      |      ✅      |    ✅    |
|  7  | `rentals.read_own`   | Transaksi | Lihat riwayat sewa pribadi                  |     ✅      |      ✅      |    ✅    |
|  8  | `rentals.manage_all` | Transaksi | Lihat semua sewa, verifikasi & pengembalian |     ✅      |      ✅      |    ❌    |
|  9  | `rentals.delete`     | Transaksi | Hapus data transaksi                        |     ✅      |      ❌      |    ❌    |
| 10  | `users.manage`       | Pengguna  | CRUD akun pengguna & penetapan role         |     ✅      |      ❌      |    ❌    |
| 11  | `rbac.manage`        | RBAC      | Kelola Role & centang Permission dinamis    |     ✅      |      ❌      |    ❌    |

> _Catatan Demo RBAC:_ `cars.delete` sengaja dinonaktifkan untuk `Staff Rental` secara default agar mudah didemonstrasikan pengaktifan/pencabutannya dari halaman Manajemen RBAC.

**Akun Demo Wajib (Seeder):**
| Role | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| Super Admin | Admin Utama | `admin@rentalmobil.test` | `password` |
| Staff Rental | Budi Staff | `staff@rentalmobil.test` | `password` |
| Customer | Andi Customer | `customer@rentalmobil.test` | `password` |

---

### 4. Skema Database (7 Tabel Relasional)

1. **`roles`**: `id` (PK), `name` (VARCHAR 50, UNIQUE), `description` (VARCHAR 255, NULL), `timestamps`
2. **`permissions`**: `id` (PK), `slug` (VARCHAR 100, UNIQUE), `module` (VARCHAR 50), `description` (VARCHAR 255, NULL)
3. **`role_permissions`**: `role_id` (PK, FK -> `roles.id` CASCADE), `permission_id` (PK, FK -> `permissions.id` CASCADE)
4. **`users`**: `id` (PK), `role_id` (FK -> `roles.id` RESTRICT), `name` (VARCHAR 100), `email` (VARCHAR 100, UNIQUE), `password` (VARCHAR 255), `phone` (VARCHAR 20, NULL), `address` (TEXT, NULL), `timestamps`
5. **`car_categories`**: `id` (PK), `name` (VARCHAR 50, UNIQUE), `description` (VARCHAR 255, NULL), `timestamps`
6. **`cars`**: `id` (PK), `category_id` (FK -> `car_categories.id` RESTRICT), `brand` (VARCHAR 50), `model` (VARCHAR 100), `plate_number` (VARCHAR 20, UNIQUE), `year` (YEAR), `transmission` (ENUM: `Manual`, `Automatic`), `seats` (TINYINT), `price_per_day` (DECIMAL 12,2), `status` (ENUM: `available`, `rented`, `maintenance`), `image_path` (VARCHAR 255, NULL), `timestamps`
7. **`rentals`**: `id` (PK), `booking_code` (VARCHAR 30, UNIQUE, format `RNT-YYYYMMDD-XXXX`), `user_id` (FK -> `users.id` CASCADE), `car_id` (FK -> `cars.id` RESTRICT), `verified_by` (FK -> `users.id` SET NULL, NULLABLE), `start_date` (DATE), `end_date` (DATE), `actual_return_date` (DATE, NULL), `total_days` (INT), `total_price` (DECIMAL 12,2), `late_fee` (DECIMAL 12,2, DEFAULT 0), `payment_proof` (VARCHAR 255, NULL), `status` (ENUM: `pending`, `confirmed`, `ongoing`, `returned`, `cancelled`), `notes` (TEXT, NULL), `timestamps`

---

### 5. Kebutuhan Fungsional & Aturan Bisnis

#### Modul A: Autentikasi & Layout

- Login (email & password), Register (otomatis menetapkan role `Customer`), Logout.
- Setelah login: `Super Admin` & `Staff Rental` diarahkan ke `/dashboard`; `Customer` diarahkan ke `/catalog`.
- Sidebar/Navbar merender menu secara dinamis berdasarkan `permission` milik role yang sedang login.
- Jika pengguna mencoba mengakses URL tanpa izin, sistem mengembalikan halaman custom **403 Forbidden** yang informatif (menampilkan slug permission yang dibutuhkan).

#### Modul B: Manajemen RBAC (`rbac.manage`)

- CRUD Role (tambah role baru, ubah nama/deskripsi, hapus role jika tidak sedang dipakai user).
- Matriks Permission: pilih sebuah Role → tampilkan seluruh _permission_ dikelompokkan berdasarkan `module` dalam bentuk _checkbox_ → simpan sinkronisasi ke tabel `role_permissions` (`sync()`).
- Proteksi: Role `Super Admin` tidak boleh dihapus dan izin `rbac.manage` milik `Super Admin` tidak boleh dicabut agar tidak terkunci (_lockout protection_).

#### Modul C: CRUD Kategori Mobil (`categories.manage`)

- Daftar kategori + jumlah unit mobil per kategori, Tambah, Edit, Hapus.
- Proteksi: Tolak penghapusan kategori jika masih memiliki unit mobil terkait (tampilkan pesan _flash error_).

#### Modul D: CRUD Armada Mobil (`cars.read`, `cars.create`, `cars.update`, `cars.delete`)

- Daftar armada dengan pencarian (merek/model/plat nomor) dan filter kategori & status.
- Form Tambah/Edit dengan validasi plat nomor unik dan upload gambar (JPG/PNG/WEBP maks 2MB ke `public/uploads/cars`).
- Hapus armada menghapus gambar lama dan menolak hapus jika mobil masih memiliki riwayat transaksi aktif.

#### Modul E: CRUD Pengguna (`users.manage`)

- Daftar pengguna beserta badge Role, Tambah user baru + pilih Role, Edit user (password opsional saat edit), Hapus user (tidak boleh menghapus akun sendiri yang sedang login).

#### Modul F: Katalog Customer & CRUD Transaksi Penyewaan (`rentals.*`)

- **Booking (`rentals.create`):** Customer memilih mobil berstatus `available`, mengisi `start_date` (>= hari ini) dan `end_date` (>= `start_date`).
  - Rumus hari sewa: `total_days = selisih_hari(start_date, end_date) + 1` (minimal 1 hari).
  - Rumus total harga: `total_price = total_days * car.price_per_day`.
  - Status awal transaksi: `pending`. Customer dapat mengunggah bukti bayar (`public/uploads/payments`).
- **Riwayat Pribadi (`rentals.read_own`):** Customer melihat status pesanannya, mengunggah bukti bayar jika masih `pending`, atau membatalkan pesanan yang masih `pending`.
- **Verifikasi & Operasional (`rentals.manage_all`):**
  - Staff/Admin melihat seluruh pesanan + pratinjau bukti bayar.
  - **Confirm:** Ubah `status` -> `confirmed`, simpan `verified_by = auth()->id()`, ubah `cars.status` -> `rented`.
  - **Cancel:** Ubah `status` -> `cancelled`, pastikan `cars.status` kembali `available`.
  - **Serah Terima:** Ubah `status` -> `ongoing`.
  - **Pengembalian:** Input `actual_return_date`. Jika `actual_return_date > end_date`, hitung `late_days = selisih hari` dan **`late_fee = late_days * car.price_per_day`**. Ubah `status` -> `returned` dan `cars.status` -> `available`.
- **Hapus Transaksi (`rentals.delete`):** Khusus role yang punya izin `rentals.delete` (default: Super Admin).

---

### 6. Roadmap Peng pengerjaan Bertahap (Progress Milestones)

- **Progress 1 (Perancangan & Wireframe):** Dokumen analisis, Use Case, Activity Diagram, ERD, Matriks RBAC, dan 4 Wireframe _low-fidelity_ hitam-putih.
- **Progress 2 (Fondasi, Auth & RBAC Dinamis):** Setup Laravel 11, 7 Migrasi & Seeder (termasuk akun demo), Login/Register/Logout, Middleware RBAC + Halaman 403, serta Modul Manajemen Role & Permission.
- **Progress 3 (Master Data CRUD & User):** Modul CRUD Kategori Mobil, CRUD Armada Mobil (upload foto + filter), dan CRUD Pengguna dengan proteksi RBAC penuh.
- **Progress 4 (Katalog Customer, Transaksi Sewa & Dashboard):** Portal Katalog Customer, alur Booking & Upload Bukti Bayar, Verifikasi & Pengembalian + Denda Otomatis, Hapus Transaksi, serta Dashboard Statistik.
- **Progress 5 (Pengujian, Ekspor SQL & Persiapan Hosting Pekan 14):** Polish UI, verifikasi skenario pengujian semua role, generasi file `.sql` final, dan konfigurasi _deployment_ cPanel.
