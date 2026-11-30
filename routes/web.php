<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarCategoryController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\PlaceholderController;
use App\Http\Controllers\RbacController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root berdasarkan status login & role
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isStaffOrAdmin()
            ? redirect()->route('dashboard')
            : redirect()->route('catalog.index');
    }

    return redirect()->route('login');
})->name('home');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Operasional
    Route::get('/dashboard', [PlaceholderController::class, 'dashboard'])
        ->middleware('permission:categories.manage,cars.create,cars.update,cars.delete,rentals.manage_all,users.manage,rbac.manage')
        ->name('dashboard');

    // Modul Manajemen RBAC (Progress 2)
    Route::prefix('rbac')
        ->name('rbac.')
        ->middleware('permission:rbac.manage')
        ->group(function () {
            Route::get('/', [RbacController::class, 'index'])->name('index');
            Route::get('/roles/create', [RbacController::class, 'create'])->name('create');
            Route::post('/roles', [RbacController::class, 'store'])->name('store');
            Route::get('/roles/{role}/edit', [RbacController::class, 'edit'])->name('edit');
            Route::put('/roles/{role}', [RbacController::class, 'update'])->name('update');
            Route::delete('/roles/{role}', [RbacController::class, 'destroy'])->name('destroy');

            Route::get('/roles/{role}/permissions', [RbacController::class, 'permissions'])->name('permissions');
            Route::put('/roles/{role}/permissions', [RbacController::class, 'syncPermissions'])->name('permissions.sync');
        });

    // Modul CRUD Kategori Mobil (Progress 3)
    Route::prefix('categories')
        ->name('categories.')
        ->middleware('permission:categories.manage')
        ->group(function () {
            Route::get('/', [CarCategoryController::class, 'index'])->name('index');
            Route::get('/create', [CarCategoryController::class, 'create'])->name('create');
            Route::post('/', [CarCategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [CarCategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [CarCategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [CarCategoryController::class, 'destroy'])->name('destroy');
        });

    // Modul CRUD Armada Mobil dengan proteksi permission granular (Progress 3)
    Route::prefix('cars')
        ->name('cars.')
        ->group(function () {
            Route::get('/', [CarController::class, 'index'])
                ->middleware('permission:cars.read')
                ->name('index');

            Route::get('/create', [CarController::class, 'create'])
                ->middleware('permission:cars.create')
                ->name('create');

            Route::post('/', [CarController::class, 'store'])
                ->middleware('permission:cars.create')
                ->name('store');

            Route::get('/{car}', [CarController::class, 'show'])
                ->middleware('permission:cars.read')
                ->name('show');

            Route::get('/{car}/edit', [CarController::class, 'edit'])
                ->middleware('permission:cars.update')
                ->name('edit');

            Route::put('/{car}', [CarController::class, 'update'])
                ->middleware('permission:cars.update')
                ->name('update');

            Route::delete('/{car}', [CarController::class, 'destroy'])
                ->middleware('permission:cars.delete')
                ->name('destroy');
        });

    // Modul CRUD Pengguna (Progress 3)
    Route::prefix('users')
        ->name('users.')
        ->middleware('permission:users.manage')
        ->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });

    // Placeholder Routes khusus Progress 4 (Katalog Customer & Transaksi Sewa)
    Route::get('/catalog', [PlaceholderController::class, 'catalog'])
        ->middleware('permission:cars.read')
        ->name('catalog.index');

    Route::get('/my-rentals', [PlaceholderController::class, 'myRentals'])
        ->middleware('permission:rentals.read_own')
        ->name('my-rentals.index');

    Route::get('/rentals', [PlaceholderController::class, 'rentals'])
        ->middleware('permission:rentals.manage_all')
        ->name('rentals.index');
});
