@extends('layouts.admin')

@section('title', 'Dashboard Eksekutif & Statistik Mutu Data — Dinas Pariwisata Kota Palembang')
@section('topbar-title', 'Dashboard Eksekutif & Statistik Mutu Data')

@section('styles')
<style>
    @media print {
        .no-print {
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
@endsection

@section('content')

<!-- Header Surat Resmi Saat Dicetak (Hanya Muncul Saat Print / Simpan PDF) -->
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
        Laporan Eksekutif Mutu Geospasial, Ketahanan Usaha, &amp; Acuan Resmi Zonasi Pariwisata
    </div>
    <div class="text-[11px] text-slate-500">Tanggal Cetak: {{ date('d F Y, H:i') }} WIB</div>
</div>

<!-- Header Toolbar Halaman (No-Print) -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200 no-print">
    <div>
        <div class="flex items-center space-x-2.5">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Dashboard Eksekutif &amp; Statistik Mutu Data</h1>
            @if(auth()->user()->isPimpinan())
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200 uppercase tracking-wider">Akses Pimpinan</span>
            @else
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 uppercase tracking-wider">Akses Administrator</span>
            @endif
        </div>
        <p class="text-xs text-slate-500 mt-1">
            Audit Kualitas Spasial Perizinan OSS-RBA, Ketahanan Lapangan, &amp; Acuan Kebijakan Tata Ruang Wisata
        </p>
    </div>

    <div class="flex items-center space-x-2.5">
        <!-- Tombol Cetak Dokumen Eksekutif Resmi -->
        <button type="button" 
                onclick="window.print()" 
                class="inline-flex items-center space-x-2 bg-ampera-800 hover:bg-ampera-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-xs transition duration-150 cursor-pointer">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak Dokumen Eksekutif</span>
        </button>
    </div>
</div>

<!-- 1. Empat Kartu Metrik Mutu & Status Operasional Sesuai PRD Modul 1 (FR-01) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
    
    <!-- Kartu 1: Total Izin Terdaftar (OSS DPMPTSP) -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Izin Terdaftar</span>
            <div class="p-2 rounded-lg bg-slate-100 text-slate-700">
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

    <!-- Kartu 2: Terverifikasi Geospasial (Ada Titik) -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Terverifikasi Geospasial</span>
            <div class="p-2 rounded-lg bg-emerald-50 text-emerald-700">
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
            <span>Status Spasial:</span>
            <span class="inline-flex items-center text-emerald-700 font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                Tampil di Peta
            </span>
        </div>
    </div>

    <!-- Kartu 3: Antrean Verifikasi (Belum Ada Titik) -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-amber-700 uppercase tracking-wider">Antrean Verifikasi</span>
            <div class="p-2 rounded-lg bg-amber-50 text-amber-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 font-mono tracking-tight">{{ number_format($totalUnverified, 0, ',', '.') }}</p>
            <p class="text-xs text-amber-600 mt-1 font-medium">{{ $persenUnverified }}% butuh penentuan titik</p>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Tindakan Lanjutan:</span>
            <span class="text-amber-800 font-semibold">Verifikasi Spasial</span>
        </div>
    </div>

    <!-- Kartu 4: Validasi Faktual Lapangan -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Validasi Lapangan</span>
            <div class="p-2 rounded-lg bg-slate-100 text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
        </div>
        <div>
            <div class="flex items-baseline space-x-2">
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($totalBuka, 0, ',', '.') }}</p>
                <span class="text-xs font-bold text-emerald-600">Buka ({{ $persenBuka }}%)</span>
            </div>
            <div class="flex items-center space-x-3 text-xs text-slate-500 mt-1">
                <span>Tutup Tetap: <strong class="text-rose-600">{{ $totalTutupPermanen }}</strong></span>
                <span>&bull;</span>
                <span>Sementara: <strong class="text-amber-600">{{ $totalTutupSementara }}</strong></span>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Objek Klasterisasi:</span>
            <span class="text-emerald-700 font-semibold">Hanya Usaha Buka</span>
        </div>
    </div>

</div>

<!-- 2. Tiga Grafik Analitis Utama Sesuai Spesifikasi PRD Modul 1 (FR-01) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Grafik 1 (4 Kolom): Mutu Kesiapan Data Geospasial (Donut Chart) -->
    <div class="lg:col-span-4 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">1. Mutu Kesiapan Data Geospasial</h2>
                <span class="text-[11px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded">
                    Audit Hulu
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Rasio kelengkapan koordinat spasial terhadap 2.809 izin perizinan berusaha mandiri OSS DPMPTSP.
            </p>

            <!-- Kontainer Grafik Donat -->
            <div class="relative h-56 w-full min-w-0">
                <canvas id="chartKesiapan"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartKesiapan['labels']) !!}'
                        data-values='{!! json_encode($chartKesiapan['data']) !!}'></canvas>
            </div>

            <!-- Rincian Faktual Mutu -->
            <div class="mt-4 space-y-2 text-xs">
                <div class="flex items-center justify-between p-2.5 rounded-lg bg-emerald-50 border border-emerald-100">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0"></span>
                        <span class="font-medium text-emerald-950">Terverifikasi (Ada Titik)</span>
                    </div>
                    <div class="font-mono font-bold text-emerald-800">
                        {{ number_format($totalVerified, 0, ',', '.') }} <span class="font-normal text-[11px] text-emerald-600">({{ $persenVerified }}%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2.5 rounded-lg bg-amber-50 border border-amber-200">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span>
                        <span class="font-medium text-amber-950">Antrean (Belum Ada Titik)</span>
                    </div>
                    <div class="font-mono font-bold text-amber-800">
                        {{ number_format($totalUnverified, 0, ',', '.') }} <span class="font-normal text-[11px] text-amber-700">({{ $persenUnverified }}%)</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500 text-center">
            Antrean diverifikasi berkala oleh staf operasional dinas
        </div>
    </div>

    <!-- Grafik 2 (8 Kolom): Ketahanan Usaha per Sektor KBLI / Survival Rate (Grouped Bar Chart) -->
    <div class="lg:col-span-8 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2 gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">2. Ketahanan Usaha per Sektor KBLI (Survival Rate)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Perbandingan usaha aktif Buka vs Tutup Permanen pada 11 sektor KBLI terverifikasi.
                    </p>
                </div>
                <span class="text-[11px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded shrink-0">
                    1.421 Titik Terverifikasi
                </span>
            </div>

            <!-- Kontainer Grafik Batang Berkelompok -->
            <div class="relative h-72 w-full mt-3 min-w-0">
                <canvas id="chartSurvivalKbli"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartKbliLabels) !!}'
                        data-buka='{!! json_encode($chartKbliBuka) !!}'
                        data-tutup='{!! json_encode($chartKbliTutup) !!}'></canvas>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-1.5">
                    <span class="w-3 h-3 rounded bg-emerald-600 shrink-0"></span>
                    <span>Aktif Buka (1.281 Usaha)</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <span class="w-3 h-3 rounded bg-rose-600 shrink-0"></span>
                    <span>Tutup Permanen (109 Usaha)</span>
                </div>
            </div>
            <div class="text-[11px] text-slate-500">
                Temuan lapangan: Sektor Restoran (66 tutup) &amp; Kafe (27 tutup) paling rentan
            </div>
        </div>
    </div>

</div>

<!-- 3. Grafik 3: Kesiapan Spasial & Beban Antrean 18 Kecamatan (Stacked Bar Chart Penuh) -->
<div class="bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
    <div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2 gap-2">
            <div>
                <h2 class="text-sm font-bold text-slate-900">3. Kesiapan Spasial &amp; Beban Antrean 18 Kecamatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Sebaran perizinan terverifikasi vs antrean tanpa titik di 18 wilayah administrasi Kota Palembang.
                </p>
            </div>
            <span class="text-[11px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded shrink-0">
                Diurutkan Berdasarkan Beban Antrean Terbanyak
            </span>
        </div>

        <!-- Kontainer Grafik Batang Bertumpuk 18 Kecamatan -->
        <div class="relative h-72 w-full mt-4 min-w-0">
            <canvas id="chartKecamatan"
                    class="w-full h-full block"
                    data-labels='{!! json_encode($chartKecamatanLabels) !!}'
                    data-verified='{!! json_encode($chartKecamatanVerified) !!}'
                    data-unverified='{!! json_encode($chartKecamatanUnverified) !!}'></canvas>
        </div>
    </div>

    <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
        <div class="flex items-center space-x-4">
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-3 rounded bg-emerald-600 shrink-0"></span>
                <span>Terverifikasi (1.421 Titik)</span>
            </div>
            <div class="flex items-center space-x-1.5">
                <span class="w-3 h-3 rounded bg-amber-500 shrink-0"></span>
                <span>Antrean Belum Ada Titik (1.388 Izin)</span>
            </div>
        </div>
        <div class="text-[11px] text-slate-500">
            Prioritas penanganan: Ilir Barat I (220 antrean) &amp; Sukarami (185 antrean)
        </div>
    </div>
</div>

<!-- 4. Ringkasan Standar Kebijakan Resmi Klaster DBSCAN Acuan Dinas -->
<div class="bg-white rounded-xl p-5 shadow-xs border border-slate-200">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center space-x-2">
            <h2 class="text-sm font-bold text-slate-900">Standar Acuan Resmi Kawasan Sentra Wisata (DBSCAN)</h2>
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        </div>
        <span class="text-[11px] bg-emerald-100 text-emerald-800 font-bold px-2.5 py-0.5 rounded-full">
            Acuan Aktif Dinas
        </span>
    </div>

    @if($konfigurasiAktif)
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            
            <div class="md:col-span-5 p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-xs">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Kebijakan Acuan:</span>
                <p class="font-bold text-slate-900 mt-0.5 leading-snug">{{ $konfigurasiAktif->nama_konfigurasi }}</p>
                <p class="text-[11px] text-slate-500 mt-1">
                    Disahkan oleh: <strong>{{ $konfigurasiAktif->user->nama_lengkap ?? 'Pimpinan Dinas' }}</strong> pada {{ date('d M Y, H:i', strtotime($konfigurasiAktif->created_at)) }} WIB
                </p>
            </div>

            <div class="md:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[10px] text-slate-500 block">Jarak Radius (&epsilon;):</span>
                    <strong class="text-slate-900 font-mono text-sm">{{ number_format($konfigurasiAktif->parameter_eps, 0) }} meter</strong>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[10px] text-slate-500 block">Minimal Titik (MinPts):</span>
                    <strong class="text-slate-900 font-mono text-sm">{{ $konfigurasiAktif->parameter_minpts }} usaha</strong>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[10px] text-slate-500 block">Sentra Terbentuk:</span>
                    <strong class="text-emerald-700 font-mono text-sm">{{ $konfigurasiAktif->total_cluster }} Kawasan</strong>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[10px] text-slate-500 block">Silhouette Score:</span>
                    <strong class="text-blue-700 font-mono text-sm">{{ number_format($konfigurasiAktif->silhouette_score, 3) }}</strong>
                </div>
            </div>

        </div>
    @else
        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-500 text-center">
            Belum ada konfigurasi klaster resmi yang dikunci oleh Pimpinan Dinas.
        </div>
    @endif
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 1. Grafik Donat: Mutu Kesiapan Data Geospasial
    const ctxKesiapan = document.getElementById('chartKesiapan');
    if (ctxKesiapan) {
        const labelsKesiapan = JSON.parse(ctxKesiapan.dataset.labels || '[]');
        const valuesKesiapan = JSON.parse(ctxKesiapan.dataset.values || '[]');

        window.adminChartKesiapan = new Chart(ctxKesiapan, {
            type: 'doughnut',
            data: {
                labels: labelsKesiapan,
                datasets: [{
                    data: valuesKesiapan,
                    backgroundColor: ['#059669', '#D97706'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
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
                                return ' ' + ctx.label + ': ' + val.toLocaleString('id-ID') + ' izin (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Grafik Batang Berkelompok: Ketahanan Usaha per Sektor KBLI (Survival Rate)
    const ctxSurvival = document.getElementById('chartSurvivalKbli');
    if (ctxSurvival) {
        const labelsKbli = JSON.parse(ctxSurvival.dataset.labels || '[]');
        const dataBuka = JSON.parse(ctxSurvival.dataset.buka || '[]');
        const dataTutup = JSON.parse(ctxSurvival.dataset.tutup || '[]');

        // Singkatkan label panjang untuk kenyamanan tampilan
        const cleanLabels = labelsKbli.map(l => {
            if (l.length > 20) return l.substring(0, 18) + '...';
            return l;
        });

        window.adminChartSurvival = new Chart(ctxSurvival, {
            type: 'bar',
            data: {
                labels: cleanLabels,
                datasets: [
                    {
                        label: 'Aktif Buka',
                        data: dataBuka,
                        backgroundColor: '#059669',
                        borderRadius: 4
                    },
                    {
                        label: 'Tutup Permanen',
                        data: dataTutup,
                        backgroundColor: '#E11D48',
                        borderRadius: 4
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
                            title: function (items) {
                                if (items.length > 0) {
                                    return labelsKbli[items[0].dataIndex] || '';
                                }
                                return '';
                            },
                            footer: function (tooltipItems) {
                                let total = 0;
                                tooltipItems.forEach(item => { total += item.parsed.y; });
                                return 'Total Terverifikasi: ' + total.toLocaleString('id-ID') + ' tempat usaha';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 },
                            maxRotation: 45,
                            minRotation: 45
                        }
                    },
                    y: {
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 } }
                    }
                }
            }
        });
    }

    // 3. Grafik Batang Bertumpuk: Kesiapan Spasial & Beban Antrean 18 Kecamatan
    const ctxKecamatan = document.getElementById('chartKecamatan');
    if (ctxKecamatan) {
        const labelsKec = JSON.parse(ctxKecamatan.dataset.labels || '[]');
        const dataVerified = JSON.parse(ctxKecamatan.dataset.verified || '[]');
        const dataUnverified = JSON.parse(ctxKecamatan.dataset.unverified || '[]');

        window.adminChartKecamatan = new Chart(ctxKecamatan, {
            type: 'bar',
            data: {
                labels: labelsKec,
                datasets: [
                    {
                        label: 'Terverifikasi (Ada Titik)',
                        data: dataVerified,
                        backgroundColor: '#059669',
                        borderRadius: 3
                    },
                    {
                        label: 'Antrean (Belum Ada Titik)',
                        data: dataUnverified,
                        backgroundColor: '#D97706',
                        borderRadius: 3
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
                                return 'Total: ' + sum.toLocaleString('id-ID') + ' izin';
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
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 } }
                    }
                }
            }
        });
    }

    // Pemantau perubahan ukuran layar seketika (Debounced Resize Listener)
    let adminResizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(adminResizeTimer);
        adminResizeTimer = setTimeout(() => {
            if (window.adminChartKesiapan) window.adminChartKesiapan.resize();
            if (window.adminChartSurvival) window.adminChartSurvival.resize();
            if (window.adminChartKecamatan) window.adminChartKecamatan.resize();
        }, 80);
    });

});
</script>
@endsection
