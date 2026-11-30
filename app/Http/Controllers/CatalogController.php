<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = (string) $request->query('category_id', '');
        $onlyAvailable = $request->boolean('available_only');

        $cars = Car::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhere('plate_number', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== '', function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($onlyAvailable, function ($query) {
                $query->where('status', 'available');
            })
            ->orderByRaw("CASE WHEN status = 'available' THEN 0 WHEN status = 'rented' THEN 1 ELSE 2 END")
            ->orderBy('price_per_day')
            ->paginate(9)
            ->withQueryString();

        $categories = CarCategory::withCount('cars')->orderBy('name')->get();
        $availableCount = Car::where('status', 'available')->count();
        $totalCount = Car::count();

        return view('catalog.index', compact(
            'cars',
            'categories',
            'search',
            'categoryId',
            'onlyAvailable',
            'availableCount',
            'totalCount'
        ));
    }
}
