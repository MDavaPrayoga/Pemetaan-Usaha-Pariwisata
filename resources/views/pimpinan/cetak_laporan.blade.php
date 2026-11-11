<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Eksekutif Pengesahan Sentra Pariwisata — Dinas Pariwisata Kota Palembang</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .page-break {
                page-break-before: always;
            }
        }
        @page {
            size: A4 portrait;
            margin: 15mm 20mm 15mm 20mm;
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased py-8 selection:bg-ampera-900 selection:text-white">

    <!-- Bilah Navigasi Print Cepat (Hanya Tampil di Layar) -->
    <div class="no-print max-w-4xl mx-auto mb-6 px-4 flex items-center justify-between">
        <a href="{{ route('pimpinan.dashboard') }}" 
           class="inline-flex items-center space-x-2 px-3.5 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 hover:bg-slate-50 border border-slate-300 shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            <span>Kembali ke Dashboard Pimpinan</span>
        </a>

        <div class="flex items-center space-x-2">
            <button type="button" 
                    onclick="window.print()" 
                    class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl text-xs font-bold text-white bg-ampera-900 hover:bg-ampera-950 shadow-sm transition cursor-pointer">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak / Unduh PDF (A4)</span>
            </button>
        </div>
    </div>

    <!-- Lembar Dokumen Kertas A4 -->
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 shadow-md sm:rounded-2xl border border-slate-200 text-xs text-slate-800 leading-relaxed">
        
        <!-- ========================================================================= -->
        <!-- 1. KOP SURAT RESMI PEMERINTAH KOTA PALEMBANG                              -->
        <!-- ========================================================================= -->
        <div class="flex items-center justify-between pb-4 border-b-4 border-double border-slate-800 text-center">
            <div class="w-16 h-16 shrink-0 flex items-center justify-center">
                <img src="{{ asset('assets/logo-palembang.png') }}" 
                     alt="Lambang Kota Palembang" 
                     class="w-full h-full object-contain"
                     onerror="this.style.display='none'">
            </div>
            <div class="flex-1 px-4">
                <h3 class="text-sm font-bold tracking-wider uppercase text-slate-800">Pemerintah Kota Palembang</h3>
                <h2 class="text-lg font-black tracking-tight uppercase text-ampera-900 mt-0.5">Dinas Pariwisata</h2>
                <p class="text-[10px] text-slate-600 mt-0.5">
                    Jl. Dr. Wahidin No. 3, Talang Semut, Kec. Bukit Kecil, Kota Palembang, Sumatera Selatan 30136
                </p>
                <p class="text-[9.5px] text-slate-500 font-mono">
                    Laman Resmi: pariwisata.palembang.go.id &bull; Pos-el: dispar@palembang.go.id
                </p>
            </div>
            <div class="w-16 h-16 shrink-0"></div>
        </div>

        <!-- ========================================================================= -->
        <!-- 2. JUDUL DOKUMEN PENGESAHAN EKSEKUTIF                                      -->
        <!-- ========================================================================= -->
        <div class="text-center my-6">
            <h1 class="text-sm font-black uppercase tracking-wider text-slate-900 underline decoration-2">
                Lembar Pengesahan Sentra Pariwisata Resmi Kota Palembang
            </h1>
            <p class="text-[11px] font-mono text-slate-600 mt-1">
                Nomor: 556 / {{ $konfigurasiAktif ? $konfigurasiAktif->id_konfigurasi : '01' }} / DISPAR / {{ date('Y') }}
            </p>
        </div>

        <!-- Isi Dokumen Kebijakan -->
        <div class="space-y-4">
            <p class="text-justify leading-relaxed">
                Berdasarkan hasil analisis data mining geospasial menggunakan algoritma <em>Density-Based Spatial Clustering of Applications with Noise</em> (DBSCAN) terhadap seluruh data izin usaha pariwisata terverifikasi resmi pada sistem Online Single Submission (OSS-RBA) di wilayah Kota Palembang, dengan ini ditetapkan standar acuan kawasan sentra resmi sebagai berikut:
            </p>

            @if($konfigurasiAktif)
                <!-- Tabel Parameter & Mutu Spasial -->
                <div class="border border-slate-300 rounded-lg overflow-hidden my-3">
                    <table class="w-full text-left text-xs border-collapse">
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <td class="py-2 px-3 font-bold w-48 text-slate-700">Nama Standar Acuan:</td>
                            <td class="py-2 px-3 font-bold text-slate-900">{{ $konfigurasiAktif->nama_konfigurasi }}</td>
                        </tr>
                        <tr class="border-b border-slate-200">
                            <td class="py-2 px-3 font-bold text-slate-700">Parameter Spasial Resmi:</td>
                            <td class="py-2 px-3 font-mono">
                                Radius Jarak (&epsilon;) = <strong>{{ number_format($konfigurasiAktif->parameter_eps, 0) }} meter</strong> &bull; Minimal Usaha (MinPts) = <strong>{{ $konfigurasiAktif->parameter_minpts }} unit</strong>
                            </td>
                        </tr>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <td class="py-2 px-3 font-bold text-slate-700">Jumlah Sentra Terbentuk:</td>
                            <td class="py-2 px-3 font-bold text-ampera-900">{{ $konfigurasiAktif->total_cluster }} Kawasan Sentra Resmi</td>
                        </tr>
                        <tr class="border-b border-slate-200">
                            <td class="py-2 px-3 font-bold text-slate-700">Validasi Kepadatan Spasial:</td>
                            <td class="py-2 px-3 font-mono">
                                <em>Silhouette Score</em> = <strong>{{ number_format($konfigurasiAktif->silhouette_score, 3) }}</strong>
                                ({{ $konfigurasiAktif->silhouette_score >= 0.5 ? 'Struktur Klaster Kuat & Terpisah Nyata' : 'Klaster Spasial Optimal' }})
                            </td>
                        </tr>
                        <tr class="bg-slate-50">
                            <td class="py-2 px-3 font-bold text-slate-700">Tanggal Pengesahan:</td>
                            <td class="py-2 px-3 text-slate-800">
                                {{ $konfigurasiAktif->created_at ? $konfigurasiAktif->created_at->isoFormat('D MMMM Y, HH:mm') : '-' }} WIB
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Tabel Rincian Kawasan Sentra -->
                <div class="mt-4">
                    <h4 class="font-bold uppercase text-[11px] text-slate-800 mb-2">
                        I. Daftar Rincian Sentra Pariwisata Unggulan:
                    </h4>
                    <table class="w-full text-left text-xs border border-slate-300 border-collapse">
                        <thead>
                            <tr class="bg-slate-100 border-b border-slate-300 font-bold uppercase text-[10px] text-slate-700 text-center">
                                <th class="py-2 px-2 border-r border-slate-300 w-10">No</th>
                                <th class="py-2 px-3 border-r border-slate-300 text-left">Nama Kawasan Sentra</th>
                                <th class="py-2 px-3 border-r border-slate-300 text-left">Kecamatan Utama</th>
                                <th class="py-2 px-3 border-r border-slate-300 text-left">Sektor Dominan</th>
                                <th class="py-2 px-3 text-center w-28">Kapasitas Usaha</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($daftarSentra as $s)
                                <tr>
                                    <td class="py-2 px-2 text-center font-mono border-r border-slate-200">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="py-2 px-3 font-bold text-slate-900 border-r border-slate-200">
                                        {{ $s['nama_sentra'] }}
                                    </td>
                                    <td class="py-2 px-3 text-slate-700 border-r border-slate-200">
                                        {{ $s['kecamatan_utama'] }}
                                    </td>
                                    <td class="py-2 px-3 text-slate-700 border-r border-slate-200">
                                        {{ $s['sektor_utama'] }}
                                    </td>
                                    <td class="py-2 px-3 text-center font-mono font-bold text-slate-800">
                                        {{ $s['total_anggota'] }} unit usaha
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-3 text-center text-slate-400 italic">
                                        Rincian sentra tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p class="text-justify leading-relaxed mt-4">
                    Dokumen ini berfungsi sebagai acuan resmi dalam perumusan kebijakan penataan zonasi pariwisata, penyusunan paket promosi destinasi wisata unggulan, alokasi infrastruktur kantong parkir, serta evaluasi kepatuhan perizinan usaha pariwisata di lingkungan Pemerintah Kota Palembang.
                </p>

            @else
                <div class="p-6 text-center border border-dashed border-slate-300 rounded-lg text-slate-500 italic">
                    Konfigurasi sentra resmi belum disahkan oleh Pimpinan Dinas. Silakan lakukan penguncian parameter melalui Meja Kerja Sentra (DBSCAN).
                </div>
            @endif
        </div>

        <!-- ========================================================================= -->
        <!-- 3. LEMBAR PENGESAHAN TANDA TANGAN PEJABAT PIMPINAN DINAS                  -->
        <!-- ========================================================================= -->
        <div class="mt-8 pt-4 flex justify-end">
            <div class="w-80 text-center text-xs text-slate-900">
                <p>Palembang, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
                <p class="font-bold mt-1 text-slate-900">
                    {{ $user->jabatan ?? 'Kepala Dinas Pariwisata Kota Palembang' }}
                </p>

                <!-- Ruang Cap Stempel & Tanda Tangan -->
                <div class="h-20 flex items-center justify-center text-slate-300 text-[10px] italic">
                    (Ruang Tanda Tangan &amp; Cap Stempel Resmi)
                </div>

                <!-- Nama Lengkap & NIP Resmi Pejabat -->
                <p class="font-bold text-slate-900 underline uppercase tracking-wide text-xs">
                    {{ $user->nama_lengkap ?? 'Pimpinan Dinas Pariwisata' }}
                </p>
                <p class="text-[11px] font-mono text-slate-700 mt-0.5">
                    NIP. {{ $user->nip ?? '....................................' }}
                </p>
            </div>
        </div>

    </div>

</body>
</html>

