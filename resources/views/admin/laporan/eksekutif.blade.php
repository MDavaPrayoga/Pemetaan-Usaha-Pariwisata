<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Eksekutif Pemetaan Usaha Pariwisata — Dinas Pariwisata Kota Palembang</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Gaya Layar Pratinjau (Screen Preview) */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #e2e8f0;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }

        .a4-sheet {
            width: 210mm;
            min-height: 297mm;
            height: 297mm;
            max-height: 297mm;
            margin: 20px auto;
            padding: 10mm 12mm;
            background: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Gaya Khusus Cetak / PDF (Print Mode) */
        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }
            body {
                background: transparent !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .a4-sheet {
                width: 210mm !important;
                height: 297mm !important;
                max-height: 297mm !important;
                margin: 0 !important;
                padding: 10mm 12mm !important;
                box-shadow: none !important;
                page-break-after: always !important;
                break-after: page !important;
                overflow: hidden !important;
                border-radius: 0 !important;
            }
            .a4-sheet:last-child {
                page-break-after: auto !important;
                break-after: auto !important;
            }
            .shadow-xs, .shadow-sm, .shadow-md, .shadow-lg {
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="antialiased">

    <!-- Bilah Alat Mengambang di Atas (Hanya Muncul di Layar Monitor, Disembunyikan Saat Cetak) -->
    <div class="sticky top-0 z-50 bg-slate-900/95 backdrop-blur text-white px-4 py-3 shadow-md border-b border-slate-800 no-print">
        <div class="max-w-[210mm] mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/palembang.png') }}" alt="Logo Pemkot" class="h-7 w-auto object-contain">
                <div>
                    <h1 class="text-xs font-bold leading-tight uppercase tracking-wider text-slate-100">Pratinjau Dokumen Eksekutif Resmi</h1>
                    <p class="text-[11px] text-slate-400">Standar 2 Lembar A4 Portrait &bull; Dinas Pariwisata Kota Palembang</p>
                </div>
            </div>

            <div class="flex items-center space-x-2.5">
                <a href="{{ route('admin.dashboard') }}" 
                   class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 transition duration-150">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Dashboard</span>
                </a>

                <button type="button" 
                        onclick="window.print()" 
                        class="inline-flex items-center space-x-1.5 px-4 py-1.5 rounded-lg text-xs font-bold bg-ampera-700 hover:bg-ampera-600 text-white shadow transition duration-150 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak / Simpan PDF</span>
                </button>
            </div>
        </div>
    </div>


    <!-- ========================================================================================= -->
    <!-- LEMBAR 1: RINGKASAN EKSEKUTIF, AUDIT SPASIAL & PESEBARAN WILAYAH 18 KECAMATAN             -->
    <!-- ========================================================================================= -->
    <div class="a4-sheet">

        <!-- Konten Utama Lembar 1 -->
        <div class="space-y-3.5">
            
            <!-- 1. Kop Surat Resmi Kedinasan (2 Logo Berdampingan) -->
            <div>
                <div class="flex items-center justify-between pb-2">
                    <!-- Logo Kiri: Pemkot Palembang -->
                    <img src="{{ asset('images/palembang.png') }}" alt="Logo Pemkot Palembang" class="h-14 w-auto object-contain">
                    
                    <!-- Identitas Instansi (Tengah) -->
                    <div class="text-center px-4 flex-1">
                        <h1 class="text-xs font-bold uppercase tracking-widest text-slate-800">Pemerintah Kota Palembang</h1>
                        <h2 class="text-base font-extrabold uppercase text-slate-900 tracking-wide mt-0.5">Dinas Pariwisata</h2>
                        <p class="text-[10px] text-slate-600 leading-tight mt-0.5">Jl. Gubernur H. A Bastari, 15 Ulu, Kecamatan Seberang Ulu I, Kota Palembang, Sumatera Selatan 30252</p>
                        <p class="text-[9px] text-slate-500 mt-0.5">Laman Resmi: pariwisata.palembang.go.id &bull; Pos-el: dinaspariwisatapalembang@gmail.com</p>
                    </div>

                    <!-- Logo Kanan: Charming Palembang (Warna) -->
                    <img src="{{ asset('images/charmingwarna.png') }}" alt="Logo Charming Palembang" class="h-10 w-auto object-contain">
                </div>
                
                <!-- Garis Ganda Kop Surat Kedinasan -->
                <div class="border-t-2 border-slate-900 mt-0.5"></div>
                <div class="border-t border-slate-900 mt-0.5 mb-2"></div>

                <!-- Judul Dokumen Laporan & Metadata Resmi -->
                <div class="text-center mb-1">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 underline inline-block">Laporan Eksekutif Pemetaan &amp; Situasi Perizinan Usaha Pariwisata</h3>
                    <div class="flex items-center justify-between text-[9.5px] text-slate-600 mt-1 px-1">
                        <span>Nomor Dokumen: 556/DISPAR/SPASIAL/{{ date('Y') }}</span>
                        <span>Tanggal Cetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }} WIB</span>
                        <span>Sifat: Eksekutif Kedinasan</span>
                    </div>
                </div>
            </div>

            <!-- 2. Empat Kartu KPI Utama (Ringkasan Data Perizinan) -->
            <div class="grid grid-cols-4 gap-2.5">
                
                <!-- Kartu 1: Total Izin -->
                <div class="p-2.5 rounded-lg border border-slate-200 bg-slate-50">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block leading-tight">Total Izin DPMPTSP</span>
                    <p class="text-xl font-extrabold text-slate-900 font-mono mt-0.5">{{ number_format($totalSemua, 0, ',', '.') }}</p>
                    <p class="text-[10px] text-slate-500 mt-0.5 leading-tight">Basis Data 18 Kecamatan</p>
                </div>

                <!-- Kartu 2: Terverifikasi Koordinat -->
                <div class="p-2.5 rounded-lg border border-emerald-200 bg-emerald-50/70">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 block leading-tight">Ada Koordinat</span>
                    <p class="text-xl font-extrabold text-emerald-700 font-mono mt-0.5">{{ number_format($totalVerified, 0, ',', '.') }}</p>
                    <p class="text-[10px] text-emerald-600 mt-0.5 leading-tight font-medium">{{ $persenVerified }}% dari total izin</p>
                </div>

                <!-- Kartu 3: Belum Ada Koordinat (Antrean) -->
                <div class="p-2.5 rounded-lg border border-amber-200 bg-amber-50/70">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 block leading-tight">Belum Ada Titik</span>
                    <p class="text-xl font-extrabold text-amber-700 font-mono mt-0.5">{{ number_format($totalUnverified, 0, ',', '.') }}</p>
                    <p class="text-[10px] text-amber-600 mt-0.5 leading-tight font-medium">{{ $persenUnverified }}% antrean pemetaan</p>
                </div>

                <!-- Kartu 4: Status Lapangan Buka -->
                <div class="p-2.5 rounded-lg border border-slate-200 bg-slate-50">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-700 block leading-tight">Status Lapangan</span>
                    <div class="flex items-baseline space-x-1 mt-0.5">
                        <p class="text-xl font-extrabold text-slate-900 font-mono">{{ number_format($totalBuka, 0, ',', '.') }}</p>
                        <span class="text-[10px] font-bold text-emerald-600">Buka ({{ $persenBuka }}%)</span>
                    </div>
                    <p class="text-[9.5px] text-slate-500 mt-0.5 leading-tight">Tutup Tetap: <strong class="text-rose-600">{{ $totalTutupPermanen }}</strong></p>
                </div>

            </div>

            <!-- 3. Profil Skala Usaha & Tingkat Risiko Proyek OSS-RBA (2 Kolom) -->
            <div class="grid grid-cols-2 gap-3">
                
                <!-- Panel Skala Usaha -->
                <div class="p-3 rounded-lg border border-slate-200 bg-white">
                    <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-slate-100">
                        <h4 class="text-xs font-bold text-slate-900">Profil Skala Usaha Pariwisata</h4>
                        <span class="text-[9px] font-semibold text-slate-500 uppercase">Kapasitas Modal</span>
                    </div>
                    <div class="space-y-1.5">
                        @php
                            $skalaColors = [
                                'Usaha Mikro' => 'bg-ampera-800',
                                'Usaha Kecil' => 'bg-sky-700',
                                'Usaha Menengah' => 'bg-amber-600',
                                'Usaha Besar' => 'bg-slate-700',
                            ];
                        @endphp
                        @foreach($skalaUsahaData as $skala)
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-0.5">
                                    <span class="text-slate-700">{{ $skala['nama'] }}</span>
                                    <span class="font-mono font-bold text-slate-900">{{ number_format($skala['total'], 0, ',', '.') }} <span class="text-slate-400 font-normal">({{ $skala['persen'] }}%)</span></span>
                                </div>
                                <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                    <div class="{{ $skalaColors[$skala['nama']] ?? 'bg-slate-600' }} h-full rounded-full js-progress-bar" data-width="{{ $skala['persen'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-2 pt-1.5 border-t border-slate-100 text-[10px] text-slate-500 flex justify-between">
                        <span>Dominasi UMKM: <strong>85,3%</strong> Mikro &amp; Kecil</span>
                        <span class="font-mono">Total: 2.809 Izin</span>
                    </div>
                </div>

                <!-- Panel Tingkat Risiko OSS -->
                <div class="p-3 rounded-lg border border-slate-200 bg-white">
                    <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-slate-100">
                        <h4 class="text-xs font-bold text-slate-900">Tingkat Risiko Proyek (OSS-RBA)</h4>
                        <span class="text-[9px] font-semibold text-slate-500 uppercase">Standar BKPM</span>
                    </div>
                    <div class="space-y-1.5">
                        @php
                            $risikoColors = [
                                'Rendah' => 'bg-emerald-600',
                                'Menengah Rendah' => 'bg-sky-600',
                                'Menengah Tinggi' => 'bg-amber-500',
                                'Tinggi' => 'bg-rose-600',
                            ];
                        @endphp
                        @foreach($risikoOssData as $risiko)
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-0.5">
                                    <span class="text-slate-700">{{ $risiko['nama'] }}</span>
                                    <span class="font-mono font-bold text-slate-900">{{ number_format($risiko['total'], 0, ',', '.') }} <span class="text-slate-400 font-normal">({{ $risiko['persen'] }}%)</span></span>
                                </div>
                                <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                    <div class="{{ $risikoColors[$risiko['nama']] ?? 'bg-slate-600' }} h-full rounded-full js-progress-bar" data-width="{{ $risiko['persen'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-2 pt-1.5 border-t border-slate-100 text-[10px] text-slate-500 flex justify-between">
                        <span>Beban Pengawasan: <strong>85,7%</strong> Rendah &amp; Menengah</span>
                        <span class="font-mono">Total: 2.809 Proyek</span>
                    </div>
                </div>

            </div>

            <!-- 4. Baris 1: Situasi Kesiapan Spasial & Rincian Sebaran Antrean 18 Kecamatan -->
            <div class="grid grid-cols-12 gap-3 items-start">
                
                <!-- Kiri (5 Kolom): Diagram Donat Kesiapan Titik Koordinat -->
                <div class="col-span-5 p-3 rounded-lg border border-slate-200 bg-white">
                    <div class="flex items-center justify-between mb-1 pb-1 border-b border-slate-100">
                        <h4 class="text-xs font-bold text-slate-900">Situasi Kesiapan Titik Koordinat</h4>
                        <span class="text-[9px] font-semibold text-slate-500 uppercase">Audit GPS</span>
                    </div>

                    <!-- Donut Chart Container (Tinggi Terkontrol Presisi) -->
                    <div class="relative w-full my-2 flex items-center justify-center" style="height: 125px;">
                        <canvas id="chartPrintKesiapan"
                                data-labels='{!! json_encode($chartKesiapan['labels']) !!}'
                                data-values='{!! json_encode($chartKesiapan['data']) !!}'></canvas>
                    </div>

                    <!-- Rincian Faktual Kesiapan -->
                    <div class="space-y-1.5 text-xs">
                        <div class="flex items-center justify-between p-1.5 rounded bg-emerald-50 border border-emerald-100 text-[11px]">
                            <div class="flex items-center space-x-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                                <span class="font-medium text-emerald-950">Terverifikasi (Ada GPS)</span>
                            </div>
                            <span class="font-mono font-bold text-emerald-800">{{ number_format($totalVerified, 0, ',', '.') }} ({{ $persenVerified }}%)</span>
                        </div>

                        <div class="flex items-center justify-between p-1.5 rounded bg-amber-50 border border-amber-200 text-[11px]">
                            <div class="flex items-center space-x-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                <span class="font-medium text-amber-950">Belum Ada Titik (Antrean)</span>
                            </div>
                            <span class="font-mono font-bold text-amber-800">{{ number_format($totalUnverified, 0, ',', '.') }} ({{ $persenUnverified }}%)</span>
                        </div>
                    </div>

                    <div class="mt-2 pt-1 border-t border-slate-100 text-[10px] text-slate-500 text-center">
                        Cakupan Wilayah: <strong>18 dari 18 Kecamatan</strong>
                    </div>
                </div>

                <!-- Kanan (7 Kolom): Rincian Sebaran Antrean di Seluruh 18 Kecamatan (Tabel 2 Kolom Kedinasan) -->
                <div class="col-span-7 p-3 rounded-lg border border-slate-200 bg-white">
                    <div class="flex items-center justify-between mb-1 pb-1 border-b border-slate-100">
                        <h4 class="text-xs font-bold text-slate-900">Sebaran Antrean Belum Berkoordinat (18 Kecamatan)</h4>
                        <span class="text-[9px] font-semibold text-amber-800 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">
                            Total: 1.388 Izin
                        </span>
                    </div>

                    <!-- Tabel 2 Kolom Berdampingan untuk 18 Kecamatan (Rapi, Terbaca, Tanpa Masalah Canvas) -->
                    @php
                        $listKec = $topKecamatanUnverified;
                        $half = ceil($listKec->count() / 2);
                        $col1 = $listKec->slice(0, $half);
                        $col2 = $listKec->slice($half);
                    @endphp

                    <div class="grid grid-cols-2 gap-2 mt-1.5 text-[10.5px]">
                        
                        <!-- Kolom A (9 Kecamatan Teratas) -->
                        <div class="space-y-1">
                            @foreach($col1 as $index => $kec)
                                <div class="flex items-center justify-between py-0.5 px-1 rounded bg-slate-50 border border-slate-100">
                                    <div class="flex items-center space-x-1 truncate max-w-32">
                                        <span class="text-[9px] font-mono text-slate-400 w-3 shrink-0">{{ $index + 1 }}.</span>
                                        <span class="font-medium text-slate-800 truncate">{{ $kec->nama_kecamatan }}</span>
                                    </div>
                                    <span class="font-mono font-bold text-amber-700 shrink-0 ml-1">{{ $kec->unverified_count }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Kolom B (9 Kecamatan Berikutnya) -->
                        <div class="space-y-1">
                            @foreach($col2 as $index => $kec)
                                <div class="flex items-center justify-between py-0.5 px-1 rounded bg-slate-50 border border-slate-100">
                                    <div class="flex items-center space-x-1 truncate max-w-32">
                                        <span class="text-[9px] font-mono text-slate-400 w-3.5 shrink-0">{{ $half + $index + 1 }}.</span>
                                        <span class="font-medium text-slate-800 truncate">{{ $kec->nama_kecamatan }}</span>
                                    </div>
                                    <span class="font-mono font-bold text-amber-700 shrink-0 ml-1">{{ $kec->unverified_count }}</span>
                                </div>
                            @endforeach
                        </div>

                    </div>

                    <div class="mt-2 pt-1.5 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-600">
                        <span>Antrean Tertinggi: <strong>Ilir Barat I (220)</strong> &bull; <strong>Sukarami (185)</strong></span>
                        <span class="text-slate-400">Rata-rata: ~77 izin/kecamatan</span>
                    </div>
                </div>

            </div>

        </div>

        <!-- Footer Resmi Lembar 1 -->
        <div class="pt-2 border-t border-slate-300 flex items-center justify-between text-[9.5px] text-slate-500">
            <span>Sistem Informasi Geografis Pemetaan Usaha Pariwisata &mdash; Dinas Pariwisata Kota Palembang</span>
            <span class="font-bold">Halaman 1 dari 2</span>
        </div>

    </div>


    <!-- ========================================================================================= -->
    <!-- LEMBAR 2: KESIAPAN SEKTOR USAHA, SENTRA WISATA & LEMBAR PENGESAHAN KEPALA DINAS            -->
    <!-- ========================================================================================= -->
    <div class="a4-sheet">

        <!-- Konten Utama Lembar 2 -->
        <div class="space-y-4">
            
            <!-- 1. Header Lanjutan Lembar 2 -->
            <div>
                <div class="flex items-center justify-between pb-1.5 border-b border-slate-300 text-[10px] text-slate-600">
                    <div class="flex items-center space-x-2">
                        <img src="{{ asset('images/palembang.png') }}" alt="Logo Pemkot" class="h-6 w-auto object-contain">
                        <span class="font-bold uppercase tracking-wider text-slate-800">Dinas Pariwisata Kota Palembang &mdash; Laporan Eksekutif Pemetaan Usaha</span>
                    </div>
                    <span class="font-bold text-slate-700">Halaman 2 dari 2</span>
                </div>
            </div>

            <!-- 2. Sektor Usaha (11 KBLI): Kesiapan Koordinat & Status Operasional Usaha -->
            <div class="grid grid-cols-2 gap-3">
                
                <!-- Grafik Horizontal 1: Kesiapan Koordinat per 11 KBLI -->
                <div class="p-3 rounded-lg border border-slate-200 bg-white">
                    <div class="flex items-center justify-between mb-1 pb-1 border-b border-slate-100">
                        <h4 class="text-xs font-bold text-slate-900">Kesiapan Koordinat per 11 KBLI</h4>
                        <span class="text-[9px] font-semibold text-slate-500 uppercase">Sektor Wisata</span>
                    </div>
                    <p class="text-[10px] text-slate-500 mb-2">Perbandingan usaha berkoordinat vs antrean di tiap subsektor.</p>

                    <!-- Chart Horizontal Bar (Label Kiri Tidak Miring & Bebas Tabrakan) -->
                    <div class="relative w-full" style="height: 195px;">
                        <canvas id="chartPrintKbli"
                                data-labels='{!! json_encode($chartKbliLabels) !!}'
                                data-verified='{!! json_encode($chartKbliVerified) !!}'
                                data-unverified='{!! json_encode($chartKbliUnverified) !!}'></canvas>
                    </div>

                    <div class="mt-2 pt-1.5 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-600">
                        <div class="flex items-center space-x-2.5">
                            <span class="inline-flex items-center"><span class="w-2 h-2 rounded bg-emerald-600 mr-1"></span>Ada Titik</span>
                            <span class="inline-flex items-center"><span class="w-2 h-2 rounded bg-amber-500 mr-1"></span>Antrean</span>
                        </div>
                        <span class="text-[9.5px] text-slate-500">Biro Wisata tertinggal 66,9%</span>
                    </div>
                </div>

                <!-- Grafik Horizontal 2: Status Operasional Usaha (Buka vs Tutup) -->
                <div class="p-3 rounded-lg border border-slate-200 bg-white">
                    <div class="flex items-center justify-between mb-1 pb-1 border-b border-slate-100">
                        <h4 class="text-xs font-bold text-slate-900">Status Operasional Usaha per Sektor</h4>
                        <span class="text-[9px] font-semibold text-slate-500 uppercase">Buka vs Tutup</span>
                    </div>
                    <p class="text-[10px] text-slate-500 mb-2">Perbandingan tempat usaha aktif vs tutup permanen di lapangan.</p>

                    <!-- Chart Horizontal Bar (Label Kiri Tidak Miring & Bebas Tabrakan) -->
                    <div class="relative w-full" style="height: 195px;">
                        <canvas id="chartPrintSurvival"
                                data-labels='{!! json_encode($chartKbliLabels) !!}'
                                data-buka='{!! json_encode($chartKbliBuka) !!}'
                                data-tutup='{!! json_encode($chartKbliTutup) !!}'></canvas>
                    </div>

                    <div class="mt-2 pt-1.5 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-600">
                        <div class="flex items-center space-x-2.5">
                            <span class="inline-flex items-center"><span class="w-2 h-2 rounded bg-emerald-600 mr-1"></span>Buka (1.281)</span>
                            <span class="inline-flex items-center"><span class="w-2 h-2 rounded bg-rose-600 mr-1"></span>Tutup (109)</span>
                        </div>
                        <span class="text-[9.5px] text-slate-500">Restoran (66) &amp; Kafe (27) rentan</span>
                    </div>
                </div>

            </div>

            <!-- 3. Rekapitulasi Penetapan Pusat Usaha Wisata Resmi Kota Palembang -->
            <div class="p-3.5 rounded-lg border border-slate-200 bg-white">
                <div class="flex items-center justify-between mb-2 pb-1 border-b border-slate-100">
                    <div class="flex items-center space-x-2">
                        <h4 class="text-xs font-bold text-slate-900">Pusat Usaha Wisata Resmi Kota Palembang</h4>
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    </div>
                    <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">
                        Standar Acuan Dinas Aktif
                    </span>
                </div>

                @if($konfigurasiAktif)
                    <div class="grid grid-cols-12 gap-3 items-center">
                        <div class="col-span-5 p-2.5 rounded bg-slate-50 border border-slate-200 text-xs">
                            <span class="text-[9px] font-bold text-slate-500 uppercase tracking-wider block">Standar Kebijakan Resmi:</span>
                            <p class="font-bold text-slate-900 mt-0.5 leading-snug">{{ $konfigurasiAktif->nama_konfigurasi }}</p>
                            <p class="text-[10px] text-slate-500 mt-1">
                                Disahkan pada: {{ date('d M Y, H:i', strtotime($konfigurasiAktif->created_at)) }} WIB
                            </p>
                        </div>

                        <div class="col-span-7 grid grid-cols-4 gap-2 text-center text-xs">
                            <div class="p-2 rounded bg-slate-50 border border-slate-200">
                                <span class="text-[9px] text-slate-500 block">Radius:</span>
                                <strong class="text-slate-900 font-mono text-xs">{{ number_format($konfigurasiAktif->parameter_eps, 0) }} m</strong>
                            </div>
                            <div class="p-2 rounded bg-slate-50 border border-slate-200">
                                <span class="text-[9px] text-slate-500 block">Min. Titik:</span>
                                <strong class="text-slate-900 font-mono text-xs">{{ $konfigurasiAktif->parameter_minpts }} unit</strong>
                            </div>
                            <div class="p-2 rounded bg-slate-50 border border-slate-200">
                                <span class="text-[9px] text-slate-500 block">Sentra:</span>
                                <strong class="text-emerald-700 font-mono text-xs">{{ $konfigurasiAktif->total_cluster }} Sentra</strong>
                            </div>
                            <div class="p-2 rounded bg-slate-50 border border-slate-200">
                                <span class="text-[9px] text-slate-500 block">Silhouette:</span>
                                <strong class="text-blue-700 font-mono text-xs">{{ number_format($konfigurasiAktif->silhouette_score, 3) }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 pt-1.5 border-t border-slate-100 flex items-center justify-between text-[10.5px] text-slate-600">
                        <div>
                            <span>Pesebaran:</span>
                            <strong class="text-emerald-700 font-mono ml-1">1.219 Usaha di Dalam Sentra (85,8%)</strong>
                            <span class="mx-1">&bull;</span>
                            <strong class="text-slate-700 font-mono">{{ $konfigurasiAktif->total_noise }} Usaha Mandiri di Luar Sentra (14,2%)</strong>
                        </div>
                    </div>
                @else
                    <div class="p-3 text-center text-xs text-slate-500 bg-slate-50 rounded">
                        Belum ada konfigurasi klaster resmi yang disahkan.
                    </div>
                @endif
            </div>

            <!-- 4. Lembar Pengesahan Resmi (Tanda Tangan Kepala Dinas) Sesuai Permintaan Nama Kosong -->
            <div class="pt-2">
                <div class="flex justify-end">
                    <div class="w-72 text-center text-xs text-slate-800">
                        <p>Palembang, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
                        <p class="font-bold mt-1">Kepala Dinas Pariwisata Kota Palembang</p>
                        
                        <!-- Ruang Cap Stempel Resmi & Tanda Tangan Basah -->
                        <div class="h-20 flex items-center justify-center text-slate-300 text-[10px] italic">
                            (Ruang Cap Stempel &amp; Tanda Tangan)
                        </div>
                        
                        <!-- Garis Nama Penandatangan Dikosongkan Sesuai Permintaan Pengguna -->
                        <p class="font-bold text-slate-900 underline uppercase tracking-wide">
                            (&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)
                        </p>
                        <p class="text-[11px] text-slate-600 mt-1">NIP. ................................................................</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Footer Resmi Lembar 2 -->
        <div class="pt-2 border-t border-slate-300 flex items-center justify-between text-[9.5px] text-slate-500">
            <span>Sistem Informasi Geografis Pemetaan Usaha Pariwisata &mdash; Dinas Pariwisata Kota Palembang</span>
            <span class="font-bold">Halaman 2 dari 2 &bull; Dokumen Sah</span>
        </div>

    </div>


    <!-- Inisialisasi Script Grafik Khusus Dokumen Cetak (Chart.js Horizontal & Proporsional) -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // 0. Penyetelan Lebar Bilah Progres Skala & Risiko OSS
        document.querySelectorAll('.js-progress-bar').forEach(function (bar) {
            if (bar.dataset.width) {
                bar.style.width = bar.dataset.width + '%';
            }
        });

        // 1. Donut Chart: Audit Spasial Kesiapan Titik
        const ctxKesiapan = document.getElementById('chartPrintKesiapan');
        if (ctxKesiapan) {
            const labelsKesiapan = JSON.parse(ctxKesiapan.dataset.labels || '[]');
            const valuesKesiapan = JSON.parse(ctxKesiapan.dataset.values || '[]');

            new Chart(ctxKesiapan, {
                type: 'doughnut',
                data: {
                    labels: labelsKesiapan,
                    datasets: [{
                        data: valuesKesiapan,
                        backgroundColor: ['#059669', '#D97706'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: true }
                    }
                }
            });
        }

        // 2. Bar Chart Horizontal: Kesiapan Koordinat per 11 KBLI (Horizontal Mengeliminasi Masalah Tabrakan Label)
        const ctxKbli = document.getElementById('chartPrintKbli');
        if (ctxKbli) {
            const labelsKbli = JSON.parse(ctxKbli.dataset.labels || '[]');
            const verifiedKbli = JSON.parse(ctxKbli.dataset.verified || '[]');
            const unverifiedKbli = JSON.parse(ctxKbli.dataset.unverified || '[]');

            // Persingkat nama KBLI agar pas di sumbu Y horizontal
            const shortLabels = labelsKbli.map(l => {
                if (l.length > 18) return l.substring(0, 16) + '..';
                return l;
            });

            new Chart(ctxKbli, {
                type: 'bar',
                data: {
                    labels: shortLabels,
                    datasets: [
                        {
                            label: 'Ada Titik',
                            data: verifiedKbli,
                            backgroundColor: '#059669',
                            borderRadius: 2
                        },
                        {
                            label: 'Antrean',
                            data: unverifiedKbli,
                            backgroundColor: '#D97706',
                            borderRadius: 2
                        }
                    ]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            stacked: true,
                            grid: { color: '#f1f5f9' },
                            ticks: { font: { size: 8 } }
                        },
                        y: {
                            stacked: true,
                            grid: { display: false },
                            ticks: {
                                autoSkip: false,
                                font: { size: 8, weight: '500' }
                            }
                        }
                    }
                }
            });
        }

        // 3. Bar Chart Horizontal: Status Operasional Usaha (Buka vs Tutup per Sektor)
        const ctxSurvival = document.getElementById('chartPrintSurvival');
        if (ctxSurvival) {
            const labelsKbli = JSON.parse(ctxSurvival.dataset.labels || '[]');
            const dataBuka = JSON.parse(ctxSurvival.dataset.buka || '[]');
            const dataTutup = JSON.parse(ctxSurvival.dataset.tutup || '[]');

            const shortLabels = labelsKbli.map(l => {
                if (l.length > 18) return l.substring(0, 16) + '..';
                return l;
            });

            new Chart(ctxSurvival, {
                type: 'bar',
                data: {
                    labels: shortLabels,
                    datasets: [
                        {
                            label: 'Buka',
                            data: dataBuka,
                            backgroundColor: '#059669',
                            borderRadius: 2
                        },
                        {
                            label: 'Tutup Tetap',
                            data: dataTutup,
                            backgroundColor: '#E11D48',
                            borderRadius: 2
                        }
                    ]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { color: '#f1f5f9' },
                            ticks: { font: { size: 8 } }
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                autoSkip: false,
                                font: { size: 8, weight: '500' }
                            }
                        }
                    }
                }
            });
        }

    });
    </script>
</body>
</html>

