<?php

namespace App\Http\Controllers;

use App\Models\UsahaPariwisata;
use App\Models\Kecamatan;
use App\Models\Kbli;
use App\Models\KonfigurasiKlaster;
use App\Models\LaporanUsaha;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Builder;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Eksekutif & Statistik Mutu Data.
     * Mengacu pada PRD Modul 1 (FR-01) & Matriks Hak Akses.
     */
    public function index(): View
    {
        // 1. Empat Metrik Kunci Sesuai PRD
        $totalSemua = UsahaPariwisata::count();
        $totalVerified = UsahaPariwisata::verified()->count();
        $totalUnverified = UsahaPariwisata::unverified()->count();

        $persenVerified = $totalSemua > 0 ? round(($totalVerified / $totalSemua) * 100, 1) : 0;
        $persenUnverified = $totalSemua > 0 ? round(($totalUnverified / $totalSemua) * 100, 1) : 0;

        $totalBuka = UsahaPariwisata::verified()->buka()->count();
        $totalTutupPermanen = UsahaPariwisata::verified()->tutupPermanen()->count();
        $totalTutupSementara = UsahaPariwisata::verified()->tutupSementara()->count();
        $persenBuka = $totalVerified > 0 ? round(($totalBuka / $totalVerified) * 100, 1) : 0;

        // 2. Grafik 1: Mutu Kesiapan Data Geospasial (Donut Chart)
        $chartKesiapan = [
            'labels' => ['Terverifikasi (Ada Titik)', 'Antrean (Belum Ada Titik)'],
            'data' => [$totalVerified, $totalUnverified],
        ];

        // 3. Grafik 2: Ketahanan Usaha per Sektor KBLI / Survival Rate (Grouped Bar Chart)
        $kbliSurvival = Kbli::withCount([
            'usahaPariwisata as total_buka' => fn(Builder $q) => $q->verified()->buka(),
            'usahaPariwisata as total_tutup' => fn(Builder $q) => $q->verified()->tutupPermanen(),
            'usahaPariwisata as total_verified' => fn(Builder $q) => $q->verified(),
        ])
        ->orderBy('total_verified', 'desc')
        ->get();

        $chartKbliLabels = $kbliSurvival->pluck('judul_kbli')->toArray();
        $chartKbliBuka = $kbliSurvival->pluck('total_buka')->toArray();
        $chartKbliTutup = $kbliSurvival->pluck('total_tutup')->toArray();

        // 4. Grafik 3: Kesiapan Spasial & Beban Verifikasi 18 Kecamatan (Stacked Bar Chart)
        $kecamatanList = Kecamatan::withCount([
            'usahaPariwisata as unverified_count' => fn(Builder $q) => $q->unverified(),
            'usahaPariwisata as verified_count' => fn(Builder $q) => $q->verified(),
            'usahaPariwisata as total_count'
        ])
        ->orderBy('unverified_count', 'desc')
        ->get();

        $chartKecamatanLabels = $kecamatanList->pluck('nama_kecamatan')->toArray();
        $chartKecamatanUnverified = $kecamatanList->pluck('unverified_count')->toArray();
        $chartKecamatanVerified = $kecamatanList->pluck('verified_count')->toArray();
        $chartKecamatanTotal = $kecamatanList->pluck('total_count')->toArray();

        // 5. Standar Acuan Resmi Kawasan Klaster DBSCAN yang Sedang Aktif
        $konfigurasiAktif = KonfigurasiKlaster::with('user')
            ->where('is_active', true)
            ->latest('id_konfigurasi')
            ->first();

        // 6. Notifikasi Laporan Masyarakat (VGI)
        $totalLaporanMenunggu = LaporanUsaha::menunggu()->count();
        $laporanTerbaru = LaporanUsaha::with('usahaPariwisata')
            ->latest('id_laporan')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSemua',
            'totalVerified',
            'totalUnverified',
            'persenVerified',
            'persenUnverified',
            'totalBuka',
            'totalTutupPermanen',
            'totalTutupSementara',
            'persenBuka',
            'chartKesiapan',
            'chartKbliLabels',
            'chartKbliBuka',
            'chartKbliTutup',
            'chartKecamatanLabels',
            'chartKecamatanUnverified',
            'chartKecamatanVerified',
            'chartKecamatanTotal',
            'konfigurasiAktif',
            'totalLaporanMenunggu',
            'laporanTerbaru'
        ));
    }
}
