<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $validStatuses = ['pending', 'confirmed', 'ongoing', 'returned', 'cancelled'];

        $rentals = Rental::with(['user', 'car.category', 'verifier'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        })
                        ->orWhereHas('car', function ($carQuery) use ($search) {
                            $carQuery->where('brand', 'like', "%{$search}%")
                                ->orWhere('model', 'like', "%{$search}%")
                                ->orWhere('plate_number', 'like', "%{$search}%");
                        });
                });
            })
            ->when(in_array($status, $validStatuses, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Rental::count(),
            'pending' => Rental::where('status', 'pending')->count(),
            'confirmed' => Rental::where('status', 'confirmed')->count(),
            'ongoing' => Rental::where('status', 'ongoing')->count(),
            'returned' => Rental::where('status', 'returned')->count(),
            'cancelled' => Rental::where('status', 'cancelled')->count(),
        ];

        return view('rentals.index', compact('rentals', 'counts', 'search', 'status'));
    }

    public function show(Rental $rental): View
    {
        $rental->load(['user', 'car.category', 'verifier']);

        return view('rentals.show', compact('rental'));
    }

    /**
     * Verifikasi / Confirm: pending -> confirmed, verified_by = auth()->id(), cars.status = 'rented'
     */
    public function confirm(Request $request, Rental $rental): RedirectResponse
    {
        $result = DB::transaction(function () use ($request, $rental) {
            $lockedRental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();

            if ($lockedRental->status !== 'pending') {
                return ['ok' => false, 'message' => 'Hanya transaksi berstatus Pending yang dapat diverifikasi.'];
            }

            $lockedCar = Car::whereKey($lockedRental->car_id)->lockForUpdate()->firstOrFail();

            if ($lockedCar->status !== 'available') {
                return [
                    'ok' => false,
                    'message' => "Konfirmasi ditolak: unit {$lockedCar->brand} {$lockedCar->model} ({$lockedCar->plate_number}) saat ini berstatus {$lockedCar->status}.",
                ];
            }

            $lockedRental->update([
                'status' => 'confirmed',
                'verified_by' => $request->user()->id,
            ]);

            $lockedCar->update([
                'status' => 'rented',
            ]);

            return [
                'ok' => true,
                'message' => "Transaksi {$lockedRental->booking_code} berhasil dikonfirmasi. Status mobil diubah menjadi Rented.",
            ];
        });

        return redirect()
            ->route('rentals.show', $rental)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Tolak / Cancel: pending (atau confirmed sebelum serah terima) -> cancelled, pastikan cars.status = 'available'
     */
    public function cancel(Request $request, Rental $rental): RedirectResponse
    {
        $result = DB::transaction(function () use ($request, $rental) {
            $lockedRental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();

            if (! in_array($lockedRental->status, ['pending', 'confirmed'], true)) {
                return ['ok' => false, 'message' => 'Hanya transaksi berstatus Pending atau Terkonfirmasi yang dapat dibatalkan.'];
            }

            $lockedCar = Car::whereKey($lockedRental->car_id)->lockForUpdate()->first();

            $lockedRental->update([
                'status' => 'cancelled',
                'verified_by' => $lockedRental->verified_by ?? $request->user()->id,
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

            return [
                'ok' => true,
                'message' => "Transaksi {$lockedRental->booking_code} telah dibatalkan dan status mobil dipastikan Available.",
            ];
        });

        return redirect()
            ->route('rentals.show', $rental)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Serahkan Unit: confirmed -> ongoing
     */
    public function handover(Rental $rental): RedirectResponse
    {
        $result = DB::transaction(function () use ($rental) {
            $lockedRental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();

            if ($lockedRental->status !== 'confirmed') {
                return ['ok' => false, 'message' => 'Serah terima unit hanya dapat dilakukan pada transaksi berstatus Terkonfirmasi.'];
            }

            $lockedCar = Car::whereKey($lockedRental->car_id)->lockForUpdate()->first();

            $lockedRental->update([
                'status' => 'ongoing',
            ]);

            if ($lockedCar && $lockedCar->status !== 'rented') {
                $lockedCar->update(['status' => 'rented']);
            }

            return [
                'ok' => true,
                'message' => "Unit kendaraan pada transaksi {$lockedRental->booking_code} telah diserahkan. Status transaksi kini Sedang Disewa (Ongoing).",
            ];
        });

        return redirect()
            ->route('rentals.show', $rental)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Proses Pengembalian: ongoing -> returned, hitung denda otomatis jika actual_return_date > end_date, cars.status = 'available'
     */
    public function processReturn(Request $request, Rental $rental): RedirectResponse
    {
        $minDate = $rental->start_date->toDateString();

        $validated = $request->validate([
            'actual_return_date' => ['required', 'date', "after_or_equal:{$minDate}"],
        ], [
            'actual_return_date.required' => 'Tanggal pengembalian aktual wajib diisi.',
            'actual_return_date.date' => 'Format tanggal pengembalian tidak valid.',
            'actual_return_date.after_or_equal' => 'Tanggal pengembalian tidak boleh lebih awal dari tanggal mulai sewa.',
        ]);

        $result = DB::transaction(function () use ($rental, $validated) {
            $lockedRental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();

            if ($lockedRental->status !== 'ongoing') {
                return ['ok' => false, 'message' => 'Pengembalian hanya dapat diproses pada transaksi berstatus Sedang Disewa (Ongoing).'];
            }

            $lockedCar = Car::whereKey($lockedRental->car_id)->lockForUpdate()->firstOrFail();

            $actualReturnDate = Carbon::parse($validated['actual_return_date'])->startOfDay();
            $endDate = $lockedRental->end_date->copy()->startOfDay();

            $lateDays = $actualReturnDate->gt($endDate)
                ? (int) $endDate->diffInDays($actualReturnDate)
                : 0;
            $lateFee = round($lateDays * (float) $lockedCar->price_per_day, 2);

            $lockedRental->update([
                'actual_return_date' => $actualReturnDate->toDateString(),
                'late_fee' => $lateFee,
                'status' => 'returned',
            ]);

            $lockedCar->update([
                'status' => 'available',
            ]);

            $feeInfo = $lateDays > 0
                ? "Terlambat {$lateDays} hari — denda otomatis: Rp " . number_format($lateFee, 0, ',', '.') . '.'
                : 'Tepat waktu (tidak ada denda keterlambatan).';

            return [
                'ok' => true,
                'message' => "Pengembalian transaksi {$lockedRental->booking_code} selesai. {$feeInfo} Status mobil kini kembali Available.",
            ];
        });

        return redirect()
            ->route('rentals.show', $rental)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Hapus Transaksi (dilindungi middleware terpisah permission:rentals.delete)
     */
    public function destroy(Rental $rental): RedirectResponse
    {
        $bookingCode = $rental->booking_code;
        $proofPath = null;

        DB::transaction(function () use ($rental, &$proofPath) {
            $lockedRental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();
            $lockedCar = Car::whereKey($lockedRental->car_id)->lockForUpdate()->first();
            $wasActive = in_array($lockedRental->status, ['confirmed', 'ongoing'], true);
            $proofPath = $lockedRental->payment_proof;

            $lockedRental->delete();

            if ($wasActive && $lockedCar) {
                $hasOtherActiveRental = Rental::where('car_id', $lockedCar->id)
                    ->whereIn('status', ['confirmed', 'ongoing'])
                    ->exists();

                if (! $hasOtherActiveRental && $lockedCar->status !== 'maintenance') {
                    $lockedCar->update(['status' => 'available']);
                }
            }
        });

        if ($proofPath && str_starts_with($proofPath, 'uploads/payments/')) {
            $fullPath = public_path($proofPath);
            if (File::exists($fullPath) && File::isFile($fullPath)) {
                File::delete($fullPath);
            }
        }

        return redirect()
            ->route('rentals.index')
            ->with('success', "Data transaksi {$bookingCode} berhasil dihapus.");
    }
}
