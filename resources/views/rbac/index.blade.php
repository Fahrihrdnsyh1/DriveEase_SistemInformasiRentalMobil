@extends('layouts.app')

@section('title', 'Manajemen RBAC')
@section('page-title', 'Manajemen Role & Hak Akses (RBAC)')
@section('page-subtitle', 'Kelola role dan atur permission secara dinamis langsung dari database')

@section('content')
<div class="space-y-6">
    <!-- Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Role Terdaftar ({{ $roles->count() }})</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Setiap perubahan permission pada role langsung berlaku pada middleware route dan menu sidebar Blade.
            </p>
        </div>

        <a href="{{ route('rbac.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Role
        </a>
    </div>

    <!-- Roles Table (Desktop) & Cards (Mobile) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Mobile Card View (< md) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse ($roles as $role)
                <div class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-slate-900 text-sm">{{ $role->name }}</span>
                            @if ($role->isSuperAdmin())
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 border border-amber-200 text-amber-800">
                                    Protected
                                </span>
                            @endif
                        </div>
                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $role->permissions_count === $totalPermissions ? 'bg-indigo-100 text-indigo-800' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                            {{ $role->permissions_count }} / {{ $totalPermissions }} izin
                        </span>
                    </div>
                    @if ($role->description)
                        <p class="text-xs text-slate-600">{{ $role->description }}</p>
                    @endif
                    <p class="text-xs text-slate-500">Digunakan oleh <strong>{{ $role->users_count }} user</strong></p>
                    <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                        <a href="{{ route('rbac.permissions', $role) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                            Atur Hak Akses
                        </a>
                        <a href="{{ route('rbac.edit', $role) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                            Edit
                        </a>
                        @if ($role->isSuperAdmin())
                            <button type="button" disabled
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed">
                                Terkunci
                            </button>
                        @else
                            <form method="POST" action="{{ route('rbac.destroy', $role) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus role {{ $role->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-semibold transition">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Belum ada data role.</div>
            @endforelse
        </div>

        <!-- Desktop & Tablet Table (md+) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 w-14">No</th>
                        <th class="px-5 py-3.5">Nama Role</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                        <th class="px-5 py-3.5 text-center">Pengguna</th>
                        <th class="px-5 py-3.5 text-center">Hak Akses</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($roles as $index => $role)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4 text-slate-500 font-mono text-xs">{{ $index + 1 }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-slate-900">{{ $role->name }}</span>
                                    @if ($role->isSuperAdmin())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 border border-amber-200 text-amber-800">
                                            Protected
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600 text-xs max-w-md">
                                {{ $role->description ?: '—' }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                    {{ $role->users_count }} user
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $role->permissions_count === $totalPermissions ? 'bg-indigo-100 text-indigo-800' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $role->permissions_count }} / {{ $totalPermissions }} izin
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('rbac.permissions', $role) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                                        Atur Hak Akses
                                    </a>

                                    <a href="{{ route('rbac.edit', $role) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                                        Edit
                                    </a>

                                    @if ($role->isSuperAdmin())
                                        <button type="button" disabled
                                                title="Role Super Admin tidak dapat dihapus"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed">
                                            Terkunci
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('rbac.destroy', $role) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus role {{ $role->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada data role.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Lockout Protection Note -->
    <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-xs text-amber-900 flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        <div>
            <p class="font-semibold">Proteksi Lockout Aktif</p>
            <p class="mt-0.5 text-amber-800">
                Role <strong>Super Admin</strong> tidak dapat dihapus dan izin <code class="font-mono font-semibold">rbac.manage</code> miliknya tidak dapat dicabut agar administrator tidak terkunci dari sistem. Role yang masih dipakai pengguna juga ditolak penghapusannya.
            </p>
        </div>
    </div>
</div>
@endsection
