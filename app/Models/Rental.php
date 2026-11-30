<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'car_id',
        'verified_by',
        'start_date',
        'end_date',
        'actual_return_date',
        'total_days',
        'total_price',
        'late_fee',
        'payment_proof',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'actual_return_date' => 'date',
            'total_days' => 'integer',
            'total_price' => 'decimal:2',
            'late_fee' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class, 'car_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function grandTotal(): float
    {
        return (float) $this->total_price + (float) $this->late_fee;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'confirmed' => 'Terkonfirmasi',
            'ongoing' => 'Sedang Disewa',
            'returned' => 'Selesai (Dikembalikan)',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
            'confirmed' => 'bg-sky-50 text-sky-800 border-sky-200',
            'ongoing' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            'returned' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'cancelled' => 'bg-red-50 text-red-700 border-red-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function isPaymentProofPdf(): bool
    {
        return $this->payment_proof !== null
            && str_ends_with(strtolower($this->payment_proof), '.pdf');
    }
}
