@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Operasional')
@section('page-subtitle', 'Ringkasan sistem & akses cepat modul aktif (Progress 3)')

@section('content')
@php
    $user = auth()->user();
    $activePermissions = $user->getPermissionSlugs();
@endphp

<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Role</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['roles'] }}</p>
            <p class="text-xs text-slate-500 mt-1">RBAC Dinamis</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Permission</p>
            <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $stats['permissions'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Slug terdefinisi</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pengguna</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['users'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Akun terdaftar</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kategori Mobil</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['categories'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Data seeder awal</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Armada Mobil</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $stats['cars'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Unit awal tersedia</p>
        </div>
    </div>

    <!-- Active User RBAC Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Hak Akses Aktif Anda ({{ $user->role?->name }})</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Daftar permission di bawah dibaca langsung dari tabel <code class="font-mono">role_permissions</code> di database.
                </p>
            </div>
            @permission('rbac.manage')
                <a href="{{ route('rbac.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                    Kelola Role &amp; Permission &rarr;
                </a>
            @endpermission
        </div>

        <div class="flex flex-wrap gap-2">
            @forelse ($activePermissions as $slug)
                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 font-mono text-xs font-semibold">
                    {{ $slug }}
                </span>
            @empty
                <p class="text-sm text-slate-500">Role Anda belum memiliki permission aktif.</p>
            @endforelse
        </div>
    </div>

    <!-- Progress 3 Info Banner -->
    <div class="rounded-2xl bg-slate-900 text-slate-100 p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                Milestone Aktif: Progress 3
            </span>
            <h3 class="text-lg font-bold mt-2">Master Data CRUD (Kategori, Armada Mobil &amp; Pengguna) Aktif</h3>
            <p class="text-xs text-slate-300 mt-1">
                Modul CRUD Kategori Mobil, CRUD Armada Mobil (upload foto + proteksi RBAC granular), dan CRUD Pengguna sudah siap digunakan. Katalog Customer &amp; Transaksi Sewa akan dibangun pada Progress 4.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @permission('categories.manage')
                <a href="{{ route('categories.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white transition">
                    Kategori Mobil
                </a>
            @endpermission
            @permission('cars.read')
                <a href="{{ route('cars.index') }}" class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-xs font-semibold text-white transition">
                    Armada Mobil
                </a>
            @endpermission
            @permission('users.manage')
                <a href="{{ route('users.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white transition">
                    Pengguna
                </a>
            @endpermission
        </div>
    </div>
</div>
@endsection
