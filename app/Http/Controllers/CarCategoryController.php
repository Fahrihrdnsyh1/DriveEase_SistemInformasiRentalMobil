<?php

namespace App\Http\Controllers;

use App\Models\CarCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CarCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $categories = CarCategory::withCount('cars')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:car_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama kategori mobil wajib diisi.',
            'name.string' => 'Nama kategori mobil harus berupa teks.',
            'name.max' => 'Nama kategori mobil maksimal 50 karakter.',
            'name.unique' => 'Nama kategori mobil sudah terdaftar. Gunakan nama lain.',
            'description.max' => 'Deskripsi kategori maksimal 255 karakter.',
        ]);

        $category = CarCategory::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori mobil \"{$category->name}\" berhasil ditambahkan.");
    }

    public function edit(CarCategory $category): View
    {
        $category->loadCount('cars');

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, CarCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('car_categories', 'name')->ignore($category->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama kategori mobil wajib diisi.',
            'name.string' => 'Nama kategori mobil harus berupa teks.',
            'name.max' => 'Nama kategori mobil maksimal 50 karakter.',
            'name.unique' => 'Nama kategori mobil sudah digunakan oleh kategori lain.',
            'description.max' => 'Deskripsi kategori maksimal 255 karakter.',
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori mobil \"{$category->name}\" berhasil diperbarui.");
    }

    public function destroy(CarCategory $category): RedirectResponse
    {
        $carsCount = $category->cars()->count();

        if ($carsCount > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki {$carsCount} unit mobil terkait.");
        }

        $categoryName = $category->name;
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori mobil \"{$categoryName}\" berhasil dihapus.");
    }
}
