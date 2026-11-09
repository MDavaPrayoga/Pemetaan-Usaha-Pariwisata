@extends('layouts.admin')

@section('title', 'Kelola Data Usaha Pariwisata — Dinas Pariwisata Kota Palembang')
@section('topbar-title', 'Data Usaha')

@section('styles')
<style>
    /* Styling khusus modal map picker agar peta Leaflet tampil optimal */
    #picker-map {
        height: 380px;
        width: 100%;
        border-radius: 0.75rem;
        z-index: 10;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    }
    /* Lebar minimum tabel agar kolom padat terbaca leluasa dengan scroll mandiri */
    .table-min-width {
        min-width: 850px;
    }
</style>
@endsection

@section('content')

<!-- 1. Header Toolbar Halaman Kelola Data Usaha -->
<div class="flex flex-col gap-3 pb-4 border-b border-slate-200">
    <div>
        <div class="flex items-center space-x-2.5">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Kelola Data Usaha Pariwisata</h1>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 uppercase tracking-wider">
                Basis Data {{ number_format($totalSemua, 0, ',', '.') }} Izin
            </span>
        </div>
        <p class="text-xs text-slate-500 mt-1">
            Pengelolaan data perizinan DPMPTSP, verifikasi titik fisik koordinat, dan pemantauan status operasional lapangan
        </p>
    </div>

    <!-- Tombol Aksi Header: Diletakkan Rapi di Bawah Tulisan -->
    <div class="flex items-center space-x-2.5 flex-wrap gap-y-2 pt-1">
        
        <!-- Tombol Unduh Template Excel (.xlsx) -->
        <a href="{{ route('admin.usaha.template') }}" 
           class="inline-flex items-center space-x-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 px-3.5 py-2 rounded-xl text-xs font-bold border border-emerald-200 transition duration-150"
           title="Unduh format template resmi Microsoft Excel (.xlsx)">
            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Template Excel (.xlsx)</span>
        </a>

        <!-- Tombol Buka Modal Impor Berkas -->
        <button type="button" 
                onclick="openModalImport()" 
                class="inline-flex items-center space-x-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 transition duration-150 cursor-pointer"
                title="Impor data perizinan baru dari berkas Excel (.xlsx) atau CSV">
            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg>
            <span>Impor Data</span>
        </button>

        <!-- Tombol Tambah Usaha Baru -->
        <button type="button" 
                onclick="openModalTambah()" 
                class="inline-flex items-center space-x-1.5 bg-ampera-800 hover:bg-ampera-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-xs transition duration-150 cursor-pointer">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Usaha Baru</span>
        </button>

    </div>
</div>

<!-- 2. Pesan Notifikasi Umpan Balik (Flash Alert) -->
@if(session('success'))
    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between shadow-xs">
        <div class="flex items-center space-x-2.5">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between shadow-xs">
        <div class="flex items-center space-x-2.5">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-xs space-y-1">
        <div class="flex items-center space-x-2 font-bold">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>Terdapat beberapa kesalahan input:</span>
        </div>
        <ul class="list-disc list-inside pl-5 space-y-0.5 text-rose-700">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- 3. Tiga Kartu Metrik Ringkas (Berfungsi Ganda Sebagai Filter Cepat) -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    
    <!-- Kartu 1: Total Izin Usaha DPMPTSP -->
    <a href="{{ route('admin.usaha.index') }}" 
       class="bg-white border {{ !request('status_spasial') ? 'border-ampera-800 ring-2 ring-ampera-800/10' : 'border-slate-200' }} rounded-xl p-4 shadow-xs hover:border-ampera-800 transition duration-150 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Izin DPMPTSP</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1 font-mono">{{ number_format($totalSemua, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Klik untuk lihat semua data</p>
        </div>
        <div class="p-2.5 rounded-lg bg-slate-100 text-slate-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
    </a>

    <!-- Kartu 2: Koordinat Terverifikasi -->
    <a href="{{ route('admin.usaha.index', array_merge(request()->except('page'), ['status_spasial' => 'verified'])) }}" 
       class="bg-white border {{ request('status_spasial') === 'verified' ? 'border-emerald-600 ring-2 ring-emerald-600/10' : 'border-slate-200' }} rounded-xl p-4 shadow-xs hover:border-emerald-600 transition duration-150 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider block">Koordinat Terverifikasi</span>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1 font-mono">{{ number_format($totalVerified, 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-600 mt-0.5 font-medium">Tampil di peta publik ({{ round(($totalVerified / $totalSemua) * 100, 1) }}%)</p>
        </div>
        <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </a>

    <!-- Kartu 3: Antrean Belum Berkoordinat -->
    <a href="{{ route('admin.usaha.index', array_merge(request()->except('page'), ['status_spasial' => 'unverified'])) }}" 
       class="bg-white border {{ request('status_spasial') === 'unverified' ? 'border-amber-600 ring-2 ring-amber-600/10' : 'border-slate-200' }} rounded-xl p-4 shadow-xs hover:border-amber-600 transition duration-150 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-amber-700 uppercase tracking-wider block">Belum Ada Titik (Antrean)</span>
            <p class="text-2xl font-extrabold text-amber-700 mt-1 font-mono">{{ number_format($totalUnverified, 0, ',', '.') }}</p>
            <p class="text-[11px] text-amber-600 mt-0.5 font-medium">Butuh penentuan titik ({{ round(($totalUnverified / $totalSemua) * 100, 1) }}%)</p>
        </div>
        <div class="p-2.5 rounded-lg bg-amber-50 text-amber-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
    </a>

</div>

<!-- 4. Bilah Filter & Pencarian Multidimensi -->
<div class="bg-white border border-slate-200 rounded-xl p-4 shadow-xs">
    <form id="form-filter" action="{{ route('admin.usaha.index') }}" method="GET" class="space-y-3">
        
        <!-- Baris 1: Kolom Pencarian Cerdas & Tombol Aksi -->
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 w-11 flex items-center justify-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       id="cari" 
                       name="cari" 
                       value="{{ request('cari') }}" 
                       placeholder="Cari berdasarkan nama usaha, nama perusahaan (PT/CV), NIB, atau nama jalan..." 
                       style="padding-left: 2.85rem;"
                       class="w-full text-xs rounded-xl border border-slate-300 pr-4 py-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-slate-50/50">
            </div>
            <div class="flex items-center space-x-2 shrink-0">
                <button type="submit" 
                        class="inline-flex items-center space-x-1.5 bg-ampera-800 hover:bg-ampera-700 text-white text-xs font-bold py-2.5 px-4 rounded-xl transition shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Terapkan Filter</span>
                </button>
                <a href="{{ route('admin.usaha.index') }}" 
                   id="btn-reset-filter"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold py-2.5 px-3.5 rounded-xl border border-slate-200 transition"
                   title="Reset Filter ke Awal">
                    Reset
                </a>
            </div>
        </div>

        <!-- Baris 2: Empat Dropdown Filter Parameter (Grid 4 Kolom) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-3 border-t border-slate-100">
            
            <!-- Filter Status Spasial -->
            <div>
                <label for="status_spasial" class="block text-[11px] font-bold text-slate-600 mb-1">Status Spasial</label>
                <select id="status_spasial" name="status_spasial" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white">
                    <option value="">Semua Spasial</option>
                    <option value="verified" {{ request('status_spasial') === 'verified' ? 'selected' : '' }}>Terverifikasi (Ada Titik GPS)</option>
                    <option value="unverified" {{ request('status_spasial') === 'unverified' ? 'selected' : '' }}>Antrean (Belum Berkoordinat)</option>
                </select>
            </div>

            <!-- Filter Status Operasional (Hanya 3 Status Resmi) -->
            <div>
                <label for="status_operasional" class="block text-[11px] font-bold text-slate-600 mb-1">Status Lapangan</label>
                <select id="status_operasional" name="status_operasional" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white">
                    <option value="">Semua Status Lapangan</option>
                    <option value="Buka" {{ request('status_operasional') === 'Buka' ? 'selected' : '' }}>Buka</option>
                    <option value="Tutup Sementara" {{ request('status_operasional') === 'Tutup Sementara' ? 'selected' : '' }}>Tutup Sementara</option>
                    <option value="Tutup Permanen" {{ request('status_operasional') === 'Tutup Permanen' ? 'selected' : '' }}>Tutup Permanen</option>
                </select>
            </div>

            <!-- Filter Subsektor KBLI -->
            <div>
                <label for="id_kbli" class="block text-[11px] font-bold text-slate-600 mb-1">Subsektor KBLI</label>
                <select id="id_kbli" name="id_kbli" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white">
                    <option value="">Semua KBLI (11 Subsektor)</option>
                    @foreach($daftarKbli as $k)
                        <option value="{{ $k->id_kbli }}" {{ request('id_kbli') == $k->id_kbli ? 'selected' : '' }}>
                            {{ $k->judul_kbli }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Wilayah Kecamatan -->
            <div>
                <label for="id_kecamatan" class="block text-[11px] font-bold text-slate-600 mb-1">Wilayah Kecamatan</label>
                <select id="id_kecamatan" name="id_kecamatan" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white">
                    <option value="">Semua Kecamatan (18 Wilayah)</option>
                    @foreach($daftarKecamatan as $kec)
                        <option value="{{ $kec->id_kecamatan }}" {{ request('id_kecamatan') == $kec->id_kecamatan ? 'selected' : '' }}>
                            {{ $kec->nama_kecamatan }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

    </form>
</div>

<!-- 5. Tabel Induk Data Usaha Pariwisata -->
<div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-hidden">
    
    <!-- Header Tabel -->
    <div class="px-5 py-3.5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-slate-50/50">
        <div class="flex items-center space-x-2">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Daftar Tempat Usaha Pariwisata</h2>
            <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
            <span class="text-xs text-slate-500">
                Menampilkan <strong id="header-from">{{ $daftarUsaha->firstItem() ?? 0 }}</strong> - <strong id="header-to">{{ $daftarUsaha->lastItem() ?? 0 }}</strong> dari <strong id="header-total">{{ number_format($daftarUsaha->total(), 0, ',', '.') }}</strong> entitas
            </span>
        </div>
        <div class="text-[11px] text-slate-400 font-mono" id="header-page-info">
            Halaman {{ $daftarUsaha->currentPage() }} dari {{ $daftarUsaha->lastPage() }}
        </div>
    </div>

    <!-- Kontainer Tabel Responsif dengan scroll mandiri -->
    <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse text-xs table-min-width">
            <thead>
                <tr class="bg-slate-100/70 border-b border-slate-200 text-slate-700 font-bold uppercase tracking-wider text-[10px]">
                    <th class="py-3 px-3 w-10 text-center">No</th>
                    <th class="py-3 px-4">Nama Usaha &amp; Legalitas</th>
                    <th class="py-3 px-3">Subsektor KBLI</th>
                    <th class="py-3 px-3">Kecamatan &amp; Alamat</th>
                    <th class="py-3 px-3">Koordinat GPS</th>
                    <th class="py-3 px-3 text-center">Status Lapangan</th>
                    <th class="py-3 px-3 text-center w-36">Aksi Operasional</th>
                </tr>
            </thead>
            <tbody id="tabel-usaha-body" class="divide-y divide-slate-100 transition-opacity duration-150">
                @forelse($daftarUsaha as $usaha)
                    <tr class="hover:bg-slate-50/80 transition duration-100">
                        
                        <!-- Nomor Urut -->
                        <td class="py-3 px-3 text-center font-mono text-slate-400">
                            {{ ($daftarUsaha->currentPage() - 1) * $daftarUsaha->perPage() + $loop->iteration }}
                        </td>

                        <!-- Identitas Usaha & NIB -->
                        <td class="py-3 px-4 max-w-xs">
                            <div class="font-bold text-slate-900 leading-snug">
                                {{ $usaha->nama_proyek }}
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5 flex items-center space-x-1.5 truncate">
                                <span class="font-mono text-slate-600">NIB: {{ $usaha->nib }}</span>
                                @if($usaha->nama_perusahaan && $usaha->nama_perusahaan !== $usaha->nama_proyek)
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="truncate text-slate-600" title="{{ $usaha->nama_perusahaan }}">{{ $usaha->nama_perusahaan }}</span>
                                @endif
                            </div>
                        </td>

                        <!-- Subsektor KBLI -->
                        <td class="py-3 px-3 text-slate-700 whitespace-nowrap">
                            <div class="font-semibold text-slate-800 text-[11.5px]">
                                {{ $usaha->kbli->judul_kbli ?? '-' }}
                            </div>
                            <div class="text-[10px] text-slate-400 font-mono mt-0.5">
                                KBLI {{ $usaha->kbli->kode_kbli ?? '-' }}
                            </div>
                        </td>

                        <!-- Kecamatan & Alamat -->
                        <td class="py-3 px-3 text-slate-600 max-w-xs">
                            <div class="font-semibold text-slate-800 text-[11.5px]">
                                {{ $usaha->kecamatan->nama_kecamatan ?? '-' }}
                            </div>
                            <div class="text-[11px] text-slate-500 truncate mt-0.5" title="{{ $usaha->alamat }}">
                                {{ $usaha->alamat ?: 'Alamat belum tercatat lengkap' }}
                            </div>
                        </td>

                        <!-- Koordinat Geospasial -->
                        <td class="py-3 px-3 whitespace-nowrap">
                            @if($usaha->status_spasial === 'verified' && $usaha->latitude && $usaha->longitude)
                                <div class="flex items-center space-x-1.5 font-mono text-[11px] text-emerald-800">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                                    <span>{{ number_format($usaha->latitude, 6) }}, {{ number_format($usaha->longitude, 6) }}</span>
                                </div>
                                <span class="text-[9.5px] text-emerald-600 font-semibold block mt-0.5">Terverifikasi GPS</span>
                            @else
                                <div class="flex items-center space-x-1.5 text-amber-700 text-[11px]">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                    <span class="italic font-medium">Belum Berkoordinat</span>
                                </div>
                                <span class="text-[9.5px] text-amber-600 font-semibold block mt-0.5">Antrean Verifikasi</span>
                            @endif
                        </td>

                        <!-- Status Operasional Lapangan (Hanya 3 Status Resmi) -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            @if($usaha->status_operasional === 'Tutup Permanen')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                    Tutup Permanen
                                </span>
                            @elseif($usaha->status_operasional === 'Tutup Sementara')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    Tutup Sementara
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Buka
                                </span>
                            @endif
                        </td>

                        <!-- Aksi Operasional -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center space-x-1.5">
                                
                                <!-- Tombol Lihat Detail Informasi Usaha -->
                                <button type="button" 
                                        onclick="openModalDetail(this)"
                                        data-id="{{ $usaha->id_usaha }}"
                                        data-nib="{{ $usaha->nib }}"
                                        data-proyek="{{ $usaha->nama_proyek }}"
                                        data-perusahaan="{{ $usaha->nama_perusahaan }}"
                                        data-jenis-perusahaan="{{ $usaha->jenis_perusahaan ?? 'Perorangan' }}"
                                        data-status-modal="{{ $usaha->status_penanaman_modal ?? 'PMDN' }}"
                                        data-jenis-proyek="{{ $usaha->jenis_proyek ?? 'Utama' }}"
                                        data-kbli-judul="{{ $usaha->kbli->judul_kbli ?? '-' }}"
                                        data-kbli-kode="{{ $usaha->kbli->kode_kbli ?? '-' }}"
                                        data-kbli-sektor="{{ $usaha->kbli->sektor_pembina ?? 'Kementerian Pariwisata' }}"
                                        data-kecamatan="{{ $usaha->kecamatan->nama_kecamatan ?? '-' }}"
                                        data-kelurahan="{{ $usaha->kelurahan ?: '-' }}"
                                        data-skala="{{ $usaha->skala_usaha ?: 'Usaha Mikro' }}"
                                        data-risiko="{{ $usaha->uraian_risiko ?: 'Rendah' }}"
                                        data-alamat="{{ $usaha->alamat ?: 'Alamat belum tercatat lengkap' }}"
                                        data-tki="{{ $usaha->tki ?: '0' }}"
                                        data-tanggal="{{ $usaha->tanggal_pengajuan ?: '-' }}"
                                        data-lat="{{ $usaha->latitude ?? '' }}"
                                        data-lng="{{ $usaha->longitude ?? '' }}"
                                        data-status-spasial="{{ $usaha->status_spasial }}"
                                        data-status="{{ $usaha->status_operasional ?? 'Buka' }}"
                                        data-sumber="{{ $usaha->sumber_data }}"
                                        class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition cursor-pointer"
                                        title="Lihat Detail Profil Usaha">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>

                                <!-- Tombol Map Picker: Pasang Titik / Ubah Titik -->
                                @if($usaha->status_spasial === 'unverified')
                                    <button type="button" 
                                            onclick="openMapPicker(this)"
                                            data-id="{{ $usaha->id_usaha }}"
                                            data-nama="{{ $usaha->nama_proyek }}"
                                            data-perusahaan="{{ $usaha->nama_perusahaan }}"
                                            data-alamat="{{ $usaha->alamat }}"
                                            data-kecamatan="{{ $usaha->kecamatan->nama_kecamatan ?? '' }}"
                                            data-lat="{{ $usaha->latitude ?? '' }}"
                                            data-lng="{{ $usaha->longitude ?? '' }}"
                                            data-status="{{ $usaha->status_operasional ?? 'Buka' }}"
                                            class="inline-flex items-center space-x-1 px-2.5 py-1.5 bg-ampera-800 hover:bg-ampera-700 text-white text-[11px] font-bold rounded-lg transition shadow-xs cursor-pointer"
                                            title="Tentukan titik fisik koordinat di peta">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Pasang Titik</span>
                                    </button>
                                @else
                                    <button type="button" 
                                            onclick="openMapPicker(this)"
                                            data-id="{{ $usaha->id_usaha }}"
                                            data-nama="{{ $usaha->nama_proyek }}"
                                            data-perusahaan="{{ $usaha->nama_perusahaan }}"
                                            data-alamat="{{ $usaha->alamat }}"
                                            data-kecamatan="{{ $usaha->kecamatan->nama_kecamatan ?? '' }}"
                                            data-lat="{{ $usaha->latitude }}"
                                            data-lng="{{ $usaha->longitude }}"
                                            data-status="{{ $usaha->status_operasional ?? 'Buka' }}"
                                            class="inline-flex items-center space-x-1 px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[11px] font-bold rounded-lg transition cursor-pointer"
                                            title="Sesuaikan titik lokasi di peta">
                                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Ubah Titik</span>
                                    </button>
                                @endif

                                <!-- Tombol Edit Detail Usaha (Lengkap dengan seluruh atribut) -->
                                <button type="button" 
                                        onclick="openModalEdit(this)"
                                        data-id="{{ $usaha->id_usaha }}"
                                        data-nib="{{ $usaha->nib }}"
                                        data-proyek="{{ $usaha->nama_proyek }}"
                                        data-perusahaan="{{ $usaha->nama_perusahaan }}"
                                        data-jenis-perusahaan="{{ $usaha->jenis_perusahaan ?? 'Perorangan' }}"
                                        data-status-modal="{{ $usaha->status_penanaman_modal ?? 'PMDN' }}"
                                        data-jenis-proyek="{{ $usaha->jenis_proyek ?? 'Utama' }}"
                                        data-kbli="{{ $usaha->id_kbli }}"
                                        data-kecamatan="{{ $usaha->id_kecamatan }}"
                                        data-kelurahan="{{ $usaha->kelurahan }}"
                                        data-skala="{{ $usaha->skala_usaha }}"
                                        data-risiko="{{ $usaha->uraian_risiko }}"
                                        data-alamat="{{ $usaha->alamat }}"
                                        data-tki="{{ $usaha->tki }}"
                                        data-tanggal="{{ $usaha->tanggal_pengajuan }}"
                                        data-lat="{{ $usaha->latitude }}"
                                        data-lng="{{ $usaha->longitude }}"
                                        data-status="{{ $usaha->status_operasional ?? 'Buka' }}"
                                        class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition cursor-pointer"
                                        title="Ubah Rincian Lengkap Usaha">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>

                                <!-- Tombol Hapus Usaha dengan Modal UI Kustom -->
                                <button type="button" 
                                        onclick="bukaModalHapus(this)"
                                        data-id="{{ $usaha->id_usaha }}"
                                        data-nama="{{ $usaha->nama_proyek }}"
                                        class="p-1.5 rounded-lg bg-slate-100 hover:bg-rose-100 hover:text-rose-700 text-slate-500 border border-slate-200 transition cursor-pointer"
                                        title="Hapus Usaha">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">
                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="font-medium text-slate-600 text-xs">Tidak ditemukan data usaha pariwisata yang sesuai kriteria filter.</p>
                            <p class="text-[11px] text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau bersihkan filter.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer Paginasi Nomor Halaman -->
    <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-xs text-slate-500">
            Menampilkan <span id="pag-from" class="font-bold text-slate-800">{{ $daftarUsaha->firstItem() ?? 0 }}</span>–<span id="pag-to" class="font-bold text-slate-800">{{ $daftarUsaha->lastItem() ?? 0 }}</span> dari <span id="pag-total" class="font-bold text-slate-800">{{ number_format($daftarUsaha->total(), 0, ',', '.') }}</span> data perizinan
        </div>

        <!-- Kontrol Navigasi Halaman -->
        <div id="pagination-controls" 
             data-current="{{ $daftarUsaha->currentPage() }}" 
             data-last="{{ $daftarUsaha->lastPage() }}" 
             class="flex items-center space-x-1 text-xs">
            <!-- Tombol Halaman digenerate secara dinamis oleh JavaScript -->
        </div>
    </div>

</div>

<!-- ========================================================================= -->
<!-- 6. MODAL MAP PICKER LEAFLET LENGKAP DENGAN PENCARIAN TEMPAT / GEOCODING   -->
<!-- ========================================================================= -->
<div id="modal-map-picker" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-picker-title" role="dialog" aria-modal="true">
    
    <!-- Latar Belakang Gelap (Backdrop) -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeMapPicker()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        
        <!-- Panel Modal Luas -->
        <div class="relative w-full max-w-4xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden transform transition-all">
            
            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-3">
                    <div class="p-2 rounded-xl bg-ampera-50 text-ampera-800 border border-ampera-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-picker-title" class="text-sm font-bold text-slate-900 leading-tight">
                            Verifikasi Titik Fisik Usaha Pariwisata
                        </h3>
                        <p id="picker-usaha-nama" class="text-xs font-semibold text-ampera-800 mt-0.5 truncate max-w-lg">
                            Nama Usaha
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeMapPicker()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Petunjuk Singkat Alamat Terdaftar -->
            <div class="px-6 py-2.5 bg-amber-50 border-b border-amber-200 text-xs text-amber-900 flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>
                        Gunakan bilah pencarian di bawah, geser penanda merah (*draggable*), atau klik jalan di peta untuk menentukan posisi bangunan.
                    </span>
                </div>
                <span id="picker-usaha-alamat" class="text-[11px] text-amber-800 font-semibold truncate max-w-xs">
                    Alamat...
                </span>
            </div>

            <!-- Bilah Pencarian Geocoding di Atas Peta Leaflet (Poin 1 Permintaan Pengguna) -->
            <div class="px-6 pt-4 pb-1">
                <div class="flex items-center space-x-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" 
                               id="picker-search-input" 
                               placeholder="Cari nama jalan, kelurahan, atau tengara di Palembang (contoh: Jl. Sudirman, BKB, Kambang Iwak)..." 
                               class="w-full text-xs rounded-xl border border-slate-300 pl-9 pr-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-slate-50/50"
                               onkeydown="if(event.key === 'Enter'){ event.preventDefault(); searchLocationOnMap(); }">
                    </div>
                    <button type="button" 
                            onclick="searchLocationOnMap()" 
                            id="btn-search-location"
                            class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-800 hover:bg-slate-700 text-white transition cursor-pointer shrink-0">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Cari di Peta</span>
                    </button>
                </div>
                <div id="search-status-feedback" class="text-[11px] text-slate-500 mt-1 min-h-4"></div>
            </div>

            <!-- Formulir Pembaruan Titik Koordinat -->
            <form id="form-map-picker" method="POST" action="">
                @csrf

                <!-- Kontainer Peta Leaflet Interaktif -->
                <div class="px-6 py-2">
                    <div id="picker-map"></div>
                </div>

                <!-- Kontrol Koordinat & Status Lapangan -->
                <div class="px-6 pb-6 pt-2 grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                    
                    <!-- Input Latitude -->
                    <div class="sm:col-span-4">
                        <label for="picker-lat" class="block text-xs font-bold text-slate-700 mb-1">Garis Lintang (Latitude)</label>
                        <input type="text" 
                               id="picker-lat" 
                               name="latitude" 
                               required 
                               readonly
                               placeholder="-2.9836..." 
                               class="w-full text-xs font-mono font-bold rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 outline-none text-slate-900">
                    </div>

                    <!-- Input Longitude -->
                    <div class="sm:col-span-4">
                        <label for="picker-lng" class="block text-xs font-bold text-slate-700 mb-1">Garis Bujur (Longitude)</label>
                        <input type="text" 
                               id="picker-lng" 
                               name="longitude" 
                               required 
                               readonly
                               placeholder="104.7594..." 
                               class="w-full text-xs font-mono font-bold rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 outline-none text-slate-900">
                    </div>

                    <!-- Pilihan Status Operasional (Hanya 3 Status Resmi) -->
                    <div class="sm:col-span-4">
                        <label for="picker-status" class="block text-xs font-bold text-slate-700 mb-1">Status Operasional Lapangan</label>
                        <select id="picker-status" 
                                name="status_operasional" 
                                required
                                class="w-full text-xs font-semibold rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                            <option value="Buka">Buka</option>
                            <option value="Tutup Sementara">Tutup Sementara</option>
                            <option value="Tutup Permanen">Tutup Permanen</option>
                        </select>
                    </div>

                </div>

                <!-- Footer Aksi Modal -->
                <div class="px-6 py-3.5 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
                    <span class="text-[11px] text-slate-500">
                        Status spasial otomatis ditingkatkan ke <strong>Terverifikasi (Verified)</strong>.
                    </span>
                    <div class="flex items-center space-x-2">
                        <button type="button" 
                                onclick="closeMapPicker()" 
                                class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-200 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="button" 
                                onclick="konfirmasiSimpan('map-picker')"
                                class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Titik Koordinat</span>
                        </button>
                    </div>
                </div>

            </form>

        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- 7. MODAL TAMBAH DATA USAHA PARIWISATA BARU (3 TAB TEMATIK PROFESIONAL)    -->
<!-- ========================================================================= -->
<div id="modal-tambah-usaha" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-tambah-title" role="dialog" aria-modal="true">
    
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalTambah()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        
        <div class="relative w-full max-w-3xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-lg bg-ampera-50 text-ampera-800 border border-ampera-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-tambah-title" class="text-sm font-bold text-slate-900">
                            Tambah Tempat Usaha Pariwisata Baru
                        </h3>
                        <p class="text-[11px] text-slate-500">
                            Pendaftaran izin usaha baru ke basis data geospasial Kota Palembang
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeModalTambah()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Bilah Navigasi 3 Tab Tematik -->
            <div class="flex border-b border-slate-200 bg-slate-50/75 px-6 pt-2.5 text-xs font-semibold gap-1.5 overflow-x-auto">
                <button type="button" 
                        id="tab-btn-tambah-1" 
                        onclick="switchTambahTab(1)" 
                        class="px-4 py-2 border-b-2 font-bold flex items-center space-x-2 transition border-ampera-800 text-ampera-800 bg-white rounded-t-lg shadow-xs cursor-pointer">
                    <span id="tab-badge-tambah-1" class="w-5 h-5 rounded-full bg-ampera-800 text-white flex items-center justify-center text-[10px] font-bold">1</span>
                    <span>Legalitas Perizinan</span>
                </button>
                <button type="button" 
                        id="tab-btn-tambah-2" 
                        onclick="switchTambahTab(2)" 
                        class="px-4 py-2 border-b-2 font-medium flex items-center space-x-2 transition border-transparent text-slate-500 hover:text-slate-800 hover:bg-slate-100/80 rounded-t-lg cursor-pointer">
                    <span id="tab-badge-tambah-2" class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-bold">2</span>
                    <span>Profil Komersial</span>
                </button>
                <button type="button" 
                        id="tab-btn-tambah-3" 
                        onclick="switchTambahTab(3)" 
                        class="px-4 py-2 border-b-2 font-medium flex items-center space-x-2 transition border-transparent text-slate-500 hover:text-slate-800 hover:bg-slate-100/80 rounded-t-lg cursor-pointer">
                    <span id="tab-badge-tambah-3" class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-bold">3</span>
                    <span>Wilayah &amp; Titik GPS</span>
                </button>
            </div>

            <form id="form-tambah-usaha" action="{{ route('admin.usaha.store') }}" method="POST" class="p-6 max-h-[75vh] overflow-y-auto">
                @csrf

                <!-- ================= TAB PANE 1: LEGALITAS PERIZINAN ================= -->
                <div id="tambah-pane-1" class="space-y-4">
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-ampera-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Parameter perizinan usaha dan legalitas badan hukum resmi OSS DPMPTSP Kota Palembang.</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tambah-nib" class="block text-xs font-bold text-slate-700 mb-1">NIB (Nomor Induk Berusaha) <span class="text-rose-500">*</span></label>
                            <input type="text" id="tambah-nib" name="nib" required placeholder="Contoh: 1234567890123" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-mono">
                        </div>

                        <div>
                            <label for="tambah-tanggal" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pengajuan Izin</label>
                            <input type="date" id="tambah-tanggal" name="tanggal_pengajuan" value="{{ date('Y-m-d') }}" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="tambah-perusahaan" class="block text-xs font-bold text-slate-700 mb-1">Nama Perusahaan / Badan Hukum</label>
                            <input type="text" id="tambah-perusahaan" name="nama_perusahaan" placeholder="Contoh: PT Pagi Sore Nusantara" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                        </div>

                        <div>
                            <label for="tambah-jenis-perusahaan" class="block text-xs font-bold text-slate-700 mb-1">Bentuk Badan Usaha</label>
                            <select id="tambah-jenis-perusahaan" name="jenis_perusahaan" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Perorangan">Perorangan</option>
                                <option value="Perseroan Terbatas (PT)">Perseroan Terbatas (PT)</option>
                                <option value="Persekutuan Komanditer (CV / Commanditaire Vennootschap)">Persekutuan Komanditer (CV)</option>
                                <option value="Perseroan Terbatas (PT) Perorangan">PT Perorangan</option>
                                <option value="Koperasi">Koperasi</option>
                                <option value="Yayasan">Yayasan</option>
                                <option value="Perusahaan Umum Daerah (Perumda)">Perumda</option>
                                <option value="Badan Hukum Lainnya">Badan Hukum Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label for="tambah-status-modal" class="block text-xs font-bold text-slate-700 mb-1">Status Penanaman Modal</label>
                            <select id="tambah-status-modal" name="status_penanaman_modal" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="PMDN">PMDN (Dalam Negeri)</option>
                                <option value="PMA">PMA (Asing)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Footer Tab 1 -->
                    <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                        <button type="button" onclick="closeModalTambah()" class="px-4 py-2 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                        <button type="button" onclick="switchTambahTab(2)" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-lg text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">
                            <span>Lanjut: Profil Komersial</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </div>
                </div>

                <!-- ================= TAB PANE 2: PROFIL KOMERSIAL ================= -->
                <div id="tambah-pane-2" class="space-y-4 hidden">
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-ampera-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Nama merek komersial tempat usaha, subsektor KBLI pariwisata, dan skala risiko proyek.</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="tambah-proyek" class="block text-xs font-bold text-slate-700 mb-1">Nama Usaha / Proyek <span class="text-rose-500">*</span></label>
                            <input type="text" id="tambah-proyek" name="nama_proyek" required placeholder="Contoh: Rumah Makan Pagi Sore" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-semibold">
                        </div>

                        <div>
                            <label for="tambah-jenis-proyek" class="block text-xs font-bold text-slate-700 mb-1">Jenis Proyek Usaha</label>
                            <select id="tambah-jenis-proyek" name="jenis_proyek" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Utama">Utama</option>
                                <option value="Pendukung">Pendukung</option>
                                <option value="Pendukung UMKU">Pendukung UMKU</option>
                            </select>
                        </div>

                        <div>
                            <label for="tambah-kbli" class="block text-xs font-bold text-slate-700 mb-1">Subsektor KBLI <span class="text-rose-500">*</span></label>
                            <select id="tambah-kbli" name="id_kbli" required class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="">-- Pilih Subsektor Pariwisata --</option>
                                @foreach($daftarKbli as $k)
                                    <option value="{{ $k->id_kbli }}">{{ $k->judul_kbli }} ({{ $k->kode_kbli }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="tambah-skala" class="block text-xs font-bold text-slate-700 mb-1">Skala Usaha</label>
                            <select id="tambah-skala" name="skala_usaha" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Usaha Mikro">Usaha Mikro</option>
                                <option value="Usaha Kecil">Usaha Kecil</option>
                                <option value="Usaha Menengah">Usaha Menengah</option>
                                <option value="Usaha Besar">Usaha Besar</option>
                            </select>
                        </div>

                        <div>
                            <label for="tambah-risiko" class="block text-xs font-bold text-slate-700 mb-1">Tingkat Risiko Proyek (OSS-RBA)</label>
                            <select id="tambah-risiko" name="uraian_risiko" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Rendah">Rendah</option>
                                <option value="Menengah Rendah">Menengah Rendah</option>
                                <option value="Menengah Tinggi">Menengah Tinggi</option>
                                <option value="Tinggi">Tinggi</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="tambah-tki" class="block text-xs font-bold text-slate-700 mb-1">Jumlah Tenaga Kerja Indonesia (TKI)</label>
                            <input type="number" id="tambah-tki" name="tki" min="0" placeholder="0" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-mono">
                        </div>
                    </div>

                    <!-- Footer Tab 2 -->
                    <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                        <button type="button" onclick="switchTambahTab(1)" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            <span>Kembali: Legalitas</span>
                        </button>
                        <button type="button" onclick="switchTambahTab(3)" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-lg text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">
                            <span>Lanjut: Wilayah &amp; Titik GPS</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </div>
                </div>

                <!-- ================= TAB PANE 3: WILAYAH & TITIK GPS ================= -->
                <div id="tambah-pane-3" class="space-y-4 hidden">
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-ampera-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Penetapan lokasi administratif tempat usaha, status operasional faktual, dan koordinat fisik GPS.</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tambah-kecamatan" class="block text-xs font-bold text-slate-700 mb-1">Wilayah Kecamatan <span class="text-rose-500">*</span></label>
                            <select id="tambah-kecamatan" name="id_kecamatan" required class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach($daftarKecamatan as $kec)
                                    <option value="{{ $kec->id_kecamatan }}">{{ $kec->nama_kecamatan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="tambah-kelurahan" class="block text-xs font-bold text-slate-700 mb-1">Kelurahan</label>
                            <input type="text" id="tambah-kelurahan" name="kelurahan" placeholder="Nama kelurahan..." class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="tambah-alamat" class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap Operasional</label>
                            <textarea id="tambah-alamat" name="alamat" rows="2" placeholder="Nama jalan, nomor ruko/gedung, RT/RW..." class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800"></textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="tambah-status" class="block text-xs font-bold text-slate-700 mb-1">Status Operasional Lapangan <span class="text-rose-500">*</span></label>
                            <select id="tambah-status" name="status_operasional" required class="w-full text-xs font-semibold rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Buka">Buka (Aktif)</option>
                                <option value="Tutup Sementara">Tutup Sementara</option>
                                <option value="Tutup Permanen">Tutup Permanen</option>
                            </select>
                        </div>
                    </div>

                    <!-- Kotak Koordinat GPS -->
                    <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center space-x-2 text-xs font-bold text-slate-800">
                            <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                            <span>Titik Koordinat Geospasial (Opsional)</span>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Jika belum diketahui, biarkan kosong. Data otomatis masuk antrean <strong>Belum Berkoordinat</strong> untuk dilengkapi nanti lewat peta interaktif.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div>
                                <label for="tambah-lat" class="block text-[11px] font-bold text-slate-600 mb-1">Latitude (Garis Lintang)</label>
                                <input type="text" id="tambah-lat" name="latitude" placeholder="Contoh: -2.983642" class="w-full text-xs font-mono rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                            </div>
                            <div>
                                <label for="tambah-lng" class="block text-[11px] font-bold text-slate-600 mb-1">Longitude (Garis Bujur)</label>
                                <input type="text" id="tambah-lng" name="longitude" placeholder="Contoh: 104.759410" class="w-full text-xs font-mono rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                            </div>
                        </div>
                    </div>

                    <!-- Footer Tab 3 -->
                    <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                        <button type="button" onclick="switchTambahTab(2)" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            <span>Kembali: Profil Usaha</span>
                        </button>
                        <button type="button" 
                                onclick="konfirmasiSimpan('tambah')" 
                                class="inline-flex items-center space-x-1.5 px-5 py-2.5 rounded-lg text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Tempat Usaha</span>
                        </button>
                    </div>
                </div>

            </form>

        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- 8. MODAL EDIT DETAIL DATA USAHA PARIWISATA (3 TAB TEMATIK PROFESIONAL)    -->
<!-- ========================================================================= -->
<div id="modal-edit-usaha" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-edit-title" role="dialog" aria-modal="true">
    
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalEdit()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        
        <div class="relative w-full max-w-3xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-lg bg-ampera-50 text-ampera-800 border border-ampera-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-edit-title" class="text-sm font-bold text-slate-900">
                            Ubah Detail Usaha Pariwisata
                        </h3>
                        <p class="text-[11px] text-slate-500">
                            Pembaruan data legalitas, profil komersial, dan wilayah tempat usaha
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeModalEdit()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Bilah Navigasi 3 Tab Tematik Edit -->
            <div class="flex border-b border-slate-200 bg-slate-50/75 px-6 pt-2.5 text-xs font-semibold gap-1.5 overflow-x-auto">
                <button type="button" 
                        id="tab-btn-edit-1" 
                        onclick="switchEditTab(1)" 
                        class="px-4 py-2 border-b-2 font-bold flex items-center space-x-2 transition border-ampera-800 text-ampera-800 bg-white rounded-t-lg shadow-xs cursor-pointer">
                    <span id="tab-badge-edit-1" class="w-5 h-5 rounded-full bg-ampera-800 text-white flex items-center justify-center text-[10px] font-bold">1</span>
                    <span>Legalitas Perizinan</span>
                </button>
                <button type="button" 
                        id="tab-btn-edit-2" 
                        onclick="switchEditTab(2)" 
                        class="px-4 py-2 border-b-2 font-medium flex items-center space-x-2 transition border-transparent text-slate-500 hover:text-slate-800 hover:bg-slate-100/80 rounded-t-lg cursor-pointer">
                    <span id="tab-badge-edit-2" class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-bold">2</span>
                    <span>Profil Komersial</span>
                </button>
                <button type="button" 
                        id="tab-btn-edit-3" 
                        onclick="switchEditTab(3)" 
                        class="px-4 py-2 border-b-2 font-medium flex items-center space-x-2 transition border-transparent text-slate-500 hover:text-slate-800 hover:bg-slate-100/80 rounded-t-lg cursor-pointer">
                    <span id="tab-badge-edit-3" class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-bold">3</span>
                    <span>Wilayah &amp; Titik GPS</span>
                </button>
            </div>

            <form id="form-edit-usaha" method="POST" action="" class="p-6 max-h-[75vh] overflow-y-auto">
                @csrf
                @method('PUT')

                <!-- ================= TAB PANE 1: LEGALITAS PERIZINAN ================= -->
                <div id="edit-pane-1" class="space-y-4">
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-ampera-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Parameter perizinan usaha dan legalitas badan hukum resmi OSS DPMPTSP Kota Palembang.</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit-nib" class="block text-xs font-bold text-slate-700 mb-1">NIB (Nomor Induk Berusaha) <span class="text-rose-500">*</span></label>
                            <input type="text" id="edit-nib" name="nib" required class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-mono">
                        </div>

                        <div>
                            <label for="edit-tanggal" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pengajuan Izin</label>
                            <input type="text" id="edit-tanggal" name="tanggal_pengajuan" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="edit-perusahaan" class="block text-xs font-bold text-slate-700 mb-1">Nama Perusahaan / Badan Hukum</label>
                            <input type="text" id="edit-perusahaan" name="nama_perusahaan" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                        </div>

                        <div>
                            <label for="edit-jenis-perusahaan" class="block text-xs font-bold text-slate-700 mb-1">Bentuk Badan Usaha</label>
                            <select id="edit-jenis-perusahaan" name="jenis_perusahaan" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Perorangan">Perorangan</option>
                                <option value="Perseroan Terbatas (PT)">Perseroan Terbatas (PT)</option>
                                <option value="Persekutuan Komanditer (CV / Commanditaire Vennootschap)">Persekutuan Komanditer (CV)</option>
                                <option value="Perseroan Terbatas (PT) Perorangan">PT Perorangan</option>
                                <option value="Koperasi">Koperasi</option>
                                <option value="Yayasan">Yayasan</option>
                                <option value="Perusahaan Umum Daerah (Perumda)">Perumda</option>
                                <option value="Badan Hukum Lainnya">Badan Hukum Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label for="edit-status-modal" class="block text-xs font-bold text-slate-700 mb-1">Status Penanaman Modal</label>
                            <select id="edit-status-modal" name="status_penanaman_modal" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="PMDN">PMDN (Dalam Negeri)</option>
                                <option value="PMA">PMA (Asing)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Footer Tab 1 -->
                    <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                        <button type="button" onclick="closeModalEdit()" class="px-4 py-2 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                        <button type="button" onclick="switchEditTab(2)" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-lg text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">
                            <span>Lanjut: Profil Komersial</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </div>
                </div>

                <!-- ================= TAB PANE 2: PROFIL KOMERSIAL ================= -->
                <div id="edit-pane-2" class="space-y-4 hidden">
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-ampera-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Nama merek komersial tempat usaha, subsektor KBLI pariwisata, dan skala risiko proyek.</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="edit-proyek" class="block text-xs font-bold text-slate-700 mb-1">Nama Usaha / Proyek <span class="text-rose-500">*</span></label>
                            <input type="text" id="edit-proyek" name="nama_proyek" required class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-semibold">
                        </div>

                        <div>
                            <label for="edit-jenis-proyek" class="block text-xs font-bold text-slate-700 mb-1">Jenis Proyek Usaha</label>
                            <select id="edit-jenis-proyek" name="jenis_proyek" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Utama">Utama</option>
                                <option value="Pendukung">Pendukung</option>
                                <option value="Pendukung UMKU">Pendukung UMKU</option>
                            </select>
                        </div>

                        <div>
                            <label for="edit-kbli" class="block text-xs font-bold text-slate-700 mb-1">Subsektor KBLI <span class="text-rose-500">*</span></label>
                            <select id="edit-kbli" name="id_kbli" required class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                @foreach($daftarKbli as $k)
                                    <option value="{{ $k->id_kbli }}">{{ $k->judul_kbli }} ({{ $k->kode_kbli }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="edit-skala" class="block text-xs font-bold text-slate-700 mb-1">Skala Usaha</label>
                            <select id="edit-skala" name="skala_usaha" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Usaha Mikro">Usaha Mikro</option>
                                <option value="Usaha Kecil">Usaha Kecil</option>
                                <option value="Usaha Menengah">Usaha Menengah</option>
                                <option value="Usaha Besar">Usaha Besar</option>
                            </select>
                        </div>

                        <div>
                            <label for="edit-risiko" class="block text-xs font-bold text-slate-700 mb-1">Tingkat Risiko Proyek (OSS-RBA)</label>
                            <select id="edit-risiko" name="uraian_risiko" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Rendah">Rendah</option>
                                <option value="Menengah Rendah">Menengah Rendah</option>
                                <option value="Menengah Tinggi">Menengah Tinggi</option>
                                <option value="Tinggi">Tinggi</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="edit-tki" class="block text-xs font-bold text-slate-700 mb-1">Jumlah Tenaga Kerja Indonesia (TKI)</label>
                            <input type="number" id="edit-tki" name="tki" min="0" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-mono">
                        </div>
                    </div>

                    <!-- Footer Tab 2 -->
                    <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                        <button type="button" onclick="switchEditTab(1)" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            <span>Kembali: Legalitas</span>
                        </button>
                        <button type="button" onclick="switchEditTab(3)" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-lg text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">
                            <span>Lanjut: Wilayah &amp; Titik GPS</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </div>
                </div>

                <!-- ================= TAB PANE 3: WILAYAH & TITIK GPS ================= -->
                <div id="edit-pane-3" class="space-y-4 hidden">
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center space-x-2">
                        <svg class="w-4 h-4 text-ampera-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Penetapan lokasi administratif tempat usaha, status operasional faktual, dan koordinat fisik GPS.</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit-kecamatan" class="block text-xs font-bold text-slate-700 mb-1">Wilayah Kecamatan <span class="text-rose-500">*</span></label>
                            <select id="edit-kecamatan" name="id_kecamatan" required class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                @foreach($daftarKecamatan as $kec)
                                    <option value="{{ $kec->id_kecamatan }}">{{ $kec->nama_kecamatan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="edit-kelurahan" class="block text-xs font-bold text-slate-700 mb-1">Kelurahan</label>
                            <input type="text" id="edit-kelurahan" name="kelurahan" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="edit-alamat" class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                            <textarea id="edit-alamat" name="alamat" rows="2" class="w-full text-xs rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800"></textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="edit-status" class="block text-xs font-bold text-slate-700 mb-1">Status Operasional Lapangan <span class="text-rose-500">*</span></label>
                            <select id="edit-status" name="status_operasional" required class="w-full text-xs font-semibold rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                                <option value="Buka">Buka (Aktif)</option>
                                <option value="Tutup Sementara">Tutup Sementara</option>
                                <option value="Tutup Permanen">Tutup Permanen</option>
                            </select>
                        </div>
                    </div>

                    <!-- Kotak Koordinat Geospasial -->
                    <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center space-x-2 text-xs font-bold text-slate-800">
                            <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                            <span>Input Titik Koordinat GPS</span>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Koordinat dapat diisi manual di sini atau disesuaikan secara visual dan presisi menggunakan tombol <strong>Pasang / Ubah Titik</strong> pada tabel.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div>
                                <label for="edit-lat" class="block text-[11px] font-bold text-slate-600 mb-1">Latitude (Garis Lintang)</label>
                                <input type="text" id="edit-lat" name="latitude" placeholder="Contoh: -2.983642" class="w-full text-xs font-mono rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                            </div>
                            <div>
                                <label for="edit-lng" class="block text-[11px] font-bold text-slate-600 mb-1">Longitude (Garis Bujur)</label>
                                <input type="text" id="edit-lng" name="longitude" placeholder="Contoh: 104.759410" class="w-full text-xs font-mono rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                            </div>
                        </div>
                    </div>

                    <!-- Footer Tab 3 -->
                    <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                        <button type="button" onclick="switchEditTab(2)" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            <span>Kembali: Profil Usaha</span>
                        </button>
                        <button type="button" 
                                onclick="konfirmasiSimpan('edit')" 
                                class="inline-flex items-center space-x-1.5 px-5 py-2.5 rounded-lg text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Perbarui Data Usaha</span>
                        </button>
                    </div>
                </div>

            </form>

        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- 9. MODAL IMPOR BERKAS DATA BARU (CSV / EXCEL TEMPLATE)                    -->
<!-- ========================================================================= -->
<div id="modal-import-usaha" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-import-title" role="dialog" aria-modal="true">
    
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalImport()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        
        <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-ampera-50 text-ampera-800 border border-ampera-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-import-title" class="text-sm font-bold text-slate-900">
                            Impor Data Usaha Pariwisata
                        </h3>
                        <p class="text-[11px] text-slate-500">Unggah berkas spreadsheet Excel atau CSV perizinan DPMPTSP</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalImport()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form action="{{ route('admin.usaha.import') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf

                <!-- Unduh Berkas Template Resmi -->
                <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-bold text-emerald-900">Belum memiliki format berkas yang pas?</div>
                        <div class="text-[11px] text-emerald-700 mt-0.5">Template hanya memuat baris header kolom resmi (baris data bersih kosong dan siap diisi langsung).</div>
                    </div>
                    <a href="{{ route('admin.usaha.template') }}" 
                       class="inline-flex items-center space-x-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-xs shrink-0 cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Unduh Template (.xlsx)</span>
                    </a>
                </div>

                <!-- Panduan Cara Pengisian Ringkas & Mudah Dimengerti -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex items-center space-x-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-ampera-800"></span>
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Panduan Pengisian Kolom Excel</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-[11px]">
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <span class="font-bold text-slate-800 block">NIB &amp; Nama Usaha</span>
                            <span class="text-slate-500">Isikan 13 digit angka NIB resmi dan nama proyek/usaha yang tertera pada dokumen OSS.</span>
                        </div>
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <span class="font-bold text-slate-800 block">Kode KBLI (5 Digit)</span>
                            <span class="text-slate-500">Contoh: <strong>55110</strong> (Hotel Bintang), <strong>56101</strong> (Restoran), <strong>56303</strong> (Kafe), <strong>93293</strong> (Arena Permainan).</span>
                        </div>
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <span class="font-bold text-slate-800 block">Kecamatan &amp; Kelurahan</span>
                            <span class="text-slate-500">Tuliskan salah satu dari 18 kecamatan resmi Kota Palembang (contoh: <em>Ilir Barat I</em>, <em>Bukitkecil</em>).</span>
                        </div>
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <span class="font-bold text-slate-800 block">Status Operasional Lapangan</span>
                            <span class="text-slate-500">Wajib diisi salah satu dari 3 pilihan: <strong>Buka</strong>, <strong>Tutup Sementara</strong>, atau <strong>Tutup Permanen</strong>.</span>
                        </div>
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <span class="font-bold text-slate-800 block">Tanggal Pengajuan</span>
                            <span class="text-slate-500">Gunakan format tanggal standar: <strong>YYYY-MM-DD</strong> (contoh: <em>2026-01-15</em>).</span>
                        </div>
                        <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                            <span class="font-bold text-slate-800 block">Koordinat (Latitude &amp; Longitude)</span>
                            <span class="text-slate-500">Angka desimal GPS (contoh: <em>-2.983642</em> dan <em>104.759410</em>). <strong>Kosongkan jika belum ada titik fisik</strong>.</span>
                        </div>
                    </div>

                    <p class="text-[10.5px] text-slate-500 italic pt-1 border-t border-slate-200/70">
                        Catatan: Baris yang memiliki koordinat lengkap otomatis berstatus <strong>Terverifikasi GPS</strong>. Baris tanpa koordinat otomatis masuk antrean <strong>Belum Berkoordinat</strong> untuk ditentukan titiknya di peta admin.
                    </p>
                </div>

                <!-- Input Unggah Berkas -->
                <div>
                    <label for="file_import" class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Berkas Excel / CSV yang Ingin Diimpor <span class="text-rose-500">*</span></label>
                    <input type="file" 
                           id="file_import" 
                           name="file_import" 
                           required 
                           accept=".xlsx,.xls,.csv,.txt"
                           class="w-full text-xs file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-ampera-50 file:text-ampera-800 hover:file:bg-ampera-100 border border-slate-300 rounded-xl p-1 bg-white cursor-pointer">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" onclick="closeModalImport()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                    <button type="submit" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>Mulai Impor Data</span>
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- 10. MODAL DETAIL INFORMASI LENGKAP USAHA PARIWISATA                       -->
<!-- ========================================================================= -->
<div id="modal-detail-usaha" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-detail-title" role="dialog" aria-modal="true">
    
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalDetail()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        
        <div class="relative w-full max-w-3xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <!-- Header Modal Detail -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-ampera-50 text-ampera-800 border border-ampera-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-detail-title" class="text-sm font-bold text-slate-900">
                            Rincian Profil Usaha Pariwisata
                        </h3>
                        <p class="text-[11px] text-slate-500">
                            Informasi legalitas perizinan DPMPTSP Kota Palembang &amp; data geospasial
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeModalDetail()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Konten Kartu Detail Lengkap -->
            <div class="p-6 space-y-5 max-h-[80vh] overflow-y-auto text-xs">
                
                <!-- Banner Utama: Identitas Komersial & Status -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span id="detail-proyek" class="text-base font-extrabold text-slate-900 block leading-snug"></span>
                        <span id="detail-perusahaan" class="text-xs font-medium text-slate-600 block mt-0.5"></span>
                        <div class="mt-2 flex items-center space-x-1.5 flex-wrap gap-y-1">
                            <span class="font-mono text-slate-600 bg-white px-2 py-0.5 rounded border border-slate-200">
                                NIB: <strong id="detail-nib"></strong>
                            </span>
                            <span id="detail-jenis-proyek-badge" class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-200 text-slate-800"></span>
                            <span id="detail-modal-badge" class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-200 text-slate-800"></span>
                        </div>
                    </div>
                    <div class="flex sm:flex-col items-start sm:items-end gap-1.5 shrink-0">
                        <span id="detail-status-op-badge" class="px-3 py-1 rounded-full text-xs font-bold"></span>
                        <span id="detail-status-spasial-badge" class="px-2.5 py-0.5 rounded-full text-[10.5px] font-semibold"></span>
                    </div>
                </div>

                <!-- Grid 2 Kolom Rincian Data Komprehensif -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <!-- Kotak 1: Legalitas Badan Usaha -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-2.5 bg-white">
                        <div class="flex items-center space-x-2 border-b border-slate-100 pb-2">
                            <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="font-bold text-slate-800 text-xs">Legalitas &amp; Badan Hukum</span>
                        </div>
                        <div class="space-y-1.5 text-[11px]">
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Nomor Induk Berusaha (NIB)</span>
                                <span id="detail-val-nib" class="font-mono font-bold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Bentuk Badan Usaha</span>
                                <span id="detail-val-jenis-perusahaan" class="font-semibold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Status Penanaman Modal</span>
                                <span id="detail-val-modal" class="font-semibold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Tanggal Pengajuan Izin</span>
                                <span id="detail-val-tanggal" class="font-semibold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5">
                                <span class="text-slate-500">Sumber Data</span>
                                <span id="detail-val-sumber" class="font-semibold text-slate-800"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Kotak 2: Klasifikasi Bidang Usaha & Risiko OSS -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-2.5 bg-white">
                        <div class="flex items-center space-x-2 border-b border-slate-100 pb-2">
                            <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span class="font-bold text-slate-800 text-xs">Klasifikasi Subsektor &amp; Risiko</span>
                        </div>
                        <div class="space-y-1.5 text-[11px]">
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Subsektor KBLI</span>
                                <span id="detail-val-kbli-judul" class="font-semibold text-slate-800 text-right"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Kode KBLI (5 Digit)</span>
                                <span id="detail-val-kbli-kode" class="font-mono font-bold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Instansi Pembina</span>
                                <span id="detail-val-kbli-sektor" class="font-semibold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Skala Usaha</span>
                                <span id="detail-val-skala" class="font-semibold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Tingkat Risiko Proyek</span>
                                <span id="detail-val-risiko" class="font-semibold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5">
                                <span class="text-slate-500">Tenaga Kerja (TKI)</span>
                                <span id="detail-val-tki" class="font-semibold text-slate-800 font-mono"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Kotak 3: Lokasi Fisik & Wilayah Administratif -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-2.5 bg-white">
                        <div class="flex items-center space-x-2 border-b border-slate-100 pb-2">
                            <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="font-bold text-slate-800 text-xs">Wilayah Administratif &amp; Alamat</span>
                        </div>
                        <div class="space-y-1.5 text-[11px]">
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Kota / Daerah</span>
                                <span class="font-semibold text-slate-800">Kota Palembang</span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Kecamatan</span>
                                <span id="detail-val-kecamatan" class="font-semibold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Kelurahan</span>
                                <span id="detail-val-kelurahan" class="font-semibold text-slate-800"></span>
                            </div>
                            <div class="pt-1">
                                <span class="text-slate-500 block mb-0.5">Alamat Lengkap Operasional:</span>
                                <p id="detail-val-alamat" class="text-slate-700 bg-slate-50 p-2 rounded-lg border border-slate-200 leading-relaxed"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Kotak 4: Status Geospasial & Koordinat Peta -->
                    <div class="p-4 rounded-xl border border-slate-200 space-y-2.5 bg-white">
                        <div class="flex items-center space-x-2 border-b border-slate-100 pb-2">
                            <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            <span class="font-bold text-slate-800 text-xs">Koordinat Geospasial &amp; Navigasi</span>
                        </div>
                        <div class="space-y-2 text-[11px]">
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Status Koordinat GPS</span>
                                <span id="detail-val-spasial-text" class="font-bold"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Latitude (Garis Lintang)</span>
                                <span id="detail-val-lat" class="font-mono font-bold text-slate-800"></span>
                            </div>
                            <div class="flex justify-between py-0.5 border-b border-slate-50">
                                <span class="text-slate-500">Longitude (Garis Bujur)</span>
                                <span id="detail-val-lng" class="font-mono font-bold text-slate-800"></span>
                            </div>
                            <div class="pt-2" id="detail-gmaps-container">
                                <a id="detail-gmaps-link" href="#" target="_blank" rel="noopener noreferrer" 
                                   class="w-full inline-flex items-center justify-center space-x-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 px-3 py-2 rounded-xl text-xs font-bold border border-slate-200 transition">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    <span>Buka Lokasi di Google Maps</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Footer Modal Detail -->
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end">
                <button type="button" onclick="closeModalDetail()" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-200 hover:bg-slate-300 text-slate-800 transition cursor-pointer">
                    Tutup Rincian
                </button>
            </div>

        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- 11. MODAL UI KONFIRMASI HAPUS TEMPAT USAHA (DESAIN ELEGAN DOKUMEN WEBGIS) -->
<!-- ========================================================================= -->
<div id="modal-confirm-hapus" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-hapus-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="tutupModalHapus()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-sm rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden p-6 text-center transform transition-all">
            
            <!-- Judul & Keterangan (Langsung Teks, Tanpa Ikon) -->
            <h3 id="modal-hapus-title" class="text-base font-bold text-slate-900 mb-2">
                Konfirmasi Hapus Usaha
            </h3>
            <p class="text-xs text-slate-600 mb-3 leading-relaxed">
                Apakah Anda yakin ingin menghapus data tempat usaha pariwisata berikut dari basis data?
            </p>
            
            <!-- Nama Usaha Target -->
            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 mb-3 text-left">
                <span class="text-[10px] text-slate-400 font-semibold uppercase block">Nama Proyek / Usaha:</span>
                <span id="hapus-usaha-nama" class="text-xs font-bold text-slate-900 block truncate"></span>
            </div>

            <p class="text-[11px] text-rose-600 mb-5 font-medium">
                Tindakan ini bersifat permanen dan data perizinan tidak dapat dipulihkan.
            </p>

            <!-- Tombol Aksi Kustom -->
            <div class="flex items-center justify-center space-x-3">
                <button type="button" 
                        onclick="tutupModalHapus()" 
                        class="w-1/2 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                    Batal
                </button>
                <form id="form-hapus-usaha" method="POST" action="" class="w-1/2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 transition shadow-xs cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 12. MODAL UI KONFIRMASI SIMPAN / PERBARUI DATA USAHA (TANPA IKON)          -->
<!-- ========================================================================= -->
<div id="modal-confirm-simpan" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-simpan-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="tutupModalSimpan()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-sm rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden p-6 text-center transform transition-all">
            
            <!-- Judul & Keterangan (Langsung Teks, Tanpa Ikon) -->
            <h3 id="modal-simpan-title" class="text-base font-bold text-slate-900 mb-2">
                Konfirmasi Simpan Data
            </h3>
            <p id="modal-simpan-desc" class="text-xs text-slate-600 mb-6 leading-relaxed">
                Apakah Anda yakin ingin menyimpan perubahan data tempat usaha pariwisata ini ke dalam basis data?
            </p>

            <!-- Tombol Aksi Kustom -->
            <div class="flex items-center justify-center space-x-3">
                <button type="button" 
                        onclick="tutupModalSimpan()" 
                        class="w-1/2 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                    Batal
                </button>
                <button type="button" 
                        id="btn-eksekusi-simpan"
                        onclick="eksekusiSimpanForm()"
                        class="w-1/2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-ampera-800 hover:bg-ampera-700 transition shadow-xs cursor-pointer">
                    Ya, Simpan
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Inisialisasi State Leaflet Map Picker
    let pickerMap = null;
    let pickerMarker = null;
    const defaultCenter = [-2.9836, 104.7594]; // Koordinat Pusat Kota Palembang

    function initPickerMap() {
        if (!pickerMap) {
            pickerMap = L.map('picker-map', {
                center: defaultCenter,
                zoom: 13,
                zoomControl: true
            });

            // Tile Layer OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(pickerMap);

            // Icon Marker Kustom Merah Ampera
            const markerIcon = L.icon({
                iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            // Inisialisasi Marker Draggable
            pickerMarker = L.marker(defaultCenter, {
                draggable: true,
                icon: markerIcon
            }).addTo(pickerMap);

            // Event saat marker digeser
            pickerMarker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                updatePickerInputs(pos.lat, pos.lng);
            });

            // Event saat pengguna mengeklik di area peta manapun
            pickerMap.on('click', function (e) {
                pickerMarker.setLatLng(e.latlng);
                updatePickerInputs(e.latlng.lat, e.latlng.lng);
            });
        }
    }

    function updatePickerInputs(lat, lng) {
        document.getElementById('picker-lat').value = Number(lat).toFixed(8);
        document.getElementById('picker-lng').value = Number(lng).toFixed(8);
    }

    // Fitur Geocoding: Pencarian Lokasi di Peta Leaflet (Poin 1 Permintaan Pengguna)
    function searchLocationOnMap() {
        const query = document.getElementById('picker-search-input').value.trim();
        const feedback = document.getElementById('search-status-feedback');
        const btn = document.getElementById('btn-search-location');

        if (!query) {
            feedback.innerHTML = '<span class="text-amber-700">Silakan masukkan nama jalan atau tengara yang ingin dicari.</span>';
            return;
        }

        feedback.innerHTML = '<span class="text-slate-500">Mencari lokasi di Kota Palembang...</span>';
        btn.disabled = true;

        // Bounded viewbox untuk Kota Palembang: 104.65 (min lon), -3.08 (min lat), 104.88 (max lon), -2.88 (max lat)
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query + ', Palembang')}&viewbox=104.65,-2.88,104.88,-3.08&bounded=1&limit=1`;

        fetch(url)
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                if (data && data.length > 0) {
                    const result = data[0];
                    const lat = parseFloat(result.lat);
                    const lon = parseFloat(result.lon);

                    pickerMap.flyTo([lat, lon], 17, { duration: 1.2 });
                    pickerMarker.setLatLng([lat, lon]);
                    updatePickerInputs(lat, lon);

                    feedback.innerHTML = `<span class="text-emerald-700 font-medium">Ditemukan: ${result.display_name.split(',').slice(0, 3).join(',')}</span>`;
                } else {
                    // Fallback tanpa kata kunci tambahan
                    const fallbackUrl = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`;
                    return fetch(fallbackUrl)
                        .then(r => r.json())
                        .then(fbData => {
                            if (fbData && fbData.length > 0) {
                                const fbRes = fbData[0];
                                const lat = parseFloat(fbRes.lat);
                                const lon = parseFloat(fbRes.lon);

                                pickerMap.flyTo([lat, lon], 16, { duration: 1.2 });
                                pickerMarker.setLatLng([lat, lon]);
                                updatePickerInputs(lat, lon);
                                feedback.innerHTML = `<span class="text-emerald-700 font-medium">Ditemukan: ${fbRes.display_name.split(',').slice(0, 3).join(',')}</span>`;
                            } else {
                                feedback.innerHTML = '<span class="text-rose-600">Lokasi tidak ditemukan. Coba gunakan nama jalan utama di Palembang.</span>';
                            }
                        });
                }
            })
            .catch(() => {
                btn.disabled = false;
                feedback.innerHTML = '<span class="text-rose-600">Gagal terhubung ke layanan peta pencarian. Periksa koneksi internet Anda.</span>';
            });
    }

    // Membuka Modal Map Picker
    function openMapPicker(btn) {
        const id = btn.dataset.id;
        const nama = btn.dataset.nama || 'Usaha Pariwisata';
        const alamat = btn.dataset.alamat || 'Alamat belum tercatat';
        const kec = btn.dataset.kecamatan ? 'Kec. ' + btn.dataset.kecamatan : '';
        const lat = parseFloat(btn.dataset.lat);
        const lng = parseFloat(btn.dataset.lng);
        const status = btn.dataset.status || 'Buka';

        // Set info header
        document.getElementById('picker-usaha-nama').textContent = nama;
        document.getElementById('picker-usaha-alamat').textContent = [alamat, kec].filter(Boolean).join(', ');
        document.getElementById('picker-status').value = ['Buka', 'Tutup Sementara', 'Tutup Permanen'].includes(status) ? status : 'Buka';

        // Reset input pencarian & feedback
        document.getElementById('picker-search-input').value = alamat !== 'Alamat belum tercatat' ? alamat : '';
        document.getElementById('search-status-feedback').innerHTML = '';

        // Set action route form
        const form = document.getElementById('form-map-picker');
        form.action = `/admin/usaha/${id}/koordinat`;

        // Tampilkan modal
        const modal = document.getElementById('modal-map-picker');
        modal.classList.remove('hidden');

        // Inisialisasi & sinkronisasi peta
        initPickerMap();

        setTimeout(() => {
            pickerMap.invalidateSize();

            if (!isNaN(lat) && !isNaN(lng) && lat !== 0 && lng !== 0) {
                const targetPos = [lat, lng];
                pickerMap.setView(targetPos, 16);
                pickerMarker.setLatLng(targetPos);
                updatePickerInputs(lat, lng);
            } else {
                pickerMap.setView(defaultCenter, 13);
                pickerMarker.setLatLng(defaultCenter);
                updatePickerInputs(defaultCenter[0], defaultCenter[1]);
            }
        }, 150);
    }

    function closeMapPicker() {
        document.getElementById('modal-map-picker').classList.add('hidden');
    }

    // Navigasi Tab Modal Tambah Usaha (3 Tab Tematik)
    function switchTambahTab(step) {
        for (let i = 1; i <= 3; i++) {
            const pane = document.getElementById(`tambah-pane-${i}`);
            const btn = document.getElementById(`tab-btn-tambah-${i}`);
            const badge = document.getElementById(`tab-badge-tambah-${i}`);
            if (pane && btn && badge) {
                if (i === step) {
                    pane.classList.remove('hidden');
                    btn.className = 'px-4 py-2 border-b-2 font-bold flex items-center space-x-2 transition border-ampera-800 text-ampera-800 bg-white rounded-t-lg shadow-xs cursor-pointer';
                    badge.className = 'w-5 h-5 rounded-full bg-ampera-800 text-white flex items-center justify-center text-[10px] font-bold';
                } else {
                    pane.classList.add('hidden');
                    btn.className = 'px-4 py-2 border-b-2 font-medium flex items-center space-x-2 transition border-transparent text-slate-500 hover:text-slate-800 hover:bg-slate-100/80 rounded-t-lg cursor-pointer';
                    badge.className = 'w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-bold';
                }
            }
        }
    }

    // Navigasi Tab Modal Edit Usaha (3 Tab Tematik)
    function switchEditTab(step) {
        for (let i = 1; i <= 3; i++) {
            const pane = document.getElementById(`edit-pane-${i}`);
            const btn = document.getElementById(`tab-btn-edit-${i}`);
            const badge = document.getElementById(`tab-badge-edit-${i}`);
            if (pane && btn && badge) {
                if (i === step) {
                    pane.classList.remove('hidden');
                    btn.className = 'px-4 py-2 border-b-2 font-bold flex items-center space-x-2 transition border-ampera-800 text-ampera-800 bg-white rounded-t-lg shadow-xs cursor-pointer';
                    badge.className = 'w-5 h-5 rounded-full bg-ampera-800 text-white flex items-center justify-center text-[10px] font-bold';
                } else {
                    pane.classList.add('hidden');
                    btn.className = 'px-4 py-2 border-b-2 font-medium flex items-center space-x-2 transition border-transparent text-slate-500 hover:text-slate-800 hover:bg-slate-100/80 rounded-t-lg cursor-pointer';
                    badge.className = 'w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-bold';
                }
            }
        }
    }

    // Modal Tambah Usaha
    function openModalTambah() {
        switchTambahTab(1);
        document.getElementById('modal-tambah-usaha').classList.remove('hidden');
    }
    function closeModalTambah() {
        document.getElementById('modal-tambah-usaha').classList.add('hidden');
    }

    // Modal Edit Usaha
    function openModalEdit(btn) {
        switchEditTab(1);
        const id = btn.dataset.id;
        document.getElementById('edit-nib').value = btn.dataset.nib || '';
        document.getElementById('edit-proyek').value = btn.dataset.proyek || '';
        document.getElementById('edit-perusahaan').value = btn.dataset.perusahaan || '';
        document.getElementById('edit-jenis-perusahaan').value = btn.dataset.jenisPerusahaan || 'Perorangan';
        document.getElementById('edit-status-modal').value = btn.dataset.statusModal || 'PMDN';
        document.getElementById('edit-jenis-proyek').value = btn.dataset.jenisProyek || 'Utama';
        document.getElementById('edit-kbli').value = btn.dataset.kbli || '';
        document.getElementById('edit-kecamatan').value = btn.dataset.kecamatan || '';
        document.getElementById('edit-kelurahan').value = btn.dataset.kelurahan || '';
        document.getElementById('edit-skala').value = btn.dataset.skala || 'Usaha Mikro';
        document.getElementById('edit-risiko').value = btn.dataset.risiko || 'Rendah';
        document.getElementById('edit-tki').value = btn.dataset.tki || '0';
        document.getElementById('edit-tanggal').value = btn.dataset.tanggal || '';
        document.getElementById('edit-lat').value = btn.dataset.lat || '';
        document.getElementById('edit-lng').value = btn.dataset.lng || '';
        
        const status = btn.dataset.status || 'Buka';
        document.getElementById('edit-status').value = ['Buka', 'Tutup Sementara', 'Tutup Permanen'].includes(status) ? status : 'Buka';
        document.getElementById('edit-alamat').value = btn.dataset.alamat || '';

        const form = document.getElementById('form-edit-usaha');
        form.action = `/admin/usaha/${id}`;

        document.getElementById('modal-edit-usaha').classList.remove('hidden');
    }
    function closeModalEdit() {
        document.getElementById('modal-edit-usaha').classList.add('hidden');
    }

    // Modal Detail Usaha
    function openModalDetail(btn) {
        const d = btn.dataset;
        document.getElementById('detail-proyek').textContent = d.proyek || 'Nama Usaha';
        document.getElementById('detail-perusahaan').textContent = d.perusahaan || d.proyek;
        document.getElementById('detail-nib').textContent = d.nib || '-';
        document.getElementById('detail-val-nib').textContent = d.nib || '-';
        document.getElementById('detail-val-jenis-perusahaan').textContent = d.jenisPerusahaan || 'Perorangan';
        document.getElementById('detail-val-modal').textContent = d.statusModal || 'PMDN';
        document.getElementById('detail-val-tanggal').textContent = d.tanggal || '-';
        document.getElementById('detail-val-sumber').textContent = d.sumber || 'DPMPTSP Kota Palembang';

        document.getElementById('detail-val-kbli-judul').textContent = d.kbliJudul || '-';
        document.getElementById('detail-val-kbli-kode').textContent = d.kbliKode || '-';
        document.getElementById('detail-val-kbli-sektor').textContent = d.kbliSektor || 'Kementerian Pariwisata';
        document.getElementById('detail-val-skala').textContent = d.skala || 'Usaha Mikro';
        document.getElementById('detail-val-risiko').textContent = d.risiko || 'Rendah';
        document.getElementById('detail-val-tki').textContent = (d.tki || '0') + ' Orang';

        document.getElementById('detail-val-kecamatan').textContent = d.kecamatan || '-';
        document.getElementById('detail-val-kelurahan').textContent = d.kelurahan || '-';
        document.getElementById('detail-val-alamat').textContent = d.alamat || 'Alamat belum tercatat lengkap';

        document.getElementById('detail-jenis-proyek-badge').textContent = 'Proyek ' + (d.jenisProyek || 'Utama');
        document.getElementById('detail-modal-badge').textContent = d.statusModal || 'PMDN';

        // Status Operasional badge
        const opBadge = document.getElementById('detail-status-op-badge');
        const status = d.status || 'Buka';
        if (status === 'Tutup Permanen') {
            opBadge.className = 'px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200';
            opBadge.textContent = 'Tutup Permanen';
        } else if (status === 'Tutup Sementara') {
            opBadge.className = 'px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200';
            opBadge.textContent = 'Tutup Sementara';
        } else {
            opBadge.className = 'px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200';
            opBadge.textContent = 'Buka (Aktif)';
        }

        // Status Spasial & Koordinat
        const spBadge = document.getElementById('detail-status-spasial-badge');
        const spText = document.getElementById('detail-val-spasial-text');
        const latVal = document.getElementById('detail-val-lat');
        const lngVal = document.getElementById('detail-val-lng');
        const gmapsContainer = document.getElementById('detail-gmaps-container');
        const gmapsLink = document.getElementById('detail-gmaps-link');

        if (d.statusSpasial === 'verified' && d.lat && d.lng) {
            spBadge.className = 'px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200';
            spBadge.textContent = 'Terverifikasi GPS';
            spText.className = 'font-bold text-emerald-700';
            spText.textContent = 'Terverifikasi (Valid)';
            latVal.textContent = parseFloat(d.lat).toFixed(7);
            lngVal.textContent = parseFloat(d.lng).toFixed(7);
            gmapsContainer.classList.remove('hidden');
            gmapsLink.href = `https://www.google.com/maps/search/?api=1&query=${d.lat},${d.lng}`;
        } else {
            spBadge.className = 'px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-amber-50 text-amber-800 border border-amber-200';
            spBadge.textContent = 'Belum Ada Titik';
            spText.className = 'font-bold text-amber-700';
            spText.textContent = 'Antrean Verifikasi (Kosong)';
            latVal.textContent = 'Belum ditentukan';
            lngVal.textContent = 'Belum ditentukan';
            gmapsContainer.classList.add('hidden');
        }

        document.getElementById('modal-detail-usaha').classList.remove('hidden');
    }

    function closeModalDetail() {
        document.getElementById('modal-detail-usaha').classList.add('hidden');
    }

    // Modal Impor Usaha
    function openModalImport() {
        document.getElementById('modal-import-usaha').classList.remove('hidden');
    }
    function closeModalImport() {
        document.getElementById('modal-import-usaha').classList.add('hidden');
    }

    // Modal UI Konfirmasi Hapus Usaha Kustom
    function bukaModalHapus(btn) {
        const id = btn.dataset.id;
        const nama = btn.dataset.nama || 'Tempat Usaha';
        document.getElementById('hapus-usaha-nama').textContent = nama;
        document.getElementById('form-hapus-usaha').action = `/admin/usaha/${id}`;
        document.getElementById('modal-confirm-hapus').classList.remove('hidden');
    }
    function tutupModalHapus() {
        document.getElementById('modal-confirm-hapus').classList.add('hidden');
    }

    // Modal UI Konfirmasi Simpan & Perbarui Usaha Kustom
    let targetFormToSubmit = null;

    function konfirmasiSimpan(tipe) {
        const modal = document.getElementById('modal-confirm-simpan');
        const title = document.getElementById('modal-simpan-title');
        const desc = document.getElementById('modal-simpan-desc');
        const btnSubmit = document.getElementById('btn-eksekusi-simpan');

        if (tipe === 'edit') {
            const form = document.getElementById('form-edit-usaha');
            if (!form.reportValidity()) return;
            targetFormToSubmit = form;
            title.textContent = 'Konfirmasi Perbarui Usaha';
            desc.textContent = 'Apakah Anda yakin ingin menyimpan perubahan data tempat usaha ini ke basis data?';
            btnSubmit.textContent = 'Ya, Perbarui';
        } else if (tipe === 'tambah') {
            const form = document.getElementById('form-tambah-usaha');
            if (!form.reportValidity()) return;
            targetFormToSubmit = form;
            title.textContent = 'Konfirmasi Simpan Usaha Baru';
            desc.textContent = 'Apakah Anda yakin data tempat usaha baru yang dimasukkan sudah benar dan ingin menyimpannya?';
            btnSubmit.textContent = 'Ya, Simpan';
        } else if (tipe === 'map-picker') {
            const form = document.getElementById('form-map-picker');
            if (!form.reportValidity()) return;
            targetFormToSubmit = form;
            title.textContent = 'Konfirmasi Koordinat Spasial';
            desc.textContent = 'Simpan pembaruan titik koordinat fisik untuk usaha ini? Status spasial akan otomatis ditingkatkan menjadi Terverifikasi.';
            btnSubmit.textContent = 'Ya, Simpan Titik';
        }

        if (modal) modal.classList.remove('hidden');
    }

    function tutupModalSimpan() {
        const modal = document.getElementById('modal-confirm-simpan');
        if (modal) modal.classList.add('hidden');
        targetFormToSubmit = null;
    }

    function eksekusiSimpanForm() {
        if (targetFormToSubmit) {
            targetFormToSubmit.submit();
        }
    }

    // Menutup modal dengan tombol ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMapPicker();
            closeModalTambah();
            closeModalEdit();
            closeModalImport();
            closeModalDetail();
            tutupModalHapus();
            tutupModalSimpan();
        }
    });

    // =========================================================================
    // SISTEM PAGINASI & FILTER ASINKRONUS (AJAX) - PERSIS BERANDA MASYARAKAT
    // =========================================================================

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function renderPagination(current, last) {
        const pagControls = document.getElementById('pagination-controls');
        if (!pagControls) return;
        if (last <= 1) {
            pagControls.innerHTML = '';
            return;
        }

        let html = '';

        // Tombol Sebelumnya (Panah Kiri)
        const prevDisabled = current <= 1;
        html += `
            <button type="button" 
                    data-page="${current - 1}" 
                    class="btn-page px-2.5 py-1.5 rounded-lg border border-slate-200 ${prevDisabled ? 'opacity-40 cursor-not-allowed bg-slate-100 text-slate-400' : 'bg-white text-slate-700 hover:bg-slate-100 cursor-pointer'} transition duration-150" 
                    ${prevDisabled ? 'disabled' : ''}>
                &larr;
            </button>
        `;

        // Kalkulasi nomor-nomor halaman yang ditampilkan
        const pages = [];
        if (last <= 7) {
            for (let i = 1; i <= last; i++) pages.push(i);
        } else {
            pages.push(1);
            if (current > 3) pages.push('...');
            const start = Math.max(2, current - 1);
            const end = Math.min(last - 1, current + 1);
            for (let i = start; i <= end; i++) pages.push(i);
            if (current < last - 2) pages.push('...');
            pages.push(last);
        }

        // Render tombol nomor halaman
        pages.forEach(p => {
            if (p === '...') {
                html += `<span class="px-2 py-1 text-slate-400 font-bold">...</span>`;
            } else {
                const isActive = p === current;
                html += `
                    <button type="button" 
                            data-page="${p}" 
                            class="btn-page px-3 py-1.5 rounded-lg font-bold transition duration-150 cursor-pointer ${isActive ? 'bg-ampera-800 text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100'}">
                        ${p}
                    </button>
                `;
            }
        });

        // Tombol Selanjutnya (Panah Kanan)
        const nextDisabled = current >= last;
        html += `
            <button type="button" 
                    data-page="${current + 1}" 
                    class="btn-page px-2.5 py-1.5 rounded-lg border border-slate-200 ${nextDisabled ? 'opacity-40 cursor-not-allowed bg-slate-100 text-slate-400' : 'bg-white text-slate-700 hover:bg-slate-100 cursor-pointer'} transition duration-150" 
                    ${nextDisabled ? 'disabled' : ''}>
                &rarr;
            </button>
        `;

        pagControls.innerHTML = html;

        // Pasang event listener ke tombol paginasi
        pagControls.querySelectorAll('.btn-page:not([disabled])').forEach(btn => {
            btn.addEventListener('click', function () {
                const targetPage = parseInt(this.getAttribute('data-page'), 10);
                if (targetPage && targetPage !== current) {
                    loadTableData(targetPage);
                }
            });
        });
    }

    let isTableLoading = false;
    async function loadTableData(page = 1) {
        if (isTableLoading) return;
        isTableLoading = true;
        const tableBody = document.getElementById('tabel-usaha-body');
        if (tableBody) {
            tableBody.classList.add('opacity-40', 'pointer-events-none');
        }

        try {
            const cariVal = document.getElementById('cari') ? document.getElementById('cari').value.trim() : '';
            const spasialVal = document.getElementById('status_spasial') ? document.getElementById('status_spasial').value : '';
            const operasionalVal = document.getElementById('status_operasional') ? document.getElementById('status_operasional').value : '';
            const kbliVal = document.getElementById('id_kbli') ? document.getElementById('id_kbli').value : '';
            const kecVal = document.getElementById('id_kecamatan') ? document.getElementById('id_kecamatan').value : '';

            const params = new URLSearchParams();
            if (cariVal) params.append('cari', cariVal);
            if (spasialVal) params.append('status_spasial', spasialVal);
            if (operasionalVal) params.append('status_operasional', operasionalVal);
            if (kbliVal) params.append('id_kbli', kbliVal);
            if (kecVal) params.append('id_kecamatan', kecVal);
            params.append('page', page);

            const res = await fetch(`{{ route('admin.usaha.index') }}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            const json = await res.json();

            if (json.success && tableBody) {
                if (!json.data || json.data.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="font-medium text-slate-600 text-xs">Tidak ditemukan data usaha pariwisata yang sesuai kriteria filter.</p>
                                <p class="text-[11px] text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau bersihkan filter.</p>
                            </td>
                        </tr>
                    `;
                } else {
                    tableBody.innerHTML = json.data.map(u => {
                        let perusahaanHtml = '';
                        if (u.nama_perusahaan && u.nama_perusahaan !== u.nama_proyek) {
                            perusahaanHtml = `<span class="text-slate-300">&bull;</span><span class="truncate text-slate-600" title="${escapeHtml(u.nama_perusahaan)}">${escapeHtml(u.nama_perusahaan)}</span>`;
                        }

                        let gpsHtml = '';
                        if (u.status_spasial === 'verified' && u.latitude && u.longitude) {
                            const latFmt = parseFloat(u.latitude).toFixed(6);
                            const lngFmt = parseFloat(u.longitude).toFixed(6);
                            gpsHtml = `
                                <div class="flex items-center space-x-1.5 font-mono text-[11px] text-emerald-800">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                                    <span>${latFmt}, ${lngFmt}</span>
                                </div>
                                <span class="text-[9.5px] text-emerald-600 font-semibold block mt-0.5">Terverifikasi GPS</span>
                            `;
                        } else {
                            gpsHtml = `
                                <div class="flex items-center space-x-1.5 text-amber-700 text-[11px]">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                    <span class="italic font-medium">Belum Berkoordinat</span>
                                </div>
                                <span class="text-[9.5px] text-amber-600 font-semibold block mt-0.5">Antrean Verifikasi</span>
                            `;
                        }

                        let statusBadge = '';
                        if (u.status_operasional === 'Tutup Permanen') {
                            statusBadge = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-rose-100 text-rose-800 border border-rose-200">Tutup Permanen</span>`;
                        } else if (u.status_operasional === 'Tutup Sementara') {
                            statusBadge = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-amber-100 text-amber-800 border border-amber-200">Tutup Sementara</span>`;
                        } else {
                            statusBadge = `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Buka</span>`;
                        }

                        let mapPickerBtn = '';
                        if (u.status_spasial === 'unverified') {
                            mapPickerBtn = `
                                <button type="button" 
                                        onclick="openMapPicker(this)"
                                        data-id="${u.id_usaha}"
                                        data-nama="${escapeHtml(u.nama_proyek)}"
                                        data-perusahaan="${escapeHtml(u.nama_perusahaan || '')}"
                                        data-alamat="${escapeHtml(u.alamat)}"
                                        data-kecamatan="${escapeHtml(u.nama_kecamatan)}"
                                        data-lat="${u.latitude ?? ''}"
                                        data-lng="${u.longitude ?? ''}"
                                        data-status="${escapeHtml(u.status_operasional)}"
                                        class="inline-flex items-center space-x-1 px-2.5 py-1.5 bg-ampera-800 hover:bg-ampera-700 text-white text-[11px] font-bold rounded-lg transition shadow-xs cursor-pointer"
                                        title="Tentukan titik fisik koordinat di peta">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Pasang Titik</span>
                                </button>
                            `;
                        } else {
                            mapPickerBtn = `
                                <button type="button" 
                                        onclick="openMapPicker(this)"
                                        data-id="${u.id_usaha}"
                                        data-nama="${escapeHtml(u.nama_proyek)}"
                                        data-perusahaan="${escapeHtml(u.nama_perusahaan || '')}"
                                        data-alamat="${escapeHtml(u.alamat)}"
                                        data-kecamatan="${escapeHtml(u.nama_kecamatan)}"
                                        data-lat="${u.latitude ?? ''}"
                                        data-lng="${u.longitude ?? ''}"
                                        data-status="${escapeHtml(u.status_operasional)}"
                                        class="inline-flex items-center space-x-1 px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[11px] font-bold rounded-lg transition cursor-pointer"
                                        title="Sesuaikan titik lokasi di peta">
                                    <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>Ubah Titik</span>
                                </button>
                            `;
                        }

                        return `
                            <tr class="hover:bg-slate-50/80 transition duration-100">
                                <td class="py-3 px-3 text-center font-mono text-slate-400">${u.no}</td>
                                <td class="py-3 px-4 max-w-xs">
                                    <div class="font-bold text-slate-900 leading-snug">${escapeHtml(u.nama_proyek)}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 flex items-center space-x-1.5 truncate">
                                        <span class="font-mono text-slate-600">NIB: ${escapeHtml(u.nib)}</span>
                                        ${perusahaanHtml}
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-slate-700 whitespace-nowrap">
                                    <div class="font-semibold text-slate-800 text-[11.5px]">${escapeHtml(u.judul_kbli)}</div>
                                    <div class="text-[10px] text-slate-400 font-mono mt-0.5">KBLI ${escapeHtml(u.kode_kbli)}</div>
                                </td>
                                <td class="py-3 px-3 text-slate-600 max-w-xs">
                                    <div class="font-semibold text-slate-800 text-[11.5px]">${escapeHtml(u.nama_kecamatan)}</div>
                                    <div class="text-[11px] text-slate-500 truncate mt-0.5" title="${escapeHtml(u.alamat)}">${escapeHtml(u.alamat)}</div>
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    ${gpsHtml}
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    ${statusBadge}
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center space-x-1.5">
                                        <button type="button" 
                                                onclick="openModalDetail(this)"
                                                data-id="${u.id_usaha}"
                                                data-nib="${escapeHtml(u.nib)}"
                                                data-proyek="${escapeHtml(u.nama_proyek)}"
                                                data-perusahaan="${escapeHtml(u.nama_perusahaan || '')}"
                                                data-jenis-perusahaan="${escapeHtml(u.jenis_perusahaan)}"
                                                data-status-modal="${escapeHtml(u.status_penanaman_modal)}"
                                                data-jenis-proyek="${escapeHtml(u.jenis_proyek)}"
                                                data-kbli-judul="${escapeHtml(u.judul_kbli)}"
                                                data-kbli-kode="${escapeHtml(u.kode_kbli)}"
                                                data-kbli-sektor="${escapeHtml(u.sektor_kbli)}"
                                                data-kecamatan="${escapeHtml(u.nama_kecamatan)}"
                                                data-kelurahan="${escapeHtml(u.kelurahan)}"
                                                data-skala="${escapeHtml(u.skala_usaha)}"
                                                data-risiko="${escapeHtml(u.uraian_risiko)}"
                                                data-alamat="${escapeHtml(u.alamat)}"
                                                data-tki="${escapeHtml(u.tki)}"
                                                data-tanggal="${escapeHtml(u.tanggal_pengajuan)}"
                                                data-lat="${u.latitude ?? ''}"
                                                data-lng="${u.longitude ?? ''}"
                                                data-status-spasial="${u.status_spasial}"
                                                data-status="${escapeHtml(u.status_operasional)}"
                                                data-sumber="${escapeHtml(u.sumber_data)}"
                                                class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition cursor-pointer"
                                                title="Lihat Detail Profil Usaha">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        ${mapPickerBtn}
                                        <button type="button" 
                                                onclick="openModalEdit(this)"
                                                data-id="${u.id_usaha}"
                                                data-nib="${escapeHtml(u.nib)}"
                                                data-proyek="${escapeHtml(u.nama_proyek)}"
                                                data-perusahaan="${escapeHtml(u.nama_perusahaan || '')}"
                                                data-jenis-perusahaan="${escapeHtml(u.jenis_perusahaan)}"
                                                data-status-modal="${escapeHtml(u.status_penanaman_modal)}"
                                                data-jenis-proyek="${escapeHtml(u.jenis_proyek)}"
                                                data-kbli="${u.id_kbli}"
                                                data-kecamatan="${u.id_kecamatan}"
                                                data-kelurahan="${escapeHtml(u.kelurahan)}"
                                                data-skala="${escapeHtml(u.skala_usaha)}"
                                                data-risiko="${escapeHtml(u.uraian_risiko)}"
                                                data-alamat="${escapeHtml(u.alamat)}"
                                                data-tki="${escapeHtml(u.tki)}"
                                                data-tanggal="${escapeHtml(u.tanggal_pengajuan)}"
                                                data-lat="${u.latitude ?? ''}"
                                                data-lng="${u.longitude ?? ''}"
                                                data-status="${escapeHtml(u.status_operasional)}"
                                                class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition cursor-pointer"
                                                title="Ubah Rincian Lengkap Usaha">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                        <button type="button" 
                                                onclick="bukaModalHapus(this)"
                                                data-id="${u.id_usaha}"
                                                data-nama="${escapeHtml(u.nama_proyek)}"
                                                class="p-1.5 rounded-lg bg-slate-100 hover:bg-rose-100 hover:text-rose-700 text-slate-500 border border-slate-200 transition cursor-pointer"
                                                title="Hapus Usaha">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('');
                }

                // Perbarui Teks Counter Info di Header & Footer
                const hFrom = document.getElementById('header-from');
                const hTo = document.getElementById('header-to');
                const hTotal = document.getElementById('header-total');
                const hPage = document.getElementById('header-page-info');
                const pFrom = document.getElementById('pag-from');
                const pTo = document.getElementById('pag-to');
                const pTotal = document.getElementById('pag-total');

                const totalFmt = Number(json.total).toLocaleString('id-ID');
                if (hFrom) hFrom.textContent = json.from;
                if (hTo) hTo.textContent = json.to;
                if (hTotal) hTotal.textContent = totalFmt;
                if (hPage) hPage.textContent = `Halaman ${json.current_page} dari ${json.last_page}`;
                if (pFrom) pFrom.textContent = json.from;
                if (pTo) pTo.textContent = json.to;
                if (pTotal) pTotal.textContent = totalFmt;

                // Render Tombol Paginasi Angka
                renderPagination(json.current_page, json.last_page);

                // Perbarui URL browser di Address Bar secara halus tanpa refresh
                const newUrl = `${window.location.pathname}?${params.toString()}`;
                window.history.pushState({ path: newUrl }, '', newUrl);
            }
        } catch (err) {
            console.error('Gagal mengambil data tabel usaha:', err);
        } finally {
            if (tableBody) {
                tableBody.classList.remove('opacity-40', 'pointer-events-none');
            }
            isTableLoading = false;
        }
    }

    // Inisialisasi pendengar event filter & paginasi
    document.addEventListener('DOMContentLoaded', function () {
        const pagControls = document.getElementById('pagination-controls');
        if (pagControls) {
            const cur = parseInt(pagControls.dataset.current || '1', 10);
            const last = parseInt(pagControls.dataset.last || '1', 10);
            renderPagination(cur, last);
        }

        const filterForm = document.getElementById('form-filter');
        if (filterForm) {
            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                loadTableData(1);
            });
        }

        const filterCari = document.getElementById('cari');
        let searchDebounce = null;
        if (filterCari) {
            filterCari.addEventListener('input', function () {
                clearTimeout(searchDebounce);
                searchDebounce = setTimeout(() => {
                    loadTableData(1);
                }, 300);
            });
        }

        const filterDropdowns = ['status_spasial', 'status_operasional', 'id_kbli', 'id_kecamatan'];
        filterDropdowns.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('change', () => loadTableData(1));
            }
        });

        const btnReset = document.getElementById('btn-reset-filter');
        if (btnReset) {
            btnReset.addEventListener('click', function (e) {
                e.preventDefault();
                if (filterCari) filterCari.value = '';
                filterDropdowns.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
                loadTableData(1);
            });
        }
    });

    window.addEventListener('popstate', function () {
        const urlParams = new URLSearchParams(window.location.search);
        const p = parseInt(urlParams.get('page') || '1', 10);
        const filterCari = document.getElementById('cari');
        if (filterCari) filterCari.value = urlParams.get('cari') || '';
        ['status_spasial', 'status_operasional', 'id_kbli', 'id_kecamatan'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = urlParams.get(id) || '';
        });
        loadTableData(p);
    });
</script>
@endsection
