@extends('layouts.app')

@section('title', 'Beranda & Statistik Pariwisata | WebGIS Kota Palembang')

@section('content')

@if(session('success'))
    <div class="bg-emerald-700 text-white py-3 px-4 shadow-md transition-all duration-200">
        <div class="max-w-7xl mx-auto flex items-center justify-between text-xs sm:text-sm font-semibold">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-emerald-100 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.closest('.bg-emerald-700').remove()" class="text-white/80 hover:text-white p-1 cursor-pointer" title="Tutup notifikasi">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    </div>
@endif

<!-- Section 1: Hero Banner Sinematik dengan Background Foto & Dark Ampera Overlay (Selaras Halaman Login) -->
<section id="hero-banner" class="relative text-white py-12 sm:py-20 lg:py-28 overflow-hidden bg-slate-900">
    
    <!-- Foto Latar Belakang & Overlay Gradasi Gelap Elegan (100% Selaras dengan Halaman Login) -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/latarbelakang.webp') }}" 
             alt="Latar Belakang Kota Palembang" 
             width="1600"
             height="900"
             fetchpriority="high"
             class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-linear-to-tr from-slate-950/90 via-ampera-950/80 to-slate-900/75"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Main Title (Centered) -->
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-5 text-white drop-shadow-md">
                Sistem Pemetaan & Klasterisasi Usaha Pariwisata Kota Palembang
            </h1>

            <!-- Subtitle (1 Kalimat Ringkas & Jelas) -->
            <p class="text-base sm:text-lg text-white/90 leading-relaxed mb-8 drop-shadow-sm font-normal max-w-2xl mx-auto">
                Jelajahi sebaran tempat usaha kuliner, penginapan, dan perjalanan wisata resmi di {{ $daftarKecamatan->count() }} kecamatan Kota Palembang.
            </p>

            <!-- Action Buttons (Centered) -->
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                <a href="{{ route('peta.sebaran') }}" 
                   class="inline-flex items-center space-x-2.5 bg-white text-ampera-800 hover:bg-slate-100 font-bold px-6 py-3.5 rounded-xl shadow-lg hover:shadow-xl transition duration-200 text-sm">
                    <svg class="w-5 h-5 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Jelajahi Peta Sebaran ({{ number_format($totalVerified, 0, ',', '.') }})</span>
                </a>

                <a href="{{ route('peta.zonasi') }}" 
                   class="inline-flex items-center space-x-2.5 bg-black/40 hover:bg-black/60 border border-white/30 text-white font-semibold px-6 py-3.5 rounded-xl backdrop-blur-md transition duration-200 text-sm">
                    <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Temukan Pusat Usaha Wisata</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: 4 KPI Cards (Ringkasan Metrik Faktual) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <!-- Card 1: Total Usaha Terverifikasi -->
        <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100 flex flex-col justify-between hover:shadow-lg transition duration-200">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Terpetakan</span>
                <div class="p-2.5 rounded-xl bg-slate-100 text-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ number_format($totalVerified, 0, ',', '.') }}
                </div>
                <p class="text-xs text-slate-500 mt-1">Usaha pariwisata berkoordinat presisi</p>
            </div>
        </div>

        <!-- Card 2: Usaha Aktif / Buka -->
        <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100 flex flex-col justify-between hover:shadow-lg transition duration-200">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Aktif Beroperasi</span>
                <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-emerald-700 tracking-tight flex items-baseline space-x-2">
                    <span>{{ number_format($totalBuka, 0, ',', '.') }}</span>
                    <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">{{ $persenBuka }}%</span>
                </div>
                <p class="text-xs text-slate-500 mt-1">Status operasional buka di Google Maps</p>
            </div>
        </div>

        <!-- Card 3: Usaha Tutup -->
        <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100 flex flex-col justify-between hover:shadow-lg transition duration-200">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-rose-600">Tutup / Non-Aktif</span>
                <div class="p-2.5 rounded-xl bg-rose-50 text-rose-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-rose-700 tracking-tight">
                    {{ number_format($totalTutup, 0, ',', '.') }}
                </div>
                <p class="text-xs text-slate-500 mt-1">{{ $totalTutupPermanen }} Permanen • {{ $totalTutupSementara }} Sementara</p>
            </div>
        </div>

        <!-- Card 4: Kecamatan Terpadat -->
        <div class="bg-white rounded-2xl p-6 shadow-md border border-slate-100 flex flex-col justify-between hover:shadow-lg transition duration-200">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">Wilayah Terpadat</span>
                <div class="p-2.5 rounded-xl bg-amber-50 text-amber-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            <div>
                <div class="text-xl font-extrabold text-slate-900 tracking-tight truncate" title="{{ $kecamatanTerpadat->nama_kecamatan ?? '-' }}">
                    {{ $kecamatanTerpadat->nama_kecamatan ?? '-' }}
                </div>
                <p class="text-xs text-slate-500 mt-1">Konsentrasi {{ number_format($kecamatanTerpadat->total_usaha ?? 0, 0, ',', '.') }} tempat usaha</p>
            </div>
        </div>

    </div>
</section>

<!-- Section 3: 3 Grafik Analitis Interaktif (Kecamatan, Sektor & Tren Tahunan) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Statistik & Analisis Data Pariwisata</h2>
        <p class="text-sm text-slate-600 mt-1">Eksplorasi kuantitatif tempat usaha pariwisata berdasarkan wilayah, bidang usaha KBLI, dan tren waktu.</p>
    </div>

    <!-- Baris 1: Tren Pertumbuhan Izin Tahunan (7 Kolom) & Komposisi Sektor Usaha (5 Kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
        
        <!-- Grafik 1 (Kiri Atas): Tren Pertumbuhan Izin Usaha Pariwisata Tahunan -->
        @php
            $hasTrenTahun = !empty($chartTahunLabels) && !empty($chartTahunData);
            $tahunAwalTren = $hasTrenTahun ? $chartTahunLabels[0] : date('Y');
            $tahunAkhirTren = $hasTrenTahun ? $chartTahunLabels[array_key_last($chartTahunLabels)] : date('Y');
            $idxPuncakTahun = $hasTrenTahun ? array_search(max($chartTahunData), $chartTahunData, true) : false;
            $tahunPuncak = $idxPuncakTahun !== false ? ($chartTahunLabels[$idxPuncakTahun] ?? '-') : '-';
            $totalPuncakTahun = $idxPuncakTahun !== false ? ($chartTahunData[$idxPuncakTahun] ?? 0) : 0;
        @endphp
        <div class="lg:col-span-7 bg-white rounded-2xl p-6 lg:p-7 shadow-sm border border-slate-200 flex flex-col min-w-0">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-3 gap-2">
                    <div>
                        <div class="flex items-center space-x-2">
                            <h3 class="text-base font-bold text-slate-900">Tren Pertumbuhan Izin Usaha Tahunan</h3>
                            <span class="text-xs bg-emerald-50 text-emerald-700 font-semibold px-2.5 py-0.5 rounded-full border border-emerald-200">{{ $hasTrenTahun ? "{$tahunAwalTren} – {$tahunAkhirTren}" : '-' }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Dinamika penerbitan Nomor Induk Berusaha (NIB) sektor pariwisata pada sistem OSS-RBA.</p>
                    </div>
                    <div class="text-left sm:text-right shrink-0">
                        <span class="text-xs font-medium text-slate-500">Puncak Izin</span>
                        <div class="text-sm font-bold text-cluster-1">
                            {{ $hasTrenTahun ? "Tahun {$tahunPuncak} (" . number_format($totalPuncakTahun, 0, ',', '.') . ' Izin)' : '-' }}
                        </div>
                    </div>
                </div>

                <!-- Kontainer Grafik Proporsional yang Mengisi Ruang Secara Seimbang Tanpa Jeda Kosong -->
                <div class="relative h-64 sm:h-72 lg:h-76 w-full mt-2 min-w-0">
                    <canvas id="chartTahun" 
                            class="w-full h-full block"
                            data-labels="{{ json_encode($chartTahunLabels) }}" 
                            data-values="{{ json_encode($chartTahunData) }}"></canvas>
                </div>
            </div>

            <div class="mt-auto pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs text-slate-500">
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-cluster-1 shrink-0"></span>
                    <span><strong>{{ $hasTrenTahun ? $tahunAwalTren : '-' }}:</strong> Awal pencatatan ({{ $hasTrenTahun ? number_format($chartTahunData[0] ?? 0, 0, ',', '.') : 0 }} izin)</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <span><strong>{{ $hasTrenTahun ? $tahunPuncak : '-' }}:</strong> Puncak tertinggi ({{ $hasTrenTahun ? number_format($totalPuncakTahun, 0, ',', '.') : 0 }} izin)</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                    <span><strong>{{ $hasTrenTahun ? $tahunAkhirTren : '-' }}:</strong> Tahun terbaru ({{ $hasTrenTahun ? number_format($chartTahunData[array_key_last($chartTahunData)] ?? 0, 0, ',', '.') : 0 }} izin)</span>
                </div>
            </div>
        </div>

        <!-- Grafik 2 (Kanan Atas): Komposisi Bidang Usaha Pariwisata (KBLI Riil) -->
        <div class="lg:col-span-5 bg-white rounded-2xl p-6 lg:p-7 shadow-sm border border-slate-200 flex flex-col min-w-0">
            <div>
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-base font-bold text-slate-900">Komposisi Bidang Usaha</h3>
                    <span class="text-xs bg-ampera-50 text-cluster-1 px-2.5 py-1 rounded-md font-medium">Berdasarkan {{ count($chartSektor['labels']) }} KBLI</span>
                </div>
                <p class="text-xs text-slate-500 mb-3">Proporsi {{ count($chartSektor['labels']) }} klasifikasi baku lapangan usaha (KBLI) terverifikasi di Kota Palembang.</p>
                
                <div class="relative h-48 sm:h-52 w-full min-w-0">
                    <canvas id="chartSektor" 
                            class="w-full h-full block"
                            data-labels="{{ json_encode($chartSektor['labels']) }}" 
                            data-values="{{ json_encode($chartSektor['data']) }}"></canvas>
                </div>

                <!-- Custom Sector Legend / Summary (Semua 11 KBLI Murni - Kompak & Teratur) -->
                @php
                    $palette = [
                        '#8B1E2D', '#C2410C', '#1D4ED8', '#0284C7', '#047857', 
                        '#059669', '#D97706', '#7C3AED', '#6366F1', '#0D9488', '#E11D48'
                    ];
                @endphp
                <div class="mt-3 max-h-44 overflow-y-auto space-y-1 pr-1 text-xs">
                    @foreach($chartSektor['labels'] as $index => $label)
                        <div class="flex items-center justify-between py-1 px-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 transition">
                            <div class="flex items-center space-x-2 truncate mr-2">
                                <span class="legend-dot w-2.5 h-2.5 rounded-full shrink-0" data-color="{{ $palette[$index % count($palette)] }}"></span>
                                <span class="text-slate-700 font-medium truncate" title="{{ $label }}">{{ $label }}</span>
                            </div>
                            <span class="font-bold text-slate-900 shrink-0 font-mono">{{ number_format($chartSektor['data'][$index], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-auto pt-3 border-t border-slate-100 text-[11px] text-slate-500 text-center">
                Total <strong>{{ number_format(array_sum($chartSektor['data']), 0, ',', '.') }} Titik Usaha</strong> dari {{ count($chartSektor['labels']) }} KBLI Resmi DPMPTSP Palembang
            </div>
        </div>

    </div>

    <!-- Baris 2 (Bawah): Peringkat Kepadatan Kecamatan (Lebar Penuh) -->
    <div class="bg-white rounded-2xl p-6 lg:p-8 shadow-sm border border-slate-200 min-w-0">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-2">
            <div>
                <div class="flex items-center space-x-2">
                    <h3 class="text-base sm:text-lg font-bold text-slate-900">Peringkat Kepadatan Usaha di {{ $daftarKecamatan->count() }} Kecamatan</h3>
                    <span class="text-xs bg-slate-100 text-slate-700 font-semibold px-2.5 py-0.5 rounded-full border border-slate-200">Katalog Faktual</span>
                </div>
                <p class="text-xs text-slate-500 mt-1">Distribusi sebaran tempat usaha pariwisata yang aktif dan berizin di seluruh kecamatan Kota Palembang.</p>
            </div>
            <div class="text-left sm:text-right shrink-0">
                <span class="text-xs font-medium text-slate-500">Wilayah Terbanyak</span>
                <div class="text-sm font-bold text-cluster-1">{{ $kecamatanTerpadat->nama_kecamatan ?? '-' }} ({{ number_format($kecamatanTerpadat->total_usaha ?? 0, 0, ',', '.') }} Usaha)</div>
            </div>
        </div>
        
        <div class="relative h-120 sm:h-125 w-full mt-4 min-w-0">
            <canvas id="chartKecamatan" 
                    class="w-full h-full block"
                    data-labels="{{ json_encode($chartKecamatanLabels) }}" 
                    data-values="{{ json_encode($chartKecamatanData) }}"></canvas>
        </div>

        @php
            $totalKecBeranda = count($chartKecamatanLabels);
            $idxKecTerendah = !empty($chartKecamatanData) ? array_search(min($chartKecamatanData), $chartKecamatanData, true) : false;
            $namaKecTerendah = $idxKecTerendah !== false ? ($chartKecamatanLabels[$idxKecTerendah] ?? '-') : '-';
            $totalKecTerendah = $idxKecTerendah !== false ? ($chartKecamatanData[$idxKecTerendah] ?? 0) : 0;
        @endphp
        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
            <span>Sumber: Dinas Penanaman Modal & Pelayanan Terpadu Satu Pintu (DPMPTSP) Kota Palembang</span>
            <div class="flex items-center space-x-4">
                <span>Total: <strong>{{ $totalKecBeranda }} Kecamatan</strong></span>
                <span>Konsentrasi Terendah: <strong>{{ $namaKecTerendah }} ({{ number_format($totalKecTerendah, 0, ',', '.') }} Usaha)</strong></span>
            </div>
        </div>
    </div>
</section>

<!-- Section 4: Direktori & Eksplorasi Cepat Tempat Usaha (Tabel Ringkas dengan Paginasi) -->
<section id="direktori-usaha" class="bg-white border-y border-slate-200 py-16 scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Direktori -->
        <div class="mb-6">
            <div class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-wider text-cluster-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Direktori Terpadu Publik</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Tempat Usaha Pariwisata</h2>
            <p class="text-sm text-slate-600 mt-1">Katalog ringkas tempat usaha pariwisata terverifikasi faktual di {{ $daftarKecamatan->count() }} kecamatan Kota Palembang.</p>
        </div>

        <!-- Filter & Search Bar 1 Baris Sejajar -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 mb-6 items-center">
            <!-- 1. Cari Nama Usaha (3 Kolom) -->
            <div class="relative lg:col-span-3">
                <input type="text" 
                       id="filter-search-input" 
                       placeholder="Cari nama usaha..." 
                       class="w-full pl-9 pr-4 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-cluster-1 focus:border-cluster-1 outline-none transition duration-150 text-slate-800">
                <svg class="w-4 h-4 text-slate-500 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <!-- 2. Bidang KBLI (4 Kolom - Leluasa Dibaca) -->
            <div class="lg:col-span-4">
                <select id="filter-kbli-select" 
                        class="w-full px-3 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-cluster-1 focus:border-cluster-1 outline-none transition duration-150 text-slate-700 truncate">
                    <option value="">Semua Bidang KBLI ({{ $daftarKbli->count() }} KBLI)</option>
                    @foreach($daftarKbli as $k)
                        <option value="{{ $k->id_kbli }}">{{ $k->kode_kbli }} - {{ $k->judul_kbli }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 3. Kecamatan (3 Kolom) -->
            <div class="lg:col-span-3">
                <select id="filter-kecamatan-select" 
                        class="w-full px-3 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-cluster-1 focus:border-cluster-1 outline-none transition duration-150 text-slate-700">
                    <option value="">Semua Kecamatan ({{ $daftarKecamatan->count() }} Kecamatan)</option>
                    @foreach($daftarKecamatan as $kec)
                        <option value="{{ $kec->id_kecamatan }}">{{ $kec->nama_kecamatan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 4. Status Operasional (2 Kolom) -->
            <div class="lg:col-span-2">
                <select id="filter-status-select" 
                        class="w-full px-3 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-cluster-1 focus:border-cluster-1 outline-none transition duration-150 text-slate-700">
                    <option value="buka" selected>Status: Buka ({{ number_format($totalBuka, 0, ',', '.') }})</option>
                    <option value="semua">Semua Status ({{ number_format($totalVerified, 0, ',', '.') }})</option>
                    <option value="tutup_sementara">Tutup Sementara ({{ number_format($totalTutupSementara, 0, ',', '.') }})</option>
                    <option value="tutup_permanen">Tutup Permanen ({{ number_format($totalTutupPermanen, 0, ',', '.') }})</option>
                </select>
            </div>
        </div>

        <!-- Tabel Ringkas Tempat Usaha Nyata -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <!-- Indikator Geser Tabel di Layar Ponsel -->
            <div class="sm:hidden px-4 py-2 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span class="font-semibold text-slate-700">Daftar Tempat Usaha</span>
                <span class="inline-flex items-center space-x-1 text-ampera-800 font-bold">
                    <span>Geser tabel</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-170 text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase tracking-wider text-[11px] font-bold">
                            <th scope="col" class="py-3.5 px-4 w-12 text-center">No</th>
                            <th scope="col" class="py-3.5 px-4">Nama Tempat Usaha</th>
                            <th scope="col" class="py-3.5 px-4">Bidang Usaha (KBLI)</th>
                            <th scope="col" class="py-3.5 px-4">Kecamatan & Alamat</th>
                            <th scope="col" class="py-3.5 px-4 text-center">Status</th>
                            <th scope="col" class="py-3.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-usaha-body" class="divide-y divide-slate-100 transition-opacity duration-200">
                        @forelse($tabelUsaha as $index => $usaha)
                            <tr class="hover:bg-slate-50/80 transition duration-150">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-500">
                                    {{ $tabelUsaha->firstItem() + $index }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900 leading-tight">{{ $usaha->nama_usaha }}</div>
                                    <div class="text-[11px] text-slate-500 leading-tight mt-0.5 truncate max-w-xs">{{ $usaha->nama_perusahaan ?: $usaha->nama_proyek }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block px-2.5 py-1 bg-slate-100 text-slate-700 font-medium rounded-lg text-[11px] truncate max-w-50" title="{{ $usaha->kbli?->judul_kbli }}">
                                        {{ $usaha->kbli?->judul_kbli ?? 'Pariwisata' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800">{{ $usaha->kecamatan?->nama_kecamatan ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500 truncate max-w-sm mt-0.5">{{ $usaha->alamat }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if($usaha->status_operasional === 'Buka')
                                        <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Buka</span>
                                        </span>
                                    @elseif($usaha->status_operasional === 'Tutup Sementara')
                                        <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            <span>Tutup Sementara</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            <span>Tutup Permanen</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center space-x-1.5">
                                        <a href="{{ route('peta.sebaran') }}?q={{ urlencode($usaha->nama_usaha) }}" 
                                           class="inline-flex items-center space-x-1.5 bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 px-3 py-1.5 rounded-lg font-bold text-xs transition duration-150 shadow-xs"
                                           title="Lihat di Peta">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span>Peta</span>
                                        </a>
                                        <button type="button" 
                                                class="btn-trigger-lapor inline-flex items-center space-x-1 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 px-3 py-1.5 rounded-lg font-bold text-xs transition duration-150 shadow-xs cursor-pointer"
                                                data-id="{{ $usaha->id_usaha }}"
                                                data-nama="{{ $usaha->nama_usaha }}"
                                                data-alamat="{{ $usaha->alamat ?? '' }}"
                                                title="Lapor Pembaruan Data Usaha">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Lapor</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-500">
                                    Tidak ada data tempat usaha ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Paginasi Nomor Halaman -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-slate-500">
                    Menampilkan <span id="pag-from" class="font-bold text-slate-800">{{ $tabelUsaha->firstItem() ?? 0 }}</span>–<span id="pag-to" class="font-bold text-slate-800">{{ $tabelUsaha->lastItem() ?? 0 }}</span> dari <span id="pag-total" class="font-bold text-slate-800">{{ number_format($tabelUsaha->total(), 0, ',', '.') }}</span> tempat usaha
                </div>

                <!-- Kontrol Navigasi Halaman -->
                <div id="pagination-controls" 
                     data-current="{{ $tabelUsaha->currentPage() }}" 
                     data-last="{{ $tabelUsaha->lastPage() }}" 
                     class="flex items-center space-x-1 text-xs">
                    <!-- Tombol Halaman digenerate secara dinamis oleh JavaScript -->
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Section 5: Panduan 3 Langkah Menjelajah Sistem WebGIS -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <div class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-wider text-cluster-1 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
            </svg>
            <span>Panduan Pengguna</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">3 Langkah Menjelajahi Sistem</h2>
        <p class="text-sm text-slate-600 mt-2">Alur terpadu untuk menelusuri data, memeriksa lokasi spasial, dan menganalisis pusat kawasan pariwisata Kota Palembang.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
        <!-- Kartu 1: Telusuri Direktori -->
        <div class="bg-white rounded-2xl p-7 shadow-sm border border-slate-200 hover:shadow-md transition duration-200 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <span class="text-[11px] font-extrabold tracking-wider uppercase text-cluster-1 bg-ampera-50 px-3 py-1 rounded-full border border-ampera-100">Langkah 01</span>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 group-hover:bg-ampera-800 text-slate-600 group-hover:text-white flex items-center justify-center transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Telusuri Direktori Publik</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Gunakan tabel katalog untuk mencari nama usaha, menyaring kecamatan, serta memeriksa legalitas izin resmi NIB dan status operasionalnya.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="#direktori-usaha" class="inline-flex items-center space-x-1.5 text-xs font-bold text-cluster-1 hover:text-ampera-900">
                    <span>Buka Katalog Tabel</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Kartu 2: Cek Titik di Peta -->
        <div class="bg-white rounded-2xl p-7 shadow-sm border border-slate-200 hover:shadow-md transition duration-200 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <span class="text-[11px] font-extrabold tracking-wider uppercase text-blue-700 bg-blue-50 px-3 py-1 rounded-full border border-blue-100">Langkah 02</span>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 group-hover:bg-blue-600 text-slate-600 group-hover:text-white flex items-center justify-center transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Cek Sebaran Spasial di Peta</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Eksplorasi peta digital interaktif {{ number_format($totalVerified, 0, ',', '.') }} titik koordinat terverifikasi dengan rute langsung Google Maps dan peta tematik choropleth per kecamatan.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('peta.sebaran') }}" class="inline-flex items-center space-x-1.5 text-xs font-bold text-blue-700 hover:text-blue-800">
                    <span>Lihat Peta Sebaran</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Kartu 3: Eksplorasi Kawasan Klaster -->
        <div class="bg-white rounded-2xl p-7 shadow-sm border border-slate-200 hover:shadow-md transition duration-200 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <span class="text-[11px] font-extrabold tracking-wider uppercase text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100">Langkah 03</span>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 group-hover:bg-emerald-600 text-slate-600 group-hover:text-white flex items-center justify-center transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Eksplorasi Pusat Kawasan Wisata</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Simulasikan analisis pemetaan untuk mengidentifikasi kelompok pusat usaha wisata terpadat secara otomatis melalui poligon kawasan resmi.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('peta.zonasi') }}" class="inline-flex items-center space-x-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800">
                    <span>Buka Pusat Usaha Wisata</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Section 6: Pembaruan Data Usaha Pariwisata (Full Width 1 Layar) -->
<section class="w-full bg-white border-t border-slate-200 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-3xl">
                <div class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-wider text-ampera-900 bg-ampera-50 px-3 py-1 rounded-full border border-ampera-200 mb-3">
                    <svg class="w-3.5 h-3.5 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Partisipasi Publik • Pemutakhiran Data</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mb-3">
                    Pembaruan Data Usaha Pariwisata
                </h2>

                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    Kanal partisipasi publik bagi masyarakat dan pelaku usaha untuk melaporkan perubahan kondisi faktual di lapangan, termasuk status <strong class="text-rose-700 font-semibold">tutup permanen</strong>, <strong class="text-amber-700 font-semibold">pergantian nama merek</strong>, maupun <strong class="text-emerald-700 font-semibold">perpindahan lokasi</strong>, guna menjaga keabsahan direktori resmi dan keakuratan analisis pusat pariwisata Kota Palembang.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                <a href="#direktori-usaha" 
                   class="inline-flex items-center justify-center space-x-2 px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs transition duration-150 border border-slate-200 cursor-pointer shadow-xs">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Cari Tempat di Direktori</span>
                </a>
                <a href="{{ route('peta.sebaran') }}" 
                   class="inline-flex items-center justify-center space-x-2 px-5 py-3 rounded-xl bg-ampera-800 hover:bg-ampera-900 text-white font-bold text-xs transition duration-150 shadow-sm cursor-pointer">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Jelajahi & Lapor via Peta Sebaran</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // 0. Inisialisasi warna legenda donat sektor usaha
    document.querySelectorAll('.legend-dot[data-color]').forEach(el => {
        el.style.backgroundColor = el.dataset.color;
    });

    // 1. Data untuk Grafik Batang Kepadatan Kecamatan
    const ctxKecamatan = document.getElementById('chartKecamatan');
    if (ctxKecamatan) {
        const labelsKecamatan = JSON.parse(ctxKecamatan.dataset.labels || '[]');
        const dataKecamatan = JSON.parse(ctxKecamatan.dataset.values || '[]');

        window.myChartKecamatan = new Chart(ctxKecamatan, {
            type: 'bar',
            data: {
                labels: labelsKecamatan,
                datasets: [{
                    label: 'Jumlah Usaha Terverifikasi',
                    data: dataKecamatan,
                    backgroundColor: 'rgba(139, 30, 45, 0.85)',
                    hoverBackgroundColor: '#8B1E2D',
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 20,
                layout: {
                    padding: {
                        left: 0,
                        right: 28
                    }
                },
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { size: 12, family: 'Plus Jakarta Sans', weight: 'bold' },
                        bodyFont: { size: 12, family: 'Plus Jakarta Sans' },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.x + ' Tempat Usaha';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: '#f1f5f9'
                        },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 11 },
                            color: '#64748b'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '500' },
                            color: '#334155'
                        }
                    }
                }
            }
        });
    }

    // 2. Data untuk Grafik Donat Sektor Usaha (11 KBLI Riil)
    const ctxSektor = document.getElementById('chartSektor');
    if (ctxSektor) {
        const labelsSektor = JSON.parse(ctxSektor.dataset.labels || '[]');
        const dataSektor = JSON.parse(ctxSektor.dataset.values || '[]');

        window.myChartSektor = new Chart(ctxSektor, {
            type: 'doughnut',
            data: {
                labels: labelsSektor,
                datasets: [{
                    data: dataSektor,
                    backgroundColor: [
                        '#8B1E2D', '#C2410C', '#1D4ED8', '#0284C7', '#047857', 
                        '#059669', '#D97706', '#7C3AED', '#6366F1', '#0D9488', '#E11D48'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 20,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { size: 12, family: 'Plus Jakarta Sans', weight: 'bold' },
                        bodyFont: { size: 12, family: 'Plus Jakarta Sans' },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const value = context.parsed;
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : '0.0';
                                return `${context.label}: ${value} Usaha (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // 3. Data untuk Grafik Garis Tren Pertumbuhan Tahunan
    const ctxTahun = document.getElementById('chartTahun');
    if (ctxTahun) {
        const labelsTahun = JSON.parse(ctxTahun.dataset.labels || '[]');
        const dataTahun = JSON.parse(ctxTahun.dataset.values || '[]');

        window.myChartTahun = new Chart(ctxTahun, {
            type: 'line',
            data: {
                labels: labelsTahun,
                datasets: [{
                    label: 'Izin Usaha Terbit (NIB)',
                    data: dataTahun,
                    borderColor: '#8B1E2D',
                    backgroundColor: 'rgba(139, 30, 45, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 3,
                    pointBackgroundColor: '#8B1E2D',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 20,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { size: 12, family: 'Plus Jakarta Sans', weight: 'bold' },
                        bodyFont: { size: 12, family: 'Plus Jakarta Sans' },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' Usaha Terdaftar (NIB)';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: '#f8fafc'
                        },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 12, weight: '600' },
                            color: '#475569'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f1f5f9'
                        },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 11 },
                            color: '#64748b'
                        }
                    }
                }
            }
        });
    }

    // Pemantau perubahan ukuran layar (rotasi HP & resize responsif seketika)
    let chartResizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(chartResizeTimer);
        chartResizeTimer = setTimeout(() => {
            if (window.myChartKecamatan) window.myChartKecamatan.resize();
            if (window.myChartSektor) window.myChartSektor.resize();
            if (window.myChartTahun) window.myChartTahun.resize();
        }, 60);
    });

    // 4. Interaksi Pencarian, Filter & Paginasi Tabel Ringkas Tempat Usaha
    const searchInput = document.getElementById('filter-search-input');
    const kbliSelect = document.getElementById('filter-kbli-select');
    const kecamatanSelect = document.getElementById('filter-kecamatan-select');
    const statusSelect = document.getElementById('filter-status-select');
    const tableBody = document.getElementById('tabel-usaha-body');
    const pagControls = document.getElementById('pagination-controls');
    const pagFrom = document.getElementById('pag-from');
    const pagTo = document.getElementById('pag-to');
    const pagTotal = document.getElementById('pag-total');
    let debounceTimer = null;
    let stateCurrentPage = 1;

    async function loadTableData(page = 1) {
        stateCurrentPage = page;
        const query = (searchInput?.value || '').trim();
        const selectedKbli = (kbliSelect?.value || '').trim();
        const selectedKec = (kecamatanSelect?.value || '').trim();
        const selectedStatus = (statusSelect?.value || 'buka').trim();

        // Efek transisi halus: rendahkan opasitas tabel selama memuat data baru
        if (tableBody) {
            tableBody.classList.add('opacity-40', 'pointer-events-none');
        }

        try {
            const params = new URLSearchParams();
            if (query) params.append('q', query);
            if (selectedKbli) params.append('id_kbli', selectedKbli);
            if (selectedKec) params.append('id_kecamatan', selectedKec);
            if (selectedStatus) params.append('status_operasional', selectedStatus);
            params.append('page', page);

            const res = await fetch(`{{ route('api.beranda.cari') }}?${params.toString()}`);
            if (!res.ok) {
                throw new Error('HTTP ' + res.status);
            }
            const json = await res.json();

            if (json.success && tableBody) {
                if (json.data.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-500 mx-auto flex items-center justify-center mb-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <div class="text-xs font-bold text-slate-800">Tidak ada tempat usaha ditemukan</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Coba gunakan kata kunci pencarian lain atau pilih kecamatan/status/KBLI yang berbeda.</div>
                            </td>
                        </tr>
                    `;
                } else {
                    tableBody.innerHTML = json.data.map(u => {
                        let statusBadge = '';
                        if (u.status_operasional === 'Buka') {
                            statusBadge = `<span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span><span>Buka</span></span>`;
                        } else if (u.status_operasional === 'Tutup Sementara') {
                            statusBadge = `<span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span><span>Tutup Sementara</span></span>`;
                        } else {
                            statusBadge = `<span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span><span>Tutup Permanen</span></span>`;
                        }

                        return `
                            <tr class="hover:bg-slate-50/80 transition duration-150">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-500">${Number(u.no) || 0}</td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900 leading-tight">${escapeHtml(u.nama_usaha)}</div>
                                    <div class="text-[11px] text-slate-500 leading-tight mt-0.5 truncate max-w-xs">${escapeHtml(u.nama_perusahaan)}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block px-2.5 py-1 bg-slate-100 text-slate-700 font-medium rounded-lg text-[11px] truncate max-w-50" title="${escapeHtml(u.kbli)}">
                                        ${escapeHtml(u.kbli)}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800">${escapeHtml(u.kecamatan)}</div>
                                    <div class="text-[11px] text-slate-500 truncate max-w-sm mt-0.5">${escapeHtml(u.alamat)}</div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    ${statusBadge}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center space-x-1.5">
                                        <a href="{{ route('peta.sebaran') }}?q=${encodeURIComponent(u.nama_usaha || '')}" 
                                           class="inline-flex items-center space-x-1.5 bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 px-3 py-1.5 rounded-lg font-bold text-xs transition duration-150 shadow-xs"
                                           title="Lihat di Peta">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span>Peta</span>
                                        </a>
                                        <button type="button" 
                                                class="btn-trigger-lapor inline-flex items-center space-x-1 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 px-3 py-1.5 rounded-lg font-bold text-xs transition duration-150 shadow-xs cursor-pointer"
                                                data-id="${Number(u.id_usaha) || 0}"
                                                data-nama="${escapeHtml(u.nama_usaha || '')}"
                                                data-alamat="${escapeHtml(u.alamat || '')}"
                                                title="Lapor Pembaruan Data Usaha">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Lapor</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('');
                }

                // Update info paginasi
                if (pagFrom) pagFrom.textContent = json.from;
                if (pagTo) pagTo.textContent = json.to;
                if (pagTotal) pagTotal.textContent = Number(json.total).toLocaleString('id-ID');

                // Render tombol paginasi
                renderPagination(json.current_page, json.last_page);
            }
        } catch (err) {
            console.error('Gagal mengambil data tabel:', err);
            if (tableBody) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 text-center text-rose-600 text-xs font-medium">
                            Gagal memuat daftar usaha. Silakan coba beberapa saat lagi.
                        </td>
                    </tr>
                `;
            }
        } finally {
            if (tableBody) {
                tableBody.classList.remove('opacity-40', 'pointer-events-none');
            }
        }
    }

    function renderPagination(current, last) {
        if (!pagControls) return;
        if (last <= 1) {
            pagControls.innerHTML = '';
            return;
        }

        let html = '';

        // Tombol Sebelumnya
        const prevDisabled = current <= 1;
        html += `
            <button type="button" 
                    data-page="${current - 1}" 
                    class="btn-page px-2.5 py-1.5 rounded-lg border border-slate-200 ${prevDisabled ? 'opacity-40 cursor-not-allowed bg-slate-100 text-slate-500' : 'bg-white text-slate-700 hover:bg-slate-100 cursor-pointer'} transition duration-150" 
                    ${prevDisabled ? 'disabled' : ''}>
                &larr;
            </button>
        `;

        // Kalkulasi daftar nomor halaman
        const pages = [];
        if (last <= 7) {
            for (let i = 1; i <= last; i++) pages.push(i);
        } else {
            pages.push(1);
            if (current > 3) pages.push('...');
            const start = Math.max(2, current - 1);
            const end = Math.min(last - 1, current + 1);
            for (let i = start; i <= end; i++) pages.push(i);
            if (current < last - 2) pages.push('...');
            pages.push(last);
        }

        // Render nomor halaman
        pages.forEach(p => {
            if (p === '...') {
                html += `<span class="px-2 py-1 text-slate-500 font-bold">...</span>`;
            } else {
                const isActive = p === current;
                html += `
                    <button type="button" 
                            data-page="${p}" 
                            class="btn-page px-3 py-1.5 rounded-lg font-bold transition duration-150 cursor-pointer ${isActive ? 'bg-cluster-1 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100'}">
                        ${p}
                    </button>
                `;
            }
        });

        // Tombol Selanjutnya
        const nextDisabled = current >= last;
        html += `
            <button type="button" 
                    data-page="${current + 1}" 
                    class="btn-page px-2.5 py-1.5 rounded-lg border border-slate-200 ${nextDisabled ? 'opacity-40 cursor-not-allowed bg-slate-100 text-slate-500' : 'bg-white text-slate-700 hover:bg-slate-100 cursor-pointer'} transition duration-150" 
                    ${nextDisabled ? 'disabled' : ''}>
                &rarr;
            </button>
        `;

        pagControls.innerHTML = html;

        // Pasang event listener ke seluruh tombol paginasi
        pagControls.querySelectorAll('.btn-page:not([disabled])').forEach(btn => {
            btn.addEventListener('click', function () {
                const targetPage = parseInt(this.getAttribute('data-page'), 10);
                if (targetPage && targetPage !== current) {
                    loadTableData(targetPage);
                }
            });
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => loadTableData(1), 250);
        });
    }

    if (kbliSelect) {
        kbliSelect.addEventListener('change', () => loadTableData(1));
    }

    if (kecamatanSelect) {
        kecamatanSelect.addEventListener('change', () => loadTableData(1));
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', () => loadTableData(1));
    }

    // Inisialisasi tombol paginasi untuk data pertama dari server (tanpa curly braces blade di script)
    const initCurrent = parseInt(pagControls ? (pagControls.getAttribute('data-current') || '1') : '1', 10);
    const initLast = parseInt(pagControls ? (pagControls.getAttribute('data-last') || '1') : '1', 10);
    renderPagination(initCurrent, initLast);

    // Event delegation tombol lapor usaha di tabel direktori (SSR & AJAX)
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-trigger-lapor');
        if (btn) {
            e.preventDefault();
            const id = btn.getAttribute('data-id');
            const nama = btn.getAttribute('data-nama');
            const alamat = btn.getAttribute('data-alamat');
            if (window.bukaModalLaporUsaha) {
                window.bukaModalLaporUsaha(id, nama, alamat);
            }
        }
    });
});
</script>
@endsection
