@extends('layouts.app')

@section('title', 'Armada Mobil')
@section('page-title', 'Manajemen Armada Mobil')
@section('page-subtitle', 'Kelola daftar unit kendaraan, tarif harian, foto armada, dan status ketersediaan')

@section('content')
<div class="space-y-6">
    <!-- Summary Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Armada</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Tersedia (Available)</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $summary['available'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Disewa (Rented)</p>
            <p class="text-2xl font-bold text-amber-700 mt-1">{{ $summary['rented'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Perawatan (Maintenance)</p>
            <p class="text-2xl font-bold text-slate-700 mt-1">{{ $summary['maintenance'] }}</p>
        </div>
    </div>

    <!-- Filter Bar & Add Button -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form method="GET" action="{{ route('cars.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 flex-1">
                <div class="lg:col-span-5">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Cari merek, model, atau nomor plat..."
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="lg:col-span-3">
                    <select name="category_id"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) $category->id === $categoryId ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <select name="status"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="available" {{ $status === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="rented" {{ $status === 'rented' ? 'selected' : '' }}>Rented</option>
                        <option value="maintenance" {{ $status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold transition">
                        Filter
                    </button>
                    @if ($search !== '' || $categoryId !== '' || $status !== '')
                        <a href="{{ route('cars.index') }}"
                           class="px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-600 text-sm font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @permission('cars.create')
                <a href="{{ route('cars.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Mobil
                </a>
            @endpermission
        </div>
    </div>

    <!-- Cars Table (Desktop) & Cards (Mobile/Tablet) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Mobile & Tablet Card View (< lg) -->
        <div class="lg:hidden divide-y divide-slate-100">
            @forelse ($cars as $car)
                @php
                    $statusStyles = match ($car->status) {
                        'available' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'rented' => 'bg-amber-50 text-amber-700 border-amber-200',
                        default => 'bg-slate-100 text-slate-700 border-slate-300',
                    };
                    $statusLabels = [
                        'available' => 'Available',
                        'rented' => 'Rented',
                        'maintenance' => 'Maintenance',
                    ];
                    $hasPhoto = $car->image_path && file_exists(public_path($car->image_path));
                @endphp
                <div class="p-4 space-y-3">
                    <div class="flex items-start gap-3.5">
                        @if ($hasPhoto)
                            <img src="{{ asset($car->image_path) }}" alt="{{ $car->brand }} {{ $car->model }}"
                                 class="w-24 h-16 object-cover rounded-xl border border-slate-200 bg-slate-100 shrink-0">
                        @else
                            <div class="w-24 h-16 rounded-xl border border-dashed border-slate-300 bg-slate-50 flex flex-col items-center justify-center text-slate-400 shrink-0">
                                <span class="text-[10px] font-medium">No Foto</span>
                            </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <a href="{{ route('cars.show', $car) }}" class="font-bold text-slate-900 hover:text-indigo-600 text-sm leading-snug truncate">
                                    {{ $car->brand }} {{ $car->model }}
                                </a>
                                <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $statusStyles }}">
                                    {{ $statusLabels[$car->status] ?? ucfirst($car->status) }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $car->category?->name ?? '—' }} • {{ $car->year }} • {{ $car->transmission }} • {{ $car->seats }} Kursi
                            </p>
                            <div class="mt-1.5 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 font-mono text-[11px] font-semibold text-slate-800">
                                    {{ $car->plate_number }}
                                </span>
                                <span class="font-bold text-sm text-indigo-700">
                                    Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}<span class="text-[11px] font-normal text-slate-500">/hari</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                        <a href="{{ route('cars.show', $car) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                            Detail
                        </a>

                        @permission('cars.update')
                            <a href="{{ route('cars.edit', $car) }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-semibold transition">
                                Edit
                            </a>
                        @endpermission

                        @permission('cars.delete')
                            <form method="POST" action="{{ route('cars.destroy', $car) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus unit {{ addslashes($car->brand . ' ' . $car->model . ' (' . $car->plate_number . ')') }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-semibold transition">
                                    Hapus
                                </button>
                            </form>
                        @endpermission
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Tidak ada data armada mobil yang sesuai dengan filter saat ini.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table (lg+) -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3.5 w-12">No</th>
                        <th class="px-4 py-3.5 w-24">Foto</th>
                        <th class="px-4 py-3.5">Merek &amp; Model</th>
                        <th class="px-4 py-3.5">Plat Nomor</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Spesifikasi</th>
                        <th class="px-4 py-3.5 text-right">Tarif / Hari</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($cars as $index => $car)
                        @php
                            $statusStyles = match ($car->status) {
                                'available' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'rented' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-300',
                            };
                            $statusLabels = [
                                'available' => 'Available',
                                'rented' => 'Rented',
                                'maintenance' => 'Maintenance',
                            ];
                            $hasPhoto = $car->image_path && file_exists(public_path($car->image_path));
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3.5 text-slate-500 font-mono text-xs">
                                {{ $cars->firstItem() + $index }}
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($hasPhoto)
                                    <img src="{{ asset($car->image_path) }}"
                                         alt="{{ $car->brand }} {{ $car->model }}"
                                         class="w-20 h-14 object-cover rounded-lg border border-slate-200 bg-slate-100">
                                @else
                                    <div class="w-20 h-14 rounded-lg border border-dashed border-slate-300 bg-slate-50 flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/>
                                        </svg>
                                        <span class="text-[9px] font-medium">No Foto</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <a href="{{ route('cars.show', $car) }}" class="font-semibold text-slate-900 hover:text-indigo-600 transition">
                                    {{ $car->brand }} {{ $car->model }}
                                </a>
                                <p class="text-xs text-slate-500">Tahun {{ $car->year }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 font-mono text-xs font-semibold text-slate-800">
                                    {{ $car->plate_number }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-700 font-medium">
                                {{ $car->category?->name ?? '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                <div>{{ $car->transmission }}</div>
                                <div class="text-slate-400">{{ $car->seats }} Kursi</div>
                            </td>
                            <td class="px-4 py-3.5 text-right font-semibold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusStyles }}">
                                    {{ $statusLabels[$car->status] ?? ucfirst($car->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('cars.show', $car) }}"
                                       class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                                        Detail
                                    </a>

                                    @permission('cars.update')
                                        <a href="{{ route('cars.edit', $car) }}"
                                           class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-semibold transition">
                                            Edit
                                        </a>
                                    @endpermission

                                    @permission('cars.delete')
                                        <form method="POST" action="{{ route('cars.destroy', $car) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus unit {{ addslashes($car->brand . ' ' . $car->model . ' (' . $car->plate_number . ')') }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endpermission
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-10 text-center text-slate-500">
                                Tidak ada data armada mobil yang sesuai dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($cars->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $cars->links() }}
            </div>
        @endif
    </div>

    @if (auth()->user()?->role?->isSuperAdmin())
        <!-- RBAC Granular Hint (Khusus Super Admin) -->
        <div class="rounded-xl bg-slate-100 border border-slate-200 px-4 py-3 text-xs text-slate-600 flex flex-wrap items-center justify-between gap-2">
            <span>
                <strong>Proteksi RBAC Granular:</strong> Tombol <em>Tambah</em> (<code class="font-mono">cars.create</code>), <em>Edit</em> (<code class="font-mono">cars.update</code>), dan <em>Hapus</em> (<code class="font-mono">cars.delete</code>) tampil otomatis sesuai checkbox role di menu Manajemen RBAC.
            </span>
        </div>
    @endif
</div>
@endsection
