@extends('layouts.app')

@section('title', 'Dashboard Mutu & Analisis Geospasial — Dinas Pariwisata Kota Palembang')

@section('styles')
<style>
    @media print {
        header, footer, nav, .no-print {
            display: none !important;
        }
        body {
            background-color: #ffffff !important;
            color: #000000 !important;
            font-size: 11pt !important;
        }
        .print-only {
            display: block !important;
        }
        .shadow-sm, .shadow-md, .shadow-lg {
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
@endsection

@section('content')

<!-- Header Surat Resmi Saat Dicetak (Hanya Muncul Saat Print/PDF) -->
<div class="print-only p-6 border-b-2 border-slate-900 mb-6 text-center">
    <div class="flex items-center justify-center space-x-4 mb-2">
        <img src="{{ asset('images/palembang.png') }}" alt="Logo Pemkot Palembang" class="h-16 w-auto object-contain">
        <div class="text-center">
            <h1 class="text-base font-extrabold uppercase tracking-wider text-slate-900">Pemerintah Kota Palembang</h1>
            <h2 class="text-lg font-bold uppercase text-slate-800">Dinas Pariwisata</h2>
            <p class="text-xs text-slate-600">Jl. Gubernur H. A Bastari, 15 Ulu, Kecamatan Seberang Ulu I, Kota Palembang</p>
        </div>
    </div>
    <div class="text-xs font-bold text-slate-700 mt-2 uppercase tracking-wide border-t border-slate-300 pt-2">
        Laporan Eksekutif Mutu Data &amp; Pemetaan Zonasi Usaha Pariwisata
    </div>
    <div class="text-[11px] text-slate-500">Tanggal Cetak: {{ date('d F Y, H:i') }} WIB</div>
</div>

<!-- Subheader Toolbar Administrator & Pimpinan (No-Print) -->
<header class="bg-ampera-900 text-white shadow-md z-20 no-print">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        
        <!-- Identitas Halaman & Badge Peran -->
        <div class="flex items-center space-x-3.5">
            <div class="p-2.5 bg-white/10 rounded-xl shrink-0">
                <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h1 class="text-base sm:text-lg font-bold leading-tight">Dashboard Eksekutif &amp; Statistik Mutu Data</h1>
                    @if(auth()->user()->isPimpinan())
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-ampera-950 uppercase tracking-wider">Akses Pimpinan</span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white uppercase tracking-wider">Akses Administrator</span>
                    @endif
                </div>
                <p class="text-xs text-white/80 mt-0.5">Pemantauan Mutu Geospasial, Ketahanan Usaha, &amp; Acuan Resmi Zonasi Pariwisata</p>
            </div>
        </div>

        <!-- Tombol Aksi Cepat -->
        <div class="flex items-center space-x-2 w-full sm:w-auto justify-end">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.usaha.index') }}" 
                   class="inline-flex items-center space-x-1.5 bg-white/15 hover:bg-white/25 border border-white/20 text-white px-3 py-1.5 rounded-xl text-xs font-semibold transition duration-150">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Meja Kerja Data (2.809)</span>
                </a>
            @endif

            <a href="{{ route('peta.zonasi') }}" 
               class="inline-flex items-center space-x-1.5 bg-white/15 hover:bg-white/25 border border-white/20 text-white px-3 py-1.5 rounded-xl text-xs font-semibold transition duration-150">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Pusat Usaha Wisata</span>
            </a>

            <!-- Tombol Cetak / Ekspor Laporan Resmi -->
            <button type="button" 
                    onclick="window.print()" 
                    class="inline-flex items-center space-x-1.5 bg-white text-ampera-900 hover:bg-slate-100 px-3 py-1.5 rounded-xl text-xs font-bold shadow-xs transition duration-150 cursor-pointer">
                <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Rekapitulasi</span>
            </button>
        </div>
    </div>
</header>

<!-- Area Konten Utama Dashboard -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- 1. Empat Kartu Metrik Kunci Mutu Basis Data -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- Kartu 1: Total Izin Terdaftar OSS-RBA -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Izin DPMPTSP</span>
                <div class="p-2.5 rounded-xl bg-slate-100 text-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($totalSemua, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">Basis data master OSS-RBA Palembang</p>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Cakupan Wilayah:</span>
                <strong class="text-slate-700">18 Kecamatan</strong>
            </div>
        </div>

        <!-- Kartu 2: Koordinat Terverifikasi (Siap Tampil di Peta) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Terverifikasi Spasial</span>
                <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-700 font-mono tracking-tight">{{ number_format($totalVerified, 0, ',', '.') }}</p>
                <p class="text-xs text-emerald-600 mt-1 font-medium">{{ $persenVerified }}% dari total perizinan</p>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Status Peta Publik:</span>
                <span class="inline-flex items-center text-emerald-700 font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                    Aktif Tampil
                </span>
            </div>
        </div>

        <!-- Kartu 3: Antrean Tanpa Titik Koordinat -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-amber-700 uppercase tracking-wider">Antrean Tanpa Titik</span>
                <div class="p-2.5 rounded-xl bg-amber-50 text-amber-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 font-mono tracking-tight">{{ number_format($totalUnverified, 0, ',', '.') }}</p>
                <p class="text-xs text-amber-600 mt-1 font-medium">{{ round(100 - $persenVerified, 1) }}% butuh pelengkapan</p>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Tindakan Teknis:</span>
                <span class="text-amber-800 font-semibold">Map Picker Admin</span>
            </div>
        </div>

        <!-- Kartu 4: Ketahanan Usaha Buka / Operasional -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-blue-700 uppercase tracking-wider">Ketahanan Operasional</span>
                <div class="p-2.5 rounded-xl bg-blue-50 text-blue-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-blue-700 font-mono tracking-tight">{{ $persenBuka }}%</p>
                <p class="text-xs text-blue-600 mt-1 font-medium">{{ number_format($totalBuka, 0, ',', '.') }} tempat usaha aktif beroperasi</p>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Tutup Permanen:</span>
                <span class="text-rose-600 font-semibold">{{ $totalTutupPermanen }} usaha</span>
            </div>
        </div>

    </div>

    <!-- 2. Baris Grafik Bagian 1: Kesiapan Spasial 18 Kecamatan (7 Kolom) & Ketahanan Operasional (5 Kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Grafik 1 (Kiri - 7 Kolom): Kesiapan Data Geospasial di 18 Kecamatan (Stacked Bar Chart) -->
        <div class="lg:col-span-7 bg-white rounded-2xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2 gap-2">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Kesiapan Data Geospasial 18 Kecamatan</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Rasio tempat usaha terverifikasi koordinatnya vs antrean tanpa titik per kecamatan.</p>
                    </div>
                    <span class="text-xs bg-slate-100 text-slate-700 font-semibold px-2.5 py-1 rounded-md border border-slate-200 shrink-0">
                        18 Wilayah
                    </span>
                </div>

                <!-- Kontainer Grafik Batang Bertumpuk -->
                <div class="relative h-80 w-full mt-4 min-w-0">
                    <canvas id="chartKesiapanKecamatan"
                            class="w-full h-full block"
                            data-labels='{!! json_encode($chartKecamatanLabels) !!}'
                            data-verified='{!! json_encode($chartKecamatanVerified) !!}'
                            data-unverified='{!! json_encode($chartKecamatanUnverified) !!}'></canvas>
                </div>
            </div>

            <!-- Legenda & Keterangan Analisis -->
            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded bg-emerald-600 shrink-0"></span>
                        <span>Terverifikasi (Ada Titik)</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-3 h-3 rounded bg-amber-500 shrink-0"></span>
                        <span>Antrean (Belum Ada Titik)</span>
                    </div>
                </div>
                <div class="text-[11px] text-slate-400">
                    Total: <strong>{{ number_format($totalSemua, 0, ',', '.') }} Izin OSS</strong>
                </div>
            </div>
        </div>

        <!-- Grafik 2 (Kanan - 5 Kolom): Ketahanan Operasional Industri Pariwisata (Doughnut Chart) -->
        <div class="lg:col-span-5 bg-white rounded-2xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-base font-bold text-slate-900">Ketahanan Operasional Lapangan</h2>
                    <span class="text-xs bg-emerald-50 text-emerald-800 font-semibold px-2.5 py-1 rounded-md border border-emerald-200">
                        Faktual
                    </span>
                </div>
                <p class="text-xs text-slate-500 mb-4">Peninjauan riil status operasional dari 1.421 tempat usaha terverifikasi.</p>

                <!-- Kontainer Grafik Donat -->
                <div class="relative h-56 w-full min-w-0">
                    <canvas id="chartKetahananOperasional"
                            class="w-full h-full block"
                            data-labels='{!! json_encode($chartOperasional['labels']) !!}'
                            data-values='{!! json_encode($chartOperasional['data']) !!}'></canvas>
                </div>

                <!-- Rincian Faktual Tiga Status -->
                <div class="mt-4 space-y-2 text-xs">
                    <div class="flex items-center justify-between p-2 rounded-xl bg-emerald-50/70 border border-emerald-100">
                        <div class="flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0"></span>
                            <span class="font-semibold text-emerald-950">Aktif Beroperasi (Buka)</span>
                        </div>
                        <div class="font-mono font-bold text-emerald-800">
                            {{ number_format($totalBuka, 0, ',', '.') }} <span class="font-normal text-[11px] text-emerald-600">({{ $persenBuka }}%)</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-2 rounded-xl bg-rose-50/70 border border-rose-100">
                        <div class="flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-600 shrink-0"></span>
                            <span class="font-semibold text-rose-950">Tutup Permanen (Gulung Tikar)</span>
                        </div>
                        <div class="font-mono font-bold text-rose-800">
                            {{ number_format($totalTutupPermanen, 0, ',', '.') }} <span class="font-normal text-[11px] text-rose-600">({{ round(($totalTutupPermanen / max(1, $totalVerified)) * 100, 1) }}%)</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-2 rounded-xl bg-amber-50/70 border border-amber-100">
                        <div class="flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-600 shrink-0"></span>
                            <span class="font-semibold text-amber-950">Tutup Sementara / Renovasi</span>
                        </div>
                        <div class="font-mono font-bold text-amber-800">
                            {{ number_format($totalTutupSementara, 0, ',', '.') }} <span class="font-normal text-[11px] text-amber-600">({{ round(($totalTutupSementara / max(1, $totalVerified)) * 100, 1) }}%)</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500 text-center">
                Validasi koordinat spasial diverifikasi berkala oleh Administrator Dispar
            </div>
        </div>

    </div>

    <!-- 3. Baris Grafik Bagian 2: Profil Risiko Usaha OSS-RBA & Konfigurasi Acuan Resmi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Grafik 3 (Kiri - 6 Kolom): Sebaran Tingkat Risiko Usaha OSS-RBA (Horizontal Bar Chart) -->
        <div class="lg:col-span-6 bg-white rounded-2xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-base font-bold text-slate-900">Sebaran Tingkat Risiko Usaha (OSS-RBA)</h2>
                    <span class="text-xs bg-ampera-50 text-cluster-1 font-semibold px-2.5 py-1 rounded-md border border-ampera-100">
                        UU Cipta Kerja
                    </span>
                </div>
                <p class="text-xs text-slate-500 mb-4">Klasifikasi risiko tempat usaha pariwisata sesuai perizinan berbasis risiko.</p>

                <!-- Kontainer Grafik Batang Horizontal -->
                <div class="relative h-64 w-full min-w-0">
                    <canvas id="chartRisiko"
                            class="w-full h-full block"
                            data-labels='{!! json_encode($chartRisikoLabels) !!}'
                            data-values='{!! json_encode($chartRisikoData) !!}'></canvas>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px] text-slate-600">
                @foreach($chartRisikoLabels as $idx => $rLabel)
                    <div class="p-1.5 rounded-lg bg-slate-50 text-center">
                        <span class="text-slate-500 block truncate" title="{{ $rLabel }}">{{ $rLabel }}</span>
                        <strong class="font-mono text-slate-900">{{ number_format($chartRisikoData[$idx], 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Kartu Acuan Resmi Zonasi DBSCAN (Kanan - 6 Kolom) -->
        <div class="lg:col-span-6 bg-white rounded-2xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center space-x-2">
                        <h2 class="text-base font-bold text-slate-900">Standar Acuan Resmi Kawasan Wisata</h2>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    </div>
                    <span class="text-xs bg-emerald-100 text-emerald-800 font-bold px-2.5 py-0.5 rounded-full">
                        Aktif Dinas
                    </span>
                </div>
                <p class="text-xs text-slate-500 mb-4">Parameter klasterisasi DBSCAN yang telah disahkan dan mengikat sebagai kebijakan tata ruang.</p>

                @if($konfigurasiAktif)
                    <div class="space-y-3">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Nama Kebijakan Resmi:</span>
                            <h3 class="text-sm font-bold text-slate-900 leading-snug">{{ $konfigurasiAktif->nama_konfigurasi }}</h3>
                            <p class="text-xs text-slate-500 mt-1">
                                Disahkan oleh: <strong>{{ $konfigurasiAktif->user->nama_lengkap ?? 'Pimpinan Dinas' }}</strong> pada {{ date('d M Y, H:i', strtotime($konfigurasiAktif->created_at)) }} WIB
                            </p>
                        </div>

                        <!-- 4 Parameter Teknis Acuan -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs text-slate-700">
                            <div class="p-2.5 rounded-xl bg-ampera-50/70 border border-ampera-100">
                                <span class="text-[11px] text-slate-500 block">Radius (&epsilon;):</span>
                                <strong class="text-ampera-900 font-mono text-sm">{{ number_format($konfigurasiAktif->parameter_eps, 0) }} meter</strong>
                            </div>
                            <div class="p-2.5 rounded-xl bg-ampera-50/70 border border-ampera-100">
                                <span class="text-[11px] text-slate-500 block">MinPts:</span>
                                <strong class="text-ampera-900 font-mono text-sm">{{ $konfigurasiAktif->parameter_minpts }} usaha</strong>
                            </div>
                            <div class="p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-100">
                                <span class="text-[11px] text-slate-500 block">Pusat Sentra:</span>
                                <strong class="text-emerald-800 font-mono text-sm">{{ $konfigurasiAktif->total_cluster }} Kawasan</strong>
                            </div>
                            <div class="p-2.5 rounded-xl bg-blue-50/70 border border-blue-100">
                                <span class="text-[11px] text-slate-500 block">Silhouette Score:</span>
                                <strong class="text-blue-800 font-mono text-sm">{{ number_format($konfigurasiAktif->silhouette_score, 3) }}</strong>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-6 rounded-xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-slate-500">
                        <p class="font-semibold text-slate-700">Belum Ada Parameter Resmi yang Dikunci</p>
                        <p class="mt-1">Pimpinan Dinas dapat menetapkan konfigurasi resmi melalui tombol kunci di halaman Pusat Usaha Wisata.</p>
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between no-print">
                <span class="text-[11px] text-slate-400">Algoritma DBSCAN Geospasial Haversine</span>
                <a href="{{ route('peta.zonasi') }}" class="text-xs font-semibold text-ampera-800 hover:text-ampera-900 transition flex items-center space-x-1">
                    <span>Eksplorasi di Peta Zonasi</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>

    </div>

    <!-- 4. Ringkasan Antrean Partisipasi Masyarakat (VGI Crowdsourcing) -->
    <div class="p-4 sm:p-5 rounded-2xl border border-slate-200 bg-white shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 no-print">
        <div class="flex items-start space-x-3.5">
            <div class="p-2.5 rounded-xl bg-ampera-50 text-ampera-900 border border-ampera-100 shrink-0">
                <svg class="w-5 h-5 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Kanal Partisipasi Pemutakhiran Warga (VGI Crowdsourcing)</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Masyarakat dapat berkontribusi memverifikasi kondisi lapangan melalui Peta Sebaran Publik.
                </p>
                <div class="flex items-center space-x-3 text-xs mt-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $totalLaporanMenunggu > 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                        {{ $totalLaporanMenunggu }} Laporan Menunggu Verifikasi
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                        {{ $totalLaporanDisetujui }} Laporan Telah Disetujui
                    </span>
                </div>
            </div>
        </div>

        <div class="flex items-center space-x-2 shrink-0">
            <a href="{{ route('admin.usaha.index') }}" 
               class="px-4 py-2 rounded-xl bg-ampera-800 hover:bg-ampera-700 text-white font-semibold text-xs shadow-xs transition duration-150">
                Buka Meja Kerja Data
            </a>
        </div>
    </div>

</main>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 1. Grafik Batang Bertumpuk (Stacked Bar): Kesiapan Geospasial 18 Kecamatan
    const ctxKecamatan = document.getElementById('chartKesiapanKecamatan');
    if (ctxKecamatan) {
        const labelsKecamatan = JSON.parse(ctxKecamatan.dataset.labels || '[]');
        const dataVerified = JSON.parse(ctxKecamatan.dataset.verified || '[]');
        const dataUnverified = JSON.parse(ctxKecamatan.dataset.unverified || '[]');

        window.adminChartKecamatan = new Chart(ctxKecamatan, {
            type: 'bar',
            data: {
                labels: labelsKecamatan,
                datasets: [
                    {
                        label: 'Terverifikasi (Ada Titik)',
                        data: dataVerified,
                        backgroundColor: '#059669',
                        borderRadius: 4,
                    },
                    {
                        label: 'Antrean (Belum Ada Titik)',
                        data: dataUnverified,
                        backgroundColor: '#F59E0B',
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        padding: 10,
                        callbacks: {
                            footer: function (tooltipItems) {
                                let sum = 0;
                                tooltipItems.forEach(item => { sum += item.parsed.y; });
                                return 'Total: ' + sum + ' izin';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: { display: false },
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 },
                            maxRotation: 45,
                            minRotation: 45
                        }
                    },
                    y: {
                        stacked: true,
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 } }
                    }
                }
            }
        });
    }

    // 2. Grafik Donat: Ketahanan Operasional Industri Pariwisata
    const ctxOperasional = document.getElementById('chartKetahananOperasional');
    if (ctxOperasional) {
        const labelsOperasional = JSON.parse(ctxOperasional.dataset.labels || '[]');
        const dataOperasional = JSON.parse(ctxOperasional.dataset.values || '[]');

        window.adminChartOperasional = new Chart(ctxOperasional, {
            type: 'doughnut',
            data: {
                labels: labelsOperasional,
                datasets: [{
                    data: dataOperasional,
                    backgroundColor: ['#059669', '#E11D48', '#D97706'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        padding: 10,
                        callbacks: {
                            label: function (ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const val = ctx.raw || 0;
                                const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                return ' ' + ctx.label + ': ' + val.toLocaleString('id-ID') + ' usaha (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // 3. Grafik Batang Horizontal: Sebaran Tingkat Risiko Usaha OSS-RBA
    const ctxRisiko = document.getElementById('chartRisiko');
    if (ctxRisiko) {
        const labelsRisiko = JSON.parse(ctxRisiko.dataset.labels || '[]');
        const dataRisiko = JSON.parse(ctxRisiko.dataset.values || '[]');

        window.adminChartRisiko = new Chart(ctxRisiko, {
            type: 'bar',
            data: {
                labels: labelsRisiko,
                datasets: [{
                    axis: 'y',
                    label: 'Jumlah Usaha',
                    data: dataRisiko,
                    backgroundColor: ['#047857', '#0284C7', '#D97706', '#8B1E2D'],
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        padding: 10,
                        callbacks: {
                            label: function (ctx) {
                                return ' ' + ctx.raw.toLocaleString('id-ID') + ' Tempat Usaha';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 } }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' } }
                    }
                }
            }
        });
    }

    // Pemantau perubahan ukuran layar seketika
    let adminResizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(adminResizeTimer);
        adminResizeTimer = setTimeout(() => {
            if (window.adminChartKecamatan) window.adminChartKecamatan.resize();
            if (window.adminChartOperasional) window.adminChartOperasional.resize();
            if (window.adminChartRisiko) window.adminChartRisiko.resize();
        }, 80);
    });

});
</script>
@endsection
