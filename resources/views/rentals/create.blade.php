@extends('layouts.app')

@section('title', 'Pesan Mobil — ' . $car->brand . ' ' . $car->model)
@section('page-title', 'Formulir Pemesanan Sewa Mobil')
@section('page-subtitle', 'Tentukan tanggal sewa dan cek estimasi biaya secara langsung sebelum mengirim pesanan')

@section('content')
@php
    $today = now()->toDateString();
    $defaultStart = old('start_date', $today);
    $defaultEnd = old('end_date', $today);
    $hasPhoto = $car->image_path && file_exists(public_path($car->image_path));
@endphp

<div class="max-w-5xl mx-auto space-y-5">
    <a href="{{ route('catalog.index') }}"
       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
        &larr; Kembali ke Katalog Mobil
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Car Summary -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="h-52 bg-slate-100 flex items-center justify-center overflow-hidden border-b border-slate-100">
                @if ($hasPhoto)
                    <img src="{{ asset($car->image_path) }}" alt="{{ $car->brand }} {{ $car->model }}" class="w-full h-full object-cover">
                @else
                    <div class="text-center text-slate-400 p-6">
                        <svg class="w-12 h-12 mx-auto mb-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h8M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M5 11h14M5 11v6a1 1 0 001 1h1a1 1 0 001-1v-1h8v1a1 1 0 001 1h1a1 1 0 001-1v-6"/>
                        </svg>
                        <p class="text-xs font-medium">{{ $car->brand }} {{ $car->model }}</p>
                    </div>
                @endif
            </div>

            <div class="p-5 space-y-4">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                            {{ $car->category?->name ?? 'Umum' }}
                        </span>
                        <h2 class="text-xl font-bold text-slate-900">{{ $car->brand }} {{ $car->model }}</h2>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Available
                    </span>
                </div>

                <div class="text-2xl font-bold text-indigo-700">
                    Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}
                    <span class="text-xs font-medium text-slate-500">/ hari</span>
                </div>

                <dl class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-100 text-xs">
                    <div>
                        <dt class="text-slate-500">Nomor Plat</dt>
                        <dd class="font-mono font-semibold text-slate-800 mt-0.5">{{ $car->plate_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Tahun</dt>
                        <dd class="font-semibold text-slate-800 mt-0.5">{{ $car->year }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Transmisi</dt>
                        <dd class="font-semibold text-slate-800 mt-0.5">{{ $car->transmission }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Kapasitas</dt>
                        <dd class="font-semibold text-slate-800 mt-0.5">{{ $car->seats }} Kursi</dd>
                    </div>
                </dl>

                <div class="rounded-xl bg-amber-50 border border-amber-200 p-3.5 text-xs text-amber-900 space-y-1">
                    <p class="font-semibold">Ketentuan Sewa &amp; Denda:</p>
                    <p>Durasi sewa dihitung inklusif (<code class="font-mono">selisih hari + 1</code>). Keterlambatan pengembalian melewati tanggal selesai dikenakan denda sebesar <strong>Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}/hari</strong>.</p>
                </div>
            </div>
        </div>

        <!-- Right: Booking Form + Live Price Calculator -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 lg:p-8">
            <h3 class="text-lg font-bold text-slate-900 mb-1">Detail Pemesanan</h3>
            <p class="text-xs text-slate-500 mb-6">
                Penyewa: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
            </p>

            <form method="POST" action="{{ route('rentals.store', $car) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tanggal Mulai Sewa <span class="text-red-500">*</span>
                        </label>
                        <input id="start_date" name="start_date" type="date" required
                               min="{{ $today }}" value="{{ $defaultStart }}"
                               class="w-full rounded-xl border @error('start_date') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('start_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tanggal Selesai Sewa <span class="text-red-500">*</span>
                        </label>
                        <input id="end_date" name="end_date" type="date" required
                               min="{{ $today }}" value="{{ $defaultEnd }}"
                               class="w-full rounded-xl border @error('end_date') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('end_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Live Price Calculation Box -->
                <div class="rounded-2xl bg-indigo-50 border border-indigo-200 p-5 space-y-3">
                    <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-indigo-800">
                        <span>Estimasi Biaya Sewa (Live)</span>
                        <span class="px-2 py-0.5 rounded bg-white border border-indigo-200 font-mono text-[11px]">Status Awal: PENDING</span>
                    </div>

                    <div id="date-warning" class="hidden rounded-lg bg-red-100 border border-red-300 px-3 py-2 text-xs font-semibold text-red-700">
                        Tanggal selesai tidak boleh lebih awal dari tanggal mulai sewa.
                    </div>

                    <div class="space-y-2 text-sm text-slate-700">
                        <div class="flex items-center justify-between">
                            <span>Tarif Harian</span>
                            <span class="font-semibold">Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Durasi Sewa (inklusif)</span>
                            <span id="live-days" class="font-bold text-slate-900">1 Hari</span>
                        </div>
                        <div class="pt-2.5 border-t border-indigo-200 flex items-center justify-between text-base font-bold text-indigo-900">
                            <span>Estimasi Total Harga</span>
                            <span id="live-total">Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea id="notes" name="notes" rows="2" maxlength="500"
                              placeholder="Contoh: Rencana pengambilan unit pukul 09.00 WIB..."
                              class="w-full rounded-xl border @error('notes') border-red-400 @else border-slate-300 @enderror px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="payment_proof" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Upload Bukti Pembayaran (Opsional saat pesan, bisa menyusul di Riwayat Sewa)
                    </label>
                    <input id="payment_proof" name="payment_proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf"
                           class="w-full rounded-xl border @error('payment_proof') border-red-400 @else border-slate-300 @enderror bg-white px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-1 text-xs text-slate-500">Format: JPG, JPEG, PNG, WEBP, atau PDF (Maks. 2MB).</p>
                    @error('payment_proof')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3">
                    <button id="btn-submit-booking" type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                        Buat Pesanan Sewa
                    </button>
                    <a href="{{ route('catalog.index') }}"
                       class="w-full sm:w-auto text-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        const pricePerDay = {{ (float) $car->price_per_day }};
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const daysEl = document.getElementById('live-days');
        const totalEl = document.getElementById('live-total');
        const warningEl = document.getElementById('date-warning');
        const submitBtn = document.getElementById('btn-submit-booking');

        function formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount));
        }

        function parseLocalDate(value) {
            if (!value) return null;
            const parts = value.split('-').map(Number);
            if (parts.length !== 3) return null;
            return new Date(parts[0], parts[1] - 1, parts[2]);
        }

        function recalculate() {
            const start = parseLocalDate(startInput.value);
            const end = parseLocalDate(endInput.value);

            if (startInput.value) {
                endInput.min = startInput.value;
            }

            if (!start || !end) {
                daysEl.textContent = '-';
                totalEl.textContent = formatRupiah(0);
                return;
            }

            const diffMs = end.getTime() - start.getTime();
            const diffDays = Math.round(diffMs / 86400000);

            if (diffDays < 0) {
                warningEl.classList.remove('hidden');
                daysEl.textContent = 'Tanggal tidak valid';
                totalEl.textContent = formatRupiah(0);
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                return;
            }

            warningEl.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');

            const totalDays = diffDays + 1;
            const totalPrice = totalDays * pricePerDay;

            daysEl.textContent = totalDays + ' Hari';
            totalEl.textContent = formatRupiah(totalPrice);
        }

        startInput.addEventListener('change', function () {
            if (endInput.value && endInput.value < startInput.value) {
                endInput.value = startInput.value;
            }
            recalculate();
        });
        endInput.addEventListener('change', recalculate);

        recalculate();
    })();
</script>
@endsection
