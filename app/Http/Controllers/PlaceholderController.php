<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarCategory;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\View\View;

class PlaceholderController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'roles' => Role::count(),
            'permissions' => Permission::count(),
            'users' => User::count(),
            'categories' => CarCategory::count(),
            'cars' => Car::count(),
        ];

        return view('dashboard', compact('stats'));
    }

    public function catalog(): View
    {
        return view('placeholder', [
            'title' => 'Katalog Mobil',
            'moduleName' => 'Portal Katalog Armada Customer',
            'targetProgress' => 'Progress 4',
            'requiredPermission' => 'cars.read',
            'description' => 'Halaman katalog mobil, filter kategori, dan formulir pemesanan sewa kendaraan akan dibangun pada Progress 4.',
        ]);
    }

    public function myRentals(): View
    {
        return view('placeholder', [
            'title' => 'Riwayat Sewa Saya',
            'moduleName' => 'Riwayat Transaksi Pribadi',
            'targetProgress' => 'Progress 4',
            'requiredPermission' => 'rentals.read_own',
            'description' => 'Halaman pemantauan status sewa pribadi, upload bukti pembayaran, dan pembatalan pesanan pending akan dibangun pada Progress 4.',
        ]);
    }

    public function categories(): View
    {
        return view('placeholder', [
            'title' => 'Kategori Mobil',
            'moduleName' => 'CRUD Kategori Mobil',
            'targetProgress' => 'Progress 3',
            'requiredPermission' => 'categories.manage',
            'description' => 'Halaman pengelolaan master kategori mobil (MPV, City Car, SUV, dll.) akan dibangun pada Progress 3.',
        ]);
    }

    public function cars(): View
    {
        return view('placeholder', [
            'title' => 'Armada Mobil',
            'moduleName' => 'CRUD Armada Mobil',
            'targetProgress' => 'Progress 3',
            'requiredPermission' => 'cars.create | cars.update | cars.delete',
            'description' => 'Halaman pengelolaan data unit mobil, upload foto, tarif harian, dan status armada akan dibangun pada Progress 3.',
            'showCarsDeleteDemo' => true,
        ]);
    }

    public function testCarDelete(): View
    {
        return view('placeholder', [
            'title' => 'Uji Izin Hapus Mobil',
            'moduleName' => 'Verifikasi Akses cars.delete',
            'targetProgress' => 'Progress 3',
            'requiredPermission' => 'cars.delete',
            'description' => 'Berhasil melewati middleware permission:cars.delete! Aksi hapus unit mobil sesungguhnya akan diimplementasikan pada Progress 3.',
        ]);
    }

    public function rentals(): View
    {
        return view('placeholder', [
            'title' => 'Transaksi Sewa',
            'moduleName' => 'Kelola Transaksi, Verifikasi & Pengembalian',
            'targetProgress' => 'Progress 4',
            'requiredPermission' => 'rentals.manage_all',
            'description' => 'Halaman verifikasi bukti bayar, serah terima mobil, pengembalian armada, dan perhitungan denda otomatis akan dibangun pada Progress 4.',
        ]);
    }

    public function users(): View
    {
        return view('placeholder', [
            'title' => 'Manajemen Pengguna',
            'moduleName' => 'CRUD Akun Pengguna & Penetapan Role',
            'targetProgress' => 'Progress 3',
            'requiredPermission' => 'users.manage',
            'description' => 'Halaman pengelolaan daftar akun pengguna dan penetapan role akan dibangun pada Progress 3.',
        ]);
    }
}
