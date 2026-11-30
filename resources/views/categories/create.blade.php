@extends('layouts.app')

@section('title', 'Tambah Kategori Mobil')
@section('page-title', 'Tambah Kategori Mobil')
@section('page-subtitle', 'Tambahkan kategori kendaraan baru ke master data')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form method="POST" action="{{ route('categories.store') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Nama Kategori <span class="text-red-500">*</span>
            </label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="50" autofocus
                   placeholder="Contoh: Sedan, Hatchback, Minibus"
                   class="w-full rounded-xl border @error('name') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Deskripsi Kategori
            </label>
            <textarea id="description" name="description" rows="3" maxlength="255"
                      placeholder="Deskripsi singkat karakteristik mobil dalam kategori ini (opsional)..."
                      class="w-full rounded-xl border @error('description') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                Simpan Kategori
            </button>
            <a href="{{ route('categories.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
