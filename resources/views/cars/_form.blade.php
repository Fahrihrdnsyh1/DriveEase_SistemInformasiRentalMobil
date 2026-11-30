@php
    $isEdit = isset($car);
    $existingPhoto = $isEdit && $car->image_path && file_exists(public_path($car->image_path))
        ? asset($car->image_path)
        : null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5" x-data="{ previewUrl: @js($existingPhoto) }">
    <div>
        <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Kategori Mobil <span class="text-red-500">*</span>
        </label>
        <select id="category_id" name="category_id" required
                class="w-full rounded-xl border @error('category_id') border-red-400 @else border-slate-300 @enderror bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ (string) old('category_id', $car->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="plate_number" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Nomor Plat <span class="text-red-500">*</span>
        </label>
        <input id="plate_number" name="plate_number" type="text" required maxlength="20"
               value="{{ old('plate_number', $car->plate_number ?? '') }}"
               placeholder="Contoh: B 1234 XYZ"
               class="w-full rounded-xl border @error('plate_number') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        @error('plate_number')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="brand" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Merek (Brand) <span class="text-red-500">*</span>
        </label>
        <input id="brand" name="brand" type="text" required maxlength="50"
               value="{{ old('brand', $car->brand ?? '') }}"
               placeholder="Contoh: Toyota, Honda, Mitsubishi"
               class="w-full rounded-xl border @error('brand') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        @error('brand')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="model" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Model / Tipe <span class="text-red-500">*</span>
        </label>
        <input id="model" name="model" type="text" required maxlength="100"
               value="{{ old('model', $car->model ?? '') }}"
               placeholder="Contoh: Avanza G, Brio RS, Xpander Ultimate"
               class="w-full rounded-xl border @error('model') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        @error('model')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="year" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Tahun Pembuatan <span class="text-red-500">*</span>
        </label>
        <input id="year" name="year" type="number" required min="1990" max="{{ date('Y') + 1 }}"
               value="{{ old('year', $car->year ?? date('Y')) }}"
               class="w-full rounded-xl border @error('year') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        @error('year')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="transmission" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Transmisi <span class="text-red-500">*</span>
        </label>
        <select id="transmission" name="transmission" required
                class="w-full rounded-xl border @error('transmission') border-red-400 @else border-slate-300 @enderror bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="Manual" {{ old('transmission', $car->transmission ?? 'Manual') === 'Manual' ? 'selected' : '' }}>Manual</option>
            <option value="Automatic" {{ old('transmission', $car->transmission ?? '') === 'Automatic' ? 'selected' : '' }}>Automatic</option>
        </select>
        @error('transmission')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="seats" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Kapasitas Kursi <span class="text-red-500">*</span>
        </label>
        <input id="seats" name="seats" type="number" required min="2" max="20"
               value="{{ old('seats', $car->seats ?? 5) }}"
               class="w-full rounded-xl border @error('seats') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        @error('seats')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price_per_day" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Tarif Sewa / Hari (Rp) <span class="text-red-500">*</span>
        </label>
        <input id="price_per_day" name="price_per_day" type="number" required min="0" step="1000"
               value="{{ old('price_per_day', isset($car) ? (int) $car->price_per_day : '') }}"
               placeholder="Contoh: 350000"
               class="w-full rounded-xl border @error('price_per_day') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        @error('price_per_day')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Status Ketersediaan <span class="text-red-500">*</span>
        </label>
        <select id="status" name="status" required
                class="w-full rounded-xl border @error('status') border-red-400 @else border-slate-300 @enderror bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="available" {{ old('status', $car->status ?? 'available') === 'available' ? 'selected' : '' }}>Available (Tersedia)</option>
            <option value="rented" {{ old('status', $car->status ?? '') === 'rented' ? 'selected' : '' }}>Rented (Sedang Disewa)</option>
            <option value="maintenance" {{ old('status', $car->status ?? '') === 'maintenance' ? 'selected' : '' }}>Maintenance (Perawatan)</option>
        </select>
        @error('status')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Foto Mobil {{ $isEdit ? '(Kosongkan jika tidak ingin mengganti)' : '(Opsional)' }}
        </label>
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp"
               @change="const f = $event.target.files[0]; if (f) { previewUrl = URL.createObjectURL(f); }"
               class="w-full rounded-xl border @error('image') border-red-400 @else border-slate-300 @enderror bg-white px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        <p class="mt-1 text-xs text-slate-500">Format: JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2MB. Disimpan di <code class="font-mono">public/uploads/cars</code>.</p>
        @error('image')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2" x-show="previewUrl" style="display: none;">
        <p class="text-xs font-semibold text-slate-600 mb-2">Pratinjau Foto:</p>
        <img :src="previewUrl" alt="Pratinjau foto mobil"
             class="h-44 w-72 object-cover rounded-xl border border-slate-200 shadow-sm bg-slate-50">
    </div>
</div>
