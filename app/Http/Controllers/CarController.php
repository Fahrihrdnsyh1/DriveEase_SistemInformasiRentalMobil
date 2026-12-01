<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CarController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = (string) $request->query('category_id', '');
        $status = (string) $request->query('status', '');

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
            ->when(in_array($status, ['available', 'rented', 'maintenance'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $categories = CarCategory::orderBy('name')->get();

        $summary = [
            'total' => Car::count(),
            'available' => Car::where('status', 'available')->count(),
            'rented' => Car::where('status', 'rented')->count(),
            'maintenance' => Car::where('status', 'maintenance')->count(),
        ];

        return view('cars.index', compact(
            'cars',
            'categories',
            'summary',
            'search',
            'categoryId',
            'status'
        ));
    }

    public function show(Car $car): View
    {
        $car->load('category')->loadCount('rentals');

        return view('cars.show', compact('car'));
    }

    public function create(): View
    {
        $categories = CarCategory::orderBy('name')->get();

        return view('cars.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizePlateNumber($request);

        $validated = $this->validateCar($request);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->storeImage($request->file('image'));
        }

        unset($validated['image']);

        $car = Car::create($validated);

        return redirect()
            ->route('cars.index')
            ->with('success', "Unit mobil \"{$car->brand} {$car->model} ({$car->plate_number})\" berhasil ditambahkan.");
    }

    public function edit(Car $car): View
    {
        $categories = CarCategory::orderBy('name')->get();

        return view('cars.edit', compact('car', 'categories'));
    }

    public function update(Request $request, Car $car): RedirectResponse
    {
        $this->normalizePlateNumber($request);

        $validated = $this->validateCar($request, $car);

        $oldImagePath = $car->image_path;

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->storeImage($request->file('image'));
        }

        unset($validated['image']);

        $car->update($validated);

        if ($request->hasFile('image') && $oldImagePath) {
            $this->deleteImageFile($oldImagePath);
        }

        return redirect()
            ->route('cars.index')
            ->with('success', "Unit mobil \"{$car->brand} {$car->model} ({$car->plate_number})\" berhasil diperbarui.");
    }

    public function destroy(Car $car): RedirectResponse
    {
        $rentalsCount = $car->rentals()->count();

        if ($rentalsCount > 0) {
            return redirect()
                ->route('cars.index')
                ->with('error', "Unit mobil \"{$car->brand} {$car->model} ({$car->plate_number})\" tidak dapat dihapus karena masih memiliki {$rentalsCount} data transaksi di tabel rentals.");
        }

        $label = "{$car->brand} {$car->model} ({$car->plate_number})";
        $imagePath = $car->image_path;

        $car->delete();

        if ($imagePath) {
            $this->deleteImageFile($imagePath);
        }

        return redirect()
            ->route('cars.index')
            ->with('success', "Unit mobil \"{$label}\" berhasil dihapus beserta fotonya.");
    }

    private function normalizePlateNumber(Request $request): void
    {
        if ($request->filled('plate_number')) {
            $normalized = strtoupper(preg_replace('/\s+/', ' ', trim((string) $request->input('plate_number'))));
            $request->merge(['plate_number' => $normalized]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCar(Request $request, ?Car $car = null): array
    {
        $maxYear = (int) date('Y') + 1;

        $plateRule = Rule::unique('cars', 'plate_number');
        if ($car) {
            $plateRule->ignore($car->id);
        }

        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:car_categories,id'],
            'brand' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:100'],
            'plate_number' => ['required', 'string', 'max:20', $plateRule],
            'year' => ['required', 'integer', 'min:1990', "max:{$maxYear}"],
            'transmission' => ['required', Rule::in(['Manual', 'Automatic'])],
            'seats' => ['required', 'integer', 'min:2', 'max:20'],
            'price_per_day' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'status' => ['required', Rule::in(['available', 'rented', 'maintenance'])],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori mobil wajib dipilih.',
            'category_id.exists' => 'Kategori mobil yang dipilih tidak valid.',
            'brand.required' => 'Merek mobil wajib diisi.',
            'brand.max' => 'Merek mobil maksimal 50 karakter.',
            'model.required' => 'Model/tipe mobil wajib diisi.',
            'model.max' => 'Model/tipe mobil maksimal 100 karakter.',
            'plate_number.required' => 'Nomor plat kendaraan wajib diisi.',
            'plate_number.max' => 'Nomor plat maksimal 20 karakter.',
            'plate_number.unique' => 'Nomor plat kendaraan sudah terdaftar pada unit mobil lain.',
            'year.required' => 'Tahun kendaraan wajib diisi.',
            'year.integer' => 'Tahun kendaraan harus berupa angka.',
            'year.min' => 'Tahun kendaraan minimal 1990.',
            'year.max' => "Tahun kendaraan maksimal {$maxYear}.",
            'transmission.required' => 'Jenis transmisi wajib dipilih.',
            'transmission.in' => 'Transmisi hanya boleh Manual atau Automatic.',
            'seats.required' => 'Jumlah kursi wajib diisi.',
            'seats.integer' => 'Jumlah kursi harus berupa angka.',
            'seats.min' => 'Jumlah kursi minimal 2.',
            'seats.max' => 'Jumlah kursi maksimal 20.',
            'price_per_day.required' => 'Tarif sewa per hari wajib diisi.',
            'price_per_day.numeric' => 'Tarif sewa per hari harus berupa angka.',
            'price_per_day.min' => 'Tarif sewa per hari tidak boleh negatif.',
            'status.required' => 'Status ketersediaan mobil wajib dipilih.',
            'status.in' => 'Status mobil hanya boleh available, rented, atau maintenance.',
            'image.file' => 'Foto mobil harus berupa berkas gambar yang valid.',
            'image.mimes' => 'Format foto mobil harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto mobil maksimal 2MB (2048 KB).',
        ]);
    }

    private function storeImage(UploadedFile $file): string
    {
        $directory = public_path('uploads/cars');
        File::ensureDirectoryExists($directory);

        $detectedExt = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $extension = in_array($detectedExt, ['jpg', 'jpeg', 'png', 'webp'], true) ? $detectedExt : 'jpg';
        $filename = 'car_' . date('YmdHis') . '_' . Str::random(8) . '.' . $extension;

        $file->move($directory, $filename);

        return 'uploads/cars/' . $filename;
    }

    private function deleteImageFile(string $relativePath): void
    {
        if (! str_starts_with($relativePath, 'uploads/cars/')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
