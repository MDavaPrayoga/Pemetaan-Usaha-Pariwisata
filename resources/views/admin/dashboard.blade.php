@extends('layouts.admin')

@section('title', 'Dashboard Pemetaan Usaha Pariwisata — Dinas Pariwisata Kota Palembang')
@section('topbar-title', 'Dashboard Pemetaan Usaha')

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

<!-- Header Surat Resmi Saat Dicetak (Hanya Muncul Saat Print / PDF) -->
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
        Laporan Eksekutif Pemetaan &amp; Status Perizinan Usaha Pariwisata
    </div>
    <div class="text-[11px] text-slate-500">Tanggal Cetak: {{ date('d F Y, H:i') }} WIB</div>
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
            Dinas Pariwisata Kota Palembang &mdash; Pemantauan Status Perizinan, Titik Koordinat, &amp; Sentra Wisata
        </p>
    </div>

    <div class="flex items-center space-x-2.5">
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
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
    
    <!-- Kartu 1: Total Izin Terdaftar DPMPTSP -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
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
            <strong class="text-slate-700">18 Kecamatan</strong>
        </div>
    </div>

    <!-- Kartu 2: Koordinat Terverifikasi -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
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
            <p class="text-xs text-emerald-600 mt-1 font-medium">{{ $persenVerified }}% dari total izin usaha</p>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Status Peta:</span>
            <span class="text-emerald-700 font-semibold">Aktif Tampil</span>
        </div>
    </div>

    <!-- Kartu 3: Antrean Belum Ada Titik Koordinat -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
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
            <p class="text-xs text-amber-600 mt-1 font-medium">{{ $persenUnverified }}% butuh penentuan titik</p>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Tindak Lanjut:</span>
            <span class="text-amber-800 font-semibold">Antrean Pemetaan</span>
        </div>
    </div>

    <!-- Kartu 4: Status Operasional Lapangan -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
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
                <span class="text-xs font-bold text-emerald-600">Buka ({{ $persenBuka }}%)</span>
            </div>
            <div class="flex items-center space-x-3 text-xs text-slate-500 mt-1">
                <span>Tutup Tetap: <strong class="text-rose-600">{{ $totalTutupPermanen }}</strong></span>
                <span>&bull;</span>
                <span>Sementara: <strong class="text-amber-600">{{ $totalTutupSementara }}</strong></span>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            <span>Fokus Klaster:</span>
            <span class="text-emerald-700 font-semibold">Usaha Aktif Buka</span>
        </div>
    </div>

</div>

<!-- 2. Profil Skala Usaha & Tingkat Risiko OSS-RBA (Seluruh 2.809 Izin Usaha) -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Panel 1: Profil Skala Usaha (KBLI) -->
    <div class="bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">Profil Skala Usaha Pariwisata</h2>
                <span class="text-[11px] bg-sky-50 text-sky-800 font-semibold px-2 py-0.5 rounded border border-sky-200">
                    Kapasitas Modal
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Distribusi kapasitas usaha pariwisata Kota Palembang berdasarkan skala perizinan (2.809 entitas izin).
            </p>

            <!-- Segmented Distribution Bar (Skala Usaha) -->
            <div class="h-3 w-full rounded-full overflow-hidden flex bg-slate-100">
                <div class="bg-sky-600 h-full" style="width: 59.9%" title="Usaha Mikro: 1.682 (59,9%)"></div>
                <div class="bg-teal-600 h-full" style="width: 25.4%" title="Usaha Kecil: 714 (25,4%)"></div>
                <div class="bg-indigo-600 h-full" style="width: 10.2%" title="Usaha Besar: 286 (10,2%)"></div>
                <div class="bg-amber-600 h-full" style="width: 4.5%" title="Usaha Menengah: 127 (4,5%)"></div>
            </div>

            <!-- Grid 4 Status Skala Usaha -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4 text-xs">
                @php
                    $skalaColors = [
                        'Usaha Mikro' => ['dot' => 'bg-sky-600', 'bg' => 'bg-sky-50', 'border' => 'border-sky-100', 'text' => 'text-sky-950'],
                        'Usaha Kecil' => ['dot' => 'bg-teal-600', 'bg' => 'bg-teal-50', 'border' => 'border-teal-100', 'text' => 'text-teal-950'],
                        'Usaha Menengah' => ['dot' => 'bg-amber-600', 'bg' => 'bg-amber-50', 'border' => 'border-amber-100', 'text' => 'text-amber-950'],
                        'Usaha Besar' => ['dot' => 'bg-indigo-600', 'bg' => 'bg-indigo-50', 'border' => 'border-indigo-100', 'text' => 'text-indigo-950'],
                    ];
                @endphp
                @foreach($skalaUsahaData as $skala)
                    @php $cfg = $skalaColors[$skala['nama']] ?? ['dot' => 'bg-slate-500', 'bg' => 'bg-slate-50', 'border' => 'border-slate-100', 'text' => 'text-slate-800']; @endphp
                    <div class="p-3 rounded-lg {{ $cfg['bg'] }} border {{ $cfg['border'] }} flex flex-col justify-between">
                        <div class="flex items-center space-x-1.5 mb-1.5">
                            <span class="w-2 h-2 rounded-full {{ $cfg['dot'] }} shrink-0"></span>
                            <span class="font-bold text-[11px] {{ $cfg['text'] }} truncate">{{ $skala['nama'] }}</span>
                        </div>
                        <div>
                            <span class="text-base font-extrabold font-mono text-slate-900 block leading-tight">{{ number_format($skala['total'], 0, ',', '.') }}</span>
                            <span class="text-[11px] text-slate-500 font-medium">{{ $skala['persen'] }}%</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
            <span class="text-[11px] text-slate-700 font-medium">Dominasi UMKM: <strong>85,3% (2.396 usaha)</strong> berskala Mikro & Kecil</span>
            <span class="text-[10px] text-slate-400">Total: 2.809 Izin</span>
        </div>
    </div>

    <!-- Panel 2: Tingkat Risiko Proyek (OSS-RBA) -->
    <div class="bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">Tingkat Risiko Proyek (OSS-RBA)</h2>
                <span class="text-[11px] bg-emerald-50 text-emerald-800 font-semibold px-2 py-0.5 rounded border border-emerald-200">
                    Standar BKPM
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Klasifikasi risiko perizinan berbasis risiko operasional (PP Nomor 5 Tahun 2021).
            </p>

            <!-- Segmented Distribution Bar (Tingkat Risiko OSS) -->
            <div class="h-3 w-full rounded-full overflow-hidden flex bg-slate-100">
                <div class="bg-emerald-600 h-full" style="width: 47.6%" title="Risiko Rendah: 1.337 (47,6%)"></div>
                <div class="bg-cyan-600 h-full" style="width: 38.1%" title="Risiko Menengah Rendah: 1.071 (38,1%)"></div>
                <div class="bg-rose-600 h-full" style="width: 9.0%" title="Risiko Tinggi: 254 (9,0%)"></div>
                <div class="bg-amber-500 h-full" style="width: 5.2%" title="Risiko Menengah Tinggi: 147 (5,2%)"></div>
            </div>

            <!-- Grid 4 Status Risiko Proyek -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4 text-xs">
                @php
                    $risikoColors = [
                        'Rendah' => ['dot' => 'bg-emerald-600', 'bg' => 'bg-emerald-50', 'border' => 'border-emerald-100', 'text' => 'text-emerald-950'],
                        'Menengah Rendah' => ['dot' => 'bg-cyan-600', 'bg' => 'bg-cyan-50', 'border' => 'border-cyan-100', 'text' => 'text-cyan-950'],
                        'Menengah Tinggi' => ['dot' => 'bg-amber-500', 'bg' => 'bg-amber-50', 'border' => 'border-amber-100', 'text' => 'text-amber-950'],
                        'Tinggi' => ['dot' => 'bg-rose-600', 'bg' => 'bg-rose-50', 'border' => 'border-rose-100', 'text' => 'text-rose-950'],
                    ];
                @endphp
                @foreach($risikoOssData as $risiko)
                    @php $cfg = $risikoColors[$risiko['nama']] ?? ['dot' => 'bg-slate-500', 'bg' => 'bg-slate-50', 'border' => 'border-slate-100', 'text' => 'text-slate-800']; @endphp
                    <div class="p-3 rounded-lg {{ $cfg['bg'] }} border {{ $cfg['border'] }} flex flex-col justify-between">
                        <div class="flex items-center space-x-1.5 mb-1.5">
                            <span class="w-2 h-2 rounded-full {{ $cfg['dot'] }} shrink-0"></span>
                            <span class="font-bold text-[11px] {{ $cfg['text'] }} truncate">{{ $risiko['nama'] }}</span>
                        </div>
                        <div>
                            <span class="text-base font-extrabold font-mono text-slate-900 block leading-tight">{{ number_format($risiko['total'], 0, ',', '.') }}</span>
                            <span class="text-[11px] text-slate-500 font-medium">{{ $risiko['persen'] }}%</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
            <span class="text-[11px] text-slate-700 font-medium">Beban Pengawasan: <strong>85,7% (2.408 proyek)</strong> berisiko Rendah & Menengah Rendah</span>
            <span class="text-[10px] text-slate-400">Total: 2.809 Proyek</span>
        </div>
    </div>

</div>

<!-- 3. Baris 1: SITUASI MUTU SPASIAL & PESEBARAN ANTREAN KECAMATAN -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Grafik 1 (5 Kolom): Situasi Kesiapan Titik Koordinat (Donut Chart) -->
    <div class="lg:col-span-5 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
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

            <!-- Kontainer Grafik Donat -->
            <div class="relative h-56 w-full min-w-0">
                <canvas id="chartKesiapan"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartKesiapan['labels']) !!}'
                        data-values='{!! json_encode($chartKesiapan['data']) !!}'></canvas>
            </div>

            <!-- Rincian Faktual -->
            <div class="mt-4 space-y-2 text-xs">
                <div class="flex items-center justify-between p-2.5 rounded-lg bg-emerald-50 border border-emerald-100">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0"></span>
                        <span class="font-medium text-emerald-950">Terverifikasi (Ada Titik GPS)</span>
                    </div>
                    <div class="font-mono font-bold text-emerald-800">
                        {{ number_format($totalVerified, 0, ',', '.') }} <span class="font-normal text-[11px] text-emerald-600">({{ $persenVerified }}%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2.5 rounded-lg bg-amber-50 border border-amber-200">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span>
                        <span class="font-medium text-amber-950">Belum Ada Titik (Antrean)</span>
                    </div>
                    <div class="font-mono font-bold text-amber-800">
                        {{ number_format($totalUnverified, 0, ',', '.') }} <span class="font-normal text-[11px] text-amber-700">({{ $persenUnverified }}%)</span>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Rasio Antrean -->
            <div class="mt-3 p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1">
                <div class="flex items-center justify-between text-[11px]">
                    <span class="text-slate-500">Cakupan Wilayah:</span>
                    <strong class="text-slate-800">18 dari 18 Kecamatan</strong>
                </div>
                <div class="flex items-center justify-between text-[11px]">
                    <span class="text-slate-500">Rata-rata Antrean per Kecamatan:</span>
                    <strong class="text-slate-800">~77 Izin Usaha</strong>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500 text-center">
            Antrean diverifikasi secara berkala oleh staf dinas
        </div>
    </div>

    <!-- Grafik 2 (7 Kolom): Antrean Seluruh 18 Kecamatan Kota Palembang (Horizontal Bar) -->
    <div class="lg:col-span-7 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2 gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Sebaran Antrean Belum Berkoordinat (18 Kecamatan)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Rincian lengkap izin yang belum memiliki titik koordinat di seluruh 18 kecamatan se-Kota Palembang.
                    </p>
                </div>
                <span class="text-[11px] bg-amber-50 text-amber-800 font-semibold px-2 py-0.5 rounded border border-amber-200 shrink-0">
                    Seluruh 18 Kecamatan
                </span>
            </div>

            <!-- Kontainer Grafik Batang Horizontal dengan Tinggi Cukup untuk 18 Kecamatan -->
            <div class="relative h-[460px] w-full mt-3 min-w-0">
                <canvas id="chartTopKecamatan"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartTopKecamatanLabels) !!}'
                        data-unverified='{!! json_encode($chartTopKecamatanUnverified) !!}'
                        data-total='{!! json_encode($chartTopKecamatanTotal) !!}'></canvas>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
            <div class="text-[11px] text-amber-900 font-medium">
                Kecamatan tertinggi antrean: <strong>Ilir Barat I (220)</strong> dan <strong>Sukarami (185)</strong>
            </div>
            <div class="text-[11px] text-slate-500">
                Total Antrean Seluruh 18 Kecamatan: <strong>{{ number_format(array_sum($chartTopKecamatanUnverified), 0, ',', '.') }} Izin (100%)</strong>
            </div>
        </div>
    </div>

</div>

<!-- 3. Baris 2: KESIAPAN PER KATEGORI USAHA & KETAHANAN LAPANGAN -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Grafik 3 (6 Kolom): Kesiapan Titik Koordinat per 11 Jenis Usaha (Stacked Bar) -->
    <div class="lg:col-span-6 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">Kesiapan Koordinat per 11 Jenis Usaha (KBLI)</h2>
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
            <div class="flex items-center space-x-3">
                <span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded bg-emerald-600 mr-1.5"></span>Ada Titik</span>
                <span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded bg-amber-500 mr-1.5"></span>Belum Ada Titik</span>
            </div>
            <span class="text-[11px] text-slate-500">Biro Wisata tertinggal 66,9%</span>
        </div>
    </div>

    <!-- Grafik 4 (6 Kolom): Ketahanan Usaha Lapangan (Buka vs Tutup per Sektor) (Grouped Bar) -->
    <div class="lg:col-span-6 bg-white rounded-xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-slate-900">Ketahanan Usaha Lapangan per Sektor</h2>
                <span class="text-[11px] bg-slate-100 text-slate-700 font-semibold px-2 py-0.5 rounded">
                    Buka vs Tutup
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Perbandingan usaha yang aktif beroperasi vs tutup permanen pada 1.421 titik terverifikasi.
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
            <div class="flex items-center space-x-3">
                <span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded bg-emerald-600 mr-1.5"></span>Buka (1.281)</span>
                <span class="inline-flex items-center"><span class="w-2.5 h-2.5 rounded bg-rose-600 mr-1.5"></span>Tutup Tetap (109)</span>
            </div>
            <span class="text-[11px] text-slate-500">Restoran (66) &amp; Kafe (27) paling rentan</span>
        </div>
    </div>

</div>

<!-- 4. Baris 3: REKAPITULASI ZONASI SENTRA WISATA RESMI (DBSCAN PALEMBANG) -->
<div class="bg-white rounded-xl p-5 shadow-xs border border-slate-200">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center space-x-2">
            <h2 class="text-sm font-bold text-slate-900">Zonasi Kawasan Sentra Wisata Resmi Kota Palembang</h2>
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        </div>
        <span class="text-[11px] bg-emerald-100 text-emerald-800 font-bold px-2.5 py-0.5 rounded-full">
            Acuan Aktif Dinas
        </span>
    </div>

    @if($konfigurasiAktif)
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            
            <div class="md:col-span-5 p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-xs">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Standar Kebijakan Resmi:</span>
                <p class="font-bold text-slate-900 mt-0.5 leading-snug">{{ $konfigurasiAktif->nama_konfigurasi }}</p>
                <p class="text-[11px] text-slate-500 mt-1">
                    Disahkan oleh: <strong>{{ $konfigurasiAktif->user->nama_lengkap ?? 'Pimpinan Dinas' }}</strong> pada {{ date('d M Y, H:i', strtotime($konfigurasiAktif->created_at)) }} WIB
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
                    <strong class="text-blue-700 font-mono text-sm">{{ number_format($konfigurasiAktif->silhouette_score, 3) }}</strong>
                </div>
            </div>

        </div>

        <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between text-xs text-slate-600 gap-2">
            <div>
                <span>Pesebaran:</span>
                <strong class="text-emerald-700 font-mono ml-1">1.219 Usaha di Dalam Sentra (85,8%)</strong>
                <span class="mx-1">&bull;</span>
                <strong class="text-slate-700 font-mono">{{ $konfigurasiAktif->total_noise }} Usaha Mandiri di Luar Sentra (14,2%)</strong>
            </div>
            <a href="{{ route('peta.zonasi') }}" target="_blank" class="text-ampera-800 hover:text-ampera-900 font-semibold text-[11px] inline-flex items-center space-x-1 no-print">
                <span>Buka Peta Zonasi Sentra Wisata &rarr;</span>
            </a>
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

});
</script>
@endsection
