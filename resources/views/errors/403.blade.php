<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden — Akses Ditolak | DriveEase</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">
    @php
        $requiredPermissions = request()->attributes->get('required_permissions', []);
        $user = auth()->user();
        $homeRoute = $user
            ? ($user->isStaffOrAdmin() ? route('dashboard') : route('catalog.index'))
            : route('login');
    @endphp

    <div class="max-w-xl w-full bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="bg-red-600 px-6 py-5 text-white flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-red-100">HTTP 403 Forbidden</p>
                <h1 class="text-2xl font-bold leading-tight">Akses Ditolak (RBAC)</h1>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-5">
            <p class="text-slate-600 leading-relaxed">
                {{ $exception?->getMessage() ?: 'Maaf, role akun Anda tidak memiliki hak akses yang diperlukan untuk membuka halaman ini.' }}
            </p>

            @if (!empty($requiredPermissions))
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-red-700 mb-2">
                        Permission yang Dibutuhkan
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($requiredPermissions as $slug)
                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-white border border-red-300 text-red-700 font-mono text-sm font-semibold">
                                {{ $slug }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($user)
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex flex-wrap items-center justify-between gap-2 text-sm">
                    <div>
                        <span class="text-slate-500">Login sebagai:</span>
                        <span class="font-semibold text-slate-900">{{ $user->name }}</span>
                        <span class="text-slate-400">({{ $user->email }})</span>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-800">
                        Role: {{ $user->role?->name ?? 'Tanpa Role' }}
                    </span>
                </div>
            @endif

            <div class="pt-2 flex flex-wrap items-center gap-3">
                <a href="{{ $homeRoute }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Kembali ke Beranda
                </a>

                <button type="button" onclick="history.back()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-sm font-semibold transition">
                    &larr; Halaman Sebelumnya
                </button>
            </div>
        </div>
    </div>
</body>
</html>
