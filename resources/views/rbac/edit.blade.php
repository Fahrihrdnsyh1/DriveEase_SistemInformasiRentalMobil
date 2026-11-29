@extends('layouts.app')

@section('title', 'Edit Role')
@section('page-title', 'Edit Role: ' . $role->name)
@section('page-subtitle', 'Perbarui nama atau deskripsi role')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form method="POST" action="{{ route('rbac.update', $role) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Nama Role <span class="text-red-500">*</span>
            </label>
            <input id="name" name="name" type="text" value="{{ old('name', $role->name) }}" required maxlength="50"
                   {{ $role->isSuperAdmin() ? 'readonly' : '' }}
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 {{ $role->isSuperAdmin() ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : '' }}">
            @if ($role->isSuperAdmin())
                <p class="text-xs text-amber-700 mt-1">Nama role Super Admin dikunci untuk menjaga proteksi lockout sistem.</p>
            @endif
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Deskripsi Role
            </label>
            <textarea id="description" name="description" rows="3" maxlength="255"
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $role->description) }}</textarea>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('rbac.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold transition">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
