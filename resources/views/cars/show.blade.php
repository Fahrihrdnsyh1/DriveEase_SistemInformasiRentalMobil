@extends('layouts.app')

@section('title', $car->brand . ' ' . $car->model)
@section('page-title', 'Detail Armada Mobil')
@section('page-subtitle', $car->brand . ' ' . $car->model . ' — ' . $car->plate_number)

@section('content')
@php
    $statusStyles = match ($car->status) {
        'available' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'rented' => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-slate-100 text-slate-700 border-slate-300',
    };
    $hasPhoto = $car->image_path && file_exists(public_path($car->image_path));
@endphp

<div class="max-w-4xl space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('cars.index') }}"
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
            &larr; Kembali ke Daftar Armada
        </a>

        <div class="flex items-center gap-2">
            @permission('cars.update')
                <a href="{{ route('cars.edit', $car) }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                    Edit Armada
                </a>
            @endpermission

            @permission('cars.delete')
                <form method="POST" action="{{ route('cars.destroy', $car) }}"
                      onsubmit="return confirm('Yakin ingin menghapus unit {{ addslashes($car->brand . ' ' . $car->model) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                        Hapus Armada
                    </button>
                </form>
            @endpermission
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <div class="md:col-span-5 bg-slate-100 flex items-center justify-center min-h-[260px] border-b md:border-b-0 md:border-r border-slate-200">
            @if ($hasPhoto)
                <img src="{{ asset($car->image_path) }}"
                     alt="{{ $car->brand }} {{ $car->model }}"
                     class="w-full h-full object-cover max-h-80">
            @else
                <div class="text-center p-8 text-slate-400">
                    <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/>
                    </svg>
                    <p class="text-xs font-medium">Foto armada belum diunggah</p>
                </div>
            @endif
        </div>

        <div class="md:col-span-7 p-6 sm:p-8 space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                        {{ $car->category?->name ?? 'Tanpa Kategori' }}
                    </span>
                    <h2 class="text-2xl font-bold text-slate-900 mt-0.5">{{ $car->brand }} {{ $car->model }}</h2>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $statusStyles }}">
                    {{ ucfirst($car->status) }}
                </span>
            </div>

            <div class="text-2xl font-bold text-indigo-700">
                Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}
                <span class="text-xs font-medium text-slate-500">/ hari</span>
            </div>

            <dl class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Nomor Plat</dt>
                    <dd class="font-mono font-semibold text-slate-900 mt-0.5">{{ $car->plate_number }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tahun</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">{{ $car->year }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Transmisi</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">{{ $car->transmission }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Kapasitas</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">{{ $car->seats }} Kursi</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Riwayat Transaksi Sewa</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">{{ $car->rentals_count }} transaksi</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Terakhir Diperbarui</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">{{ $car->updated_at?->format('d M Y H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
