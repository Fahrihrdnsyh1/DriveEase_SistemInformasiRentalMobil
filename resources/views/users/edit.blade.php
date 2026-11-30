@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna: ' . $user->name)
@section('page-subtitle', 'Perbarui profil, role, atau ganti kata sandi pengguna secara opsional')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="100" autofocus
                       class="w-full rounded-xl border @error('name') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Alamat Email <span class="text-red-500">*</span>
                </label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="100"
                       class="w-full rounded-xl border @error('email') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Role Pengguna <span class="text-red-500">*</span>
                </label>
                <select id="role_id" name="role_id" required
                        class="w-full rounded-xl border @error('role_id') border-red-400 @else border-slate-300 @enderror bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ (string) old('role_id', $user->role_id) === (string) $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Nomor HP / WhatsApp
                </label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" maxlength="20"
                       class="w-full rounded-xl border @error('phone') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="address" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Alamat Lengkap
            </label>
            <textarea id="address" name="address" rows="2" maxlength="500"
                      class="w-full rounded-xl border @error('address') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('address', $user->address) }}</textarea>
            @error('address')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4 border-t border-slate-100 space-y-3">
            <div>
                <h3 class="text-sm font-semibold text-slate-800">Ubah Kata Sandi (Opsional)</h3>
                <p class="text-xs text-slate-500">Biarkan kosong jika tidak ingin mengganti kata sandi saat ini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Kata Sandi Baru
                    </label>
                    <input id="password" name="password" type="password"
                           placeholder="Minimal 6 karakter"
                           class="w-full rounded-xl border @error('password') border-red-400 @else border-slate-300 @enderror px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Konfirmasi Kata Sandi Baru
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           placeholder="Ulangi kata sandi baru"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </div>

        <div class="pt-3 flex items-center gap-3">
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('users.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold transition">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
