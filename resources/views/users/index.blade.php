@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun pengguna aplikasi beserta penetapan role RBAC dinamis')

@section('content')
<div class="space-y-6">
    <!-- Filter & Add Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 flex-1">
                <div class="sm:col-span-6">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Cari nama, email, atau nomor HP..."
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="sm:col-span-4">
                    <select name="role_id"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Role ({{ $roles->sum('users_count') }})</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{ (string) $role->id === $roleId ? 'selected' : '' }}>
                                {{ $role->name }} ({{ $role->users_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold transition">
                        Filter
                    </button>
                    @if ($search !== '' || $roleId !== '')
                        <a href="{{ route('users.index') }}"
                           class="px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-600 text-sm font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <a href="{{ route('users.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Pengguna
            </a>
        </div>
    </div>

    <!-- Users Table (Desktop) & Cards (Mobile) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Mobile Card View (< md) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse ($users as $item)
                @php
                    $roleName = $item->role?->name ?? 'Tanpa Role';
                    $roleBadge = match (strtolower($roleName)) {
                        'super admin' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                        'staff rental' => 'bg-amber-100 text-amber-800 border-amber-200',
                        'customer' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        default => 'bg-sky-100 text-sky-800 border-sky-200',
                    };
                    $isSelf = $item->id === auth()->id();
                @endphp
                <div class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <span class="font-bold text-slate-900 text-sm truncate">{{ $item->name }}</span>
                                @if ($isSelf)
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-200 text-slate-700">Anda</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 truncate">{{ $item->email }}</p>
                        </div>
                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $roleBadge }}">
                            {{ $roleName }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-600 flex flex-wrap items-center justify-between gap-1">
                        <span>HP: {{ $item->phone ?: '—' }}</span>
                        <span class="text-slate-400">Terdaftar {{ $item->created_at?->format('d M Y') }}</span>
                    </div>
                    <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                        <a href="{{ route('users.edit', $item) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                            Edit
                        </a>
                        @if ($isSelf)
                            <button type="button" disabled
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed">
                                Aktif
                            </button>
                        @else
                            <form method="POST" action="{{ route('users.destroy', $item) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus akun pengguna {{ addslashes($item->name) }}?');">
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
                <div class="p-8 text-center text-sm text-slate-500">
                    Tidak ada data pengguna yang sesuai dengan filter saat ini.
                </div>
            @endforelse
        </div>

        <!-- Desktop & Tablet Table (md+) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 w-14">No</th>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Kontak</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Terdaftar</th>
                        <th class="px-5 py-3.5 text-right w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $index => $item)
                        @php
                            $roleName = $item->role?->name ?? 'Tanpa Role';
                            $roleBadge = match (strtolower($roleName)) {
                                'super admin' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                'staff rental' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'customer' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                default => 'bg-sky-100 text-sky-800 border-sky-200',
                            };
                            $isSelf = $item->id === auth()->id();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4 text-slate-500 font-mono text-xs">
                                {{ $users->firstItem() + $index }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-slate-900">{{ $item->name }}</span>
                                    @if ($isSelf)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-200 text-slate-700">
                                            Anda
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500">{{ $item->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600">
                                <div>{{ $item->phone ?: '—' }}</div>
                                @if ($item->address)
                                    <p class="text-slate-400 truncate max-w-xs">{{ $item->address }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $roleBadge }}">
                                    {{ $roleName }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                {{ $item->created_at?->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('users.edit', $item) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                                        Edit
                                    </a>

                                    @if ($isSelf)
                                        <button type="button" disabled
                                                title="Anda tidak dapat menghapus akun sendiri yang sedang login"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed">
                                            Aktif
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('users.destroy', $item) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus akun pengguna {{ addslashes($item->name) }}?');">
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
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Tidak ada data pengguna yang sesuai dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
