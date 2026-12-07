@extends('layouts.app')

@section('title', 'Kategori Mobil')
@section('page-title', 'Manajemen Kategori Mobil')
@section('page-subtitle', 'Kelola master kategori kendaraan beserta jumlah unit armada terkait')

@section('content')
<div class="space-y-6">
    <!-- Top Action & Search Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="GET" action="{{ route('categories.index') }}" class="flex items-center gap-2 flex-1 max-w-md">
            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Cari nama atau deskripsi kategori..."
                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold transition shrink-0">
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ route('categories.index') }}"
                   class="px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-600 text-sm font-semibold transition shrink-0">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kategori
        </a>
    </div>

    <!-- Categories Table (Desktop) & Cards (Mobile) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Mobile Card View (< md) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse ($categories as $category)
                <div class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="font-bold text-slate-900 text-sm">{{ $category->name }}</h3>
                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $category->cars_count > 0 ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-600' }}">
                            {{ $category->cars_count }} unit
                        </span>
                    </div>
                    @if ($category->description)
                        <p class="text-xs text-slate-600">{{ $category->description }}</p>
                    @endif
                    <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                        <a href="{{ route('categories.edit', $category) }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}"
                              onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($category->name) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-semibold transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Belum ada kategori mobil yang sesuai.
                </div>
            @endforelse
        </div>

        <!-- Desktop & Tablet Table (md+) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 w-14">No</th>
                        <th class="px-5 py-3.5">Nama Kategori</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                        <th class="px-5 py-3.5 text-center">Jumlah Mobil</th>
                        <th class="px-5 py-3.5 text-right w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $index => $category)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4 text-slate-500 font-mono text-xs">
                                {{ $categories->firstItem() + $index }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-900">
                                {{ $category->name }}
                            </td>
                            <td class="px-5 py-4 text-slate-600 text-xs max-w-md">
                                {{ $category->description ?: '—' }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $category->cars_count > 0 ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $category->cars_count }} unit
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($category->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white text-xs font-semibold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                @if ($search !== '')
                                    Tidak ditemukan kategori yang cocok dengan kata kunci "<strong>{{ $search }}</strong>".
                                @else
                                    Belum ada kategori mobil. Klik <strong>Tambah Kategori</strong> untuk membuat kategori pertama.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    <!-- Protection Notice -->
    <div class="rounded-xl bg-slate-100 border border-slate-200 px-4 py-3 text-xs text-slate-600">
        <strong>Catatan Integritas Data:</strong> Kategori yang masih memiliki unit armada terkait tidak dapat dihapus untuk menjaga konsistensi relasi database (<code class="font-mono">RESTRICT</code>).
    </div>
</div>
@endsection
