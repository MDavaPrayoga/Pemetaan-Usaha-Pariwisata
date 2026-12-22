@extends('layouts.app')

@section('title', 'Peta Sebaran Usaha Pariwisata | Kota Palembang')

@section('no-footer', true)

@section('styles')
<!-- Leaflet MarkerCluster CSS -->
<link rel="stylesheet" href="{{ asset('vendor/leaflet/MarkerCluster.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/leaflet/MarkerCluster.Default.css') }}">

<style>
    /* Mengunci layar agar jendela peramban tidak memiliki scrollbar ganda di luar peta */
    html, body {
        height: 100%;
        height: 100dvh;
        overflow: hidden;
    }

    /* Peta selalu membentang penuh 100% mengikuti kontainer kanvas */
    #map-sebaran, #map-choropleth {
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

    /* Custom Leaflet MarkerCluster Styling - Palet Ampera */
    .marker-cluster-small {
        background-color: rgba(254, 226, 226, 0.7);
    }
    .marker-cluster-small div {
        background-color: #8B1E2D;
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        font-size: 12px;
    }
    .marker-cluster-medium {
        background-color: rgba(254, 202, 202, 0.75);
    }
    .marker-cluster-medium div {
        background-color: #741D29;
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        font-size: 13px;
    }
    .marker-cluster-large {
        background-color: rgba(239, 68, 68, 0.3);
    }
    .marker-cluster-large div {
        background-color: #55121B;
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 14px;
    }

    /* Custom popup styling */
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

    /* Custom scrollbar for place directory */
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

    /* Cartographic Clean Label Nama Kecamatan pada Peta Kepadatan */
    .carto-kecamatan-marker {
        background: transparent !important;
        border: none !important;
    }
    .carto-kecamatan-label {
        display: inline-block;
        white-space: nowrap;
        transform: translate(-50%, -50%);
        pointer-events: none;
        user-select: none;
    }
    .carto-kecamatan-label .kecamatan-name {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #0f172a;
        text-shadow: 
            -1.5px -1.5px 0 #ffffff,
             1.5px -1.5px 0 #ffffff,
            -1.5px  1.5px 0 #ffffff,
             1.5px  1.5px 0 #ffffff,
             0 0 4px rgba(255, 255, 255, 0.95),
             0 1px 3px rgba(0, 0, 0, 0.25);
    }
</style>
@endsection

@section('content')
<!-- Hidden Config & Server Data Store (Safe JSON passing) -->
<div id="peta-meta" 
     class="hidden"
     data-initial-query="{{ $initialQuery }}"
     data-initial-kecamatan="{{ $initialKecamatan }}"
     data-initial-kbli="{{ $initialKbli }}"
     data-initial-status="{{ $initialStatus }}"
     data-api-titik-url="{{ url('api/titik-usaha') }}"
     data-geojson-url="{{ asset('geojson/palembang_kecamatan.geojson') }}"
     data-total-verified="{{ $totalUsahaVerified }}">
</div>

<!-- Embedded Server Datasets for Zero-Latency Instant Rendering -->
<script id="server-titik-usaha" type="application/json">
    {!! json_encode($daftarTitikUsaha, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
<script id="server-statistik-kecamatan" type="application/json">
    {!! json_encode($statistikKecamatan, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>

<!-- Secondary Sub-Navbar Toolbar: Clean Light Workspace Theme -->
<div class="bg-white border-b border-slate-200/90 shadow-sm z-30 shrink-0 px-3 sm:px-4 py-2 sm:py-0 sm:h-11 flex flex-wrap sm:flex-nowrap items-center justify-between gap-2">
    
    <!-- Left: Tombol Buka/Tutup Bilah Samping (Desktop & Mobile) -->
    <div class="flex items-center order-1">
        <button id="btn-toggle-sidebar" 
                type="button" 
                title="Buka / Sembunyikan Bilah Samping" 
                aria-label="Buka atau tutup panel filter"
                class="px-2.5 py-1.5 sm:py-1 rounded-lg text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200/90 hover:border-slate-300 transition inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
            <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
            </svg>
            <span id="label-toggle-sidebar" class="hidden sm:inline">Tutup Panel</span>
            <span class="sm:hidden">Filter</span>
        </button>
    </div>

    <!-- Center: Segmented Control Tabs (Mode Switcher) -->
    <div class="flex items-center bg-slate-100 p-0.5 rounded-xl border border-slate-200/80 shadow-inner order-2">
        <!-- Tab 1: Sebaran Titik Usaha -->
        <button id="btn-tab-sebaran" 
                type="button" 
                class="tab-btn px-3 py-1 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition duration-150 bg-ampera-900 text-white shadow-sm cursor-pointer">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="hidden sm:inline">Sebaran Titik Usaha</span>
            <span class="sm:hidden">Sebaran</span>
        </button>

        <!-- Tab 2: Kepadatan per Wilayah (Choropleth) -->
        <button id="btn-tab-choropleth" 
                type="button" 
                class="tab-btn px-3 py-1 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition duration-150 text-slate-600 hover:text-slate-900 hover:bg-white/60 cursor-pointer">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span class="hidden sm:inline">Kepadatan per Wilayah</span>
            <span class="sm:hidden">Kepadatan</span>
        </button>
    </div>

    <!-- Right: Quick Actions (di HP jadi baris ke-2 penuh & seimbang) -->
    <div class="w-full sm:w-auto flex items-center justify-between sm:justify-end gap-1.5 pt-1.5 sm:pt-0 border-t border-slate-100 sm:border-t-0 shrink-0 order-3">
        <div class="flex items-center gap-1.5">
            <!-- Cek Kepadatan Lokasi Saat Ini (GPS / Pilih Peta) -->
            <button id="btn-lokasi-saya"
                    type="button"
                    title="Lihat kepadatan usaha dari lokasi Anda saat ini"
                    class="px-2.5 py-1.5 sm:py-1 rounded-lg text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 hover:bg-blue-100 transition inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    class="px-2.5 py-1.5 sm:py-1 rounded-lg text-xs font-medium text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 hover:text-slate-900 transition inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span class="hidden md:inline">Pusatkan Peta</span>
                <span class="sm:hidden">Pusatkan</span>
            </button>
        </div>

        <!-- Tombol Legenda Khusus HP -->
        <button id="btn-toggle-legend-mobile"
                type="button"
                onclick="toggleLegendMobileSebaran()"
                class="sm:hidden px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200 hover:bg-slate-100 transition inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
            <svg class="w-3.5 h-3.5 text-ampera-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Legenda</span>
        </button>
    </div>

</div>

<!-- Main Interactive Split View Container -->
<div class="flex-1 min-h-0 flex relative overflow-hidden w-full">

    <!-- PANEL TAB 1: SEBARAN TITIK USAHA (Sidebar & Cluster Map)       -->
    <div id="view-tab-sebaran" class="flex-1 flex w-full h-full min-h-0 overflow-hidden">
        
        <!-- Left Sidebar: Filter & Interactive Directory List -->
        <aside id="sidebar-sebaran" 
               class="hidden md:flex w-full md:w-96 lg:w-104 bg-white border-r border-slate-200 flex-col h-full min-h-0 z-40 md:z-20 shrink-0 shadow-xl md:shadow-sm absolute md:relative inset-y-0 left-0 transition-all duration-200">
            
            <!-- Top Controls Box -->
            <div class="p-3.5 border-b border-slate-200 bg-slate-50/70 space-y-2.5 shrink-0">
                
                <!-- Quick KPI Summary Header -->
                <div class="flex items-center justify-between pb-1">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Direktori Usaha Pariwisata</h2>
                        <p class="text-[11px] text-slate-500">
                            <span class="text-emerald-700 font-semibold">{{ number_format($totalUsahaBuka, 0, ',', '.') }} Buka</span> • 
                            <span class="text-rose-700 font-semibold">{{ number_format($totalUsahaTutupPermanen, 0, ',', '.') }} Tutup</span> • 
                            <span class="text-amber-700 font-semibold">{{ number_format($totalUsahaTutupSementara, 0, ',', '.') }} Smt.</span>
                        </p>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="text-[10px] bg-ampera-900/10 text-ampera-900 font-mono font-bold px-2 py-0.5 rounded-full border border-ampera-900/20">
                            {{ number_format($totalUsahaVerified, 0, ',', '.') }} Titik
                        </span>
                        <button type="button"
                                onclick="document.getElementById('btn-toggle-sidebar')?.click()"
                                aria-label="Tutup panel filter"
                                class="md:hidden p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Live Search Box -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input id="input-pencarian-sebaran" 
                           type="text" 
                           value="{{ $initialQuery }}"
                           placeholder="Cari nama usaha, NIB, alamat..." 
                           class="w-full pl-9 pr-8 py-2 text-xs rounded-lg border border-slate-300 bg-white placeholder-slate-400 focus:outline-none focus:border-ampera-900 focus:ring-1 focus:ring-ampera-900 transition">
                    <button id="btn-clear-search" 
                            type="button" 
                            class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-500 hover:text-slate-600 {{ $initialQuery ? '' : 'hidden' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Status Operasional Filter Pills -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1.5 uppercase tracking-wider">Status Operasional</label>
                    <div class="grid grid-cols-4 gap-1">
                        <button type="button" 
                                data-status="all" 
                                class="btn-filter-status text-[11px] py-1 px-1.5 rounded font-medium border text-center transition {{ $initialStatus === 'all' || !$initialStatus ? 'bg-ampera-900 text-white border-ampera-900 font-semibold' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                            Semua
                        </button>
                        <button type="button" 
                                data-status="buka" 
                                class="btn-filter-status text-[11px] py-1 px-1.5 rounded font-medium border text-center transition {{ $initialStatus === 'buka' ? 'bg-ampera-900 text-white border-ampera-900 font-semibold' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                            Buka
                        </button>
                        <button type="button" 
                                data-status="tutup_sementara" 
                                class="btn-filter-status text-[11px] py-1 px-1.5 rounded font-medium border text-center transition {{ $initialStatus === 'tutup_sementara' ? 'bg-ampera-900 text-white border-ampera-900 font-semibold' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                            Sementara
                        </button>
                        <button type="button" 
                                data-status="tutup_permanen" 
                                class="btn-filter-status text-[11px] py-1 px-1.5 rounded font-medium border text-center transition {{ $initialStatus === 'tutup_permanen' ? 'bg-ampera-900 text-white border-ampera-900 font-semibold' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                            Permanen
                        </button>
                    </div>
                </div>

                <!-- Dropdown Sektor & Kecamatan -->
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="select-kbli" class="block text-[11px] font-semibold text-slate-500 mb-1">Kategori Sektor</label>
                        <select id="select-kbli" class="w-full text-xs rounded-lg border border-slate-300 bg-white px-2 py-1.5 focus:border-ampera-900 focus:ring-1 focus:ring-ampera-900 outline-none text-slate-700">
                            <option value="">Semua Sektor Usaha</option>
                            @foreach($daftarKbli as $k)
                                <option value="{{ $k->id_kbli }}" {{ $initialKbli == $k->id_kbli ? 'selected' : '' }}>
                                    {{ $k->judul_kbli }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="select-kecamatan" class="block text-[11px] font-semibold text-slate-500 mb-1">Kecamatan</label>
                        <select id="select-kecamatan" class="w-full text-xs rounded-lg border border-slate-300 bg-white px-2 py-1.5 focus:border-ampera-900 focus:ring-1 focus:ring-ampera-900 outline-none text-slate-700">
                            <option value="">Semua Kecamatan ({{ $daftarKecamatan->count() }})</option>
                            @foreach($daftarKecamatan as $kc)
                                <option value="{{ $kc->id_kecamatan }}" {{ $initialKecamatan == $kc->id_kecamatan ? 'selected' : '' }}>
                                    {{ $kc->nama_kecamatan }} ({{ $kc->total_verified }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Filter Counter & Reset Action -->
                <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-200/80">
                    <span class="text-slate-500">
                        Menampilkan <strong id="count-tampil" class="text-slate-800">0</strong> tempat usaha
                    </span>
                    <button id="btn-reset-filters" type="button" class="text-ampera-900 hover:underline text-[11px] font-semibold">
                        Reset Filter
                    </button>
                </div>

            </div>

            <!-- Scrollable Results Place Directory -->
            <div id="container-daftar-usaha" class="flex-1 min-h-0 overflow-y-auto custom-scrollbar p-3 space-y-2">
                <div id="loading-daftar-usaha" class="py-12 text-center text-slate-500">
                    <svg class="animate-spin w-6 h-6 mx-auto mb-2 text-ampera-900" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="text-xs">Memuat direktori tempat usaha...</p>
                </div>
            </div>

        </aside>

        <!-- Right: Leaflet Map Canvas -->
        <main class="flex-1 relative w-full h-full min-h-0 bg-slate-100 overflow-hidden">
            <div id="map-sebaran"></div>

            <!-- Loading overlay for map operations -->
            <div id="map-loading-indicator" class="hidden absolute top-4 left-4 bg-white/90 backdrop-blur-md border border-slate-300 shadow-lg px-3.5 py-2 rounded-lg z-30 items-center space-x-2 text-xs font-medium text-slate-800">
                <svg class="animate-spin w-4 h-4 text-ampera-900" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Sinkronisasi data spasial...</span>
            </div>

            <!-- Floating Panel: Kepadatan Lokasi Saat Ini (GPS / Pilih Peta) -->
            <div id="panel-kepadatan-lokasi"
                 class="hidden flex-col absolute top-3 left-3 right-3 sm:left-14 sm:right-auto sm:w-80 bg-white/95 backdrop-blur-md border border-slate-200 shadow-xl rounded-xl overflow-hidden z-30 pointer-events-auto"
                 style="max-height: calc(100% - 1.5rem);"></div>

            <!-- Floating Visualization Style Switcher (Kanan Atas di HP & Desktop agar bebas dari tombol zoom kiri) -->
            <div class="absolute top-3 right-3 sm:top-4 sm:right-4 bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-xl rounded-xl p-1 z-20 flex items-center gap-1 text-xs pointer-events-auto">
                <!-- Style 1: Klaster Rapi (Default) -->
                <button type="button" 
                        id="btn-style-klaster"
                        data-style="klaster"
                        title="Tampilkan titik dalam klaster bernomor per zona wilayah"
                        class="btn-vis-style px-2.5 sm:px-3 py-1.5 rounded-lg font-semibold flex items-center gap-1.5 transition duration-150 bg-ampera-900 text-white shadow-sm cursor-pointer">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span class="hidden sm:inline">Klaster Rapi</span>
                    <span class="sm:hidden">Klaster</span>
                </button>

                <!-- Style 2: Titik Halus (Circle Dot Glow) -->
                <button type="button" 
                        id="btn-style-titik"
                        data-style="titik"
                        title="Tampilkan titik lingkaran halus minimalis (tanpa pin besar menumpuk)"
                        class="btn-vis-style px-2.5 sm:px-3 py-1.5 rounded-lg font-semibold flex items-center gap-1.5 transition duration-150 text-slate-600 hover:text-slate-900 hover:bg-slate-100 cursor-pointer">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="7" stroke-width="2" />
                        <circle cx="12" cy="12" r="2.5" fill="currentColor" />
                    </svg>
                    <span class="hidden sm:inline">Titik Halus</span>
                    <span class="sm:hidden">Titik</span>
                </button>
            </div>

            <!-- Map Floating Legend (Bisa dibuka/tutup lewat tombol Legenda di HP, selalu tampil di desktop) -->
            <div id="legend-card-sebaran" class="hidden sm:block absolute bottom-8 right-3 left-3 sm:left-auto sm:bottom-6 sm:right-6 bg-white/95 backdrop-blur-sm border border-slate-200/90 shadow-xl rounded-xl p-3 z-20 text-xs text-slate-700 sm:max-w-xs pointer-events-auto">
                <div class="flex items-center justify-between gap-2 pb-2 mb-2 border-b border-slate-200">
                    <span class="font-bold text-[11px] uppercase tracking-wider text-slate-800">Legenda Peta</span>
                    <div class="flex items-center gap-1.5">
                        <span id="legend-style-badge" class="text-[10px] bg-ampera-900/10 text-ampera-900 font-bold px-1.5 py-0.5 rounded">Klaster</span>
                        <button type="button" onclick="toggleLegendMobileSebaran(false)" aria-label="Tutup legenda" class="sm:hidden p-0.5 rounded text-slate-500 hover:bg-slate-100 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                </div>
                <div id="legend-sebaran-content" class="space-y-1.5 text-[11px]">
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 border border-white shadow-sm shrink-0"></span>
                        <span class="text-slate-700">Buka / Aktif Beroperasi</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500 border border-white shadow-sm shrink-0"></span>
                        <span class="text-slate-700">Tutup Sementara</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500 border border-white shadow-sm shrink-0"></span>
                        <span class="text-slate-700">Tutup Permanen</span>
                    </div>
                    <div class="flex items-center space-x-2 pt-1 border-t border-slate-100">
                        <span class="w-4 h-4 rounded-full bg-ampera-900 border border-white flex items-center justify-center text-[8px] text-white font-bold shrink-0">N</span>
                        <span class="text-slate-500">Klaster Dinamis (Klik untuk zoom)</span>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- PANEL TAB 2: KEPADATAN PER KECAMATAN (Choropleth Peta Tematik) -->
    <div id="view-tab-choropleth" class="hidden flex-1 w-full h-full min-h-0 overflow-hidden">
        
        <!-- Left Sidebar: Ranking Kepadatan 18 Wilayah -->
        <aside id="sidebar-choropleth" class="hidden md:flex w-full md:w-96 lg:w-104 bg-white border-r border-slate-200 flex-col h-full min-h-0 z-40 md:z-20 shrink-0 shadow-xl md:shadow-sm absolute md:relative inset-y-0 left-0 transition-all duration-200">
            <div class="p-3.5 border-b border-slate-200 bg-white shrink-0">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Peringkat Kepadatan Usaha</h2>
                        <p class="text-[11px] text-slate-500">Distribusi {{ number_format($totalUsahaVerified, 0, ',', '.') }} usaha di {{ $daftarKecamatan->count() }} kecamatan</p>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="text-[10px] bg-ampera-900/10 text-ampera-900 font-bold px-2 py-0.5 rounded-full border border-ampera-900/20">{{ $daftarKecamatan->count() }} Wilayah</span>
                        <button type="button"
                                onclick="document.getElementById('btn-toggle-sidebar')?.click()"
                                aria-label="Tutup panel peringkat"
                                class="md:hidden p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- List 18 Kecamatan Ranked by Density -->
            <div id="list-ranking-kecamatan" class="flex-1 min-h-0 overflow-y-auto custom-scrollbar divide-y divide-slate-100 p-2 space-y-1">
                @php
                    $sortedKecamatans = collect($statistikKecamatan)->sortByDesc('total')->values();
                    $maxUsahaKecamatan = max(1, (int) ($sortedKecamatans->max('total') ?? 1));
                @endphp
                @foreach($sortedKecamatans as $idx => $item)
                    <div class="item-kecamatan p-2.5 rounded-lg hover:bg-slate-50 transition cursor-pointer group"
                         data-id-kecamatan="{{ $item['id_kecamatan'] }}">
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center space-x-2">
                                <span class="w-5 h-5 rounded flex items-center justify-center text-[10px] font-bold {{ $idx < 3 ? 'bg-ampera-900 text-white' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $idx + 1 }}
                                </span>
                                <span class="font-bold text-xs text-slate-800 group-hover:text-ampera-900 transition">
                                    {{ $item['nama_kecamatan'] }}
                                </span>
                            </div>
                            <span class="text-xs font-bold font-mono text-slate-900">
                                {{ number_format($item['total'], 0, ',', '.') }} <span class="text-[10px] font-normal text-slate-500">usaha</span>
                            </span>
                        </div>
                        
                        <!-- Progress Bar Kepadatan -->
                        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden mb-1.5">
                            @php
                                $pctBar = round(($item['total'] / $maxUsahaKecamatan) * 100, 1);
                            @endphp
                            <div class="bar-kepadatan h-1.5 rounded-full bg-ampera-900" data-pct="{{ $pctBar }}"></div>
                        </div>

                        <div class="flex items-center justify-between text-[10px] text-slate-500">
                            <span>{{ $item['persentase'] }}% dari total kota</span>
                            <span class="text-emerald-700 font-medium">{{ $item['buka'] }} Buka</span>
                            @if($item['tutup'] > 0)
                                <span class="text-rose-700 font-medium">{{ $item['tutup'] }} Tutup</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>

        <!-- Right: Leaflet Choropleth Map Canvas -->
        <main class="flex-1 relative w-full h-full min-h-0 bg-slate-100 overflow-hidden">
            <div id="map-choropleth"></div>

            <!-- Floating Info Panel on Hover (Top Right, disembunyikan di HP agar peta lega) -->
            <div id="choropleth-info-panel" class="hidden sm:block absolute top-4 right-4 bg-white/95 backdrop-blur-md border border-slate-300 shadow-xl rounded-xl p-4 z-20 max-w-sm pointer-events-auto transition duration-150">
                <div class="text-slate-500 text-xs italic flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Arahkan kursor atau klik wilayah kecamatan untuk melihat profil kepadatan.</span>
                </div>
            </div>

            <!-- Choropleth Legend (Bisa dibuka/tutup lewat tombol Legenda di HP, selalu tampil di desktop) -->
            <div id="legend-card-choropleth" class="hidden sm:block absolute bottom-8 left-3 right-3 sm:right-auto sm:bottom-6 sm:left-6 bg-white/95 backdrop-blur-sm border border-slate-200/90 shadow-xl rounded-xl p-3 z-20 text-xs text-slate-700 sm:max-w-xs pointer-events-auto">
                <div class="flex items-center justify-between gap-2 pb-2 mb-2 border-b border-slate-200">
                    <span class="font-bold text-[11px] uppercase tracking-wider text-slate-800">Skala Kepadatan Usaha</span>
                    <button type="button" onclick="toggleLegendMobileSebaran(false)" aria-label="Tutup legenda" class="sm:hidden p-0.5 rounded text-slate-500 hover:bg-slate-100 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <div class="space-y-1.5 text-[11px]">
                    <div class="flex items-center space-x-2">
                        <span class="w-4 h-3 rounded-sm border border-black/10 shrink-0" style="background-color: #8B1E2D;"></span>
                        <span class="text-slate-700">> 200 Usaha (Sangat Padat)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-4 h-3 rounded-sm border border-black/10 shrink-0" style="background-color: #B32E3F;"></span>
                        <span class="text-slate-700">100 - 200 Usaha (Padat)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-4 h-3 rounded-sm border border-black/10 shrink-0" style="background-color: #D9534F;"></span>
                        <span class="text-slate-700">50 - 100 Usaha (Sedang)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-4 h-3 rounded-sm border border-black/10 shrink-0" style="background-color: #EAA4A4;"></span>
                        <span class="text-slate-700">20 - 50 Usaha (Berkembang)</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-4 h-3 rounded-sm border border-black/10 shrink-0" style="background-color: #F7D6D6;"></span>
                        <span class="text-slate-700">< 20 Usaha (Rendah)</span>
                    </div>
                </div>
            </div>

        </main>
    </div>

</div>
@endsection

@section('scripts')
<!-- Leaflet MarkerCluster Plugin JS -->
<script src="{{ asset('vendor/leaflet/leaflet.markercluster.js') }}"></script>

<script>
    // Palembang default geodetic center & initial zoom
    const PALEMBANG_CENTER = [-2.976073, 104.757833];
    const PALEMBANG_ZOOM = 12;

    // Load static config from DOM safely
    const metaEl = document.getElementById('peta-meta');
    const geojsonUrl = metaEl ? metaEl.dataset.geojsonUrl : '';
    const apiTitikUrl = metaEl ? metaEl.dataset.apiTitikUrl : '';
    const initialQuery = metaEl ? (metaEl.dataset.initialQuery || '') : '';
    const initialKecamatan = metaEl ? (metaEl.dataset.initialKecamatan || '') : '';
    const initialKbli = metaEl ? (metaEl.dataset.initialKbli || '') : '';
    const initialStatus = metaEl ? (metaEl.dataset.initialStatus || 'all') : 'all';

    let dataStatistikKecamatan = {};
    try {
        const statsScript = document.getElementById('server-statistik-kecamatan');
        if (statsScript && statsScript.textContent.trim()) {
            dataStatistikKecamatan = JSON.parse(statsScript.textContent);
        }
    } catch (e) {
        console.error('Gagal membaca data statistik kecamatan:', e);
    }

    // App state
    let semuaDataTitik = [];
    let dataTerfilter = [];
    let mapSebaran = null;
    let clusterGroup = null;
    let circleDotLayer = null;
    let markersById = {};
    let activeTab = 'sebaran';
    let gayaVisualisasiAktif = 'klaster'; // 'klaster' | 'titik'
    let kepadatanLokasiCtrl = null;

    // Choropleth Map State
    let mapChoropleth = null;
    let geojsonLayer = null;
    let rawGeojsonData = null;
    let cartoLabelsLayer = null;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // SVG Marker Icons Generator (Compact & Sharp)
    function createCustomMarkerIcon(status) {
        let color = '#10B981'; // Emerald for Buka
        if (status === 'Tutup Sementara') {
            color = '#F59E0B'; // Amber
        } else if (status === 'Tutup Permanen') {
            color = '#EF4444'; // Red
        }

        const svgHtml = `
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 28" width="20" height="28" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
                <path fill="${color}" stroke="#FFFFFF" stroke-width="1.5" d="M10 0C4.48 0 0 4.48 0 10c0 7 10 18 10 18s10-11 10-18c0-5.52-4.48-10-10-10z"/>
                <circle cx="10" cy="10" r="3.5" fill="#FFFFFF"/>
            </svg>
        `;

        return L.divIcon({
            html: svgHtml,
            className: 'custom-pin-marker',
            iconSize: [20, 28],
            iconAnchor: [10, 28],
            popupAnchor: [0, -26]
        });
    }

    // Initialize Map Sebaran (Tab 1)
    function inisialisasiPetaSebaran() {
        if (mapSebaran || !document.getElementById('map-sebaran')) return;

        mapSebaran = L.map('map-sebaran', {
            center: PALEMBANG_CENTER,
            zoom: PALEMBANG_ZOOM,
            zoomControl: true,
            maxZoom: 19
        });

        // OpenStreetMap Standard Tile Layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors | Dinas Pariwisata Kota Palembang',
            subdomains: ['a', 'b', 'c'],
            maxZoom: 19
        }).addTo(mapSebaran);

        // 1. Marker Cluster Group (Radius 80 agar di level kota tampil rapi berangka per zona)
        if (typeof L.markerClusterGroup === 'function') {
            clusterGroup = L.markerClusterGroup({
                showCoverageOnHover: false,
                maxClusterRadius: 80,
                spiderfyOnMaxZoom: true,
                zoomToBoundsOnClick: true,
                chunkedLoading: true
            });
        } else {
            console.warn('L.markerClusterGroup tidak tersedia, menggunakan L.layerGroup() biasa.');
            clusterGroup = L.layerGroup();
        }

        // 2. Layer Group untuk Titik Halus (Circle Marker Glow)
        circleDotLayer = L.layerGroup();

        // Layer bawaan aktif awal adalah klaster
        mapSebaran.addLayer(clusterGroup);

        setTimeout(() => {
            if (mapSebaran) mapSebaran.invalidateSize();
        }, 150);
        setTimeout(() => {
            if (mapSebaran) mapSebaran.invalidateSize();
        }, 500);
    }

    // Switch visualization style (Klaster Rapi / Titik Halus)
    function gantiGayaVisualisasi(gaya) {
        if (!mapSebaran) return;
        gayaVisualisasiAktif = gaya;

        // Update button states
        document.querySelectorAll('.btn-vis-style').forEach(btn => {
            if (btn.dataset.style === gaya) {
                btn.classList.add('bg-ampera-900', 'text-white', 'shadow-sm');
                btn.classList.remove('text-slate-600', 'hover:text-slate-900', 'hover:bg-slate-100');
            } else {
                btn.classList.remove('bg-ampera-900', 'text-white', 'shadow-sm');
                btn.classList.add('text-slate-600', 'hover:text-slate-900', 'hover:bg-slate-100');
            }
        });

        // Remove all layers first
        if (mapSebaran.hasLayer(clusterGroup)) mapSebaran.removeLayer(clusterGroup);
        if (mapSebaran.hasLayer(circleDotLayer)) mapSebaran.removeLayer(circleDotLayer);

        // Add active layer
        if (gaya === 'titik') {
            mapSebaran.addLayer(circleDotLayer);
        } else {
            mapSebaran.addLayer(clusterGroup);
        }

        updateLegendaSebaran(gaya);
    }

    // Dynamic Legend Updater
    function updateLegendaSebaran(gaya) {
        const badge = document.getElementById('legend-style-badge');
        const content = document.getElementById('legend-sebaran-content');
        if (!content) return;

        if (gaya === 'titik') {
            if (badge) badge.textContent = 'Titik Halus';
            content.innerHTML = `
                <div class="space-y-1.5 text-[11px]">
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 border border-white shadow-sm shrink-0"></span>
                        <span class="text-slate-700">Buka / Aktif Beroperasi</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500 border border-white shadow-sm shrink-0"></span>
                        <span class="text-slate-700">Tutup Sementara</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500 border border-white shadow-sm shrink-0"></span>
                        <span class="text-slate-700">Tutup Permanen</span>
                    </div>
                </div>
            `;
        } else {
            if (badge) badge.textContent = 'Klaster';
            content.innerHTML = `
                <div class="space-y-1.5 text-[11px]">
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 border border-white shadow-sm shrink-0"></span>
                        <span class="text-slate-700">Buka / Aktif Beroperasi</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500 border border-white shadow-sm shrink-0"></span>
                        <span class="text-slate-700">Tutup Sementara</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500 border border-white shadow-sm shrink-0"></span>
                        <span class="text-slate-700">Tutup Permanen</span>
                    </div>
                    <div class="flex items-center space-x-2 pt-1 border-t border-slate-100">
                        <span class="w-4 h-4 rounded-full bg-ampera-900 border border-white flex items-center justify-center text-[8px] text-white font-bold shrink-0">N</span>
                        <span class="text-slate-500">Klaster Dinamis (Klik untuk zoom)</span>
                    </div>
                </div>
            `;
        }
    }

    // Initialize Map Choropleth (Tab 2)
    function inisialisasiPetaChoropleth() {
        if (mapChoropleth || !document.getElementById('map-choropleth')) return;

        mapChoropleth = L.map('map-choropleth', {
            center: PALEMBANG_CENTER,
            zoom: PALEMBANG_ZOOM,
            zoomControl: true,
            maxZoom: 18
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors | Peta Tematik Palembang',
            subdomains: ['a', 'b', 'c'],
            maxZoom: 19
        }).addTo(mapChoropleth);

        muatDataGeojsonKecamatan();

        setTimeout(() => {
            if (mapChoropleth) mapChoropleth.invalidateSize();
        }, 150);
        setTimeout(() => {
            if (mapChoropleth) mapChoropleth.invalidateSize();
        }, 500);
    }

    // Color gradient scale based on total businesses
    function getChoroplethColor(total) {
        if (total > 200) return '#8B1E2D'; // Tier 5: > 200 (Ampera Maroon)
        if (total >= 100) return '#B32E3F'; // Tier 4: 100 - 200
        if (total >= 50) return '#D9534F';  // Tier 3: 50 - 100
        if (total >= 20) return '#EAA4A4';  // Tier 2: 20 - 50
        return '#F7D6D6';                   // Tier 1: < 20
    }

    // Fetch GeoJSON and render polygons
    function muatDataGeojsonKecamatan() {
        if (rawGeojsonData) {
            renderChoroplethLayers(rawGeojsonData);
            return;
        }

        if (!geojsonUrl) return;

        fetch(geojsonUrl)
            .then(res => res.json())
            .then(data => {
                rawGeojsonData = data;
                renderChoroplethLayers(data);
            })
            .catch(err => {
                console.error('Gagal memuat GeoJSON kecamatan:', err);
            });
    }

    function hitungCentroidFeature(feature) {
        let coords = [];
        const geom = feature.geometry;
        if (geom.type === 'Polygon') {
            coords = geom.coordinates[0];
        } else if (geom.type === 'MultiPolygon') {
            let maxCount = 0;
            for (const poly of geom.coordinates) {
                if (poly[0].length > maxCount) {
                    maxCount = poly[0].length;
                    coords = poly[0];
                }
            }
        }
        let sumLat = 0, sumLng = 0, n = coords.length;
        for (const pt of coords) {
            sumLng += pt[0];
            sumLat += pt[1];
        }
        return n > 0 ? [sumLat / n, sumLng / n] : null;
    }

    // Titik pusat (visual centroid) terkalibrasi presisi untuk 18 kecamatan Kota Palembang
    const KECAMATAN_CALIBRATED_CENTROIDS = {
        1: [-2.942, 104.704], // Alang-Alang Lebar
        2: [-2.987, 104.753], // Bukit Kecil
        3: [-3.001, 104.686], // Gandus
        4: [-2.978, 104.720], // Ilir Barat I
        5: [-2.998, 104.745], // Ilir Barat II
        6: [-2.968, 104.748], // Ilir Timur I
        7: [-2.968, 104.795], // Ilir Timur II
        8: [-2.955, 104.768], // Ilir Timur III
        9: [-3.015, 104.775], // Jakabaring
        10: [-2.961, 104.816], // Kalidoni
        11: [-2.952, 104.748], // Kemuning
        12: [-3.045, 104.720], // Kertapati
        13: [-3.018, 104.810], // Plaju
        14: [-2.922, 104.782], // Sako
        15: [-3.006, 104.763], // Seberang Ulu I
        16: [-3.001, 104.786], // Seberang Ulu II
        17: [-2.942, 104.819], // Sematang Borang
        18: [-2.915, 104.735]  // Sukarami
    };

    function renderChoroplethLayers(geojson) {
        if (geojsonLayer && mapChoropleth) {
            mapChoropleth.removeLayer(geojsonLayer);
        }
        if (cartoLabelsLayer && mapChoropleth) {
            mapChoropleth.removeLayer(cartoLabelsLayer);
        }
        cartoLabelsLayer = L.layerGroup();

        geojsonLayer = L.geoJSON(geojson, {
            style: function(feature) {
                const idKec = feature.properties.id_kecamatan;
                const stats = dataStatistikKecamatan[idKec] || { total: 0 };
                const color = getChoroplethColor(stats.total);

                return {
                    fillColor: color,
                    weight: 2,
                    opacity: 1,
                    color: '#FFFFFF',
                    fillOpacity: 0.82
                };
            },
            onEachFeature: function(feature, layer) {
                const idKec = feature.properties.id_kecamatan;
                const stats = dataStatistikKecamatan[idKec] || {
                    id_kecamatan: idKec,
                    nama_kecamatan: feature.properties.nama_kecamatan || 'Kecamatan',
                    total: 0,
                    persentase: 0,
                    buka: 0,
                    tutup: 0,
                    tutup_permanen: 0,
                    tutup_sementara: 0,
                    sektor: {}
                };

                // Label kartografi murni tepat di tengah wilayah tanpa kartu kotak tebal
                const centroid = KECAMATAN_CALIBRATED_CENTROIDS[idKec] || hitungCentroidFeature(feature);
                if (centroid) {
                    const labelMarker = L.marker(centroid, {
                        icon: L.divIcon({
                            className: 'carto-kecamatan-marker',
                            html: `
                                <div class="carto-kecamatan-label select-none pointer-events-none text-center">
                                    <span class="kecamatan-name">${escapeHtml(stats.nama_kecamatan)}</span>
                                </div>
                            `,
                            iconSize: [0, 0],
                            iconAnchor: [0, 0]
                        }),
                        interactive: false,
                        zIndexOffset: 1000
                    });
                    cartoLabelsLayer.addLayer(labelMarker);
                }

                layer.on({
                    mouseover: function(e) {
                        const l = e.target;
                        l.setStyle({
                            weight: 3.5,
                            color: '#741D29',
                            fillOpacity: 0.95
                        });
                        l.bringToFront();
                        updateChoroplethInfo(stats);
                    },
                    mouseout: function(e) {
                        if (geojsonLayer) geojsonLayer.resetStyle(e.target);
                    },
                    click: function(e) {
                        // Tidak memanggil fitBounds agar peta tidak melompat/bergerak saat diklik
                        updateChoroplethInfo(stats, true);
                    }
                });
            }
        }).addTo(mapChoropleth);

        cartoLabelsLayer.addTo(mapChoropleth);

        // Otomatis pusatkan seluruh 18 kecamatan Kota Palembang
        try {
            const bounds = geojsonLayer.getBounds();
            if (bounds && bounds.isValid()) {
                mapChoropleth.fitBounds(bounds, { padding: [20, 20] });
            }
        } catch (e) {
            // ignore
        }
    }

    // Update floating info panel in Tab 2
    function updateChoroplethInfo(stats, isClick = false) {
        const panel = document.getElementById('choropleth-info-panel');
        if (!panel) return;

        let sektorHtml = '';
        if (stats.sektor && Object.keys(stats.sektor).length > 0) {
            const topSektors = Object.entries(stats.sektor).slice(0, 3);
            sektorHtml = topSektors.map(([name, count]) => `
                <div class="flex items-center justify-between text-[11px] text-slate-600 py-0.5">
                    <span class="truncate max-w-[190px]">${escapeHtml(name)}</span>
                    <span class="font-bold text-slate-800 font-mono">${escapeHtml(count)}</span>
                </div>
            `).join('');
        } else {
            sektorHtml = '<p class="text-[11px] text-slate-500 italic">Belum ada rincian sektor.</p>';
        }

        panel.innerHTML = `
            <div class="space-y-3">
                <div class="flex items-start justify-between border-b border-slate-200 pb-2">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-ampera-900 bg-ampera-900/10 px-2 py-0.5 rounded">Wilayah Kecamatan</span>
                        <h3 class="font-bold text-base text-slate-900 mt-1">${escapeHtml(stats.nama_kecamatan)}</h3>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="font-mono text-sm font-bold text-ampera-900 bg-ampera-900/10 border border-ampera-900/20 px-2.5 py-1 rounded-lg">
                            ${Number(stats.total) || 0} <span class="text-[10px] font-normal text-slate-600">usaha</span>
                        </span>
                        <button type="button" 
                                onclick="tutupChoroplethInfo()" 
                                title="Tutup info wilayah" 
                                class="p-1 rounded-md text-slate-500 hover:text-slate-600 hover:bg-slate-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-1.5 text-center">
                    <div class="p-2 bg-slate-50 rounded-lg border border-slate-100">
                        <div class="text-[10px] text-slate-500">Porsi Kota</div>
                        <div class="text-xs font-bold text-slate-800 font-mono mt-0.5">${escapeHtml(stats.persentase)}%</div>
                    </div>
                    <div class="p-2 bg-emerald-50 rounded-lg border border-emerald-100">
                        <div class="text-[10px] text-emerald-700">Aktif Buka</div>
                        <div class="text-xs font-bold text-emerald-800 font-mono mt-0.5">${Number(stats.buka) || 0}</div>
                    </div>
                    <div class="p-2 bg-rose-50 rounded-lg border border-rose-100">
                        <div class="text-[10px] text-rose-700">Tutup</div>
                        <div class="text-xs font-bold text-rose-800 font-mono mt-0.5">${Number(stats.tutup) || 0}</div>
                    </div>
                </div>

                <div>
                    <div class="text-[11px] font-semibold text-slate-700 mb-1">Komposisi Sektor Teratas:</div>
                    <div class="bg-slate-50 p-2 rounded-lg border border-slate-100 divide-y divide-slate-100">
                        ${sektorHtml}
                    </div>
                </div>

                <button type="button" 
                        onclick="alihkanKeTabSebaranFilter(${Number(stats.id_kecamatan) || 0})"
                        class="w-full bg-ampera-900 hover:bg-ampera-800 text-white text-xs font-semibold py-2 px-3 rounded-lg shadow-sm transition flex items-center justify-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span>Telusuri ${stats.total} Usaha di Peta Sebaran</span>
                </button>
            </div>
        `;
    }

    // Dismiss info panel and restore placeholder instruction
    window.tutupChoroplethInfo = function() {
        const panel = document.getElementById('choropleth-info-panel');
        if (panel) {
            panel.innerHTML = `
                <div class="text-slate-500 text-xs italic flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Arahkan kursor atau klik wilayah kecamatan untuk melihat profil kepadatan.</span>
                </div>
            `;
        }
    };

    // Switch from Tab 2 to Tab 1 with a specific kecamatan filtered
    window.alihkanKeTabSebaranFilter = function(idKecamatan) {
        document.getElementById('select-kecamatan').value = idKecamatan;
        document.getElementById('btn-tab-sebaran').click();
        terapkanFilterDanRender();
    };

    // Load points data: Pre-loaded from server script tag with AJAX fallback
    function muatSemuaTitik() {
        const loadingIndicator = document.getElementById('map-loading-indicator');
        
        // 1. Cek data bawaan server (zero network latency)
        const serverDataScript = document.getElementById('server-titik-usaha');
        if (serverDataScript && serverDataScript.textContent.trim()) {
            try {
                semuaDataTitik = JSON.parse(serverDataScript.textContent);
                if (Array.isArray(semuaDataTitik) && semuaDataTitik.length > 0) {
                    terapkanFilterDanRender();
                    return;
                }
            } catch (err) {
                console.warn('Gagal membaca data titik tersemat, mencoba memuat via AJAX:', err);
            }
        }

        // 2. Fallback AJAX fetch
        if (loadingIndicator) {
            loadingIndicator.classList.remove('hidden');
            loadingIndicator.classList.add('flex');
        }

        const fetchUrl = (apiTitikUrl || '/api/titik-usaha') + '?status_operasional=all';

        fetch(fetchUrl)
            .then(res => {
                if (!res.ok) throw new Error(`HTTP ${res.status}: Gagal menghubungi endpoint`);
                return res.json();
            })
            .then(res => {
                if (loadingIndicator) {
                    loadingIndicator.classList.add('hidden');
                    loadingIndicator.classList.remove('flex');
                }
                semuaDataTitik = res.data || [];
                terapkanFilterDanRender();
            })
            .catch(err => {
                if (loadingIndicator) {
                    loadingIndicator.classList.add('hidden');
                    loadingIndicator.classList.remove('flex');
                }
                console.error('Gagal memuat titik usaha:', err);
                const container = document.getElementById('container-daftar-usaha');
                if (container) {
                    container.innerHTML = `
                        <div class="p-6 text-center text-rose-500 text-xs">
                            <p class="font-bold">Gagal memuat data titik usaha</p>
                            <p class="mt-1 text-slate-500">${err.message}</p>
                            <button onclick="location.reload()" class="mt-3 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md font-semibold">
                                Muat Ulang Halaman
                            </button>
                        </div>
                    `;
                }
            });
    }

    // Apply filters and render both list and markers
    function terapkanFilterDanRender() {
        const query = (document.getElementById('input-pencarian-sebaran').value || '').toLowerCase().trim();
        const idKbli = document.getElementById('select-kbli').value;
        const idKecamatan = document.getElementById('select-kecamatan').value;

        // Current status filter from active button
        const activeStatusBtn = document.querySelector('.btn-filter-status.bg-ampera-900');
        const statusFilter = activeStatusBtn ? activeStatusBtn.dataset.status : 'all';

        dataTerfilter = semuaDataTitik.filter(item => {
            // Status filter
            if (statusFilter === 'buka' && item.status_operasional !== 'Buka') return false;
            if (statusFilter === 'tutup_permanen' && item.status_operasional !== 'Tutup Permanen') return false;
            if (statusFilter === 'tutup_sementara' && item.status_operasional !== 'Tutup Sementara') return false;

            // KBLI filter
            if (idKbli && item.id_kbli != idKbli) return false;

            // Kecamatan filter
            if (idKecamatan && item.id_kecamatan != idKecamatan) return false;

            // Query filter
            if (query) {
                const matchNama = (item.nama_usaha || '').toLowerCase().includes(query);
                const matchProyek = (item.nama_proyek || '').toLowerCase().includes(query);
                const matchPerusahaan = (item.nama_perusahaan || '').toLowerCase().includes(query);
                const matchNib = (item.nib || '').toLowerCase().includes(query);
                const matchAlamat = (item.alamat || '').toLowerCase().includes(query);
                const matchKecamatan = (item.nama_kecamatan || '').toLowerCase().includes(query);
                if (!matchNama && !matchProyek && !matchPerusahaan && !matchNib && !matchAlamat && !matchKecamatan) {
                    return false;
                }
            }

            return true;
        });

        // Update count indicator
        const countEl = document.getElementById('count-tampil');
        if (countEl) countEl.textContent = Number(dataTerfilter.length).toLocaleString('id-ID');

        // Render markers on map
        renderMarkersPeta();

        // Render scrollable place directory list
        renderDaftarTempatUsaha();

        if (kepadatanLokasiCtrl) {
            kepadatanLokasiCtrl.refresh();
        }
    }

    // Render Markers into Layers (Cluster and Circle Dots)
    function renderMarkersPeta() {
        if (!clusterGroup || !circleDotLayer) return;

        clusterGroup.clearLayers();
        circleDotLayer.clearLayers();
        markersById = {};
        window.semuaTitikUsahaById = {};

        const clusterMarkers = [];

        dataTerfilter.forEach(item => {
            window.semuaTitikUsahaById[item.id_usaha] = item;
            const icon = createCustomMarkerIcon(item.status_operasional);
            const marker = L.marker([item.latitude, item.longitude], { icon: icon });

            let dotColor = '#10B981'; // Emerald
            let statusBadge = '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Buka</span>';
            if (item.status_operasional === 'Tutup Sementara') {
                dotColor = '#F59E0B';
                statusBadge = '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Tutup Sementara</span>';
            } else if (item.status_operasional === 'Tutup Permanen') {
                dotColor = '#EF4444';
                statusBadge = '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">Tutup Permanen</span>';
            }

            // Circle marker for minimal dot density mode
            const circleMarker = L.circleMarker([item.latitude, item.longitude], {
                radius: 6,
                fillColor: dotColor,
                color: '#FFFFFF',
                weight: 1.5,
                opacity: 1,
                fillOpacity: 0.9
            });

            const gmapsUrl = `https://www.google.com/maps/dir/?api=1&destination=${item.latitude},${item.longitude}`;

            const popupHtml = `
                <div class="p-3.5 max-w-xs space-y-2">
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 font-mono">NIB: ${escapeHtml(item.nib || '-')}</span>
                        ${statusBadge}
                    </div>

                    <div>
                        <h4 class="font-bold text-sm text-slate-900 leading-snug">${escapeHtml(item.nama_usaha)}</h4>
                        ${item.nama_perusahaan && item.nama_perusahaan !== item.nama_usaha ? `<p class="text-[11px] text-slate-500 mt-0.5">${escapeHtml(item.nama_perusahaan)}</p>` : ''}
                    </div>

                    <div class="space-y-1 text-xs text-slate-600">
                        <div class="inline-block bg-slate-100 text-slate-700 text-[10px] font-medium px-2 py-0.5 rounded">
                            ${escapeHtml(item.judul_kbli)} (${escapeHtml(item.kode_kbli)})
                        </div>
                        <p class="text-slate-500 text-[11px] leading-relaxed">
                            <span class="font-semibold text-slate-700">Kecamatan:</span> ${escapeHtml(item.nama_kecamatan)}
                        </p>
                        <p class="text-slate-500 text-[11px] leading-relaxed line-clamp-2" title="${escapeHtml(item.alamat || '-')}">
                            <span class="font-semibold text-slate-700">Alamat:</span> ${escapeHtml(item.alamat || '-')}
                        </p>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[10px] text-slate-500 font-mono">${item.latitude.toFixed(5)}, ${item.longitude.toFixed(5)}</span>
                        <a href="${gmapsUrl}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center space-x-1 text-[11px] font-semibold text-ampera-900 hover:text-ampera-800 hover:underline">
                            <span>Petunjuk Arah</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>

                    <div class="pt-1.5 border-t border-slate-100">
                        <button type="button" 
                                onclick="pemicuLaporUsahaDariPeta(${item.id_usaha})" 
                                class="w-full py-1.5 px-2.5 rounded-lg text-[11px] font-bold text-rose-700 bg-rose-50 hover:bg-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 flex items-center justify-center space-x-1.5 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>Lapor Pembaruan Data Usaha</span>
                        </button>
                    </div>
                </div>
            `;

            marker.bindPopup(popupHtml);
            circleMarker.bindPopup(popupHtml);

            clusterMarkers.push(marker);
            circleDotLayer.addLayer(circleMarker);

            markersById[item.id_usaha] = {
                marker: marker,
                circle: circleMarker
            };
        });

        if (typeof clusterGroup.addLayers === 'function') {
            clusterGroup.addLayers(clusterMarkers);
        } else {
            clusterMarkers.forEach(m => clusterGroup.addLayer(m));
        }

        // Apply active layer on map
        gantiGayaVisualisasi(gayaVisualisasiAktif);

        // Fit map bounds to markers (on initial load and whenever filtered)
        if (dataTerfilter.length > 0 && mapSebaran) {
            try {
                const bounds = clusterGroup.getBounds();
                if (bounds && bounds.isValid()) {
                    mapSebaran.fitBounds(bounds, { padding: [30, 30] });
                }
            } catch (e) {
                // Ignore bounds error
            }
        }
    }

    // Render Left Place Directory List
    function renderDaftarTempatUsaha() {
        const container = document.getElementById('container-daftar-usaha');
        if (!container) return;

        if (dataTerfilter.length === 0) {
            container.innerHTML = `
                <div class="py-12 px-4 text-center">
                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-slate-800">Tidak ada usaha yang sesuai</p>
                    <p class="text-xs text-slate-500 mt-1">Coba gunakan kata kunci lain atau setel ulang filter.</p>
                    <button type="button" 
                            onclick="document.getElementById('btn-reset-filters').click()" 
                            class="mt-3 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700 transition">
                        Setel Ulang Filter
                    </button>
                </div>
            `;
            return;
        }

        // Display up to 80 items
        const displayed = dataTerfilter.slice(0, 80);

        let html = '';
        displayed.forEach(item => {
            let statusPill = '<span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span><span class="text-emerald-700 font-semibold">Buka</span>';
            if (item.status_operasional === 'Tutup Sementara') {
                statusPill = '<span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span><span class="text-amber-700 font-semibold">Sementara</span>';
            } else if (item.status_operasional === 'Tutup Permanen') {
                statusPill = '<span class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span><span class="text-rose-700 font-semibold">Tutup</span>';
            }

            html += `
                <div class="card-usaha p-3 bg-white rounded-xl border border-slate-200 hover:border-ampera-900/50 hover:shadow-md transition duration-150 cursor-pointer group"
                     data-id-usaha="${item.id_usaha}">
                    
                    <div class="flex items-center justify-between mb-1">
                        <span class="inline-flex items-center space-x-1.5 text-[10px]">
                            ${statusPill}
                        </span>
                        <span class="text-[10px] text-slate-500 font-mono">${escapeHtml(item.nama_kecamatan)}</span>
                    </div>

                    <h4 class="font-bold text-xs text-slate-900 group-hover:text-ampera-900 transition leading-snug line-clamp-1">
                        ${escapeHtml(item.nama_usaha)}
                    </h4>

                    <div class="mt-1.5 flex items-center space-x-1 text-[10px] text-slate-500">
                        <span class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-700 truncate max-w-[200px]">${escapeHtml(item.judul_kbli)}</span>
                    </div>

                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">${escapeHtml(item.alamat || '-')}</p>

                    <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between">
                        <button type="button" 
                                onclick="event.stopPropagation(); pemicuLaporUsahaDariPeta(${item.id_usaha})" 
                                title="Lapor Pembaruan Data Usaha" 
                                class="inline-flex items-center space-x-1 text-[10px] font-bold text-rose-700 hover:text-white bg-rose-50 hover:bg-rose-600 border border-rose-200 hover:border-rose-600 px-2 py-0.5 rounded transition cursor-pointer">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>Lapor</span>
                        </button>
                        <button type="button" 
                                class="btn-focus-usaha inline-flex items-center space-x-1 text-[11px] font-semibold text-ampera-900 group-hover:underline"
                                data-id="${item.id_usaha}"
                                data-lat="${item.latitude}"
                                data-lng="${item.longitude}">
                            <span>Fokus Peta</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>

                </div>
            `;
        });

        if (dataTerfilter.length > 80) {
            html += `
                <div class="p-3 text-center text-xs text-slate-500 bg-slate-50 rounded-lg border border-slate-200">
                    Menampilkan 80 dari ${dataTerfilter.length} hasil. Persempit pencarian atau pilih kecamatan untuk melihat tempat spesifik.
                </div>
            `;
        }

        container.innerHTML = html;

        // Attach click listeners to cards
        container.querySelectorAll('.card-usaha').forEach(card => {
            card.addEventListener('click', function(e) {
                const idUsaha = this.dataset.idUsaha;
                fokusKeTitikUsaha(idUsaha);
            });
        });
    }

    // Fly map to a specific business marker and open its popup
    function fokusKeTitikUsaha(idUsaha) {
        const item = semuaDataTitik.find(x => x.id_usaha == idUsaha);
        if (!item || !mapSebaran) return;

        // Di layar ponsel, tutup panel otomatis saat titik dipilih agar pengguna langsung melihat peta
        if (window.innerWidth < 768) {
            const sbEl = document.getElementById('sidebar-sebaran');
            const lblEl = document.getElementById('label-toggle-sidebar');
            if (sbEl) {
                sbEl.classList.add('hidden');
                sbEl.classList.remove('flex', 'md:flex');
            }
            if (lblEl) {
                lblEl.textContent = 'Buka Panel';
            }
            setTimeout(() => {
                if (mapSebaran) mapSebaran.invalidateSize();
            }, 100);
        }

        mapSebaran.flyTo([item.latitude, item.longitude], 17, {
            duration: 1.2
        });

        setTimeout(() => {
            const mObj = markersById[idUsaha];
            if (!mObj) return;

            if (gayaVisualisasiAktif === 'klaster') {
                const marker = mObj.marker || mObj;
                if (clusterGroup && typeof clusterGroup.zoomToShowLayer === 'function') {
                    clusterGroup.zoomToShowLayer(marker, () => {
                        marker.openPopup();
                    });
                } else {
                    marker.openPopup();
                }
            } else {
                const circle = mObj.circle || mObj;
                if (circle && typeof circle.openPopup === 'function') {
                    circle.openPopup();
                }
            }
        }, 1300);
    }

    // Toggle legenda peta khusus layar HP
    function toggleLegendMobileSebaran(forceState) {
        const cardSebaran = document.getElementById('legend-card-sebaran');
        const cardChoropleth = document.getElementById('legend-card-choropleth');
        if (forceState === false) {
            [cardSebaran, cardChoropleth].forEach(el => {
                if (el) {
                    el.classList.add('hidden');
                    el.classList.remove('block');
                }
            });
            return;
        }
        const card = (typeof activeTab !== 'undefined' && activeTab === 'choropleth')
            ? cardChoropleth
            : cardSebaran;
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

    // Set up DOM events
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Inisialisasi Peta
        inisialisasiPetaSebaran();
        
        // 2. Muat Titik Usaha
        muatSemuaTitik();

        // 3. Setel lebar bar kepadatan kecamatan secara dinamis
        document.querySelectorAll('.bar-kepadatan').forEach(el => {
            el.style.width = (el.dataset.pct || 0) + '%';
        });

        // Style Switcher Buttons (Klaster Rapi / Titik Halus)
        document.querySelectorAll('.btn-vis-style').forEach(btn => {
            btn.addEventListener('click', function() {
                const style = this.dataset.style;
                gantiGayaVisualisasi(style);
            });
        });

        // 4. Pastikan peta menghitung ulang ukuran kanvas setelah DOM stabil
        setTimeout(() => {
            if (mapSebaran) {
                mapSebaran.invalidateSize();
                if (clusterGroup && typeof clusterGroup.getBounds === 'function' && clusterGroup.getLayers().length > 0) {
                    const bounds = clusterGroup.getBounds();
                    if (bounds && bounds.isValid()) {
                        mapSebaran.fitBounds(bounds, { padding: [30, 30] });
                    }
                }
            }
        }, 300);

        // Mode Switcher Tabs
        const btnTabSebaran = document.getElementById('btn-tab-sebaran');
        const btnTabChoropleth = document.getElementById('btn-tab-choropleth');
        const viewTabSebaran = document.getElementById('view-tab-sebaran');
        const viewTabChoropleth = document.getElementById('view-tab-choropleth');

        btnTabSebaran.addEventListener('click', function() {
            activeTab = 'sebaran';
            btnTabSebaran.classList.add('bg-ampera-900', 'text-white', 'shadow-sm');
            btnTabSebaran.classList.remove('text-slate-600', 'hover:text-slate-900', 'hover:bg-white/60');

            btnTabChoropleth.classList.remove('bg-ampera-900', 'text-white', 'shadow-sm');
            btnTabChoropleth.classList.add('text-slate-600', 'hover:text-slate-900', 'hover:bg-white/60');

            viewTabSebaran.classList.remove('hidden');
            viewTabSebaran.classList.add('flex');
            viewTabChoropleth.classList.add('hidden');
            viewTabChoropleth.classList.remove('flex');

            if (typeof perbaruiStatusSidebar === 'function') perbaruiStatusSidebar();
            toggleLegendMobileSebaran(false);

            if (mapSebaran) {
                setTimeout(() => mapSebaran.invalidateSize(), 150);
            }
        });

        btnTabChoropleth.addEventListener('click', function() {
            activeTab = 'choropleth';
            btnTabChoropleth.classList.add('bg-ampera-900', 'text-white', 'shadow-sm');
            btnTabChoropleth.classList.remove('text-slate-600', 'hover:text-slate-900', 'hover:bg-white/60');

            btnTabSebaran.classList.remove('bg-ampera-900', 'text-white', 'shadow-sm');
            btnTabSebaran.classList.add('text-slate-600', 'hover:text-slate-900', 'hover:bg-white/60');

            viewTabChoropleth.classList.remove('hidden');
            viewTabChoropleth.classList.add('flex');
            viewTabSebaran.classList.add('hidden');
            viewTabSebaran.classList.remove('flex');

            if (typeof perbaruiStatusSidebar === 'function') perbaruiStatusSidebar();
            document.getElementById('legend-card-sebaran')?.classList.add('hidden');
            document.getElementById('legend-card-sebaran')?.classList.remove('block');

            inisialisasiPetaChoropleth();
            if (mapChoropleth) {
                setTimeout(() => mapChoropleth.invalidateSize(), 150);
            }
        });

        // Search Input with debounce
        const searchInput = document.getElementById('input-pencarian-sebaran');
        const clearBtn = document.getElementById('btn-clear-search');
        let debounceTimer = null;

        searchInput.addEventListener('input', function() {
            if (clearBtn) {
                if (this.value.length > 0) {
                    clearBtn.classList.remove('hidden');
                } else {
                    clearBtn.classList.add('hidden');
                }
            }

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                terapkanFilterDanRender();
            }, 250);
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                clearBtn.classList.add('hidden');
                terapkanFilterDanRender();
            });
        }

        // Status Operasional Button Group
        const statusBtns = document.querySelectorAll('.btn-filter-status');
        statusBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                statusBtns.forEach(b => {
                    b.classList.remove('bg-ampera-900', 'text-white', 'border-ampera-900', 'font-semibold');
                    b.classList.add('bg-white', 'text-slate-600', 'border-slate-200');
                });
                this.classList.add('bg-ampera-900', 'text-white', 'border-ampera-900', 'font-semibold');
                this.classList.remove('bg-white', 'text-slate-600', 'border-slate-200');
                terapkanFilterDanRender();
            });
        });

        // Dropdown Filters
        document.getElementById('select-kbli').addEventListener('change', terapkanFilterDanRender);
        document.getElementById('select-kecamatan').addEventListener('change', terapkanFilterDanRender);

        // Reset Filter Action
        document.getElementById('btn-reset-filters').addEventListener('click', function() {
            searchInput.value = '';
            if (clearBtn) clearBtn.classList.add('hidden');
            document.getElementById('select-kbli').value = '';
            document.getElementById('select-kecamatan').value = '';

            statusBtns.forEach(b => {
                if (b.dataset.status === 'all') {
                    b.classList.add('bg-ampera-900', 'text-white', 'border-ampera-900', 'font-semibold');
                    b.classList.remove('bg-white', 'text-slate-600', 'border-slate-200');
                } else {
                    b.classList.remove('bg-ampera-900', 'text-white', 'border-ampera-900', 'font-semibold');
                    b.classList.add('bg-white', 'text-slate-600', 'border-slate-200');
                }
            });

            terapkanFilterDanRender();
            if (mapSebaran) {
                mapSebaran.flyTo(PALEMBANG_CENTER, PALEMBANG_ZOOM);
            }
        });

        // Recenter Map Button
        document.getElementById('btn-recenter-map').addEventListener('click', function() {
            if (activeTab === 'sebaran' && mapSebaran) {
                mapSebaran.flyTo(PALEMBANG_CENTER, PALEMBANG_ZOOM);
            } else if (activeTab === 'choropleth' && mapChoropleth) {
                const bounds = geojsonLayer ? geojsonLayer.getBounds() : null;
                if (bounds && bounds.isValid()) {
                    mapChoropleth.flyToBounds(bounds, { padding: [20, 20] });
                } else {
                    mapChoropleth.flyTo(PALEMBANG_CENTER, PALEMBANG_ZOOM);
                }
            }
        });

        // Toggle Sidebar Action (Desktop & Mobile)
        const toggleSidebarBtn = document.getElementById('btn-toggle-sidebar');
        const sidebarSebaran = document.getElementById('sidebar-sebaran');
        const sidebarChoropleth = document.getElementById('sidebar-choropleth');
        const labelToggleSidebar = document.getElementById('label-toggle-sidebar');

        function setSidebarElementVisible(el, visible) {
            if (!el) return;
            if (visible) {
                el.classList.remove('hidden');
                el.classList.add('flex');
            } else {
                el.classList.add('hidden');
                el.classList.remove('flex', 'md:flex');
            }
        }

        function perbaruiStatusSidebar() {
            const currentSidebar = activeTab === 'sebaran' ? sidebarSebaran : sidebarChoropleth;
            if (!currentSidebar) return;
            const isHidden = currentSidebar.classList.contains('hidden');
            if (labelToggleSidebar) {
                labelToggleSidebar.textContent = isHidden ? 'Buka Panel' : 'Tutup Panel';
            }
            setTimeout(() => {
                if (activeTab === 'sebaran' && mapSebaran) mapSebaran.invalidateSize();
                if (activeTab === 'choropleth' && mapChoropleth) mapChoropleth.invalidateSize();
            }, 100);
        }

        if (toggleSidebarBtn) {
            toggleSidebarBtn.addEventListener('click', function() {
                const currentSidebar = activeTab === 'sebaran' ? sidebarSebaran : sidebarChoropleth;
                if (currentSidebar) {
                    const shouldShow = currentSidebar.classList.contains('hidden');
                    setSidebarElementVisible(currentSidebar, shouldShow);
                }
                perbaruiStatusSidebar();
            });
        }

        // Set status awal: di layar ponsel tutup panel secara default agar peta langsung tampak
        const isDesktopViewport = window.innerWidth >= 768;
        setSidebarElementVisible(sidebarSebaran, isDesktopViewport);
        setSidebarElementVisible(sidebarChoropleth, isDesktopViewport);
        perbaruiStatusSidebar();

        // Pemantau perubahan ukuran layar seketika (rotasi HP & resize responsif tanpa perlu refresh)
        let mapResizeTimer;
        let lastWidth = window.innerWidth;
        window.addEventListener('resize', function () {
            clearTimeout(mapResizeTimer);
            mapResizeTimer = setTimeout(() => {
                const newWidth = window.innerWidth;
                const crossedBreakpoint = (lastWidth < 768 && newWidth >= 768) || (lastWidth >= 768 && newWidth < 768);
                lastWidth = newWidth;

                if (crossedBreakpoint) {
                    const showOnViewport = newWidth >= 768;
                    setSidebarElementVisible(sidebarSebaran, showOnViewport);
                    setSidebarElementVisible(sidebarChoropleth, showOnViewport);
                    perbaruiStatusSidebar();
                }

                if (activeTab === 'sebaran' && mapSebaran) mapSebaran.invalidateSize();
                if (activeTab === 'choropleth' && mapChoropleth) mapChoropleth.invalidateSize();
            }, 80);
        });

        // Click row in Choropleth ranking list
        document.querySelectorAll('.item-kecamatan').forEach(item => {
            item.addEventListener('click', function() {
                if (window.innerWidth < 768 && sidebarChoropleth) {
                    setSidebarElementVisible(sidebarChoropleth, false);
                    perbaruiStatusSidebar();
                }

                const idKec = this.dataset.idKecamatan;
                if (!geojsonLayer || !mapChoropleth) return;

                geojsonLayer.eachLayer(layer => {
                    if (layer.feature && layer.feature.properties.id_kecamatan == idKec) {
                        // Highlight poligon & buka info wilayah tanpa melompatkan posisi peta
                        layer.fire('mouseover');
                        layer.fire('click');
                    }
                });
            });
        });

        // Trigger buka modal lapor usaha dari popup peta atau sidebar
        window.pemicuLaporUsahaDariPeta = function(idUsaha) {
            const item = window.semuaTitikUsahaById ? window.semuaTitikUsahaById[idUsaha] : null;
            if (item && window.bukaModalLaporUsaha) {
                window.bukaModalLaporUsaha(item.id_usaha, item.nama_usaha, item.alamat);
            }
        };

        // Inisialisasi fitur deteksi kepadatan dari lokasi pengguna saat ini (GPS & Pilih Peta)
        if (typeof window.createKepadatanLokasiController === 'function') {
            kepadatanLokasiCtrl = window.createKepadatanLokasiController({
                buttonId: 'btn-lokasi-saya',
                panelId: 'panel-kepadatan-lokasi',
                defaultRadius: 500,
                getMap: () => mapSebaran,
                getAllMaps: () => [mapSebaran],
                getPoints: () => dataTerfilter,
                onBeforeOpen: () => {
                    if (activeTab !== 'sebaran') {
                        btnTabSebaran.click();
                    }
                    toggleLegendMobileSebaran(false);
                },
                onSelectPoint: (idUsaha) => {
                    fokusKeTitikUsaha(idUsaha);
                }
            });
        }
    });
</script>
@endsection
