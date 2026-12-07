<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi') — DriveEase</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media (min-width: 1024px) {
            .auth-hero-overlay {
                background: linear-gradient(
                    90deg,
                    rgba(255, 255, 255, 0.92) 0%,
                    rgba(255, 255, 255, 0.72) 33%,
                    rgba(255, 255, 255, 0.08) 48%,
                    rgba(255, 255, 255, 0) 60%
                );
            }
        }
    </style>
</head>
<body class="bg-white text-slate-800 min-h-screen flex flex-col antialiased overflow-x-hidden">
    <!-- Top Header -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-4">
            <a href="{{ route('login') }}" class="flex items-center gap-2 sm:gap-2.5 group min-w-0">
                <img src="{{ asset('images/logo-mark.png') }}" alt="Logo DriveEase"
                     class="h-7 sm:h-8 w-auto object-contain shrink-0 transition-transform group-hover:scale-105">
                <div class="flex items-baseline gap-2 min-w-0">
                    <span class="font-extrabold text-lg sm:text-xl tracking-tight">
                        <span class="text-[#0A2558]">Drive</span><span class="text-[#199A94]">Ease</span>
                    </span>
                    <span class="hidden md:inline text-xs text-slate-500 font-medium truncate">
                        Sistem Informasi Rental Mobil
                    </span>
                </div>
            </a>

            <div class="flex items-center gap-1.5 sm:gap-2.5 text-xs sm:text-sm shrink-0">
                <a href="{{ route('login') }}"
                   class="px-3.5 sm:px-5 py-2 rounded-xl font-semibold transition {{ request()->routeIs('login') ? 'bg-[#0B2A5B] text-white shadow-sm' : 'border border-teal-700/35 text-[#0B2A5B] hover:bg-teal-50' }}">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="px-3.5 sm:px-5 py-2 rounded-xl font-semibold transition {{ request()->routeIs('register') ? 'bg-[#0B2A5B] text-white shadow-sm' : 'border border-teal-700/35 text-[#0B2A5B] hover:bg-teal-50' }}">
                    Daftar<span class="hidden sm:inline"> Customer</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Hero Section with Illustration Background -->
    <main class="relative flex-1 flex items-center justify-center overflow-hidden bg-cover bg-no-repeat"
          style="background-image: url('{{ asset('images/auth-bg.jpg') }}'); background-position: 52% center;">
        <!-- Readability Overlay: solid soft white on mobile/tablet, narrow left fade on desktop so car & navy-teal backdrop stay sharp -->
        <div class="auth-hero-overlay absolute inset-0 bg-white/85 md:bg-white/80 lg:bg-transparent pointer-events-none"></div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 lg:py-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-10 items-center">
                <!-- Left Column on Desktop (Below Form on Mobile/Tablet): Brand Value & 3 Service Highlights -->
                <div class="order-2 lg:order-1 lg:col-span-5 space-y-5 sm:space-y-6 max-w-lg mx-auto lg:max-w-none lg:mx-0">
                    <div class="space-y-4">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-teal-50/95 border border-teal-200/80 text-teal-800 text-xs font-semibold shadow-sm">
                            <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            Sistem Terintegrasi • Aman &amp; Praktis
                        </span>

                        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0A2558] leading-[1.18] tracking-tight">
                            Manajemen Rental Mobil<br>
                            <span class="text-[#0E5B6B]">Modern &amp; Terkontrol</span>
                        </h1>

                        <p class="text-slate-600 text-sm sm:text-[15px] leading-relaxed max-w-md">
                            DriveEase memudahkan pengelolaan katalog armada, transaksi sewa hingga pengembalian dengan denda otomatis, serta pengaturan hak akses tim secara aman dan fleksibel dalam satu sistem terintegrasi.
                        </p>
                    </div>

                    <!-- 3 Key Highlights Card (Production-Safe, No Hardcoded Credentials) -->
                    <div class="bg-white/85 backdrop-blur-md border border-white/95 rounded-2xl p-5 shadow-[0_12px_36px_rgba(10,37,88,0.10)] max-w-md space-y-3.5">
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-xl bg-teal-50 border border-teal-200/80 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-[#0A2558]">Armada Terawat &amp; Siap Jalan</p>
                                <p class="text-xs text-slate-600 mt-0.5">Katalog kendaraan lengkap dengan status ketersediaan yang selalu sinkron secara real-time.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-xl bg-indigo-50 border border-indigo-200/80 text-indigo-700 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-[#0A2558]">Estimasi Biaya Transparan</p>
                                <p class="text-xs text-slate-600 mt-0.5">Perhitungan durasi sewa, tarif harian, dan denda keterlambatan dilakukan otomatis dan akurat.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-xl bg-sky-50 border border-sky-200/80 text-sky-700 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-[#0A2558]">Proses Cepat &amp; Terkontrol</p>
                                <p class="text-xs text-slate-600 mt-0.5">Pemesanan daring, verifikasi bukti bayar, hingga pengembalian terkelola aman berbasis RBAC.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column on Desktop (First on Mobile/Tablet): Frosted Glass Form Card -->
                <div class="order-1 lg:order-2 lg:col-span-7 w-full">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-3.5 text-center text-xs text-slate-500 border-t border-slate-200/80 bg-white/95">
        &copy; {{ date('Y') }} DriveEase — Sistem Informasi Rental Kendaraan Mobil
    </footer>
</body>
</html>
