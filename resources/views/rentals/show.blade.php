@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $rental->booking_code)
@section('page-title', 'Detail Transaksi: ' . $rental->booking_code)
@section('page-subtitle', 'Verifikasi pembayaran, pantau status armada, dan proses pengembalian')

@section('content')
@php
    $hasProof = $rental->payment_proof && file_exists(public_path($rental->payment_proof));
    $defaultReturnDate = old('actual_return_date', now()->toDateString());
    if ($defaultReturnDate < $rental->start_date->toDateString()) {
        $defaultReturnDate = $rental->start_date->toDateString();
    }
@endphp

<div class="space-y-6">
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('rentals.index') }}"
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
            &larr; Kembali ke Daftar Transaksi
        </a>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold border {{ $rental->statusBadgeClass() }}">
                Status: {{ $rental->statusLabel() }}
            </span>

            @permission('rentals.delete')
                <form method="POST" action="{{ route('rentals.destroy', $rental) }}"
                      onsubmit="return confirm('Yakin ingin menghapus permanen transaksi {{ $rental->booking_code }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                        Hapus Transaksi
                    </button>
                </form>
            @endpermission
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left 7 Columns: Transaction Details & Payment Proof Preview -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Info Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kode Booking</p>
                        <h2 class="text-xl font-bold font-mono text-slate-900 mt-0.5">{{ $rental->booking_code }}</h2>
                    </div>
                    <div class="text-right text-xs text-slate-500">
                        <p>Dibuat: {{ $rental->created_at?->format('d M Y H:i') }}</p>
                        @if ($rental->verifier)
                            <p class="text-indigo-700 font-semibold mt-0.5">Diverifikasi oleh: {{ $rental->verifier->name }}</p>
                        @endif
                    </div>
                </div>

                <!-- Customer & Car Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Data Penyewa</p>
                        <p class="font-bold text-slate-900">{{ $rental->user?->name ?? '—' }}</p>
                        <p class="text-xs text-slate-600">{{ $rental->user?->email }}</p>
                        <p class="text-xs text-slate-600">HP: {{ $rental->user?->phone ?: '—' }}</p>
                        @if ($rental->user?->address)
                            <p class="text-xs text-slate-500">{{ $rental->user->address }}</p>
                        @endif
                    </div>

                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Data Armada</p>
                        <p class="font-bold text-slate-900">{{ $rental->car?->brand }} {{ $rental->car?->model }}</p>
                        <p class="text-xs font-mono text-slate-700">Plat: {{ $rental->car?->plate_number }}</p>
                        <p class="text-xs text-slate-600">
                            {{ $rental->car?->category?->name }} • {{ $rental->car?->transmission }} • {{ $rental->car?->seats }} Kursi
                        </p>
                        <p class="text-xs text-slate-600">
                            Status Mobil Saat Ini:
                            <span class="font-semibold uppercase text-indigo-700">{{ $rental->car?->status }}</span>
                        </p>
                    </div>
                </div>

                <!-- Dates & Cost Table -->
                <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 text-sm">
                    <div class="px-4 py-3 flex flex-col sm:flex-row sm:justify-between gap-0.5">
                        <span class="text-slate-600">Periode Sewa</span>
                        <span class="font-semibold text-slate-900">
                            {{ $rental->start_date?->format('d M Y') }} s/d {{ $rental->end_date?->format('d M Y') }} ({{ $rental->total_days }} hari)
                        </span>
                    </div>
                    <div class="px-4 py-3 flex flex-col sm:flex-row sm:justify-between gap-0.5">
                        <span class="text-slate-600">Tanggal Pengembalian Aktual</span>
                        <span class="font-semibold text-slate-900">
                            {{ $rental->actual_return_date ? $rental->actual_return_date->format('d M Y') : 'Belum dikembalikan' }}
                        </span>
                    </div>
                    <div class="px-4 py-3 flex flex-col sm:flex-row sm:justify-between gap-0.5">
                        <span class="text-slate-600">Tarif Harian Armada</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format((float) $rental->car?->price_per_day, 0, ',', '.') }} / hari</span>
                    </div>
                    <div class="px-4 py-3 flex flex-col sm:flex-row sm:justify-between gap-0.5">
                        <span class="text-slate-600">Subtotal Biaya Sewa</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format((float) $rental->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="px-4 py-3 flex flex-col sm:flex-row sm:justify-between gap-0.5">
                        <span class="text-slate-600">Denda Keterlambatan</span>
                        <span class="font-semibold {{ (float) $rental->late_fee > 0 ? 'text-red-600' : 'text-slate-900' }}">
                            Rp {{ number_format((float) $rental->late_fee, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="px-4 py-3.5 bg-indigo-50/70 flex flex-col sm:flex-row sm:justify-between gap-0.5 text-base font-bold text-indigo-900">
                        <span>Total Pembayaran Akhir</span>
                        <span>Rp {{ number_format($rental->grandTotal(), 0, ',', '.') }}</span>
                    </div>
                </div>

                @if ($rental->notes)
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-700">
                        <p class="font-semibold text-slate-900 mb-1">Catatan Penyewa:</p>
                        <p>{{ $rental->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Payment Proof Preview Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900">Pratinjau Bukti Pembayaran</h3>
                    @if ($hasProof)
                        <a href="{{ asset($rental->payment_proof) }}" target="_blank"
                           class="text-xs font-semibold text-indigo-600 hover:underline">
                            Buka di Tab Baru &nearr;
                        </a>
                    @endif
                </div>

                @if ($hasProof && ! $rental->isPaymentProofPdf())
                    <a href="{{ asset($rental->payment_proof) }}" target="_blank" class="block">
                        <img src="{{ asset($rental->payment_proof) }}"
                             alt="Bukti pembayaran {{ $rental->booking_code }}"
                             class="w-full max-h-96 object-contain rounded-xl border border-slate-200 bg-slate-50">
                    </a>
                @elseif ($hasProof && $rental->isPaymentProofPdf())
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-6 text-center space-y-3">
                        <p class="text-sm font-semibold text-slate-800">Bukti Pembayaran Berformat PDF</p>
                        <a href="{{ asset($rental->payment_proof) }}" target="_blank"
                           class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                            Buka Dokumen PDF &nearr;
                        </a>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500 text-sm">
                        Customer belum mengunggah bukti pembayaran untuk pesanan ini.
                    </div>
                @endif
            </div>
        </div>

        <!-- Right 5 Columns: Operational Workflow Actions -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Tindakan Operasional</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Seluruh perubahan status transaksi dan status mobil dieksekusi secara atomik melalui transaksi database.
                    </p>
                </div>

                @if ($rental->status === 'pending')
                    <div class="space-y-3">
                        <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-xs text-amber-900">
                            Periksa bukti pembayaran di sebelah kiri. Klik <strong>Verifikasi &amp; Konfirmasi</strong> untuk menyetujui pesanan dan mengubah status mobil menjadi <strong>Rented</strong>.
                        </div>

                        <form method="POST" action="{{ route('rentals.confirm', $rental) }}"
                              onsubmit="return confirm('Konfirmasi transaksi {{ $rental->booking_code }} dan ubah status mobil menjadi Rented?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                                ✓ Verifikasi &amp; Konfirmasi Pesanan
                            </button>
                        </form>

                        <form method="POST" action="{{ route('rentals.cancel', $rental) }}"
                              onsubmit="return confirm('Tolak dan batalkan pesanan {{ $rental->booking_code }}?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-xl border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-sm font-semibold transition">
                                ✕ Tolak / Batalkan Pesanan
                            </button>
                        </form>
                    </div>
                @elseif ($rental->status === 'confirmed')
                    <div class="space-y-3">
                        <div class="rounded-xl bg-sky-50 border border-sky-200 p-4 text-xs text-sky-900">
                            Pesanan telah terkonfirmasi. Klik <strong>Serahkan Unit</strong> saat kendaraan diambil oleh penyewa.
                        </div>

                        <form method="POST" action="{{ route('rentals.handover', $rental) }}"
                              onsubmit="return confirm('Tandai unit mobil telah diserahkan kepada penyewa (status menjadi Ongoing)?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                                Serahkan Unit (Ubah ke Ongoing) &rarr;
                            </button>
                        </form>

                        <form method="POST" action="{{ route('rentals.cancel', $rental) }}"
                              onsubmit="return confirm('Batalkan pesanan terkonfirmasi ini dan kembalikan status mobil ke Available?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-xl border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-sm font-semibold transition">
                                Batalkan Pesanan
                            </button>
                        </form>
                    </div>
                @elseif ($rental->status === 'ongoing')
                    <form method="POST" action="{{ route('rentals.return', $rental) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div class="rounded-xl bg-indigo-50 border border-indigo-200 p-4 text-xs text-indigo-900 space-y-1">
                            <p class="font-semibold">Form Pengembalian Armada &amp; Denda Otomatis</p>
                            <p>Batas akhir sewa: <strong>{{ $rental->end_date->format('d M Y') }}</strong>. Jika dikembalikan melewati batas tersebut, sistem otomatis menghitung <code class="font-mono">late_days × tarif_harian</code>.</p>
                        </div>

                        <div>
                            <label for="actual_return_date" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Tanggal Pengembalian Aktual <span class="text-red-500">*</span>
                            </label>
                            <input id="actual_return_date" name="actual_return_date" type="date" required
                                   min="{{ $rental->start_date->toDateString() }}"
                                   value="{{ $defaultReturnDate }}"
                                   class="w-full rounded-xl border @error('actual_return_date') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('actual_return_date')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Live Late Fee Preview -->
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-1.5 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-600">Keterlambatan</span>
                                <span id="return-late-days" class="font-bold text-slate-900">0 Hari</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-600">Estimasi Denda</span>
                                <span id="return-late-fee" class="font-bold text-red-600">Rp 0</span>
                            </div>
                            <div class="pt-2 border-t border-slate-200 flex justify-between text-sm font-bold text-indigo-900">
                                <span>Total Akhir</span>
                                <span id="return-grand-total">Rp {{ number_format((float) $rental->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <button type="submit"
                                onclick="return confirm('Selesaikan pengembalian unit dan kembalikan status mobil ke Available?');"
                                class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                            ✓ Selesaikan Pengembalian Unit
                        </button>
                    </form>
                @elseif ($rental->status === 'returned')
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-xs text-emerald-900 space-y-1">
                        <p class="font-bold">Transaksi Selesai</p>
                        <p>Kendaraan telah dikembalikan pada <strong>{{ $rental->actual_return_date?->format('d M Y') }}</strong> dan tercatat sebagai pendapatan sistem.</p>
                    </div>
                @else
                    <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-xs text-red-800 space-y-1">
                        <p class="font-bold">Transaksi Dibatalkan</p>
                        <p>Pesanan ini telah dibatalkan dan tidak lagi menahan ketersediaan armada.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($rental->status === 'ongoing')
<script>
    (function () {
        const endDateStr = @json($rental->end_date->toDateString());
        const pricePerDay = {{ (float) $rental->car->price_per_day }};
        const baseTotal = {{ (float) $rental->total_price }};

        const input = document.getElementById('actual_return_date');
        const lateDaysEl = document.getElementById('return-late-days');
        const lateFeeEl = document.getElementById('return-late-fee');
        const grandTotalEl = document.getElementById('return-grand-total');

        function formatRupiah(val) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val));
        }

        function parseLocal(str) {
            const p = str.split('-').map(Number);
            return new Date(p[0], p[1] - 1, p[2]);
        }

        function updateReturnPreview() {
            if (!input.value) return;
            const endDate = parseLocal(endDateStr);
            const actualDate = parseLocal(input.value);
            const diffDays = Math.round((actualDate.getTime() - endDate.getTime()) / 86400000);
            const lateDays = diffDays > 0 ? diffDays : 0;
            const lateFee = lateDays * pricePerDay;

            lateDaysEl.textContent = lateDays > 0 ? lateDays + ' Hari (Terlambat)' : '0 Hari (Tepat Waktu)';
            lateFeeEl.textContent = formatRupiah(lateFee);
            grandTotalEl.textContent = formatRupiah(baseTotal + lateFee);
        }

        input.addEventListener('change', updateReturnPreview);
        updateReturnPreview();
    })();
</script>
@endif
@endsection
