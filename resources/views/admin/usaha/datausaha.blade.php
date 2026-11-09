@extends('layouts.admin')

@section('title', 'Kelola Data Usaha Pariwisata — Dinas Pariwisata Kota Palembang')
@section('topbar-title', 'Data Usaha')

@section('styles')
<style>
    /* Styling khusus modal map picker agar peta Leaflet tampil sempurna */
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
</style>
@endsection

@section('content')

<!-- 1. Header Toolbar Halaman Kelola Data Usaha -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
    <div>
        <div class="flex items-center space-x-2.5">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Kelola Data Usaha Pariwisata</h1>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 uppercase tracking-wider">
                Basis Data 2.809 Izin
            </span>
        </div>
        <p class="text-xs text-slate-500 mt-1">
            Pengelolaan data perizinan DPMPTSP, verifikasi titik fisik koordinat, dan pemantauan status operasional lapangan
        </p>
    </div>

    <div class="flex items-center space-x-2.5">
        <button type="button" 
                onclick="openModalTambah()" 
                class="inline-flex items-center space-x-2 bg-ampera-800 hover:bg-ampera-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-xs transition duration-150 cursor-pointer">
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
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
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
    <form action="{{ route('admin.usaha.index') }}" method="GET" class="space-y-3">
        
        <!-- Baris 1: Kolom Pencarian Cerdas & Tombol Aksi -->
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       id="cari" 
                       name="cari" 
                       value="{{ request('cari') }}" 
                       placeholder="Cari berdasarkan nama usaha, nama perusahaan (PT/CV), NIB, atau nama jalan..." 
                       class="w-full text-xs rounded-xl border border-slate-300 pl-10 pr-4 py-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-slate-50/50">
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

            <!-- Filter Status Operasional -->
            <div>
                <label for="status_operasional" class="block text-[11px] font-bold text-slate-600 mb-1">Status Lapangan</label>
                <select id="status_operasional" name="status_operasional" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white">
                    <option value="">Semua Status Lapangan</option>
                    <option value="Buka" {{ request('status_operasional') === 'Buka' ? 'selected' : '' }}>Buka (Aktif Beroperasi)</option>
                    <option value="Tutup Permanen" {{ request('status_operasional') === 'Tutup Permanen' ? 'selected' : '' }}>Tutup Tetap / Bangkrut</option>
                    <option value="Tutup Sementara" {{ request('status_operasional') === 'Tutup Sementara' ? 'selected' : '' }}>Tutup Sementara</option>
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
                Menampilkan <strong>{{ $daftarUsaha->firstItem() ?? 0 }}</strong> - <strong>{{ $daftarUsaha->lastItem() ?? 0 }}</strong> dari <strong>{{ number_format($daftarUsaha->total(), 0, ',', '.') }}</strong> entitas
            </span>
        </div>
        <div class="text-[11px] text-slate-400 font-mono">
            Halaman {{ $daftarUsaha->currentPage() }} dari {{ $daftarUsaha->lastPage() }}
        </div>
    </div>

    <!-- Kontainer Tabel Responsif -->
    <div class="overflow-x-auto w-full">
        <table class="w-full min-w-[850px] text-left border-collapse text-xs">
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
            <tbody class="divide-y divide-slate-100">
                @forelse($daftarUsaha as $usaha)
                    <tr class="hover:bg-slate-50/80 transition duration-100">
                        
                        <!-- Nomor Urut -->
                        <td class="py-3 px-3 text-center font-mono text-slate-400">
                            {{ ($daftarUsaha->currentPage() - 1) * $daftarUsaha->perPage() + $loop->iteration }}
                        </td>

                        <!-- Identitas Usaha & NIB -->
                        <td class="py-3 px-4">
                            <div class="font-bold text-slate-900 leading-snug">
                                {{ $usaha->nama_proyek }}
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5 flex items-center space-x-1.5 flex-wrap">
                                <span class="font-mono text-slate-600">NIB: {{ $usaha->nib }}</span>
                                @if($usaha->skala_usaha)
                                    <span>&bull;</span>
                                    <span class="px-1.5 py-0.2 rounded text-[9.5px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $usaha->skala_usaha }}
                                    </span>
                                @endif
                            </div>
                        </td>

                        <!-- Subsektor KBLI -->
                        <td class="py-3 px-3 text-slate-700">
                            <span class="inline-block px-2 py-0.5 bg-slate-100 rounded-md text-[11px] font-semibold text-slate-800 border border-slate-200">
                                {{ $usaha->kbli->judul_kbli ?? '-' }}
                            </span>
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

                        <!-- Status Operasional Lapangan -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            @if($usaha->status_operasional === 'Buka')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Aktif Buka
                                </span>
                            @elseif($usaha->status_operasional === 'Tutup Permanen')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                    Tutup Tetap
                                </span>
                            @elseif($usaha->status_operasional === 'Tutup Sementara')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10.5px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    Sementara
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10.5px] font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    Belum Survei
                                </span>
                            @endif
                        </td>

                        <!-- Aksi Operasional -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center space-x-1.5">
                                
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
                                            data-status="{{ $usaha->status_operasional }}"
                                            class="inline-flex items-center space-x-1 px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[11px] font-bold rounded-lg transition cursor-pointer"
                                            title="Sesuaikan titik lokasi di peta">
                                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Ubah Titik</span>
                                    </button>
                                @endif

                                <!-- Tombol Edit Detail Usaha -->
                                <button type="button" 
                                        onclick="openModalEdit(this)"
                                        data-id="{{ $usaha->id_usaha }}"
                                        data-nib="{{ $usaha->nib }}"
                                        data-proyek="{{ $usaha->nama_proyek }}"
                                        data-perusahaan="{{ $usaha->nama_perusahaan }}"
                                        data-kbli="{{ $usaha->id_kbli }}"
                                        data-kecamatan="{{ $usaha->id_kecamatan }}"
                                        data-kelurahan="{{ $usaha->kelurahan }}"
                                        data-skala="{{ $usaha->skala_usaha }}"
                                        data-risiko="{{ $usaha->uraian_risiko }}"
                                        data-alamat="{{ $usaha->alamat }}"
                                        data-tki="{{ $usaha->tki }}"
                                        data-status="{{ $usaha->status_operasional }}"
                                        class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition cursor-pointer"
                                        title="Ubah Rincian Usaha">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>

                                <!-- Tombol Hapus Usaha -->
                                <form action="{{ route('admin.usaha.destroy', $usaha->id_usaha) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data perizinan \'{{ addslashes($usaha->nama_proyek) }}\'? Data yang dihapus tidak dapat dipulihkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-1.5 rounded-lg bg-slate-100 hover:bg-rose-100 hover:text-rose-700 text-slate-500 border border-slate-200 transition cursor-pointer"
                                            title="Hapus Usaha">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>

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

    <!-- Tautan Paginasi Data -->
    <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50/50">
        {{ $daftarUsaha->links() }}
    </div>

</div>

<!-- ========================================================================= -->
<!-- 6. MODAL MAP PICKER LEAFLET (VERIFIKASI & PENENTUAN TITIK KOORDINAT FISIK) -->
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

            <!-- Petunjuk Singkat Bagi Petugas -->
            <div class="px-6 py-2.5 bg-amber-50 border-b border-amber-200 text-xs text-amber-900 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>
                        Geser penanda merah (*draggable marker*) atau klik jalan pada peta untuk menentukan posisi bangunan usaha secara akurat.
                    </span>
                </div>
                <span id="picker-usaha-alamat" class="text-[11px] text-amber-800 font-medium truncate max-w-xs pl-2">
                    Alamat...
                </span>
            </div>

            <!-- Formulir Pembaruan Titik Koordinat -->
            <form id="form-map-picker" method="POST" action="">
                @csrf

                <!-- Kontainer Peta Leaflet Interaktif -->
                <div class="p-6 pb-4">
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

                    <!-- Pilihan Status Operasional -->
                    <div class="sm:col-span-4">
                        <label for="picker-status" class="block text-xs font-bold text-slate-700 mb-1">Status Operasional Lapangan</label>
                        <select id="picker-status" 
                                name="status_operasional" 
                                required
                                class="w-full text-xs font-semibold rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 bg-white">
                            <option value="Buka">Aktif Buka</option>
                            <option value="Tutup Permanen">Tutup Tetap / Bangkrut</option>
                            <option value="Tutup Sementara">Tutup Sementara</option>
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
                        <button type="submit" 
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
<!-- 7. MODAL TAMBAH DATA USAHA PARIWISATA BARU                                -->
<!-- ========================================================================= -->
<div id="modal-tambah-usaha" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-tambah-title" role="dialog" aria-modal="true">
    
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalTambah()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        
        <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-ampera-50 text-ampera-800 border border-ampera-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h3 id="modal-tambah-title" class="text-sm font-bold text-slate-900">
                        Tambah Tempat Usaha Pariwisata Baru
                    </h3>
                </div>
                <button type="button" onclick="closeModalTambah()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form action="{{ route('admin.usaha.store') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tambah-nib" class="block text-xs font-bold text-slate-700 mb-1">NIB (Nomor Induk Berusaha) <span class="text-rose-500">*</span></label>
                        <input type="text" id="tambah-nib" name="nib" required placeholder="Contoh: 1234567890123" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>

                    <div>
                        <label for="tambah-proyek" class="block text-xs font-bold text-slate-700 mb-1">Nama Usaha / Proyek <span class="text-rose-500">*</span></label>
                        <input type="text" id="tambah-proyek" name="nama_proyek" required placeholder="Contoh: Rumah Makan Pagi Sore" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tambah-perusahaan" class="block text-xs font-bold text-slate-700 mb-1">Nama Badan Hukum / Perusahaan</label>
                        <input type="text" id="tambah-perusahaan" name="nama_perusahaan" placeholder="Contoh: PT Pagi Sore Nusantara" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>

                    <div>
                        <label for="tambah-kbli" class="block text-xs font-bold text-slate-700 mb-1">Subsektor KBLI <span class="text-rose-500">*</span></label>
                        <select id="tambah-kbli" name="id_kbli" required class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                            <option value="">-- Pilih Subsektor Pariwisata --</option>
                            @foreach($daftarKbli as $k)
                                <option value="{{ $k->id_kbli }}">{{ $k->judul_kbli }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tambah-kecamatan" class="block text-xs font-bold text-slate-700 mb-1">Wilayah Kecamatan <span class="text-rose-500">*</span></label>
                        <select id="tambah-kecamatan" name="id_kecamatan" required class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                            <option value="">-- Pilih Kecamatan --</option>
                            @foreach($daftarKecamatan as $kec)
                                <option value="{{ $kec->id_kecamatan }}">{{ $kec->nama_kecamatan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tambah-kelurahan" class="block text-xs font-bold text-slate-700 mb-1">Kelurahan</label>
                        <input type="text" id="tambah-kelurahan" name="kelurahan" placeholder="Nama kelurahan..." class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tambah-skala" class="block text-xs font-bold text-slate-700 mb-1">Skala Usaha</label>
                        <select id="tambah-skala" name="skala_usaha" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                            <option value="Usaha Mikro">Usaha Mikro</option>
                            <option value="Usaha Kecil">Usaha Kecil</option>
                            <option value="Usaha Menengah">Usaha Menengah</option>
                            <option value="Usaha Besar">Usaha Besar</option>
                        </select>
                    </div>

                    <div>
                        <label for="tambah-status" class="block text-xs font-bold text-slate-700 mb-1">Status Operasional Lapangan</label>
                        <select id="tambah-status" name="status_operasional" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                            <option value="Buka">Aktif Buka</option>
                            <option value="Tutup Permanen">Tutup Tetap</option>
                            <option value="Tutup Sementara">Tutup Sementara</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="tambah-alamat" class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea id="tambah-alamat" name="alamat" rows="2" placeholder="Nama jalan, nomor ruko/gedung, RT/RW..." class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800"></textarea>
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">
                        Titik koordinat dapat dilengkapi langsung setelah data tersimpan.
                    </span>
                    <div class="flex items-center space-x-2">
                        <button type="button" onclick="closeModalTambah()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">Simpan Usaha</button>
                    </div>
                </div>

            </form>

        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- 8. MODAL EDIT DETAIL DATA USAHA PARIWISATA                                -->
<!-- ========================================================================= -->
<div id="modal-edit-usaha" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-edit-title" role="dialog" aria-modal="true">
    
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalEdit()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        
        <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-slate-100 text-slate-800 border border-slate-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <h3 id="modal-edit-title" class="text-sm font-bold text-slate-900">
                        Ubah Detail Usaha Pariwisata
                    </h3>
                </div>
                <button type="button" onclick="closeModalEdit()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form id="form-edit-usaha" method="POST" action="" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit-nib" class="block text-xs font-bold text-slate-700 mb-1">NIB (Nomor Induk Berusaha) <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit-nib" name="nib" required class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>

                    <div>
                        <label for="edit-proyek" class="block text-xs font-bold text-slate-700 mb-1">Nama Usaha / Proyek <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit-proyek" name="nama_proyek" required class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit-perusahaan" class="block text-xs font-bold text-slate-700 mb-1">Nama Badan Hukum / Perusahaan</label>
                        <input type="text" id="edit-perusahaan" name="nama_perusahaan" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>

                    <div>
                        <label for="edit-kbli" class="block text-xs font-bold text-slate-700 mb-1">Subsektor KBLI <span class="text-rose-500">*</span></label>
                        <select id="edit-kbli" name="id_kbli" required class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                            @foreach($daftarKbli as $k)
                                <option value="{{ $k->id_kbli }}">{{ $k->judul_kbli }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit-kecamatan" class="block text-xs font-bold text-slate-700 mb-1">Wilayah Kecamatan <span class="text-rose-500">*</span></label>
                        <select id="edit-kecamatan" name="id_kecamatan" required class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                            @foreach($daftarKecamatan as $kec)
                                <option value="{{ $kec->id_kecamatan }}">{{ $kec->nama_kecamatan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="edit-kelurahan" class="block text-xs font-bold text-slate-700 mb-1">Kelurahan</label>
                        <input type="text" id="edit-kelurahan" name="kelurahan" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit-skala" class="block text-xs font-bold text-slate-700 mb-1">Skala Usaha</label>
                        <select id="edit-skala" name="skala_usaha" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                            <option value="Usaha Mikro">Usaha Mikro</option>
                            <option value="Usaha Kecil">Usaha Kecil</option>
                            <option value="Usaha Menengah">Usaha Menengah</option>
                            <option value="Usaha Besar">Usaha Besar</option>
                        </select>
                    </div>

                    <div>
                        <label for="edit-status" class="block text-xs font-bold text-slate-700 mb-1">Status Operasional Lapangan</label>
                        <select id="edit-status" name="status_operasional" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                            <option value="Buka">Aktif Buka</option>
                            <option value="Tutup Permanen">Tutup Tetap</option>
                            <option value="Tutup Sementara">Tutup Sementara</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="edit-alamat" class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea id="edit-alamat" name="alamat" rows="2" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800"></textarea>
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" onclick="closeModalEdit()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-ampera-800 hover:bg-ampera-700 text-white shadow-xs transition cursor-pointer">Perbarui Data</button>
                </div>

            </form>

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
        document.getElementById('picker-status').value = status;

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

    // Modal Tambah Usaha
    function openModalTambah() {
        document.getElementById('modal-tambah-usaha').classList.remove('hidden');
    }
    function closeModalTambah() {
        document.getElementById('modal-tambah-usaha').classList.add('hidden');
    }

    // Modal Edit Usaha
    function openModalEdit(btn) {
        const id = btn.dataset.id;
        document.getElementById('edit-nib').value = btn.dataset.nib || '';
        document.getElementById('edit-proyek').value = btn.dataset.proyek || '';
        document.getElementById('edit-perusahaan').value = btn.dataset.perusahaan || '';
        document.getElementById('edit-kbli').value = btn.dataset.kbli || '';
        document.getElementById('edit-kecamatan').value = btn.dataset.kecamatan || '';
        document.getElementById('edit-kelurahan').value = btn.dataset.kelurahan || '';
        document.getElementById('edit-skala').value = btn.dataset.skala || 'Usaha Mikro';
        document.getElementById('edit-status').value = btn.dataset.status || 'Buka';
        document.getElementById('edit-alamat').value = btn.dataset.alamat || '';

        const form = document.getElementById('form-edit-usaha');
        form.action = `/admin/usaha/${id}`;

        document.getElementById('modal-edit-usaha').classList.remove('hidden');
    }
    function closeModalEdit() {
        document.getElementById('modal-edit-usaha').classList.add('hidden');
    }

    // Menutup modal dengan tombol ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMapPicker();
            closeModalTambah();
            closeModalEdit();
        }
    });
</script>
@endsection
