@extends('layouts.app')

@section('title', 'Edit Armada Mobil')
@section('page-title', 'Edit Armada: ' . $car->brand . ' ' . $car->model)
@section('page-subtitle', 'Perbarui spesifikasi, tarif sewa, status, atau foto armada')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form method="POST" action="{{ route('cars.update', $car) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        @include('cars._form', ['car' => $car])

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('cars.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold transition">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
