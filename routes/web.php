<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminUsahaController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminPenggunaController;
use App\Http\Controllers\AdminMasterController;
use App\Http\Controllers\PimpinanDashboardController;
use App\Http\Controllers\PimpinanKlasterController;

// Halaman 1 Publik: Beranda & Statistik Pariwisata
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Halaman 2 Publik: Peta Sebaran Usaha
Route::get('/peta', [PetaController::class, 'sebaran'])->name('peta.sebaran');

// Halaman 3 Publik: Pusat Usaha Wisata (Simulasi Zonasi Spasial)
Route::get('/zonasi', [PetaController::class, 'zonasi'])->name('peta.zonasi');

// Alias kompatibilitas rute peta lama
Route::get('/peta-legacy', [PetaController::class, 'index'])->name('peta.index');

// Rute API: mengambil data 1.421 titik koordinat usaha berstatus verified dalam format JSON
Route::get('/api/titik-usaha', [PetaController::class, 'dataTitik'])->name('api.titik')->middleware('throttle:60,1');

// Rute API: menerima parameter eps dan minPts dari slider lalu menjalankan kalkulasi DBSCAN
Route::post('/api/simulasi-dbscan', [PetaController::class, 'simulasiKlaster'])->name('api.simulasi')->middleware('throttle:30,1');

// Rute API: pencarian cepat tempat usaha di halaman beranda
Route::get('/api/pencarian-beranda', [BerandaController::class, 'cariUsaha'])->name('api.beranda.cari')->middleware('throttle:60,1');

// Rute API Publik: Pelaporan Pemutakhiran Data Usaha oleh Masyarakat (VGI / Crowdsourced Ground-Truthing)
Route::post('/api/laporan-usaha', [PetaController::class, 'kirimLaporanUsaha'])->name('api.laporan.kirim')->middleware('throttle:10,1');

// Rute autentikasi administrator
Route::get('/login', [AuthController::class, 'tampilkanFormLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses')->middleware(['guest', 'throttle:10,1']);
Route::post('/logout', [AuthController::class, 'prosesLogout'])->name('logout')->middleware('auth');

// Rute panel administrator & pimpinan: hanya bisa diakses oleh akun internal yang sudah login
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Halaman 4: Dashboard Eksekutif & Statistik Mutu Data (Khusus Admin Operator)
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard')->middleware('role:admin');

    // Halaman 5: Menampilkan dan mengelola 2.809 data usaha pariwisata (Khusus Admin Operator)
    Route::get('/usaha', [AdminUsahaController::class, 'index'])->name('usaha.index')->middleware('role:admin');
    Route::get('/usaha/template-excel', [AdminUsahaController::class, 'unduhTemplate'])->name('usaha.template')->middleware('role:admin');
    Route::get('/usaha/template-csv', [AdminUsahaController::class, 'unduhTemplate'])->middleware('role:admin');
    Route::post('/usaha/import-excel', [AdminUsahaController::class, 'import'])->name('usaha.import')->middleware('role:admin');
    Route::post('/usaha/import-csv', [AdminUsahaController::class, 'import'])->middleware('role:admin');
    Route::post('/usaha', [AdminUsahaController::class, 'store'])->name('usaha.store')->middleware('role:admin');
    Route::put('/usaha/{id}', [AdminUsahaController::class, 'update'])->name('usaha.update')->middleware('role:admin');
    Route::post('/usaha/{id}/koordinat', [AdminUsahaController::class, 'updateKoordinat'])->name('usaha.update-koordinat')->middleware('role:admin');
    Route::delete('/usaha/{id}', [AdminUsahaController::class, 'destroy'])->name('usaha.destroy')->middleware('role:admin');

    // Halaman 6: Kanal Partisipasi Pemutakhiran Data & Notifikasi Verifikasi Warga (Khusus Admin Operator)
    Route::get('/notifikasi', [AdminLaporanController::class, 'index'])->name('notifikasi.index')->middleware('role:admin');
    Route::post('/notifikasi/{id}/setujui', [AdminLaporanController::class, 'setujui'])->name('notifikasi.setujui')->middleware('role:admin');
    Route::post('/notifikasi/{id}/tolak', [AdminLaporanController::class, 'tolak'])->name('notifikasi.tolak')->middleware('role:admin');
    Route::delete('/notifikasi/{id}', [AdminLaporanController::class, 'destroy'])->name('notifikasi.destroy')->middleware('role:admin');

    // Halaman 7: Kelola Akun Pimpinan & Staf Administrator (Khusus Admin)
    Route::get('/pengguna', [AdminPenggunaController::class, 'index'])->name('pengguna.index')->middleware('role:admin');
    Route::post('/pengguna', [AdminPenggunaController::class, 'store'])->name('pengguna.store')->middleware('role:admin');
    Route::put('/pengguna/{id}', [AdminPenggunaController::class, 'update'])->name('pengguna.update')->middleware('role:admin');
    Route::delete('/pengguna/{id}', [AdminPenggunaController::class, 'destroy'])->name('pengguna.destroy')->middleware('role:admin');

    // Data Master: Kelola Kategori KBLI & Kecamatan (Khusus Admin)
    Route::get('/master', [AdminMasterController::class, 'index'])->name('master.index')->middleware('role:admin');
    Route::post('/master/kbli', [AdminMasterController::class, 'storeKbli'])->name('master.kbli.store')->middleware('role:admin');
    Route::put('/master/kbli/{id}', [AdminMasterController::class, 'updateKbli'])->name('master.kbli.update')->middleware('role:admin');
    Route::delete('/master/kbli/{id}', [AdminMasterController::class, 'destroyKbli'])->name('master.kbli.destroy')->middleware('role:admin');
    Route::post('/master/kecamatan', [AdminMasterController::class, 'storeKecamatan'])->name('master.kecamatan.store')->middleware('role:admin');
    Route::put('/master/kecamatan/{id}', [AdminMasterController::class, 'updateKecamatan'])->name('master.kecamatan.update')->middleware('role:admin');
    Route::delete('/master/kecamatan/{id}', [AdminMasterController::class, 'destroyKecamatan'])->name('master.kecamatan.destroy')->middleware('role:admin');
    
    // Kunci parameter konfigurasi sentra resmi dinas ke database (Wewenang Eksklusif Pimpinan)
    Route::post('/kunci-konfigurasi', [PetaController::class, 'kunciKonfigurasi'])->name('kunci-konfigurasi')->middleware('role:pimpinan');
});

// Ruang kerja eksklusif pimpinan dinas (Role: pimpinan)
Route::middleware(['auth', 'role:pimpinan'])->prefix('pimpinan')->name('pimpinan.')->group(function () {
    Route::redirect('/', '/pimpinan/dashboard');

    // Dashboard Eksekutif & Pemantauan Strategis
    Route::get('/dashboard', [PimpinanDashboardController::class, 'index'])->name('dashboard');

    // Meja Kerja Penetapan Sentra & Rekomendasi Kebijakan (Klasterisasi Spasial DBSCAN)
    Route::get('/klaster', [PimpinanKlasterController::class, 'index'])->name('klaster.index');
    Route::post('/klaster/kunci', [PimpinanKlasterController::class, 'kunciKonfigurasi'])->name('klaster.kunci');
});


