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
     */
    public function index(): View
    {
        // 1. Metrik Utama Basis Data Perizinan
        $totalSemua = UsahaPariwisata::count();
        $totalVerified = UsahaPariwisata::verified()->count();
        $totalUnverified = UsahaPariwisata::unverified()->count();

        $persenVerified = $totalSemua > 0 ? round(($totalVerified / $totalSemua) * 100, 1) : 0;
        $persenUnverified = $totalSemua > 0 ? round(($totalUnverified / $totalSemua) * 100, 1) : 0;

        // 2. Ketahanan Operasional Lapangan
        $totalBuka = UsahaPariwisata::verified()->buka()->count();
        $totalTutupPermanen = UsahaPariwisata::verified()->tutupPermanen()->count();
        $totalTutupSementara = UsahaPariwisata::verified()->tutupSementara()->count();
        $persenBuka = $totalVerified > 0 ? round(($totalBuka / $totalVerified) * 100, 1) : 0;

        // 3. Serapan Tenaga Kerja Indonesia (TKI)
        $totalTki = (int) UsahaPariwisata::sum('tki');
        $avgTki = $totalSemua > 0 ? round(UsahaPariwisata::avg('tki'), 1) : 0;

        // 4. Data Grafik 1: Audit Kesiapan Mutu Geospasial (Doughnut: Terverifikasi vs Belum Terverifikasi)
        $chartKesiapanSpasial = [
            'labels' => ['Terverifikasi Koordinat', 'Belum Ada Koordinat (Tunggakan)'],
            'data' => [$totalVerified, $totalUnverified],
        ];

        // 5. Data Grafik 2: Peringkat 10 Kecamatan dengan Tunggakan Belum Terverifikasi Terbanyak (Horizontal Bar)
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

        // 6. Data Grafik 3: Kesiapan Spasial per 11 KBLI Subsektor Pariwisata (Stacked Bar)
        $kbliList = Kbli::withCount([
            'usahaPariwisata as verified_count' => fn(Builder $q) => $q->verified(),
            'usahaPariwisata as unverified_count' => fn(Builder $q) => $q->unverified(),
            'usahaPariwisata as total_count'
        ])
        ->orderBy('total_count', 'desc')
        ->get();

        $chartKbliLabels = $kbliList->pluck('judul_kbli')->toArray();
        $chartKbliVerified = $kbliList->pluck('verified_count')->toArray();
        $chartKbliUnverified = $kbliList->pluck('unverified_count')->toArray();

        // 7. Data Grafik 4: Ketahanan Operasional Industri Pariwisata (Doughnut)
        $chartOperasional = [
            'labels' => ['Aktif Beroperasi (Buka)', 'Tutup Permanen (Gulung Tikar)', 'Tutup Sementara (Renovasi)'],
            'data' => [$totalBuka, $totalTutupPermanen, $totalTutupSementara],
        ];

        // 8. Data Grafik 5: Piramida Skala Usaha Pariwisata (Bar Chart)
        $dataSkala = UsahaPariwisata::selectRaw('skala_usaha, count(*) as total')
            ->groupBy('skala_usaha')
            ->orderByRaw("FIELD(skala_usaha, 'Usaha Mikro', 'Usaha Kecil', 'Usaha Menengah', 'Usaha Besar')")
            ->get();

        $chartSkalaLabels = $dataSkala->pluck('skala_usaha')->toArray();
        $chartSkalaData = $dataSkala->pluck('total')->toArray();

        // 9. Konfigurasi Klaster Acuan Resmi yang Sedang Aktif di Dinas
        $konfigurasiAktif = KonfigurasiKlaster::with('user')
            ->where('is_active', true)
            ->latest('id_konfigurasi')
            ->first();

        // 10. Data Notifikasi Laporan Masyarakat (VGI Crowdsourcing)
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
            'totalTki',
            'avgTki',
            'chartKesiapanSpasial',
            'chartTopKecamatanLabels',
            'chartTopKecamatanUnverified',
            'chartTopKecamatanTotal',
            'chartKbliLabels',
            'chartKbliVerified',
            'chartKbliUnverified',
            'chartOperasional',
            'chartSkalaLabels',
            'chartSkalaData',
            'konfigurasiAktif',
            'totalLaporanMenunggu',
            'laporanTerbaru'
        ));
    }
}
