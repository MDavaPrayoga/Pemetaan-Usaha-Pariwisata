@extends('layouts.admin')

@section('title', 'Laporan Pemutakhiran Data Warga — Panel Administrator')
@section('topbar-title', 'Laporan Masuk Masyarakat')

@section('content')

<!-- 1. Header Toolbar Halaman Laporan Masuk -->
<div class="flex flex-col gap-3 pb-4 border-b border-slate-200">
    <div>
        <div class="flex items-center space-x-2.5">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Laporan Masuk &amp; Validasi Faktual Warga</h1>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200 uppercase font-mono">
                TOTAL {{ number_format($totalSemua, 0, ',', '.') }} LAPORAN
            </span>
        </div>
        <p class="text-xs text-slate-500 mt-1">
            Kanal pengawasan dan partisipasi masyarakat (*ground-truthing*) untuk pemutakhiran kondisi riil operasional tempat usaha pariwisata Kota Palembang.
        </p>
    </div>
</div>

<!-- 2. Pesan Notifikasi Sukses / Galat / Informasi -->
@if(session('success'))
    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 font-bold ml-4 cursor-pointer">&times;</button>
    </div>
@endif

@if(session('error'))
    <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 font-bold ml-4 cursor-pointer">&times;</button>
    </div>
@endif

@if(session('info'))
    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="font-medium">{{ session('info') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-blue-500 hover:text-blue-800 font-bold ml-4 cursor-pointer">&times;</button>
    </div>
@endif

@if(isset($errors) && $errors->any())
    <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
        <div class="font-bold flex items-center space-x-1.5 text-rose-900">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>Terdapat kesalahan pengisian data:</span>
        </div>
        <ul class="list-disc list-inside pl-1 text-[11px] text-rose-700 space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- 3. Empat Kartu Ringkasan Status Laporan Masuk -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    
    <!-- Kartu 1: Seluruh Laporan -->
    <a href="{{ route('admin.notifikasi.index', request()->except('status', 'page')) }}" 
       class="bg-white border {{ !request('status') ? 'border-slate-800 ring-2 ring-slate-800/10' : 'border-slate-200' }} rounded-xl p-4 shadow-xs hover:border-slate-400 transition duration-150 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Semua Laporan</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1 font-mono">{{ number_format($totalSemua, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Partisipasi masyarakat</p>
        </div>
        <div class="p-2.5 rounded-lg bg-slate-100 text-slate-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
    </a>

    <!-- Kartu 2: Menunggu Verifikasi (Antrean Utama) -->
    <a href="{{ route('admin.notifikasi.index', array_merge(request()->except('page'), ['status' => 'menunggu'])) }}" 
       class="bg-white border {{ request('status') === 'menunggu' ? 'border-amber-600 ring-2 ring-amber-600/10' : 'border-slate-200' }} rounded-xl p-4 shadow-xs hover:border-amber-600 transition duration-150 flex items-center justify-between">
        <div>
            <div class="flex items-center space-x-1.5">
                <span class="text-xs font-bold text-amber-700 uppercase tracking-wider block">Menunggu Validasi</span>
                @if($totalMenunggu > 0)
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                @endif
            </div>
            <p class="text-2xl font-extrabold text-amber-700 mt-1 font-mono">{{ number_format($totalMenunggu, 0, ',', '.') }}</p>
            <p class="text-[11px] text-amber-600 mt-0.5 font-medium">Butuh tindakan admin</p>
        </div>
        <div class="p-2.5 rounded-lg bg-amber-50 text-amber-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </a>

    <!-- Kartu 3: Telah Disetujui -->
    <a href="{{ route('admin.notifikasi.index', array_merge(request()->except('page'), ['status' => 'disetujui'])) }}" 
       class="bg-white border {{ request('status') === 'disetujui' ? 'border-emerald-600 ring-2 ring-emerald-600/10' : 'border-slate-200' }} rounded-xl p-4 shadow-xs hover:border-emerald-600 transition duration-150 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider block">Telah Disetujui</span>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1 font-mono">{{ number_format($totalDisetujui, 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-600 mt-0.5 font-medium">Data telah diperbarui</p>
        </div>
        <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </a>

    <!-- Kartu 4: Ditolak -->
    <a href="{{ route('admin.notifikasi.index', array_merge(request()->except('page'), ['status' => 'ditolak'])) }}" 
       class="bg-white border {{ request('status') === 'ditolak' ? 'border-rose-600 ring-2 ring-rose-600/10' : 'border-slate-200' }} rounded-xl p-4 shadow-xs hover:border-rose-600 transition duration-150 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-rose-700 uppercase tracking-wider block">Ditolak</span>
            <p class="text-2xl font-extrabold text-rose-700 mt-1 font-mono">{{ number_format($totalDitolak, 0, ',', '.') }}</p>
            <p class="text-[11px] text-rose-600 mt-0.5 font-medium">Informasi tidak valid</p>
        </div>
        <div class="p-2.5 rounded-lg bg-rose-50 text-rose-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </a>

</div>

<!-- 4. Bilah Filter & Pencarian Laporan (Otomatis Live Tanpa Tombol Submit) -->
<div class="bg-white border border-slate-200 rounded-xl p-4 shadow-xs">
    <form id="filter-laporan-form" data-base-url="{{ route('admin.notifikasi.index') }}" action="{{ route('admin.notifikasi.index') }}" method="GET" class="space-y-3">
        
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
                       placeholder="Cari berdasarkan nama pelapor, kontak, tempat usaha terkait, atau keterangan..." 
                       style="padding-left: 2.85rem;"
                       class="w-full text-xs rounded-xl border border-slate-300 pr-4 py-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-slate-50/50">
            </div>
            
            <div class="flex items-center space-x-2 shrink-0">
                <a href="{{ route('admin.notifikasi.index') }}" 
                   id="btn-reset-filter"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold py-2.5 px-4 rounded-xl border border-slate-200 transition"
                   title="Reset Filter ke Awal">
                    Reset
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-slate-100">
            <!-- Filter Status Laporan -->
            <div>
                <label for="status" class="block text-[11px] font-bold text-slate-600 mb-1">Status Verifikasi</label>
                <select id="status" name="status" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white">
                    <option value="">Semua Status Verifikasi</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Validasi</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui (Valid)</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak (Tidak Valid)</option>
                </select>
            </div>

            <!-- Filter Kategori / Tipe Laporan -->
            <div>
                <label for="tipe" class="block text-[11px] font-bold text-slate-600 mb-1">Kategori Masalah yang Dilaporkan</label>
                <select id="tipe" name="tipe" class="w-full text-xs rounded-xl border border-slate-300 px-3 py-2 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition bg-white">
                    <option value="">Semua Kategori Masalah</option>
                    <option value="tutup_permanen" {{ request('tipe') === 'tutup_permanen' ? 'selected' : '' }}>Usaha Tutup Permanen</option>
                    <option value="tutup_sementara" {{ request('tipe') === 'tutup_sementara' ? 'selected' : '' }}>Usaha Tutup Sementara</option>
                    <option value="ganti_nama" {{ request('tipe') === 'ganti_nama' ? 'selected' : '' }}>Perubahan Nama Usaha / Merek</option>
                    <option value="pindah_lokasi" {{ request('tipe') === 'pindah_lokasi' ? 'selected' : '' }}>Usaha Pindah Lokasi</option>
                    <option value="lainnya" {{ request('tipe') === 'lainnya' ? 'selected' : '' }}>Koreksi Faktual Lainnya</option>
                </select>
            </div>
        </div>

    </form>
</div>

<!-- 5. Tabel Antrean Laporan Pemutakhiran Warga -->
<div id="laporan-table-container" class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-hidden">
    
    <!-- Header Tabel -->
    <div class="px-5 py-3.5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-slate-50/50">
        <div class="flex items-center space-x-2">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Daftar Laporan Partisipasi Warga</h2>
            <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
            <span class="text-xs text-slate-500">
                Menampilkan <strong>{{ $daftarLaporan->firstItem() ?? 0 }}</strong> - <strong>{{ $daftarLaporan->lastItem() ?? 0 }}</strong> dari <strong>{{ number_format($daftarLaporan->total(), 0, ',', '.') }}</strong> laporan
            </span>
        </div>
        <div class="text-[11px] text-slate-400 font-mono">
            Halaman {{ $daftarLaporan->currentPage() }} dari {{ $daftarLaporan->lastPage() }}
        </div>
    </div>

    <!-- Kontainer Tabel Responsif -->
    <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse text-xs table-min-width">
            <thead>
                <tr class="bg-slate-100/70 border-b border-slate-200 text-slate-700 font-bold uppercase tracking-wider text-[10px]">
                    <th class="py-3 px-3 w-10 text-center">No</th>
                    <th class="py-3 px-4" style="min-width: 180px;">Warga Pelapor &amp; Kontak</th>
                    <th class="py-3 px-4" style="min-width: 200px;">Tempat Usaha Dilaporkan</th>
                    <th class="py-3 px-3 whitespace-nowrap">Kategori Laporan</th>
                    <th class="py-3 px-4" style="min-width: 360px;">Keterangan &amp; Catatan Verifikasi</th>
                    <th class="py-3 px-3 text-center whitespace-nowrap">Status Verifikasi</th>
                    <th class="py-3 px-3 text-center w-36 whitespace-nowrap">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($daftarLaporan as $laporan)
                    <tr class="hover:bg-slate-50/80 transition duration-100 {{ $laporan->status_laporan === 'menunggu' ? 'bg-amber-50/20' : '' }}">
                        
                        <!-- Nomor Urut -->
                        <td class="py-3 px-3 text-center font-mono text-slate-400">
                            {{ ($daftarLaporan->currentPage() - 1) * $daftarLaporan->perPage() + $loop->iteration }}
                        </td>

                        <!-- Identitas Pelapor -->
                        <td class="py-3 px-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900 leading-snug">
                                {{ $laporan->nama_pelapor }}
                            </div>
                            <div class="text-[11px] text-slate-600 mt-1 font-mono flex items-center space-x-1.5 flex-wrap gap-y-1">
                                <span>{{ $laporan->kontak_pelapor ?: 'Kontak tidak dicantumkan' }}</span>
                                @if($laporan->wa_link)
                                    <a href="{{ $laporan->wa_link }}" 
                                       target="_blank" 
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center space-x-1 px-1.5 py-0.5 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10px] font-bold border border-emerald-200 transition"
                                       title="Hubungi pelapor via WhatsApp">
                                        <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24">
                                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                        </svg>
                                        <span>Chat WA</span>
                                    </a>
                                @elseif($laporan->email_link)
                                    <a href="{{ $laporan->email_link }}" 
                                       target="_blank" 
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center space-x-1 px-1.5 py-0.5 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold border border-blue-200 transition"
                                       title="Buka Gmail untuk kirim email konfirmasi ke pelapor">
                                        <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <span>Kirim Email</span>
                                    </a>
                                @endif
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                {{ $laporan->created_at->diffForHumans() }} ({{ $laporan->created_at->format('d/m/Y H:i') }})
                            </div>
                        </td>

                        <!-- Tempat Usaha Terkait -->
                        <td class="py-3 px-4 max-w-xs">
                            @if($laporan->usahaPariwisata)
                                <div class="font-bold text-slate-900 leading-snug">
                                    {{ $laporan->usahaPariwisata->nama_proyek }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5 flex items-center space-x-1.5 truncate">
                                    <span class="font-mono text-slate-600">NIB: {{ $laporan->usahaPariwisata->nib }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="truncate text-slate-600">{{ $laporan->usahaPariwisata->kecamatan?->nama_kecamatan ?? '-' }}</span>
                                </div>
                                <div class="text-[10px] text-slate-400 truncate mt-0.5" title="{{ $laporan->usahaPariwisata->alamat }}">
                                    {{ $laporan->usahaPariwisata->alamat ?: 'Alamat belum tercatat' }}
                                </div>
                            @else
                                <span class="italic text-slate-400">Data usaha telah dihapus</span>
                            @endif
                        </td>

                        <!-- Kategori Laporan -->
                        <td class="py-3 px-3 whitespace-nowrap">
                            @if($laporan->tipe_laporan === 'tutup_permanen')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                    Tutup Permanen
                                </span>
                            @elseif($laporan->tipe_laporan === 'tutup_sementara')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    Tutup Sementara
                                </span>
                            @elseif($laporan->tipe_laporan === 'ganti_nama')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                    Ganti Nama Usaha
                                </span>
                            @elseif($laporan->tipe_laporan === 'pindah_lokasi')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                    Pindah Lokasi
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    Lainnya
                                </span>
                            @endif
                        </td>

                        <!-- Keterangan & Catatan Verifikasi -->
                        <td class="py-3 px-4" style="min-width: 360px;">
                            <p class="text-slate-700 text-[11.5px] line-clamp-2" title="{{ $laporan->deskripsi_laporan }}">
                                "{{ $laporan->deskripsi_laporan }}"
                            </p>
                            @if($laporan->catatan_admin)
                                <div class="mt-1.5 text-[10.5px] text-slate-600 bg-slate-50 border border-slate-200 rounded-lg p-2.5 leading-relaxed">
                                    <span class="font-bold text-slate-700">Catatan Admin:</span> {{ $laporan->catatan_admin }}
                                </div>
                            @endif
                        </td>

                        <!-- Status Verifikasi -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            @if($laporan->status_laporan === 'disetujui')
                                <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    <span>Disetujui</span>
                                </span>
                            @elseif($laporan->status_laporan === 'ditolak')
                                <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                    <span>Ditolak</span>
                                </span>
                            @else
                                <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <span>Menunggu</span>
                                </span>
                            @endif
                        </td>

                        <!-- Aksi Operasional -->
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center space-x-1.5">
                                
                                <!-- Tombol Detail Laporan -->
                                <button type="button" 
                                        onclick="openModalDetailLaporan(this)"
                                        data-id="{{ $laporan->id_laporan }}"
                                        data-pelapor="{{ $laporan->nama_pelapor }}"
                                        data-kontak="{{ $laporan->kontak_pelapor ?: 'Tidak ada' }}"
                                        data-walink="{{ $laporan->wa_link ?? '' }}"
                                        data-emaillink="{{ $laporan->email_link ?? '' }}"
                                        data-waktu="{{ $laporan->created_at->format('d F Y, H:i') }} WIB ({{ $laporan->created_at->diffForHumans() }})"
                                        data-usaha="{{ $laporan->usahaPariwisata?->nama_proyek ?? 'Usaha telah dihapus' }}"
                                        data-namaproyek="{{ $laporan->usahaPariwisata?->nama_proyek ?? '' }}"
                                        data-perusahaan="{{ $laporan->usahaPariwisata?->nama_perusahaan ?? '-' }}"
                                        data-nib="{{ $laporan->usahaPariwisata?->nib ?? '-' }}"
                                        data-kecamatan="{{ $laporan->usahaPariwisata?->kecamatan?->nama_kecamatan ?? '-' }}"
                                        data-alamat="{{ $laporan->usahaPariwisata?->alamat ?: 'Alamat belum tercatat' }}"
                                        data-status-operasional-usaha="{{ $laporan->usahaPariwisata?->status_operasional ?? 'Buka' }}"
                                        data-tipe="{{ $laporan->tipe_laporan }}"
                                        data-deskripsi="{{ $laporan->deskripsi_laporan }}"
                                        data-status-laporan="{{ $laporan->status_laporan }}"
                                        data-catatan="{{ $laporan->catatan_admin ?? '' }}"
                                        data-verif="{{ $laporan->tanggal_verifikasi ? $laporan->tanggal_verifikasi->format('d/m/Y H:i') : '' }}"
                                        class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition cursor-pointer"
                                        title="Lihat Detail Lengkap Laporan">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>

                                @if($laporan->status_laporan === 'menunggu')
                                    <!-- Tombol Setujui Laporan -->
                                    <button type="button" 
                                            onclick="openModalSetujui(this)"
                                            data-id="{{ $laporan->id_laporan }}"
                                            data-pelapor="{{ $laporan->nama_pelapor }}"
                                            data-usaha="{{ $laporan->usahaPariwisata?->nama_proyek ?? 'Usaha Pariwisata' }}"
                                            data-tipe="{{ $laporan->tipe_laporan }}"
                                            class="inline-flex items-center space-x-1 px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold rounded-lg transition shadow-xs cursor-pointer"
                                            title="Verifikasi dan Setujui Laporan Ini">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Setujui</span>
                                    </button>

                                    <!-- Tombol Tolak Laporan -->
                                    <button type="button" 
                                            onclick="openModalTolak(this)"
                                            data-id="{{ $laporan->id_laporan }}"
                                            data-pelapor="{{ $laporan->nama_pelapor }}"
                                            data-usaha="{{ $laporan->usahaPariwisata?->nama_proyek ?? 'Usaha Pariwisata' }}"
                                            class="inline-flex items-center space-x-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[11px] font-bold rounded-lg transition cursor-pointer"
                                            title="Tolak Laporan">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        <span>Tolak</span>
                                    </button>
                                @endif

                                <!-- Tombol Hapus Laporan -->
                                <button type="button" 
                                        onclick="openModalHapusLaporan(this)"
                                        data-id="{{ $laporan->id_laporan }}"
                                        data-pelapor="{{ $laporan->nama_pelapor }}"
                                        class="p-1.5 rounded-lg bg-slate-100 hover:bg-rose-100 hover:text-rose-700 text-slate-500 border border-slate-200 transition cursor-pointer"
                                        title="Hapus Laporan">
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="font-medium text-slate-600 text-xs">Belum ada laporan pemutakhiran data warga yang sesuai filter.</p>
                            <p class="text-[11px] text-slate-400 mt-1">Coba bersihkan filter pencarian atau pilih kategori status lainnya.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginasi Tabel -->
    <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-xs text-slate-500">
            Menampilkan <span class="font-bold text-slate-800">{{ $daftarLaporan->firstItem() ?? 0 }}</span>–<span class="font-bold text-slate-800">{{ $daftarLaporan->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ number_format($daftarLaporan->total(), 0, ',', '.') }}</span> laporan
        </div>
        <div>
            {{ $daftarLaporan->links() }}
        </div>
    </div>

</div>

<!-- ========================================================================= -->
<!-- 6. MODAL DETAIL LENGKAP LAPORAN WARGA                                      -->
<!-- ========================================================================= -->
<div id="modal-detail-laporan" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-detail-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalDetailLaporan()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-ampera-50 text-ampera-800 border border-ampera-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 id="modal-detail-title" class="text-sm font-bold text-slate-900">Detail Laporan Pemutakhiran Warga</h3>
                        <p id="detail-lap-waktu" class="text-[11px] text-slate-500">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalDetailLaporan()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-xs">
                
                <!-- Status Badge Banner -->
                <div id="detail-lap-status-banner" class="p-3 rounded-xl border flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <span class="font-bold text-slate-700">Status Laporan:</span>
                        <span id="detail-lap-status-text" class="font-bold uppercase tracking-wider"></span>
                    </div>
                    <span id="detail-lap-verif-time" class="text-[11px] text-slate-500 font-mono"></span>
                </div>

                <!-- Bagian 1: Identitas Warga Pelapor -->
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">1. Identitas Warga Pelapor</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div>
                            <span class="text-[11px] text-slate-500 block">Nama Lengkap Pelapor:</span>
                            <span id="detail-lap-pelapor" class="font-bold text-slate-900 text-xs"></span>
                        </div>
                        <div>
                            <span class="text-[11px] text-slate-500 block">Kontak / Telepon / Email:</span>
                            <div class="flex items-center space-x-2 mt-0.5">
                                <span id="detail-lap-kontak" class="font-mono font-semibold text-slate-800 text-xs"></span>
                                <a id="detail-lap-wa-btn" 
                                   href="#" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="hidden items-center space-x-1 px-2 py-0.5 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10.5px] font-bold border border-emerald-200 transition"
                                   title="Buka Chat WhatsApp">
                                    <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                    </svg>
                                    <span>Chat WA</span>
                                </a>
                                <a id="detail-lap-email-btn" 
                                   href="#" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="hidden items-center space-x-1 px-2 py-0.5 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10.5px] font-bold border border-blue-200 transition"
                                   title="Buka Gmail untuk Kirim Email ke Pelapor">
                                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span>Kirim Email</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Tempat Usaha yang Dilaporkan -->
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">2. Tempat Usaha Pariwisata Terkait</span>
                    <div class="space-y-1.5 pt-1">
                        <div>
                            <span id="detail-lap-usaha" class="font-bold text-slate-900 text-sm block"></span>
                            <span id="detail-lap-perusahaan" class="text-[11px] text-slate-500 block"></span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] pt-1">
                            <div>
                                <span class="text-slate-500">NIB:</span>
                                <span id="detail-lap-nib" class="font-mono font-semibold text-slate-800"></span>
                            </div>
                            <div>
                                <span class="text-slate-500">Wilayah Kecamatan:</span>
                                <span id="detail-lap-kecamatan" class="font-semibold text-slate-800"></span>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-slate-500">Alamat Usaha:</span>
                                <span id="detail-lap-alamat" class="text-slate-800 font-medium"></span>
                            </div>
                            <div>
                                <span class="text-slate-500">Status Operasional Database Saat Ini:</span>
                                <span id="detail-lap-status-op-usaha" class="font-bold px-2 py-0.5 rounded-full text-[10.5px]"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bagian 3: Isi Laporan Warga -->
                <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">3. Temuan Kondisi Faktual Lapangan</span>
                        <span id="detail-lap-tipe-badge" class="font-bold px-2.5 py-0.5 rounded-full text-[10.5px]"></span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-slate-800 text-xs leading-relaxed italic" id="detail-lap-deskripsi">
                    </div>
                </div>

                <!-- Bagian 4: Catatan Admin (Jika sudah diverifikasi) -->
                <div id="detail-lap-catatan-container" class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-1.5 hidden">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">4. Catatan Verifikasi Administrator</span>
                    <p id="detail-lap-catatan-text" class="text-xs text-slate-700"></p>
                </div>

            </div>

            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                <div>
                    <!-- Tombol Pintas Buka di Data Usaha -->
                    <a id="detail-lap-buka-usaha-btn" 
                       href="#" 
                       target="_blank"
                       class="hidden items-center space-x-1.5 px-3 py-2 rounded-xl text-xs font-bold text-ampera-900 bg-ampera-50 hover:bg-ampera-100 border border-ampera-200 transition">
                        <svg class="w-4 h-4 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        <span>Buka di Halaman Data Usaha</span>
                    </a>
                </div>
                <button type="button" onclick="closeModalDetailLaporan()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-200 transition cursor-pointer">Tutup</button>
            </div>

        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 7. MODAL KONFIRMASI SETUJUI LAPORAN                                       -->
<!-- ========================================================================= -->
<div id="modal-setujui-laporan" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalSetujui()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Verifikasi &amp; Setujui Laporan Warga</h3>
                </div>
                <button type="button" onclick="closeModalSetujui()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form id="form-setujui-laporan" method="POST" class="p-6 space-y-4 text-xs">
                @csrf

                <p class="text-slate-600">
                    Anda akan menyetujui laporan dari <strong id="setujui-pelapor" class="text-slate-900"></strong> mengenai usaha <strong id="setujui-usaha" class="text-slate-900"></strong>.
                </p>

                <!-- Checkbox Sinkronisasi Otomatis Status Usaha -->
                <div id="box-sync-status" class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-2">
                    <label class="flex items-start space-x-2.5 cursor-pointer">
                        <input type="checkbox" 
                               id="update_status_usaha" 
                               name="update_status_usaha" 
                               value="1" 
                               checked 
                               class="mt-0.5 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                        <div>
                            <span class="font-bold text-emerald-950 block">Perbarui status operasional usaha secara otomatis</span>
                            <span id="sync-desc-text" class="text-[11px] text-emerald-800 block mt-0.5">
                                Status tempat usaha ini di database akan otomatis dimutakhirkan sesuai laporan warga.
                            </span>
                        </div>
                    </label>
                </div>

                <div>
                    <label for="catatan_admin_setuju" class="block font-bold text-slate-700 mb-1">Catatan Validasi Admin (Opsional):</label>
                    <textarea id="catatan_admin_setuju" 
                              name="catatan_admin" 
                              rows="3" 
                              placeholder="Contoh: Telah diverifikasi oleh petugas lapangan Dinas Pariwisata..." 
                              class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" onclick="closeModalSetujui()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                    <button type="submit" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Ya, Setujui Laporan</span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 8. MODAL KONFIRMASI TOLAK LAPORAN                                         -->
<!-- ========================================================================= -->
<div id="modal-tolak-laporan" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalTolak()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-rose-50 text-rose-700 border border-rose-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Tolak Laporan Warga</h3>
                </div>
                <button type="button" onclick="closeModalTolak()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form id="form-tolak-laporan" method="POST" class="p-6 space-y-4 text-xs">
                @csrf

                <p class="text-slate-600">
                    Tolak laporan dari <strong id="tolak-pelapor" class="text-slate-900"></strong> mengenai usaha <strong id="tolak-usaha" class="text-slate-900"></strong>?
                </p>

                <div>
                    <label for="catatan_admin_tolak" class="block font-bold text-slate-700 mb-1">Alasan Penolakan <span class="text-rose-500">*</span></label>
                    <textarea id="catatan_admin_tolak" 
                              name="catatan_admin" 
                              rows="3" 
                              required
                              placeholder="Jelaskan alasan laporan dinyatakan tidak valid (misal: Tempat usaha dicek masih beroperasi aktif)..." 
                              class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-rose-600 focus:ring-1 focus:ring-rose-600"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" onclick="closeModalTolak()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                    <button type="submit" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>Ya, Tolak Laporan</span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 9. MODAL KONFIRMASI HAPUS LAPORAN                                         -->
<!-- ========================================================================= -->
<div id="modal-hapus-laporan" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalHapusLaporan()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-sm rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden text-center p-6 space-y-4">
            
            <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 mx-auto flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-900">Hapus Catatan Laporan?</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Laporan dari <strong id="hapus-lap-pelapor" class="text-slate-800"></strong> akan dihapus permanen dari sistem. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>

            <form id="form-hapus-laporan" method="POST" class="pt-2 flex items-center justify-center space-x-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModalHapusLaporan()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white shadow-xs transition cursor-pointer">Ya, Hapus</button>
            </form>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Modal Detail Laporan Warga
    function openModalDetailLaporan(btn) {
        const d = btn.dataset;
        document.getElementById('detail-lap-waktu').textContent = 'Dilaporkan pada: ' + (d.waktu || '-');
        document.getElementById('detail-lap-pelapor').textContent = d.pelapor || '-';
        document.getElementById('detail-lap-kontak').textContent = d.kontak || '-';
        document.getElementById('detail-lap-usaha').textContent = d.usaha || '-';
        document.getElementById('detail-lap-perusahaan').textContent = d.perusahaan && d.perusahaan !== d.usaha ? d.perusahaan : '';
        document.getElementById('detail-lap-nib').textContent = d.nib || '-';
        document.getElementById('detail-lap-kecamatan').textContent = d.kecamatan || '-';
        document.getElementById('detail-lap-alamat').textContent = d.alamat || '-';
        document.getElementById('detail-lap-deskripsi').textContent = '"' + (d.deskripsi || '') + '"';

        // Status Operasional Usaha Saat Ini
        const stUsahaEl = document.getElementById('detail-lap-status-op-usaha');
        if (d.statusOperasionalUsaha === 'Tutup Permanen') {
            stUsahaEl.className = 'font-bold px-2.5 py-0.5 rounded-full text-[10.5px] bg-rose-100 text-rose-800 border border-rose-200';
            stUsahaEl.textContent = 'Tutup Permanen';
        } else if (d.statusOperasionalUsaha === 'Tutup Sementara') {
            stUsahaEl.className = 'font-bold px-2.5 py-0.5 rounded-full text-[10.5px] bg-amber-100 text-amber-800 border border-amber-200';
            stUsahaEl.textContent = 'Tutup Sementara';
        } else {
            stUsahaEl.className = 'font-bold px-2.5 py-0.5 rounded-full text-[10.5px] bg-emerald-100 text-emerald-800 border border-emerald-200';
            stUsahaEl.textContent = 'Buka';
        }

        // Tipe Masalah Badge
        const tipeEl = document.getElementById('detail-lap-tipe-badge');
        if (d.tipe === 'tutup_permanen') {
            tipeEl.className = 'font-bold px-2.5 py-0.5 rounded-full text-[10.5px] bg-rose-100 text-rose-800 border border-rose-200';
            tipeEl.textContent = 'Usaha Tutup Permanen';
        } else if (d.tipe === 'tutup_sementara') {
            tipeEl.className = 'font-bold px-2.5 py-0.5 rounded-full text-[10.5px] bg-amber-100 text-amber-800 border border-amber-200';
            tipeEl.textContent = 'Usaha Tutup Sementara';
        } else if (d.tipe === 'ganti_nama') {
            tipeEl.className = 'font-bold px-2.5 py-0.5 rounded-full text-[10.5px] bg-blue-100 text-blue-800 border border-blue-200';
            tipeEl.textContent = 'Ganti Nama Usaha';
        } else if (d.tipe === 'pindah_lokasi') {
            tipeEl.className = 'font-bold px-2.5 py-0.5 rounded-full text-[10.5px] bg-purple-100 text-purple-800 border border-purple-200';
            tipeEl.textContent = 'Pindah Lokasi';
        } else {
            tipeEl.className = 'font-bold px-2.5 py-0.5 rounded-full text-[10.5px] bg-slate-100 text-slate-700 border border-slate-200';
            tipeEl.textContent = 'Lainnya';
        }

        // Status Verifikasi Banner
        const bannerEl = document.getElementById('detail-lap-status-banner');
        const stTextEl = document.getElementById('detail-lap-status-text');
        const verifTimeEl = document.getElementById('detail-lap-verif-time');

        if (d.statusLaporan === 'disetujui') {
            bannerEl.className = 'p-3 rounded-xl border flex items-center justify-between bg-emerald-50 border-emerald-200 text-emerald-800';
            stTextEl.textContent = 'Laporan Disetujui (Valid)';
            verifTimeEl.textContent = d.verif ? 'Diverifikasi: ' + d.verif : '';
        } else if (d.statusLaporan === 'ditolak') {
            bannerEl.className = 'p-3 rounded-xl border flex items-center justify-between bg-rose-50 border-rose-200 text-rose-800';
            stTextEl.textContent = 'Laporan Ditolak (Tidak Valid)';
            verifTimeEl.textContent = d.verif ? 'Diverifikasi: ' + d.verif : '';
        } else {
            bannerEl.className = 'p-3 rounded-xl border flex items-center justify-between bg-amber-50 border-amber-200 text-amber-800';
            stTextEl.textContent = 'Menunggu Validasi Administrator';
            verifTimeEl.textContent = 'Belum diverifikasi';
        }

        // Catatan Admin
        const catatanContainer = document.getElementById('detail-lap-catatan-container');
        const catatanText = document.getElementById('detail-lap-catatan-text');
        if (d.catatan && d.catatan.trim() !== '') {
            catatanContainer.classList.remove('hidden');
            catatanText.textContent = d.catatan;
        } else {
            catatanContainer.classList.add('hidden');
        }

        // Tautan WhatsApp Pelapor
        const waBtn = document.getElementById('detail-lap-wa-btn');
        if (d.walink && d.walink.trim() !== '') {
            waBtn.href = d.walink;
            waBtn.classList.remove('hidden');
            waBtn.classList.add('inline-flex');
        } else {
            waBtn.classList.add('hidden');
            waBtn.classList.remove('inline-flex');
        }

        // Tautan Email Pelapor
        const emailBtn = document.getElementById('detail-lap-email-btn');
        if (d.emaillink && d.emaillink.trim() !== '') {
            emailBtn.href = d.emaillink;
            emailBtn.classList.remove('hidden');
            emailBtn.classList.add('inline-flex');
        } else {
            emailBtn.classList.add('hidden');
            emailBtn.classList.remove('inline-flex');
        }

        // Tautan Pintas Buka Usaha Terkait di Halaman Data Usaha
        const bukaUsahaBtn = document.getElementById('detail-lap-buka-usaha-btn');
        if (d.namaproyek && d.namaproyek.trim() !== '' && d.namaproyek !== 'Usaha telah dihapus') {
            bukaUsahaBtn.href = "{{ route('admin.usaha.index') }}?cari=" + encodeURIComponent(d.namaproyek);
            bukaUsahaBtn.classList.remove('hidden');
            bukaUsahaBtn.classList.add('inline-flex');
        } else {
            bukaUsahaBtn.classList.add('hidden');
            bukaUsahaBtn.classList.remove('inline-flex');
        }

        document.getElementById('modal-detail-laporan').classList.remove('hidden');
    }

    function closeModalDetailLaporan() {
        document.getElementById('modal-detail-laporan').classList.add('hidden');
        const waBtn = document.getElementById('detail-lap-wa-btn');
        if (waBtn) {
            waBtn.classList.add('hidden');
            waBtn.classList.remove('inline-flex');
        }
        const emailBtn = document.getElementById('detail-lap-email-btn');
        if (emailBtn) {
            emailBtn.classList.add('hidden');
            emailBtn.classList.remove('inline-flex');
        }
        const bukaUsahaBtn = document.getElementById('detail-lap-buka-usaha-btn');
        if (bukaUsahaBtn) {
            bukaUsahaBtn.classList.add('hidden');
            bukaUsahaBtn.classList.remove('inline-flex');
        }
    }

    // Modal Setujui Laporan
    function openModalSetujui(btn) {
        const id = btn.dataset.id;
        const pelapor = btn.dataset.pelapor;
        const usaha = btn.dataset.usaha;
        const tipe = btn.dataset.tipe;

        document.getElementById('setujui-pelapor').textContent = pelapor;
        document.getElementById('setujui-usaha').textContent = usaha;
        document.getElementById('form-setujui-laporan').action = `/admin/notifikasi/${id}/setujui`;
        const catatanSetujuEl = document.getElementById('catatan_admin_setuju');
        if (catatanSetujuEl) catatanSetujuEl.value = '';

        const boxSync = document.getElementById('box-sync-status');
        const descSync = document.getElementById('sync-desc-text');
        const checkSync = document.getElementById('update_status_usaha');

        if (tipe === 'tutup_permanen') {
            boxSync.classList.remove('hidden');
            descSync.textContent = 'Status operasional usaha di database akan otomatis diubah menjadi "Tutup Permanen".';
            checkSync.checked = true;
        } else if (tipe === 'tutup_sementara') {
            boxSync.classList.remove('hidden');
            descSync.textContent = 'Status operasional usaha di database akan otomatis diubah menjadi "Tutup Sementara".';
            checkSync.checked = true;
        } else {
            boxSync.classList.add('hidden');
            checkSync.checked = false;
        }

        document.getElementById('modal-setujui-laporan').classList.remove('hidden');
    }

    function closeModalSetujui() {
        document.getElementById('modal-setujui-laporan').classList.add('hidden');
    }

    // Modal Tolak Laporan
    function openModalTolak(btn) {
        const id = btn.dataset.id;
        const pelapor = btn.dataset.pelapor;
        const usaha = btn.dataset.usaha;

        document.getElementById('tolak-pelapor').textContent = pelapor;
        document.getElementById('tolak-usaha').textContent = usaha;
        document.getElementById('form-tolak-laporan').action = `/admin/notifikasi/${id}/tolak`;
        document.getElementById('catatan_admin_tolak').value = '';

        document.getElementById('modal-tolak-laporan').classList.remove('hidden');
    }

    function closeModalTolak() {
        document.getElementById('modal-tolak-laporan').classList.add('hidden');
    }

    // Modal Hapus Laporan
    function openModalHapusLaporan(btn) {
        const id = btn.dataset.id;
        const pelapor = btn.dataset.pelapor;

        document.getElementById('hapus-lap-pelapor').textContent = pelapor;
        document.getElementById('form-hapus-laporan').action = `/admin/notifikasi/${id}`;

        document.getElementById('modal-hapus-laporan').classList.remove('hidden');
    }

    function closeModalHapusLaporan() {
        document.getElementById('modal-hapus-laporan').classList.add('hidden');
    }

    // ESC key listener untuk menutup modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModalDetailLaporan();
            closeModalSetujui();
            closeModalTolak();
            closeModalHapusLaporan();
        }
    });

    // Inisialisasi live search & auto-filter dropdown tanpa reload halaman
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('filter-laporan-form');
        if (typeof window.initLiveTableFilter === 'function' && form) {
            window.initLiveTableFilter({
                formId: 'filter-laporan-form',
                containerId: 'laporan-table-container',
                inputId: 'cari',
                dropdownIds: ['status', 'tipe'],
                resetId: 'btn-reset-filter',
                baseUrl: form.dataset.baseUrl
            });
        }
    });
</script>
@endsection

