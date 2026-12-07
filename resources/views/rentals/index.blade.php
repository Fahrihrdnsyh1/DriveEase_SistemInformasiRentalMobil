@extends('layouts.app')

@section('title', 'Kelola Transaksi Sewa')
@section('page-title', 'Manajemen Transaksi Penyewaan')
@section('page-subtitle', 'Verifikasi pembayaran, serah terima armada, proses pengembalian, dan perhitungan denda otomatis')

@section('content')
<div class="space-y-6">
    <!-- Status Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2">
        @php
            $tabs = [
                '' => ['label' => 'Semua', 'count' => $counts['all']],
                'pending' => ['label' => 'Pending', 'count' => $counts['pending']],
                'confirmed' => ['label' => 'Terkonfirmasi', 'count' => $counts['confirmed']],
                'ongoing' => ['label' => 'Sedang Disewa', 'count' => $counts['ongoing']],
                'returned' => ['label' => 'Selesai', 'count' => $counts['returned']],
                'cancelled' => ['label' => 'Dibatalkan', 'count' => $counts['cancelled']],
            ];
        @endphp

        @foreach ($tabs as $key => $tab)
            <a href="{{ route('rentals.index', array_filter(['status' => $key, 'search' => $search])) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold border transition {{ $status === $key ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $status === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <form method="GET" action="{{ route('rentals.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
            <div class="sm:col-span-7">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari kode booking (RNT-...), nama penyewa, email, atau plat mobil..."
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="sm:col-span-3">
                <select name="status"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="ongoing" {{ $status === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="returned" {{ $status === 'returned' ? 'selected' : '' }}>Returned</option>
                    <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold transition">
                    Filter
                </button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route('rentals.index') }}"
                       class="px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-600 text-sm font-semibold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Rentals Table (Desktop) & Cards (Mobile/Tablet) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Mobile & Tablet Card View (< lg) -->
        <div class="lg:hidden divide-y divide-slate-100">
            @forelse ($rentals as $rental)
                @php
                    $hasProof = $rental->payment_proof && file_exists(public_path($rental->payment_proof));
                @endphp
                <div class="p-4 space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <a href="{{ route('rentals.show', $rental) }}" class="font-mono font-bold text-indigo-700 text-xs hover:underline">
                                {{ $rental->booking_code }}
                            </a>
                            <p class="text-[11px] text-slate-400">{{ $rental->created_at?->format('d M Y H:i') }}</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $rental->statusBadgeClass() }}">
                            {{ $rental->statusLabel() }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <div class="rounded-xl bg-slate-50 p-2.5">
                            <p class="text-[10px] uppercase font-bold text-slate-400">Penyewa</p>
                            <p class="font-semibold text-slate-900">{{ $rental->user?->name ?? '—' }}</p>
                            <p class="text-slate-500 truncate">{{ $rental->user?->email }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-2.5">
                            <p class="text-[10px] uppercase font-bold text-slate-400">Armada</p>
                            <p class="font-semibold text-slate-900">{{ $rental->car?->brand }} {{ $rental->car?->model }}</p>
                            <p class="font-mono text-slate-500">{{ $rental->car?->plate_number }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="text-slate-600">
                            {{ $rental->start_date?->format('d M Y') }} – {{ $rental->end_date?->format('d M Y') }}
                            <span class="text-slate-400">({{ $rental->total_days }} hari)</span>
                        </div>
                        @if ($hasProof)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Ada Bukti
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500">
                                Belum Ada Bukti
                            </span>
                        @endif
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-sm font-bold text-slate-900">Rp {{ number_format($rental->grandTotal(), 0, ',', '.') }}</p>
                            @if ((float) $rental->late_fee > 0)
                                <p class="text-[11px] text-red-600 font-semibold">+ Denda Rp {{ number_format((float) $rental->late_fee, 0, ',', '.') }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('rentals.show', $rental) }}"
                               class="inline-flex items-center px-3.5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                                Detail / Proses
                            </a>
                            @permission('rentals.delete')
                                <form method="POST" action="{{ route('rentals.destroy', $rental) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus permanen transaksi {{ $rental->booking_code }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-2 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            @endpermission
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Tidak ada data transaksi yang sesuai dengan filter saat ini.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table (lg+) -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3.5">Kode Booking</th>
                        <th class="px-4 py-3.5">Penyewa</th>
                        <th class="px-4 py-3.5">Armada</th>
                        <th class="px-4 py-3.5">Jadwal Sewa</th>
                        <th class="px-4 py-3.5 text-right">Total &amp; Denda</th>
                        <th class="px-4 py-3.5 text-center">Bukti Bayar</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rentals as $rental)
                        @php
                            $hasProof = $rental->payment_proof && file_exists(public_path($rental->payment_proof));
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <a href="{{ route('rentals.show', $rental) }}" class="font-mono font-bold text-indigo-700 hover:underline text-xs">
                                    {{ $rental->booking_code }}
                                </a>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $rental->created_at?->format('d M Y H:i') }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $rental->user?->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $rental->user?->email }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $rental->car?->brand }} {{ $rental->car?->model }}</p>
                                <p class="text-xs text-slate-500 font-mono">{{ $rental->car?->plate_number }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700 whitespace-nowrap">
                                <p>{{ $rental->start_date?->format('d M Y') }} – {{ $rental->end_date?->format('d M Y') }}</p>
                                <p class="text-slate-500">{{ $rental->total_days }} hari</p>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <p class="font-bold text-slate-900">Rp {{ number_format($rental->grandTotal(), 0, ',', '.') }}</p>
                                @if ((float) $rental->late_fee > 0)
                                    <p class="text-[11px] text-red-600 font-semibold">
                                        + Denda Rp {{ number_format((float) $rental->late_fee, 0, ',', '.') }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if ($hasProof)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Ada Bukti
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500">
                                        Belum Ada
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $rental->statusBadgeClass() }}">
                                    {{ $rental->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('rentals.show', $rental) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                                        Detail / Proses
                                    </a>

                                    @permission('rentals.delete')
                                        <form method="POST" action="{{ route('rentals.destroy', $rental) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus permanen transaksi {{ $rental->booking_code }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endpermission
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-slate-500">
                                Tidak ada data transaksi yang sesuai dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rentals->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $rentals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
