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

    <!-- Ruang style tambahan -->
    @yield('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

    <!-- 1. Sidebar Kiri Tetap (Desktop) & Drawer (Mobile) -->
    <aside id="admin-sidebar" 
           class="fixed inset-y-0 left-0 z-50 w-64 bg-ampera-950 text-white flex flex-col justify-between border-r border-ampera-900/60 shadow-xl transform -translate-x-full md:translate-x-0 transition-transform duration-200 ease-in-out no-print">
        
        <!-- Bagian Atas: Identitas Lembaga & Logo -->
        <div>
            <!-- Header Brand -->
            <div class="p-5 border-b border-white/10 flex items-center space-x-3">
                <img src="{{ asset('images/palembang.png') }}" 
                     alt="Logo Kota Palembang" 
                     class="h-10 w-auto object-contain drop-shadow-sm">
                <img src="{{ asset('images/charmingputih.png') }}" 
                     alt="Logo Dinas Pariwisata" 
                     class="h-9 w-auto object-contain drop-shadow-sm">
                <div class="border-l border-white/20 pl-3">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-white block leading-tight">Pemkot Palembang</span>
                    <span class="text-[10px] text-ampera-200 block leading-tight mt-0.5">Dinas Pariwisata</span>
                </div>
            </div>

            <!-- Sub-Badge Ruang Kerja Internal -->
            <div class="px-5 py-3 bg-white/5 border-b border-white/10 flex items-center justify-between text-xs">
                <span class="text-white/70 font-medium">Panel Pengendali</span>
                @if(auth()->user()->isPimpinan())
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-ampera-950 uppercase tracking-wider">Pimpinan</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white uppercase tracking-wider">Admin</span>
                @endif
            </div>

            <!-- Menu Navigasi Samping Kiri -->
            <nav class="p-4 space-y-1.5">
                <div class="text-[10px] font-bold uppercase tracking-wider text-white/40 px-3 pt-2 pb-1">
                    Menu Utama
                </div>

                <!-- 1. Dashboard Eksekutif -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-ampera-800 text-white shadow-xs border border-white/15' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Dashboard Mutu &amp; Analisis</span>
                </a>

                <!-- 2. Kelola Pengguna (Hanya Akses Administrator) -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.pengguna.index') }}" 
                       class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.pengguna.*') ? 'bg-ampera-800 text-white shadow-xs border border-white/15' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.pengguna.*') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Kelola Pengguna</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Bagian Bawah Sidebar: Profil Pengguna & Aksi Keluar -->
        <div class="p-4 border-t border-white/10 bg-black/20 space-y-3">
            
            <!-- Identitas Akun Login -->
            <div class="px-2 py-1">
                <span class="text-xs font-bold text-white block truncate">{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</span>
                <span class="text-[11px] text-white/60 block truncate">{{ auth()->user()->username }}</span>
            </div>

            <!-- Tautan ke Portal Web Publik -->
            <a href="{{ route('beranda') }}" 
               target="_blank" 
               class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/15 text-white/90 hover:text-white border border-white/10 transition duration-150"
               title="Buka tampilan web masyarakat di tab baru">
                <span>Lihat Web Publik</span>
                <svg class="w-3.5 h-3.5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>

            <!-- Tombol Keluar (Logout) -->
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center justify-center space-x-2 px-3 py-2 rounded-xl text-xs font-bold bg-rose-900/60 hover:bg-rose-800 text-rose-100 border border-rose-700/40 transition duration-150 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- Backdrop Mobile untuk Menutup Sidebar -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden no-print"></div>

    <!-- 2. Area Konten Utama Sebelah Kanan (Bergeser ke Kanan pada Desktop) -->
    <div class="flex-1 md:pl-64 flex flex-col min-h-screen">
        
        <!-- Topbar Atas: Breadcrumb, Lonceng Notifikasi Ber-badge, & Identitas Singkat -->
        <header class="sticky top-0 z-30 bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 no-print shadow-2xs">
            
            <!-- Sisi Kiri: Tombol Hamburger Mobile & Breadcrumb Judul -->
            <div class="flex items-center space-x-3">
                <!-- Tombol Buka Sidebar Mobile -->
                <button id="sidebar-toggle-btn" 
                        type="button" 
                        class="p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none md:hidden" 
                        aria-label="Buka Menu Samping">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div>
                    <span class="text-[11px] font-semibold text-slate-400 block leading-tight uppercase tracking-wider">Panel Internal Dinas Pariwisata</span>
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-800 leading-tight">@yield('topbar-title', 'Dashboard Mutu & Statistik Data')</h2>
                </div>
            </div>

            <!-- Sisi Kanan: Lonceng Notifikasi & Profil Singkat -->
            <div class="flex items-center space-x-3">
                
                <!-- Lonceng Notifikasi dengan Dropdown & Badge Angka -->
                <div class="relative">
                    <button id="notif-bell-btn" 
                            type="button" 
                            class="relative p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition duration-150 focus:outline-none cursor-pointer"
                            aria-label="Notifikasi Sistem">
                        <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>

                        <!-- Badge Angka Notifikasi Merah Menyala -->
                        @php
                            $badgeCount = $totalLaporanMenunggu ?? 0;
                        @endphp
                        @if($badgeCount > 0)
                            <span class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-rose-600 text-[10px] font-extrabold text-white shadow-xs animate-pulse">
                                {{ $badgeCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Box Panel Notifikasi -->
                    <div id="notif-dropdown" 
                         class="hidden absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white border border-slate-200 shadow-xl z-50 overflow-hidden">
                        <div class="p-4 bg-slate-900 text-white flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold">Notifikasi &amp; Laporan Warga</span>
                                @if($badgeCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white">{{ $badgeCount }} Baru</span>
                                @endif
                            </div>
                            <span class="text-[11px] text-slate-400">VGI Crowdsourcing</span>
                        </div>

                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 text-xs">
                            @if(isset($laporanTerbaru) && count($laporanTerbaru) > 0)
                                @foreach($laporanTerbaru as $lap)
                                    <div class="p-3.5 hover:bg-slate-50 transition duration-150">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="font-bold text-slate-800">{{ $lap->nama_pelapor ?? 'Masyarakat' }}</span>
                                            <span class="text-[10px] text-slate-400">{{ date('d M Y, H:i', strtotime($lap->created_at)) }}</span>
                                        </div>
                                        <p class="text-[11px] text-slate-600 line-clamp-2">{{ $lap->deskripsi_laporan ?? 'Laporan verifikasi kondisi lapangan.' }}</p>
                                        <div class="mt-1.5 flex items-center justify-between text-[10px]">
                                            <span class="font-semibold text-ampera-800">{{ $lap->usahaPariwisata->nama_perusahaan ?? 'Tempat Usaha' }}</span>
                                            <span class="px-2 py-0.5 rounded-full font-semibold {{ $lap->status_laporan === 'menunggu' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                                {{ ucfirst($lap->status_laporan) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="p-6 text-center text-slate-400">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="font-semibold text-slate-600">Belum Ada Laporan Baru</p>
                                    <p class="text-[11px] mt-0.5">Semua masukan dari masyarakat telah diverifikasi.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="h-6 w-px bg-slate-200"></div>

                <!-- Avatar Pengguna & Peran -->
                <div class="flex items-center space-x-2.5 pl-1">
                    <div class="w-8 h-8 rounded-xl bg-ampera-900 text-white flex items-center justify-center font-bold text-xs uppercase shadow-xs">
                        {{ substr(auth()->user()->username ?? 'A', 0, 1) }}
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <span class="text-xs font-bold text-slate-800 block truncate max-w-[120px]">{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</span>
                        <span class="text-[10px] text-slate-500 block uppercase font-semibold">{{ auth()->user()->role }}</span>
                    </div>
                </div>

            </div>
        </header>

        <!-- Area Konten Halaman yang Luas & Fokus -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
            @yield('content')
        </main>

        <!-- Footer Panel Admin -->
        <footer class="bg-white border-t border-slate-200 py-4 px-4 sm:px-6 lg:px-8 text-xs text-slate-500 no-print">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
                <div>
                    <span class="font-bold text-slate-700">Pemerintah Kota Palembang &mdash; Dinas Pariwisata</span>
                    <span class="hidden sm:inline text-slate-300 mx-2">|</span>
                    <span class="block sm:inline text-slate-500">Panel Pemantauan Geospasial &amp; Klasterisasi Wisata</span>
                </div>
                <div class="text-[11px] text-slate-400">
                    Skripsi D4 Manajemen Informatika Polsri &mdash; M. Dava Prayoga
                </div>
            </div>
        </footer>

    </div>

    <!-- Skrip Interaktivitas Sidebar & Lonceng Notifikasi -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Toggle Sidebar Mobile
            const sidebar = document.getElementById('admin-sidebar');
            const toggleBtn = document.getElementById('sidebar-toggle-btn');
            const backdrop = document.getElementById('sidebar-backdrop');

            function toggleSidebar() {
                if (sidebar && backdrop) {
                    sidebar.classList.toggle('-translate-x-full');
                    backdrop.classList.toggle('hidden');
                }
            }

            if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
            if (backdrop) backdrop.addEventListener('click', toggleSidebar);

            // 2. Toggle Dropdown Notifikasi
            const notifBtn = document.getElementById('notif-bell-btn');
            const notifDropdown = document.getElementById('notif-dropdown');

            if (notifBtn && notifDropdown) {
                notifBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    notifDropdown.classList.toggle('hidden');
                });

                document.addEventListener('click', function (e) {
                    if (!notifDropdown.contains(e.target) && !notifBtn.contains(e.target)) {
                        notifDropdown.classList.add('hidden');
                    }
                });
            }
        });
    </script>

    <!-- Ruang skrip tambahan halaman -->
    @yield('scripts')
</body>
</html>
