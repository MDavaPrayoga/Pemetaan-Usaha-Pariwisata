<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk | Sistem Pemetaan &amp; Klasterisasi Usaha Pariwisata Kota Palembang</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-sans text-slate-800 antialiased selection:bg-ampera-800 selection:text-white">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Kolom Kiri: Visual Branding Kedinasan (Desktop) -->
        <div class="hidden lg:flex lg:w-1/2 xl:w-7/12 relative flex-col justify-between p-12 xl:p-16 text-white overflow-hidden bg-slate-900">
            
            <!-- Foto Latar Belakang Kota Palembang -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/latarbelakang.webp') }}" 
                     alt="Latar Belakang Kota Palembang" 
                     width="1600"
                     height="900"
                     fetchpriority="high"
                     class="w-full h-full object-cover object-center">
                <!-- Overlay Gradasi Gelap Elegan -->
                <div class="absolute inset-0 bg-linear-to-tr from-slate-950/90 via-ampera-950/80 to-slate-900/75"></div>
            </div>

            <!-- Header Visual: Identitas Dinas -->
            <div class="relative z-10 flex items-center space-x-3.5">
                <img src="{{ asset('images/palembang.png') }}" 
                     alt="Lambang Kota Palembang" 
                     class="h-11 w-auto object-contain drop-shadow">
                <img src="{{ asset('images/charmingwarna.png') }}" 
                     alt="Logo Dinas Pariwisata Kota Palembang" 
                     class="h-9 w-auto object-contain drop-shadow">
                <div class="border-l border-white/20 pl-3.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-white block">Pemerintah Kota Palembang</span>
                    <span class="text-[11px] text-ampera-200 block">Dinas Pariwisata</span>
                </div>
            </div>

            <!-- Judul Sistem di Bagian Bawah Kolom Kiri -->
            <div class="relative z-10 max-w-lg mb-4">
                <h1 class="text-2xl xl:text-3xl font-bold text-white tracking-tight leading-snug">
                    Sistem Pemetaan &amp; Klasterisasi Usaha Pariwisata Kota Palembang
                </h1>
                <p class="text-xs xl:text-sm text-white/75 mt-2">
                    Dinas Pariwisata Kota Palembang.
                </p>
            </div>

            <!-- Footer Kolom Kiri -->
            <div class="relative z-10 text-[11px] text-white/50">
                &copy; {{ date('Y') }} Dinas Pariwisata Kota Palembang.
            </div>

        </div>

        <!-- Kolom Kanan: Formulir Masuk -->
        <div class="w-full lg:w-1/2 xl:w-5/12 flex items-center justify-center p-6 sm:p-10 lg:p-12 bg-white min-h-screen">
            <div class="w-full max-w-sm">

                <!-- Header Tampilan Mobile (layar < lg) -->
                <div class="lg:hidden flex items-center space-x-3 pb-6 mb-6 border-b border-slate-100">
                    <img src="{{ asset('images/palembang.png') }}" alt="Logo Pemkot Palembang" class="h-9 w-auto object-contain">
                    <img src="{{ asset('images/charmingwarna.png') }}" alt="Logo Dinas Pariwisata" class="h-8 w-auto object-contain">
                    <div class="border-l border-slate-200 pl-3">
                        <span class="text-xs font-bold text-ampera-900 block">Dinas Pariwisata</span>
                        <span class="text-[11px] text-slate-500 block">Kota Palembang</span>
                    </div>
                </div>

                <!-- Judul Formulir -->
                <div class="mb-6">
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Masuk</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Masukkan akun Anda untuk mengakses panel sistem.
                    </p>
                </div>

                <!-- Notifikasi Kesalahan Validasi -->
                @if (isset($errors) && $errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Formulir Login -->
                <form action="{{ route('login.proses') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Kolom Username -->
                    <div>
                        <label for="username" class="block text-xs font-semibold text-slate-700 mb-1">
                            Username
                        </label>
                        <input 
                            id="username" 
                            name="username" 
                            type="text" 
                            autocomplete="username" 
                            required 
                            autofocus
                            value="{{ old('username') }}" 
                            placeholder="Masukkan username"
                            class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 bg-white text-slate-900 placeholder:text-slate-500 focus:border-ampera-800 focus:ring-2 focus:ring-ampera-800/20 outline-none transition duration-150"
                        >
                    </div>

                    <!-- Kolom Password + Toggle Intip Password -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                            Password
                        </label>
                        <div class="relative">
                            <input 
                                id="password" 
                                name="password" 
                                type="password" 
                                autocomplete="current-password" 
                                required 
                                placeholder="Masukkan password"
                                class="w-full pl-3.5 pr-10 py-2.5 text-xs rounded-xl border border-slate-300 bg-white text-slate-900 placeholder:text-slate-500 focus:border-ampera-800 focus:ring-2 focus:ring-ampera-800/20 outline-none transition duration-150"
                            >
                            <button 
                                type="button" 
                                id="btn-toggle-password" 
                                tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-700 transition"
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

                    <!-- Opsi Ingat Saya -->
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <label class="flex items-center space-x-2 text-slate-600 cursor-pointer select-none">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                class="w-4 h-4 rounded border-slate-300 text-ampera-800 focus:ring-ampera-800/30"
                            >
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <!-- Tombol Masuk -->
                    <button 
                        type="submit" 
                        class="w-full bg-ampera-800 hover:bg-ampera-700 active:bg-ampera-900 text-white font-bold text-xs py-2.5 px-4 rounded-xl shadow-xs hover:shadow-sm transition duration-150 cursor-pointer mt-2"
                    >
                        Masuk
                    </button>
                </form>

                <!-- Tautan Kembali ke Beranda Publik -->
                <div class="mt-8 pt-5 border-t border-slate-100 text-center">
                    <a href="{{ route('beranda') }}" 
                       class="inline-flex items-center space-x-1.5 text-xs text-slate-500 hover:text-ampera-800 font-medium transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>

            </div>
        </div>

    </div>

    <!-- Script Toggle Password -->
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
