@extends('layouts.pimpinan')

@section('title', 'Dashboard Pemetaan Usaha Pariwisata | Dinas Pariwisata Kota Palembang')
@section('topbar-title', 'Dashboard Eksekutif')

@section('styles')
<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm 10mm 10mm 10mm;
        }
        aside, header, nav, footer, .no-print {
            display: none !important;
        }
        .md\:pl-64 {
            padding-left: 0 !important;
        }
        main {
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
        }
        main > * + * {
            margin-top: 8px !important;
        }
        body {
            background-color: #ffffff !important;
            color: #0f172a !important;
            font-size: 8.5pt !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .print-only {
            display: block !important;
        }
        .print-flex {
            display: flex !important;
        }
        .print-page-break {
            page-break-before: always !important;
            break-before: page !important;
            display: block !important;
            height: 0 !important;
            margin: 0 !important;
            border: none !important;
        }
        .shadow-sm, .shadow-md, .shadow-lg, .shadow-xs {
            box-shadow: none !important;
        }
        .border {
            border-color: #cbd5e1 !important;
        }
        .print-avoid-break {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        .p-5, .p-6 {
            padding: 7px 10px !important;
        }
        .gap-6 {
            gap: 8px !important;
        }
        .gap-4 {
            gap: 6px !important;
        }
        .print-donut-row {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 12px !important;
        }
        .print-donut-box {
            width: 105px !important;
            height: 105px !important;
            flex-shrink: 0 !important;
            position: relative !important;
        }
        .print-donut-box canvas {
            max-width: 105px !important;
            max-height: 105px !important;
            width: 105px !important;
            height: 105px !important;
        }
        .print-donut-legend {
            flex: 1 1 0% !important;
            margin-top: 0 !important;
        }
        .print-grid-4 {
            display: grid !important;
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            gap: 6px !important;
        }
        .print-grid-2 {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
        }
        .print-row-1 {
            display: grid !important;
            grid-template-columns: 5fr 7fr !important;
            gap: 8px !important;
        }
        /* Mode Hitam-Putih Resmi untuk Dokumen Cetak / PDF */
        body, main, main *:not(canvas) {
            color: #000000 !important;
        }
        main svg {
            color: #1e293b !important;
        }
        main [class*="bg-emerald-"],
        main [class*="bg-amber-"],
        main [class*="bg-rose-"],
        main [class*="bg-sky-"],
        main [class*="bg-blue-"],
        main [class*="bg-ampera-"] {
            background-color: #ffffff !important;
        }
        main [class*="border-emerald-"],
        main [class*="border-amber-"],
        main [class*="border-rose-"],
        main [class*="border-sky-"] {
            border-color: #cbd5e1 !important;
        }
        main .print-badge-pill {
            border: 1px solid #94a3b8 !important;
        }
        main .js-progress-bar {
            background-color: #334155 !important;
        }
        main .print-monochrome-dot {
            background-color: #1e293b !important;
        }
        main .print-donut-dot-verified {
            background-color: #059669 !important;
        }
        main .print-donut-dot-unverified {
            background-color: #f59e0b !important;
        }
        main .print-ttd-placeholder {
            color: #64748b !important;
        }
    }
    .print-only, .print-flex, .print-page-break {
        display: none;
    }
</style>
@endsection

@section('content')

<!-- Header Surat Resmi Kedinasan (Hanya Muncul Saat Print / PDF) -->
<div class="print-only mb-2">
    <div class="flex items-center gap-3 pb-1.5">
        <!-- Logo Kiri: Pemkot Palembang (Dimensi Dikunci Agar Tidak Membesar) -->
        <img src="{{ asset('images/kotapalembang.png') }}" alt="Logo Pemerintah Kota Palembang" style="height: 68px; width: auto;" class="object-contain shrink-0">

        <!-- Identitas Instansi -->
        <div class="text-center flex-1 text-slate-900">
            <h1 class="text-[12px] font-medium uppercase tracking-wider leading-tight">PEMERINTAH KOTA PALEMBANG</h1>
            <h2 class="text-[16px] font-extrabold uppercase tracking-wide leading-tight">DINAS PARIWISATA</h2>
            <p class="text-[9.5px] leading-snug mt-0.5">
                Jalan Gubernur H.A. Bastari, 15 Ulu, Jakabaring, Palembang, Sumatera Selatan, 30257 /<br>
                Gedung Mall Pelayanan Publik
            </p>
            <p class="text-[9.5px] leading-snug">Telepon/Faksimile : -</p>
            <p class="text-[9.5px] leading-snug">
                Laman : <span class="underline">www.charming-palembang.com</span> Pos-el : charmingpalembang@gmail.com
            </p>
        </div>
    </div>

    <!-- Garis Ganda Kop Surat Kedinasan -->
    <div class="border-t-2 border-slate-900 mt-0.5"></div>
    <div class="border-t border-slate-900 mt-0.5 mb-2"></div>

    <!-- Judul Dokumen Laporan -->
    <div class="text-center mb-1.5">
        <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 underline inline-block">Laporan Pemetaan &amp; Situasi Perizinan Usaha Pariwisata</h3>
    </div>
</div>

<!-- Header Toolbar Halaman (No-Print) -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200 no-print">
    <div>
        <div class="flex items-center space-x-2.5">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Dashboard Pemetaan Usaha Pariwisata</h1>
            @if(auth()->user()->isPimpinan())
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200 uppercase tracking-wider">Akses Pimpinan</span>
            @else
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 uppercase tracking-wider">Akses Administrator</span>
            @endif
        </div>
        <p class="text-xs text-slate-500 mt-1">
            Pemantauan status perizinan, verifikasi titik koordinat spasial, &amp; sentra wisata resmi Kota Palembang
        </p>
    </div>

    <div class="flex items-center space-x-2.5">
        <a href="{{ route('pimpinan.klaster.index') }}"
           class="inline-flex items-center space-x-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-3.5 py-2 rounded-xl text-xs font-bold shadow-xs transition duration-150 cursor-pointer">
            <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
            </svg>
            <span>Penetapan Sentra</span>
        </a>
        <button type="button" 
                onclick="window.print()" 
                class="inline-flex items-center space-x-2 bg-ampera-800 hover:bg-ampera-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-xs transition duration-150 cursor-pointer">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak Dokumen</span>
        </button>
    </div>
</div>

<!-- 1. Empat Kartu Ringkasan Status Utama Usaha Pariwisata -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 print-grid-4">
    
    <!-- Kartu 1: Total Izin Terdaftar DPMPTSP -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between print-avoid-break">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Izin DPMPTSP</span>
            <div class="p-2 rounded-lg bg-slate-100 text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($totalSemua, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Basis data perizinan pariwisata</p>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Cakupan:</span>
            <strong class="text-slate-700">{{ $totalKecamatanMaster }} Kecamatan</strong>
        </div>
    </div>

    <!-- Kartu 2: Koordinat Terverifikasi -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between print-avoid-break">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Koordinat Terverifikasi</span>
            <div class="p-2 rounded-lg bg-emerald-50 text-emerald-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-emerald-700 font-mono tracking-tight">{{ number_format($totalVerified, 0, ',', '.') }}</p>
            <p class="text-xs text-emerald-700 mt-1 font-medium">{{ $persenVerified }}% dari total izin usaha</p>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Status Peta:</span>
            <span class="text-emerald-700 font-semibold">Aktif Tampil</span>
        </div>
    </div>

    <!-- Kartu 3: Antrean Belum Ada Titik Koordinat -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between print-avoid-break">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-amber-700 uppercase tracking-wider">Belum Ada Koordinat</span>
            <div class="p-2 rounded-lg bg-amber-50 text-amber-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 font-mono tracking-tight">{{ number_format($totalUnverified, 0, ',', '.') }}</p>
            <p class="text-xs text-amber-700 mt-1 font-medium">{{ $persenUnverified }}% butuh penentuan titik</p>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Tindak Lanjut:</span>
            <span class="text-amber-800 font-semibold">Antrean Pemetaan</span>
        </div>
    </div>

    <!-- Kartu 4: Status Operasional Lapangan -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between print-avoid-break">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Status Lapangan</span>
            <div class="p-2 rounded-lg bg-slate-100 text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
        </div>
        <div>
            <div class="flex items-baseline space-x-2">
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($totalBuka, 0, ',', '.') }}</p>
                <span class="text-xs font-bold text-emerald-700">Buka ({{ $persenBuka }}%)</span>
            </div>
            <div class="flex items-center space-x-3 text-xs text-slate-500 mt-1">
                <span>Tutup Tetap: <strong class="text-rose-600">{{ $totalTutupPermanen }}</strong></span>
                <span>&bull;</span>
                <span>Sementara: <strong class="text-amber-700">{{ $totalTutupSementara }}</strong></span>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Fokus Klaster:</span>
            <span class="text-emerald-700 font-semibold">Usaha Aktif Buka</span>
        </div>
    </div>

</div>

<!-- 2. Profil Skala Usaha & Tingkat Risiko OSS-RBA (Seluruh {{ number_format($totalSemua, 0, ',', '.') }} Izin Usaha) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 print-grid-2">

    <!-- Panel 1: Profil Skala Usaha (KBLI) -->
    <div class="bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between print-avoid-break">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">Profil Skala Usaha Pariwisata</h2>
                <span class="text-[11px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded">
                    Kapasitas Modal
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Distribusi kapasitas usaha pariwisata Kota Palembang berdasarkan skala perizinan ({{ number_format($totalSemua, 0, ',', '.') }} entitas izin).
            </p>

            <!-- Daftar Distribusi Proporsional Skala Usaha -->
            <div class="space-y-3 mt-4">
                @php
                    $skalaBarColors = [
                        'Usaha Mikro' => 'bg-ampera-800',
                        'Usaha Kecil' => 'bg-sky-700',
                        'Usaha Menengah' => 'bg-amber-600',
                        'Usaha Besar' => 'bg-slate-700',
                    ];
                @endphp
                @foreach($skalaUsahaData as $skala)
                    @php $barColor = $skalaBarColors[$skala['nama']] ?? 'bg-slate-600'; @endphp
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-800">{{ $skala['nama'] }}</span>
                            <div class="flex items-center space-x-1.5 font-mono">
                                <span class="font-bold text-slate-900">{{ number_format($skala['total'], 0, ',', '.') }}</span>
                                <span class="text-slate-500 text-[11px]">({{ $skala['persen'] }}%)</span>
                            </div>
                        </div>
                        <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                            <div class="{{ $barColor }} h-full rounded-full js-progress-bar" data-width="{{ $skala['persen'] }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @php
            $mikroKecilTotal = $skalaUsahaData->whereIn('nama', ['Usaha Mikro', 'Usaha Kecil'])->sum('total');
            $mikroKecilPersen = $totalSemua > 0 ? round(($mikroKecilTotal / $totalSemua) * 100, 1) : 0;
        @endphp
        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
            <span class="text-[11px] text-slate-700 font-medium">Dominasi UMKM: <strong>{{ number_format($mikroKecilPersen, 1, ',', '.') }}% ({{ number_format($mikroKecilTotal, 0, ',', '.') }} usaha)</strong> berskala Mikro &amp; Kecil</span>
            <span class="text-[10px] text-slate-500">Total: {{ number_format($totalSemua, 0, ',', '.') }} Izin</span>
        </div>
    </div>

    <!-- Panel 2: Tingkat Risiko Proyek (OSS-RBA) -->
    <div class="bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between print-avoid-break">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">Tingkat Risiko Proyek (OSS-RBA)</h2>
                <span class="text-[11px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded">
                    Standar BKPM
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Klasifikasi tingkat risiko perizinan usaha berdasarkan data OSS.
            </p>

            <!-- Daftar Distribusi Proporsional Risiko OSS -->
            <div class="space-y-3 mt-4">
                @php
                    $risikoBarColors = [
                        'Rendah' => 'bg-emerald-600',
                        'Menengah Rendah' => 'bg-sky-600',
                        'Menengah Tinggi' => 'bg-amber-500',
                        'Tinggi' => 'bg-rose-600',
                    ];
                @endphp
                @foreach($risikoOssData as $risiko)
                    @php $barColor = $risikoBarColors[$risiko['nama']] ?? 'bg-slate-600'; @endphp
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-800">{{ $risiko['nama'] }}</span>
                            <div class="flex items-center space-x-1.5 font-mono">
                                <span class="font-bold text-slate-900">{{ number_format($risiko['total'], 0, ',', '.') }}</span>
                                <span class="text-slate-500 text-[11px]">({{ $risiko['persen'] }}%)</span>
                            </div>
                        </div>
                        <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                            <div class="{{ $barColor }} h-full rounded-full js-progress-bar" data-width="{{ $risiko['persen'] }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @php
            $rendahTotal = $risikoOssData->whereIn('nama', ['Rendah', 'Menengah Rendah'])->sum('total');
            $rendahPersen = $totalSemua > 0 ? round(($rendahTotal / $totalSemua) * 100, 1) : 0;
        @endphp
        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
            <span class="text-[11px] text-slate-700 font-medium">Beban Pengawasan: <strong>{{ number_format($rendahPersen, 1, ',', '.') }}% ({{ number_format($rendahTotal, 0, ',', '.') }} proyek)</strong> Risiko Rendah &amp; Menengah Rendah</span>
            <span class="text-[10px] text-slate-500">Total: {{ number_format($totalSemua, 0, ',', '.') }} Proyek</span>
        </div>
    </div>

</div>

<!-- 3. Baris 1: situasi mutu spasial & pesebaran antrean kecamatan -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 print-row-1">

    <!-- Grafik 1 (5 Kolom): Situasi Kesiapan Titik Koordinat (Donut Chart) -->
    <div class="lg:col-span-5 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between print-avoid-break">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">Situasi Kesiapan Titik Koordinat</h2>
                <span class="text-[11px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded">
                    Audit Data
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Perbandingan data perizinan yang telah memiliki titik koordinat presisi vs yang masih belum berkoordinat.
            </p>

            <!-- Bungkus Donut dan Legend: Vertikal di layar monitor, Berdampingan Horizontal saat Cetak -->
            <div class="print-donut-row">
                <!-- Kontainer Grafik Donat -->
                <div class="relative h-56 w-full min-w-0 print-donut-box">
                    <canvas id="chartKesiapan"
                            class="w-full h-full block"
                            data-labels='{!! json_encode($chartKesiapan['labels']) !!}'
                            data-values='{!! json_encode($chartKesiapan['data']) !!}'></canvas>
                </div>

                <!-- Rincian Faktual -->
                <div class="mt-4 space-y-2 text-xs print-donut-legend">
                    <div class="flex items-center justify-between p-2.5 print:p-1.5 rounded-lg bg-emerald-50 border border-emerald-100">
                        <div class="flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 print-donut-dot-verified shrink-0"></span>
                            <span class="font-medium text-emerald-950 text-[11px] leading-tight">Terverifikasi (Ada Titik GPS)</span>
                        </div>
                        <div class="font-mono font-bold text-emerald-800 text-[11px] shrink-0 ml-1">
                            {{ number_format($totalVerified, 0, ',', '.') }} <span class="font-normal text-[10px] text-emerald-700">({{ $persenVerified }}%)</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-2.5 print:p-1.5 rounded-lg bg-amber-50 border border-amber-200">
                        <div class="flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 print-donut-dot-unverified shrink-0"></span>
                            <span class="font-medium text-amber-950 text-[11px] leading-tight">Belum Ada Titik (Antrean)</span>
                        </div>
                        <div class="font-mono font-bold text-amber-800 text-[11px] shrink-0 ml-1">
                            {{ number_format($totalUnverified, 0, ',', '.') }} <span class="font-normal text-[10px] text-amber-700">({{ $persenUnverified }}%)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Rasio Antrean -->
            <div class="mt-3 p-2.5 print:p-1.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1">
                <div class="flex items-center justify-between text-[11px]">
                    <span class="text-slate-500">Cakupan Wilayah:</span>
                    <strong class="text-slate-800">{{ $kecamatanAdaAntrean }} dari {{ $totalKecamatanMaster }} Kecamatan</strong>
                </div>
                <div class="flex items-center justify-between text-[11px]">
                    <span class="text-slate-500">Rata-rata Antrean per Kecamatan:</span>
                    <strong class="text-slate-800">~{{ number_format($rataRataAntrean, 0, ',', '.') }} Izin Usaha</strong>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500 text-center">
            Antrean diverifikasi secara berkala oleh staf dinas
        </div>
    </div>

    <!-- Grafik 2 (7 Kolom): Antrean Seluruh 18 Kecamatan Kota Palembang (Horizontal Bar) -->
    <div class="lg:col-span-7 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between print-avoid-break">
        <div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2 gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Sebaran Antrean Belum Berkoordinat ({{ $totalKecamatanMaster }} Kecamatan)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Rincian lengkap izin yang belum memiliki titik koordinat di seluruh {{ $totalKecamatanMaster }} kecamatan se-Kota Palembang.
                    </p>
                </div>
                <span class="text-[11px] bg-amber-50 text-amber-800 font-semibold px-2 py-0.5 rounded border border-amber-200 shrink-0">
                    Seluruh {{ $totalKecamatanMaster }} Kecamatan
                </span>
            </div>

            <!-- Kontainer Grafik Batang Horizontal dengan Tinggi Cukup untuk 18 Kecamatan (HANYA AKTIF DI LAYAR WEB MONITOR) -->
            <div class="relative w-full mt-3 min-w-0 no-print" style="height: 460px;">
                <canvas id="chartTopKecamatan"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartTopKecamatanLabels) !!}'
                        data-unverified='{!! json_encode($chartTopKecamatanUnverified) !!}'
                        data-total='{!! json_encode($chartTopKecamatanTotal) !!}'></canvas>
            </div>

            <!-- Tabel 2 kolom kedinasan (hanya aktif saat print / PDF, menghindari grafik melorot) -->
            <div class="print-only mt-2">
                @php
                    $listKec = $topKecamatanUnverified;
                    $half = ceil($listKec->count() / 2);
                    $col1 = $listKec->slice(0, $half);
                    $col2 = $listKec->slice($half);
                @endphp
                <div class="grid grid-cols-2 gap-2 text-[10px]">
                    <div class="space-y-1">
                        @foreach($col1 as $index => $kec)
                            <div class="flex items-center justify-between py-0.5 px-1 rounded bg-slate-50 border border-slate-100">
                                <div class="flex items-center space-x-1 truncate max-w-32">
                                    <span class="text-[9px] font-mono text-slate-500 w-3 shrink-0">{{ $index + 1 }}.</span>
                                    <span class="font-medium text-slate-800 truncate">{{ $kec->nama_kecamatan }}</span>
                                </div>
                                <span class="font-mono font-bold text-amber-700 shrink-0 ml-1">{{ $kec->unverified_count }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="space-y-1">
                        @foreach($col2 as $index => $kec)
                            <div class="flex items-center justify-between py-0.5 px-1 rounded bg-slate-50 border border-slate-100">
                                <div class="flex items-center space-x-1 truncate max-w-32">
                                    <span class="text-[9px] font-mono text-slate-500 w-3.5 shrink-0">{{ $half + $index + 1 }}.</span>
                                    <span class="font-medium text-slate-800 truncate">{{ $kec->nama_kecamatan }}</span>
                                </div>
                                <span class="font-mono font-bold text-amber-700 shrink-0 ml-1">{{ $kec->unverified_count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
            <div class="text-[11px] text-amber-900 font-medium">
                @if($duaKecamatanTeratas->count() >= 2)
                    Kecamatan tertinggi antrean: <strong>{{ $duaKecamatanTeratas[0]->nama_kecamatan }} ({{ number_format($duaKecamatanTeratas[0]->unverified_count, 0, ',', '.') }})</strong> dan <strong>{{ $duaKecamatanTeratas[1]->nama_kecamatan }} ({{ number_format($duaKecamatanTeratas[1]->unverified_count, 0, ',', '.') }})</strong>
                @elseif($duaKecamatanTeratas->count() === 1)
                    Kecamatan tertinggi antrean: <strong>{{ $duaKecamatanTeratas[0]->nama_kecamatan }} ({{ number_format($duaKecamatanTeratas[0]->unverified_count, 0, ',', '.') }})</strong>
                @else
                    Seluruh kecamatan telah terverifikasi
                @endif
            </div>
            <div class="text-[11px] text-slate-500">
                Total Antrean: <strong>{{ number_format(array_sum($chartTopKecamatanUnverified), 0, ',', '.') }} Izin (100%)</strong>
            </div>
        </div>
    </div>

</div>

<!-- Footer Halaman 1 (Hanya Muncul Saat Print / PDF) -->
<div class="print-only pt-2 mt-3 border-t border-slate-300 flex items-center justify-between text-[9px] text-slate-500">
    <span>Sistem Informasi Geografis Pemetaan Usaha Pariwisata, Dinas Pariwisata Kota Palembang</span>
    <span class="font-bold">Halaman 1 dari 2</span>
</div>

<!-- Pemisah Halaman Cetak Resmi (Page Break A4) -->
<div class="print-page-break"></div>

<!-- Header Lanjutan Halaman 2 (Hanya Muncul Saat Print / PDF) -->
<div class="print-only mb-3 pb-1.5 border-b border-slate-300 flex items-center justify-between text-[9.5px] text-slate-600">
    <div class="flex items-center space-x-2">
        <img src="{{ asset('images/kotapalembang.png') }}" alt="Logo Pemkot" style="height: 20px; width: auto;" class="object-contain shrink-0">
        <span class="font-bold uppercase tracking-wider text-slate-800">Dinas Pariwisata Kota Palembang: Laporan Pemetaan &amp; Situasi Perizinan Usaha Pariwisata</span>
    </div>
    <span class="font-bold text-slate-700">Halaman 2 dari 2</span>
</div>

<!-- 3. Baris 2: kesiapan per kategori usaha & ketahanan lapangan (hanya aktif di layar web monitor) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 no-print">

    <!-- Grafik 3 (6 Kolom): Kesiapan Titik Koordinat per 11 Jenis Usaha (Stacked Bar) -->
    <div class="lg:col-span-6 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">Kesiapan Koordinat per {{ $kbliList->count() }} Jenis Usaha (KBLI)</h2>
                <span class="text-[11px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded">
                    Sektor Wisata
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Sebaran tempat usaha yang telah memiliki titik koordinat vs yang masih berupa antrean di setiap subsektor.
            </p>

            <div class="relative h-72 w-full min-w-0">
                <canvas id="chartKbli"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartKbliLabels) !!}'
                        data-verified='{!! json_encode($chartKbliVerified) !!}'
                        data-unverified='{!! json_encode($chartKbliUnverified) !!}'></canvas>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
            <div class="flex items-center space-x-3 shrink-0">
                <span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded bg-emerald-600 mr-1.5"></span>Ada Titik</span>
                <span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded bg-amber-500 mr-1.5"></span>Belum Ada Titik</span>
            </div>
            <span class="text-[11px] text-slate-500 truncate max-w-60 text-right">
                @if($kbliTertinggal)
                    {{ $kbliTertinggal->judul_kbli }} tertinggal {{ number_format($persenKbliTertinggal, 1, ',', '.') }}%
                @else
                    Seluruh sektor telah berkoordinat
                @endif
            </span>
        </div>
    </div>

    <!-- Grafik 4 (6 Kolom): Status Operasional Usaha (Buka vs Tutup per Sektor) (Grouped Bar) -->
    <div class="lg:col-span-6 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">Status Operasional Usaha per Sektor</h2>
                <span class="text-[11px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded">
                    Buka vs Tutup
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Perbandingan usaha yang aktif beroperasi vs tutup permanen pada {{ number_format($totalVerified, 0, ',', '.') }} titik terverifikasi.
            </p>

            <div class="relative h-72 w-full min-w-0">
                <canvas id="chartSurvivalKbli"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartKbliLabels) !!}'
                        data-buka='{!! json_encode($chartKbliBuka) !!}'
                        data-tutup='{!! json_encode($chartKbliTutup) !!}'></canvas>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
            <div class="flex items-center space-x-3 shrink-0">
                <span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded bg-emerald-600 mr-1.5"></span>Buka ({{ number_format($totalBuka, 0, ',', '.') }})</span>
                <span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded bg-rose-600 mr-1.5"></span>Tutup Tetap ({{ number_format($totalTutupPermanen, 0, ',', '.') }})</span>
            </div>
            <span class="text-[11px] text-slate-500 truncate max-w-64 text-right">
                @if($duaKbliRentan->count() >= 2)
                    {{ $duaKbliRentan[0]->judul_kbli }} ({{ number_format($duaKbliRentan[0]->tutup_count, 0, ',', '.') }}) &amp; {{ $duaKbliRentan[1]->judul_kbli }} ({{ number_format($duaKbliRentan[1]->tutup_count, 0, ',', '.') }}) paling rentan
                @elseif($duaKbliRentan->count() === 1)
                    {{ $duaKbliRentan[0]->judul_kbli }} ({{ number_format($duaKbliRentan[0]->tutup_count, 0, ',', '.') }}) paling rentan
                @else
                    Belum ada usaha tutup permanen
                @endif
            </span>
        </div>
    </div>

</div>

<!-- Tabel eksekutif kesiapan & status operasional 11 subsektor KBLI (hanya aktif saat print / PDF - opsi b) -->
<div class="print-only bg-white rounded-xl p-4 border border-slate-200 print-avoid-break">
    <div class="flex items-center justify-between mb-2 pb-1.5 border-b border-slate-200">
        <div>
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">Rekapitulasi Kesiapan &amp; Status Operasional {{ $kbliList->count() }} Subsektor Usaha (KBLI)</h2>
            <p class="text-[9px] text-slate-500 mt-0.5">Rincian sebaran titik koordinat presisi dan kondisi operasional lapangan per subsektor pariwisata.</p>
        </div>
        <span class="text-[9px] bg-slate-100 text-slate-700 font-bold px-2 py-0.5 rounded border border-slate-200 uppercase tracking-wide">
            {{ $kbliList->count() }} Subsektor Usaha
        </span>
    </div>

    <table class="w-full text-left border-collapse text-[9.5px]">
        <thead>
            <tr class="bg-slate-100 border-y border-slate-300 text-slate-700 font-bold uppercase tracking-wider text-[8.5px]">
                <th class="py-1 px-1.5 text-center w-6">No</th>
                <th class="py-1 px-1.5">Subsektor Wisata (KBLI)</th>
                <th class="py-1 px-1.5 text-right">Ada Titik</th>
                <th class="py-1 px-1.5 text-right">Antrean</th>
                <th class="py-1 px-1.5 text-right">Total Izin</th>
                <th class="py-1 px-1.5 text-right">Kesiapan</th>
                <th class="py-1 px-1.5 text-right text-emerald-800">Buka</th>
                <th class="py-1 px-1.5 text-right text-rose-800">Tutup Tetap</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @php
                $totVerified = 0;
                $totUnverified = 0;
                $totAll = 0;
                $totBuka = 0;
                $totTutup = 0;
            @endphp
            @foreach($kbliList as $idx => $k)
                @php
                    $totVerified += $k->verified_count;
                    $totUnverified += $k->unverified_count;
                    $totAll += $k->total_count;
                    $totBuka += $k->buka_count;
                    $totTutup += $k->tutup_count;
                    $pct = $k->total_count > 0 ? round(($k->verified_count / $k->total_count) * 100, 1) : 0;
                @endphp
                <tr class="{{ $idx % 2 == 1 ? 'bg-slate-50/60' : 'bg-white' }}">
                    <td class="py-1 px-1.5 text-center font-mono text-slate-500">{{ $idx + 1 }}</td>
                    <td class="py-1 px-1.5 font-medium text-slate-900">{{ $k->judul_kbli }}</td>
                    <td class="py-1 px-1.5 text-right font-mono text-emerald-700 font-semibold">{{ number_format($k->verified_count, 0, ',', '.') }}</td>
                    <td class="py-1 px-1.5 text-right font-mono text-amber-700">{{ number_format($k->unverified_count, 0, ',', '.') }}</td>
                    <td class="py-1 px-1.5 text-right font-mono text-slate-900 font-bold">{{ number_format($k->total_count, 0, ',', '.') }}</td>
                    <td class="py-1 px-1.5 text-right font-mono">
                        <span class="inline-block px-1 py-0.5 rounded text-[8.5px] font-bold border {{ $pct >= 50 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                            {{ $pct }}%
                        </span>
                    </td>
                    <td class="py-1 px-1.5 text-right font-mono text-emerald-700 font-semibold">{{ number_format($k->buka_count, 0, ',', '.') }}</td>
                    <td class="py-1 px-1.5 text-right font-mono text-rose-600">{{ number_format($k->tutup_count, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="bg-slate-100 border-t-2 border-slate-300 font-bold text-slate-900 text-[9px]">
                <td colspan="2" class="py-1 px-1.5 text-center uppercase tracking-wider">Total Rekapitulasi</td>
                <td class="py-1 px-1.5 text-right font-mono text-emerald-800">{{ number_format($totVerified, 0, ',', '.') }}</td>
                <td class="py-1 px-1.5 text-right font-mono text-amber-800">{{ number_format($totUnverified, 0, ',', '.') }}</td>
                <td class="py-1 px-1.5 text-right font-mono text-slate-900">{{ number_format($totAll, 0, ',', '.') }}</td>
                <td class="py-1 px-1.5 text-right font-mono text-emerald-800">{{ $totAll > 0 ? round(($totVerified / $totAll) * 100, 1) : 0 }}%</td>
                <td class="py-1 px-1.5 text-right font-mono text-emerald-800">{{ number_format($totBuka, 0, ',', '.') }}</td>
                <td class="py-1 px-1.5 text-right font-mono text-rose-700">{{ number_format($totTutup, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>

<!-- 4. Baris 3: rekapitulasi pusat usaha wisata resmi kota Palembang -->
<div class="bg-white rounded-xl p-5 shadow-xs border border-slate-200 print-avoid-break">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center space-x-2">
            <h2 class="text-sm font-bold text-slate-900">Pusat Usaha Wisata Resmi Kota Palembang</h2>
            <span class="w-2 h-2 rounded-full bg-emerald-500 print-monochrome-dot"></span>
        </div>
        <span class="text-[11px] bg-emerald-100 text-emerald-800 font-bold px-2.5 py-0.5 rounded-full print-badge-pill">
            Acuan Aktif Dinas
        </span>
    </div>

    @if($konfigurasiAktif)
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            
            <div class="md:col-span-5 p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-xs">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Standar Kebijakan Resmi:</span>
                <p class="font-bold text-slate-900 mt-0.5 leading-snug">{{ $konfigurasiAktif->nama_konfigurasi }}</p>
                <p class="text-[11px] text-slate-500 mt-1">
                    Disahkan oleh: <strong>{{ $konfigurasiAktif->user->nama_lengkap ?? 'Pimpinan Dinas' }}</strong> pada {{ $konfigurasiAktif->created_at ? $konfigurasiAktif->created_at->format('d M Y, H:i') : '-' }} WIB
                </p>
            </div>

            <div class="md:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[10px] text-slate-500 block">Jangkauan Radius:</span>
                    <strong class="text-slate-900 font-mono text-sm">{{ number_format($konfigurasiAktif->parameter_eps, 0) }} meter</strong>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[10px] text-slate-500 block">Minimal Titik:</span>
                    <strong class="text-slate-900 font-mono text-sm">{{ $konfigurasiAktif->parameter_minpts }} usaha</strong>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[10px] text-slate-500 block">Sentra Terbentuk:</span>
                    <strong class="text-emerald-700 font-mono text-sm">{{ $konfigurasiAktif->total_cluster }} Kawasan</strong>
                </div>
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[10px] text-slate-500 block">Silhouette Score:</span>
                    <strong class="text-blue-700 font-mono text-sm">{{ $konfigurasiAktif->silhouette_score !== null ? number_format((float) $konfigurasiAktif->silhouette_score, 3) : '-' }}</strong>
                </div>
            </div>

        </div>

        @php
            $totalPoints = max(0, (int) ($konfigurasiAktif->total_points ?? 0));
            $totalNoise = max(0, (int) ($konfigurasiAktif->total_noise ?? 0));
            $totalClustered = max(0, $totalPoints - $totalNoise);
            $persenClustered = $totalPoints > 0 ? round(($totalClustered / $totalPoints) * 100, 1) : 0;
            $persenNoise = $totalPoints > 0 ? round(($totalNoise / $totalPoints) * 100, 1) : 0;
        @endphp
        <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between text-xs text-slate-600 gap-2">
            <div>
                <span>Persebaran:</span>
                <strong class="text-emerald-700 font-mono ml-1">{{ number_format($totalClustered, 0, ',', '.') }} Usaha di Dalam Sentra ({{ $persenClustered }}%)</strong>
                <span class="mx-1">&bull;</span>
                <strong class="text-slate-700 font-mono">{{ number_format($totalNoise, 0, ',', '.') }} Usaha Mandiri di Luar Sentra ({{ $persenNoise }}%)</strong>
            </div>
            <div class="flex items-center space-x-4 no-print">
                <a href="{{ route('pimpinan.klaster.index') }}" class="text-ampera-800 hover:text-ampera-900 font-semibold text-[11px] inline-flex items-center space-x-1">
                    <span>Kelola Penetapan Sentra &rarr;</span>
                </a>
                <a href="{{ route('beranda') }}" target="_blank" class="text-slate-600 hover:text-slate-900 font-semibold text-[11px] inline-flex items-center space-x-1">
                    <span>Lihat Beranda Publik &rarr;</span>
                </a>
            </div>
        </div>
    @else
        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-500 text-center">
            Belum ada konfigurasi klaster resmi yang dikunci oleh Pimpinan Dinas.
        </div>
    @endif
</div>

<!-- Lembar Pengesahan Tanda Tangan Resmi (Hanya Muncul Saat Print / PDF di Halaman 2) -->
<div class="print-only mt-4 pt-2 border-t border-slate-300 print-avoid-break">
    <div class="flex justify-end">
        <div class="w-72 text-center text-xs text-slate-800">
            <p>Palembang, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
            <p class="font-bold mt-1">{{ $user->jabatan ?? 'Kepala Dinas Pariwisata Kota Palembang' }}</p>
            
            <!-- Ruang Tanda Tangan & Cap Stempel Resmi -->
            <div class="h-16 flex items-center justify-center text-slate-300 text-[10px] italic print-ttd-placeholder">
                (Ruang Cap Stempel &amp; Tanda Tangan)
            </div>
            
            <p class="font-bold text-slate-900 underline uppercase tracking-wide">
                {{ $user->nama_lengkap ?? 'Pimpinan Dinas Pariwisata' }}
            </p>
            <p class="text-[11px] text-slate-600 mt-1">
                NIP. {{ $user->nip ?: '................................................................' }}
            </p>
        </div>
    </div>
</div>

<!-- Footer Halaman 2 (Hanya Muncul Saat Print / PDF) -->
<div class="print-only pt-2 mt-3 border-t border-slate-300 flex items-center justify-between text-[9px] text-slate-500">
    <span>Sistem Informasi Geografis Pemetaan Usaha Pariwisata, Dinas Pariwisata Kota Palembang</span>
    <span class="font-bold">Halaman 2 dari 2 &bull; Dokumen Sah</span>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 0. Penyetelan Lebar Bilah Progres Skala & Risiko OSS
    document.querySelectorAll('.js-progress-bar').forEach(function (bar) {
        if (bar.dataset.width) {
            bar.style.width = bar.dataset.width + '%';
        }
    });

    // 1. Grafik Donat: Situasi Kesiapan Titik Koordinat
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

    // 2. Grafik Batang Horizontal: Sebaran Antrean Belum Berkoordinat (18 Kecamatan Kota Palembang)
    const ctxTopKecamatan = document.getElementById('chartTopKecamatan');
    if (ctxTopKecamatan) {
        const labelsTopKec = JSON.parse(ctxTopKecamatan.dataset.labels || '[]');
        const dataUnverified = JSON.parse(ctxTopKecamatan.dataset.unverified || '[]');
        const dataTotal = JSON.parse(ctxTopKecamatan.dataset.total || '[]');

        window.adminChartTopKecamatan = new Chart(ctxTopKecamatan, {
            type: 'bar',
            data: {
                labels: labelsTopKec,
                datasets: [{
                    axis: 'y',
                    label: 'Antrean Belum Ada Titik',
                    data: dataUnverified,
                    backgroundColor: '#D97706',
                    borderRadius: 4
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
                                const idx = ctx.dataIndex;
                                const unverified = ctx.raw || 0;
                                const total = dataTotal[idx] || 0;
                                const pct = total > 0 ? ((unverified / total) * 100).toFixed(1) : 0;
                                return ' Belum Ada Titik: ' + unverified.toLocaleString('id-ID') + ' dari ' + total.toLocaleString('id-ID') + ' izin (' + pct + '%)';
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
                        ticks: {
                            autoSkip: false,
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' }
                        }
                    }
                }
            }
        });
    }

    // 3. Grafik Batang Bertumpuk: Kesiapan Koordinat per 11 Kategori Usaha (KBLI)
    const ctxKbli = document.getElementById('chartKbli');
    if (ctxKbli) {
        const labelsKbli = JSON.parse(ctxKbli.dataset.labels || '[]');
        const verifiedKbli = JSON.parse(ctxKbli.dataset.verified || '[]');
        const unverifiedKbli = JSON.parse(ctxKbli.dataset.unverified || '[]');

        const cleanLabels = labelsKbli.map(l => {
            if (l.length > 20) return l.substring(0, 18) + '...';
            return l;
        });

        window.adminChartKbli = new Chart(ctxKbli, {
            type: 'bar',
            data: {
                labels: cleanLabels,
                datasets: [
                    {
                        label: 'Sudah Ada Titik',
                        data: verifiedKbli,
                        backgroundColor: '#059669',
                        borderRadius: 3,
                    },
                    {
                        label: 'Belum Ada Titik (Antrean)',
                        data: unverifiedKbli,
                        backgroundColor: '#D97706',
                        borderRadius: 3,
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
                                if (items.length > 0) return labelsKbli[items[0].dataIndex] || '';
                                return '';
                            },
                            footer: function (tooltipItems) {
                                let sum = 0;
                                tooltipItems.forEach(item => { sum += item.parsed.y; });
                                return 'Total: ' + sum.toLocaleString('id-ID') + ' izin usaha';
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

    // 4. Grafik Batang Berkelompok: Ketahanan Usaha Lapangan (Buka vs Tutup per Sektor)
    const ctxSurvival = document.getElementById('chartSurvivalKbli');
    if (ctxSurvival) {
        const labelsKbli = JSON.parse(ctxSurvival.dataset.labels || '[]');
        const dataBuka = JSON.parse(ctxSurvival.dataset.buka || '[]');
        const dataTutup = JSON.parse(ctxSurvival.dataset.tutup || '[]');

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
                        borderRadius: 3
                    },
                    {
                        label: 'Tutup Permanen',
                        data: dataTutup,
                        backgroundColor: '#E11D48',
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
                            title: function (items) {
                                if (items.length > 0) return labelsKbli[items[0].dataIndex] || '';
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

    // Pemantau perubahan ukuran layar seketika (Debounced Resize Listener)
    let adminResizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(adminResizeTimer);
        adminResizeTimer = setTimeout(() => {
            if (window.adminChartKesiapan) window.adminChartKesiapan.resize();
            if (window.adminChartTopKecamatan) window.adminChartTopKecamatan.resize();
            if (window.adminChartKbli) window.adminChartKbli.resize();
            if (window.adminChartSurvival) window.adminChartSurvival.resize();
        }, 80);
    });

    // Penyesuaian instan ukuran grafik saat dialog cetak / print dipanggil
    window.addEventListener('beforeprint', function () {
        if (window.adminChartKesiapan) window.adminChartKesiapan.resize();
        if (window.adminChartKbli) window.adminChartKbli.resize();
        if (window.adminChartSurvival) window.adminChartSurvival.resize();
    });
    window.addEventListener('afterprint', function () {
        if (window.adminChartKesiapan) window.adminChartKesiapan.resize();
        if (window.adminChartTopKecamatan) window.adminChartTopKecamatan.resize();
        if (window.adminChartKbli) window.adminChartKbli.resize();
        if (window.adminChartSurvival) window.adminChartSurvival.resize();
    });

});
</script>
@endsection
