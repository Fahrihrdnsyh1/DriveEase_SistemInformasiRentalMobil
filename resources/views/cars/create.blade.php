@extends('layouts.app')

@section('title', 'Tambah Armada Mobil')
@section('page-title', 'Tambah Unit Armada Mobil')
@section('page-subtitle', 'Lengkapi detail kendaraan dan unggah foto armada baru')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    @if ($categories->isEmpty())
        <div class="mb-5 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
            Belum ada kategori mobil. Silakan tambahkan kategori terlebih dahulu di menu <strong>Kategori Mobil</strong>.
        </div>
    @endif

    <form method="POST" action="{{ route('cars.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        @include('cars._form')

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                Simpan Unit Mobil
            </button>
            <a href="{{ route('cars.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
