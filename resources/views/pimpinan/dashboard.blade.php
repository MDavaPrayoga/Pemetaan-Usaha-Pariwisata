@extends('layouts.pimpinan')

@section('title', 'Dashboard Eksekutif — Dinas Pariwisata Kota Palembang')
@section('topbar-title', 'Dashboard Eksekutif')

@section('content')
<div class="space-y-6">

    <!-- Header Toolbar Halaman (Selaras Admin) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200 no-print">
        <div>
            <div class="flex items-center space-x-2.5">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Dashboard Eksekutif</h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200 uppercase tracking-wider">Akses Pimpinan Dinas</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Pemantauan situasi perizinan usaha pariwisata, evaluasi mutu spasial, dan pengesahan sentra resmi Kota Palembang
            </p>
        </div>

        <div class="flex items-center space-x-2.5">
            <a href="{{ route('pimpinan.laporan.cetak') }}" target="_blank"
               class="inline-flex items-center space-x-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-3.5 py-2 rounded-xl text-xs font-bold shadow-xs transition duration-150 cursor-pointer">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Dokumen Resmi</span>
            </a>
            <a href="{{ route('pimpinan.klaster.index') }}"
               class="inline-flex items-center space-x-2 bg-ampera-800 hover:bg-ampera-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-xs transition duration-150 cursor-pointer">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
                <span>Penetapan Sentra (DBSCAN)</span>
            </a>
        </div>
    </div>

    <!-- 1. Empat Kartu Ringkasan Status Utama (Selaras Admin) -->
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
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($totalUsaha, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">Basis data perizinan pariwisata</p>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Terverifikasi GPS:</span>
                <strong class="text-emerald-700 font-semibold">{{ number_format($totalVerified, 0, ',', '.') }} ({{ $persenVerified }}%)</strong>
            </div>
        </div>

        <!-- Kartu 2: Usaha Beroperasi (Buka) -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Usaha Aktif Buka</span>
                <div class="p-2 rounded-lg bg-emerald-50 text-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-700 font-mono tracking-tight">{{ number_format($totalBuka, 0, ',', '.') }}</p>
                <p class="text-xs text-emerald-600 mt-1 font-medium">Rasio ketahanan {{ $persenBuka }}% aktif buka</p>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Tutup Tetap: <strong class="text-rose-600">{{ $totalTutupPermanen }}</strong></span>
                <span>Sementara: <strong class="text-amber-600">{{ $totalTutupSementara }}</strong></span>
            </div>
        </div>

        <!-- Kartu 3: Sentra Pariwisata Resmi -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Sentra Wisata Resmi</span>
                <div class="p-2 rounded-lg {{ $konfigurasiAktif ? 'bg-ampera-50 text-ampera-800' : 'bg-amber-50 text-amber-700' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
            </div>
            <div>
                @if($konfigurasiAktif)
                    <p class="text-2xl sm:text-3xl font-extrabold text-ampera-900 font-mono tracking-tight">{{ $konfigurasiAktif->total_cluster }} Sentra</p>
                    <p class="text-xs text-ampera-800 mt-1 font-medium">Terkunci &amp; Sah Dinas</p>
                @else
                    <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 font-mono tracking-tight">Belum Ada</p>
                    <p class="text-xs text-amber-600 mt-1 font-medium">Menunggu Penetapan Pimpinan</p>
                @endif
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Parameter DBSCAN:</span>
                @if($konfigurasiAktif)
                    <strong class="text-slate-800 font-mono">&epsilon;={{ (int)$konfigurasiAktif->parameter_eps }}m, MinPts={{ $konfigurasiAktif->parameter_minpts }}</strong>
                @else
                    <span class="text-slate-400">Belum Disahkan</span>
                @endif
            </div>
        </div>

        <!-- Kartu 4: Mutu Klaster Spasial (Silhouette Score) -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Skor Mutu Spasial</span>
                <div class="p-2 rounded-lg bg-slate-100 text-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
            <div>
                @if($konfigurasiAktif)
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-mono tracking-tight">{{ number_format($konfigurasiAktif->silhouette_score, 3) }}</p>
                    <p class="text-xs text-emerald-700 mt-1 font-medium">
                        {{ $konfigurasiAktif->silhouette_score >= 0.5 ? 'Struktur Klaster Kuat' : 'Klaster Wajar / Terpisah Baik' }}
                    </p>
                @else
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-400 font-mono tracking-tight">-</p>
                    <p class="text-xs text-slate-400 mt-1 font-medium">Menunggu Penetapan</p>
                @endif
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Metode Evaluasi:</span>
                <strong class="text-slate-700">Silhouette Coefficient</strong>
            </div>
        </div>

    </div>

    <!-- 2. Status Detail Pengesahan Sentra Pariwisata Resmi Dinas (Selaras Admin) -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/70">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full {{ $konfigurasiAktif ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Standar Acuan Sentra Pariwisata Resmi Dinas</h2>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Konfigurasi algoritma spasial DBSCAN yang disahkan oleh Pimpinan Dinas</p>
            </div>

            @if($konfigurasiAktif)
                <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 self-start sm:self-auto">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Terkunci &amp; Aktif di Portal Publik</span>
                </span>
            @else
                <span class="inline-flex items-center space-x-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300 self-start sm:self-auto">
                    <span>Belum Ada Sentra yang Disahkan</span>
                </span>
            @endif
        </div>

        <div class="p-5 sm:p-6">
            @if($konfigurasiAktif)
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                    <div>
                        <span class="text-slate-500 block text-[11px]">Nama Kebijakan Sentra:</span>
                        <strong class="text-slate-900 block mt-0.5 text-xs">{{ $konfigurasiAktif->nama_konfigurasi }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[11px]">Parameter Resmi DBSCAN:</span>
                        <span class="text-slate-800 font-mono font-bold block mt-0.5">
                            &epsilon; = {{ (int)$konfigurasiAktif->parameter_eps }} meter &bull; MinPts = {{ $konfigurasiAktif->parameter_minpts }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[11px]">Disahkan Oleh:</span>
                        <strong class="text-slate-900 block mt-0.5">
                            {{ $konfigurasiAktif->user->nama_lengkap ?? 'Pimpinan Dinas' }}
                        </strong>
                        <span class="text-[10.5px] font-mono text-slate-500">
                            {{ $konfigurasiAktif->user->nip ? 'NIP. ' . $konfigurasiAktif->user->nip : '' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[11px]">Waktu Pengesahan:</span>
                        <span class="text-slate-800 font-medium block mt-0.5">
                            {{ $konfigurasiAktif->created_at ? $konfigurasiAktif->created_at->format('d M Y, H:i') : '-' }} WIB
                        </span>
                    </div>
                </div>

                <!-- Tabel Rincian Sentra yang Terbentuk -->
                <div class="mt-5">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                            Daftar Sentra Pariwisata Unggulan Hasil Pengesahan ({{ $daftarSentra->count() }} Sentra)
                        </h3>
                        <a href="{{ route('pimpinan.klaster.index') }}" class="text-xs font-bold text-ampera-800 hover:text-ampera-900">
                            Ubah Parameter &rarr;
                        </a>
                    </div>
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-100/70 border-b border-slate-200 font-bold uppercase text-[10px] text-slate-700">
                                    <th class="py-2.5 px-3 text-center w-14">Sentra</th>
                                    <th class="py-2.5 px-4" style="min-width: 200px;">Nama Sentra Pariwisata</th>
                                    <th class="py-2.5 px-4" style="min-width: 170px;">Kecamatan Utama</th>
                                    <th class="py-2.5 px-4" style="min-width: 220px;">Sektor KBLI Dominan</th>
                                    <th class="py-2.5 px-4 text-center" style="min-width: 140px;">Jumlah Usaha Tergabung</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($daftarSentra as $sentra)
                                    <tr class="hover:bg-slate-50/80 transition duration-100">
                                        <td class="py-2.5 px-3 text-center">
                                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded text-[10.5px] font-mono font-bold bg-ampera-50 text-ampera-800 border border-ampera-200">
                                                #{{ $sentra['cluster_id'] }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-4 font-bold text-slate-900">
                                            {{ $sentra['nama_sentra'] }}
                                        </td>
                                        <td class="py-2.5 px-4 text-slate-700">
                                            {{ $sentra['kecamatan_utama'] }}
                                        </td>
                                        <td class="py-2.5 px-4 text-slate-600">
                                            {{ $sentra['sektor_utama'] }}
                                        </td>
                                        <td class="py-2.5 px-4 text-center font-mono font-bold text-slate-800">
                                            {{ $sentra['total_anggota'] }} unit usaha
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-slate-400">
                                            Data rincian sentra belum dapat dimuat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            @else
                <div class="p-8 text-center bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                    <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-800 mx-auto flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Belum Ada Sentra Pariwisata Resmi yang Dikunci</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Sebagai Pimpinan Dinas, Anda memiliki hak wewenang untuk menguji parameter radius spasial dan menetapkan sentra resmi pariwisata Kota Palembang.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('pimpinan.klaster.index') }}" 
                           class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-ampera-800 hover:bg-ampera-900 shadow-xs transition">
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            <span>Buka Meja Kerja Penetapan Sentra</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- 3. Grafik Analitis Eksekutif (KBLI & Kecamatan) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Grafik 1: Proporsi Sektor Pariwisata (KBLI) -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Komposisi Sektor Usaha Pariwisata</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Klasifikasi Baku Lapangan Usaha Indonesia (KBLI OSS-RBA)</p>
                    </div>
                </div>
                <div class="mt-4 relative h-72">
                    <canvas id="chart-sektor-pimpinan" 
                            data-labels='@json($chartKbliLabels)' 
                            data-values='@json($chartKbliTotal)'></canvas>
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                <span>Total 11 Subsektor KBLI</span>
                <span class="font-bold text-slate-700">Dinas Pariwisata Kota Palembang</span>
            </div>
        </div>

        <!-- Grafik 2: Persebaran per 18 Kecamatan -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Persebaran Usaha per Kecamatan</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Sebaran total usaha di 18 wilayah kecamatan Kota Palembang</p>
                    </div>
                </div>
                <div class="mt-4 relative h-72">
                    <canvas id="chart-kecamatan-pimpinan"
                            data-labels='@json($chartKecamatanLabels)'
                            data-verified='@json($chartKecamatanVerified)'
                            data-total='@json($chartKecamatanTotal)'></canvas>
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                <span>18 Kecamatan Terdata</span>
                <span class="font-bold text-slate-700">Cakupan Wilayah Teritori</span>
            </div>
        </div>

    </div>

    <!-- 4. Profil Skala Permodalan & Pejabat Pengesah Dokumen -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Skala Usaha OSS-RBA -->
        <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                Profil Skala Permodalan Usaha (OSS-RBA)
            </h3>
            <div class="mt-4 space-y-3.5">
                @foreach($skalaUsahaData as $skala)
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-slate-700">{{ $skala['nama'] }}</span>
                            <span class="font-mono text-slate-500">
                                <strong>{{ number_format($skala['total'], 0, ',', '.') }}</strong> unit ({{ $skala['persen'] }}%)
                            </span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-ampera-800 h-2 rounded-full transition-all duration-500" style="width: {{ $skala['persen'] }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Pejabat Penandatangan Laporan Resmi -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                    Pejabat Penandatangan
                </h3>
                <div class="mt-4 space-y-3">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Identitas Pejabat</span>
                        <h4 class="font-bold text-slate-900 text-sm mt-0.5">{{ $user->nama_lengkap ?? $user->username }}</h4>
                        <p class="text-xs text-slate-700 font-medium mt-0.5">{{ $user->jabatan ?? 'Kepala Dinas Pariwisata Kota Palembang' }}</p>
                        @if($user->nip)
                            <p class="text-[11px] font-mono text-slate-500 mt-1">NIP. {{ $user->nip }}</p>
                        @endif
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Identitas pejabat ini akan tertera secara otomatis pada lembar pengesahan tanda tangan dokumen cetak laporan resmi eksekutif.
                    </p>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <a href="{{ route('pimpinan.laporan.cetak') }}" target="_blank"
                   class="w-full inline-flex items-center justify-center space-x-2 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-800 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition cursor-pointer">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Buka Lembar Cetak Laporan</span>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // Inisialisasi Grafik 1: Proporsi Sektor Usaha (Horizontal Bar)
    const ctxKbli = document.getElementById('chart-sektor-pimpinan');
    if (ctxKbli) {
        const labelsKbli = JSON.parse(ctxKbli.dataset.labels || '[]');
        const valuesKbli = JSON.parse(ctxKbli.dataset.values || '[]');

        new Chart(ctxKbli, {
            type: 'bar',
            data: {
                labels: labelsKbli,
                datasets: [{
                    label: 'Jumlah Usaha',
                    data: valuesKbli,
                    backgroundColor: '#8B1E2D',
                    borderRadius: 4,
                }]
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
                        ticks: { font: { size: 10 } }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    }

    // Inisialisasi Grafik 2: Persebaran per Kecamatan
    const ctxKec = document.getElementById('chart-kecamatan-pimpinan');
    if (ctxKec) {
        const labelsKec = JSON.parse(ctxKec.dataset.labels || '[]');
        const verifiedKec = JSON.parse(ctxKec.dataset.verified || '[]');
        const totalKec = JSON.parse(ctxKec.dataset.total || '[]');

        new Chart(ctxKec, {
            type: 'bar',
            data: {
                labels: labelsKec,
                datasets: [
                    {
                        label: 'Terverifikasi GPS',
                        data: verifiedKec,
                        backgroundColor: '#059669',
                        borderRadius: 4,
                    },
                    {
                        label: 'Total Usaha',
                        data: totalKec,
                        backgroundColor: '#cbd5e1',
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 12, font: { size: 10, weight: 'bold' } }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 9 },
                            maxRotation: 45,
                            minRotation: 45
                        }
                    },
                    y: {
                        grid: { color: '#f1f5f9' },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    }

});
</script>
@endsection
