<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarCategory;
use App\Models\Permission;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed 3 Default Roles
        $superAdmin = Role::updateOrCreate(
            ['name' => 'Super Admin'],
            ['description' => 'Akses penuh seluruh sistem, pengelolaan pengguna, dan manajemen RBAC dinamis.']
        );

        $staffRental = Role::updateOrCreate(
            ['name' => 'Staff Rental'],
            ['description' => 'Pengelolaan kategori, armada mobil, serta verifikasi & pengembalian transaksi sewa.']
        );

        $customer = Role::updateOrCreate(
            ['name' => 'Customer'],
            ['description' => 'Melihat katalog armada, membuat pesanan penyewaan, dan memantau riwayat sewa pribadi.']
        );

        // 2. Seed 11 Permissions sesuai Bagian 3 PRD
        $permissionsData = [
            ['slug' => 'categories.manage', 'module' => 'Kategori', 'description' => 'CRUD kategori mobil'],
            ['slug' => 'cars.read', 'module' => 'Armada', 'description' => 'Lihat katalog & detail mobil'],
            ['slug' => 'cars.create', 'module' => 'Armada', 'description' => 'Tambah unit mobil baru'],
            ['slug' => 'cars.update', 'module' => 'Armada', 'description' => 'Edit detail, tarif, status mobil'],
            ['slug' => 'cars.delete', 'module' => 'Armada', 'description' => 'Hapus unit mobil'],
            ['slug' => 'rentals.create', 'module' => 'Transaksi', 'description' => 'Buat pesanan sewa & upload bukti bayar'],
            ['slug' => 'rentals.read_own', 'module' => 'Transaksi', 'description' => 'Lihat riwayat sewa pribadi'],
            ['slug' => 'rentals.manage_all', 'module' => 'Transaksi', 'description' => 'Lihat semua sewa, verifikasi & pengembalian'],
            ['slug' => 'rentals.delete', 'module' => 'Transaksi', 'description' => 'Hapus data transaksi'],
            ['slug' => 'users.manage', 'module' => 'Pengguna', 'description' => 'CRUD akun pengguna & penetapan role'],
            ['slug' => 'rbac.manage', 'module' => 'RBAC', 'description' => 'Kelola Role & centang Permission dinamis'],
        ];

        $permissionsBySlug = [];
        foreach ($permissionsData as $item) {
            $permission = Permission::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'module' => $item['module'],
                    'description' => $item['description'],
                ]
            );
            $permissionsBySlug[$item['slug']] = $permission->id;
        }

        // 3. Sinkronisasi relasi default role_permissions
        // Super Admin: seluruh 11 permission
        $superAdmin->permissions()->sync(array_values($permissionsBySlug));

        // Staff Rental: 7 permission (cars.delete sengaja dinonaktifkan untuk demo RBAC)
        $staffSlugs = [
            'categories.manage',
            'cars.read',
            'cars.create',
            'cars.update',
            'rentals.create',
            'rentals.read_own',
            'rentals.manage_all',
        ];
        $staffRental->permissions()->sync(
            array_map(fn (string $slug) => $permissionsBySlug[$slug], $staffSlugs)
        );

        // Customer: 3 permission
        $customerSlugs = [
            'cars.read',
            'rentals.create',
            'rentals.read_own',
        ];
        $customer->permissions()->sync(
            array_map(fn (string $slug) => $permissionsBySlug[$slug], $customerSlugs)
        );

        // 4. Seed 3 Akun Demo Wajib
        User::updateOrCreate(
            ['email' => 'admin@rentalmobil.test'],
            [
                'role_id' => $superAdmin->id,
                'name' => 'Admin Utama',
                'password' => Hash::make('password'),
                'phone' => '081200000001',
                'address' => 'Jl. Sudirman No. 10, Jakarta Pusat',
            ]
        );

        $staffUser = User::updateOrCreate(
            ['email' => 'staff@rentalmobil.test'],
            [
                'role_id' => $staffRental->id,
                'name' => 'Budi Staff',
                'password' => Hash::make('password'),
                'phone' => '081200000002',
                'address' => 'Jl. Gatot Subroto No. 25, Jakarta Selatan',
            ]
        );

        $customerUser = User::updateOrCreate(
            ['email' => 'customer@rentalmobil.test'],
            [
                'role_id' => $customer->id,
                'name' => 'Andi Customer',
                'password' => Hash::make('password'),
                'phone' => '081200000003',
                'address' => 'Jl. Merdeka No. 88, Bandung',
            ]
        );

        // 5. Seed 3 contoh car_categories
        $mpv = CarCategory::updateOrCreate(
            ['name' => 'MPV'],
            ['description' => 'Mobil keluarga berkapasitas 7 penumpang yang nyaman untuk perjalanan jauh.']
        );

        $cityCar = CarCategory::updateOrCreate(
            ['name' => 'City Car'],
            ['description' => 'Mobil kompak dan irit bahan bakar untuk mobilitas perkotaan.']
        );

        $suv = CarCategory::updateOrCreate(
            ['name' => 'SUV'],
            ['description' => 'Kendaraan bertenaga dengan ground clearance tinggi untuk berbagai medan.']
        );

        // 6. Seed 4 contoh armada mobil (3 available, 1 rented untuk transaksi ongoing)
        $avanza = Car::updateOrCreate(
            ['plate_number' => 'B 1234 XYZ'],
            [
                'category_id' => $mpv->id,
                'brand' => 'Toyota',
                'model' => 'Avanza G',
                'year' => 2023,
                'transmission' => 'Manual',
                'seats' => 7,
                'price_per_day' => 350000.00,
                'status' => 'available',
                'image_path' => null,
            ]
        );

        $brio = Car::updateOrCreate(
            ['plate_number' => 'D 5678 ABC'],
            [
                'category_id' => $cityCar->id,
                'brand' => 'Honda',
                'model' => 'Brio RS',
                'year' => 2022,
                'transmission' => 'Automatic',
                'seats' => 5,
                'price_per_day' => 300000.00,
                'status' => 'available',
                'image_path' => null,
            ]
        );

        $pajero = Car::updateOrCreate(
            ['plate_number' => 'B 9012 KLM'],
            [
                'category_id' => $suv->id,
                'brand' => 'Mitsubishi',
                'model' => 'Pajero Sport Dakar',
                'year' => 2023,
                'transmission' => 'Automatic',
                'seats' => 7,
                'price_per_day' => 850000.00,
                'status' => 'rented',
                'image_path' => null,
            ]
        );

        Car::updateOrCreate(
            ['plate_number' => 'B 3456 GHI'],
            [
                'category_id' => $mpv->id,
                'brand' => 'Suzuki',
                'model' => 'Ertiga GX',
                'year' => 2024,
                'transmission' => 'Automatic',
                'seats' => 7,
                'price_per_day' => 380000.00,
                'status' => 'available',
                'image_path' => null,
            ]
        );

        // 7. Seed 3 data sample transaksi dummy (returned, ongoing, pending)
        $today = Carbon::today();

        // Transaksi 1: RETURNED (sudah selesai dengan denda keterlambatan 1 hari agar pendapatan terlihat)
        Rental::updateOrCreate(
            ['booking_code' => 'RNT-' . $today->copy()->subDays(10)->format('Ymd') . '-1001'],
            [
                'user_id' => $customerUser->id,
                'car_id' => $avanza->id,
                'verified_by' => $staffUser->id,
                'start_date' => $today->copy()->subDays(10)->toDateString(),
                'end_date' => $today->copy()->subDays(8)->toDateString(),
                'actual_return_date' => $today->copy()->subDays(7)->toDateString(),
                'total_days' => 3,
                'total_price' => 1050000.00,
                'late_fee' => 350000.00,
                'payment_proof' => null,
                'status' => 'returned',
                'notes' => 'Sewa perjalanan keluarga Bandung - Garut (terlambat 1 hari).',
            ]
        );

        // Transaksi 2: ONGOING (unit Pajero sedang disewa, melewati end_date agar mudah uji denda otomatis)
        Rental::updateOrCreate(
            ['booking_code' => 'RNT-' . $today->copy()->subDays(3)->format('Ymd') . '-1002'],
            [
                'user_id' => $customerUser->id,
                'car_id' => $pajero->id,
                'verified_by' => $staffUser->id,
                'start_date' => $today->copy()->subDays(3)->toDateString(),
                'end_date' => $today->copy()->subDays(1)->toDateString(),
                'actual_return_date' => null,
                'total_days' => 3,
                'total_price' => 2550000.00,
                'late_fee' => 0.00,
                'payment_proof' => null,
                'status' => 'ongoing',
                'notes' => 'Sewa dinas luar kota — siap diuji pengembalian + denda.',
            ]
        );

        // Transaksi 3: PENDING (menunggu verifikasi Staff di halaman /rentals)
        Rental::updateOrCreate(
            ['booking_code' => 'RNT-' . $today->format('Ymd') . '-1003'],
            [
                'user_id' => $customerUser->id,
                'car_id' => $brio->id,
                'verified_by' => null,
                'start_date' => $today->copy()->addDays(1)->toDateString(),
                'end_date' => $today->copy()->addDays(2)->toDateString(),
                'actual_return_date' => null,
                'total_days' => 2,
                'total_price' => 600000.00,
                'late_fee' => 0.00,
                'payment_proof' => null,
                'status' => 'pending',
                'notes' => 'Ambil unit pagi pukul 09.00 WIB.',
            ]
        );
    }
}
