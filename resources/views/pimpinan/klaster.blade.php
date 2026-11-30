@extends('layouts.pimpinan')

@section('title', 'Penetapan Sentra Pariwisata (DBSCAN) — Dinas Pariwisata Kota Palembang')
@section('topbar-title', 'Penetapan Sentra (DBSCAN)')

@section('styles')
<style>
    #map-klaster-pimpinan {
        height: 580px;
        width: 100%;
        border-radius: 0.75rem;
        background-color: #f8fafc;
        z-index: 10;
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
            <div class="flex items-center space-x-2.5">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Penetapan Sentra Pariwisata (DBSCAN)</h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200 uppercase tracking-wider">Akses Pimpinan Dinas</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Simulasi parameter radius jangkauan spasial, evaluasi mutu sebaran, dan pengesahan sentra resmi Kota Palembang
            </p>
        </div>

        <!-- Banner Status Terkunci Aktif -->
        <div id="banner-status-aktif" class="p-3 rounded-xl bg-white border border-slate-200 shadow-xs text-xs flex items-center space-x-3 self-start sm:self-auto">
            <div class="w-8 h-8 rounded-lg {{ $konfigurasiAktif ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Sentra Resmi Aktif:</span>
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
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <strong class="block text-emerald-900" id="pesan-sukses-kunci">Sentra resmi dinas berhasil disahkan dan dikunci.</strong>
                <span class="text-[11px] text-emerald-700">Perubahan telah aktif dan langsung diterapkan di portal publik.</span>
            </div>
        </div>
        <button type="button" onclick="const a = document.getElementById('alert-sukses-kunci'); a.classList.add('hidden'); a.classList.remove('flex');" class="text-emerald-500 hover:text-emerald-800 text-base font-bold cursor-pointer">&times;</button>
    </div>

    <!-- 1. Panel Kontrol Parameter DBSCAN & Aksi Pengesahan -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs space-y-4">
        
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-3 border-b border-slate-100">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Panel Kendali Parameter DBSCAN</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Atur parameter jarak jangkauan radius (&epsilon;) dan kepadatan minimal (MinPts)</p>
            </div>
            
            <!-- Tombol Kunci Resmi Eksklusif Pimpinan -->
            <div class="flex items-center space-x-2">
                <button type="button" 
                        id="btn-jalankan-analisis"
                        onclick="jalankanAnalisisPimpinan()"
                        class="inline-flex items-center space-x-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-slate-900 hover:bg-slate-800 shadow-xs transition duration-150 cursor-pointer">
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span id="text-tombol-analisis">Jalankan Analisis Spasial</span>
                </button>
                <button type="button" 
                        id="btn-buka-modal-kunci"
                        onclick="bukaModalKunciSentra()"
                        class="inline-flex items-center space-x-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-ampera-800 hover:bg-ampera-700 shadow-xs transition duration-150 cursor-pointer">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span>Sahkan &amp; Kunci Sentra</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            <!-- Parameter 1: Epsilon (Radius Jarak) -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <label for="input-eps-pimpinan" class="font-bold text-slate-800">
                        Jarak Radius (&epsilon; / Epsilon):
                    </label>
                    <span id="label-eps-pimpinan" class="font-mono font-bold text-ampera-800 text-sm">
                        {{ (int)($konfigurasiAktif->parameter_eps ?? 300) }} meter
                    </span>
                </div>
                <input type="range" 
                       id="input-eps-pimpinan" 
                       min="100" 
                       max="1000" 
                       step="25" 
                       value="{{ (int)($konfigurasiAktif->parameter_eps ?? 300) }}"
                       class="w-full accent-ampera-800 cursor-pointer">
                <div class="flex items-center justify-between text-[10px] text-slate-400">
                    <span>100m (Sangat Rapat)</span>
                    <span>1000m (Sangat Luas)</span>
                </div>
                <!-- Preset Cepat -->
                <div class="flex items-center space-x-1.5 pt-1">
                    <span class="text-[10px] text-slate-400">Preset:</span>
                    <button type="button" onclick="setEpsPreset(300)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700">300m</button>
                    <button type="button" onclick="setEpsPreset(500)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700">500m</button>
                    <button type="button" onclick="setEpsPreset(750)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700">750m</button>
                </div>
            </div>

            <!-- Parameter 2: MinPts (Kepadatan Minimum) -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <label for="input-minpts-pimpinan" class="font-bold text-slate-800">
                        Kepadatan Minimal (MinPts):
                    </label>
                    <span id="label-minpts-pimpinan" class="font-mono font-bold text-ampera-800 text-sm">
                        {{ $konfigurasiAktif->parameter_minpts ?? 4 }} usaha
                    </span>
                </div>
                <input type="range" 
                       id="input-minpts-pimpinan" 
                       min="2" 
                       max="10" 
                       step="1" 
                       value="{{ $konfigurasiAktif->parameter_minpts ?? 4 }}"
                       class="w-full accent-ampera-800 cursor-pointer">
                <div class="flex items-center justify-between text-[10px] text-slate-400">
                    <span>2 (Inklusif)</span>
                    <span>10 (Sangat Selektif)</span>
                </div>
                <!-- Preset Cepat -->
                <div class="flex items-center space-x-1.5 pt-1">
                    <span class="text-[10px] text-slate-400">Preset:</span>
                    <button type="button" onclick="setMinPtsPreset(3)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700">3 unit</button>
                    <button type="button" onclick="setMinPtsPreset(4)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700">4 unit</button>
                    <button type="button" onclick="setMinPtsPreset(5)" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white hover:bg-slate-200 border border-slate-200 text-slate-700">5 unit</button>
                </div>
            </div>

            <!-- Parameter 3: Cakupan Data Usaha -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                <label class="font-bold text-slate-800 text-xs block">
                    Cakupan Basis Data Usaha:
                </label>
                <div class="space-y-1.5 text-xs">
                    <label class="flex items-center space-x-2 text-slate-700 cursor-pointer">
                        <input type="radio" name="cakupan_pimpinan" value="buka" checked class="accent-ampera-800">
                        <span>Hanya Usaha Berstatus Aktif Buka (Rekomendasi)</span>
                    </label>
                    <label class="flex items-center space-x-2 text-slate-700 cursor-pointer">
                        <input type="radio" name="cakupan_pimpinan" value="semua" class="accent-ampera-800">
                        <span>Seluruh Usaha (Termasuk Tutup Sementara)</span>
                    </label>
                </div>
                <p class="text-[10.5px] text-slate-500 pt-1">
                    Hanya data dengan koordinat GPS terverifikasi yang dianalisis oleh algoritma spasial.
                </p>
            </div>

        </div>

    </div>

    <!-- 2. Strip Metrik Hasil Kalkulasi Real-Time (4 Box Selaras Admin) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Sentra Terdeteksi</span>
            <span id="metric-total-klaster" class="text-xl sm:text-2xl font-black text-ampera-900 font-mono block mt-1">-</span>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Kawasan Aglomerasi</span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Titik Luar (Noise)</span>
            <span id="metric-total-noise" class="text-xl sm:text-2xl font-black text-slate-600 font-mono block mt-1">-</span>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Usaha Tersebar</span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Silhouette Score</span>
            <span id="metric-silhouette" class="text-xl sm:text-2xl font-black text-emerald-700 font-mono block mt-1">-</span>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Kerapatan Klaster</span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Waktu Komputasi</span>
            <span id="metric-waktu-eksekusi" class="text-xl sm:text-2xl font-black text-slate-700 font-mono block mt-1">-</span>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Waktu Pemrosesan</span>
        </div>

    </div>

    <!-- 3. Area Visualisasi Spasial (Peta Leaflet & Rekomendasi Kebijakan) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kanvas Peta Leaflet (2 Kolom) -->
        <div class="lg:col-span-2 bg-white p-3 rounded-xl border border-slate-200 shadow-xs relative">
            <div id="map-klaster-pimpinan" 
                 data-url-simulasi="{{ route('api.simulasi') }}"
                 data-url-kunci="{{ route('pimpinan.klaster.kunci') }}"></div>
            
            <!-- Legenda Cepat di Sudut Peta -->
            <div class="absolute bottom-6 left-6 z-20 p-2.5 rounded-xl bg-white/95 backdrop-blur-sm border border-slate-200 shadow-lg text-[10.5px] space-y-1.5 pointer-events-auto">
                <span class="font-bold text-slate-800 block">Legenda Layer:</span>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-ampera-800 border border-white"></span>
                    <span class="text-slate-600">Pusat Klaster Sentra Wisata</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded bg-blue-500/30 border border-blue-600"></span>
                    <span class="text-slate-600">Poligon Batas Kawasan (Convex Hull)</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-slate-400"></span>
                    <span class="text-slate-600">Usaha Mandiri (Luar Sentra / Noise)</span>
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
            <div class="pt-4 border-t border-slate-100">
                <button type="button" 
                        onclick="bukaModalKunciSentra()"
                        class="w-full inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-ampera-800 hover:bg-ampera-700 transition duration-150 shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Sahkan &amp; Kunci Konfigurasi Ini</span>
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
                            <span class="text-slate-500 text-[11px]">Radius Jarak (&epsilon;):</span>
                            <strong id="modal-ringkasan-eps" class="text-slate-900 font-mono block">300 meter</strong>
                        </div>
                        <div>
                            <span class="text-slate-500 text-[11px]">Kepadatan MinPts:</span>
                            <strong id="modal-ringkasan-minpts" class="text-slate-900 font-mono block">4 unit usaha</strong>
                        </div>
                        <div>
                            <span class="text-slate-500 text-[11px]">Sentra Terbentuk:</span>
                            <strong id="modal-ringkasan-klaster" class="text-ampera-800 font-mono block">-</strong>
                        </div>
                        <div>
                            <span class="text-slate-500 text-[11px]">Silhouette Score:</span>
                            <strong id="modal-ringkasan-silhouette" class="text-emerald-700 font-mono block">-</strong>
                        </div>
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
                               placeholder="Contoh: Sentra Pariwisata Resmi Kota Palembang Tahun 2026">
                    </div>

                    <div>
                        <label for="modal-input-catatan" class="block font-bold text-slate-700 mb-1">
                            Catatan &amp; Arahan Kebijakan Pimpinan <span class="text-slate-400 font-normal">(Opsional)</span>:
                        </label>
                        <textarea id="modal-input-catatan" 
                                  rows="2"
                                  class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800"
                                  placeholder="Contoh: Prioritaskan penataan kantong parkir pada Sentra Kuliner IB I dan fasilitasi legalitas perizinan pada kawasan rintisan."></textarea>
                    </div>

                    <!-- Identitas Pejabat yang Mengesahkan -->
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-600">
                        <span class="font-bold text-slate-800 block">Pejabat Pengesah:</span>
                        <div class="mt-0.5">
                            <strong>{{ $user->nama_lengkap ?? $user->username }}</strong> &mdash; {{ $user->jabatan ?? 'Kepala Dinas Pariwisata Kota Palembang' }}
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

    let map = null;
    let layerConvexHulls = null;
    let layerCenterPins = null;
    let layerMarkers = null;
    let centerMarkersMap = {};
    let hasilTerakhir = null;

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

        setTimeout(() => { map.invalidateSize(); }, 150);

        // Jalankan kalkulasi awal otomatis
        jalankanAnalisisPimpinan();
    }

    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        inisialisasiPeta();
    } else {
        window.addEventListener('DOMContentLoaded', inisialisasiPeta);
    }

    // Handler Preset & Slider
    function setEpsPreset(val) {
        document.getElementById('input-eps-pimpinan').value = val;
        document.getElementById('label-eps-pimpinan').textContent = `${val} meter`;
        jalankanAnalisisPimpinan();
    }

    function setMinPtsPreset(val) {
        document.getElementById('input-minpts-pimpinan').value = val;
        document.getElementById('label-minpts-pimpinan').textContent = `${val} usaha`;
        jalankanAnalisisPimpinan();
    }

    document.getElementById('input-eps-pimpinan').addEventListener('input', function() {
        document.getElementById('label-eps-pimpinan').textContent = `${this.value} meter`;
    });

    document.getElementById('input-minpts-pimpinan').addEventListener('input', function() {
        document.getElementById('label-minpts-pimpinan').textContent = `${this.value} usaha`;
    });

    document.querySelectorAll('input[name="cakupan_pimpinan"]').forEach(radio => {
        radio.addEventListener('change', jalankanAnalisisPimpinan);
    });

    // Panggil Endpoint API simulasi DBSCAN
    function jalankanAnalisisPimpinan() {
        const epsMeter = parseFloat(document.getElementById('input-eps-pimpinan').value);
        const minPts = parseInt(document.getElementById('input-minpts-pimpinan').value);
        const cakupanEl = document.querySelector('input[name="cakupan_pimpinan"]:checked');
        const cakupan = cakupanEl ? cakupanEl.value : 'buka';

        const btn = document.getElementById('btn-jalankan-analisis');
        const textBtn = document.getElementById('text-tombol-analisis');
        const mapEl = document.getElementById('map-klaster-pimpinan');
        const urlSimulasi = mapEl?.dataset.urlSimulasi || '/api/simulasi-dbscan';

        if (btn) btn.disabled = true;
        if (textBtn) textBtn.textContent = 'Mengkalkulasi DBSCAN...';

        fetch(urlSimulasi, {
            method: 'POST',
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
        .then(res => {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(res => {
            if (btn) btn.disabled = false;
            if (textBtn) textBtn.textContent = 'Jalankan Analisis Spasial';

            if (!res.success) {
                alert('Peringatan: ' + (res.message || 'Kalkulasi gagal.'));
                return;
            }

            hasilTerakhir = res;
            perbaruiTampilanHasil(res);
        })
        .catch(err => {
            if (btn) btn.disabled = false;
            if (textBtn) textBtn.textContent = 'Jalankan Analisis Spasial';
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

        // 1. Update Metrik Ringkasan
        document.getElementById('metric-total-klaster').textContent = `${data.total_clusters ?? 0} Sentra`;
        document.getElementById('metric-total-noise').textContent = `${data.total_noise ?? 0} Titik`;
        document.getElementById('metric-silhouette').textContent = (data.silhouette_score !== null && data.silhouette_score !== undefined)
            ? parseFloat(data.silhouette_score).toFixed(3)
            : '-';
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

        // 2. Render Poligon Convex Hull & Pin Pusat untuk Tiap Sentra
        clustersArray.forEach(klaster => {
            const warna = WARNA_KLASTER[(klaster.cluster_id - 1) % WARNA_KLASTER.length];
            const namaSentra = klaster.nama_sentra || `Sentra #${klaster.cluster_id}`;
            const totalTitik = klaster.total_titik ?? 0;

            if (klaster.convex_hull && klaster.convex_hull.length >= 3) {
                const latLngs = klaster.convex_hull.map(pt =>
                    Array.isArray(pt) ? [pt[0], pt[1]] : [pt.latitude, pt.longitude]
                );
                const polygon = L.polygon(latLngs, {
                    color: warna,
                    weight: 2,
                    opacity: 0.85,
                    fillColor: warna,
                    fillOpacity: 0.18,
                    dashArray: '4, 4'
                });

                polygon.bindPopup(`
                    <div class="p-3 text-xs">
                        <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded text-[10px] font-bold text-white mb-1.5" style="background-color: ${warna};">
                            Sentra Resmi #${klaster.cluster_id}
                        </span>
                        <h4 class="font-bold text-slate-900 text-sm">${namaSentra}</h4>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mt-2">Kawasan Klaster</span>
                        <p class="text-[11px] text-slate-600 mt-0.5">Memuat <strong>${totalTitik}</strong> unit usaha pariwisata</p>
                    </div>
                `);

                layerConvexHulls.addLayer(polygon);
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
                        <h4 class="font-bold text-slate-900 text-sm">${namaSentra}</h4>
                        <p class="text-[11px] text-slate-600 mt-0.5">Titik pusat sebaran klaster ke-${klaster.cluster_id}</p>
                        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-500">Anggota Sentra:</span>
                            <strong class="text-slate-800">${totalTitik} usaha</strong>
                        </div>
                    </div>
                `);

                layerCenterPins.addLayer(centerMarker);
                centerMarkersMap[klaster.cluster_id] = centerMarker;
            }
        });

        // 4. Render Titik-Titik Usaha
        if (data.points && data.points.length > 0) {
            data.points.forEach(p => {
                const clusterId = Number(p.cluster_id);
                const isNoise = clusterId <= 0;
                const warna = isNoise
                    ? WARNA_NOISE
                    : WARNA_KLASTER[(clusterId - 1) % WARNA_KLASTER.length];

                const marker = L.circleMarker([p.latitude, p.longitude], {
                    radius: isNoise ? 3.5 : 5,
                    fillColor: warna,
                    color: '#ffffff',
                    weight: 1,
                    opacity: 1,
                    fillOpacity: isNoise ? 0.6 : 0.9
                });

                marker.bindPopup(`
                    <div class="p-3 text-xs">
                        <strong class="text-slate-900 block">${p.nama_usaha}</strong>
                        <span class="text-[11px] text-slate-500 block mt-0.5">${p.judul_kbli || '-'}</span>
                        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[10px]">
                            <span class="font-mono ${isNoise ? 'text-slate-500' : 'text-ampera-800 font-bold'}">
                                ${isNoise ? 'Luar Sentra (Noise)' : 'Sentra #' + clusterId}
                            </span>
                            <span class="uppercase text-slate-400 font-bold">${p.tipe_titik || 'titik'}</span>
                        </div>
                    </div>
                `);

                layerMarkers.addLayer(marker);
            });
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
                            <strong class="text-slate-900 truncate">${namaSentra}</strong>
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
                        <span class="text-[10px] text-slate-400">Tersebar</span>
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

        const eps = document.getElementById('input-eps-pimpinan').value;
        const minpts = document.getElementById('input-minpts-pimpinan').value;
        const silText = (hasilTerakhir.silhouette_score !== null && hasilTerakhir.silhouette_score !== undefined)
            ? parseFloat(hasilTerakhir.silhouette_score).toFixed(3)
            : '-';

        document.getElementById('modal-ringkasan-eps').textContent = `${eps} meter`;
        document.getElementById('modal-ringkasan-minpts').textContent = `${minpts} unit usaha`;
        document.getElementById('modal-ringkasan-klaster').textContent = `${hasilTerakhir.total_clusters ?? 0} Sentra`;
        document.getElementById('modal-ringkasan-silhouette').textContent = silText;

        document.getElementById('modal-input-nama-konfig').value = `Sentra Resmi Dinas Pariwisata Kota Palembang (Eps: ${eps}m, MinPts: ${minpts})`;
        document.getElementById('modal-input-catatan').value = '';

        document.getElementById('modal-kunci-sentra').classList.remove('hidden');
    }

    function tutupModalKunciSentra() {
        document.getElementById('modal-kunci-sentra').classList.add('hidden');
    }

    // Eksekusi Simpan Pengesahan ke Backend
    function eksekusiKunciSentra() {
        if (!hasilTerakhir) return;

        const eps = parseFloat(document.getElementById('input-eps-pimpinan').value);
        const minpts = parseInt(document.getElementById('input-minpts-pimpinan').value);
        const cakupanEl = document.querySelector('input[name="cakupan_pimpinan"]:checked');
        const cakupan = cakupanEl ? cakupanEl.value : 'buka';

        const namaKonfig = document.getElementById('modal-input-nama-konfig').value.trim() || `Sentra Resmi Dinas Pariwisata (Eps: ${eps}m, MinPts: ${minpts})`;
        const catatan = document.getElementById('modal-input-catatan').value.trim();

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
                catatan_kebijakan: catatan,
                cakupan_data: cakupan
            })
        })
        .then(res => {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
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
            alert('Terjadi kesalahan jaringan saat mengunci sentra: ' + err.message);
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            tutupModalKunciSentra();
        }
    });
</script>
@endsection
