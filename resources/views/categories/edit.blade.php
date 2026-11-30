@extends('layouts.app')

@section('title', 'Edit Kategori Mobil')
@section('page-title', 'Edit Kategori: ' . $category->name)
@section('page-subtitle', 'Perbarui informasi kategori kendaraan')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <div class="mb-5 pb-4 border-b border-slate-100 flex items-center justify-between text-xs text-slate-500">
        <span>ID Kategori: <strong class="font-mono text-slate-800">#{{ $category->id }}</strong></span>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
            {{ $category->cars_count }} unit mobil terkait
        </span>
    </div>

    <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Nama Kategori <span class="text-red-500">*</span>
            </label>
            <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required maxlength="50" autofocus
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
                      class="w-full rounded-xl border @error('description') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('categories.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold transition">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
