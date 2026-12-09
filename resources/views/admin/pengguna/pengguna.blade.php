@extends('layouts.admin')

@section('title', 'Kelola Akun Pengguna - WebGIS Pariwisata Palembang')
@section('topbar-title', 'Kelola Akun Pengguna')

@section('content')
<div class="space-y-6">

    <!-- ========================================================================= -->
    <!-- 1. HEADER HALAMAN: JUDUL & TOMBOL TAMBAH PENGGUNA                         -->
    <!-- ========================================================================= -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Manajemen Akun Pengguna</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola kredensial akun staf administrator dan eksekutif pimpinan Dinas Pariwisata Kota Palembang</p>
        </div>

        <div>
            <button type="button" 
                    onclick="openModalTambahPengguna()"
                    class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-ampera-900 hover:bg-ampera-950 shadow-xs hover:shadow transition duration-150 cursor-pointer">
                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span>Tambah Pengguna Baru</span>
            </button>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. NOTIFIKASI FLASH ALERT                                                 -->
    <!-- ========================================================================= -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between shadow-xs">
            <div class="flex items-center space-x-2.5">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 cursor-pointer text-sm font-bold">&times;</button>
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
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 cursor-pointer text-sm font-bold">&times;</button>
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

    <!-- ========================================================================= -->
    <!-- 3. KARTU METRIK STATISTIK PENGGUNA                                        -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        
        <!-- Total Akun Terdaftar -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Akun Terdaftar</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ number_format($totalPengguna, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Akun internal Dinas Pariwisata</p>
            </div>
            <div class="p-3 rounded-xl bg-slate-100 text-slate-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>

        <!-- Akun Administrator -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Administrator Teknis</p>
                <h3 class="text-2xl font-black text-ampera-900 mt-1">{{ number_format($totalAdmin, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Operator data &amp; verifikator</p>
            </div>
            <div class="p-3 rounded-xl bg-ampera-50 text-ampera-900 border border-ampera-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>

        <!-- Akun Pimpinan Dinas -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pimpinan Dinas</p>
                <h3 class="text-2xl font-black text-amber-700 mt-1">{{ number_format($totalPimpinan, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Eksekutif penentu kebijakan</p>
            </div>
            <div class="p-3 rounded-xl bg-amber-50 text-amber-800 border border-amber-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 4. BILAH FILTER & PENCARIAN AKUN                                          -->
    <!-- ========================================================================= -->
    <!-- ========================================================================= -->
    <!-- 4. BAR PENCARIAN & FILTER PENGGUNA (Otomatis Live Tanpa Tombol Submit)    -->
    <!-- ========================================================================= -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <form id="filter-pengguna-form" data-base-url="{{ route('admin.pengguna.index') }}" action="{{ route('admin.pengguna.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            
            <!-- Pencarian Teks Bebas -->
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       id="cari-pengguna"
                       name="cari" 
                       value="{{ request('cari') }}" 
                       placeholder="Cari berdasarkan nama lengkap atau username..." 
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition">
            </div>

            <!-- Filter Peran (Role) -->
            <div class="w-full sm:w-48">
                <select id="filter-role-pengguna"
                        name="role" 
                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white focus:outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 transition cursor-pointer">
                    <option value="">Semua Peran</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="pimpinan" {{ request('role') === 'pimpinan' ? 'selected' : '' }}>Pimpinan Dinas</option>
                </select>
            </div>

            <!-- Tombol Reset Filter -->
            <div class="flex items-center space-x-2 shrink-0">
                <a href="{{ route('admin.pengguna.index') }}" 
                   id="btn-reset-pengguna"
                   class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 transition cursor-pointer"
                   title="Reset Filter Pencarian">
                    Reset
                </a>
            </div>

        </form>
    </div>

    <!-- ========================================================================= -->
    <!-- 5. TABEL DAFTAR AKUN PENGGUNA TERSTRUKTUR                                 -->
    <!-- ========================================================================= -->
    <div id="pengguna-table-container" class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
        
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
            <div class="flex items-center space-x-2">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-800">Daftar Akun Pengguna</h2>
                <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                <span class="text-xs text-slate-500">
                    Menampilkan <strong>{{ $daftarPengguna->firstItem() ?? 0 }}</strong> - <strong>{{ $daftarPengguna->lastItem() ?? 0 }}</strong> dari <strong>{{ $daftarPengguna->total() }}</strong> pengguna
                </span>
            </div>
            <div class="text-[11px] text-slate-400 font-mono">
                Halaman {{ $daftarPengguna->currentPage() }} dari {{ $daftarPengguna->lastPage() }}
            </div>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-100/70 border-b border-slate-200 text-slate-700 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-3 w-12 text-center">No</th>
                        <th class="py-3 px-4" style="min-width: 220px;">Nama Lengkap Pengguna</th>
                        <th class="py-3 px-4" style="min-width: 160px;">Username</th>
                        <th class="py-3 px-3 text-center" style="min-width: 150px;">Peran (Hak Akses)</th>
                        <th class="py-3 px-4" style="min-width: 180px;">Waktu Terdaftar</th>
                        <th class="py-3 px-3 text-center" style="min-width: 130px;">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($daftarPengguna as $user)
                        @php
                            $isSelf = auth()->user()?->id_user === $user->id_user;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition duration-100 {{ $isSelf ? 'bg-amber-50/20' : '' }}">
                            
                            <!-- Nomor Urut -->
                            <td class="py-3.5 px-3 text-center font-mono text-slate-400">
                                {{ ($daftarPengguna->currentPage() - 1) * $daftarPengguna->perPage() + $loop->iteration }}
                            </td>

                            <!-- Nama Lengkap & Jabatan/NIP Pengguna -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 text-xs flex items-center space-x-1.5 flex-wrap gap-y-1">
                                    <span>{{ $user->nama_lengkap }}</span>
                                    @if($isSelf)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200" title="Akun ini sedang Anda gunakan untuk login saat ini">
                                            Akun Anda
                                        </span>
                                    @endif
                                </div>
                                @if($user->jabatan || $user->nip)
                                    <div class="text-[11px] text-slate-500 mt-0.5 flex items-center space-x-1.5 flex-wrap">
                                        @if($user->jabatan)
                                            <span class="text-slate-700 font-medium">{{ $user->jabatan }}</span>
                                        @endif
                                        @if($user->jabatan && $user->nip)
                                            <span class="text-slate-300">•</span>
                                        @endif
                                        @if($user->nip)
                                            <span class="font-mono text-slate-500">NIP. {{ $user->nip }}</span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <!-- Username -->
                            <td class="py-3.5 px-4 font-mono font-semibold text-slate-800 text-xs">
                                {{ $user->username }}
                            </td>

                            <!-- Peran (Role) -->
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                @if($user->isAdmin())
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-ampera-50 text-ampera-900 border border-ampera-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-ampera-800"></span>
                                        <span>Administrator</span>
                                    </span>
                                @elseif($user->isPimpinan())
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold bg-amber-50 text-amber-900 border border-amber-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                        <span>Pimpinan Dinas</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Waktu Terdaftar -->
                            <td class="py-3.5 px-4 text-slate-600 text-[11px]">
                                <div class="font-medium text-slate-800">
                                    {{ $user->created_at ? $user->created_at->format('d M Y, H:i') : '-' }} WIB
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    {{ $user->created_at ? $user->created_at->diffForHumans() : '' }}
                                </div>
                            </td>

                            <!-- Tindakan Cepat -->
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center space-x-1.5">
                                    
                                    <!-- Tombol Edit Akun -->
                                    <button type="button" 
                                            onclick="openModalEditPengguna(this)"
                                            data-id="{{ $user->id_user }}"
                                            data-nama="{{ $user->nama_lengkap }}"
                                            data-nip="{{ $user->nip }}"
                                            data-jabatan="{{ $user->jabatan }}"
                                            data-username="{{ $user->username }}"
                                            data-role="{{ $user->role }}"
                                            class="inline-flex items-center space-x-1 px-2.5 py-1.5 rounded-lg text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition cursor-pointer"
                                            title="Ubah Data Pengguna & Kata Sandi">
                                        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Ubah</span>
                                    </button>

                                    <!-- Tombol Hapus Akun (Dengan Proteksi) -->
                                    @if($isSelf)
                                        <button type="button" 
                                                disabled 
                                                class="p-1.5 rounded-lg text-slate-300 bg-slate-50 border border-slate-200 cursor-not-allowed opacity-60"
                                                title="Anda tidak dapat menghapus akun Anda sendiri">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    @else
                                        <button type="button" 
                                                onclick="openModalHapusPengguna(this)"
                                                data-id="{{ $user->id_user }}"
                                                data-nama="{{ $user->nama_lengkap }}"
                                                data-username="{{ $user->username }}"
                                                class="p-1.5 rounded-lg text-slate-500 bg-slate-100 hover:bg-rose-100 hover:text-rose-700 border border-slate-200 transition cursor-pointer"
                                                title="Hapus Akun Pengguna">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <p class="text-xs font-semibold">Tidak ditemukan akun pengguna yang sesuai dengan filter.</p>
                                    @if(request()->hasAny(['cari', 'role']))
                                        <a href="{{ route('admin.pengguna.index') }}" data-live-reset="true" class="text-[11px] font-bold text-ampera-800 hover:underline">
                                            Reset Pencarian
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginasi -->
        @if($daftarPengguna->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                {{ $daftarPengguna->links() }}
            </div>
        @endif

    </div>

</div>

<!-- ========================================================================= -->
<!-- 6. MODAL TAMBAH PENGGUNA BARU                                             -->
<!-- ========================================================================= -->
<div id="modal-tambah-pengguna" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalTambahPengguna()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-ampera-50 text-ampera-900 border border-ampera-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Tambah Akun Pengguna Baru</h3>
                        <p class="text-[11px] text-slate-500">Buat akun staf administrator atau pimpinan dinas</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalTambahPengguna()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Form Tambah -->
            <form action="{{ route('admin.pengguna.store') }}" method="POST" class="p-6 space-y-4 text-xs">
                @csrf

                <div>
                    <label for="tambah-nama" class="block font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" 
                           id="tambah-nama" 
                           name="nama_lengkap" 
                           required 
                           placeholder="Contoh: M. Dava Prayoga, S.Tr.Kom" 
                           class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="tambah-jabatan" class="block font-bold text-slate-700 mb-1">Jabatan / Posisi <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="text" 
                               id="tambah-jabatan" 
                               name="jabatan" 
                               placeholder="Contoh: Kepala Dinas Pariwisata" 
                               class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>
                    <div>
                        <label for="tambah-nip" class="block font-bold text-slate-700 mb-1">NIP Pejabat / Staf <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="text" 
                               id="tambah-nip" 
                               name="nip" 
                               placeholder="Contoh: 19750812 199803 1 002" 
                               class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-mono">
                    </div>
                </div>

                <div>
                    <label for="tambah-username" class="block font-bold text-slate-700 mb-1">Username Login <span class="text-rose-500">*</span></label>
                    <input type="text" 
                           id="tambah-username" 
                           name="username" 
                           required 
                           placeholder="Contoh: dava_dispar" 
                           class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-mono">
                    <p class="text-[10px] text-slate-400 mt-1">Username otomatis berhuruf kecil tanpa spasi.</p>
                </div>

                <div>
                    <label for="tambah-role" class="block font-bold text-slate-700 mb-1">Peran Hak Akses (*Role*) <span class="text-rose-500">*</span></label>
                    <select id="tambah-role" 
                            name="role" 
                            required 
                            class="w-full text-xs rounded-xl border border-slate-300 p-2.5 bg-white outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 cursor-pointer">
                        <option value="admin">Administrator (Operator Teknis Data Pariwisata)</option>
                        <option value="pimpinan">Pimpinan Dinas (Eksekutif Pemantauan &amp; Kebijakan)</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="tambah-password" class="block font-bold text-slate-700 mb-1">Kata Sandi <span class="text-rose-500">*</span></label>
                        <input type="password" 
                               id="tambah-password" 
                               name="password" 
                               required 
                               minlength="6"
                               placeholder="Minimal 6 karakter" 
                               class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>
                    <div>
                        <label for="tambah-password-confirm" class="block font-bold text-slate-700 mb-1">Ulangi Kata Sandi <span class="text-rose-500">*</span></label>
                        <input type="password" 
                               id="tambah-password-confirm" 
                               name="password_confirmation" 
                               required 
                               minlength="6"
                               placeholder="Ketik ulang kata sandi" 
                               class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>
                </div>

                <!-- Footer Tombol -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" onclick="closeModalTambahPengguna()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                    <button type="submit" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-ampera-900 hover:bg-ampera-950 text-white shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Pengguna</span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 7. MODAL UBAH / EDIT DATA PENGGUNA                                        -->
<!-- ========================================================================= -->
<div id="modal-edit-pengguna" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalEditPengguna()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            
            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center space-x-2.5">
                    <div class="p-2 rounded-xl bg-slate-100 text-slate-800 border border-slate-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Ubah Data Pengguna</h3>
                        <p class="text-[11px] text-slate-500">Perbarui identitas, hak akses, atau atur ulang kata sandi</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalEditPengguna()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Form Edit -->
            <form id="form-edit-pengguna" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit-nama" class="block font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" 
                           id="edit-nama" 
                           name="nama_lengkap" 
                           required 
                           class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-jabatan" class="block font-bold text-slate-700 mb-1">Jabatan / Posisi <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="text" 
                               id="edit-jabatan" 
                               name="jabatan" 
                               placeholder="Contoh: Kepala Dinas Pariwisata" 
                               class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    </div>
                    <div>
                        <label for="edit-nip" class="block font-bold text-slate-700 mb-1">NIP Pejabat / Staf <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <input type="text" 
                               id="edit-nip" 
                               name="nip" 
                               placeholder="Contoh: 19750812 199803 1 002" 
                               class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-mono">
                    </div>
                </div>

                <div>
                    <label for="edit-username" class="block font-bold text-slate-700 mb-1">Username Login <span class="text-rose-500">*</span></label>
                    <input type="text" 
                           id="edit-username" 
                           name="username" 
                           required 
                           class="w-full text-xs rounded-xl border border-slate-300 p-2.5 outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 font-mono">
                </div>

                <div>
                    <label for="edit-role" class="block font-bold text-slate-700 mb-1">Peran Hak Akses (*Role*) <span class="text-rose-500">*</span></label>
                    <select id="edit-role" 
                            name="role" 
                            required 
                            class="w-full text-xs rounded-xl border border-slate-300 p-2.5 bg-white outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800 cursor-pointer">
                        <option value="admin">Administrator (Operator Teknis Data Pariwisata)</option>
                        <option value="pimpinan">Pimpinan Dinas (Eksekutif Pemantauan &amp; Kebijakan)</option>
                    </select>
                </div>

                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
                    <label for="edit-password" class="block font-bold text-slate-800">Ganti Kata Sandi (Opsional):</label>
                    <input type="password" 
                           id="edit-password" 
                           name="password" 
                           minlength="6"
                           placeholder="Ketik kata sandi baru (kosongkan jika tidak diubah)" 
                           class="w-full text-xs rounded-xl border border-slate-300 p-2.5 bg-white outline-none focus:border-ampera-800 focus:ring-1 focus:ring-ampera-800">
                    <p class="text-[10.5px] text-slate-500">Biarkan kosong jika tetap menggunakan kata sandi yang lama.</p>
                </div>

                <!-- Footer Tombol -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" onclick="closeModalEditPengguna()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                    <button type="submit" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-ampera-900 hover:bg-ampera-950 text-white shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 8. MODAL KONFIRMASI HAPUS PENGGUNA                                        -->
<!-- ========================================================================= -->
<div id="modal-hapus-pengguna" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeModalHapusPengguna()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-sm rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden text-center p-6 space-y-4">
            
            <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 mx-auto flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-900">Hapus Akun Pengguna?</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Akun atas nama <strong id="hapus-pengguna-nama" class="text-slate-800"></strong> (<span id="hapus-pengguna-username" class="font-mono text-slate-600"></span>) akan dihapus secara permanen dari sistem.
                </p>
            </div>

            <form id="form-hapus-pengguna" method="POST" class="pt-2 flex items-center justify-center space-x-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModalHapusPengguna()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white shadow-xs transition cursor-pointer">Ya, Hapus Akun</button>
            </form>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Modal Tambah Pengguna
    function openModalTambahPengguna() {
        document.getElementById('tambah-nama').value = '';
        document.getElementById('tambah-jabatan').value = '';
        document.getElementById('tambah-nip').value = '';
        document.getElementById('tambah-username').value = '';
        document.getElementById('tambah-role').value = 'admin';
        document.getElementById('tambah-password').value = '';
        document.getElementById('tambah-password-confirm').value = '';
        document.getElementById('modal-tambah-pengguna').classList.remove('hidden');
    }

    function closeModalTambahPengguna() {
        document.getElementById('modal-tambah-pengguna').classList.add('hidden');
    }

    // Modal Edit Pengguna
    function openModalEditPengguna(btn) {
        const id = btn.dataset.id;
        const nama = btn.dataset.nama;
        const nip = btn.dataset.nip;
        const jabatan = btn.dataset.jabatan;
        const username = btn.dataset.username;
        const role = btn.dataset.role;

        document.getElementById('edit-nama').value = nama || '';
        document.getElementById('edit-jabatan').value = jabatan || '';
        document.getElementById('edit-nip').value = nip || '';
        document.getElementById('edit-username').value = username || '';
        document.getElementById('edit-role').value = role || 'admin';
        document.getElementById('edit-password').value = '';

        document.getElementById('form-edit-pengguna').action = `/admin/pengguna/${id}`;
        document.getElementById('modal-edit-pengguna').classList.remove('hidden');
    }

    function closeModalEditPengguna() {
        document.getElementById('modal-edit-pengguna').classList.add('hidden');
    }

    // Modal Hapus Pengguna
    function openModalHapusPengguna(btn) {
        const id = btn.dataset.id;
        const nama = btn.dataset.nama;
        const username = btn.dataset.username;

        document.getElementById('hapus-pengguna-nama').textContent = nama || '-';
        document.getElementById('hapus-pengguna-username').textContent = username || '-';
        document.getElementById('form-hapus-pengguna').action = `/admin/pengguna/${id}`;

        document.getElementById('modal-hapus-pengguna').classList.remove('hidden');
    }

    function closeModalHapusPengguna() {
        document.getElementById('modal-hapus-pengguna').classList.add('hidden');
    }

    // Tutup modal jika tombol Escape ditekan
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeModalTambahPengguna();
            closeModalEditPengguna();
            closeModalHapusPengguna();
        }
    });

    // Inisialisasi live search & auto-filter role tanpa reload halaman
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('filter-pengguna-form');
        if (typeof window.initLiveTableFilter === 'function' && form) {
            window.initLiveTableFilter({
                formId: 'filter-pengguna-form',
                containerId: 'pengguna-table-container',
                inputId: 'cari-pengguna',
                dropdownIds: ['filter-role-pengguna'],
                resetId: 'btn-reset-pengguna',
                baseUrl: form.dataset.baseUrl
            });
        }
    });
</script>
@endsection
