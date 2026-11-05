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
     * Menampilkan Dashboard Pemetaan Usaha Pariwisata.
     * Fokus murni pada situasi perizinan, titik spasial, pesebaran wilayah, dan sentra wisata.
     */
    public function index(): View
    {
        // 1. Empat Status Utama Perizinan Usaha Pariwisata
        $totalSemua = UsahaPariwisata::count();
        $totalVerified = UsahaPariwisata::verified()->count();
        $totalUnverified = UsahaPariwisata::unverified()->count();

        $persenVerified = $totalSemua > 0 ? round(($totalVerified / $totalSemua) * 100, 1) : 0;
        $persenUnverified = $totalSemua > 0 ? round(($totalUnverified / $totalSemua) * 100, 1) : 0;

        $totalBuka = UsahaPariwisata::verified()->buka()->count();
        $totalTutupPermanen = UsahaPariwisata::verified()->tutupPermanen()->count();
        $totalTutupSementara = UsahaPariwisata::verified()->tutupSementara()->count();
        $persenBuka = $totalVerified > 0 ? round(($totalBuka / $totalVerified) * 100, 1) : 0;

        // 2. Grafik 1: Situasi Kesiapan Titik Koordinat (Donut Chart)
        $chartKesiapan = [
            'labels' => ['Terverifikasi (Ada Titik GPS)', 'Belum Ada Titik (Antrean)'],
            'data' => [$totalVerified, $totalUnverified],
        ];

        // 3. Grafik 2: Peringkat 10 Kecamatan dengan Antrean Belum Berkoordinat Terbanyak (Horizontal Bar)
        $topKecamatanUnverified = Kecamatan::withCount([
            'usahaPariwisata as unverified_count' => fn(Builder $q) => $q->unverified(),
            'usahaPariwisata as total_count'
        ])
        ->orderBy('unverified_count', 'desc')
        ->take(10)
        ->get();

        $chartTopKecamatanLabels = $topKecamatanUnverified->pluck('nama_kecamatan')->toArray();
        $chartTopKecamatanUnverified = $topKecamatanUnverified->pluck('unverified_count')->toArray();
        $chartTopKecamatanTotal = $topKecamatanUnverified->pluck('total_count')->toArray();

        // 4. Data 11 Subsektor KBLI untuk Grafik 3 (Kesiapan Koordinat) dan Grafik 4 (Ketahanan Lapangan)
        $kbliList = Kbli::withCount([
            'usahaPariwisata as verified_count' => fn(Builder $q) => $q->verified(),
            'usahaPariwisata as unverified_count' => fn(Builder $q) => $q->unverified(),
            'usahaPariwisata as buka_count' => fn(Builder $q) => $q->verified()->buka(),
            'usahaPariwisata as tutup_count' => fn(Builder $q) => $q->verified()->tutupPermanen(),
            'usahaPariwisata as total_count'
        ])
        ->orderBy('total_count', 'desc')
        ->get();

        // Grafik 3: Kesiapan Koordinat per 11 KBLI (Stacked Bar)
        $chartKbliLabels = $kbliList->pluck('judul_kbli')->toArray();
        $chartKbliVerified = $kbliList->pluck('verified_count')->toArray();
        $chartKbliUnverified = $kbliList->pluck('unverified_count')->toArray();

        // Grafik 4: Ketahanan Usaha Lapangan (Buka vs Tutup per Sektor) (Grouped Bar)
        $chartKbliBuka = $kbliList->pluck('buka_count')->toArray();
        $chartKbliTutup = $kbliList->pluck('tutup_count')->toArray();

        // 5. Standar Acuan Resmi Kawasan Sentra Wisata (DBSCAN Palembang)
        $konfigurasiAktif = KonfigurasiKlaster::with('user')
            ->where('is_active', true)
            ->latest('id_konfigurasi')
            ->first();

        // 6. Laporan Masuk dari Masyarakat (Tanpa istilah VGI)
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
            'chartTopKecamatanLabels',
            'chartTopKecamatanUnverified',
            'chartTopKecamatanTotal',
            'chartKbliLabels',
            'chartKbliVerified',
            'chartKbliUnverified',
            'chartKbliBuka',
            'chartKbliTutup',
            'konfigurasiAktif',
            'totalLaporanMenunggu',
            'laporanTerbaru'
        ));
    }
}
