<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Not Found — Halaman Tidak Ditemukan | DriveEase</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">
    @php
        $user = auth()->user();
        $homeRoute = $user
            ? ($user->isStaffOrAdmin() ? route('dashboard') : route('catalog.index'))
            : route('login');
    @endphp

    <div class="max-w-lg w-full bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden text-center">
        <div class="bg-[#0A2558] px-6 py-6 text-white">
            <p class="text-xs font-semibold uppercase tracking-widest text-teal-300">HTTP 404 Not Found</p>
            <h1 class="text-2xl font-bold mt-1">Halaman Tidak Ditemukan</h1>
        </div>

        <div class="p-6 sm:p-8 space-y-5">
            <p class="text-sm text-slate-600 leading-relaxed">
                Maaf, halaman atau data yang Anda cari tidak tersedia atau telah dihapus.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
                <a href="{{ $homeRoute }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0A2558] to-[#199490] hover:brightness-110 text-white text-sm font-semibold transition">
                    Kembali ke Beranda
                </a>
                <button type="button" onclick="history.back()"
                        class="inline-flex items-center px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-sm font-semibold transition">
                    &larr; Sebelumnya
                </button>
            </div>
        </div>
    </div>
</body>
</html>
