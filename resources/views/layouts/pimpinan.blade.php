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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet Local Vendor -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

    <!-- Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            aside, header, nav, footer, .no-print {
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
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

    <!-- 1. Sidebar Kiri Pimpinan Dinas (Selaras Admin: bg-ampera-800) -->
    <aside id="pimpinan-sidebar" 
           class="fixed inset-y-0 left-0 z-50 w-64 bg-ampera-800 text-white flex flex-col justify-between border-r border-white/15 shadow-xl transform -translate-x-full md:translate-x-0 transition-transform duration-200 ease-in-out no-print">
        
        <div>
            <!-- Header Brand Instansi -->
            <div class="p-4 border-b border-white/15 bg-ampera-900/40">
                <div class="flex items-center space-x-2.5">
                    <img src="{{ asset('images/palembang.png') }}" 
                         alt="Logo Kota Palembang" 
                         class="h-9 w-auto object-contain">
                    <img src="{{ asset('images/charmingwarna.png') }}" 
                         alt="Logo Dinas Pariwisata Kota Palembang" 
                         class="h-7 w-auto object-contain">
                </div>
                <div class="mt-2.5 pt-2 border-t border-white/15">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-white/90 block leading-tight">Pemerintah Kota Palembang</span>
                    <span class="text-xs text-amber-300 font-semibold block leading-tight mt-0.5">Dinas Pariwisata</span>
                </div>
            </div>

            <!-- Menu Navigasi Utama Pimpinan (Selaras Desain Admin) -->
            <nav class="p-3.5 space-y-1">
                
                <div class="px-3 pt-1 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-white/50">
                    Ruang Eksekutif
                </div>

                <!-- 1. Dashboard Eksekutif -->
                <a href="{{ route('pimpinan.dashboard') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('pimpinan.dashboard') ? 'bg-ampera-900 text-white font-bold shadow-xs border border-white/10' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('pimpinan.dashboard') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Dashboard Eksekutif</span>
                </a>

                <!-- 2. Penetapan Sentra (DBSCAN) -->
                <a href="{{ route('pimpinan.klaster.index') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('pimpinan.klaster.*') ? 'bg-ampera-900 text-white font-bold shadow-xs border border-white/10' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('pimpinan.klaster.*') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                    <span>Penetapan Sentra (DBSCAN)</span>
                </a>

                <div class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-white/50">
                    Dokumentasi &amp; Publik
                </div>

                <!-- 3. Cetak Lembar Dokumen Resmi -->
                <a href="{{ route('pimpinan.laporan.cetak') }}" target="_blank"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-white/80 hover:bg-white/10 hover:text-white transition duration-150">
                    <svg class="w-4 h-4 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Dokumen Resmi</span>
                </a>

                <!-- 4. Portal Peta Publik -->
                <a href="{{ route('beranda') }}" target="_blank"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-white/80 hover:bg-white/10 hover:text-white transition duration-150">
                    <svg class="w-4 h-4 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>Lihat Web Publik</span>
                </a>

            </nav>
        </div>

        <!-- Bagian Bawah Sidebar: Profil Pejabat Pimpinan & Keluar -->
        <div class="p-4 border-t border-white/15 bg-ampera-900/30 space-y-3">
            <div class="px-1 space-y-1">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-white truncate max-w-32">{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</span>
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-400 text-ampera-950 uppercase">Pimpinan</span>
                </div>
                @if(auth()->user()->jabatan)
                    <p class="text-[11px] text-amber-200/90 font-medium truncate" title="{{ auth()->user()->jabatan }}">
                        {{ auth()->user()->jabatan }}
                    </p>
                @endif
                @if(auth()->user()->nip)
                    <p class="text-[10px] font-mono text-white/70 truncate">
                        NIP. {{ auth()->user()->nip }}
                    </p>
                @endif
            </div>

            <!-- Tombol Keluar dengan Modal UI Kustom -->
            <button type="button" 
                    onclick="openModalLogout()"
                    class="w-full flex items-center justify-center space-x-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-rose-100 hover:text-white hover:bg-black/20 transition duration-150 cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar</span>
            </button>
        </div>

    </aside>

    <!-- Backdrop Mobile untuk Menutup Sidebar -->
    <div id="pimpinan-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden no-print"></div>

    <!-- 2. Area Kerja Sebelah Kanan (Selaras Admin) -->
    <div class="flex-1 md:pl-64 flex flex-col min-h-screen min-w-0 w-full">
        
        <!-- Topbar Atas: Breadcrumb & Profil Akun (Selaras Admin h-16) -->
        <header class="sticky top-0 z-30 bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 no-print w-full min-w-0">
            
            <!-- Sisi Kiri: Tombol Hamburger Mobile & Breadcrumb -->
            <div class="flex items-center space-x-3">
                <button id="pimpinan-sidebar-toggle-btn" 
                        type="button" 
                        class="p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none md:hidden" 
                        aria-label="Buka Menu Samping">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <nav class="flex items-center text-xs text-slate-500" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1.5 sm:space-x-2">
                        <li class="inline-flex items-center text-slate-400 font-medium">
                            <span>Ruang Pimpinan</span>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-3.5 h-3.5 text-slate-300 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-semibold text-slate-800 text-xs sm:text-sm">@yield('topbar-title', 'Dashboard Eksekutif')</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>

            <!-- Sisi Kanan: Akses Portal Publik & Profil Akun -->
            <div class="flex items-center space-x-2.5 sm:space-x-3">
                
                <!-- Tombol Lihat Web Publik -->
                <a href="{{ route('beranda') }}" 
                   target="_blank" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 hover:text-slate-900 border border-slate-200 transition duration-150"
                   title="Buka Website Publik (Tab Baru)">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span class="hidden sm:inline">Lihat Web Publik</span>
                </a>

                <div class="h-5 w-px bg-slate-200"></div>

                <!-- Avatar Akun Pimpinan -->
                <div class="flex items-center space-x-2 pl-1">
                    <div class="w-8 h-8 rounded-lg bg-ampera-900 text-amber-300 flex items-center justify-center font-bold text-xs uppercase border border-amber-400/40">
                        P
                    </div>
                    <div class="hidden sm:block text-left">
                        <span class="text-xs font-bold text-slate-800 block truncate max-w-36">{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</span>
                        <span class="text-[10px] text-slate-500 block">Pimpinan Dinas</span>
                    </div>
                </div>

            </div>
        </header>

        <!-- Area Konten Utama Halaman (Selaras Admin) -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0 w-full">
            @yield('content')
        </main>

        <!-- Footer Halaman (Selaras Admin) -->
        <footer class="bg-white border-t border-slate-200 py-4 px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500 no-print">
            &copy; {{ date('Y') }} Dinas Pariwisata Kota Palembang &bull; Ruang Eksekutif Pengambilan Kebijakan Spasial Pariwisata
        </footer>

    </div>

    <!-- Modal Konfirmasi Logout Kustom (Selaras Admin) -->
    <div id="modal-confirm-logout" class="fixed inset-0 z-50 hidden overflow-y-auto no-print" aria-labelledby="modal-logout-title" role="dialog" aria-modal="true">
        <!-- Backdrop Gelap dengan Blur -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalLogout()"></div>

        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-sm rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden p-6 text-center transform transition-all">
                
                <h3 id="modal-logout-title" class="text-base font-bold text-slate-900 mb-2">
                    Konfirmasi Keluar Sistem
                </h3>
                <p class="text-xs text-slate-500 mb-6 leading-relaxed">
                    Sesi kerja Anda akan diakhiri. Pastikan seluruh pengesahan kebijakan sentra pariwisata telah disimpan.
                </p>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-center space-x-3">
                    <button type="button" 
                            onclick="closeModalLogout()" 
                            class="w-1/2 px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                        Batal
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="w-1/2 m-0 p-0">
                        @csrf
                        <button type="submit" 
                                class="w-full px-4 py-2 rounded-xl bg-ampera-800 hover:bg-ampera-900 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                            Ya, Keluar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Toggle Sidebar Mobile
        const sidebar = document.getElementById('pimpinan-sidebar');
        const backdrop = document.getElementById('pimpinan-sidebar-backdrop');
        const toggleBtn = document.getElementById('pimpinan-sidebar-toggle-btn');

        if (toggleBtn && sidebar && backdrop) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            });

            backdrop.addEventListener('click', function() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            });
        }

        // Modal Logout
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
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
