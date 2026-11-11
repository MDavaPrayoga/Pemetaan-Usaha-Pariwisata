<!DOCTYPE html>
<html lang="id" class="overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ruang Eksekutif Pimpinan — Dinas Pariwisata Kota Palembang')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Leaflet Local Vendor -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

    <!-- Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            aside, header, nav, .no-print {
                display: none !important;
            }
            .md\:pl-64 {
                padding-left: 0 !important;
            }
            body {
                background-color: #ffffff !important;
                color: #000000 !important;
                font-size: 11pt !important;
            }
            .print-only {
                display: block !important;
            }
            .shadow-sm, .shadow-md, .shadow-lg, .shadow-xs {
                box-shadow: none !important;
            }
            .border {
                border-color: #cbd5e1 !important;
            }
        }
        .print-only {
            display: none;
        }
    </style>
    @yield('styles')
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-ampera-900 selection:text-white">

    <!-- ========================================================================= -->
    <!-- 1. SIDEBAR DESKTOP PIMPINAN DINAS (Lebar Tetap 64 = 16rem)                -->
    <!-- ========================================================================= -->
    <aside id="sidebar-desktop" class="hidden md:flex flex-col w-64 fixed inset-y-0 left-0 z-30 bg-ampera-950 text-white shadow-xl transition-all duration-200">
        
        <!-- Header Identitas Instansi -->
        <div class="p-4 border-b border-white/10 bg-ampera-900/40">
            <div class="flex items-center space-x-2.5">
                <div class="w-9 h-9 rounded-xl bg-white/10 p-1.5 flex items-center justify-center shrink-0 border border-white/20 shadow-xs">
                    <img src="{{ asset('assets/logo-palembang.png') }}" 
                         alt="Logo Pemkot Palembang" 
                         class="w-full h-full object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                    <span class="text-xs font-bold text-amber-300 hidden items-center justify-center">PLG</span>
                </div>
                <div class="min-w-0">
                    <span class="text-xs font-black tracking-tight text-white block truncate">WebGIS Pariwisata</span>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-amber-400 text-ampera-950 shadow-xs mt-0.5">
                        Ruang Eksekutif Pimpinan
                    </span>
                </div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-white/10">
                <span class="text-[10px] font-bold uppercase tracking-wider text-white/80 block leading-tight">Pemerintah Kota Palembang</span>
                <span class="text-xs text-amber-300 font-semibold block leading-tight mt-0.5">Dinas Pariwisata</span>
            </div>
        </div>

        <!-- Menu Navigasi Eksklusif Pimpinan -->
        <div class="flex-1 overflow-y-auto py-3">
            <nav class="px-3 space-y-1">
                
                <div class="px-3 py-1.5 text-[9.5px] font-bold uppercase tracking-wider text-white/40">
                    Menu Utama Eksekutif
                </div>

                <!-- 1. Dashboard Eksekutif -->
                <a href="{{ route('pimpinan.dashboard') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('pimpinan.dashboard') ? 'bg-ampera-900 text-white font-bold shadow-xs border border-white/10' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('pimpinan.dashboard') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Dashboard Eksekutif</span>
                </a>

                <!-- 2. Meja Kerja Penetapan Sentra & Rekomendasi DBSCAN -->
                <a href="{{ route('pimpinan.klaster.index') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('pimpinan.klaster.*') ? 'bg-ampera-900 text-white font-bold shadow-xs border border-white/10' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('pimpinan.klaster.*') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                    <span>Penetapan Sentra (DBSCAN)</span>
                </a>

                <div class="pt-4 pb-1.5 px-3 text-[9.5px] font-bold uppercase tracking-wider text-white/40">
                    Akses Luar
                </div>

                <!-- Tautan ke Portal Publik -->
                <a href="{{ route('beranda') }}" target="_blank"
                   class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-white/70 hover:bg-white/10 hover:text-white transition duration-150">
                    <div class="flex items-center space-x-3">
                        <svg class="w-4 h-4 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        <span>Portal Peta Publik</span>
                    </div>
                    <span class="text-[10px] text-white/40">&nearr;</span>
                </a>

            </nav>
        </div>

        <!-- Bagian Bawah Sidebar: Profil Pejabat Pimpinan & Keluar -->
        <div class="p-4 border-t border-white/10 bg-ampera-900/30 space-y-3">
            <div>
                <div class="flex items-center justify-between">
                    <span class="font-bold text-white text-xs truncate max-w-36" title="{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}">
                        {{ auth()->user()->nama_lengkap ?? auth()->user()->username }}
                    </span>
                    <span class="px-1.5 py-0.5 rounded text-[9.5px] font-bold bg-amber-400 text-ampera-950 uppercase">
                        Pimpinan
                    </span>
                </div>
                @if(auth()->user()->jabatan)
                    <p class="text-[10.5px] text-amber-200/90 font-medium truncate mt-0.5" title="{{ auth()->user()->jabatan }}">
                        {{ auth()->user()->jabatan }}
                    </p>
                @endif
                @if(auth()->user()->nip)
                    <p class="text-[9.5px] font-mono text-white/60 truncate mt-0.5">
                        NIP. {{ auth()->user()->nip }}
                    </p>
                @endif
            </div>

            <!-- Tombol Keluar dengan Modal UI Kustom -->
            <button type="button" 
                    onclick="openModalLogoutPimpinan()"
                    class="w-full flex items-center justify-center space-x-2 px-3 py-2 rounded-xl text-xs font-bold text-white bg-white/10 hover:bg-rose-900/80 hover:text-white transition duration-150 cursor-pointer">
                <svg class="w-3.5 h-3.5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar Sistem</span>
            </button>
        </div>

    </aside>

    <!-- ========================================================================= -->
    <!-- 2. KONTEN UTAMA (Margin Kiri 64 pada Layar Desktop)                        -->
    <!-- ========================================================================= -->
    <div class="md:pl-64 flex flex-col flex-1 min-h-screen">
        
        <!-- Topbar Sederhana & Tombol Drawer Mobile -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-20 shadow-2xs">
            <div class="px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
                
                <!-- Kiri: Toggle Drawer Mobile & Breadcrumb -->
                <div class="flex items-center space-x-3">
                    <button type="button" 
                            id="btn-mobile-pimpinan-toggle"
                            class="md:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                            aria-label="Buka Menu Navigasi Pimpinan">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <span class="text-xs font-bold text-slate-900">Ruang Eksekutif Pimpinan Dinas Pariwisata</span>
                        <span class="hidden sm:inline-block text-[11px] text-slate-400 ml-2 font-mono">
                            {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                        </span>
                    </div>
                </div>

                <!-- Kanan: Indikator Pejabat & Quick Action -->
                <div class="flex items-center space-x-2">
                    <span class="hidden lg:inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-900 border border-amber-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Sesi Aktif: {{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</span>
                    </span>
                </div>

            </div>
        </header>

        <!-- Area Konten Utama Halaman -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>

        <!-- Footer Ringkas Panel Pimpinan -->
        <footer class="bg-white border-t border-slate-200 py-3.5 px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} Dinas Pariwisata Kota Palembang &mdash; Penelitian Mandiri D4 Manajemen Informatika Polsri</span>
            <span class="text-[11px] text-slate-400 font-mono">WebGIS Pemetaan &amp; Klasterisasi Spasial DBSCAN</span>
        </footer>

    </div>

    <!-- ========================================================================= -->
    <!-- 3. DRAWER MOBILE NAVIGASI PIMPINAN                                        -->
    <!-- ========================================================================= -->
    <div id="drawer-mobile-pimpinan" class="fixed inset-0 z-50 hidden md:hidden">
        <div id="drawer-pimpinan-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>
        <div class="fixed inset-y-0 left-0 w-64 bg-ampera-950 text-white shadow-2xl flex flex-col z-10">
            
            <div class="p-4 border-b border-white/10 flex items-center justify-between">
                <span class="text-xs font-black text-amber-300">Eksekutif Pimpinan</span>
                <button type="button" id="btn-close-pimpinan-drawer" class="p-1 rounded-lg text-white/70 hover:text-white hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <nav class="flex-1 p-3 space-y-1">
                <a href="{{ route('pimpinan.dashboard') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('pimpinan.dashboard') ? 'bg-ampera-900 text-white font-bold' : 'text-white/80' }}">
                    <span>Dashboard Eksekutif</span>
                </a>
                <a href="{{ route('pimpinan.klaster.index') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('pimpinan.klaster.*') ? 'bg-ampera-900 text-white font-bold' : 'text-white/80' }}">
                    <span>Penetapan Sentra (DBSCAN)</span>
                </a>
                <a href="{{ route('beranda') }}" target="_blank"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-white/70">
                    <span>Lihat Portal Publik &nearr;</span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/10 bg-ampera-900/30">
                <button type="button" 
                        onclick="openModalLogoutPimpinan()"
                        class="w-full py-2 rounded-xl text-xs font-bold bg-white/10 hover:bg-rose-900 text-white">
                    Keluar Sistem
                </button>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 4. MODAL KONFIRMASI KELUAR SISTEM (Bebas Alert Bawaan Browser)             -->
    <!-- ========================================================================= -->
    <div id="modal-logout-pimpinan" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalLogoutPimpinan()"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-sm rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden text-center p-6 space-y-4">
                
                <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-900 mx-auto flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-slate-900">Keluar dari Ruang Eksekutif?</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Sesi login Pimpinan Dinas akan diakhiri dan Anda akan dikembalikan ke halaman beranda publik.
                    </p>
                </div>

                <div class="pt-2 flex items-center justify-center space-x-2">
                    <button type="button" onclick="closeModalLogoutPimpinan()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-ampera-900 hover:bg-ampera-950 text-white shadow-xs transition cursor-pointer">Ya, Keluar</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts Pengendali Navigasi & Modal -->
    <script>
        // Modal Logout
        function openModalLogoutPimpinan() {
            document.getElementById('modal-logout-pimpinan').classList.remove('hidden');
        }

        function closeModalLogoutPimpinan() {
            document.getElementById('modal-logout-pimpinan').classList.add('hidden');
        }

        // Mobile Drawer
        const btnToggleDrawer = document.getElementById('btn-mobile-pimpinan-toggle');
        const drawerMobile = document.getElementById('drawer-mobile-pimpinan');
        const btnCloseDrawer = document.getElementById('btn-close-pimpinan-drawer');
        const drawerBackdrop = document.getElementById('drawer-pimpinan-backdrop');

        if (btnToggleDrawer && drawerMobile) {
            btnToggleDrawer.addEventListener('click', function() {
                drawerMobile.classList.remove('hidden');
            });
        }

        if (btnCloseDrawer && drawerMobile) {
            btnCloseDrawer.addEventListener('click', function() {
                drawerMobile.classList.add('hidden');
            });
        }

        if (drawerBackdrop && drawerMobile) {
            drawerBackdrop.addEventListener('click', function() {
                drawerMobile.classList.add('hidden');
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModalLogoutPimpinan();
                if (drawerMobile) drawerMobile.classList.add('hidden');
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
