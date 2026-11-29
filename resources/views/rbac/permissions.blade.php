@extends('layouts.app')

@section('title', 'Atur Hak Akses — ' . $role->name)
@section('page-title', 'Atur Hak Akses Role: ' . $role->name)
@section('page-subtitle', 'Centang atau hapus centang permission untuk role ini lalu klik Simpan Hak Akses')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left Column: Role Switcher -->
    <div class="lg:col-span-4 space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Pilih Role</h2>
                <a href="{{ route('rbac.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                    &larr; Daftar Role
                </a>
            </div>
            <div class="p-3 space-y-2">
                @foreach ($roles as $item)
                    <a href="{{ route('rbac.permissions', $item) }}"
                       class="block rounded-xl border p-3.5 transition {{ $item->id === $role->id ? 'bg-indigo-600 border-indigo-600 text-white shadow-sm' : 'bg-white border-slate-200 hover:border-indigo-300 text-slate-800' }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-sm">{{ $item->name }}</span>
                            <span class="text-xs font-mono px-2 py-0.5 rounded-full {{ $item->id === $role->id ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                                {{ $item->permissions_count }} izin
                            </span>
                        </div>
                        @if ($item->description)
                            <p class="text-xs mt-1 line-clamp-2 {{ $item->id === $role->id ? 'text-indigo-100' : 'text-slate-500' }}">
                                {{ $item->description }}
                            </p>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        @if ($role->isSuperAdmin())
            <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-xs text-amber-900 space-y-1">
                <p class="font-semibold">Proteksi Lockout Super Admin</p>
                <p class="text-amber-800">
                    Izin <code class="font-mono font-semibold">rbac.manage</code> dikunci aktif pada role <strong>Super Admin</strong> agar Anda tidak kehilangan akses ke halaman Manajemen RBAC.
                </p>
            </div>
        @endif
    </div>

    <!-- Right Column: Permission Matrix Grouped by Module -->
    <div class="lg:col-span-8">
        <form method="POST" action="{{ route('rbac.permissions.sync', $role) }}"
              class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @csrf
            @method('PUT')

            <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Matriks Permission — {{ $role->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Dikelompokkan berdasarkan modul ({{ $permissionsByModule->count() }} modul, {{ $permissionsByModule->flatten()->count() }} permission).
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <button type="button" onclick="toggleAllPermissions(true)"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold transition">
                        Centang Semua
                    </button>
                    <button type="button" onclick="toggleAllPermissions(false)"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold transition">
                        Kosongkan
                    </button>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($permissionsByModule as $module => $permissions)
                    <div class="rounded-xl border border-slate-200 overflow-hidden {{ $permissions->count() === 1 && $loop->last ? 'md:col-span-2' : '' }}">
                        <div class="bg-slate-50 px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-700">
                                Modul: {{ $module }}
                            </span>
                            <span class="text-[11px] font-mono text-slate-500">{{ $permissions->count() }} izin</span>
                        </div>
                        <div class="p-4 space-y-3">
                            @foreach ($permissions as $permission)
                                @php
                                    $isChecked = in_array($permission->id, $assignedPermissionIds, true);
                                    $isLocked = $role->isSuperAdmin() && $permission->slug === 'rbac.manage';
                                @endphp
                                <label class="flex items-start gap-3 {{ $isLocked ? 'cursor-not-allowed opacity-90' : 'cursor-pointer' }}">
                                    @if ($isLocked)
                                        <input type="hidden" name="permissions[]" value="{{ $permission->id }}">
                                        <input type="checkbox" checked disabled
                                               class="mt-0.5 w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    @else
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                               {{ $isChecked ? 'checked' : '' }}
                                               data-perm-checkbox="true"
                                               class="mt-0.5 w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    @endif

                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-mono text-xs font-bold text-slate-900">{{ $permission->slug }}</span>
                                            @if ($isLocked)
                                                <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-semibold">
                                                    Terkunci
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $permission->description }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-slate-500">
                    Disimpan via <code class="font-mono">$role->permissions()->sync(...)</code> ke tabel <code class="font-mono">role_permissions</code>.
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ route('rbac.index') }}"
                       class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold transition">
                        Kembali
                    </a>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                        Simpan Hak Akses
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleAllPermissions(checked) {
        document.querySelectorAll('input[data-perm-checkbox="true"]').forEach(function (checkbox) {
            checkbox.checked = checked;
        });
    }
</script>
@endsection
