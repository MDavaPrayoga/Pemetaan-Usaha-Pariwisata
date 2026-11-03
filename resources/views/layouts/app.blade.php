<!DOCTYPE html>
<html lang="id">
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

    <!-- Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Ruang style tambahan -->
    @yield('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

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
                        <!-- Logo Charming Palembang (Putih) -->
                        <img src="{{ asset('images/charmingputih.png') }}" 
                             alt="Logo Dinas Pariwisata Kota Palembang" 
                             class="h-8 w-auto object-contain drop-shadow-sm">
                    </div>
                    <div class="border-l border-white/20 pl-3 hidden sm:block">
                        <div class="flex items-center space-x-2">
                            <span class="text-base font-bold tracking-tight text-white leading-tight">SIP-WISATA</span>
                            <span class="text-[10px] bg-white/20 text-white font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider">Palembang</span>
                        </div>
                        <p class="text-[11px] text-white/80 leading-tight">Dinas Pariwisata Kota Palembang</p>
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
                            @if(auth()->user()->isPimpinan())
                                <span class="inline-flex items-center space-x-1.5 bg-amber-400 text-ampera-950 font-bold px-2.5 py-1 rounded-lg text-xs shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-ampera-900"></span>
                                    <span>Pimpinan Dinas</span>
                                </span>
                                <a href="{{ route('admin.dashboard') }}" 
                                    class="inline-flex items-center space-x-1.5 bg-white/20 hover:bg-white/30 border border-white/30 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition duration-150">
                                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <span>Dashboard Eksekutif</span>
                                </a>
                            @else
                                <span class="inline-flex items-center space-x-1.5 bg-white/20 text-white font-semibold px-2.5 py-1 rounded-lg text-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    <span>Admin Operator</span>
                                </span>
                                <a href="{{ route('admin.usaha.index') }}" 
                                    class="inline-flex items-center space-x-1.5 bg-white/20 hover:bg-white/30 border border-white/30 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition duration-150">
                                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                    </svg>
                                    <span>Meja Kerja Data</span>
                                </a>
                                <a href="{{ route('admin.dashboard') }}" 
                                    class="inline-flex items-center space-x-1.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white/90 hover:text-white px-2.5 py-1.5 rounded-lg text-xs font-medium transition duration-150"
                                    title="Dashboard Mutu Data">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="inline-flex items-center space-x-1 bg-black/25 hover:bg-black/40 text-white/90 hover:text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold transition duration-150">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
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
                    <button id="mobile-menu-btn" type="button" class="p-2 rounded-lg bg-white/10 hover:bg-white/20 text-white focus:outline-none" aria-label="Buka Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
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
                    @if(auth()->user()->isPimpinan())
                        <div class="px-3 py-1 text-xs font-bold text-amber-300">Akun: Pimpinan Dinas</div>
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-md">Dashboard Eksekutif</a>
                    @else
                        <div class="px-3 py-1 text-xs font-bold text-emerald-300">Akun: Admin Operator</div>
                        <a href="{{ route('admin.usaha.index') }}" class="block px-3 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-md">Meja Kerja Data (2.809)</a>
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-medium text-white hover:bg-white/10 rounded-md">Dashboard Mutu Data</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 text-sm font-semibold text-rose-200 hover:text-white">Keluar Sistem</button>
                    </form>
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
                        <img src="{{ asset('images/charmingputih.png') }}" alt="Logo Dinas Pariwisata Kota Palembang" class="h-9 w-auto object-contain">
                    </div>
                    <div>
                        <div class="text-white font-bold text-sm tracking-tight leading-tight">SIP-WISATA PALEMBANG</div>
                        <div class="text-[11px] text-white/70 leading-tight mt-0.5">Dinas Pariwisata Kota Palembang</div>
                    </div>
                    <p class="text-xs text-white/80 leading-relaxed">
                        Sistem informasi geospasial resmi untuk pemetaan persebaran dan kawasan sentra usaha pariwisata di 18 kecamatan Kota Palembang.
                    </p>
                </div>

                <!-- Kolom 2: Kantor & Kontak Resmi -->
                <div class="space-y-3">
                    <h2 class="text-xs font-bold text-white uppercase tracking-wider">Kantor & Kontak</h2>
                    <div class="space-y-2 text-xs text-white/80 leading-relaxed">
                        <p class="font-semibold text-white">Dinas Pariwisata Kota Palembang</p>
                        <p class="text-white/70">
                            Jl. Gubernur H. A Bastari, 15 Ulu, Kecamatan Seberang Ulu I, Kota Palembang, Sumatera Selatan 30267
                        </p>
                        <div class="pt-1 space-y-0.5 text-white/70">
                            <p>Surel: <span class="text-white/90">pariwisata@palembang.go.id</span></p>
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

                <!-- Kolom 4: Informasi Akademis -->
                <div class="space-y-3">
                    <h2 class="text-xs font-bold text-white uppercase tracking-wider">Informasi Akademis</h2>
                    <div class="space-y-1.5 text-xs text-white/80 leading-relaxed">
                        <p class="font-semibold text-white">Politeknik Negeri Sriwijaya</p>
                        <p class="text-white/70">Jurusan Manajemen Informatika</p>
                        <p class="text-white/70">Program Sarjana Terapan (D4)</p>
                        <div class="pt-2 border-t border-white/10 text-[11px] text-white/70">
                            Peneliti: <strong class="text-white">M. Dava Prayoga</strong><br>
                            Tahun Akademik: 2025/2026
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-xs text-white/60 space-y-2 sm:space-y-0">
                <p>© 2026 Pemerintah Kota Palembang — Dinas Pariwisata. Seluruh hak cipta dilindungi undang-undang.</p>
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span class="text-white/90">1.421 Titik Usaha Terverifikasi Geospasial</span>
                </div>
            </div>
        </div>
    </footer>
    @endunless

    <!-- Modal Partisipasi Publik: Lapor Pemutakhiran Data Usaha (VGI) -->
    <div id="modal-lapor-usaha" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-lapor-title" role="dialog" aria-modal="true">
        <!-- Backdrop Gelap -->
        <div class="fixed inset-0 bg-slate-950/60 transition-opacity" onclick="tutupModalLaporUsaha()"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-200">
                
                <!-- Header Modal -->
                <div class="bg-ampera-800 px-6 py-4 flex items-center justify-between text-white">
                    <div class="flex items-center space-x-2.5">
                        <div class="p-2 rounded-lg bg-white/10 text-white">
                            <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <div>
                            <h3 id="modal-lapor-title" class="text-sm sm:text-base font-bold text-white leading-tight">Lapor Pemutakhiran Usaha</h3>
                            <p class="text-[11px] text-white/80">Partisipasi publik verifikasi kondisi lapangan (VGI)</p>
                        </div>
                    </div>
                    <button type="button" onclick="tutupModalLaporUsaha()" class="text-white/70 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body Formulir -->
                <form id="form-lapor-usaha" class="p-6 space-y-4">
                    <input type="hidden" id="lapor-id-usaha" name="id_usaha" value="">

                    <!-- Tempat Usaha yang Dilaporkan -->
                    <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                        <span class="text-[10px] uppercase font-bold tracking-wider text-slate-500">Tempat Usaha yang Dilaporkan:</span>
                        <h4 id="lapor-nama-usaha" class="font-bold text-sm text-slate-900 mt-0.5">-</h4>
                        <p id="lapor-alamat-usaha" class="text-xs text-slate-500 mt-0.5 truncate">-</p>
                    </div>

                    <!-- Input: Nama Pelapor -->
                    <div>
                        <label for="lapor-nama-pelapor" class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelapor <span class="text-rose-500">*</span></label>
                        <input type="text" id="lapor-nama-pelapor" name="nama_pelapor" required maxlength="100" placeholder="Nama Anda (contoh: Warga Palembang / Budi)" class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white text-slate-800">
                    </div>

                    <!-- Input: Kontak Pelapor (Opsional) -->
                    <div>
                        <label for="lapor-kontak-pelapor" class="block text-xs font-semibold text-slate-700 mb-1">No. Kontak / WhatsApp / Email <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="text" id="lapor-kontak-pelapor" name="kontak_pelapor" maxlength="100" placeholder="0812... atau email@domain.com" class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white text-slate-800">
                        <p class="text-[10px] text-slate-400 mt-1">Digunakan oleh staf Dinas Pariwisata jika diperlukan konfirmasi faktual.</p>
                    </div>

                    <!-- Input: Jenis Perubahan -->
                    <div>
                        <label for="lapor-tipe" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Perubahan Kondisi Usaha <span class="text-rose-500">*</span></label>
                        <select id="lapor-tipe" name="tipe_laporan" required class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white text-slate-800">
                            <option value="tutup_permanen">Toko / Usaha Sudah Tutup Permanen (Bangkrut/Kosong)</option>
                            <option value="tutup_sementara">Toko Tutup Sementara (Renovasi / Pindah Pemilik)</option>
                            <option value="ganti_nama">Nama Toko / Merek Berganti</option>
                            <option value="pindah_lokasi">Tempat Usaha Pindah Lokasi / Koordinat Bergeser</option>
                            <option value="lainnya">Koreksi Informasi / Keterangan Lainnya</option>
                        </select>
                    </div>

                    <!-- Input: Deskripsi / Keterangan -->
                    <div>
                        <label for="lapor-deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Rincian Laporan Lapangan <span class="text-rose-500">*</span></label>
                        <textarea id="lapor-deskripsi" name="deskripsi_laporan" rows="3" required maxlength="1000" placeholder="Contoh: Usaha ini sudah tidak beroperasi lagi sejak bulan lalu, bangunannya sekarang disewakan..." class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white text-slate-800 resize-none"></textarea>
                    </div>

                    <!-- Alert Feedback Box -->
                    <div id="lapor-alert" class="hidden p-3 rounded-lg text-xs"></div>

                    <!-- Footer Buttons -->
                    <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-100">
                        <button type="button" onclick="tutupModalLaporUsaha()" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition">Batal</button>
                        <button type="submit" id="btn-submit-lapor" class="px-5 py-2 text-xs font-bold text-white bg-ampera-800 hover:bg-ampera-900 rounded-lg shadow-sm transition flex items-center space-x-1.5 cursor-pointer">
                            <span id="btn-submit-lapor-text">Kirim Laporan ke Dinas</span>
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
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                });
            }

            // Handler form lapor usaha
            const formLapor = document.getElementById('form-lapor-usaha');
            if (formLapor) {
                formLapor.addEventListener('submit', function (e) {
                    e.preventDefault();
                    kirimFormLaporUsaha();
                });
            }
        });

        // Fungsi Global: Buka Modal Lapor Usaha
        window.bukaModalLaporUsaha = function (idUsaha, namaUsaha, alamatUsaha) {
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
        window.tutupModalLaporUsaha = function () {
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
                const response = await fetch('/api/laporan-usaha', {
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

                const result = await response.json();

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
                btnText.textContent = 'Kirim Laporan ke Dinas';
                btnSpinner.classList.add('hidden');
            }
        }
    </script>

    <!-- Ruang skrip javascript tambahan -->
    @yield('scripts')
</body>
</html>
