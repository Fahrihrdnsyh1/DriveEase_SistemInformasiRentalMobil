@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Operasional')
@section('page-subtitle', 'Ringkasan sistem & status hak akses RBAC aktif (Progress 2)')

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

    <!-- Progress 2 Info Banner -->
    <div class="rounded-2xl bg-slate-900 text-slate-100 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                Milestone Aktif: Progress 2
            </span>
            <h3 class="text-lg font-bold mt-2">Fondasi Laravel 11, 7 Tabel Relasional, Auth &amp; RBAC Dinamis</h3>
            <p class="text-xs text-slate-300 mt-1">
                Menu Kategori, Armada, Pengguna (Progress 3) serta Katalog &amp; Transaksi Sewa (Progress 4) saat ini berupa halaman placeholder yang sudah dilindungi middleware RBAC.
            </p>
        </div>
    </div>
</div>
@endsection
