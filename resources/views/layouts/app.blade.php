<!DOCTYPE html>
<html lang="id" class="overflow-x-clip">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WebGIS Usaha Pariwisata Kota Palembang')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet Local Vendor -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Ruang style tambahan -->
    @yield('styles')
</head>

<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen overflow-x-clip">

    <!-- Global Header & Navigation Bar: Ampera Maroon Theme -->
    <header class="bg-ampera-800 text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Logo & Brand Title -->
                <a href="{{ route('beranda') }}" class="flex items-center space-x-3 group py-1">
                    <div class="flex items-center space-x-2 shrink-0">
                        <!-- Logo Pemkot Palembang -->
                        <img src="{{ asset('images/palembang.png') }}"
                            alt="Logo Kota Palembang"
                            class="h-9 w-auto object-contain drop-shadow-sm">
                        <!-- Logo Charming Palembang -->
                        <img src="{{ asset('images/charmingwarna.png') }}"
                            alt="Logo Dinas Pariwisata Kota Palembang"
                            class="h-8 w-auto object-contain drop-shadow-sm">
                    </div>
                    <div class="border-l border-white/20 pl-3.5 hidden sm:block">
                        <span class="text-xs font-bold uppercase tracking-wider text-white block leading-tight">Pemerintah Kota Palembang</span>
                        <span class="text-[11px] text-ampera-200 block leading-tight mt-0.5">Dinas Pariwisata</span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-2">
                    <!-- Nav 1: Beranda -->
                    <a href="{{ route('beranda') }}"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition duration-150 flex items-center space-x-1.5 {{ request()->routeIs('beranda') ? 'bg-white/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <!-- Nav 2: Peta Sebaran Usaha -->
                    <a href="{{ route('peta.sebaran') }}"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition duration-150 flex items-center space-x-1.5 {{ request()->routeIs('peta.sebaran') ? 'bg-white/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Peta Sebaran</span>
                    </a>

                    <!-- Nav 3: Pusat Usaha Wisata -->
                    <a href="{{ route('peta.zonasi') }}"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition duration-150 flex items-center space-x-1.5 {{ request()->routeIs('peta.zonasi') ? 'bg-white/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Pusat Usaha Wisata</span>
                    </a>
                </nav>

                <!-- Right Side Action: Auth / Status Indicator -->
                <div class="hidden md:flex items-center space-x-3">
                    @auth
                    <!-- Jika Staf Dinas / Pimpinan Login -->
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center space-x-1.5 {{ auth()->user()->isPimpinan() ? 'bg-amber-400 text-ampera-950 font-bold' : 'bg-white/20 text-white font-semibold' }} px-2.5 py-1 rounded-lg text-xs shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->isPimpinan() ? 'bg-ampera-900' : 'bg-emerald-400' }}"></span>
                            <span>{{ auth()->user()->isPimpinan() ? 'Pimpinan Dinas' : 'Admin Operator' }}</span>
                        </span>
                        <a href="{{ auth()->user()->isPimpinan() ? route('pimpinan.dashboard') : route('admin.dashboard') }}"
                            class="inline-flex items-center space-x-1.5 bg-white/20 hover:bg-white/30 border border-white/30 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition duration-150">
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span>{{ auth()->user()->isPimpinan() ? 'Ruang Pimpinan' : 'Dashboard Admin' }}</span>
                        </a>

                        <!-- Tombol Keluar dengan Modal UI Kustom -->
                        <button type="button"
                            onclick="openModalLogout()"
                            class="inline-flex items-center space-x-1 bg-black/25 hover:bg-black/40 text-white/90 hover:text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold transition duration-150 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </div>
                    @else
                    <!-- Tombol Masuk Internal bagi Publik -->
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center space-x-1.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold transition duration-150">
                        <svg class="w-4 h-4 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Login</span>
                    </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden items-center">
                    <button id="mobile-menu-btn" type="button" class="inline-flex items-center gap-1.5 px-2.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold focus:outline-none cursor-pointer" aria-label="Buka Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Menu</span>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/10 bg-ampera-900 px-4 pt-3 pb-4 space-y-2">
            <a href="{{ route('beranda') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('beranda') ? 'bg-white/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10' }}">
                Beranda
            </a>
            <a href="{{ route('peta.sebaran') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('peta.sebaran') ? 'bg-white/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10' }}">
                Peta Sebaran Usaha
            </a>
            <a href="{{ route('peta.zonasi') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('peta.zonasi') ? 'bg-white/20 text-white font-semibold' : 'text-white/80 hover:bg-white/10' }}">
                Pusat Usaha Wisata
            </a>
            <div class="pt-2 border-t border-white/10 space-y-1">
                @auth
                <div class="px-3 py-1 text-xs font-bold {{ auth()->user()->isPimpinan() ? 'text-amber-300' : 'text-emerald-300' }}">
                    Akun: {{ auth()->user()->isPimpinan() ? 'Pimpinan Dinas' : 'Admin Operator' }}
                </div>
                <a href="{{ auth()->user()->isPimpinan() ? route('pimpinan.dashboard') : route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-md">
                    {{ auth()->user()->isPimpinan() ? 'Ruang Pimpinan' : 'Dashboard Admin' }}
                </a>
                <button type="button" onclick="openModalLogout()" class="w-full text-left px-3 py-2 text-sm font-semibold text-rose-200 hover:text-white cursor-pointer">Keluar Sistem</button>
                @else
                <a href="{{ route('login') }}" class="block px-3 py-2 text-sm font-semibold text-white hover:bg-white/10 rounded-md">Login</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-1 flex flex-col min-h-0">
        @yield('content')
    </main>

    <!-- Global Footer: Selaras Merah Ampera dengan Logo Resmi -->
    @unless(View::hasSection('no-footer'))
    <footer class="bg-ampera-800 text-white/80 text-sm border-t border-white/15 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

                <!-- Kolom 1: Profil Portal & Logo Resmi -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/palembang.png') }}" alt="Logo Kota Palembang" class="h-10 w-auto object-contain">
                        <img src="{{ asset('images/charmingwarna.png') }}" alt="Logo Dinas Pariwisata Kota Palembang" class="h-9 w-auto object-contain">
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-white block leading-tight">Pemerintah Kota Palembang</span>
                        <span class="text-[11px] text-ampera-200 block leading-tight mt-0.5">Dinas Pariwisata</span>
                    </div>
                    <p class="text-xs text-white/80 leading-relaxed">
                        Sistem informasi geospasial resmi untuk pemetaan persebaran dan kawasan pusat usaha pariwisata di Kota Palembang.
                    </p>
                </div>

                <!-- Kolom 2: Kantor & Kontak Resmi -->
                <div class="space-y-3">
                    <h2 class="text-xs font-bold text-white uppercase tracking-wider">Kantor & Kontak</h2>
                    <div class="space-y-2 text-xs text-white/80 leading-relaxed">
                        <p class="font-semibold text-white">Dinas Pariwisata Kota Palembang</p>
                        <p class="text-white/70">
                            Jalan Gubernur H.A. Bastari, 15 Ulu, Jakabaring, Palembang, Sumatera Selatan 30257 (Gedung Mall Pelayanan Publik)
                        </p>
                        <div class="pt-1 space-y-0.5 text-white/70">
                            <p>Email: <a href="mailto:charmingpalembang@gmail.com" class="text-white/90 hover:text-white underline decoration-white/30 hover:decoration-white transition duration-150">charmingpalembang@gmail.com</a></p>
                            <p>Situs: <a href="https://charming-palembang.com/" target="_blank" rel="noopener noreferrer" class="text-white/90 hover:text-white underline decoration-white/30 hover:decoration-white transition duration-150">charming-palembang.com</a></p>
                        </div>
                    </div>
                </div>

                <!-- Kolom 3: Layanan Informasi -->
                <div class="space-y-3">
                    <h2 class="text-xs font-bold text-white uppercase tracking-wider">Layanan Informasi</h2>
                    <ul class="space-y-2 text-xs">
                        <li>
                            <a href="{{ route('beranda') }}" class="text-white/80 hover:text-white transition duration-150">Beranda & Statistik</a>
                        </li>
                        <li>
                            <a href="{{ route('peta.sebaran') }}" class="text-white/80 hover:text-white transition duration-150">Peta Sebaran Usaha</a>
                        </li>
                        <li>
                            <a href="{{ route('peta.zonasi') }}" class="text-white/80 hover:text-white transition duration-150">Pusat Usaha Wisata</a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="text-white/80 hover:text-white transition duration-150">Portal Staf Admin</a>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 4: Media Sosial Resmi -->
                <div class="space-y-3">
                    <h2 class="text-xs font-bold text-white uppercase tracking-wider">Ikuti Kami</h2>
                    <p class="text-xs text-white/75 leading-relaxed">
                        Kanal media sosial resmi Dinas Pariwisata Kota Palembang untuk informasi destinasi dan agenda wisata.
                    </p>
                    <div class="flex items-center space-x-4 pt-1">
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/pariwisata.palembang/"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram Dinas Pariwisata Kota Palembang"
                           title="Instagram: @pariwisata.palembang"
                           class="text-white/80 hover:text-white transition duration-150 inline-flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                        </a>

                        <!-- TikTok -->
                        <a href="https://www.tiktok.com/@charmingpalembang"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="TikTok Charming Palembang"
                           title="TikTok: @charmingpalembang"
                           class="text-white/80 hover:text-white transition duration-150 inline-flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.81a8.24 8.24 0 0 0 4.76 1.5v-3.4a4.85 4.85 0 0 1-1-.22z" />
                            </svg>
                        </a>

                        <!-- Facebook -->
                        <a href="https://web.facebook.com/charming.palembang"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Facebook Charming Palembang"
                           title="Facebook: Charming Palembang"
                           class="text-white/80 hover:text-white transition duration-150 inline-flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z" />
                            </svg>
                        </a>

                        <!-- YouTube -->
                        <a href="https://www.youtube.com/c/palembangtourismchannel"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="YouTube Palembang Tourism Channel"
                           title="YouTube: Palembang Tourism Channel"
                           class="text-white/80 hover:text-white transition duration-150 inline-flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                            </svg>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-xs text-white/60 space-y-2 sm:space-y-0">
                <p>© {{ date('Y') }} Pemerintah Kota Palembang, Dinas Pariwisata. Seluruh hak cipta dilindungi undang-undang.</p>
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span class="text-white/90">{{ number_format($globalTotalVerified ?? 0, 0, ',', '.') }} Titik Usaha Terverifikasi Geospasial</span>
                </div>
            </div>
        </div>
    </footer>
    @endunless

    <!-- Modal Partisipasi Publik: Lapor Pemutakhiran Data Usaha (VGI) -->
    <div id="modal-lapor-usaha" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-lapor-title" role="dialog" aria-modal="true">
        <!-- Backdrop Gelap -->
        <div class="fixed inset-0 bg-slate-950/60 transition-opacity" onclick="tutupModalLaporUsaha()"></div>

        <div class="flex min-h-full items-center justify-center p-3 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200">

                <!-- Header Modal (Sederhana, Bersih, Tanpa Simbol) -->
                <div class="bg-ampera-800 px-4 sm:px-5 py-3 flex items-center justify-between text-white">
                    <div>
                        <h3 id="modal-lapor-title" class="text-sm font-bold text-white leading-tight">Pembaruan Data Usaha Pariwisata</h3>
                        <p class="text-[11px] text-white/80 mt-0.5">Partisipasi publik verifikasi kondisi faktual lapangan</p>
                    </div>
                    <button type="button" onclick="tutupModalLaporUsaha()" class="text-white/70 hover:text-white p-1 rounded-lg hover:bg-white/10 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body Formulir Ringkas & Proporsional -->
                <form id="form-lapor-usaha" class="p-4 sm:p-5 space-y-3">
                    <input type="hidden" id="lapor-id-usaha" name="id_usaha" value="">

                    <!-- Tempat Usaha yang Dilaporkan -->
                    <div class="bg-slate-50 p-2.5 rounded-lg border border-slate-200">
                        <span class="text-[10px] uppercase font-bold tracking-wider text-slate-500">Tempat Usaha yang Dilaporkan:</span>
                        <h4 id="lapor-nama-usaha" class="font-bold text-xs sm:text-sm text-slate-900 mt-0.5 truncate">-</h4>
                        <p id="lapor-alamat-usaha" class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">-</p>
                    </div>

                    <!-- Input: Nama Pelapor -->
                    <div>
                        <label for="lapor-nama-pelapor" class="block text-[11px] font-semibold text-slate-700 mb-1">Nama Pelapor <span class="text-rose-500">*</span></label>
                        <input type="text" id="lapor-nama-pelapor" name="nama_pelapor" required maxlength="100" placeholder="Nama lengkap atau panggilan Anda" class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white text-slate-800">
                    </div>

                    <!-- Input: Kontak Pelapor (Opsional) -->
                    <div>
                        <label for="lapor-kontak-pelapor" class="block text-[11px] font-semibold text-slate-700 mb-1">No. Kontak / WhatsApp / Email <span class="text-slate-500 font-normal">(Opsional)</span></label>
                        <input type="text" id="lapor-kontak-pelapor" name="kontak_pelapor" maxlength="100" placeholder="0812... atau email@domain.com" class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white text-slate-800">
                        <p class="text-[10px] text-slate-500 mt-0.5">Digunakan staf Dinas Pariwisata jika diperlukan konfirmasi faktual.</p>
                    </div>

                    <!-- Input: Jenis Perubahan -->
                    <div>
                        <label for="lapor-tipe" class="block text-[11px] font-semibold text-slate-700 mb-1">Jenis Perubahan Kondisi Usaha <span class="text-rose-500">*</span></label>
                        <select id="lapor-tipe" name="tipe_laporan" required class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white text-slate-800">
                            <option value="tutup_permanen">Toko / Usaha Sudah Tutup Permanen (Bangkrut/Kosong)</option>
                            <option value="tutup_sementara">Toko Tutup Sementara (Renovasi / Pindah Pemilik)</option>
                            <option value="ganti_nama">Nama Toko / Merek Berganti</option>
                            <option value="pindah_lokasi">Tempat Usaha Pindah Lokasi / Koordinat Bergeser</option>
                            <option value="lainnya">Koreksi Informasi / Keterangan Lainnya</option>
                        </select>
                    </div>

                    <!-- Input: Deskripsi / Keterangan -->
                    <div>
                        <label for="lapor-deskripsi" class="block text-[11px] font-semibold text-slate-700 mb-1">Rincian Laporan Lapangan <span class="text-rose-500">*</span></label>
                        <textarea id="lapor-deskripsi" name="deskripsi_laporan" rows="2" required maxlength="1000" placeholder="Contoh: Usaha ini sudah tidak beroperasi lagi sejak bulan lalu, bangunannya sekarang disewakan..." class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white text-slate-800 resize-none"></textarea>
                    </div>

                    <!-- Alert Feedback Box -->
                    <div id="lapor-alert" class="hidden p-2.5 rounded-lg text-xs"></div>

                    <!-- Footer Buttons -->
                    <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-100">
                        <button type="button" onclick="tutupModalLaporUsaha()" class="px-3.5 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition cursor-pointer">Batal</button>
                        <button type="submit" id="btn-submit-lapor" class="px-4 py-1.5 text-xs font-bold text-white bg-ampera-800 hover:bg-ampera-900 rounded-lg shadow-sm transition flex items-center space-x-1.5 cursor-pointer">
                            <span id="btn-submit-lapor-text">Kirim Laporan Pembaruan</span>
                            <svg id="btn-submit-lapor-spinner" class="hidden w-3.5 h-3.5 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Toggle Script & Global Modal Lapor Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', function() {
                    menu.classList.toggle('hidden');
                });
            }

            // Handler form lapor usaha
            const formLapor = document.getElementById('form-lapor-usaha');
            if (formLapor) {
                formLapor.addEventListener('submit', function(e) {
                    e.preventDefault();
                    kirimFormLaporUsaha();
                });
            }
        });

        // Fungsi Global: Buka Modal Lapor Usaha
        window.bukaModalLaporUsaha = function(idUsaha, namaUsaha, alamatUsaha) {
            const modal = document.getElementById('modal-lapor-usaha');
            const idInput = document.getElementById('lapor-id-usaha');
            const namaEl = document.getElementById('lapor-nama-usaha');
            const alamatEl = document.getElementById('lapor-alamat-usaha');
            const alertBox = document.getElementById('lapor-alert');

            if (!modal) return;

            idInput.value = idUsaha || '';
            namaEl.textContent = namaUsaha || 'Nama Usaha Tidak Tertera';
            alamatEl.textContent = alamatUsaha || 'Kota Palembang';

            if (alertBox) {
                alertBox.classList.add('hidden');
                alertBox.textContent = '';
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        };

        // Fungsi Global: Tutup Modal Lapor Usaha
        window.tutupModalLaporUsaha = function() {
            const modal = document.getElementById('modal-lapor-usaha');
            if (!modal) return;
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };

        // Fungsi Kirim Form via AJAX
        async function kirimFormLaporUsaha() {
            const idUsaha = document.getElementById('lapor-id-usaha').value;
            const namaPelapor = document.getElementById('lapor-nama-pelapor').value;
            const kontakPelapor = document.getElementById('lapor-kontak-pelapor').value;
            const tipeLaporan = document.getElementById('lapor-tipe').value;
            const deskripsi = document.getElementById('lapor-deskripsi').value;

            const btnSubmit = document.getElementById('btn-submit-lapor');
            const btnText = document.getElementById('btn-submit-lapor-text');
            const btnSpinner = document.getElementById('btn-submit-lapor-spinner');
            const alertBox = document.getElementById('lapor-alert');

            if (!idUsaha || !namaPelapor || !deskripsi) {
                alertBox.className = 'p-3 rounded-lg text-xs bg-rose-50 text-rose-700 border border-rose-200';
                alertBox.textContent = 'Mohon lengkapi seluruh kolom yang wajib diisi.';
                alertBox.classList.remove('hidden');
                return;
            }

            // Set loading state
            btnSubmit.disabled = true;
            btnText.textContent = 'Mengirim...';
            btnSpinner.classList.remove('hidden');
            alertBox.classList.add('hidden');

            try {
                const response = await fetch("{{ route('api.laporan.kirim') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        id_usaha: parseInt(idUsaha, 10),
                        nama_pelapor: namaPelapor,
                        kontak_pelapor: kontakPelapor,
                        tipe_laporan: tipeLaporan,
                        deskripsi_laporan: deskripsi,
                    }),
                });

                const result = await response.json().catch(() => ({}));

                if (response.ok && result.success) {
                    alertBox.className = 'p-3 rounded-lg text-xs bg-emerald-50 text-emerald-800 border border-emerald-200';
                    alertBox.textContent = result.message || 'Laporan berhasil dikirim. Terima kasih atas partisipasi Anda!';
                    alertBox.classList.remove('hidden');

                    // Reset form fields
                    document.getElementById('lapor-nama-pelapor').value = '';
                    document.getElementById('lapor-kontak-pelapor').value = '';
                    document.getElementById('lapor-deskripsi').value = '';

                    // Tutup modal otomatis setelah 2 detik
                    setTimeout(() => {
                        tutupModalLaporUsaha();
                    }, 2200);
                } else {
                    alertBox.className = 'p-3 rounded-lg text-xs bg-rose-50 text-rose-700 border border-rose-200';
                    alertBox.textContent = result.message || 'Terjadi kesalahan saat mengirim laporan.';
                    alertBox.classList.remove('hidden');
                }
            } catch (err) {
                alertBox.className = 'p-3 rounded-lg text-xs bg-rose-50 text-rose-700 border border-rose-200';
                alertBox.textContent = 'Gagal terhubung ke server. Periksa koneksi internet Anda.';
                alertBox.classList.remove('hidden');
            } finally {
                btnSubmit.disabled = false;
                btnText.textContent = 'Kirim Laporan Pembaruan';
                btnSpinner.classList.add('hidden');
            }
        }

        // Kontrol Modal Konfirmasi Logout Kustom
        function openModalLogout() {
            const modal = document.getElementById('modal-confirm-logout');
            if (modal) modal.classList.remove('hidden');
        }

        function closeModalLogout() {
            const modal = document.getElementById('modal-confirm-logout');
            if (modal) modal.classList.add('hidden');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModalLogout();
                if (typeof closeModalLaporUsaha === 'function') {
                    closeModalLaporUsaha();
                }
            }
        });
    </script>

    <!-- Modal UI konfirmasi logout kustom (desain elegan dokumen WebGIS) -->
    <div id="modal-confirm-logout" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-logout-title" role="dialog" aria-modal="true">
        <!-- Backdrop Gelap dengan Blur -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalLogout()"></div>

        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-sm rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden p-6 text-center transform transition-all">

                <!-- Judul & Keterangan (Langsung Teks, Tanpa Ikon) -->
                <h3 id="modal-logout-title" class="text-base font-bold text-slate-900 mb-2">
                    Konfirmasi Keluar Sistem
                </h3>
                <p class="text-xs text-slate-600 mb-6 leading-relaxed">
                    Apakah Anda yakin ingin mengakhiri sesi administrator dan kembali ke Halaman Beranda Publik?
                </p>

                <!-- Tombol Aksi Kustom -->
                <div class="flex items-center justify-center space-x-3">
                    <button type="button"
                        onclick="closeModalLogout()"
                        class="w-1/2 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                        Batal
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="w-1/2">
                        @csrf
                        <button type="submit"
                            class="w-full px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 transition shadow-xs cursor-pointer">
                            Ya, Keluar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Ruang skrip javascript tambahan -->
    @yield('scripts')
</body>

</html>