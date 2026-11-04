@extends('layouts.admin')

@section('title', 'Dashboard Mutu & Statistik Data Geospasial — Dinas Pariwisata Kota Palembang')
@section('topbar-title', 'Dashboard Mutu & Statistik Data')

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
        Laporan Eksekutif Mutu Geospasial, Tunggakan Verifikasi, &amp; Klaster Usaha Pariwisata
    </div>
    <div class="text-[11px] text-slate-500">Tanggal Cetak: {{ date('d F Y, H:i') }} WIB</div>
</div>

<!-- Header Judul Toolbar Halaman & Tombol Cetak (No-Print) -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200 no-print">
    <div>
        <div class="flex items-center space-x-2.5">
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Audit Mutu Geospasial &amp; Statistik Pariwisata</h1>
            @if(auth()->user()->isPimpinan())
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200 uppercase tracking-wider">Akses Pimpinan</span>
            @else
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 uppercase tracking-wider">Akses Administrator</span>
            @endif
        </div>
        <p class="text-xs text-slate-500 mt-1">
            Pemantauan Kesiapan Spasial, Tunggakan Belum Terverifikasi, Ketahanan Usaha, &amp; Acuan Klaster Resmi Kota Palembang
        </p>
    </div>

    <div class="flex items-center space-x-2.5">
        <!-- Tombol Cetak / Ekspor Laporan Resmi -->
        <button type="button" 
                onclick="window.print()" 
                class="inline-flex items-center space-x-2 bg-ampera-800 hover:bg-ampera-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-xs transition duration-150 cursor-pointer">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak Rekapitulasi</span>
        </button>
    </div>
</div>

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

    <!-- Kartu 3: Tunggakan Belum Ada Titik Koordinat (Fokus Utama) -->
    <div class="bg-white border border-amber-300 rounded-2xl p-5 shadow-xs flex flex-col justify-between relative overflow-hidden bg-gradient-to-br from-white via-white to-amber-50/50">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-amber-800 uppercase tracking-wider">Tunggakan Belum Verif</span>
            <div class="p-2.5 rounded-xl bg-amber-100 text-amber-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>
        <div>
            <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 font-mono tracking-tight">{{ number_format($totalUnverified, 0, ',', '.') }}</p>
            <p class="text-xs text-amber-700 mt-1 font-semibold">{{ $persenUnverified }}% butuh pelengkapan titik</p>
        </div>
        <div class="mt-3 pt-3 border-t border-amber-200/70 flex items-center justify-between text-[11px] text-slate-500">
            <span>Urgensi Pengayaan:</span>
            <strong class="text-amber-800">Prioritas Verifikasi</strong>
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
            <span class="text-rose-600 font-semibold">{{ $totalTutupPermanen }} tempat usaha</span>
        </div>
    </div>

</div>

<!-- 2. Baris Grafik Bagian 1: FOKUS DATA BELUM TERVERIFIKASI -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Grafik 1 (Kiri - 5 Kolom): Audit Kesiapan Mutu Geospasial (Doughnut Chart) -->
    <div class="lg:col-span-5 bg-white rounded-2xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-base font-bold text-slate-900">Audit Kesiapan Geospasial Master</h2>
                <span class="text-xs bg-amber-50 text-amber-800 font-semibold px-2.5 py-1 rounded-md border border-amber-200">
                    Proporsi Spasial
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Perbandingan data izin yang telah memiliki titik koordinat vs antrean yang belum berkoordinat.
            </p>

            <!-- Kontainer Grafik Donat Kesiapan Mutu -->
            <div class="relative h-60 w-full min-w-0">
                <canvas id="chartKesiapanSpasial"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartKesiapanSpasial['labels']) !!}'
                        data-values='{!! json_encode($chartKesiapanSpasial['data']) !!}'></canvas>
            </div>

            <!-- Detail Faktual Kesiapan -->
            <div class="mt-4 space-y-2 text-xs">
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-100">
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-600 shrink-0"></span>
                        <span class="font-semibold text-emerald-950">Terverifikasi (Ada Titik GPS)</span>
                    </div>
                    <div class="font-mono font-bold text-emerald-800">
                        {{ number_format($totalVerified, 0, ',', '.') }} <span class="font-normal text-[11px] text-emerald-600">({{ $persenVerified }}%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2.5 rounded-xl bg-amber-50/70 border border-amber-200">
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500 shrink-0"></span>
                        <span class="font-bold text-amber-950">Belum Ada Titik (Tunggakan)</span>
                    </div>
                    <div class="font-mono font-bold text-amber-800">
                        {{ number_format($totalUnverified, 0, ',', '.') }} <span class="font-normal text-[11px] text-amber-700">({{ $persenUnverified }}%)</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500 text-center">
            Target dinas: 100% perizinan OSS-RBA terpetakan secara presisi
        </div>
    </div>

    <!-- Grafik 2 (Kanan - 7 Kolom): Peringkat 10 Kecamatan Tunggakan Belum Verif Terbanyak (Horizontal Bar) -->
    <div class="lg:col-span-7 bg-white rounded-2xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2 gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Prioritas Verifikasi 10 Kecamatan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kecamatan dengan beban tunggakan usaha belum memiliki titik koordinat terbanyak.</p>
                </div>
                <span class="text-xs bg-rose-50 text-rose-800 font-semibold px-2.5 py-1 rounded-md border border-rose-200 shrink-0">
                    Beban Kerja Admin
                </span>
            </div>

            <!-- Kontainer Grafik Batang Horizontal -->
            <div class="relative h-80 w-full mt-2 min-w-0">
                <canvas id="chartTopKecamatan"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartTopKecamatanLabels) !!}'
                        data-unverified='{!! json_encode($chartTopKecamatanUnverified) !!}'
                        data-total='{!! json_encode($chartTopKecamatanTotal) !!}'></canvas>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
            <div class="flex items-center space-x-2 text-[11px] text-amber-800">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span>
                <span>Prioritas Utama: <strong>Ilir Barat I (220)</strong> dan <strong>Sukarami (185)</strong></span>
            </div>
            <div class="text-[11px] text-slate-400">
                Total Tunggakan 10 Wilayah Ini: <strong>{{ number_format(array_sum($chartTopKecamatanUnverified), 0, ',', '.') }} Usaha</strong>
            </div>
        </div>
    </div>

</div>

<!-- 3. Baris Grafik Bagian 2: SEBARAN 11 KBLI & KETAHANAN OPERASIONAL -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Grafik 3 (Kiri - 8 Kolom): Kesiapan Koordinat per 11 KBLI Subsektor Wisata (Stacked Bar) -->
    <div class="lg:col-span-8 bg-white rounded-2xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-2 gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Kesiapan Spasial per 11 Subsektor Usaha (KBLI)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Rasio tempat usaha terverifikasi vs tunggakan belum ada koordinat per bidang usaha.</p>
                </div>
                <span class="text-xs bg-slate-100 text-slate-700 font-semibold px-2.5 py-1 rounded-md border border-slate-200 shrink-0">
                    11 Bidang KBLI
                </span>
            </div>

            <!-- Kontainer Grafik Batang Bertumpuk KBLI -->
            <div class="relative h-80 w-full mt-4 min-w-0">
                <canvas id="chartKbli"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartKbliLabels) !!}'
                        data-verified='{!! json_encode($chartKbliVerified) !!}'
                        data-unverified='{!! json_encode($chartKbliUnverified) !!}'></canvas>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-1.5">
                    <span class="w-3 h-3 rounded bg-emerald-600 shrink-0"></span>
                    <span>Sudah Ada Titik</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <span class="w-3 h-3 rounded bg-amber-500 shrink-0"></span>
                    <span>Belum Ada Titik (Tunggakan)</span>
                </div>
            </div>
            <div class="text-[11px] text-slate-500">
                Biro Wisata Tertinggi Tunggakan Relatif: <strong>66,9%</strong>
            </div>
        </div>
    </div>

    <!-- Grafik 4 (Kanan - 4 Kolom): Ketahanan Operasional Industri Pariwisata (Doughnut) -->
    <div class="lg:col-span-4 bg-white rounded-2xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-base font-bold text-slate-900">Ketahanan Operasional</h2>
                <span class="text-xs bg-emerald-50 text-emerald-800 font-semibold px-2.5 py-1 rounded-md border border-emerald-200">
                    Faktual
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">Status riil 1.421 tempat usaha yang telah diverifikasi.</p>

            <!-- Kontainer Grafik Donat -->
            <div class="relative h-56 w-full min-w-0">
                <canvas id="chartOperasional"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartOperasional['labels']) !!}'
                        data-values='{!! json_encode($chartOperasional['data']) !!}'></canvas>
            </div>

            <div class="mt-4 space-y-2 text-xs">
                <div class="flex items-center justify-between p-2 rounded-xl bg-emerald-50/70 border border-emerald-100">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0"></span>
                        <span class="font-semibold text-emerald-950">Aktif Buka</span>
                    </div>
                    <div class="font-mono font-bold text-emerald-800">
                        {{ number_format($totalBuka, 0, ',', '.') }} <span class="font-normal text-[11px] text-emerald-600">({{ $persenBuka }}%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2 rounded-xl bg-rose-50/70 border border-rose-100">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-600 shrink-0"></span>
                        <span class="font-semibold text-rose-950">Tutup Permanen</span>
                    </div>
                    <div class="font-mono font-bold text-rose-800">
                        {{ number_format($totalTutupPermanen, 0, ',', '.') }} <span class="font-normal text-[11px] text-rose-600">({{ round(($totalTutupPermanen / max(1, $totalVerified)) * 100, 1) }}%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between p-2 rounded-xl bg-amber-50/70 border border-amber-100">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-600 shrink-0"></span>
                        <span class="font-semibold text-amber-950">Tutup Sementara</span>
                    </div>
                    <div class="font-mono font-bold text-amber-800">
                        {{ number_format($totalTutupSementara, 0, ',', '.') }} <span class="font-normal text-[11px] text-amber-600">({{ round(($totalTutupSementara / max(1, $totalVerified)) * 100, 1) }}%)</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500 text-center">
            Pembaruan berkala melalui verifikasi lapangan
        </div>
    </div>

</div>

<!-- 4. Baris Grafik Bagian 3: SKALA USAHA, SERAPAN TENAGA KERJA, & ACUAN RESMI DBSCAN -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Grafik 5 (Kiri - 6 Kolom): Piramida Skala Usaha & Serapan Tenaga Kerja (Bar Chart) -->
    <div class="lg:col-span-6 bg-white rounded-2xl p-6 shadow-xs border border-slate-200 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-base font-bold text-slate-900">Struktur Skala Usaha Pariwisata (OSS-RBA)</h2>
                <span class="text-xs bg-ampera-50 text-ampera-900 font-semibold px-2.5 py-1 rounded-md border border-ampera-100">
                    Struktur Ekonomi
                </span>
            </div>
            <p class="text-xs text-slate-500 mb-4">
                Distribusi skala usaha dan kontribusi terhadap serapan tenaga kerja sektor pariwisata.
            </p>

            <!-- Kontainer Grafik Batang Skala Usaha -->
            <div class="relative h-60 w-full min-w-0">
                <canvas id="chartSkala"
                        class="w-full h-full block"
                        data-labels='{!! json_encode($chartSkalaLabels) !!}'
                        data-values='{!! json_encode($chartSkalaData) !!}'></canvas>
            </div>
        </div>

        <!-- Ringkasan Serapan Tenaga Kerja -->
        <div class="mt-4 pt-3 border-t border-slate-100 grid grid-cols-2 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-[11px] text-slate-500 block">Total Serapan Tenaga Kerja:</span>
                <strong class="font-mono text-base text-slate-900 font-extrabold">{{ number_format($totalTki, 0, ',', '.') }} Orang</strong>
                <span class="text-[10px] text-slate-500 block mt-0.5">Pekerja lokal di sektor wisata</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-[11px] text-slate-500 block">Rata-rata Tenaga Kerja:</span>
                <strong class="font-mono text-base text-slate-900 font-extrabold">{{ $avgTki }} Orang / Usaha</strong>
                <span class="text-[10px] text-slate-500 block mt-0.5">Didominasi UMKM Mikro</span>
            </div>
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

                    <!-- Keterangan Proporsi Spasial Klaster -->
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs flex items-center justify-between text-slate-600">
                        <div>
                            <span>Usaha Terkelompok (Klaster):</span>
                            <strong class="text-emerald-700 font-mono ml-1">1.219 Usaha (85,8%)</strong>
                        </div>
                        <div>
                            <span>Titik Mandiri (Noise):</span>
                            <strong class="text-slate-700 font-mono ml-1">{{ $konfigurasiAktif->total_noise }} Usaha (14,2%)</strong>
                        </div>
                    </div>
                </div>
            @else
                <div class="p-6 rounded-xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-slate-500">
                    <p class="font-semibold text-slate-700">Belum Ada Parameter Resmi yang Dikunci</p>
                    <p class="mt-1">Pimpinan Dinas dapat menetapkan konfigurasi resmi melalui halaman Pusat Usaha Wisata.</p>
                </div>
            @endif
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between no-print">
            <span class="text-[11px] text-slate-400">Algoritma DBSCAN Geospasial Haversine</span>
            <a href="{{ route('peta.zonasi') }}" target="_blank" class="text-xs font-semibold text-ampera-800 hover:text-ampera-900 transition flex items-center space-x-1">
                <span>Buka Simulasi Peta Zonasi</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 1. Grafik Donat: Audit Kesiapan Mutu Geospasial (Terverifikasi vs Belum Terverifikasi)
    const ctxKesiapan = document.getElementById('chartKesiapanSpasial');
    if (ctxKesiapan) {
        const labelsKesiapan = JSON.parse(ctxKesiapan.dataset.labels || '[]');
        const valuesKesiapan = JSON.parse(ctxKesiapan.dataset.values || '[]');

        window.adminChartKesiapan = new Chart(ctxKesiapan, {
            type: 'doughnut',
            data: {
                labels: labelsKesiapan,
                datasets: [{
                    data: valuesKesiapan,
                    backgroundColor: ['#059669', '#F59E0B'],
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
                                return ' ' + ctx.label + ': ' + val.toLocaleString('id-ID') + ' izin (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Grafik Batang Horizontal: Peringkat 10 Kecamatan dengan Tunggakan Belum Terverifikasi Terbanyak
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
                    label: 'Tunggakan Belum Verif',
                    data: dataUnverified,
                    backgroundColor: '#D97706',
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
                                const idx = ctx.dataIndex;
                                const unverified = ctx.raw || 0;
                                const total = dataTotal[idx] || 0;
                                const pct = total > 0 ? ((unverified / total) * 100).toFixed(1) : 0;
                                return ' Belum Verif: ' + unverified.toLocaleString('id-ID') + ' dari ' + total.toLocaleString('id-ID') + ' izin (' + pct + '%)';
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

    // 3. Grafik Batang Bertumpuk: Kesiapan Spasial per 11 KBLI Subsektor Pariwisata
    const ctxKbli = document.getElementById('chartKbli');
    if (ctxKbli) {
        const labelsKbli = JSON.parse(ctxKbli.dataset.labels || '[]');
        const verifiedKbli = JSON.parse(ctxKbli.dataset.verified || '[]');
        const unverifiedKbli = JSON.parse(ctxKbli.dataset.unverified || '[]');

        // Singkatkan label panjang untuk kenyamanan tampilan
        const cleanLabels = labelsKbli.map(l => {
            if (l.length > 25) return l.substring(0, 22) + '...';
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
                        borderRadius: 4,
                    },
                    {
                        label: 'Belum Ada Titik (Tunggakan)',
                        data: unverifiedKbli,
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
                            title: function (items) {
                                if (items.length > 0) {
                                    return labelsKbli[items[0].dataIndex] || '';
                                }
                                return '';
                            },
                            footer: function (tooltipItems) {
                                let sum = 0;
                                tooltipItems.forEach(item => { sum += item.parsed.y; });
                                return 'Total: ' + sum + ' izin usaha';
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

    // 4. Grafik Donat: Ketahanan Operasional Industri Pariwisata
    const ctxOperasional = document.getElementById('chartOperasional');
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

    // 5. Grafik Batang: Piramida Skala Usaha Pariwisata
    const ctxSkala = document.getElementById('chartSkala');
    if (ctxSkala) {
        const labelsSkala = JSON.parse(ctxSkala.dataset.labels || '[]');
        const dataSkala = JSON.parse(ctxSkala.dataset.values || '[]');

        window.adminChartSkala = new Chart(ctxSkala, {
            type: 'bar',
            data: {
                labels: labelsSkala,
                datasets: [{
                    label: 'Jumlah Usaha',
                    data: dataSkala,
                    backgroundColor: ['#059669', '#0284C7', '#D97706', '#8B1E2D'],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        padding: 10,
                        callbacks: {
                            label: function (ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const val = ctx.raw || 0;
                                const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                return ' ' + ctx.label + ': ' + val.toLocaleString('id-ID') + ' Tempat Usaha (' + pct + '%)';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' } }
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
            if (window.adminChartOperasional) window.adminChartOperasional.resize();
            if (window.adminChartSkala) window.adminChartSkala.resize();
        }, 80);
    });

});
</script>
@endsection
