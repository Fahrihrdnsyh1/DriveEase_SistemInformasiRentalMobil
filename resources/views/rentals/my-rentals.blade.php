@extends('layouts.app')

@section('title', 'Riwayat Sewa Saya')
@section('page-title', 'Riwayat Sewa Saya')
@section('page-subtitle', 'Pantau status pesanan, unggah bukti pembayaran, atau batalkan pesanan yang masih pending')

@section('content')
<div class="space-y-6">
    <!-- Personal Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pesanan</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Menunggu Verifikasi</p>
            <p class="text-2xl font-bold text-amber-700 mt-1">{{ $summary['pending'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Aktif / Berjalan</p>
            <p class="text-2xl font-bold text-indigo-700 mt-1">{{ $summary['active'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Selesai</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $summary['returned'] }}</p>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-base font-bold text-slate-900">Daftar Transaksi Anda</h2>
        @permission('cars.read')
            <a href="{{ route('catalog.index') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                + Pesan Mobil Lainnya
            </a>
        @endpermission
    </div>

    @if ($rentals->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3">
            <p class="text-base font-bold text-slate-800">Anda belum memiliki riwayat penyewaan.</p>
            <p class="text-sm text-slate-500">Telusuri katalog mobil untuk membuat pesanan pertama Anda.</p>
            @permission('cars.read')
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                    Buka Katalog Mobil &rarr;
                </a>
            @endpermission
        </div>
    @else
        <div class="space-y-4">
            @foreach ($rentals as $rental)
                @php
                    $hasProof = $rental->payment_proof && file_exists(public_path($rental->payment_proof));
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-4 sm:px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2.5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-mono text-sm font-bold text-slate-900">{{ $rental->booking_code }}</span>
                            <span class="text-xs text-slate-400">•</span>
                            <span class="text-xs text-slate-500">Dipesan {{ $rental->created_at?->format('d M Y H:i') }}</span>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $rental->statusBadgeClass() }}">
                            {{ $rental->statusLabel() }}
                        </span>
                    </div>

                    <div class="p-4 sm:p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 sm:gap-5 items-start">
                        <!-- Car & Dates -->
                        <div class="md:col-span-2 lg:col-span-5 space-y-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                                {{ $rental->car?->category?->name ?? 'Mobil' }}
                            </p>
                            <h3 class="text-lg font-bold text-slate-900">
                                {{ $rental->car?->brand }} {{ $rental->car?->model }}
                            </h3>
                            <p class="text-xs text-slate-500 font-mono">
                                Plat: {{ $rental->car?->plate_number }} • {{ $rental->car?->transmission }} • {{ $rental->car?->seats }} Kursi
                            </p>

                            <div class="pt-2 text-xs text-slate-600 space-y-1">
                                <p>
                                    <strong>Jadwal Sewa:</strong>
                                    {{ $rental->start_date?->format('d M Y') }} s/d {{ $rental->end_date?->format('d M Y') }}
                                    (<strong>{{ $rental->total_days }} hari</strong>)
                                </p>
                                @if ($rental->actual_return_date)
                                    <p>
                                        <strong>Tanggal Dikembalikan:</strong>
                                        {{ $rental->actual_return_date->format('d M Y') }}
                                    </p>
                                @endif
                                @if ($rental->notes)
                                    <p class="text-slate-500"><strong>Catatan:</strong> {{ $rental->notes }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Cost Summary -->
                        <div class="md:col-span-1 lg:col-span-3 bg-slate-50 rounded-xl border border-slate-200 p-4 space-y-1.5 text-xs">
                            <div class="flex justify-between text-slate-600">
                                <span>Biaya Sewa</span>
                                <span class="font-semibold text-slate-900">Rp {{ number_format((float) $rental->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Denda Keterlambatan</span>
                                <span class="font-semibold {{ (float) $rental->late_fee > 0 ? 'text-red-600' : 'text-slate-700' }}">
                                    Rp {{ number_format((float) $rental->late_fee, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="pt-2 border-t border-slate-200 flex justify-between text-sm font-bold text-indigo-700">
                                <span>Total Akhir</span>
                                <span>Rp {{ number_format($rental->grandTotal(), 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Payment Proof & Actions -->
                        <div class="md:col-span-1 lg:col-span-4 space-y-3">
                            <div class="rounded-xl border border-slate-200 p-3.5 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-slate-700">Bukti Pembayaran</span>
                                    @if ($hasProof)
                                        <a href="{{ asset($rental->payment_proof) }}" target="_blank"
                                           class="text-xs font-semibold text-indigo-600 hover:underline">
                                            Lihat File &nearr;
                                        </a>
                                    @else
                                        <span class="text-[11px] font-semibold text-amber-700">Belum diunggah</span>
                                    @endif
                                </div>

                                @if ($hasProof && ! $rental->isPaymentProofPdf())
                                    <a href="{{ asset($rental->payment_proof) }}" target="_blank" class="block">
                                        <img src="{{ asset($rental->payment_proof) }}" alt="Bukti bayar {{ $rental->booking_code }}"
                                             class="h-24 w-full object-cover rounded-lg border border-slate-200">
                                    </a>
                                @elseif ($hasProof && $rental->isPaymentProofPdf())
                                    <div class="rounded-lg bg-slate-50 border border-slate-200 px-3 py-2 text-xs text-slate-600 flex items-center justify-between">
                                        <span>Dokumen PDF terlampir</span>
                                        <a href="{{ asset($rental->payment_proof) }}" target="_blank" class="font-semibold text-indigo-600 hover:underline">Buka PDF</a>
                                    </div>
                                @endif

                                @if ($rental->status === 'pending')
                                    <form method="POST" action="{{ route('my-rentals.upload-proof', $rental) }}"
                                          enctype="multipart/form-data" class="space-y-2 pt-1">
                                        @csrf
                                        <input type="file" name="payment_proof" required accept=".jpg,.jpeg,.png,.webp,.pdf"
                                               class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                        <button type="submit"
                                                class="w-full py-1.5 px-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                                            {{ $hasProof ? 'Perbarui Bukti Bayar' : 'Upload Bukti Bayar' }}
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if ($rental->status === 'pending')
                                <form method="POST" action="{{ route('my-rentals.cancel', $rental) }}"
                                      onsubmit="return confirm('Yakin ingin membatalkan pesanan {{ $rental->booking_code }}?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="w-full py-2 px-3 rounded-xl border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-semibold transition">
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($rentals->hasPages())
            <div class="pt-2">
                {{ $rentals->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
