@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="bg-white/85 backdrop-blur-xl rounded-2xl sm:rounded-3xl shadow-[0_24px_60px_rgba(10,37,88,0.22)] border border-white/90 p-5 sm:p-8 lg:p-9 w-full max-w-md mx-auto lg:ml-auto lg:mr-0">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-[#0A2558] tracking-tight">Masuk ke Akun</h2>
        <p class="text-sm text-slate-600 mt-1">Masukkan email dan kata sandi Anda untuk mengakses DriveEase.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50/95 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-xl bg-red-50/95 border border-red-200 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50/95 border border-red-200 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@rentalmobil.test"
                       class="w-full rounded-xl border border-slate-200/90 bg-white/95 pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
            </div>
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </span>
                <input id="password" name="password" type="password" required
                       placeholder="Masukkan kata sandi"
                       class="w-full rounded-xl border border-slate-200/90 bg-white/95 pl-10 pr-11 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                <button type="button" onclick="togglePasswordVisibility('password', this)"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="flex items-center justify-between text-xs sm:text-sm pt-0.5">
            <label class="inline-flex items-center gap-2 text-slate-700 cursor-pointer select-none">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                <span>Ingat sesi saya</span>
            </label>
        </div>

        <button type="submit"
                class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#0A2558] via-[#0E4A7B] to-[#199490] hover:brightness-110 text-white font-semibold text-sm shadow-lg shadow-[#0A2558]/20 transition flex items-center justify-center gap-2">
            <span>Masuk Sekarang</span>
            <span aria-hidden="true">&rarr;</span>
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-200/80 text-center text-sm text-slate-600">
        Belum punya akun penyewa?
        <a href="{{ route('register') }}" class="font-semibold text-[#0E6E74] hover:text-[#0A2558] hover:underline">
            Daftar sebagai Customer
        </a>
    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.classList.toggle('text-teal-700', isPassword);
        btn.classList.toggle('text-slate-400', !isPassword);
    }
</script>
@endsection
