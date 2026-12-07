@extends('layouts.guest')

@section('title', 'Registrasi Customer')

@section('content')
<div class="bg-white/85 backdrop-blur-xl rounded-2xl sm:rounded-3xl shadow-[0_24px_60px_rgba(10,37,88,0.22)] border border-white/90 p-5 sm:p-7 lg:p-8 w-full max-w-lg mx-auto lg:ml-auto lg:mr-0">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-[#0A2558] tracking-tight">Registrasi Customer</h2>
        <p class="text-sm text-slate-600 mt-1">Buat akun penyewa untuk melihat katalog dan memesan mobil.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50/95 border border-red-200 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                   placeholder="Masukkan nama lengkap"
                   class="w-full rounded-xl border border-slate-200/90 bg-white/95 px-3.5 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       placeholder="nama@email.com"
                       class="w-full rounded-xl border border-slate-200/90 bg-white/95 px-3.5 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                       placeholder="08xxxxxxxxxx"
                       class="w-full rounded-xl border border-slate-200/90 bg-white/95 px-3.5 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
            </div>
        </div>

        <div>
            <label for="address" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="2"
                      placeholder="Alamat domisili saat ini (opsional)"
                      class="w-full rounded-xl border border-slate-200/90 bg-white/95 px-3.5 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">{{ old('address') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                       placeholder="Minimal 6 karakter"
                       class="w-full rounded-xl border border-slate-200/90 bg-white/95 px-3.5 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       placeholder="Ulangi kata sandi"
                       class="w-full rounded-xl border border-slate-200/90 bg-white/95 px-3.5 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
            </div>
        </div>

        <button type="submit"
                class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#0A2558] via-[#0E4A7B] to-[#199490] hover:brightness-110 text-white font-semibold text-sm shadow-lg shadow-[#0A2558]/20 transition flex items-center justify-center gap-2">
            <span>Daftar Akun Customer</span>
            <span aria-hidden="true">&rarr;</span>
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-200/80 text-center text-sm text-slate-600">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-semibold text-[#0E6E74] hover:text-[#0A2558] hover:underline">
            Masuk di sini
        </a>
    </div>
</div>
@endsection
