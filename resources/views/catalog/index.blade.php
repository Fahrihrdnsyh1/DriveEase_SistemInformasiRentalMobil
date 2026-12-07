@extends('layouts.app')

@section('title', 'Katalog Mobil')
@section('page-title', 'Katalog Armada Mobil')
@section('page-subtitle', 'Pilih mobil terbaik sesuai kebutuhan perjalanan Anda dan pesan langsung secara online')

@section('content')
<div class="space-y-6">
    <!-- Hero Strip & Quick Stats -->
    <div class="rounded-2xl bg-gradient-to-r from-indigo-600 to-slate-900 text-white p-5 sm:p-7 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-indigo-200">DriveEase Portal Penyewa</p>
            <h2 class="text-xl sm:text-2xl font-bold mt-1">Temukan Armada Siap Jalan Hari Ini</h2>
            <p class="text-xs sm:text-sm text-indigo-100 mt-1">
                Tersedia <strong>{{ $availableCount }}</strong> unit siap sewa dari total <strong>{{ $totalCount }}</strong> armada terdaftar.
            </p>
        </div>

        @permission('rentals.read_own')
            <a href="{{ route('my-rentals.index') }}"
               class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 text-white text-xs sm:text-sm font-semibold transition shrink-0">
                Lihat Riwayat Sewa Saya &rarr;
            </a>
        @endpermission
    </div>

    <!-- Search & Category Filter -->
    <div class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 shadow-sm space-y-3.5">
        <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center gap-2.5 sm:gap-3">
            @if ($categoryId !== '')
                <input type="hidden" name="category_id" value="{{ $categoryId }}">
            @endif

            <div class="flex-1">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari merek, model, atau plat nomor..."
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2">
                <label class="inline-flex items-center gap-2 px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer shrink-0">
                    <input type="checkbox" name="available_only" value="1" {{ $onlyAvailable ? 'checked' : '' }}
                           onchange="this.form.submit()"
                           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Hanya Tersedia</span>
                </label>

                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                    Cari
                </button>
                @if ($search !== '' || $categoryId !== '' || $onlyAvailable)
                    <a href="{{ route('catalog.index') }}"
                       class="px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-600 text-sm font-semibold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Category Pills -->
        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
            <span class="text-xs font-semibold text-slate-500 mr-1">Kategori:</span>
            <a href="{{ route('catalog.index', array_filter(['search' => $search, 'available_only' => $onlyAvailable ? 1 : null])) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $categoryId === '' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100' }}">
                Semua ({{ $totalCount }})
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', array_filter(['category_id' => $category->id, 'search' => $search, 'available_only' => $onlyAvailable ? 1 : null])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ (string) $category->id === $categoryId ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100' }}">
                    {{ $category->name }} ({{ $category->cars_count }})
                </a>
            @endforeach
        </div>
    </div>

    <!-- Car Cards Grid -->
    @if ($cars->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-2">
            <p class="text-base font-bold text-slate-800">Mobil tidak ditemukan</p>
            <p class="text-sm text-slate-500">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">
            @foreach ($cars as $car)
                @php
                    $isAvailable = $car->status === 'available';
                    $statusStyle = match ($car->status) {
                        'available' => 'bg-emerald-600 text-white',
                        'rented' => 'bg-amber-500 text-white',
                        default => 'bg-slate-700 text-white',
                    };
                    $statusText = match ($car->status) {
                        'available' => 'Tersedia',
                        'rented' => 'Sedang Disewa',
                        default => 'Perawatan',
                    };
                    $hasPhoto = $car->image_path && file_exists(public_path($car->image_path));
                @endphp

                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                    <!-- Photo Banner -->
                    <div class="relative h-48 bg-slate-100 flex items-center justify-center overflow-hidden border-b border-slate-100">
                        @if ($hasPhoto)
                            <img src="{{ asset($car->image_path) }}"
                                 alt="{{ $car->brand }} {{ $car->model }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="flex flex-col items-center justify-center text-slate-400 p-6">
                                <svg class="w-12 h-12 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h8M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M5 11h14M5 11v6a1 1 0 001 1h1a1 1 0 001-1v-1h8v1a1 1 0 001 1h1a1 1 0 001-1v-6"/>
                                </svg>
                                <span class="text-xs font-medium">{{ $car->brand }} {{ $car->model }}</span>
                            </div>
                        @endif

                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 backdrop-blur text-slate-800 text-[11px] font-bold shadow-sm">
                            {{ $car->category?->name ?? 'Umum' }}
                        </span>

                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[11px] font-bold shadow-sm {{ $statusStyle }}">
                            {{ $statusText }}
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 leading-snug">
                                    {{ $car->brand }} {{ $car->model }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">Tahun {{ $car->year }} • <span class="font-mono">{{ $car->plate_number }}</span></p>
                            </div>
                        </div>

                        <!-- Specs Grid -->
                        <div class="grid grid-cols-2 gap-2 my-4 py-3 border-y border-slate-100 text-xs text-slate-600">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                </svg>
                                <span>{{ $car->transmission }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ $car->seats }} Kursi</span>
                            </div>
                        </div>

                        <!-- Price & Action -->
                        <div class="mt-auto space-y-3">
                            <div class="flex items-baseline justify-between">
                                <span class="text-xs text-slate-500">Tarif sewa</span>
                                <div>
                                    <span class="text-xl font-bold text-indigo-700">
                                        Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs text-slate-500">/ hari</span>
                                </div>
                            </div>

                            @if ($isAvailable)
                                @permission('rentals.create')
                                    <a href="{{ route('rentals.create', $car) }}"
                                       class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                                        Sewa Sekarang &rarr;
                                    </a>
                                @else
                                    <button type="button" disabled
                                            class="w-full py-2.5 px-4 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 text-xs font-semibold cursor-not-allowed">
                                        Izin Pemesanan (rentals.create) Tidak Aktif
                                    </button>
                                @endpermission
                            @else
                                <button type="button" disabled
                                        class="w-full py-2.5 px-4 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 text-sm font-semibold cursor-not-allowed">
                                    {{ $car->status === 'rented' ? 'Sedang Disewa' : 'Dalam Perawatan' }}
                                </button>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($cars->hasPages())
            <div class="pt-2">
                {{ $cars->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
