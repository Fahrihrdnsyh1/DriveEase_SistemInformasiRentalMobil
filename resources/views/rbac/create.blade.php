@extends('layouts.app')

@section('title', 'Tambah Role Baru')
@section('page-title', 'Tambah Role Baru')
@section('page-subtitle', 'Buat role baru lalu atur hak akses permission-nya secara dinamis')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form method="POST" action="{{ route('rbac.store') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Nama Role <span class="text-red-500">*</span>
            </label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="50" autofocus
                   placeholder="Contoh: Supervisor Armada"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Deskripsi Role
            </label>
            <textarea id="description" name="description" rows="3" maxlength="255"
                      placeholder="Jelaskan tanggung jawab utama role ini..."
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                Simpan &amp; Atur Hak Akses
            </button>
            <a href="{{ route('rbac.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
