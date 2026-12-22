@extends('layouts.app')

@section('title', 'Pusat Usaha Wisata | Kota Palembang')

@section('no-footer', true)

@section('styles')
<style>
    /* Mengunci viewport agar tidak ada scrollbar ganda di luar kanvas peta */
    html, body {
        height: 100%;
        height: 100dvh;
        overflow: hidden;
    }

    /* Peta Leaflet membentang penuh di area kanvas kanan */
    #map-zonasi {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        width: 100%;
        height: 100%;
        background-color: #f8fafc;
        z-index: 10;
    }

    /* Kustomisasi scrollbar sidebar direktori sentra & form parameter */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Pin Titik Pusat (Pola Sentra) di Peta: Kompak, Elegan & Bebas Tabrakan Teks */
    .sentra-center-pin-marker {
        background: transparent !important;
        border: none !important;
    }
    .sentra-center-pin {
        width: 26px;
        height: 26px;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.35), 0 0 0 2px #ffffff;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .sentra-center-pin:hover {
        transform: scale(1.22);
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.45), 0 0 0 2.5px #ffffff;
    }

    /* Kustomisasi Popup Leaflet */
    .leaflet-popup-content-wrapper {
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        padding: 0;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    .leaflet-popup-content {
        margin: 0;
        line-height: 1.5;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .leaflet-popup-tip {
        background: #ffffff;
    }

    /* Styling Thumb Slider Input Range */
    input[type=range]::-webkit-slider-thumb {
        appearance: none;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #8B1E2D;
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(139, 30, 45, 0.4);
        border: 2px solid #ffffff;
        transition: transform 0.1s ease;
    }
    input[type=range]::-webkit-slider-thumb:hover {
        transform: scale(1.15);
    }
</style>
@endsection

@section('content')
<!-- Bilah Kerja Atas (Sub-Navbar Toolbar Bersih Putih) -->
<div class="min-h-11 py-1.5 sm:py-0 sm:h-11 bg-white border-b border-slate-200/90 shadow-sm z-30 shrink-0 px-2.5 sm:px-4 flex flex-wrap items-center justify-between gap-1.5 sm:gap-2">
    
    <!-- Kiri: Tombol Buka/Tutup Sidebar & Indikator Parameter -->
    <div class="flex items-center space-x-2">
        <button id="btn-toggle-sidebar" 
                type="button" 
                title="Buka / Sembunyikan Bilah Samping" 
                aria-label="Buka atau tutup panel parameter"
                class="px-2.5 py-1.5 sm:py-1 rounded-lg text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200/90 hover:border-slate-300 transition flex items-center space-x-1.5 shadow-sm">
            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
            </svg>
            <span id="label-toggle-sidebar" class="hidden sm:inline">Tutup Panel</span>
            <span class="sm:hidden">Panel</span>
        </button>

        <div class="h-4 w-px bg-slate-200 hidden sm:block"></div>

        <!-- Pill Parameter Aktif -->
        <div class="hidden sm:inline-flex items-center space-x-1.5 bg-ampera-50 text-ampera-900 border border-ampera-200/80 px-2.5 py-1 rounded-lg text-xs font-medium">
            <span class="w-1.5 h-1.5 rounded-full bg-ampera-600"></span>
            <span>&epsilon;: <strong id="bar-eps" class="font-mono">{{ (int)($konfigurasiAktif->parameter_eps ?? 300) }}m</strong></span>
            <span class="text-ampera-300">•</span>
            <span>MinPts: <strong id="bar-minpts" class="font-mono">{{ $konfigurasiAktif->parameter_minpts ?? 4 }}</strong></span>
        </div>
    </div>

    <!-- Tengah: Status Acuan Standar Dinas / Simulasi Kustom -->
    <div class="hidden md:flex items-center space-x-2">
        @if($konfigurasiAktif)
            <div id="bar-status-acuan" class="inline-flex items-center space-x-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200 px-3 py-1 rounded-full text-xs font-semibold">
                <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span id="teks-status-acuan">Standar Acuan Dinas Aktif ({{ $konfigurasiAktif->total_cluster }} Pusat Usaha)</span>
            </div>
        @else
            <div id="bar-status-acuan" class="inline-flex items-center space-x-1.5 bg-slate-100 text-slate-700 border border-slate-200 px-3 py-1 rounded-full text-xs font-semibold">
                <span id="teks-status-acuan">Simulasi Pusat Usaha Wisata</span>
            </div>
        @endif
    </div>

    <!-- Kanan: Aksi Cepat (Lokasi Saya, Pusatkan Peta & Wewenang Pimpinan) -->
    <div class="flex items-center space-x-1.5 shrink-0">
        <!-- Cek Kepadatan Lokasi Saat Ini (GPS / Pilih Peta) -->
        <button id="btn-lokasi-saya"
                type="button"
                title="Lihat kepadatan usaha dari lokasi Anda saat ini"
                class="px-2.5 py-1.5 sm:py-1 rounded-lg text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 hover:bg-blue-100 transition flex items-center space-x-1.5 shadow-sm cursor-pointer">
            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8a4 4 0 100 8 4 4 0 000-8zm0-5v2m0 14v2m9-9h-2M5 12H3" />
            </svg>
            <span class="hidden sm:inline">Lokasi Saya</span>
            <span class="sm:hidden">Lokasi</span>
        </button>

        <!-- Pusatkan Peta -->
        <button id="btn-recenter-map" 
                type="button" 
                title="Pusatkan Peta ke Kota Palembang" 
                aria-label="Pusatkan Peta"
                class="px-2.5 py-1.5 sm:py-1 rounded-lg text-xs font-medium text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 hover:text-slate-900 transition inline-flex items-center gap-0 md:gap-1.5 shadow-sm cursor-pointer">
            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span class="hidden md:inline">Pusatkan Peta</span>
        </button>

        <!-- Tombol Legenda Khusus HP -->
        <button id="btn-toggle-legend-zonasi"
                type="button"
                onclick="toggleLegendMobileZonasi()"
                class="sm:hidden px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200 hover:bg-slate-100 transition inline-flex items-center gap-1 shadow-sm cursor-pointer">
            <svg class="w-3.5 h-3.5 text-ampera-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Legenda</span>
        </button>

        <!-- Wewenang Eksklusif Pimpinan Dinas: Kunci Acuan Resmi -->
        @if(Auth::check() && Auth::user()->isPimpinan())
            <button id="btn-buka-modal-kunci" 
                    type="button" 
                    class="px-2.5 sm:px-3 py-1.5 sm:py-1 rounded-lg text-xs font-bold text-white bg-amber-500 hover:bg-amber-600 transition flex items-center space-x-1.5 shadow-sm">
                <svg class="w-3.5 h-3.5 text-amber-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span class="hidden sm:inline">Kunci Acuan Resmi</span>
                <span class="sm:hidden">Kunci</span>
            </button>
        @endif
    </div>

</div>

<!-- Wadah Utama 2 Kolom (Sidebar Kiri + Canvas Peta Kanan) -->
<div class="flex-1 min-h-0 flex relative overflow-hidden w-full">

    <!-- Sidebar kiri: kontrol parameter DBSCAN & direktori sentra -->
    @php
        $epsZonasiAwal = (int)($konfigurasiAktif->parameter_eps ?? 300);
        $epsZonasiSlider = max(100, min(1000, $epsZonasiAwal));
        $minPtsZonasiAwal = (int)($konfigurasiAktif->parameter_minpts ?? 4);
        $minPtsZonasiSlider = max(2, min(20, $minPtsZonasiAwal));
        $cakupanZonasiResmi = ($konfigurasiAktif && $konfigurasiAktif->cakupan_data === 'semua_data') ? 'semua' : 'buka';

        $presetEpsList = collect([200, 300, 500, 750]);
        if (!$presetEpsList->contains($epsZonasiAwal)) {
            $presetEpsList = collect([$epsZonasiAwal, 300, 500, 750])->unique()->sort()->values();
        }

        $presetMinPtsList = collect([3, 4, 6, 10]);
        if (!$presetMinPtsList->contains($minPtsZonasiAwal)) {
            $presetMinPtsList = collect([$minPtsZonasiAwal, 3, 6, 10])->unique()->sort()->values();
        }
    @endphp
    <aside id="sidebar-zonasi"
           data-default-eps="{{ $epsZonasiAwal }}"
           data-default-minpts="{{ $minPtsZonasiAwal }}"
           data-default-cakupan="{{ $cakupanZonasiResmi }}"
           class="hidden md:flex w-full md:w-96 bg-white border-r border-slate-200 flex-col h-full min-h-0 z-40 md:z-20 shrink-0 shadow-xl md:shadow-sm absolute md:relative inset-y-0 left-0 transition-all duration-200">
        
        <!-- Header Sidebar -->
        <div class="px-4 py-3 border-b border-slate-200/90 bg-white flex items-center justify-between gap-2 shrink-0">
            <div>
                <h2 class="text-xs font-bold text-slate-900 tracking-wider uppercase flex items-center space-x-1.5">
                    <span>Pusat Usaha Wisata</span>
                </h2>
                <p class="text-[11px] text-slate-500">Delineasi Kawasan Pusat Usaha & Analisis Aglomerasi</p>
            </div>
            <button type="button"
                    onclick="document.getElementById('btn-toggle-sidebar')?.click()"
                    aria-label="Tutup panel parameter"
                    class="md:hidden p-1.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Konten Sidebar Scrollable Mandiri -->
        <div class="flex-1 overflow-y-auto custom-scrollbar flex flex-col divide-y divide-slate-100">

            <!-- Bagian 1: formulir parameter simulasi DBSCAN -->
            <div class="p-3.5 space-y-3 bg-slate-50/60">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider flex items-center space-x-1">
                        <svg class="w-3.5 h-3.5 text-ampera-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>Parameter Algoritma</span>
                    </span>
                    <span class="text-[10px] font-semibold bg-ampera-100/80 text-ampera-800 px-2 py-0.5 rounded">Haversine</span>
                </div>

                <!-- Opsi Cakupan Data Usaha -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Cakupan Basis Data</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="cakupan_data" value="buka" {{ $cakupanZonasiResmi === 'buka' ? 'checked' : '' }} class="peer sr-only">
                            <div class="text-center p-1.5 rounded-lg border border-slate-200 peer-checked:border-ampera-700 peer-checked:bg-ampera-50/70 peer-checked:text-ampera-900 transition">
                                <span class="block text-xs font-bold leading-tight">Usaha Buka</span>
                                <span class="block text-[10px] text-slate-500 font-mono">{{ number_format($totalUsahaBuka, 0, ',', '.') }} Titik</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="cakupan_data" value="semua" {{ $cakupanZonasiResmi === 'semua' ? 'checked' : '' }} class="peer sr-only">
                            <div class="text-center p-1.5 rounded-lg border border-slate-200 peer-checked:border-ampera-700 peer-checked:bg-ampera-50/70 peer-checked:text-ampera-900 transition">
                                <span class="block text-xs font-bold leading-tight">Semua Usaha</span>
                                <span class="block text-[10px] text-slate-500 font-mono">{{ number_format($totalUsahaVerified, 0, ',', '.') }} Total</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Filter KBLI & Kecamatan -->
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="filter-kbli" class="block text-[11px] font-semibold text-slate-600 mb-1">Sektor (KBLI)</label>
                        <select id="filter-kbli" class="w-full text-xs rounded-lg border border-slate-200 bg-white px-2 py-1.5 focus:border-ampera-700 outline-none">
                            <option value="">Semua Sektor</option>
                            @foreach($daftarKbli as $k)
                                <option value="{{ $k->id_kbli }}">{{ $k->judul_kbli }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="filter-kecamatan" class="block text-[11px] font-semibold text-slate-600 mb-1">Kecamatan</label>
                        <select id="filter-kecamatan" class="w-full text-xs rounded-lg border border-slate-200 bg-white px-2 py-1.5 focus:border-ampera-700 outline-none">
                            <option value="">Semua Kecamatan</option>
                            @foreach($daftarKecamatan as $kc)
                                <option value="{{ $kc->id_kecamatan }}">{{ $kc->nama_kecamatan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Parameter Epsilon (eps): Ketik Angka & Slider -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label for="input-eps" class="text-[11px] font-semibold text-slate-600">Radius Jarak (&epsilon;)</label>
                        <div class="flex items-center space-x-1 shrink-0">
                            <input id="input-eps" type="number" min="10" max="10000" step="1" value="{{ $epsZonasiAwal }}"
                                   title="Ketik jarak 10–10000 meter"
                                   class="w-16 px-1.5 py-0.5 text-right text-xs font-mono font-bold text-ampera-800 bg-ampera-50/70 border border-ampera-200 rounded outline-none focus:border-ampera-800 focus:bg-white">
                            <span class="text-[11px] font-semibold text-slate-500">meter</span>
                        </div>
                    </div>
                    <input id="slider-eps" type="range" min="100" max="1000" step="50" value="{{ $epsZonasiSlider }}" 
                           class="w-full h-1.5 bg-slate-200 rounded-lg appearance-none cursor-pointer">
                    <div class="flex items-center gap-1 mt-1.5 flex-wrap">
                        <span class="text-[10px] text-slate-500">Preset:</span>
                        @foreach($presetEpsList as $presetEps)
                            @php $isResmiEps = $konfigurasiAktif && $presetEps === $epsZonasiAwal; @endphp
                            <button type="button"
                                    class="btn-preset-eps text-[10px] font-mono px-1.5 py-0.5 rounded border transition {{ $isResmiEps ? 'bg-ampera-50 border-ampera-200 text-ampera-800 font-bold' : 'bg-white border-slate-200 hover:bg-slate-100 text-slate-700' }}"
                                    data-val="{{ $presetEps }}">
                                {{ $presetEps }}m{{ $isResmiEps ? ' (Resmi)' : '' }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Parameter MinPts: Ketik Angka & Slider -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label for="input-minpts" class="text-[11px] font-semibold text-slate-600">Kerapatan Minimal (MinPts)</label>
                        <div class="flex items-center space-x-1 shrink-0">
                            <input id="input-minpts" type="number" min="2" max="50" step="1" value="{{ $minPtsZonasiAwal }}"
                                   title="Ketik jumlah minimal 2–50 usaha"
                                   class="w-14 px-1.5 py-0.5 text-right text-xs font-mono font-bold text-ampera-800 bg-ampera-50/70 border border-ampera-200 rounded outline-none focus:border-ampera-800 focus:bg-white">
                            <span class="text-[11px] font-semibold text-slate-500">usaha</span>
                        </div>
                    </div>
                    <input id="slider-minpts" type="range" min="2" max="20" step="1" value="{{ $minPtsZonasiSlider }}" 
                           class="w-full h-1.5 bg-slate-200 rounded-lg appearance-none cursor-pointer">
                    <div class="flex items-center gap-1 mt-1.5 flex-wrap">
                        <span class="text-[10px] text-slate-500">Preset:</span>
                        @foreach($presetMinPtsList as $presetPts)
                            @php $isResmiPts = $konfigurasiAktif && $presetPts === $minPtsZonasiAwal; @endphp
                            <button type="button"
                                    class="btn-preset-minpts text-[10px] font-mono px-1.5 py-0.5 rounded border transition {{ $isResmiPts ? 'bg-ampera-50 border-ampera-200 text-ampera-800 font-bold' : 'bg-white border-slate-200 hover:bg-slate-100 text-slate-700' }}"
                                    data-val="{{ $presetPts }}">
                                {{ $presetPts }}{{ $isResmiPts ? ' (Resmi)' : '' }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Tombol Eksekusi & Reset -->
                <div class="pt-1 flex items-center space-x-2">
                    <button id="btn-jalankan-simulasi" type="button" 
                            class="flex-1 bg-ampera-800 hover:bg-ampera-900 active:scale-[0.99] text-white font-bold py-2 px-3 rounded-lg text-xs shadow-sm transition flex items-center justify-center space-x-1.5">
                        <svg id="icon-simulasi-play" class="w-3.5 h-3.5 text-ampera-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <svg id="icon-simulasi-loading" class="animate-spin w-3.5 h-3.5 text-white hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="text-tombol-simulasi">Deteksi Pusat Usaha</span>
                    </button>
                    <button id="btn-reset-param" type="button" title="Kembali ke Standar Acuan Dinas"
                            class="bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold py-2 px-3 rounded-lg text-xs transition">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Bagian 2: ringkasan metrik hasil & silhouette score -->
            <div class="p-3.5 bg-white space-y-2.5">
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="bg-slate-50 border border-slate-200/90 p-2 rounded-lg">
                        <span class="block text-[10px] text-slate-500 font-semibold uppercase tracking-wider">Pusat Usaha</span>
                        <strong id="kpi-total-sentra" class="text-sm font-bold text-slate-900 font-mono">0</strong>
                    </div>
                    <div class="bg-emerald-50/70 border border-emerald-200/80 p-2 rounded-lg">
                        <span class="block text-[10px] text-emerald-800 font-semibold uppercase tracking-wider">Berkelompok</span>
                        <strong id="kpi-total-clustered" class="text-sm font-bold text-emerald-700 font-mono">0</strong>
                    </div>
                    <div class="bg-slate-50 border border-slate-200/90 p-2 rounded-lg">
                        <span class="block text-[10px] text-slate-500 font-semibold uppercase tracking-wider">Mandiri (Noise)</span>
                        <strong id="kpi-total-noise" class="text-sm font-bold text-slate-600 font-mono">0</strong>
                    </div>
                </div>

                <!-- Kotak Validitas Klaster: Silhouette Coefficient -->
                <div class="bg-slate-50 border border-slate-200/90 rounded-lg p-2.5 flex items-center justify-between text-xs">
                    <div>
                        <div class="flex items-center space-x-1.5">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Silhouette Score:</span>
                            <span id="kpi-silhouette-val" class="font-mono font-bold text-slate-900">-</span>
                        </div>
                        <span id="kpi-silhouette-label" class="block text-[10px] font-semibold text-slate-500 truncate max-w-48">
                            Menunggu evaluasi...
                        </span>
                    </div>
                    <span id="kpi-execution-time" class="text-[10px] font-mono text-slate-500 bg-white border border-slate-200 px-1.5 py-0.5 rounded">
                        0 ms
                    </span>
                </div>
            </div>

            <!-- Bagian 3: daftar kawasan pusat pariwisata (scrollable list) -->
            <div class="p-3.5 flex-1 flex flex-col">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Direktori Pusat Usaha</span>
                    <span id="badge-total-sentra-list" class="text-[10px] font-mono text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">0 Kawasan</span>
                </div>

                <!-- Kontainer Daftar Kartu Pusat Usaha Vertikal -->
                <div id="daftar-sentra-list" class="space-y-1.5">
                    <div class="text-xs text-slate-500 italic py-3 text-center">Memuat pusat usaha pariwisata...</div>
                </div>
            </div>

        </div>

    </aside>

    <!-- Kanvas peta utama kanan (100% luas, bersih dari teks tumpuk) -->
    <div class="flex-1 relative w-full h-full bg-slate-100">
        
        <!-- Peta Leaflet -->
        <div id="map-zonasi" class="w-full h-full"></div>

        <!-- Floating Panel: Kepadatan Lokasi Saat Ini (GPS / Pilih Peta) -->
        <div id="panel-kepadatan-lokasi"
             class="hidden flex-col absolute top-3 left-3 right-3 sm:left-14 sm:right-auto sm:w-80 bg-white/95 backdrop-blur-md border border-slate-200 shadow-xl rounded-xl overflow-hidden z-30 pointer-events-auto"
             style="max-height: calc(100% - 1.5rem);"></div>

        <!-- Widget Legenda Spasial Peta (Bisa dibuka/tutup di HP, selalu tampil di desktop) -->
        <div id="widget-legenda-zonasi" 
             class="hidden sm:block absolute bottom-8 left-3 right-3 sm:left-auto sm:bottom-4 sm:right-4 z-20 bg-white/95 backdrop-blur-md shadow-md rounded-xl border border-slate-200/90 p-3 text-xs sm:w-64">
            <div class="mb-2 pb-1 border-b border-slate-100 flex items-center justify-between">
                <span class="font-bold text-slate-800 text-[11px] uppercase tracking-wider">Legenda Kawasan Pusat</span>
                <button type="button" onclick="toggleLegendMobileZonasi(false)" aria-label="Tutup legenda" class="sm:hidden p-0.5 rounded text-slate-500 hover:bg-slate-100 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="space-y-1.5 text-slate-600 text-[11px]">
                <div class="flex items-center space-x-2">
                    <span class="w-4 flex items-center justify-center shrink-0">
                        <span class="w-4 h-3 rounded border border-dashed border-ampera-700 bg-ampera-700/20 inline-block"></span>
                    </span>
                    <span>Batas Kawasan (Poligon / Buffer)</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-4 flex items-center justify-center shrink-0">
                        <span class="w-4 h-4 rounded-full bg-ampera-800 text-white font-bold text-[9px] border border-white shadow-sm inline-flex items-center justify-center">1</span>
                    </span>
                    <span>Pin Pusat Kawasan</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-4 flex items-center justify-center shrink-0">
                        <span class="w-3 h-3 rounded-full bg-ampera-800 border border-white shadow-sm inline-block"></span>
                    </span>
                    <span>Titik Inti (Core Point &ge; MinPts)</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-4 flex items-center justify-center shrink-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-ampera-600/75 border border-white inline-block"></span>
                    </span>
                    <span>Titik Batas (Border Point)</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-4 flex items-center justify-center shrink-0">
                        <span class="w-2 h-2 rounded-full bg-slate-500/60 border border-white inline-block"></span>
                    </span>
                    <span>Usaha Mandiri (Pencilan / Noise)</span>
                </div>
                <div class="flex items-center space-x-2 pt-1 border-t border-slate-100 text-[10px] text-indigo-800 font-medium">
                    <span class="w-4 flex items-center justify-center shrink-0">
                        <span class="w-3 h-3 rounded-full bg-ampera-700 border-2 border-indigo-900 shadow-sm inline-block"></span>
                    </span>
                    <span>Titik Ganda (Gedung/Mall Bersama)</span>
                </div>
                <p class="text-[10px] text-slate-500 pt-1 border-t border-slate-100">Warna mengikuti masing-masing kawasan.</p>
            </div>
        </div>

    </div>

</div>

<!-- Modal Konfirmasi Kunci Konfigurasi Acuan Resmi (Khusus Akun Pimpinan) -->
@if(Auth::check() && Auth::user()->isPimpinan())
<div id="modal-kunci-konfigurasi" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full overflow-hidden transition-all transform">
        <div class="bg-amber-600 px-5 py-4 text-white flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold">Kunci Acuan Resmi Dinas</h3>
                    <p class="text-xs text-amber-100">Wewenang Eksklusif Pimpinan Dinas</p>
                </div>
            </div>
            <button id="btn-tutup-modal-kunci" type="button" class="text-white/80 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="form-kunci-konfigurasi" class="p-5 space-y-4 text-xs text-slate-700">
            <p class="leading-relaxed">
                Anda akan menetapkan hasil simulasi saat ini sebagai <strong>Standar Acuan Resmi Kawasan Pariwisata Kota Palembang</strong>. Seluruh laporan eksekutif dan peta publik akan merujuk pada parameter ini.
            </p>

            <div class="bg-amber-50/70 border border-amber-200 rounded-xl p-3 grid grid-cols-2 gap-2 text-[11px]">
                <div>
                    <span class="text-slate-500 block">Radius Epsilon (&epsilon;):</span>
                    <strong id="modal-val-eps" class="text-slate-900 font-mono text-xs">300 meter</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Kerapatan MinPts:</span>
                    <strong id="modal-val-minpts" class="text-slate-900 font-mono text-xs">4 titik</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Pusat Usaha Dihasilkan:</span>
                    <strong id="modal-val-sentra" class="text-slate-900 font-mono text-xs">- Pusat Usaha</strong>
                </div>
                <div>
                    <span class="text-slate-500 block">Skor Silhouette:</span>
                    <strong id="modal-val-silhouette" class="text-slate-900 font-mono text-xs">-</strong>
                </div>
            </div>

            <div>
                <label for="input-nama-konfigurasi" class="block font-bold text-slate-800 mb-1">Nama / Label Konfigurasi Resmi</label>
                <input type="text" id="input-nama-konfigurasi" required
                       value="Pusat Usaha Wisata Palembang {{ date('Y') }} (Standar Acuan Dinas)"
                       class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none">
            </div>

            <div class="pt-2 flex items-center justify-end space-x-2">
                <button type="button" id="btn-batal-kunci" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition">
                    Batal
                </button>
                <button type="submit" id="btn-submit-kunci" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold shadow-sm transition flex items-center space-x-1.5">
                    <svg id="icon-submit-kunci-spinner" class="animate-spin w-4 h-4 text-white hidden" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span id="text-submit-kunci">Konfirmasi & Kunci Resmi</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
    /**
     * Engine Visualisasi Geospasial Pusat Usaha Wisata Kota Palembang
     * Layout: Split View (Sidebar Direktori Kiri + Peta Bebas Teks Tumpuk Kanan)
     * Algoritma: DBSCAN (Density-Based Spatial Clustering of Applications with Noise)
     * Batas Pola Kawasan: Monotone Chain Convex Hull Polygons
     * Pola Pusat: Centroid Pin Elegan
     */

    // Palet warna resmi 10 sentra pariwisata
    const PALET_KLASTER = [
        '#8B1E2D', // Sentra 1: Ampera Crimson
        '#1E40AF', // Sentra 2: Royal Blue
        '#047857', // Sentra 3: Musi Emerald
        '#B45309', // Sentra 4: Sriwijaya Amber
        '#6D28D9', // Sentra 5: Regal Violet
        '#0E7490', // Sentra 6: Steel Cyan
        '#BE185D', // Sentra 7: Dark Pink
        '#4D7C0F', // Sentra 8: Lime Green
        '#C2410C', // Sentra 9: Orange Rust
        '#4338CA', // Sentra 10: Indigo
    ];
    const WARNA_NOISE = '#64748B';
    const PALEMBANG_CENTER = [-2.983596, 104.7541449];
    const PALEMBANG_ZOOM = 12;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Status State
    let map = null;
    let layerConvexHulls = null;
    let layerCenterPins = null;
    let layerCoreMarkers = null;
    let layerBorderMarkers = null;
    let layerNoiseMarkers = null;

    let dataHasilTerakhir = null;
    let poligonSentraMap = {}; // cluster_id => L.polygon
    let kepadatanLokasiCtrlZonasi = null;

    // Toggle legenda peta khusus layar HP
    function toggleLegendMobileZonasi(forceState) {
        const card = document.getElementById('widget-legenda-zonasi');
        if (!card) return;
        const shouldOpen = typeof forceState === 'boolean'
            ? forceState
            : card.classList.contains('hidden');
        if (shouldOpen) {
            card.classList.remove('hidden');
            card.classList.add('block');
        } else {
            card.classList.add('hidden');
            card.classList.remove('block');
        }
    }

    // Inisialisasi Peta Leaflet
    function inisialisasiPetaZonasi() {
        if (!window.L) {
            console.error('Leaflet belum dimuat.');
            return;
        }

        map = L.map('map-zonasi', {
            center: PALEMBANG_CENTER,
            zoom: PALEMBANG_ZOOM,
            zoomControl: false
        });

        L.control.zoom({ position: 'topright' }).addTo(map);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors | Dinas Pariwisata Kota Palembang'
        }).addTo(map);

        // Layer group terstruktur
        layerConvexHulls = L.layerGroup().addTo(map);
        layerCenterPins = L.layerGroup().addTo(map);
        layerNoiseMarkers = L.layerGroup().addTo(map);
        layerBorderMarkers = L.layerGroup().addTo(map);
        layerCoreMarkers = L.layerGroup().addTo(map);

        setTimeout(() => {
            map.invalidateSize();
        }, 150);

        // Langsung jalankan deteksi awal dengan acuan resmi
        jalankanSimulasiDbscan();
    }

    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        inisialisasiPetaZonasi();
    } else {
        window.addEventListener('DOMContentLoaded', inisialisasiPetaZonasi);
    }

    // Helper sinkronisasi input angka & slider pada sidebar zonasi
    function sinkronkanParamZonasi(inputId, sliderId, barId, barSuffix, nilai, sliderMin, sliderMax) {
        const inputEl = document.getElementById(inputId);
        const sliderEl = document.getElementById(sliderId);
        const barEl = document.getElementById(barId);
        if (inputEl) inputEl.value = nilai;
        if (sliderEl) sliderEl.value = Math.min(sliderMax, Math.max(sliderMin, nilai));
        if (barEl) barEl.textContent = `${nilai}${barSuffix}`;
    }

    function normalisasiParamZonasi(inputId, sliderId, barId, barSuffix, minVal, maxVal, sliderMin, sliderMax, fallback) {
        const inputEl = document.getElementById(inputId);
        let parsed = inputEl ? Math.round(Number(inputEl.value)) : NaN;
        if (!Number.isFinite(parsed) || (inputEl && inputEl.value.trim() === '')) {
            parsed = fallback;
        }
        const clamped = Math.min(maxVal, Math.max(minVal, parsed));
        sinkronkanParamZonasi(inputId, sliderId, barId, barSuffix, clamped, sliderMin, sliderMax);
        return clamped;
    }

    function ikatParamZonasi(inputId, sliderId, barId, barSuffix, minVal, maxVal, sliderMin, sliderMax, fallback) {
        const inputEl = document.getElementById(inputId);
        const sliderEl = document.getElementById(sliderId);
        const barEl = document.getElementById(barId);

        if (sliderEl && inputEl) {
            sliderEl.addEventListener('input', function () {
                const val = parseInt(this.value, 10);
                inputEl.value = val;
                if (barEl) barEl.textContent = `${val}${barSuffix}`;
            });
        }

        if (inputEl && sliderEl) {
            inputEl.addEventListener('input', function () {
                const parsed = Number(this.value);
                if (this.value.trim() !== '' && Number.isFinite(parsed)) {
                    const rounded = Math.round(parsed);
                    sliderEl.value = Math.min(sliderMax, Math.max(sliderMin, rounded));
                    if (barEl) barEl.textContent = `${rounded}${barSuffix}`;
                }
            });

            inputEl.addEventListener('blur', function () {
                normalisasiParamZonasi(inputId, sliderId, barId, barSuffix, minVal, maxVal, sliderMin, sliderMax, fallback);
            });

            inputEl.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    jalankanSimulasiDbscan();
                }
            });
        }
    }

    function getDefaultZonasi() {
        const el = document.getElementById('sidebar-zonasi');
        return {
            eps: parseInt(el?.dataset.defaultEps || '300', 10),
            minPts: parseInt(el?.dataset.defaultMinpts || '4', 10),
            cakupan: el?.dataset.defaultCakupan || 'buka'
        };
    }

    // Registrasi Event Handlers
    document.addEventListener('DOMContentLoaded', function () {
        const defaults = getDefaultZonasi();

        // 1. Epsilon (Ketik Angka & Slider Live Update)
        ikatParamZonasi('input-eps', 'slider-eps', 'bar-eps', 'm', 10, 10000, 100, 1000, defaults.eps);

        document.querySelectorAll('.btn-preset-eps').forEach(btn => {
            btn.addEventListener('click', function () {
                const val = parseInt(this.getAttribute('data-val'), 10);
                sinkronkanParamZonasi('input-eps', 'slider-eps', 'bar-eps', 'm', val, 100, 1000);
            });
        });

        // 2. MinPts (Ketik Angka & Slider Live Update)
        ikatParamZonasi('input-minpts', 'slider-minpts', 'bar-minpts', '', 2, 50, 2, 20, defaults.minPts);

        document.querySelectorAll('.btn-preset-minpts').forEach(btn => {
            btn.addEventListener('click', function () {
                const val = parseInt(this.getAttribute('data-val'), 10);
                sinkronkanParamZonasi('input-minpts', 'slider-minpts', 'bar-minpts', '', val, 2, 20);
            });
        });

        // 3. Tombol Eksekusi Simulasi
        const btnSimulasi = document.getElementById('btn-jalankan-simulasi');
        if (btnSimulasi) {
            btnSimulasi.addEventListener('click', jalankanSimulasiDbscan);
        }

        // 4. Tombol Reset Parameter
        const btnReset = document.getElementById('btn-reset-param');
        if (btnReset) {
            btnReset.addEventListener('click', function () {
                const currentDefaults = getDefaultZonasi();
                sinkronkanParamZonasi('input-eps', 'slider-eps', 'bar-eps', 'm', currentDefaults.eps, 100, 1000);
                sinkronkanParamZonasi('input-minpts', 'slider-minpts', 'bar-minpts', '', currentDefaults.minPts, 2, 20);

                document.getElementById('filter-kbli').value = '';
                document.getElementById('filter-kecamatan').value = '';

                const radResmi = document.querySelector(`input[name="cakupan_data"][value="${currentDefaults.cakupan}"]`);
                if (radResmi) radResmi.checked = true;

                jalankanSimulasiDbscan();
            });
        }

        // 5. Toggle Buka / Tutup Sidebar Kiri
        const sidebar = document.getElementById('sidebar-zonasi');
        const btnToggleSidebar = document.getElementById('btn-toggle-sidebar');
        const labelToggleSidebar = document.getElementById('label-toggle-sidebar');

        function setSidebarVisible(visible) {
            if (visible) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('flex');
                if (labelToggleSidebar) labelToggleSidebar.textContent = 'Tutup Panel';
            } else {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('flex', 'md:flex');
                if (labelToggleSidebar) labelToggleSidebar.textContent = 'Buka Panel';
            }
            setTimeout(() => {
                if (map) map.invalidateSize();
            }, 100);
        }

        // Status awal: tutup panel di layar ponsel agar peta langsung tampak
        if (window.innerWidth >= 768) {
            setSidebarVisible(true);
        } else {
            setSidebarVisible(false);
        }

        // Pemantau perubahan ukuran layar seketika (rotasi HP & resize responsif tanpa perlu refresh)
        let zonasiResizeTimer;
        let lastZonasiWidth = window.innerWidth;
        window.addEventListener('resize', function () {
            clearTimeout(zonasiResizeTimer);
            zonasiResizeTimer = setTimeout(() => {
                const newWidth = window.innerWidth;
                const crossedBreakpoint = (lastZonasiWidth < 768 && newWidth >= 768) || (lastZonasiWidth >= 768 && newWidth < 768);
                lastZonasiWidth = newWidth;

                if (crossedBreakpoint) {
                    setSidebarVisible(newWidth >= 768);
                }

                if (map) map.invalidateSize();
            }, 80);
        });

        if (btnToggleSidebar) {
            btnToggleSidebar.addEventListener('click', function () {
                const isHidden = sidebar.classList.contains('hidden');
                setSidebarVisible(isHidden);
            });
        }

        // 6. Tombol Pusatkan Peta
        const btnRecenter = document.getElementById('btn-recenter-map');
        if (btnRecenter) {
            btnRecenter.addEventListener('click', function () {
                if (map) {
                    map.flyTo(PALEMBANG_CENTER, PALEMBANG_ZOOM);
                }
            });
        }

        // 7. Modal Pimpinan
        inisialisasiModalPimpinan();

        // 8. Fitur Deteksi Kepadatan Lokasi Saat Ini (GPS & Pilih Peta)
        if (typeof window.createKepadatanLokasiController === 'function') {
            kepadatanLokasiCtrlZonasi = window.createKepadatanLokasiController({
                buttonId: 'btn-lokasi-saya',
                panelId: 'panel-kepadatan-lokasi',
                defaultRadius: 500,
                getMap: () => map,
                getAllMaps: () => [map],
                getPoints: () => (dataHasilTerakhir?.points || []),
                getClusters: () => (dataHasilTerakhir?.clusters || null),
                onSelectPoint: (_idUsaha, lat, lng) => {
                    if (map) map.flyTo([lat, lng], 17);
                }
            });
        }
    });

    /**
     * Memanggil Endpoint API /api/simulasi-dbscan
     */
    function jalankanSimulasiDbscan() {
        const btnSimulasi = document.getElementById('btn-jalankan-simulasi');
        const iconPlay = document.getElementById('icon-simulasi-play');
        const iconLoading = document.getElementById('icon-simulasi-loading');
        const textTombol = document.getElementById('text-tombol-simulasi');

        const defaults = getDefaultZonasi();
        const epsMeter = normalisasiParamZonasi('input-eps', 'slider-eps', 'bar-eps', 'm', 10, 10000, 100, 1000, defaults.eps);
        const minPts = normalisasiParamZonasi('input-minpts', 'slider-minpts', 'bar-minpts', '', 2, 50, 2, 20, defaults.minPts);
        const idKbli = document.getElementById('filter-kbli').value;
        const idKecamatan = document.getElementById('filter-kecamatan').value;
        const cakupanEl = document.querySelector('input[name="cakupan_data"]:checked');
        const cakupan = cakupanEl ? cakupanEl.value : 'buka';

        if (btnSimulasi) btnSimulasi.disabled = true;
        if (iconPlay) iconPlay.classList.add('hidden');
        if (iconLoading) iconLoading.classList.remove('hidden');
        if (textTombol) textTombol.textContent = 'Mengkalkulasi...';

        fetch("{{ route('api.simulasi') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                eps: epsMeter,
                min_pts: minPts,
                cakupan_data: cakupan,
                id_kbli: idKbli || null,
                id_kecamatan: idKecamatan || null
            })
        })
        .then(res => {
            if (!res.ok) throw new Error('Status respon ' + res.status);
            return res.json();
        })
        .then(res => {
            if (btnSimulasi) btnSimulasi.disabled = false;
            if (iconPlay) iconPlay.classList.remove('hidden');
            if (iconLoading) iconLoading.classList.add('hidden');
            if (textTombol) textTombol.textContent = 'Deteksi Pusat Usaha';

            if (!res.success) {
                bersihkanHasilKlaster(res.message);
                alert('Peringatan: ' + (res.message || 'Kalkulasi gagal.'));
                return;
            }

            dataHasilTerakhir = res;
            renderHasilKlaster(res);
        })
        .catch(err => {
            if (btnSimulasi) btnSimulasi.disabled = false;
            if (iconPlay) iconPlay.classList.remove('hidden');
            if (iconLoading) iconLoading.classList.add('hidden');
            if (textTombol) textTombol.textContent = 'Deteksi Pusat Usaha';
            console.error('Error DBSCAN:', err);
            alert('Gagal memproses kalkulasi spasial: ' + err.message);
        });
    }

    /**
     * Membersihkan peta, KPI, dan daftar sentra jika kombinasi filter menghasilkan dataset kosong
     */
    function bersihkanHasilKlaster(pesan) {
        dataHasilTerakhir = null;
        if (layerConvexHulls) layerConvexHulls.clearLayers();
        if (layerCenterPins) layerCenterPins.clearLayers();
        if (layerCoreMarkers) layerCoreMarkers.clearLayers();
        if (layerBorderMarkers) layerBorderMarkers.clearLayers();
        if (layerNoiseMarkers) layerNoiseMarkers.clearLayers();
        poligonSentraMap = {};

        const setTxt = (id, txt) => {
            const el = document.getElementById(id);
            if (el) el.textContent = txt;
        };
        setTxt('kpi-total-sentra', '0');
        setTxt('kpi-total-clustered', '0 (0%)');
        setTxt('kpi-total-noise', '0 (0%)');
        setTxt('kpi-execution-time', '0 ms');
        setTxt('badge-total-sentra-list', '0 Kawasan');
        setTxt('teks-status-acuan', '0 Pusat Usaha Terdeteksi (Dataset Kosong)');
        setTxt('kpi-silhouette-val', '-');

        const lblSilEl = document.getElementById('kpi-silhouette-label');
        if (lblSilEl) {
            lblSilEl.className = 'block text-[10px] font-semibold text-slate-500 truncate';
            lblSilEl.textContent = pesan || 'Tidak ada data pada kombinasi filter ini';
        }

        const kontainer = document.getElementById('daftar-sentra-list');
        if (kontainer) {
            kontainer.innerHTML = '<div class="text-xs text-slate-500 italic py-3 text-center">Tidak ada data tempat usaha pada kombinasi filter sektor dan kecamatan ini.</div>';
        }

        if (kepadatanLokasiCtrlZonasi) {
            kepadatanLokasiCtrlZonasi.refresh();
        }
    }

    /**
     * Merender poligon Convex Hull, center pin kompak, marker titik,
     * serta memperbarui daftar ranking direktori pusat di sidebar kiri.
     */
    function renderHasilKlaster(res) {
        layerConvexHulls.clearLayers();
        layerCenterPins.clearLayers();
        layerCoreMarkers.clearLayers();
        layerBorderMarkers.clearLayers();
        layerNoiseMarkers.clearLayers();
        poligonSentraMap = {};

        const totalClusters = res.total_clusters;
        const totalPoints = res.total_points;
        const totalNoise = res.total_noise;
        const totalClustered = totalPoints - totalNoise;
        const pctClustered = totalPoints > 0 ? ((totalClustered / totalPoints) * 100).toFixed(1) : '0';
        const pctNoise = totalPoints > 0 ? ((totalNoise / totalPoints) * 100).toFixed(1) : '0';

        // Update KPI Sidebar
        document.getElementById('kpi-total-sentra').textContent = totalClusters;
        document.getElementById('kpi-total-clustered').textContent = `${totalClustered.toLocaleString('id-ID')} (${pctClustered}%)`;
        document.getElementById('kpi-total-noise').textContent = `${totalNoise.toLocaleString('id-ID')} (${pctNoise}%)`;
        document.getElementById('kpi-execution-time').textContent = `${res.execution_time_ms} ms`;
        document.getElementById('badge-total-sentra-list').textContent = `${totalClusters} Kawasan`;

        // Update Status Sub-navbar
        const barStatusText = document.getElementById('teks-status-acuan');
        if (barStatusText) {
            barStatusText.textContent = `${totalClusters} Pusat Usaha Terdeteksi (${totalClustered} Berkelompok)`;
        }

        // Update Silhouette Score
        const valSilEl = document.getElementById('kpi-silhouette-val');
        const lblSilEl = document.getElementById('kpi-silhouette-label');
        if (res.silhouette_score !== null && res.silhouette_score !== undefined) {
            const sVal = parseFloat(res.silhouette_score);
            valSilEl.textContent = sVal.toFixed(4);

            if (sVal >= 0.50) {
                lblSilEl.className = 'block text-[10px] font-bold text-emerald-700 truncate';
                lblSilEl.textContent = res.silhouette_label || 'Struktur Sangat Kuat';
            } else if (sVal >= 0.25) {
                lblSilEl.className = 'block text-[10px] font-bold text-amber-700 truncate';
                lblSilEl.textContent = res.silhouette_label || 'Struktur Sedang';
            } else {
                lblSilEl.className = 'block text-[10px] font-bold text-slate-600 truncate';
                lblSilEl.textContent = res.silhouette_label || 'Kawasan Cenderung Rapat / Menyambung';
            }
        } else {
            valSilEl.textContent = 'N/A';
            lblSilEl.className = 'block text-[10px] font-semibold text-slate-500 truncate';
            lblSilEl.textContent = 'Minimal 2 pusat usaha untuk evaluasi';
        }

        // Render Poligon & Pola Pusat (Center Pin)
        const clusters = res.clusters || {};
        const clusterIds = Object.keys(clusters).map(Number).sort((a, b) => a - b);

        clusterIds.forEach(cId => {
            const cData = clusters[cId];
            const warnaIdx = (cId - 1) % PALET_KLASTER.length;
            const warnaKlaster = PALET_KLASTER[warnaIdx];
            const namaSentra = cData.nama_sentra || `${cData.sektor_dominan} (${cData.kecamatan_dominan || 'Palembang'})`;

            const ringkasanSektor = Object.entries(cData.sektor_ringkasan || {})
                .map(([sektor, jml]) => `<li class="flex justify-between py-0.5"><span class="truncate pr-2">${escapeHtml(sektor)}</span><strong class="font-mono text-slate-800">${Number(jml) || 0}</strong></li>`)
                .join('');

            const popupKawasan = `
                <div class="p-3 text-xs max-w-xs font-sans">
                    <div class="flex items-center space-x-2 mb-2 pb-1.5 border-b border-slate-100">
                        <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background-color: ${warnaKlaster}"></span>
                        <h4 class="font-bold text-sm text-slate-900 leading-snug">Pusat Usaha #${cId}: ${escapeHtml(namaSentra)}</h4>
                    </div>
                    <div class="space-y-1 mb-2.5">
                        <p class="text-slate-600"><span class="font-semibold text-slate-700">Wilayah:</span> Kecamatan ${escapeHtml(cData.kecamatan_dominan || '-')}</p>
                        <p class="text-slate-600"><span class="font-semibold text-slate-700">Sektor Dominan:</span> ${escapeHtml(cData.sektor_dominan)}</p>
                        <p class="text-slate-600"><span class="font-semibold text-slate-700">Total Anggota:</span> <strong class="font-mono text-slate-900">${Number(cData.total_titik) || 0}</strong> usaha (${Number(cData.total_core) || 0} Core, ${Number(cData.total_border) || 0} Border)</p>
                    </div>
                    <div class="bg-slate-50 p-2 rounded-lg border border-slate-200/80">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Komposisi Sektor Teratas:</span>
                        <ul class="text-[11px] text-slate-600 divide-y divide-slate-100">
                            ${ringkasanSektor}
                        </ul>
                    </div>
                </div>
            `;

            // 1. Batas Kawasan Sentra: Poligon Convex Hull (jika >= 3 titik) ATAU Lingkaran Zona Buffer (jika titik kolinear / sedikit)
            if (cData.convex_hull && cData.convex_hull.length >= 3) {
                const polygon = L.polygon(cData.convex_hull, {
                    color: warnaKlaster,
                    weight: 2.5,
                    opacity: 0.9,
                    fillColor: warnaKlaster,
                    fillOpacity: 0.20,
                    dashArray: '4, 4'
                }).addTo(layerConvexHulls);

                polygon.on('mouseover', function () {
                    this.setStyle({ fillOpacity: 0.38, weight: 3.5 });
                });
                polygon.on('mouseout', function () {
                    this.setStyle({ fillOpacity: 0.20, weight: 2.5 });
                });
                polygon.bindPopup(popupKawasan);
                poligonSentraMap[cId] = polygon;
            } else if (cData.center && cData.center.latitude && cData.center.longitude) {
                // Buffer lingkaran jika titik sentra segaris lurus / koordinat bertumpuk (< 3 simpul)
                const epsM = res.parameter_eps_meter || 300;
                const bufferRadius = Math.max(90, Math.min(250, epsM * 0.5));

                const circleZone = L.circle([cData.center.latitude, cData.center.longitude], {
                    radius: bufferRadius,
                    color: warnaKlaster,
                    weight: 2.5,
                    opacity: 0.85,
                    fillColor: warnaKlaster,
                    fillOpacity: 0.20,
                    dashArray: '4, 4'
                }).addTo(layerConvexHulls);

                circleZone.on('mouseover', function () {
                    this.setStyle({ fillOpacity: 0.38, weight: 3.5 });
                });
                circleZone.on('mouseout', function () {
                    this.setStyle({ fillOpacity: 0.20, weight: 2.5 });
                });
                circleZone.bindPopup(popupKawasan);
                poligonSentraMap[cId] = circleZone;
            }

            // 2. Pola Titik Pusat Kawasan (Pin Kompak Berdiameter 26px)
            if (cData.center && cData.center.latitude && cData.center.longitude) {
                const pinIcon = L.divIcon({
                    className: 'sentra-center-pin-marker',
                    html: `
                        <div class="sentra-center-pin" style="background-color: ${warnaKlaster};" title="Pusat Usaha #${cId}: ${escapeHtml(namaSentra)} (${Number(cData.total_titik) || 0} usaha)">
                            <span>${cId}</span>
                        </div>
                    `,
                    iconSize: [26, 26],
                    iconAnchor: [13, 13]
                });

                const pinMarker = L.marker([cData.center.latitude, cData.center.longitude], { icon: pinIcon }).addTo(layerCenterPins);
                
                // Tooltip informatif saat pin di-hover
                pinMarker.bindTooltip(`<strong>Pusat Usaha #${cId}</strong>: ${escapeHtml(namaSentra)} (${Number(cData.total_titik) || 0} usaha)`, {
                    direction: 'top',
                    offset: [0, -10]
                });

                pinMarker.on('click', () => fokusKeSentra(cId));
            }
        });

        // 3. Render Titik Usaha (Termasuk Deteksi Multi-Usaha Bertumpuk di Koordinat Sama)
        const points = res.points || [];

        // Peta kelompok titik yang memiliki koordinat identik / sangat berdekatan (~1 meter)
        const coordMap = {};
        points.forEach(p => {
            const key = `${parseFloat(p.latitude).toFixed(5)},${parseFloat(p.longitude).toFixed(5)}`;
            if (!coordMap[key]) coordMap[key] = [];
            coordMap[key].push(p);
        });

        points.forEach(p => {
            const isCluster = p.cluster_id > 0;
            const cId = p.cluster_id;
            const warnaKlaster = isCluster ? PALET_KLASTER[(cId - 1) % PALET_KLASTER.length] : WARNA_NOISE;
            const tipeTitik = p.tipe_titik || (isCluster ? 'core' : 'noise');

            const coordKey = `${parseFloat(p.latitude).toFixed(5)},${parseFloat(p.longitude).toFixed(5)}`;
            const coLocated = coordMap[coordKey] || [p];
            const isMultiUsaha = coLocated.length > 1;

            let marker;
            if (tipeTitik === 'core') {
                marker = L.circleMarker([p.latitude, p.longitude], {
                    radius: isMultiUsaha ? 7 : 5.5,
                    fillColor: warnaKlaster,
                    color: isMultiUsaha ? '#312E81' : '#FFFFFF',
                    weight: isMultiUsaha ? 2.5 : 2,
                    opacity: 1,
                    fillOpacity: 0.95
                }).addTo(layerCoreMarkers);
            } else if (tipeTitik === 'border') {
                marker = L.circleMarker([p.latitude, p.longitude], {
                    radius: isMultiUsaha ? 6 : 4.5,
                    fillColor: warnaKlaster,
                    color: isMultiUsaha ? '#312E81' : '#FFFFFF',
                    weight: isMultiUsaha ? 2 : 1.5,
                    opacity: 0.9,
                    fillOpacity: 0.75
                }).addTo(layerBorderMarkers);
            } else {
                marker = L.circleMarker([p.latitude, p.longitude], {
                    radius: isMultiUsaha ? 4.5 : 3.5,
                    fillColor: WARNA_NOISE,
                    color: isMultiUsaha ? '#1E293B' : '#FFFFFF',
                    weight: 1,
                    opacity: 0.8,
                    fillOpacity: 0.45
                }).addTo(layerNoiseMarkers);
            }

            const badgeTipe = tipeTitik === 'core' 
                ? '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Titik Inti (Core)</span>'
                : (tipeTitik === 'border'
                    ? '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Titik Batas (Border)</span>'
                    : '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-200 text-slate-700">Pencilan (Noise)</span>');

            const badgeSentra = isCluster
                ? `<span class="px-2 py-0.5 rounded text-[10px] font-bold text-white" style="background-color: ${warnaKlaster}">Pusat Usaha #${cId}</span>`
                : '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-700 text-white">Usaha Mandiri</span>';

            const statusOperasionalBadge = (p.status_operasional === 'Buka' || !p.status_operasional)
                ? '<span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Aktif Buka</span>'
                : (p.status_operasional === 'Tutup Sementara'
                    ? '<span class="text-[10px] font-semibold text-amber-800 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">Tutup Sementara</span>'
                    : `<span class="text-[10px] font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">${escapeHtml(p.status_operasional)}</span>`);

            // Banner multi-usaha jika ada lebih dari 1 usaha di koordinat yang sama
            const multiUsahaBanner = isMultiUsaha
                ? `<div class="mb-2 p-1.5 bg-indigo-50 border border-indigo-200 rounded-lg flex items-center justify-between text-[11px] font-semibold text-indigo-950">
                       <div class="flex items-center space-x-1.5">
                           <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                           <span>Titik Bersama / Gedung yang Sama</span>
                       </div>
                       <strong class="font-mono text-indigo-800 bg-indigo-100 px-1.5 py-0.5 rounded">${coLocated.length} Usaha</strong>
                   </div>`
                : '';

            // Daftar seluruh tempat usaha di lokasi yang sama
            const daftarUsahaLain = isMultiUsaha
                ? `<div class="mt-2.5 pt-2 border-t border-slate-100">
                       <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Seluruh Usaha di Lokasi Ini (${coLocated.length}):</span>
                       <ul class="text-[11px] text-slate-700 divide-y divide-slate-100 max-h-32 overflow-y-auto custom-scrollbar">
                           ${coLocated.map((u, idx) => `
                               <li class="py-1 flex items-start justify-between gap-1.5 ${u.id_usaha === p.id_usaha ? 'font-bold text-ampera-900 bg-slate-50 px-1 rounded' : 'text-slate-600'}">
                                   <div class="min-w-0">
                                       <div class="truncate">${idx + 1}. ${escapeHtml(u.nama_usaha)}</div>
                                       <div class="text-[10px] text-slate-500 truncate">${escapeHtml(u.judul_kbli || '-')}</div>
                                   </div>
                                   <span class="text-[9px] shrink-0 font-normal px-1 py-0.5 rounded ${u.status_operasional === 'Buka' || !u.status_operasional ? 'text-emerald-700 bg-emerald-50' : (u.status_operasional === 'Tutup Sementara' ? 'text-amber-800 bg-amber-50' : 'text-rose-700 bg-rose-50')}">${escapeHtml(u.status_operasional || 'Buka')}</span>
                               </li>
                           `).join('')}
                       </ul>
                   </div>`
                : '';

            const popupContent = `
                <div class="p-3 text-xs max-w-xs font-sans">
                    ${multiUsahaBanner}
                    <div class="flex items-center justify-between gap-1 mb-2">
                        <div class="flex items-center space-x-1.5">
                            ${badgeSentra}
                            ${badgeTipe}
                        </div>
                        ${statusOperasionalBadge}
                    </div>
                    <h3 class="font-bold text-sm text-slate-900 mb-1 leading-snug">${escapeHtml(p.nama_usaha)}</h3>
                    <div class="space-y-1 text-slate-600 mb-2 border-t border-slate-100 pt-1.5">
                        <p><span class="font-semibold text-slate-700">Kategori:</span> ${escapeHtml(p.judul_kbli || '-')}</p>
                        <p><span class="font-semibold text-slate-700">Kecamatan:</span> ${escapeHtml(p.nama_kecamatan || '-')}</p>
                        <p class="text-[11px] text-slate-500"><span class="font-semibold text-slate-700">Alamat:</span> ${escapeHtml(p.alamat || '-')}</p>
                    </div>
                    <div class="bg-slate-50 p-1.5 rounded text-[10px] text-slate-500 font-mono flex items-center justify-between">
                        <span>Lat: ${p.latitude}</span>
                        <span>Lon: ${p.longitude}</span>
                    </div>
                    ${daftarUsahaLain}
                </div>
            `;
            marker.bindPopup(popupContent);
        });

        // 4. Render Daftar Ranking Sentra di Sidebar Kiri
        renderDaftarSentraSidebar(clusters, totalPoints);

        if (kepadatanLokasiCtrlZonasi) {
            kepadatanLokasiCtrlZonasi.refresh();
        }
    }

    /**
     * Merender daftar ranking sentra pariwisata di sidebar kiri
     */
    function renderDaftarSentraSidebar(clusters, totalPoints) {
        const kontainer = document.getElementById('daftar-sentra-list');
        if (!kontainer) return;
        kontainer.innerHTML = '';

        const clusterIds = Object.keys(clusters).map(Number).sort((a, b) => a - b);

        if (clusterIds.length === 0) {
            kontainer.innerHTML = '<div class="text-xs text-slate-500 italic py-3 text-center">Tidak ada pusat usaha yang memenuhi kerapatan pada parameter ini.</div>';
            return;
        }

        clusterIds.forEach(cId => {
            const cData = clusters[cId];
            const warnaIdx = (cId - 1) % PALET_KLASTER.length;
            const warna = PALET_KLASTER[warnaIdx];
            const porsiKota = totalPoints > 0 ? ((cData.total_titik / totalPoints) * 100).toFixed(1) : '0';
            const namaSentra = cData.nama_sentra || `${cData.sektor_dominan} (${cData.kecamatan_dominan || 'Palembang'})`;

            const item = document.createElement('div');
            item.className = 'item-sentra p-2.5 rounded-xl border border-slate-200/80 hover:border-slate-300 hover:bg-slate-50/80 transition duration-150 cursor-pointer flex items-center justify-between group';
            item.dataset.clusterId = cId;
            item.onclick = () => fokusKeSentra(cId);

            item.innerHTML = `
                <div class="flex items-center space-x-2.5 min-w-0">
                    <span class="w-6 h-6 rounded-full text-white font-bold text-[10px] flex items-center justify-center shrink-0 shadow-sm" style="background-color: ${warna}">
                        ${cId}
                    </span>
                    <div class="min-w-0">
                        <h4 class="text-xs font-bold text-slate-800 truncate leading-snug group-hover:text-ampera-800 transition" title="${escapeHtml(namaSentra)}">
                            ${escapeHtml(namaSentra)}
                        </h4>
                        <div class="flex items-center space-x-2 text-[10px] text-slate-500 font-mono">
                            <span class="text-slate-600 font-medium">${escapeHtml(cData.kecamatan_dominan || 'Kota Palembang')}</span>
                            <span>•</span>
                            <span class="text-emerald-700">${cData.total_core} Core</span>
                            <span>•</span>
                            <span class="text-amber-700">${cData.total_border} Border</span>
                        </div>
                    </div>
                </div>
                <div class="text-right shrink-0 pl-2">
                    <span class="font-mono text-xs font-bold text-slate-800">${cData.total_titik} <span class="text-[10px] font-normal text-slate-500">usaha</span></span>
                    <span class="block text-[10px] text-slate-500 font-mono">${porsiKota}% kota</span>
                </div>
            `;

            kontainer.appendChild(item);
        });
    }

    /**
     * Memfokuskan peta ke poligon sentra tertentu secara halus
     */
    function fokusKeSentra(clusterId) {
        if (!map) return;

        // Di layar ponsel, tutup panel otomatis saat sentra dipilih agar peta langsung terlihat
        if (window.innerWidth < 768) {
            const sbEl = document.getElementById('sidebar-zonasi');
            const lblEl = document.getElementById('label-toggle-sidebar');
            if (sbEl) {
                sbEl.classList.add('hidden');
                sbEl.classList.remove('flex', 'md:flex');
            }
            if (lblEl) {
                lblEl.textContent = 'Buka Panel';
            }
            setTimeout(() => {
                if (map) map.invalidateSize();
            }, 100);
        }

        // Highlight baris di sidebar
        document.querySelectorAll('.item-sentra').forEach(el => {
            if (el.dataset.clusterId == clusterId) {
                el.classList.add('border-ampera-600', 'bg-ampera-50/50');
            } else {
                el.classList.remove('border-ampera-600', 'bg-ampera-50/50');
            }
        });

        const polygon = poligonSentraMap[clusterId];
        if (polygon) {
            map.fitBounds(polygon.getBounds(), {
                padding: [50, 50],
                maxZoom: 16,
                animate: true,
                duration: 0.8
            });
            setTimeout(() => {
                polygon.openPopup();
            }, 400);
        } else if (dataHasilTerakhir && dataHasilTerakhir.clusters[clusterId]) {
            const center = dataHasilTerakhir.clusters[clusterId].center;
            if (center && center.latitude && center.longitude) {
                map.setView([center.latitude, center.longitude], 15, { animate: true });
            }
        }
    }

    /**
     * Logika Modal Pimpinan
     */
    function inisialisasiModalPimpinan() {
        const btnBuka = document.getElementById('btn-buka-modal-kunci');
        const modal = document.getElementById('modal-kunci-konfigurasi');
        const btnTutup = document.getElementById('btn-tutup-modal-kunci');
        const btnBatal = document.getElementById('btn-batal-kunci');
        const formKunci = document.getElementById('form-kunci-konfigurasi');

        if (!btnBuka || !modal) return;

        function bukaModal() {
            if (!dataHasilTerakhir) {
                alert('Silakan jalankan deteksi pusat usaha terlebih dahulu.');
                return;
            }

            document.getElementById('modal-val-eps').textContent = `${dataHasilTerakhir.parameter_eps_meter} meter`;
            document.getElementById('modal-val-minpts').textContent = `${dataHasilTerakhir.parameter_minpts} usaha`;
            document.getElementById('modal-val-sentra').textContent = `${dataHasilTerakhir.total_clusters} Pusat Usaha`;
            document.getElementById('modal-val-silhouette').textContent = dataHasilTerakhir.silhouette_score !== null 
                ? `${dataHasilTerakhir.silhouette_score} (${dataHasilTerakhir.silhouette_label})` 
                : 'N/A';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        btnBuka.addEventListener('click', bukaModal);
        if (btnTutup) btnTutup.addEventListener('click', tutupModal);
        if (btnBatal) btnBatal.addEventListener('click', tutupModal);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) tutupModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                tutupModal();
            }
        });

        if (formKunci) {
            formKunci.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!dataHasilTerakhir) return;

                const namaKonfig = document.getElementById('input-nama-konfigurasi').value;
                const btnSubmit = document.getElementById('btn-submit-kunci');
                const spinner = document.getElementById('icon-submit-kunci-spinner');
                const teksSubmit = document.getElementById('text-submit-kunci');

                btnSubmit.disabled = true;
                if (spinner) spinner.classList.remove('hidden');
                if (teksSubmit) teksSubmit.textContent = 'Menyimpan...';

                const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

                fetch("{{ route('admin.kunci-konfigurasi') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        parameter_eps: dataHasilTerakhir.parameter_eps_meter,
                        parameter_minpts: dataHasilTerakhir.parameter_minpts,
                        cakupan_data: dataHasilTerakhir.cakupan_data || 'buka_saja',
                        nama_konfigurasi: namaKonfig
                    })
                })
                .then(async res => {
                    const data = await res.json().catch(() => null);
                    if (!res.ok || !data) {
                        throw new Error((data && data.message) ? data.message : ('Status respon ' + res.status));
                    }
                    return data;
                })
                .then(res => {
                    btnSubmit.disabled = false;
                    if (spinner) spinner.classList.add('hidden');
                    if (teksSubmit) teksSubmit.textContent = 'Konfirmasi & Kunci Resmi';

                    if (res.success) {
                        tutupModal();
                        alert('Berhasil: ' + res.message);
                        window.location.reload();
                    } else {
                        alert('Gagal: ' + (res.message || 'Terjadi kesalahan sistem.'));
                    }
                })
                .catch(err => {
                    btnSubmit.disabled = false;
                    if (spinner) spinner.classList.add('hidden');
                    if (teksSubmit) teksSubmit.textContent = 'Konfirmasi & Kunci Resmi';
                    console.error('Error saat mengunci:', err);
                    alert('Gagal menghubungi server: ' + err.message);
                });
            });
        }
    }
</script>
@endsection
