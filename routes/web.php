<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlaceholderController;
use App\Http\Controllers\RbacController;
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

    // Dashboard (khusus role operasional: Super Admin / Staff Rental / role berizin operasional)
    Route::get('/dashboard', [PlaceholderController::class, 'dashboard'])
        ->middleware('permission:categories.manage,cars.create,cars.update,cars.delete,rentals.manage_all,users.manage,rbac.manage')
        ->name('dashboard');

    // Modul Manajemen RBAC Penuh (Progress 2)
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

    // Placeholder Routes (dilindungi middleware permission untuk uji RBAC & sidebar)
    Route::get('/catalog', [PlaceholderController::class, 'catalog'])
        ->middleware('permission:cars.read')
        ->name('catalog.index');

    Route::get('/my-rentals', [PlaceholderController::class, 'myRentals'])
        ->middleware('permission:rentals.read_own')
        ->name('my-rentals.index');

    Route::get('/categories', [PlaceholderController::class, 'categories'])
        ->middleware('permission:categories.manage')
        ->name('categories.index');

    Route::get('/cars', [PlaceholderController::class, 'cars'])
        ->middleware('permission:cars.create,cars.update,cars.delete')
        ->name('cars.index');

    Route::get('/cars/test-delete', [PlaceholderController::class, 'testCarDelete'])
        ->middleware('permission:cars.delete')
        ->name('cars.test-delete');

    Route::get('/rentals', [PlaceholderController::class, 'rentals'])
        ->middleware('permission:rentals.manage_all')
        ->name('rentals.index');

    Route::get('/users', [PlaceholderController::class, 'users'])
        ->middleware('permission:users.manage')
        ->name('users.index');
});
