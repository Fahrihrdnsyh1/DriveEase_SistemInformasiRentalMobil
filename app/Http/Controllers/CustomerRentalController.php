<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerRentalController extends Controller
{
    public function create(Car $car): View|RedirectResponse
    {
        if ($car->status !== 'available') {
            return redirect()
                ->route('catalog.index')
                ->with('error', "Maaf, unit {$car->brand} {$car->model} sedang berstatus {$car->status} dan belum dapat disewa.");
        }

        $car->load('category');

        return view('rentals.create', compact('car'));
    }

    public function store(Request $request, Car $car): RedirectResponse
    {
        $today = Carbon::today()->toDateString();

        $validated = $request->validate([
            'start_date' => ['required', 'date', "after_or_equal:{$today}"],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ], [
            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'start_date.date' => 'Format tanggal mulai sewa tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa minimal hari ini.',
            'end_date.required' => 'Tanggal selesai sewa wajib diisi.',
            'end_date.date' => 'Format tanggal selesai sewa tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai sewa tidak boleh lebih awal dari tanggal mulai.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
            'payment_proof.file' => 'Bukti pembayaran harus berupa berkas yang valid.',
            'payment_proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, WEBP, atau PDF.',
            'payment_proof.max' => 'Ukuran bukti pembayaran maksimal 2MB (2048 KB).',
        ]);

        $uploadedProofPath = null;

        try {
            $rental = DB::transaction(function () use ($request, $car, $validated, &$uploadedProofPath) {
                $lockedCar = Car::whereKey($car->id)->lockForUpdate()->firstOrFail();

                if ($lockedCar->status !== 'available') {
                    return null;
                }

                // Hitung ulang di backend (jangan percaya input client)
                $startDate = Carbon::parse($validated['start_date'])->startOfDay();
                $endDate = Carbon::parse($validated['end_date'])->startOfDay();
                $totalDays = (int) $startDate->diffInDays($endDate) + 1;
                $totalPrice = round($totalDays * (float) $lockedCar->price_per_day, 2);

                if ($request->hasFile('payment_proof')) {
                    $uploadedProofPath = $this->storePaymentProof($request->file('payment_proof'));
                }

                return Rental::create([
                    'booking_code' => $this->generateUniqueBookingCode(),
                    'user_id' => $request->user()->id,
                    'car_id' => $lockedCar->id,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'total_days' => $totalDays,
                    'total_price' => $totalPrice,
                    'late_fee' => 0,
                    'payment_proof' => $uploadedProofPath,
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                ]);
            });
        } catch (\Throwable $e) {
            if ($uploadedProofPath) {
                $this->deletePaymentProofFile($uploadedProofPath);
            }
            throw $e;
        }

        if (! $rental) {
            return redirect()
                ->route('catalog.index')
                ->with('error', "Maaf, unit {$car->brand} {$car->model} baru saja tidak tersedia untuk disewa.");
        }

        return redirect()
            ->route('my-rentals.index')
            ->with('success', "Pesanan sewa berhasil dibuat dengan kode booking {$rental->booking_code}. Silakan unggah bukti pembayaran (jika belum) dan tunggu verifikasi staff.");
    }

    public function myRentals(Request $request): View
    {
        $userId = $request->user()->id;

        $rentals = Rental::with(['car.category', 'verifier'])
            ->where('user_id', $userId)
            ->latest('id')
            ->paginate(10);

        $summary = [
            'total' => Rental::where('user_id', $userId)->count(),
            'pending' => Rental::where('user_id', $userId)->where('status', 'pending')->count(),
            'active' => Rental::where('user_id', $userId)->whereIn('status', ['confirmed', 'ongoing'])->count(),
            'returned' => Rental::where('user_id', $userId)->where('status', 'returned')->count(),
        ];

        return view('rentals.my-rentals', compact('rentals', 'summary'));
    }

    public function uploadPaymentProof(Request $request, Rental $rental): RedirectResponse
    {
        if ($rental->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berwenang mengubah bukti pembayaran milik pengguna lain.');
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ], [
            'payment_proof.required' => 'File bukti pembayaran wajib dipilih.',
            'payment_proof.file' => 'Bukti pembayaran harus berupa berkas yang valid.',
            'payment_proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, WEBP, atau PDF.',
            'payment_proof.max' => 'Ukuran bukti pembayaran maksimal 2MB (2048 KB).',
        ]);

        $newProofPath = null;
        $oldProofPath = null;

        try {
            $updated = DB::transaction(function () use ($rental, $validated, &$newProofPath, &$oldProofPath) {
                $lockedRental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();

                if ($lockedRental->status !== 'pending') {
                    return false;
                }

                $oldProofPath = $lockedRental->payment_proof;
                $newProofPath = $this->storePaymentProof($validated['payment_proof']);

                $lockedRental->update([
                    'payment_proof' => $newProofPath,
                ]);

                return true;
            });
        } catch (\Throwable $e) {
            if ($newProofPath) {
                $this->deletePaymentProofFile($newProofPath);
            }
            throw $e;
        }

        if (! $updated) {
            return redirect()
                ->route('my-rentals.index')
                ->with('error', 'Bukti pembayaran hanya dapat diunggah atau diperbarui saat pesanan masih berstatus Pending.');
        }

        if ($oldProofPath) {
            $this->deletePaymentProofFile($oldProofPath);
        }

        return redirect()
            ->route('my-rentals.index')
            ->with('success', "Bukti pembayaran untuk pesanan {$rental->booking_code} berhasil diunggah.");
    }

    public function cancel(Request $request, Rental $rental): RedirectResponse
    {
        if ($rental->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berwenang membatalkan pesanan milik pengguna lain.');
        }

        $cancelled = DB::transaction(function () use ($rental) {
            $lockedRental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();

            if ($lockedRental->status !== 'pending') {
                return false;
            }

            $lockedCar = Car::whereKey($lockedRental->car_id)->lockForUpdate()->first();

            $lockedRental->update([
                'status' => 'cancelled',
            ]);

            if ($lockedCar) {
                $hasOtherActiveRental = Rental::where('car_id', $lockedCar->id)
                    ->where('id', '!=', $lockedRental->id)
                    ->whereIn('status', ['confirmed', 'ongoing'])
                    ->exists();

                if (! $hasOtherActiveRental && $lockedCar->status !== 'maintenance') {
                    $lockedCar->update(['status' => 'available']);
                }
            }

            return true;
        });

        if (! $cancelled) {
            return redirect()
                ->route('my-rentals.index')
                ->with('error', 'Hanya pesanan berstatus Pending yang dapat dibatalkan oleh penyewa.');
        }

        return redirect()
            ->route('my-rentals.index')
            ->with('success', "Pesanan {$rental->booking_code} berhasil dibatalkan.");
    }

    private function generateUniqueBookingCode(): string
    {
        $datePrefix = 'RNT-' . now()->format('Ymd') . '-';

        do {
            $code = $datePrefix . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
        } while (Rental::where('booking_code', $code)->exists());

        return $code;
    }

    private function storePaymentProof(UploadedFile $file): string
    {
        $directory = public_path('uploads/payments');
        File::ensureDirectoryExists($directory);

        $detectedExt = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $extension = in_array($detectedExt, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true) ? $detectedExt : 'jpg';
        $filename = 'proof_' . date('YmdHis') . '_' . Str::random(8) . '.' . $extension;

        $file->move($directory, $filename);

        return 'uploads/payments/' . $filename;
    }

    private function deletePaymentProofFile(string $relativePath): void
    {
        if (! str_starts_with($relativePath, 'uploads/payments/')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
