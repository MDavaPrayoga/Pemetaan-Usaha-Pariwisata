<!DOCTYPE html>
<html lang="id" class="overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Administrator — Dinas Pariwisata Kota Palembang')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet Local Vendor -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

    <!-- Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Ruang style tambahan -->
    @yield('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen overflow-x-hidden">

    <!-- Navigasi Utama Panel Administrasi & Eksekutif (Tunggal, Tidak Tumpang Tindih) -->
    <header class="bg-ampera-900 text-white shadow-md sticky top-0 z-40 border-b border-ampera-950/40 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Brand & Identitas Dinas -->
                <div class="flex items-center space-x-3 py-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2.5 group">
                        <img src="{{ asset('images/palembang.png') }}" 
                             alt="Logo Kota Palembang" 
                             class="h-9 w-auto object-contain drop-shadow-sm">
                        <img src="{{ asset('images/charmingputih.png') }}" 
                             alt="Logo Dinas Pariwisata Kota Palembang" 
                             class="h-8 w-auto object-contain drop-shadow-sm">
                        <div class="border-l border-white/20 pl-3 hidden sm:block">
                            <span class="text-xs font-bold uppercase tracking-wider text-white block leading-tight">Pemerintah Kota Palembang</span>
                            <span class="text-[11px] text-ampera-200 block leading-tight mt-0.5">Dinas Pariwisata &mdash; Panel Internal</span>
                        </div>
                    </a>
                </div>

                <!-- Menu Navigasi Eksklusif Internal Admin / Pimpinan -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-1.5">
                    
                    <!-- 1. Dashboard Eksekutif -->
                    <a href="{{ route('admin.dashboard') }}" 
                       class="px-3 py-2 rounded-xl text-xs font-semibold transition duration-150 flex items-center space-x-1.5 {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white shadow-xs' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- 2. Meja Kerja Data Usaha (Khusus Admin Operator) -->
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.usaha.index') }}" 
                           class="px-3 py-2 rounded-xl text-xs font-semibold transition duration-150 flex items-center space-x-1.5 {{ request()->routeIs('admin.usaha.*') ? 'bg-white/20 text-white shadow-xs' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                            <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                            <span>Meja Kerja Data</span>
                        </a>
                    @endif

                    <!-- 3. Notifikasi Laporan Warga & Instruksi Pimpinan -->
                    <a href="{{ route('admin.notifikasi.index') }}" 
                       class="px-3 py-2 rounded-xl text-xs font-semibold transition duration-150 flex items-center space-x-1.5 {{ request()->routeIs('admin.notifikasi.*') ? 'bg-white/20 text-white shadow-xs' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span>Notifikasi &amp; Laporan</span>
                    </a>

                    <!-- 4. Kelola Akun Pimpinan & Staf (Khusus Admin Operator) -->
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.pengguna.index') }}" 
                           class="px-3 py-2 rounded-xl text-xs font-semibold transition duration-150 flex items-center space-x-1.5 {{ request()->routeIs('admin.pengguna.*') ? 'bg-white/20 text-white shadow-xs' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                            <svg class="w-4 h-4 text-amber-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Kelola Pengguna</span>
                        </a>
                    @endif

                </nav>

                <!-- Identitas Pengguna, Tautan Web Publik, & Tombol Keluar -->
                <div class="hidden md:flex items-center space-x-3">
                    
                    <!-- Profil Pengguna & Badge Peran -->
                    <div class="flex items-center space-x-2 pl-2">
                        <div class="text-right leading-tight hidden lg:block">
                            <span class="text-xs font-bold text-white block">{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</span>
                            <span class="text-[10px] text-white/70 block">{{ auth()->user()->username }}</span>
                        </div>
                        @if(auth()->user()->isPimpinan())
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-400 text-ampera-950 uppercase tracking-wider shadow-xs">
                                Pimpinan
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/20 text-white uppercase tracking-wider border border-white/20">
                                Administrator
                            </span>
                        @endif
                    </div>

                    <div class="h-5 w-px bg-white/20"></div>

                    <!-- Tautan ke Portal Web Publik (Tab Baru) -->
                    <a href="{{ route('beranda') }}" 
                       target="_blank" 
                       class="inline-flex items-center space-x-1.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white px-3 py-1.5 rounded-xl text-xs font-semibold transition duration-150"
                       title="Buka tampilan web masyarakat di tab baru">
                        <span>Web Publik</span>
                        <svg class="w-3.5 h-3.5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>

                    <!-- Tombol Keluar / Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center space-x-1 bg-black/25 hover:bg-black/40 text-white/90 hover:text-white px-3 py-1.5 rounded-xl text-xs font-semibold transition duration-150 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>

                <!-- Tombol Menu Seluler (Mobile) -->
                <div class="flex md:hidden items-center">
                    <button id="admin-mobile-menu-btn" type="button" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white focus:outline-none" aria-label="Buka Menu Panel">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Menu Seluler Dropdown -->
        <div id="admin-mobile-menu" class="hidden md:hidden border-t border-white/10 bg-ampera-950 px-4 pt-3 pb-4 space-y-2">
            <div class="pb-2 mb-2 border-b border-white/10 flex items-center justify-between text-xs">
                <span class="font-bold text-white">{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</span>
                <span class="text-[10px] font-semibold text-ampera-200 uppercase">{{ auth()->user()->role }}</span>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10' }}">
                Dashboard Mutu &amp; Analisis
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.usaha.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.usaha.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10' }}">
                    Meja Kerja Data Usaha
                </a>
            @endif
            <a href="{{ route('admin.notifikasi.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.notifikasi.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10' }}">
                Notifikasi &amp; Laporan Warga
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.pengguna.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.pengguna.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10' }}">
                    Kelola Pengguna
                </a>
            @endif
            <div class="pt-2 border-t border-white/10 flex items-center justify-between">
                <a href="{{ route('beranda') }}" target="_blank" class="text-xs text-ampera-200 hover:text-white font-medium">
                    Lihat Web Publik &rarr;
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-xs text-rose-300 hover:text-rose-200 font-semibold cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Notifikasi Flash Message Sistem (Jika Ada) -->
    @if(session('info') || session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 no-print">
            @if(session('info'))
                <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-800 flex items-center space-x-2">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('info') }}</span>
                </div>
            @endif
            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 flex items-center space-x-2">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    <!-- Area Konten Utama Halaman -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer Khusus Ruang Kerja Administrator & Pimpinan -->
    <footer class="bg-white border-t border-slate-200 py-4 text-slate-500 text-xs mt-auto no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
            <div>
                <span class="font-semibold text-slate-700">Pemerintah Kota Palembang &mdash; Dinas Pariwisata</span>
                <span class="hidden sm:inline text-slate-300 mx-2">|</span>
                <span class="block sm:inline text-slate-500">Panel Internal Administrasi &amp; Analisis Spasial</span>
            </div>
            <div class="text-[11px] text-slate-400">
                Skripsi D4 Manajemen Informatika Polsri &mdash; M. Dava Prayoga
            </div>
        </div>
    </footer>

    <!-- Handler Menu Mobile -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('admin-mobile-menu-btn');
            const menu = document.getElementById('admin-mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                });
            }
        });
    </script>

    <!-- Ruang skrip tambahan halaman -->
    @yield('scripts')
</body>
</html>
