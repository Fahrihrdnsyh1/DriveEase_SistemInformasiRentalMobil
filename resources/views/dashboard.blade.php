@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Statistik Operasional')
@section('page-subtitle', 'Ringkasan armada, pesanan pending, pendapatan aktual, dan 5 transaksi terbaru')

@section('content')
@php
    $user = auth()->user();
    $activePermissions = $user->getPermissionSlugs();
@endphp

<div class="space-y-6">
    <!-- 4 Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Armada</p>
                <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h8M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M5 11h14M5 11v6a1 1 0 001 1h1a1 1 0 001-1v-1h8v1a1 1 0 001 1h1a1 1 0 001-1v-6"/>
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-slate-900 mt-3">{{ $stats['total_cars'] }}</p>
            <p class="text-xs text-slate-500 mt-1.5">
                {{ $stats['rented_cars'] }} disewa • {{ $stats['maintenance_cars'] }} perawatan
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Mobil Tersedia</p>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-emerald-700 mt-3">{{ $stats['available_cars'] }}</p>
            <p class="text-xs text-slate-500 mt-1.5">Unit siap dipesan di katalog</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Pesanan Pending</p>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-amber-700 mt-3">{{ $stats['pending_rentals'] }}</p>
            <p class="text-xs text-slate-500 mt-1.5">
                Menunggu verifikasi • {{ $stats['active_rentals'] }} sewa aktif
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-700">Total Pendapatan</p>
                <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-indigo-700 mt-3">
                Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
            </p>
            <p class="text-xs text-slate-500 mt-1.5">
                Dari {{ $stats['returned_rentals'] }} transaksi selesai (termasuk denda Rp {{ number_format($stats['total_late_fees'], 0, ',', '.') }})
            </p>
        </div>
    </div>

    <!-- Recent 5 Transactions Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">5 Transaksi Penyewaan Terbaru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pantau pesanan masuk terbaru beserta status operasionalnya.</p>
            </div>

            @permission('rentals.manage_all')
                <a href="{{ route('rentals.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                    Kelola Semua Transaksi &rarr;
                </a>
            @endpermission
        </div>

        <!-- Mobile Card List (< md) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse ($recentRentals as $rental)
                <div class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <span class="font-mono text-xs font-bold text-slate-900">{{ $rental->booking_code }}</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $rental->statusBadgeClass() }}">
                            {{ $rental->statusLabel() }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-600 space-y-0.5">
                        <p class="font-semibold text-slate-900">{{ $rental->user?->name ?? '—' }}</p>
                        <p>{{ $rental->car?->brand }} {{ $rental->car?->model }} <span class="font-mono text-slate-500">({{ $rental->car?->plate_number }})</span></p>
                        <p class="text-slate-500">{{ $rental->start_date?->format('d M Y') }} – {{ $rental->end_date?->format('d M Y') }} ({{ $rental->total_days }}h)</p>
                    </div>
                    <div class="pt-1 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-sm font-bold text-slate-900">Rp {{ number_format($rental->grandTotal(), 0, ',', '.') }}</p>
                            @if ((float) $rental->late_fee > 0)
                                <p class="text-[11px] text-red-600 font-semibold">+ Denda Rp {{ number_format((float) $rental->late_fee, 0, ',', '.') }}</p>
                            @endif
                        </div>
                        @permission('rentals.manage_all')
                            <a href="{{ route('rentals.show', $rental) }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-semibold transition">
                                Detail
                            </a>
                        @endpermission
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">
                    Belum ada transaksi penyewaan tercatat.
                </div>
            @endforelse
        </div>

        <!-- Desktop & Tablet Table (md+) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3">Kode Booking</th>
                        <th class="px-5 py-3">Penyewa</th>
                        <th class="px-5 py-3">Armada</th>
                        <th class="px-5 py-3">Jadwal Sewa</th>
                        <th class="px-5 py-3 text-right">Total Akhir</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        @permission('rentals.manage_all')
                            <th class="px-5 py-3 text-right">Aksi</th>
                        @endpermission
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentRentals as $rental)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-slate-900 whitespace-nowrap">
                                {{ $rental->booking_code }}
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $rental->user?->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $rental->user?->email }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $rental->car?->brand }} {{ $rental->car?->model }}</p>
                                <p class="text-xs text-slate-500 font-mono">{{ $rental->car?->plate_number }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                {{ $rental->start_date?->format('d M Y') }} – {{ $rental->end_date?->format('d M Y') }}
                                <span class="text-slate-400">({{ $rental->total_days }}h)</span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <p class="font-bold text-slate-900">Rp {{ number_format($rental->grandTotal(), 0, ',', '.') }}</p>
                                @if ((float) $rental->late_fee > 0)
                                    <p class="text-[11px] text-red-600 font-semibold">+ Denda Rp {{ number_format((float) $rental->late_fee, 0, ',', '.') }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $rental->statusBadgeClass() }}">
                                    {{ $rental->statusLabel() }}
                                </span>
                            </td>
                            @permission('rentals.manage_all')
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('rentals.show', $rental) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-semibold transition">
                                        Detail
                                    </a>
                                </td>
                            @endpermission
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                                Belum ada transaksi penyewaan tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($user?->role?->isSuperAdmin())
        <!-- Active Role RBAC Summary (Khusus Super Admin) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">
                    Hak Akses Aktif Role {{ $user->role?->name }} ({{ count($activePermissions) }} Izin)
                </p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($activePermissions as $slug)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-indigo-50 border border-indigo-200 text-indigo-700 font-mono text-[11px] font-semibold">
                            {{ $slug }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @permission('cars.read')
                    <a href="{{ route('cars.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-700 transition">
                        Armada Mobil
                    </a>
                @endpermission
                @permission('rbac.manage')
                    <a href="{{ route('rbac.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-xs font-semibold text-white transition">
                        Manajemen RBAC
                    </a>
                @endpermission
            </div>
        </div>
    @endif
</div>
@endsection
