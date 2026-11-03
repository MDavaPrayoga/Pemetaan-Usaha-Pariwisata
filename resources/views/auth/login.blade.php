<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Portal Kedinasan — Dinas Pariwisata Kota Palembang</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-100 font-sans text-slate-800 antialiased selection:bg-ampera-800 selection:text-white">

    <!-- Kontainer Penuh Layar Dua Kolom (Modern Split Layout) -->
    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Kolom Kiri: Visual Branding Kedinasan & Identitas Sistem (Khusus Desktop lg+) -->
        <div class="hidden lg:flex lg:w-1/2 xl:w-7/12 relative flex-col justify-between p-12 xl:p-16 text-white overflow-hidden bg-ampera-950">
            
            <!-- Foto Latar Belakang Jembatan Ampera / Palembang -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/mencoba.png') }}" 
                     alt="Latar Belakang Kota Palembang" 
                     class="w-full h-full object-cover object-center filter brightness-90">
                <!-- Overlay Gradasi Ampera Maroon Elegan -->
                <div class="absolute inset-0 bg-gradient-to-tr from-ampera-950 via-ampera-900/90 to-slate-950/80 backdrop-blur-[1px]"></div>
            </div>

            <!-- Header Visual: Lambang Resmi Kota & Dinas Pariwisata -->
            <div class="relative z-10 flex items-center space-x-4">
                <img src="{{ asset('images/palembang.png') }}" 
                     alt="Lambang Kota Palembang" 
                     class="h-12 w-auto object-contain drop-shadow-md">
                <img src="{{ asset('images/charmingputih.png') }}" 
                     alt="Logo Dinas Pariwisata Kota Palembang" 
                     class="h-10 w-auto object-contain drop-shadow-md">
                <div class="border-l border-white/20 pl-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-white block">Pemerintah Kota Palembang</span>
                    <span class="text-[11px] text-ampera-200 block">Dinas Pariwisata Kota Palembang</span>
                </div>
            </div>

            <!-- Konten Tengah: Narasi & Keunggulan Sistem -->
            <div class="relative z-10 max-w-xl my-auto py-8">
                <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-sm text-xs font-semibold text-ampera-100 mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Portal Manajemen Geospasial Kedinasan</span>
                </div>

                <h1 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-snug mb-4">
                    Pemetaan &amp; Klasterisasi Usaha Pariwisata Kota Palembang
                </h1>
                
                <p class="text-sm xl:text-base text-white/80 leading-relaxed mb-8">
                    Sistem pendukung keputusan spasial berbasis algoritma DBSCAN untuk penjaminan mutu data, pemantauan persebaran izin usaha, dan perumusan kebijakan zonasi strategis pariwisata.
                </p>

                <!-- 3 Kartu Sorotan Informasi Singkat -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    <div class="p-3.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/10 flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-ampera-800/80 border border-white/20 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <span class="font-bold text-white block">1.421 Titik Terverifikasi</span>
                            <span class="text-white/70 text-[11px] leading-tight block mt-0.5">Basis data faktual DPMPTSP &amp; OSS-RBA di 18 Kecamatan.</span>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/10 flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-ampera-800/80 border border-white/20 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <span class="font-bold text-white block">Analisis Spasial DBSCAN</span>
                            <span class="text-white/70 text-[11px] leading-tight block mt-0.5">Penetapan batas pusat sentra usaha via Convex Hull.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan Keamanan di Bawah Kolom Kiri -->
            <div class="relative z-10 pt-6 border-t border-white/10 flex items-center justify-between text-xs text-white/60">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Sesi Terenkripsi &amp; Terproteksi</span>
                </div>
                <span>Versi 2.0 &bull; Tahun 2026</span>
            </div>

        </div>

        <!-- Kolom Kanan: Formulir Otentikasi Administrator & Pimpinan -->
        <div class="w-full lg:w-1/2 xl:w-5/12 flex items-center justify-center p-6 sm:p-10 lg:p-12 xl:p-16 bg-white min-h-screen">
            <div class="w-full max-w-md">

                <!-- Header Mobile: Tampil bila layar di bawah lg -->
                <div class="lg:hidden flex items-center justify-between pb-6 mb-6 border-b border-slate-200">
                    <div class="flex items-center space-x-2.5">
                        <img src="{{ asset('images/palembang.png') }}" alt="Logo Pemkot Palembang" class="h-10 w-auto object-contain">
                        <img src="{{ asset('images/charmingwarna.png') }}" alt="Logo Dinas Pariwisata" class="h-9 w-auto object-contain">
                    </div>
                    <span class="text-xs font-bold text-ampera-900 bg-ampera-50 px-2.5 py-1 rounded-md border border-ampera-200">Panel Dinas</span>
                </div>

                <!-- Judul Kartu Form -->
                <div class="mb-8">
                    <div class="inline-flex items-center space-x-2 p-2.5 bg-ampera-50 text-ampera-900 rounded-xl mb-3 border border-ampera-100">
                        <svg class="w-5 h-5 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span class="text-xs font-bold uppercase tracking-wider">Akses Terbatas Kedinasan</span>
                    </div>
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Masuk ke Panel Sistem</h2>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Silakan masukkan kredensial akun kedinasan Anda untuk mengelola data tempat usaha dan parameter spasial.
                    </p>
                </div>

                <!-- Notifikasi Kesalahan Validasi / Kredensial Salah -->
                @if (isset($errors) && $errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 flex items-start space-x-3 shadow-xs">
                        <div class="w-5 h-5 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <div class="flex-1 space-y-1">
                            <strong class="font-bold block">Autentikasi Gagal</strong>
                            @foreach ($errors->all() as $error)
                                <p class="text-red-700 leading-snug">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Formulir Login -->
                <form action="{{ route('login.proses') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Kolom 1: Nama Pengguna (Username) -->
                    <div>
                        <label for="username" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Pengguna (Username)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input 
                                id="username" 
                                name="username" 
                                type="text" 
                                autocomplete="username" 
                                required 
                                autofocus
                                value="{{ old('username') }}" 
                                placeholder="Masukkan username akun Anda"
                                class="w-full pl-10 pr-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-white text-slate-900 placeholder:text-slate-400 focus:border-ampera-800 focus:ring-2 focus:ring-ampera-800/20 outline-none transition duration-150 shadow-2xs"
                            >
                        </div>
                    </div>

                    <!-- Kolom 2: Kata Sandi (Password) + Tombol Intip Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold text-slate-700">
                                Kata Sandi (Password)
                            </label>
                            <span class="text-[11px] text-slate-400">Sensitif huruf besar/kecil</span>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input 
                                id="password" 
                                name="password" 
                                type="password" 
                                autocomplete="current-password" 
                                required 
                                placeholder="Masukkan kata sandi Anda"
                                class="w-full pl-10 pr-11 py-2.5 text-xs rounded-xl border border-slate-300 bg-white text-slate-900 placeholder:text-slate-400 focus:border-ampera-800 focus:ring-2 focus:ring-ampera-800/20 outline-none transition duration-150 shadow-2xs"
                            >
                            <!-- Tombol Intip Kata Sandi -->
                            <button 
                                type="button" 
                                id="btn-toggle-password" 
                                tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition"
                                title="Lihat/Sembunyikan Kata Sandi"
                            >
                                <svg id="icon-eye-open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="icon-eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Opsi Ingat Saya & Informasi Bantuan -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center space-x-2 text-slate-600 cursor-pointer select-none">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                class="w-4 h-4 rounded border-slate-300 text-ampera-800 focus:ring-ampera-800/30"
                            >
                            <span>Ingat sesi saya</span>
                        </label>
                        <span class="text-[11px] text-slate-500">Akses resmi dinas</span>
                    </div>

                    <!-- Tombol Masuk Panel Sistem -->
                    <button 
                        type="submit" 
                        class="w-full bg-ampera-800 hover:bg-ampera-700 active:bg-ampera-900 text-white font-bold text-xs py-3 px-4 rounded-xl shadow-md hover:shadow-lg transition duration-150 flex items-center justify-center space-x-2 cursor-pointer"
                    >
                        <span>Masuk ke Panel Sistem</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>

                <!-- Informasi Pembagian Wewenang Hak Akses -->
                <div class="mt-8 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                    <span class="font-bold text-slate-800 text-[11px] uppercase tracking-wider block mb-1">
                        Hierarki Akses Kedinasan
                    </span>
                    <ul class="space-y-1 text-[11px] text-slate-500">
                        <li class="flex items-center space-x-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-ampera-800 shrink-0"></span>
                            <span><strong>Administrator (Operator):</strong> Verifikasi master data usaha (2.809 titik).</span>
                        </li>
                        <li class="flex items-center space-x-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600 shrink-0"></span>
                            <span><strong>Pimpinan Dinas:</strong> Dashboard eksekutif &amp; penetapan acuan sentra resmi.</span>
                        </li>
                    </ul>
                </div>

                <!-- Tautan Kembali ke Beranda Publik -->
                <div class="mt-8 pt-6 border-t border-slate-200 flex items-center justify-between text-xs">
                    <a href="{{ route('beranda') }}" 
                       class="inline-flex items-center space-x-2 text-slate-600 hover:text-ampera-800 font-semibold transition group">
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-ampera-800 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Beranda Publik</span>
                    </a>

                    <a href="{{ route('peta.sebaran') }}" 
                       class="text-slate-400 hover:text-slate-700 text-[11px] transition">
                        Buka Peta Sebaran &rarr;
                    </a>
                </div>

                <!-- Hak Cipta -->
                <p class="text-center text-[11px] text-slate-400 mt-8">
                    &copy; {{ date('Y') }} Dinas Pariwisata Kota Palembang. Hak Cipta Dilindungi.
                </p>

            </div>
        </div>

    </div>

    <!-- Script Interaktif Toggle Intip Kata Sandi -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnTogglePassword = document.getElementById('btn-toggle-password');
            const passwordInput = document.getElementById('password');
            const iconEyeOpen = document.getElementById('icon-eye-open');
            const iconEyeClosed = document.getElementById('icon-eye-closed');

            if (btnTogglePassword && passwordInput) {
                btnTogglePassword.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    if (isPassword) {
                        passwordInput.setAttribute('type', 'text');
                        iconEyeOpen.classList.add('hidden');
                        iconEyeClosed.classList.remove('hidden');
                    } else {
                        passwordInput.setAttribute('type', 'password');
                        iconEyeOpen.classList.remove('hidden');
                        iconEyeClosed.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
