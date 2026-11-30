<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isStaffOrAdmin()) {
            return redirect()->route('catalog.index');
        }

        $stats = [
            'total_cars' => Car::count(),
            'available_cars' => Car::where('status', 'available')->count(),
            'rented_cars' => Car::where('status', 'rented')->count(),
            'maintenance_cars' => Car::where('status', 'maintenance')->count(),
            'pending_rentals' => Rental::where('status', 'pending')->count(),
            'active_rentals' => Rental::whereIn('status', ['confirmed', 'ongoing'])->count(),
            'returned_rentals' => Rental::where('status', 'returned')->count(),
            'total_revenue' => (float) Rental::where('status', 'returned')
                ->selectRaw('COALESCE(SUM(total_price + late_fee), 0) as revenue')
                ->value('revenue'),
            'total_late_fees' => (float) Rental::where('status', 'returned')
                ->selectRaw('COALESCE(SUM(late_fee), 0) as fees')
                ->value('fees'),
        ];

        $recentRentals = Rental::with(['user', 'car'])
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentRentals'));
    }
}
