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
}
