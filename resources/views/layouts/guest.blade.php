<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi') — DriveEase</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <a href="{{ route('login') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-bold flex items-center justify-center shadow-sm">
                    DE
                </div>
                <div>
                    <span class="font-bold text-lg text-slate-900 tracking-tight">DriveEase</span>
                    <span class="hidden sm:inline text-xs text-slate-500 ml-2">Sistem Informasi Rental Mobil</span>
                </div>
            </a>

            <div class="flex items-center gap-2 text-sm">
                <a href="{{ route('login') }}"
                   class="px-3.5 py-2 rounded-lg font-medium transition {{ request()->routeIs('login') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900' }}">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="px-3.5 py-2 rounded-lg font-medium transition {{ request()->routeIs('register') ? 'bg-indigo-600 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-100' }}">
                    Daftar Customer
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Brand Panel -->
            <div class="lg:col-span-5 space-y-5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold">
                    RBAC Dinamis • Laravel 11
                </span>
                <h1 class="text-3xl font-bold text-slate-900 leading-tight">
                    Manajemen Rental Mobil Modern &amp; Terkontrol
                </h1>
                <p class="text-slate-600 text-sm leading-relaxed">
                    DriveEase memudahkan pengelolaan katalog armada, transaksi sewa hingga pengembalian dengan denda otomatis, serta pengaturan hak akses berbasis peran secara dinamis langsung dari database.
                </p>

                <div class="bg-white border border-slate-200 rounded-xl p-4 space-y-2.5 text-xs text-slate-600 shadow-sm">
                    <p class="font-semibold text-slate-800 uppercase tracking-wider text-[11px]">Akun Demo Pengujian (Password: <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-900">password</code>)</p>
                    <div class="space-y-1.5 font-mono">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-sans font-semibold text-indigo-700">Super Admin</span>
                            <span>admin@rentalmobil.test</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-sans font-semibold text-amber-700">Staff Rental</span>
                            <span>staff@rentalmobil.test</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-sans font-semibold text-emerald-700">Customer</span>
                            <span>customer@rentalmobil.test</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Slot -->
            <div class="lg:col-span-7">
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="py-4 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
        &copy; {{ date('Y') }} DriveEase — Sistem Informasi Rental Kendaraan Mobil
    </footer>
</body>
</html>
