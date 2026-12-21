@extends('layouts.admin')

@section('title', 'Data Master - WebGIS Pariwisata Palembang')
@section('topbar-title', 'Data Master')

@section('content')
<div id="master-page-root" data-base-url="{{ url('/admin/master') }}" class="space-y-6">

    <!-- Header halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Data Master</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola daftar kategori KBLI dan wilayah kecamatan yang digunakan di seluruh sistem</p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button"
                    id="btn-tambah-kbli"
                    onclick="openModalTambahKbli()"
                    class="{{ $activeTab === 'kbli' ? 'inline-flex' : 'hidden' }} items-center space-x-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-ampera-900 hover:bg-ampera-950 shadow-xs transition duration-150 cursor-pointer">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah KBLI</span>
            </button>
            <button type="button"
                    id="btn-tambah-kecamatan"
                    onclick="openModalTambahKecamatan()"
                    class="{{ $activeTab === 'kecamatan' ? 'inline-flex' : 'hidden' }} items-center space-x-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-ampera-900 hover:bg-ampera-950 shadow-xs transition duration-150 cursor-pointer">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Kecamatan</span>
            </button>
        </div>
    </div>

    <!-- Notifikasi flash alert -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between shadow-xs">
            <div class="flex items-center space-x-2.5">
                <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 cursor-pointer text-sm font-bold">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between shadow-xs">
            <div class="flex items-center space-x-2.5">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 cursor-pointer text-sm font-bold">&times;</button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1 shadow-xs">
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

    <!-- Switcher tab 1 halaman: Kategori KBLI & Kecamatan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-4 pt-3 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between flex-wrap gap-2">
            <div class="flex items-center space-x-1" role="tablist">
                <button type="button"
                        id="tab-btn-kbli"
                        role="tab"
                        aria-selected="{{ $activeTab === 'kbli' ? 'true' : 'false' }}"
                        onclick="pilihTabMaster('kbli')"
                        class="px-4 py-2.5 text-xs font-bold border-b-2 transition cursor-pointer {{ $activeTab === 'kbli' ? 'border-ampera-800 text-ampera-900 bg-white rounded-t-lg' : 'border-transparent text-slate-600 hover:text-slate-900' }}">
                    Kategori KBLI
                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-mono bg-slate-100 text-slate-700">{{ $daftarKbli->count() }}</span>
                </button>
                <button type="button"
                        id="tab-btn-kecamatan"
                        role="tab"
                        aria-selected="{{ $activeTab === 'kecamatan' ? 'true' : 'false' }}"
                        onclick="pilihTabMaster('kecamatan')"
                        class="px-4 py-2.5 text-xs font-bold border-b-2 transition cursor-pointer {{ $activeTab === 'kecamatan' ? 'border-ampera-800 text-ampera-900 bg-white rounded-t-lg' : 'border-transparent text-slate-600 hover:text-slate-900' }}">
                    Kecamatan
                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-mono bg-slate-100 text-slate-700">{{ $daftarKecamatan->count() }}</span>
                </button>
            </div>
            <p class="text-[11px] text-slate-500 pb-2">
                Data yang masih digunakan usaha tidak dapat dihapus
            </p>
        </div>

        <!-- Panel tab 1: Kategori KBLI -->
        <div id="panel-tab-kbli" class="{{ $activeTab === 'kbli' ? '' : 'hidden' }}">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-[10px] tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-bold w-12">No</th>
                            <th class="px-4 py-3 font-bold w-28">Kode KBLI</th>
                            <th class="px-4 py-3 font-bold">Nama Kategori</th>
                            <th class="px-4 py-3 font-bold text-right w-32">Jumlah Usaha</th>
                            <th class="px-4 py-3 font-bold text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($daftarKbli as $index => $kbli)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 text-slate-500 font-mono">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-md bg-ampera-50 text-ampera-900 border border-ampera-200 font-mono font-bold text-[11px]">
                                        {{ $kbli->kode_kbli }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $kbli->judul_kbli }}</td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-slate-700">
                                    {{ number_format($kbli->usaha_pariwisata_count, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center space-x-1.5">
                                        <button type="button"
                                                onclick="openModalEditKbli(this)"
                                                data-id="{{ $kbli->id_kbli }}"
                                                data-kode="{{ $kbli->kode_kbli }}"
                                                data-judul="{{ $kbli->judul_kbli }}"
                                                class="p-1.5 rounded-lg bg-slate-100 hover:bg-amber-100 hover:text-amber-800 text-slate-600 border border-slate-200 transition cursor-pointer"
                                                title="Edit Kategori KBLI">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button type="button"
                                                onclick="openModalHapusMaster('kbli', this)"
                                                data-id="{{ $kbli->id_kbli }}"
                                                data-label="{{ $kbli->kode_kbli }} - {{ $kbli->judul_kbli }}"
                                                data-count="{{ $kbli->usaha_pariwisata_count }}"
                                                class="p-1.5 rounded-lg bg-slate-100 hover:bg-rose-100 hover:text-rose-700 text-slate-600 border border-slate-200 transition cursor-pointer"
                                                title="Hapus Kategori KBLI">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data kategori KBLI.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Panel tab 2: Kecamatan -->
        <div id="panel-tab-kecamatan" class="{{ $activeTab === 'kecamatan' ? '' : 'hidden' }}">
            <div class="px-4 py-2 bg-slate-50/50 border-b border-slate-100 text-[11px] text-slate-500">
                Pemekaran kecamatan baru perlu dibantu pengelola sistem agar garis batas wilayahnya tampil di peta.
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-[10px] tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-bold w-12">No</th>
                            <th class="px-4 py-3 font-bold">Nama Kecamatan</th>
                            <th class="px-4 py-3 font-bold text-right w-32">Jumlah Usaha</th>
                            <th class="px-4 py-3 font-bold text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($daftarKecamatan as $index => $kec)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 text-slate-500 font-mono">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $kec->nama_kecamatan }}</td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-slate-700">
                                    {{ number_format($kec->usaha_pariwisata_count, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center space-x-1.5">
                                        <button type="button"
                                                onclick="openModalEditKecamatan(this)"
                                                data-id="{{ $kec->id_kecamatan }}"
                                                data-nama="{{ $kec->nama_kecamatan }}"
                                                class="p-1.5 rounded-lg bg-slate-100 hover:bg-amber-100 hover:text-amber-800 text-slate-600 border border-slate-200 transition cursor-pointer"
                                                title="Edit Kecamatan">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button type="button"
                                                onclick="openModalHapusMaster('kecamatan', this)"
                                                data-id="{{ $kec->id_kecamatan }}"
                                                data-label="{{ $kec->nama_kecamatan }}"
                                                data-count="{{ $kec->usaha_pariwisata_count }}"
                                                class="p-1.5 rounded-lg bg-slate-100 hover:bg-rose-100 hover:text-rose-700 text-slate-600 border border-slate-200 transition cursor-pointer"
                                                title="Hapus Kecamatan">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada data kecamatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Modal Tambah KBLI -->
<div id="modal-tambah-kbli" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" onclick="closeModalMaster('modal-tambah-kbli')"></div>
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Tambah Kategori KBLI</h3>
                <button type="button" onclick="closeModalMaster('modal-tambah-kbli')" class="p-1 rounded-lg text-slate-500 hover:bg-slate-100 cursor-pointer">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.master.kbli.store') }}" class="p-5 space-y-4 text-xs">
                @csrf
                <div>
                    <label for="tambah-kode-kbli" class="block font-bold text-slate-700 mb-1">Kode KBLI <span class="text-rose-600">*</span></label>
                    <input type="text" id="tambah-kode-kbli" name="kode_kbli" required maxlength="10"
                           placeholder="5 digit kode KBLI sesuai OSS"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 font-mono focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 outline-none">
                </div>
                <div>
                    <label for="tambah-judul-kbli" class="block font-bold text-slate-700 mb-1">Nama Kategori KBLI <span class="text-rose-600">*</span></label>
                    <input type="text" id="tambah-judul-kbli" name="judul_kbli" required maxlength="150"
                           placeholder="Nama bidang usaha pariwisata"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 outline-none">
                </div>
                <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-100">
                    <button type="button" onclick="closeModalMaster('modal-tambah-kbli')" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Batal</button>
                    <button type="submit" id="btn-submit-tambah-kbli" disabled class="px-4 py-2 rounded-lg bg-ampera-800 hover:bg-ampera-900 text-white font-bold opacity-50 cursor-not-allowed transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit KBLI -->
<div id="modal-edit-kbli" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" onclick="closeModalMaster('modal-edit-kbli')"></div>
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Edit Kategori KBLI</h3>
                <button type="button" onclick="closeModalMaster('modal-edit-kbli')" class="p-1 rounded-lg text-slate-500 hover:bg-slate-100 cursor-pointer">&times;</button>
            </div>
            <form id="form-edit-kbli" method="POST" action="" class="p-5 space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit-kode-kbli" class="block font-bold text-slate-700 mb-1">Kode KBLI <span class="text-rose-600">*</span></label>
                    <input type="text" id="edit-kode-kbli" name="kode_kbli" required maxlength="10"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 font-mono focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 outline-none">
                </div>
                <div>
                    <label for="edit-judul-kbli" class="block font-bold text-slate-700 mb-1">Nama Kategori KBLI <span class="text-rose-600">*</span></label>
                    <input type="text" id="edit-judul-kbli" name="judul_kbli" required maxlength="150"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 outline-none">
                </div>
                <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-100">
                    <button type="button" onclick="closeModalMaster('modal-edit-kbli')" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Batal</button>
                    <button type="submit" id="btn-submit-edit-kbli" class="px-4 py-2 rounded-lg bg-ampera-800 hover:bg-ampera-900 text-white font-bold transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Kecamatan -->
<div id="modal-tambah-kecamatan" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" onclick="closeModalMaster('modal-tambah-kecamatan')"></div>
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Tambah Kecamatan</h3>
                <button type="button" onclick="closeModalMaster('modal-tambah-kecamatan')" class="p-1 rounded-lg text-slate-500 hover:bg-slate-100 cursor-pointer">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.master.kecamatan.store') }}" class="p-5 space-y-4 text-xs">
                @csrf
                <div>
                    <label for="tambah-nama-kecamatan" class="block font-bold text-slate-700 mb-1">Nama Kecamatan <span class="text-rose-600">*</span></label>
                    <input type="text" id="tambah-nama-kecamatan" name="nama_kecamatan" required maxlength="100"
                           placeholder="Nama resmi kecamatan di Kota Palembang"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 outline-none">
                </div>
                <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-100">
                    <button type="button" onclick="closeModalMaster('modal-tambah-kecamatan')" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Batal</button>
                    <button type="submit" id="btn-submit-tambah-kecamatan" disabled class="px-4 py-2 rounded-lg bg-ampera-800 hover:bg-ampera-900 text-white font-bold opacity-50 cursor-not-allowed transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Kecamatan -->
<div id="modal-edit-kecamatan" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" onclick="closeModalMaster('modal-edit-kecamatan')"></div>
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Edit Kecamatan</h3>
                <button type="button" onclick="closeModalMaster('modal-edit-kecamatan')" class="p-1 rounded-lg text-slate-500 hover:bg-slate-100 cursor-pointer">&times;</button>
            </div>
            <form id="form-edit-kecamatan" method="POST" action="" class="p-5 space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit-nama-kecamatan" class="block font-bold text-slate-700 mb-1">Nama Kecamatan <span class="text-rose-600">*</span></label>
                    <input type="text" id="edit-nama-kecamatan" name="nama_kecamatan" required maxlength="100"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 outline-none">
                </div>
                <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-100">
                    <button type="button" onclick="closeModalMaster('modal-edit-kecamatan')" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Batal</button>
                    <button type="submit" id="btn-submit-edit-kecamatan" class="px-4 py-2 rounded-lg bg-ampera-800 hover:bg-ampera-900 text-white font-bold transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Data Master -->
<div id="modal-hapus-master" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" onclick="closeModalMaster('modal-hapus-master')"></div>
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-sm rounded-xl bg-white shadow-xl border border-slate-200 overflow-hidden p-6 text-center">
            <h3 class="text-base font-bold text-slate-900 mb-2">Konfirmasi Hapus Data</h3>
            <p id="hapus-master-pesan" class="text-xs text-slate-600 mb-6 leading-relaxed"></p>
            <div class="flex items-center justify-center space-x-3">
                <button type="button" onclick="closeModalMaster('modal-hapus-master')" class="w-1/2 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">Batal</button>
                <form id="form-hapus-master" method="POST" action="" class="w-1/2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="btn-submit-hapus-master" class="w-full px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 transition cursor-pointer">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const MASTER_BASE_URL = document.getElementById('master-page-root')?.dataset.baseUrl || '/admin/master';

    function pilihTabMaster(tab) {
        const isKec = tab === 'kecamatan';
        const btnKbli = document.getElementById('tab-btn-kbli');
        const btnKec = document.getElementById('tab-btn-kecamatan');
        const panelKbli = document.getElementById('panel-tab-kbli');
        const panelKec = document.getElementById('panel-tab-kecamatan');
        const addKbli = document.getElementById('btn-tambah-kbli');
        const addKec = document.getElementById('btn-tambah-kecamatan');

        const activeCls = ['border-ampera-800', 'text-ampera-900', 'bg-white', 'rounded-t-lg'];
        const idleCls = ['border-transparent', 'text-slate-600', 'hover:text-slate-900'];

        if (isKec) {
            panelKbli.classList.add('hidden');
            panelKec.classList.remove('hidden');
            addKbli.classList.add('hidden');
            addKbli.classList.remove('inline-flex');
            addKec.classList.remove('hidden');
            addKec.classList.add('inline-flex');
            btnKec.classList.remove(...idleCls);
            btnKec.classList.add(...activeCls);
            btnKec.setAttribute('aria-selected', 'true');
            btnKbli.classList.remove(...activeCls);
            btnKbli.classList.add(...idleCls);
            btnKbli.setAttribute('aria-selected', 'false');
        } else {
            panelKec.classList.add('hidden');
            panelKbli.classList.remove('hidden');
            addKec.classList.add('hidden');
            addKec.classList.remove('inline-flex');
            addKbli.classList.remove('hidden');
            addKbli.classList.add('inline-flex');
            btnKbli.classList.remove(...idleCls);
            btnKbli.classList.add(...activeCls);
            btnKbli.setAttribute('aria-selected', 'true');
            btnKec.classList.remove(...activeCls);
            btnKec.classList.add(...idleCls);
            btnKec.setAttribute('aria-selected', 'false');
        }

        const url = new URL(window.location.href);
        url.searchParams.set('tab', isKec ? 'kecamatan' : 'kbli');
        window.history.replaceState({}, '', url.toString());
    }

    function openModalMaster(id) {
        const el = document.getElementById(id);
        if (el) el.classList.remove('hidden');
    }

    function closeModalMaster(id) {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    }

    function syncMasterSubmitState(inputIds, btnId) {
        const btn = document.getElementById(btnId);
        if (!btn) return;
        const lengkap = inputIds.every(id => (document.getElementById(id)?.value || '').trim().length > 0);
        btn.disabled = !lengkap;
        if (lengkap) {
            btn.classList.remove('opacity-50', 'cursor-not-allowed');
            btn.classList.add('cursor-pointer');
        } else {
            btn.classList.add('opacity-50', 'cursor-not-allowed');
            btn.classList.remove('cursor-pointer');
        }
    }

    function openModalTambahKbli() {
        syncMasterSubmitState(['tambah-kode-kbli', 'tambah-judul-kbli'], 'btn-submit-tambah-kbli');
        openModalMaster('modal-tambah-kbli');
        setTimeout(() => document.getElementById('tambah-kode-kbli')?.focus(), 50);
    }

    function openModalEditKbli(btn) {
        document.getElementById('form-edit-kbli').action = `${MASTER_BASE_URL}/kbli/${btn.dataset.id}`;
        document.getElementById('edit-kode-kbli').value = btn.dataset.kode || '';
        document.getElementById('edit-judul-kbli').value = btn.dataset.judul || '';
        syncMasterSubmitState(['edit-kode-kbli', 'edit-judul-kbli'], 'btn-submit-edit-kbli');
        openModalMaster('modal-edit-kbli');
    }

    function openModalTambahKecamatan() {
        syncMasterSubmitState(['tambah-nama-kecamatan'], 'btn-submit-tambah-kecamatan');
        openModalMaster('modal-tambah-kecamatan');
        setTimeout(() => document.getElementById('tambah-nama-kecamatan')?.focus(), 50);
    }

    function openModalEditKecamatan(btn) {
        document.getElementById('form-edit-kecamatan').action = `${MASTER_BASE_URL}/kecamatan/${btn.dataset.id}`;
        document.getElementById('edit-nama-kecamatan').value = btn.dataset.nama || '';
        syncMasterSubmitState(['edit-nama-kecamatan'], 'btn-submit-edit-kecamatan');
        openModalMaster('modal-edit-kecamatan');
    }

    // Aktifkan tombol Simpan hanya saat seluruh kolom wajib sudah terisi
    [
        [['tambah-kode-kbli', 'tambah-judul-kbli'], 'btn-submit-tambah-kbli'],
        [['edit-kode-kbli', 'edit-judul-kbli'], 'btn-submit-edit-kbli'],
        [['tambah-nama-kecamatan'], 'btn-submit-tambah-kecamatan'],
        [['edit-nama-kecamatan'], 'btn-submit-edit-kecamatan'],
    ].forEach(([ids, btnId]) => {
        ids.forEach(id => {
            document.getElementById(id)?.addEventListener('input', () => syncMasterSubmitState(ids, btnId));
        });
        syncMasterSubmitState(ids, btnId);
    });

    function openModalHapusMaster(tipe, btn) {
        const count = Number(btn.dataset.count || 0);
        const label = btn.dataset.label || '';
        const jenis = tipe === 'kecamatan' ? 'Kecamatan' : 'Kategori KBLI';
        const pesanEl = document.getElementById('hapus-master-pesan');
        const submitBtn = document.getElementById('btn-submit-hapus-master');
        const form = document.getElementById('form-hapus-master');

        form.action = `${MASTER_BASE_URL}/${tipe}/${btn.dataset.id}`;

        if (count > 0) {
            pesanEl.textContent = `${jenis} "${label}" masih digunakan oleh ${count} data usaha sehingga tidak dapat dihapus. Pindahkan atau hapus data usaha terkait terlebih dahulu.`;
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            pesanEl.textContent = `Apakah Anda yakin ingin menghapus ${jenis} "${label}" dari daftar master?`;
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        openModalMaster('modal-hapus-master');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            ['modal-tambah-kbli', 'modal-edit-kbli', 'modal-tambah-kecamatan', 'modal-edit-kecamatan', 'modal-hapus-master']
                .forEach(closeModalMaster);
        }
    });
</script>
@endsection
