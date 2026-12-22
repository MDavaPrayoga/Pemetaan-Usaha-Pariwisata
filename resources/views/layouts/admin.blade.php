<!DOCTYPE html>
<html lang="id" class="overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Administrator | Dinas Pariwisata Kota Palembang')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet Local Vendor -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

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
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

    <!-- 1. Sidebar Kiri Minimalis & Bersih (Desktop & Mobile Drawer - Selaras Merah Ampera 800) -->
    <aside id="admin-sidebar" 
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

            <!-- Menu Navigasi Utama (Minimalis & Natural) -->
            <nav class="p-3.5 space-y-1">
                
                <!-- 1. Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-ampera-900 text-white font-bold shadow-xs border border-white/10' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <!-- 2. Data Master (Hanya Akses Administrator) -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.master.index') }}" 
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.master.*') ? 'bg-ampera-900 text-white font-bold shadow-xs border border-white/10' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.master.*') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Data Master</span>
                    </a>
                @endif

                <!-- 3. Data Usaha (Khusus Akses Administrator) -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.usaha.index') }}" 
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.usaha.*') ? 'bg-ampera-900 text-white font-bold shadow-xs border border-white/10' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.usaha.*') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Data Usaha</span>
                    </a>
                @endif

                <!-- 4. Laporan Masuk -->
                <a href="{{ route('admin.notifikasi.index') }}" 
                   class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.notifikasi.*') ? 'bg-ampera-900 text-white font-bold shadow-xs border border-white/10' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.notifikasi.*') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Laporan Masuk</span>
                    </div>
                    @if(isset($totalLaporanMenunggu) && $totalLaporanMenunggu > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-ampera-950">
                            {{ $totalLaporanMenunggu }}
                        </span>
                    @endif
                </a>

                <!-- 5. Kelola Pengguna (Hanya Akses Administrator) -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.pengguna.index') }}" 
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.pengguna.*') ? 'bg-ampera-900 text-white font-bold shadow-xs border border-white/10' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.pengguna.*') ? 'text-amber-300' : 'text-white/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Kelola Pengguna</span>
                    </a>
                @endif

            </nav>
        </div>

        <!-- Bagian Bawah Sidebar: Profil Pengguna & Keluar -->
        <div class="p-4 border-t border-white/15 bg-ampera-900/30 space-y-3">
            <div class="px-1 space-y-1">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-white truncate max-w-32">{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</span>
                    @if(auth()->user()->isPimpinan())
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-400 text-ampera-950 uppercase">Pimpinan</span>
                    @else
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-white/20 text-white uppercase">Admin</span>
                    @endif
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
    <div id="sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden no-print"></div>

    <!-- 2. Area Kerja Sebelah Kanan -->
    <div class="flex-1 md:pl-64 flex flex-col min-h-screen min-w-0 w-full">
        
        <!-- Topbar Atas: Breadcrumb & Lonceng Notifikasi Laporan Masyarakat -->
        <header class="sticky top-0 z-30 bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 no-print w-full min-w-0">
            
            <!-- Sisi Kiri: Tombol Hamburger Mobile & Breadcrumb -->
            <div class="flex items-center space-x-3">
                <button id="sidebar-toggle-btn" 
                        type="button" 
                        class="inline-flex items-center gap-1.5 px-2.5 py-2 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:text-slate-900 hover:bg-slate-200 focus:outline-none md:hidden cursor-pointer" 
                        aria-label="Buka Menu Samping">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Menu</span>
                </button>

                <nav class="flex items-center text-xs text-slate-500" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1.5 sm:space-x-2">
                        <li class="inline-flex items-center text-slate-500 font-medium">
                            <span>Panel Dinas</span>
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

            <!-- Sisi Kanan: Akses Portal Publik, Lonceng Notifikasi & Profil Akun -->
            <div class="flex items-center space-x-2.5 sm:space-x-3">
                
                <!-- Tombol Lihat Web Publik (Akses Cepat ke Portal Masyarakat) -->
                <a href="{{ route('beranda') }}" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 hover:text-slate-900 border border-slate-200 transition duration-150"
                   title="Buka Website Publik (Tab Baru)">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span class="hidden sm:inline">Lihat Web Publik</span>
                </a>

                <div class="h-5 w-px bg-slate-200 hidden sm:block"></div>

                <!-- Lonceng Notifikasi Laporan Masyarakat -->
                <div class="relative">
                    <button id="notif-bell-btn" 
                            type="button" 
                            class="relative p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition duration-150 focus:outline-none cursor-pointer"
                            aria-label="Laporan Masyarakat">
                        <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>

                        <!-- Badge Angka Merah jika Ada Laporan Masuk -->
                        @php
                            $badgeCount = $totalLaporanMenunggu ?? 0;
                        @endphp
                        @if($badgeCount > 0)
                            <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-600 text-[10px] font-bold text-white">
                                {{ $badgeCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Box Panel Laporan Masyarakat -->
                    <div id="notif-dropdown" 
                         class="hidden fixed left-3 right-3 top-16 sm:absolute sm:left-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-96 rounded-xl bg-white border border-slate-200 shadow-lg z-50 overflow-hidden">
                        <div class="p-3.5 bg-ampera-800 text-white flex items-center justify-between">
                            <span class="text-xs font-bold">Laporan Masyarakat</span>
                            @if($badgeCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-ampera-950">{{ $badgeCount }} Menunggu Verifikasi</span>
                            @endif
                        </div>

                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 text-xs">
                            @if(isset($laporanTerbaru) && count($laporanTerbaru) > 0)
                                @foreach($laporanTerbaru as $lap)
                                    <a href="{{ route('admin.notifikasi.index') }}" class="block p-3 hover:bg-slate-50 transition duration-150">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="font-bold text-slate-800">{{ $lap->nama_pelapor ?? 'Masyarakat' }}</span>
                                            <span class="text-[10px] text-slate-500">{{ $lap->created_at ? $lap->created_at->format('d M Y, H:i') : '-' }}</span>
                                        </div>
                                        <p class="text-[11px] text-slate-600 line-clamp-2">{{ $lap->deskripsi_laporan ?? 'Laporan verifikasi kondisi lapangan.' }}</p>
                                        <div class="mt-1.5 flex items-center justify-between text-[10px]">
                                            <span class="font-semibold text-ampera-800">{{ $lap->usahaPariwisata->nama_usaha ?? $lap->usahaPariwisata->nama_perusahaan ?? 'Tempat Usaha' }}</span>
                                            <span class="px-2 py-0.5 rounded-full font-semibold {{ $lap->status_laporan === 'menunggu' ? 'bg-amber-100 text-amber-800' : ($lap->status_laporan === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800') }}">
                                                {{ ucfirst($lap->status_laporan) }}
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            @else
                                <div class="p-6 text-center text-slate-500">
                                    <p class="font-semibold text-slate-600 text-xs">Belum Ada Laporan Baru</p>
                                    <p class="text-[11px] mt-0.5">Semua masukan dari masyarakat telah diverifikasi.</p>
                                </div>
                            @endif
                        </div>
                        <div class="px-3 py-2 bg-slate-50 border-t border-slate-100 text-center">
                            <a href="{{ route('admin.notifikasi.index') }}" class="text-[11px] font-bold text-ampera-800 hover:text-ampera-900 hover:underline">
                                Lihat Semua Laporan Masuk &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="h-5 w-px bg-slate-200"></div>

                <!-- Avatar Akun -->
                <div class="flex items-center space-x-2 pl-1">
                    <div class="w-8 h-8 rounded-lg bg-ampera-900 text-white flex items-center justify-center font-bold text-xs uppercase">
                        {{ substr(auth()->user()->username ?? 'A', 0, 1) }}
                    </div>
                    <span class="hidden sm:inline text-xs font-bold text-slate-800 truncate max-w-32">{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</span>
                </div>

            </div>
        </header>

        <!-- Area Konten Utama Halaman -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0 w-full">
            @yield('content')
        </main>

        <!-- Footer Panel Admin -->
        <footer class="bg-white border-t border-slate-200 py-3.5 px-4 sm:px-6 lg:px-8 text-xs text-slate-500 no-print">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
                <div>
                    <span class="font-bold text-slate-700">Pemerintah Kota Palembang, Dinas Pariwisata</span>
                </div>
                <div class="text-[11px] text-slate-500">
                    Sistem Pemetaan &amp; Klasterisasi Usaha Pariwisata
                </div>
            </div>
        </footer>

    </div>

    <!-- Skrip Interaktivitas Sidebar & Lonceng Notifikasi -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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

    @yield('scripts')
</body>
</html>
