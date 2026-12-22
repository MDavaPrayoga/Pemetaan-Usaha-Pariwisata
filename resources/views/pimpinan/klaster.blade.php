@extends('layouts.pimpinan')

@section('title', 'Penetapan Sentra | Dinas Pariwisata Kota Palembang')
@section('topbar-title', 'Penetapan Sentra')

@section('styles')
<style>
    #map-klaster-pimpinan {
        height: 360px;
        width: 100%;
        border-radius: 0.75rem;
        background-color: #f8fafc;
        z-index: 10;
    }
    @media (min-width: 640px) {
        #map-klaster-pimpinan {
            height: 580px;
        }
    }

    .sentra-pimpinan-pin {
        width: 26px;
        height: 26px;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.35), 0 0 0 2px #ffffff;
        cursor: pointer;
        transition: transform 0.15s ease;
    }
    .sentra-pimpinan-pin:hover {
        transform: scale(1.2);
    }

    .leaflet-popup-content-wrapper {
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);
        padding: 0;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    .leaflet-popup-content {
        margin: 0;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
</style>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Header Toolbar Halaman (Selaras Admin) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200 no-print">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Penetapan Sentra</h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200 uppercase tracking-wider">Akses Pimpinan Dinas</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Simulasi parameter radius jangkauan spasial, evaluasi mutu sebaran, dan pengesahan sentra resmi Kota Palembang
            </p>
        </div>

        <!-- Banner Status Terkunci Aktif -->
        <div id="banner-status-aktif" class="p-3 rounded-xl bg-white border border-slate-200 shadow-xs text-xs flex items-center space-x-3 self-start sm:self-auto">
            <div id="icon-status-aktif" class="w-8 h-8 rounded-lg {{ $konfigurasiAktif ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Sentra Resmi Aktif:</span>
                @if($konfigurasiAktif)
                    <strong class="text-slate-900 font-bold block" id="text-nama-konfig-aktif">{{ $konfigurasiAktif->nama_konfigurasi }}</strong>
                    <span class="text-[11px] text-emerald-700 font-mono" id="text-param-konfig-aktif">
                        &epsilon;: {{ (int)$konfigurasiAktif->parameter_eps }}m &bull; MinPts: {{ $konfigurasiAktif->parameter_minpts }} &bull; {{ $konfigurasiAktif->total_cluster }} Sentra
                    </span>
                @else
                    <strong class="text-amber-800 font-bold block" id="text-nama-konfig-aktif">Belum ada sentra disahkan</strong>
                    <span class="text-[11px] text-slate-500" id="text-param-konfig-aktif">Tentukan parameter dan tekan sahkan</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Alert Notifikasi Flash JS -->
    <div id="alert-sukses-kunci" class="hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs items-center justify-between shadow-xs">
        <div class="flex items-center space-x-2.5">
            <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <strong class="block text-emerald-900" id="pesan-sukses-kunci">Sentra resmi dinas berhasil disahkan dan dikunci.</strong>
                <span class="text-[11px] text-emerald-700">Perubahan telah aktif dan langsung diterapkan di portal publik.</span>
            </div>
        </div>
        <button type="button" onclick="const a = document.getElementById('alert-sukses-kunci'); a.classList.add('hidden'); a.classList.remove('flex');" class="text-emerald-500 hover:text-emerald-800 text-base font-bold cursor-pointer">&times;</button>
    </div>

    <!-- 1. Panel Rekomendasi Ketentuan & Kendali Penetapan Sentra (Mode Tab Terpisah) -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs space-y-4">
        
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 pb-3.5 border-b border-slate-100">
            <!-- Pemilih Mode Tab: Rekomendasi vs Manual -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200 self-start" role="tablist">
                    <button type="button"
                            id="tab-btn-rekomendasi"
                            onclick="pilihModePanel('rekomendasi')"
                            role="tab"
                            aria-selected="true"
                            class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-white text-ampera-900 shadow-xs transition cursor-pointer">
                        Rekomendasi Ketentuan
                    </button>
                    <button type="button"
                            id="tab-btn-manual"
                            onclick="pilihModePanel('manual')"
                            role="tab"
                            aria-selected="false"
                            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition cursor-pointer">
                        Pengaturan Manual
                    </button>
                </div>
                <span id="subtitle-mode-panel" class="text-[11px] text-slate-500">
                    Pilih salah satu ketentuan acuan siap pakai untuk ditampilkan di peta
                </span>
            </div>
            
            <!-- Tombol Aksi -->
            <div class="flex items-center space-x-2 shrink-0">
                <!-- Indikator Loading Global Saat Kalkulasi Berjalan -->
                <div id="status-loading-analisis" class="hidden items-center space-x-1.5 px-3 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-semibold">
                    <svg class="w-3.5 h-3.5 animate-spin text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Menghitung sentra...</span>
                </div>
                <button type="button" 
                        id="btn-jalankan-analisis"
                        onclick="jalankanAnalisisPimpinan()"
                        class="hidden items-center space-x-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 shadow-xs transition duration-150 cursor-pointer">
                    <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span id="text-tombol-analisis">Jalankan Analisis Spasial</span>
                </button>
            </div>
        </div>

        <!-- TAB 1: REKOMENDASI KETENTUAN SIAP PAKAI (Default Terbuka, Hitung Langsung dari DB) -->
        <div id="panel-tab-rekomendasi" class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
            @foreach($paketRekomendasi as $paket)
                <button type="button"
                        id="preset-card-{{ $paket['key'] }}"
                        data-eps="{{ $paket['eps'] }}"
                        data-minpts="{{ $paket['min_pts'] }}"
                        data-cakupan="{{ $paket['cakupan'] }}"
                        onclick="terapkanRekomendasiDariKartu(this)"
                        class="text-left p-4 rounded-xl border border-slate-200 hover:border-ampera-800 bg-slate-50/70 hover:bg-white transition duration-150 space-y-2 cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $paket['lencana_class'] }}">
                            {{ $paket['lencana'] }}
                        </span>
                        <span id="badge-aktif-{{ $paket['key'] }}" class="hidden px-2 py-0.5 rounded text-[10px] font-bold bg-ampera-50 text-ampera-800 border border-ampera-200">
                            Ditampilkan
                        </span>
                    </div>
                    <div>
                        <strong class="text-sm font-bold text-slate-900 block">{{ $paket['judul'] }}</strong>
                        <span class="text-xs font-mono font-bold {{ $paket['mutu_class'] }} block mt-0.5">
                            {{ $paket['total_clusters'] }} Sentra &bull; {{ $paket['mutu_label'] }} ({{ $paket['silhouette_text'] }})
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-snug">
                        {{ $paket['deskripsi'] }}
                    </p>
                </button>
            @endforeach
        </div>

        <!-- TAB 2: PENGATURAN MANUAL PARAMETER DBSCAN (Tersembunyi Default) -->
        <div id="panel-tab-manual" class="hidden grid-cols-1 md:grid-cols-3 gap-4">
            
            <!-- Parameter 1: Epsilon (Radius Jarak) -->
            @php
                $epsAwal = (int)($konfigurasiAktif->parameter_eps ?? 300);
                $epsSliderAwal = max(100, min(1000, $epsAwal));
            @endphp
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <div class="flex items-center justify-between gap-2 text-xs">
                    <label for="input-eps-pimpinan" class="font-bold text-slate-800">
                        Batas Jarak Antar-Usaha (&epsilon;):
                    </label>
                    <div class="flex items-center space-x-1.5 shrink-0">
                        <input type="number"
                               id="input-eps-pimpinan"
                               min="10"
                               max="10000"
                               step="1"
                               value="{{ $epsAwal }}"
                               title="Ketik jarak 10–10000 meter"
                               class="w-20 px-2 py-1 text-right font-mono font-bold text-ampera-800 text-xs bg-white border border-slate-300 rounded-lg outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                        <span class="font-semibold text-slate-600 text-[11px]">meter</span>
                    </div>
                </div>
                <p class="text-[10.5px] text-slate-500 leading-snug">
                    Geser pengatur atau ketik langsung jarak maksimal antar-usaha (10–10.000 m).
                </p>
                <input type="range" 
                       id="slider-eps-pimpinan" 
                       min="100" 
                       max="1000" 
                       step="25" 
                       value="{{ $epsSliderAwal }}"
                       class="w-full accent-ampera-800 cursor-pointer">
                <div class="flex items-center justify-between text-[10px] text-slate-500">
                    <span>100m (Sangat Rapat)</span>
                    <span>1000m (Sangat Luas)</span>
                </div>
                <!-- Preset Cepat -->
                <div class="flex flex-wrap items-center gap-1 pt-1">
                    <span class="text-[10px] text-slate-500 mr-0.5">Cepat:</span>
                    <button type="button" onclick="setEpsPreset(150)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700 cursor-pointer">150m</button>
                    <button type="button" onclick="setEpsPreset(250)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700 cursor-pointer">250m</button>
                    <button type="button" onclick="setEpsPreset(300)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700 cursor-pointer">300m</button>
                    <button type="button" onclick="setEpsPreset(500)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700 cursor-pointer">500m</button>
                </div>
            </div>

            <!-- Parameter 2: MinPts (Kepadatan Minimum) -->
            @php
                $minPtsAwal = (int)($konfigurasiAktif->parameter_minpts ?? 4);
                $minPtsSliderAwal = max(2, min(10, $minPtsAwal));
            @endphp
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <div class="flex items-center justify-between gap-2 text-xs">
                    <label for="input-minpts-pimpinan" class="font-bold text-slate-800">
                        Minimal Usaha per Sentra (MinPts):
                    </label>
                    <div class="flex items-center space-x-1.5 shrink-0">
                        <input type="number"
                               id="input-minpts-pimpinan"
                               min="2"
                               max="50"
                               step="1"
                               value="{{ $minPtsAwal }}"
                               title="Ketik jumlah minimal 2–50 usaha"
                               class="w-16 px-2 py-1 text-right font-mono font-bold text-ampera-800 text-xs bg-white border border-slate-300 rounded-lg outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                        <span class="font-semibold text-slate-600 text-[11px]">usaha</span>
                    </div>
                </div>
                <p class="text-[10.5px] text-slate-500 leading-snug">
                    Geser pengatur atau ketik langsung jumlah minimal usaha pembentuk sentra (2–50 usaha).
                </p>
                <input type="range" 
                       id="slider-minpts-pimpinan" 
                       min="2" 
                       max="10" 
                       step="1" 
                       value="{{ $minPtsSliderAwal }}"
                       class="w-full accent-ampera-800 cursor-pointer">
                <div class="flex items-center justify-between text-[10px] text-slate-500">
                    <span>2 (Kelompok Kecil)</span>
                    <span>10 (Kelompok Padat)</span>
                </div>
                <!-- Preset Cepat -->
                <div class="flex flex-wrap items-center gap-1 pt-1">
                    <span class="text-[10px] text-slate-500 mr-0.5">Cepat:</span>
                    <button type="button" onclick="setMinPtsPreset(3)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700 cursor-pointer">3 usaha</button>
                    <button type="button" onclick="setMinPtsPreset(4)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700 cursor-pointer">4 usaha</button>
                    <button type="button" onclick="setMinPtsPreset(5)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700 cursor-pointer">5 usaha</button>
                </div>
            </div>

            <!-- Parameter 3: Cakupan Data Usaha -->
            @php
                $cakupanAktif = ($konfigurasiAktif && $konfigurasiAktif->cakupan_data === 'semua_data') ? 'semua' : 'buka';
            @endphp
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                <label class="font-bold text-slate-800 text-xs block">
                    Cakupan Basis Data Usaha:
                </label>
                <div class="space-y-1.5 text-xs">
                    <label class="flex items-center space-x-2 text-slate-700 cursor-pointer">
                        <input type="radio" name="cakupan_pimpinan" value="buka" {{ $cakupanAktif === 'buka' ? 'checked' : '' }} class="accent-ampera-800">
                        <span>Hanya Usaha Aktif Buka (Rekomendasi)</span>
                    </label>
                    <label class="flex items-center space-x-2 text-slate-700 cursor-pointer">
                        <input type="radio" name="cakupan_pimpinan" value="semua" {{ $cakupanAktif === 'semua' ? 'checked' : '' }} class="accent-ampera-800">
                        <span>Seluruh Usaha (Termasuk Tutup Sementara)</span>
                    </label>
                </div>
                <p class="text-[10.5px] text-slate-500 pt-1 leading-snug">
                    Hanya data dengan koordinat GPS terverifikasi yang diproses. Nilai mutu (<em>Silhouette</em>) ideal adalah <strong>&ge; 0,25</strong>.
                </p>
            </div>

        </div>

    </div>

    <!-- 2. Strip Metrik Hasil Kalkulasi Real-Time (Dengan Interpretasi Bahasa Kebijakan) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Sentra Terdeteksi</span>
            <span id="metric-total-klaster" class="text-xl sm:text-2xl font-black text-ampera-900 font-mono block mt-1">-</span>
            <span id="label-cakupan-terklaster" class="text-[10.5px] text-slate-500 mt-0.5 block">Kawasan Aglomerasi</span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Usaha di Luar Sentra</span>
            <span id="metric-total-noise" class="text-xl sm:text-2xl font-black text-slate-600 font-mono block mt-1">-</span>
            <span id="label-cakupan-noise" class="text-[10.5px] text-slate-500 mt-0.5 block">Usaha Mandiri / Tersebar</span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Skor Mutu Pemisahan</span>
            <span id="metric-silhouette" class="text-xl sm:text-2xl font-black text-emerald-700 font-mono block mt-1">-</span>
            <span id="label-mutu-silhouette" class="text-[10.5px] text-slate-500 mt-0.5 block">Silhouette Coefficient</span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Waktu Komputasi</span>
            <span id="metric-waktu-eksekusi" class="text-xl sm:text-2xl font-black text-slate-700 font-mono block mt-1">-</span>
            <span class="text-[10.5px] text-slate-500 mt-0.5 block">Kecepatan Pemrosesan</span>
        </div>

    </div>

    <!-- 3. Area Visualisasi Spasial (Peta Leaflet & Rekomendasi Kebijakan) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kanvas Peta Leaflet (2 Kolom) -->
        <div class="lg:col-span-2 bg-white p-3 rounded-xl border border-slate-200 shadow-xs space-y-2.5">
            <!-- Bilah Kontrol Peta: Layer, Pusatkan Peta, dan Lokasi Saya -->
            <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-100 text-[11px]">
                <div class="flex flex-wrap items-center gap-1.5">
                    <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold cursor-pointer select-none transition">
                        <input type="checkbox" id="toggle-layer-sentra" checked class="accent-ampera-800 cursor-pointer">
                        <span>Kawasan Sentra</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold cursor-pointer select-none transition">
                        <input type="checkbox" id="toggle-layer-titik" checked class="accent-ampera-800 cursor-pointer">
                        <span>Titik Usaha</span>
                    </label>
                </div>
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button"
                            id="btn-lokasi-saya-pimpinan"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-ampera-800/30 bg-ampera-50 hover:bg-ampera-100 text-ampera-900 font-semibold cursor-pointer transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8a4 4 0 100 8 4 4 0 000-8zm0-6v2m0 16v2M2 12h2m16 0h2" />
                        </svg>
                        <span>Lokasi Saya</span>
                    </button>
                    <button type="button"
                            id="btn-recenter-pimpinan"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold cursor-pointer transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span class="hidden sm:inline">Pusatkan Peta</span>
                        <span class="sm:hidden">Pusatkan</span>
                    </button>
                    <button type="button"
                            onclick="toggleLegendMobilePimpinan()"
                            class="sm:hidden inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold cursor-pointer transition">
                        <svg class="w-3.5 h-3.5 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Legenda</span>
                    </button>
                </div>
            </div>

            <div class="relative">
                <div id="map-klaster-pimpinan" 
                     data-url-simulasi="{{ route('api.simulasi') }}"
                     data-url-kunci="{{ route('pimpinan.klaster.kunci') }}"></div>

                <!-- Panel Floating Kepadatan Lokasi Saat Ini (GPS / Pilih Peta) -->
                <div id="panel-kepadatan-lokasi-pimpinan"
                     class="hidden flex-col absolute top-3 left-3 right-3 sm:right-auto sm:w-80 bg-white/95 backdrop-blur-md border border-slate-200 shadow-xl rounded-xl overflow-hidden z-30 pointer-events-auto"
                     style="max-height: calc(100% - 1.5rem);"></div>
                
                <!-- Legenda Cepat di Sudut Peta (Disamakan dengan /zonasi; bisa dibuka/tutup lewat tombol Legenda di HP) -->
                <div id="legend-card-pimpinan" class="hidden sm:block absolute bottom-4 left-3 right-3 sm:right-auto sm:left-4 z-20 p-3 rounded-xl bg-white/95 backdrop-blur-sm border border-slate-200 shadow-lg text-[11px] sm:w-64 pointer-events-auto">
                    <div class="flex items-center justify-between gap-2 mb-2 pb-1 border-b border-slate-100">
                        <span class="font-bold text-slate-800 text-[11px] uppercase tracking-wider">Legenda Kawasan Sentra</span>
                        <button type="button" onclick="toggleLegendMobilePimpinan(false)" aria-label="Tutup legenda" class="sm:hidden p-0.5 rounded text-slate-500 hover:bg-slate-100 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <div class="space-y-1.5 text-slate-600">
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
                        <p class="text-[10px] text-slate-500 pt-1 border-t border-slate-100">Warna mengikuti masing-masing sentra.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Daftar Rekomendasi Kebijakan Sentra (1 Kolom) -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Rekomendasi Kebijakan Sentra</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Arahan intervensi kebijakan berdasarkan zonasi sentra</p>
                    </div>
                </div>

                <!-- Kontainer Daftar Rekomendasi per Sentra -->
                <div id="kontainer-rekomendasi" class="mt-4 space-y-3 overflow-y-auto pr-1" style="max-height: 460px;">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-500 text-center">
                        Jalankan analisis spasial untuk menampilkan rekomendasi kebijakan otomatis.
                    </div>
                </div>
            </div>  

            <!-- Tombol Bawah -->
            <div class="pt-4 mt-4 border-t border-slate-100">
                <button type="button" 
                        id="btn-buka-modal-kunci"
                        onclick="bukaModalKunciSentra()"
                        class="w-full inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-ampera-800 hover:bg-ampera-700 transition duration-150 shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span>Sahkan &amp; Kunci Sentra</span>
                </button>
            </div>
        </div>

    </div>

</div>

<!-- 4. Modal Konfirmasi Pengesahan Sentra oleh Pimpinan Dinas (Selaras Admin) -->
<div id="modal-kunci-sentra" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity" onclick="tutupModalKunciSentra()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden text-xs">
            
            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-ampera-800 text-white">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-white/10 text-amber-300 border border-white/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Pengesahan Sentra Resmi Dinas Pariwisata</h3>
                        <p class="text-[11px] text-white/80">Penetapan Standar Kebijakan Zonasi Spasial Kota Palembang</p>
                    </div>
                </div>
                <button type="button" onclick="tutupModalKunciSentra()" class="p-1.5 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Isi Modal -->
            <div class="p-6 space-y-4">
                
                <!-- Ringkasan Parameter yang akan Disahkan -->
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-900 block">
                        Konfigurasi yang akan Ditetapkan:
                    </span>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <span class="text-slate-500 text-[11px]">Batas Jarak (&epsilon;):</span>
                            <strong id="modal-ringkasan-eps" class="text-slate-900 font-mono block">300 meter</strong>
                        </div>
                        <div>
                            <span class="text-slate-500 text-[11px]">Minimal Usaha (MinPts):</span>
                            <strong id="modal-ringkasan-minpts" class="text-slate-900 font-mono block">4 unit usaha</strong>
                        </div>
                        <div>
                            <span class="text-slate-500 text-[11px]">Sentra Terbentuk:</span>
                            <strong id="modal-ringkasan-klaster" class="text-ampera-800 font-mono block">-</strong>
                        </div>
                        <div>
                            <span class="text-slate-500 text-[11px]">Mutu Pemisahan (Silhouette):</span>
                            <strong id="modal-ringkasan-silhouette" class="text-emerald-700 font-mono block">-</strong>
                        </div>
                    </div>
                    <div id="modal-ringkasan-kelayakan" class="pt-2 border-t border-amber-200/70 text-[11px] font-semibold text-slate-700">
                        Status Kelayakan: -
                    </div>
                </div>

                <!-- Form Kustomisasi Dokumen Kebijakan -->
                <div class="space-y-3">
                    <div>
                        <label for="modal-input-nama-konfig" class="block font-bold text-slate-700 mb-1">
                            Judul Dokumen Penetapan Kebijakan:
                        </label>
                        <input type="text" 
                               id="modal-input-nama-konfig" 
                               class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800"
                               placeholder="Contoh: Sentra Pariwisata Resmi Kota Palembang Tahun {{ date('Y') }}">
                    </div>

                    <!-- Identitas Pejabat yang Mengesahkan -->
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-600">
                        <span class="font-bold text-slate-800 block">Pejabat Pengesah:</span>
                        <div class="mt-0.5">
                            <strong>{{ $user->nama_lengkap ?? $user->username }}</strong>, {{ $user->jabatan ?? 'Kepala Dinas Pariwisata Kota Palembang' }}
                            @if($user->nip)
                                <span class="block font-mono text-slate-500">NIP. {{ $user->nip }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Footer Tombol -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" onclick="tutupModalKunciSentra()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button" 
                            id="btn-submit-kunci-resmi"
                            onclick="eksekusiKunciSentra()"
                            class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span id="text-btn-kunci-resmi">Sahkan &amp; Kunci Sekarang</span>
                    </button>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Palet Warna Sentra Resmi Palembang
    const WARNA_KLASTER = [
        '#8B1E2D', // Ampera Crimson
        '#1E40AF', // Royal Blue
        '#047857', // Musi Emerald
        '#B45309', // Sriwijaya Amber
        '#6D28D9', // Regal Violet
        '#0E7490', // Steel Cyan
        '#BE185D', // Dark Pink
        '#4D7C0F', // Lime Green
        '#C2410C', // Orange Rust
        '#4338CA', // Indigo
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

    let map = null;
    let layerConvexHulls = null;
    let layerCenterPins = null;
    let layerMarkers = null;
    let centerMarkersMap = {};
    let hasilTerakhir = null;
    let simulasiAbortCtrl = null;
    let kepadatanLokasiCtrlPimpinan = null;

    function normCakupanParam(val) {
        return (val === 'semua' || val === 'semua_data') ? 'semua_data' : 'buka_saja';
    }

    async function parseJsonResponsePimpinan(res) {
        let data = null;
        try {
            data = await res.json();
        } catch (e) {
            data = null;
        }
        if (!res.ok) {
            let msg = (data && data.message) ? data.message : ('HTTP ' + res.status);
            if (data && data.errors && typeof data.errors === 'object') {
                const firstKey = Object.keys(data.errors)[0];
                if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey][0]) {
                    msg = data.errors[firstKey][0];
                }
            }
            throw new Error(msg);
        }
        return data;
    }

    function toggleLegendMobilePimpinan(forceState) {
        const card = document.getElementById('legend-card-pimpinan');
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
    function inisialisasiPeta() {
        if (!window.L) return;

        map = L.map('map-klaster-pimpinan', {
            center: PALEMBANG_CENTER,
            zoom: PALEMBANG_ZOOM,
            zoomControl: false
        });

        L.control.zoom({ position: 'topright' }).addTo(map);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap | Dinas Pariwisata Kota Palembang'
        }).addTo(map);

        layerConvexHulls = L.layerGroup().addTo(map);
        layerCenterPins = L.layerGroup().addTo(map);
        layerMarkers = L.layerGroup().addTo(map);

        // Pasang kontrol toggle layer, pusatkan peta, dan deteksi lokasi saat ini
        const toggleSentra = document.getElementById('toggle-layer-sentra');
        if (toggleSentra) {
            toggleSentra.addEventListener('change', function () {
                if (this.checked) {
                    map.addLayer(layerConvexHulls);
                    map.addLayer(layerCenterPins);
                } else {
                    map.removeLayer(layerConvexHulls);
                    map.removeLayer(layerCenterPins);
                }
            });
        }

        const toggleTitik = document.getElementById('toggle-layer-titik');
        if (toggleTitik) {
            toggleTitik.addEventListener('change', function () {
                if (this.checked) {
                    map.addLayer(layerMarkers);
                } else {
                    map.removeLayer(layerMarkers);
                }
            });
        }

        const btnRecenter = document.getElementById('btn-recenter-pimpinan');
        if (btnRecenter) {
            btnRecenter.addEventListener('click', function () {
                if (map) {
                    map.flyTo(PALEMBANG_CENTER, PALEMBANG_ZOOM);
                }
            });
        }

        if (typeof window.createKepadatanLokasiController === 'function') {
            kepadatanLokasiCtrlPimpinan = window.createKepadatanLokasiController({
                buttonId: 'btn-lokasi-saya-pimpinan',
                panelId: 'panel-kepadatan-lokasi-pimpinan',
                defaultRadius: 500,
                getMap: () => map,
                getAllMaps: () => [map],
                getPoints: () => (hasilTerakhir?.points || []),
                getClusters: () => (hasilTerakhir?.clusters || null),
                onSelectPoint: (_idUsaha, lat, lng) => {
                    if (map) map.flyTo([lat, lng], 17);
                }
            });
        }

        setTimeout(() => { map.invalidateSize(); }, 150);

        // Jalankan kalkulasi awal otomatis
        jalankanAnalisisPimpinan();
    }

    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        inisialisasiPeta();
    } else {
        window.addEventListener('DOMContentLoaded', inisialisasiPeta);
    }

    // Switcher Tab Panel: Rekomendasi Ketentuan vs Pengaturan Manual
    function pilihModePanel(mode) {
        const panelRekom = document.getElementById('panel-tab-rekomendasi');
        const panelManual = document.getElementById('panel-tab-manual');
        const tabBtnRekom = document.getElementById('tab-btn-rekomendasi');
        const tabBtnManual = document.getElementById('tab-btn-manual');
        const btnJalankan = document.getElementById('btn-jalankan-analisis');
        const subtitle = document.getElementById('subtitle-mode-panel');

        const activeTabCls = ['bg-white', 'text-ampera-900', 'font-bold', 'shadow-xs'];
        const idleTabCls = ['text-slate-600', 'hover:text-slate-900', 'font-semibold'];

        if (mode === 'manual') {
            panelRekom.classList.add('hidden');
            panelRekom.classList.remove('grid');
            panelManual.classList.remove('hidden');
            panelManual.classList.add('grid');

            if (btnJalankan) {
                btnJalankan.classList.remove('hidden');
                btnJalankan.classList.add('inline-flex');
            }
            if (subtitle) subtitle.textContent = 'Sesuaikan batas jarak dan jumlah usaha secara bebas lalu jalankan analisis';

            tabBtnManual.classList.remove(...idleTabCls);
            tabBtnManual.classList.add(...activeTabCls);
            tabBtnManual.setAttribute('aria-selected', 'true');

            tabBtnRekom.classList.remove(...activeTabCls);
            tabBtnRekom.classList.add(...idleTabCls);
            tabBtnRekom.setAttribute('aria-selected', 'false');
        } else {
            panelManual.classList.add('hidden');
            panelManual.classList.remove('grid');
            panelRekom.classList.remove('hidden');
            panelRekom.classList.add('grid');

            if (btnJalankan) {
                btnJalankan.classList.add('hidden');
                btnJalankan.classList.remove('inline-flex');
            }
            if (subtitle) subtitle.textContent = 'Pilih salah satu ketentuan acuan siap pakai untuk ditampilkan di peta';

            tabBtnRekom.classList.remove(...idleTabCls);
            tabBtnRekom.classList.add(...activeTabCls);
            tabBtnRekom.setAttribute('aria-selected', 'true');

            tabBtnManual.classList.remove(...activeTabCls);
            tabBtnManual.classList.add(...idleTabCls);
            tabBtnManual.setAttribute('aria-selected', 'false');
        }
    }

    // Menyorot kartu rekomendasi yang sesuai dengan parameter aktif
    function perbaruiSorotanRekomendasi(eps, minPts, cakupan) {
        const items = [
            { key: 'ketat', eps: 150, minPts: 5, card: document.getElementById('preset-card-ketat'), badge: document.getElementById('badge-aktif-ketat') },
            { key: 'seimbang', eps: 250, minPts: 5, card: document.getElementById('preset-card-seimbang'), badge: document.getElementById('badge-aktif-seimbang') },
            { key: 'maksimal', eps: 300, minPts: 4, card: document.getElementById('preset-card-maksimal'), badge: document.getElementById('badge-aktif-maksimal') },
        ];

        items.forEach(item => {
            if (!item.card) return;
            const isMatch = cakupan === 'buka' && Number(eps) === item.eps && Number(minPts) === item.minPts;

            if (isMatch) {
                item.card.classList.remove('border-slate-200', 'bg-slate-50/70');
                item.card.classList.add('border-ampera-800', 'bg-white', 'ring-1', 'ring-ampera-800');
                if (item.badge) item.badge.classList.remove('hidden');
            } else {
                item.card.classList.remove('border-ampera-800', 'bg-white', 'ring-1', 'ring-ampera-800');
                item.card.classList.add('border-slate-200', 'bg-slate-50/70');
                if (item.badge) item.badge.classList.add('hidden');
            }
        });
    }

    // Sinkronkan pasangan input angka & slider manual
    function sinkronkanParameter(inputId, sliderId, nilai, sliderMin, sliderMax) {
        const inputEl = document.getElementById(inputId);
        const sliderEl = document.getElementById(sliderId);
        if (inputEl) inputEl.value = nilai;
        if (sliderEl) sliderEl.value = Math.min(sliderMax, Math.max(sliderMin, nilai));
    }

    function normalisasiParameter(inputId, sliderId, minVal, maxVal, sliderMin, sliderMax, fallback) {
        const inputEl = document.getElementById(inputId);
        let parsed = inputEl ? Math.round(Number(inputEl.value)) : NaN;
        if (!Number.isFinite(parsed) || (inputEl && inputEl.value.trim() === '')) {
            parsed = fallback;
        }
        const clamped = Math.min(maxVal, Math.max(minVal, parsed));
        sinkronkanParameter(inputId, sliderId, clamped, sliderMin, sliderMax);
        return clamped;
    }

    // Terapkan 1-klik paket rekomendasi untuk Kepala Bidang
    function terapkanRekomendasiDariKartu(el) {
        if (!el || !el.dataset) return;
        terapkanRekomendasi(
            parseInt(el.dataset.eps, 10),
            parseInt(el.dataset.minpts, 10),
            el.dataset.cakupan || 'buka'
        );
    }

    function terapkanRekomendasi(eps, minPts, cakupan) {
        sinkronkanParameter('input-eps-pimpinan', 'slider-eps-pimpinan', eps, 100, 1000);
        sinkronkanParameter('input-minpts-pimpinan', 'slider-minpts-pimpinan', minPts, 2, 10);

        const radio = document.querySelector(`input[name="cakupan_pimpinan"][value="${cakupan}"]`);
        if (radio) radio.checked = true;

        perbaruiSorotanRekomendasi(eps, minPts, cakupan);
        jalankanAnalisisPimpinan();
    }

    // Handler Preset, Slider, & Input Angka Langsung
    function setEpsPreset(val) {
        sinkronkanParameter('input-eps-pimpinan', 'slider-eps-pimpinan', val, 100, 1000);
        jalankanAnalisisPimpinan();
    }

    function setMinPtsPreset(val) {
        sinkronkanParameter('input-minpts-pimpinan', 'slider-minpts-pimpinan', val, 2, 10);
        jalankanAnalisisPimpinan();
    }

    function ikatSinkronisasiSliderDanKetikan(inputId, sliderId, minVal, maxVal, sliderMin, sliderMax, fallback) {
        const inputEl = document.getElementById(inputId);
        const sliderEl = document.getElementById(sliderId);

        if (sliderEl && inputEl) {
            sliderEl.addEventListener('input', function() {
                inputEl.value = this.value;
            });
        }

        if (inputEl && sliderEl) {
            inputEl.addEventListener('input', function() {
                const parsed = Number(this.value);
                if (this.value.trim() !== '' && Number.isFinite(parsed)) {
                    sliderEl.value = Math.min(sliderMax, Math.max(sliderMin, Math.round(parsed)));
                }
            });

            inputEl.addEventListener('blur', function() {
                normalisasiParameter(inputId, sliderId, minVal, maxVal, sliderMin, sliderMax, fallback);
            });

            inputEl.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    jalankanAnalisisPimpinan();
                }
            });
        }
    }

    ikatSinkronisasiSliderDanKetikan('input-eps-pimpinan', 'slider-eps-pimpinan', 10, 10000, 100, 1000, 300);
    ikatSinkronisasiSliderDanKetikan('input-minpts-pimpinan', 'slider-minpts-pimpinan', 2, 50, 2, 10, 4);

    document.querySelectorAll('input[name="cakupan_pimpinan"]').forEach(radio => {
        radio.addEventListener('change', jalankanAnalisisPimpinan);
    });

    // Helper klasifikasi status kelayakan dari nilai Silhouette
    function evaluasiMutuSilhouette(score) {
        if (score === null || score === undefined || Number.isNaN(Number(score))) {
            return {
                text: 'Belum Cukup Kawasan',
                colorClass: 'text-slate-500',
                kelayakan: 'Belum cukup sentra terbentuk untuk dihitung mutunya.'
            };
        }
        const s = Number(score);
        if (s >= 0.50) {
            return {
                text: 'Sangat Rapi & Kuat (Ideal Disahkan)',
                colorClass: 'text-emerald-700 font-semibold',
                kelayakan: 'Sangat layak disahkan: batas antar-sentra terpisah tegas dan sangat rapi.'
            };
        } else if (s >= 0.25) {
            return {
                text: 'Cukup Baik (Layak Disahkan)',
                colorClass: 'text-sky-700 font-semibold',
                kelayakan: 'Layak disahkan: pembagian kawasan sentra cukup jelas dan seimbang.'
            };
        } else if (s >= 0.00) {
            return {
                text: 'Cenderung Rapat (Saran 150m–250m)',
                colorClass: 'text-amber-700 font-semibold',
                kelayakan: 'Catatan: batas antar-sentra cenderung rapat. Pertimbangkan radius 150m atau 250m (Min. 5 usaha).'
            };
        }
        return {
            text: 'Tumpang Tindih (Perkecil Jarak)',
            colorClass: 'text-rose-700 font-semibold',
            kelayakan: 'Kurang ideal: banyak sentra bertumpuk. Disarankan memilih salah satu rekomendasi 150m–250m.'
        };
    }

    // Atur status visual loading di mode Rekomendasi maupun Manual
    function setStatusLoadingAnalisis(isLoading) {
        const statusEl = document.getElementById('status-loading-analisis');
        const btnKunci = document.getElementById('btn-buka-modal-kunci');
        const btn = document.getElementById('btn-jalankan-analisis');
        const textBtn = document.getElementById('text-tombol-analisis');
        const panelRekom = document.getElementById('panel-tab-rekomendasi');

        if (statusEl) {
            if (isLoading) {
                statusEl.classList.remove('hidden');
                statusEl.classList.add('inline-flex');
            } else {
                statusEl.classList.add('hidden');
                statusEl.classList.remove('inline-flex');
            }
        }

        if (btn) {
            btn.disabled = isLoading;
            btn.classList.toggle('opacity-60', isLoading);
            btn.classList.toggle('cursor-not-allowed', isLoading);
        }

        if (btnKunci) {
            btnKunci.disabled = isLoading;
            btnKunci.classList.toggle('opacity-60', isLoading);
            btnKunci.classList.toggle('cursor-not-allowed', isLoading);
        }

        if (panelRekom) {
            panelRekom.classList.toggle('pointer-events-none', isLoading);
            panelRekom.classList.toggle('opacity-75', isLoading);
        }

        ['badge-aktif-ketat', 'badge-aktif-seimbang', 'badge-aktif-maksimal'].forEach(id => {
            const badge = document.getElementById(id);
            if (badge && !badge.classList.contains('hidden')) {
                badge.textContent = isLoading ? 'Menghitung...' : 'Ditampilkan';
            }
        });
    }

    // Panggil Endpoint API simulasi DBSCAN
    function jalankanAnalisisPimpinan() {
        const epsMeter = normalisasiParameter('input-eps-pimpinan', 'slider-eps-pimpinan', 10, 10000, 100, 1000, 300);
        const minPts = normalisasiParameter('input-minpts-pimpinan', 'slider-minpts-pimpinan', 2, 50, 2, 10, 4);
        const cakupanEl = document.querySelector('input[name="cakupan_pimpinan"]:checked');
        const cakupan = cakupanEl ? cakupanEl.value : 'buka';

        perbaruiSorotanRekomendasi(epsMeter, minPts, cakupan);
        setStatusLoadingAnalisis(true);

        if (simulasiAbortCtrl) {
            simulasiAbortCtrl.abort();
        }
        simulasiAbortCtrl = new AbortController();

        const mapEl = document.getElementById('map-klaster-pimpinan');
        const urlSimulasi = mapEl?.dataset.urlSimulasi || '/api/simulasi-dbscan';

        fetch(urlSimulasi, {
            method: 'POST',
            signal: simulasiAbortCtrl.signal,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                eps: epsMeter,
                min_pts: minPts,
                cakupan_data: cakupan
            })
        })
        .then(parseJsonResponsePimpinan)
        .then(res => {
            setStatusLoadingAnalisis(false);

            if (!res.success) {
                alert('Peringatan: ' + (res.message || 'Kalkulasi gagal.'));
                return;
            }

            hasilTerakhir = res;
            perbaruiTampilanHasil(res);
        })
        .catch(err => {
            if (err && err.name === 'AbortError') return;
            setStatusLoadingAnalisis(false);
            console.error('Gagal analisis spasial:', err);
            alert('Gagal menjalankan analisis spasial: ' + err.message);
        });
    }

    // Fokuskan peta ke sentra yang diklik di daftar rekomendasi
    function fokusSentraPimpinan(clusterId, lat, lng) {
        if (!map || !lat || !lng) return;
        map.flyTo([lat, lng], 15, { duration: 0.6 });
        const marker = centerMarkersMap[clusterId];
        if (marker) {
            setTimeout(() => marker.openPopup(), 350);
        }
    }

    // Render Hasil Analisis ke Peta & Metrik
    function perbaruiTampilanHasil(data) {
        if (!data) return;

        // 1. Update Metrik Ringkasan & Interpretasi Kebijakan
        const totalPoints = data.total_points ?? 0;
        const totalNoise = data.total_noise ?? 0;
        const totalClustered = Math.max(0, totalPoints - totalNoise);
        const pctClustered = totalPoints > 0 ? ((totalClustered / totalPoints) * 100).toFixed(1) : '0.0';
        const pctNoise = totalPoints > 0 ? ((totalNoise / totalPoints) * 100).toFixed(1) : '0.0';

        document.getElementById('metric-total-klaster').textContent = `${data.total_clusters ?? 0} Sentra`;
        const lblClustered = document.getElementById('label-cakupan-terklaster');
        if (lblClustered) lblClustered.textContent = `${totalClustered.toLocaleString('id-ID')} usaha masuk sentra (${pctClustered}%)`;

        document.getElementById('metric-total-noise').textContent = `${totalNoise} Titik`;
        const lblNoise = document.getElementById('label-cakupan-noise');
        if (lblNoise) lblNoise.textContent = `${pctNoise}% usaha di luar sentra`;

        const silEl = document.getElementById('metric-silhouette');
        const lblSil = document.getElementById('label-mutu-silhouette');
        const mutu = evaluasiMutuSilhouette(data.silhouette_score);
        if (silEl) {
            silEl.textContent = (data.silhouette_score !== null && data.silhouette_score !== undefined)
                ? parseFloat(data.silhouette_score).toFixed(3)
                : '-';
        }
        if (lblSil) {
            lblSil.textContent = mutu.text;
            lblSil.className = `text-[10.5px] mt-0.5 block ${mutu.colorClass}`;
        }

        document.getElementById('metric-waktu-eksekusi').textContent = `${data.execution_time_ms ?? 0} ms`;

        // Bersihkan layer lama
        layerConvexHulls.clearLayers();
        layerCenterPins.clearLayers();
        layerMarkers.clearLayers();
        centerMarkersMap = {};

        // Konversi clusters dari Object berindeks ID klaster ke Array
        const clustersArray = Array.isArray(data.clusters)
            ? data.clusters
            : Object.values(data.clusters || {});

        // 2. Render Poligon Convex Hull (atau Lingkaran Buffer) & Pin Pusat untuk Tiap Sentra
        const epsM = data.parameter_eps_meter || 300;

        clustersArray.forEach(klaster => {
            const warna = WARNA_KLASTER[(klaster.cluster_id - 1) % WARNA_KLASTER.length];
            const namaSentra = klaster.nama_sentra || `Sentra #${klaster.cluster_id}`;
            const totalTitik = klaster.total_titik ?? 0;

            const popupKawasan = `
                <div class="p-3 text-xs">
                    <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded text-[10px] font-bold text-white mb-1.5" style="background-color: ${warna};">
                        Sentra Resmi #${klaster.cluster_id}
                    </span>
                    <h4 class="font-bold text-slate-900 text-sm">${escapeHtml(namaSentra)}</h4>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block mt-2">Kawasan Sentra</span>
                    <p class="text-[11px] text-slate-600 mt-0.5">Memuat <strong>${Number(totalTitik) || 0}</strong> unit usaha pariwisata</p>
                </div>
            `;

            if (klaster.convex_hull && klaster.convex_hull.length >= 3) {
                const latLngs = klaster.convex_hull.map(pt =>
                    Array.isArray(pt) ? [pt[0], pt[1]] : [pt.latitude, pt.longitude]
                );
                const polygon = L.polygon(latLngs, {
                    color: warna,
                    weight: 2.5,
                    opacity: 0.9,
                    fillColor: warna,
                    fillOpacity: 0.20,
                    dashArray: '4, 4'
                });

                polygon.on('mouseover', function () {
                    this.setStyle({ fillOpacity: 0.38, weight: 3.5 });
                });
                polygon.on('mouseout', function () {
                    this.setStyle({ fillOpacity: 0.20, weight: 2.5 });
                });
                polygon.bindPopup(popupKawasan);

                layerConvexHulls.addLayer(polygon);
            } else if (klaster.center && klaster.center.latitude && klaster.center.longitude) {
                // Buffer lingkaran jika titik sentra segaris lurus / koordinat bertumpuk (< 3 simpul)
                const bufferRadius = Math.max(90, Math.min(250, epsM * 0.5));
                const circleZone = L.circle([klaster.center.latitude, klaster.center.longitude], {
                    radius: bufferRadius,
                    color: warna,
                    weight: 2.5,
                    opacity: 0.85,
                    fillColor: warna,
                    fillOpacity: 0.20,
                    dashArray: '4, 4'
                });

                circleZone.on('mouseover', function () {
                    this.setStyle({ fillOpacity: 0.38, weight: 3.5 });
                });
                circleZone.on('mouseout', function () {
                    this.setStyle({ fillOpacity: 0.20, weight: 2.5 });
                });
                circleZone.bindPopup(popupKawasan);

                layerConvexHulls.addLayer(circleZone);
            }

            // 3. Render Titik Pusat Sentra (Center Pin)
            if (klaster.center && klaster.center.latitude && klaster.center.longitude) {
                const pinIcon = L.divIcon({
                    className: 'sentra-center-pin-marker',
                    html: `<div class="sentra-pimpinan-pin" style="background-color: ${warna};">${klaster.cluster_id}</div>`,
                    iconSize: [26, 26],
                    iconAnchor: [13, 13]
                });

                const centerMarker = L.marker([klaster.center.latitude, klaster.center.longitude], {
                    icon: pinIcon,
                    zIndexOffset: 1000
                });

                centerMarker.bindPopup(`
                    <div class="p-3 text-xs">
                        <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded text-[10px] font-bold text-white mb-1.5" style="background-color: ${warna};">
                            Titik Pusat Sentra #${klaster.cluster_id}
                        </span>
                        <h4 class="font-bold text-slate-900 text-sm">${escapeHtml(namaSentra)}</h4>
                        <p class="text-[11px] text-slate-600 mt-0.5">Titik pusat sebaran sentra ke-${klaster.cluster_id}</p>
                        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-500">Anggota Sentra:</span>
                            <strong class="text-slate-800">${Number(totalTitik) || 0} usaha</strong>
                        </div>
                    </div>
                `);

                layerCenterPins.addLayer(centerMarker);
                centerMarkersMap[klaster.cluster_id] = centerMarker;
            }
        });

        // 4. Render Titik-Titik Usaha (Core, Border, Noise & Deteksi Titik Ganda seperti /zonasi)
        if (data.points && data.points.length > 0) {
            const coordMap = {};
            data.points.forEach(p => {
                const key = `${parseFloat(p.latitude).toFixed(5)},${parseFloat(p.longitude).toFixed(5)}`;
                if (!coordMap[key]) coordMap[key] = [];
                coordMap[key].push(p);
            });

            // Urutkan agar noise di bawah, border di tengah, dan core di paling atas
            const tipeOrder = { noise: 0, border: 1, core: 2 };
            const sortedPoints = [...data.points].sort((a, b) => {
                const ta = a.tipe_titik || (Number(a.cluster_id) > 0 ? 'core' : 'noise');
                const tb = b.tipe_titik || (Number(b.cluster_id) > 0 ? 'core' : 'noise');
                return (tipeOrder[ta] ?? 0) - (tipeOrder[tb] ?? 0);
            });

            sortedPoints.forEach(p => {
                const clusterId = Number(p.cluster_id);
                const isCluster = clusterId > 0;
                const warna = isCluster
                    ? WARNA_KLASTER[(clusterId - 1) % WARNA_KLASTER.length]
                    : WARNA_NOISE;
                const tipeTitik = p.tipe_titik || (isCluster ? 'core' : 'noise');

                const coordKey = `${parseFloat(p.latitude).toFixed(5)},${parseFloat(p.longitude).toFixed(5)}`;
                const coLocated = coordMap[coordKey] || [p];
                const isMultiUsaha = coLocated.length > 1;

                let marker;
                if (tipeTitik === 'core') {
                    marker = L.circleMarker([p.latitude, p.longitude], {
                        radius: isMultiUsaha ? 7 : 5.5,
                        fillColor: warna,
                        color: isMultiUsaha ? '#312E81' : '#FFFFFF',
                        weight: isMultiUsaha ? 2.5 : 2,
                        opacity: 1,
                        fillOpacity: 0.95
                    });
                } else if (tipeTitik === 'border') {
                    marker = L.circleMarker([p.latitude, p.longitude], {
                        radius: isMultiUsaha ? 6 : 4.5,
                        fillColor: warna,
                        color: isMultiUsaha ? '#312E81' : '#FFFFFF',
                        weight: isMultiUsaha ? 2 : 1.5,
                        opacity: 0.9,
                        fillOpacity: 0.75
                    });
                } else {
                    marker = L.circleMarker([p.latitude, p.longitude], {
                        radius: isMultiUsaha ? 4.5 : 3.5,
                        fillColor: WARNA_NOISE,
                        color: isMultiUsaha ? '#1E293B' : '#FFFFFF',
                        weight: 1,
                        opacity: 0.8,
                        fillOpacity: 0.45
                    });
                }

                const badgeSentra = isCluster
                    ? `<span class="px-2 py-0.5 rounded text-[10px] font-bold text-white" style="background-color: ${warna}">Sentra #${clusterId}</span>`
                    : '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-700 text-white">Usaha Mandiri</span>';

                const badgeTipe = tipeTitik === 'core'
                    ? '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Titik Inti (Core)</span>'
                    : (tipeTitik === 'border'
                        ? '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Titik Batas (Border)</span>'
                        : '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-200 text-slate-700">Pencilan (Noise)</span>');

                const multiUsahaBanner = isMultiUsaha
                    ? `<div class="mb-2 p-1.5 bg-indigo-50 border border-indigo-200 rounded-lg flex items-center justify-between text-[11px] font-semibold text-indigo-950">
                           <div class="flex items-center space-x-1.5">
                               <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                               <span>Titik Bersama / Gedung yang Sama</span>
                           </div>
                           <strong class="font-mono text-indigo-800 bg-indigo-100 px-1.5 py-0.5 rounded">${coLocated.length} Usaha</strong>
                       </div>`
                    : '';

                const daftarUsahaLain = isMultiUsaha
                    ? `<div class="mt-2 pt-2 border-t border-slate-100">
                           <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Seluruh Usaha di Lokasi Ini (${coLocated.length}):</span>
                           <ul class="text-[11px] text-slate-700 divide-y divide-slate-100 max-h-32 overflow-y-auto">
                               ${coLocated.map((u, idx) => `
                                   <li class="py-1 flex items-start justify-between gap-1.5 ${u.id_usaha === p.id_usaha ? 'font-bold text-ampera-900 bg-slate-50 px-1 rounded' : 'text-slate-600'}">
                                       <div class="min-w-0">
                                           <div class="truncate">${idx + 1}. ${escapeHtml(u.nama_usaha)}</div>
                                           <div class="text-[10px] text-slate-500 truncate">${escapeHtml(u.judul_kbli || '-')}</div>
                                       </div>
                                   </li>
                               `).join('')}
                           </ul>
                       </div>`
                    : '';

                marker.bindPopup(`
                    <div class="p-3 text-xs max-w-xs">
                        ${multiUsahaBanner}
                        <div class="flex items-center space-x-1.5 mb-2">
                            ${badgeSentra}
                            ${badgeTipe}
                        </div>
                        <strong class="text-slate-900 block">${escapeHtml(p.nama_usaha)}</strong>
                        <span class="text-[11px] text-slate-500 block mt-0.5">${escapeHtml(p.judul_kbli || '-')}</span>
                        ${daftarUsahaLain}
                    </div>
                `);

                layerMarkers.addLayer(marker);
            });
        }

        // Perbarui laporan lokasi saat ini jika panel sedang aktif
        if (kepadatanLokasiCtrlPimpinan && typeof kepadatanLokasiCtrlPimpinan.refresh === 'function') {
            kepadatanLokasiCtrlPimpinan.refresh();
        }

        // 5. Render Daftar Rekomendasi Kebijakan
        renderRekomendasiKebijakan(data, clustersArray);
    }

    // Generator Rekomendasi Kebijakan Berbasis Klaster
    function renderRekomendasiKebijakan(data, clustersArray) {
        const kontainer = document.getElementById('kontainer-rekomendasi');
        if (!kontainer) return;

        if (!clustersArray || clustersArray.length === 0) {
            kontainer.innerHTML = `
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-500 text-center">
                    Tidak ada klaster yang terbentuk pada parameter ini. Coba perbesar nilai radius (&epsilon;) atau turunkan MinPts.
                </div>
            `;
            return;
        }

        let html = '';
        clustersArray.forEach(k => {
            const warna = WARNA_KLASTER[(k.cluster_id - 1) % WARNA_KLASTER.length];
            const namaSentra = k.nama_sentra || `Sentra #${k.cluster_id}`;
            const totalTitik = k.total_titik ?? 0;
            const lat = k.center?.latitude || 0;
            const lng = k.center?.longitude || 0;

            // Logika Rekomendasi Strategis berdasarkan sektor & kapasitas
            let arahan = 'Fasilitasi kemitraan promosi digital dan monitoring izin usaha berkala.';
            const namaLower = namaSentra.toLowerCase();
            if (namaLower.includes('kuliner') || namaLower.includes('kafe') || namaLower.includes('makanan') || namaLower.includes('minuman') || namaLower.includes('restoran')) {
                arahan = 'Prioritas penataan zona parkir terpadu, pembinaan sertifikasi higienis, dan promosi event festival kuliner dinas.';
            } else if (namaLower.includes('hotel') || namaLower.includes('penginapan') || namaLower.includes('akomodasi')) {
                arahan = 'Koordinasi dengan asosiasi PHRI untuk paket wisata heritage Palembang dan penyelarasan pajak daerah.';
            } else if (totalTitik >= 20) {
                arahan = 'Kawasan berkepadatan tinggi: pertimbangkan penetapan jalur pejalan kaki terpadu (<em>pedestrian walk</em>) dan papan penunjuk arah pariwisata.';
            }

            html += `
                <div onclick="fokusSentraPimpinan(${k.cluster_id}, ${lat}, ${lng})"
                     class="p-3.5 rounded-xl border border-slate-200 hover:border-ampera-800 transition duration-150 space-y-1.5 bg-white cursor-pointer">
                    <div class="flex items-center justify-between text-xs gap-2">
                        <div class="flex items-center space-x-1.5 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: ${warna};"></span>
                            <strong class="text-slate-900 truncate">${escapeHtml(namaSentra)}</strong>
                        </div>
                        <span class="font-mono text-[11px] font-bold text-slate-600 shrink-0">${totalTitik} unit</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-relaxed bg-slate-50 p-2 rounded-lg border border-slate-100">
                        <strong class="text-slate-700">Arahan Kebijakan:</strong> ${arahan}
                    </p>
                </div>
            `;
        });

        // Rekomendasi untuk Noise
        if (data.total_noise > 0) {
            html += `
                <div class="p-3 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-700">Usaha Luar Sentra (<em>Noise</em>): ${data.total_noise} unit</span>
                        <span class="text-[10px] text-slate-500">Tersebar</span>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        <strong>Arahan:</strong> Layanan jemput bola penerbitan NIB mandiri dan pendampingan akses permodalan bagi usaha mandiri di luar klaster.
                    </p>
                </div>
            `;
        }

        kontainer.innerHTML = html;
    }

    // Modal Kunci Sentra
    function bukaModalKunciSentra() {
        if (!hasilTerakhir) {
            alert('Silakan jalankan analisis spasial terlebih dahulu sebelum mengunci konfigurasi.');
            return;
        }

        const epsInput = normalisasiParameter('input-eps-pimpinan', 'slider-eps-pimpinan', 10, 10000, 100, 1000, 300);
        const minptsInput = normalisasiParameter('input-minpts-pimpinan', 'slider-minpts-pimpinan', 2, 50, 2, 10, 4);
        const cakupanEl = document.querySelector('input[name="cakupan_pimpinan"]:checked');
        const cakupanInput = normCakupanParam(cakupanEl ? cakupanEl.value : 'buka');

        const epsHasil = Number(hasilTerakhir.parameter_eps_meter);
        const minptsHasil = Number(hasilTerakhir.parameter_minpts);
        const cakupanHasil = normCakupanParam(hasilTerakhir.cakupan_data);

        if (epsInput !== epsHasil || minptsInput !== minptsHasil || cakupanInput !== cakupanHasil) {
            alert('Parameter manual telah diubah. Silakan klik tombol "Jalankan Analisis Spasial" terlebih dahulu agar peta dan nilai mutu sesuai sebelum disahkan.');
            const btnJalankan = document.getElementById('btn-jalankan-analisis');
            if (btnJalankan) btnJalankan.focus();
            return;
        }

        const silText = (hasilTerakhir.silhouette_score !== null && hasilTerakhir.silhouette_score !== undefined)
            ? parseFloat(hasilTerakhir.silhouette_score).toFixed(3)
            : '-';

        document.getElementById('modal-ringkasan-eps').textContent = `${epsHasil} meter`;
        document.getElementById('modal-ringkasan-minpts').textContent = `${minptsHasil} unit usaha`;
        document.getElementById('modal-ringkasan-klaster').textContent = `${hasilTerakhir.total_clusters ?? 0} Sentra`;
        document.getElementById('modal-ringkasan-silhouette').textContent = silText;

        const mutu = evaluasiMutuSilhouette(hasilTerakhir.silhouette_score);
        const kelayakanEl = document.getElementById('modal-ringkasan-kelayakan');
        if (kelayakanEl) {
            kelayakanEl.textContent = mutu.kelayakan;
            kelayakanEl.className = `pt-2 border-t border-amber-200/70 text-[11px] ${mutu.colorClass}`;
        }

        document.getElementById('modal-input-nama-konfig').value = `Sentra Resmi Dinas Pariwisata Kota Palembang (Eps: ${epsHasil}m, MinPts: ${minptsHasil})`;

        document.getElementById('modal-kunci-sentra').classList.remove('hidden');
    }

    function tutupModalKunciSentra() {
        document.getElementById('modal-kunci-sentra').classList.add('hidden');
    }

    // Eksekusi Simpan Pengesahan ke Backend
    function eksekusiKunciSentra() {
        if (!hasilTerakhir) return;

        const eps = Number(hasilTerakhir.parameter_eps_meter);
        const minpts = Number(hasilTerakhir.parameter_minpts);
        const cakupan = normCakupanParam(hasilTerakhir.cakupan_data);

        const namaKonfig = document.getElementById('modal-input-nama-konfig').value.trim() || `Sentra Resmi Dinas Pariwisata (Eps: ${eps}m, MinPts: ${minpts})`;

        const btn = document.getElementById('btn-submit-kunci-resmi');
        const textBtn = document.getElementById('text-btn-kunci-resmi');
        const urlKunci = document.getElementById('map-klaster-pimpinan')?.dataset.urlKunci || '/pimpinan/klaster/kunci';

        if (btn) btn.disabled = true;
        if (textBtn) textBtn.textContent = 'Mengesahkan...';

        fetch(urlKunci, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                parameter_eps: eps,
                parameter_minpts: minpts,
                nama_konfigurasi: namaKonfig,
                cakupan_data: cakupan
            })
        })
        .then(parseJsonResponsePimpinan)
        .then(res => {
            if (btn) btn.disabled = false;
            if (textBtn) textBtn.textContent = 'Sahkan & Kunci Sekarang';

            if (!res.success) {
                alert('Gagal mengesahkan sentra: ' + (res.message || 'Kesalahan server.'));
                return;
            }

            tutupModalKunciSentra();

            // Tampilkan Alert Sukses
            const alertEl = document.getElementById('alert-sukses-kunci');
            const pesanEl = document.getElementById('pesan-sukses-kunci');
            if (alertEl && pesanEl) {
                pesanEl.textContent = res.message;
                alertEl.classList.remove('hidden');
                alertEl.classList.add('flex');
            }

            // Update Banner Status Terkunci di Header
            const iconStatus = document.getElementById('icon-status-aktif');
            if (iconStatus) {
                iconStatus.classList.remove('bg-amber-50', 'text-amber-700');
                iconStatus.classList.add('bg-emerald-50', 'text-emerald-700');
            }
            const textNamaKonfig = document.getElementById('text-nama-konfig-aktif');
            const textParamKonfig = document.getElementById('text-param-konfig-aktif');
            if (textNamaKonfig) {
                textNamaKonfig.textContent = res.data.nama_konfigurasi;
                textNamaKonfig.classList.remove('text-amber-800');
                textNamaKonfig.classList.add('text-slate-900');
            }
            if (textParamKonfig) {
                textParamKonfig.textContent = `ε: ${parseInt(res.data.parameter_eps)}m • MinPts: ${res.data.parameter_minpts} • ${res.data.total_cluster} Sentra`;
                textParamKonfig.className = 'text-[11px] text-emerald-700 font-mono';
            }
        })
        .catch(err => {
            if (btn) btn.disabled = false;
            if (textBtn) textBtn.textContent = 'Sahkan & Kunci Sekarang';
            console.error('Error penguncian sentra:', err);
            alert('Gagal mengesahkan sentra: ' + err.message);
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            tutupModalKunciSentra();
        }
    });
</script>
@endsection
