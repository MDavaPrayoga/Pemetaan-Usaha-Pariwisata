<?php

namespace App\Http\Controllers;

use App\Models\UsahaPariwisata;
use App\Models\Kecamatan;
use App\Models\KonfigurasiKlaster;
use App\Models\LaporanUsaha;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Builder;

class AdminDashboardController extends Controller
{
    /**
     * Halaman 4: Dashboard Eksekutif & Statistik Mutu Data.
     * Dapat diakses oleh Admin (Operator Dispar) dan Pimpinan (Eksekutif Dispar).
     */
    public function index(): View
    {
        // 1. Metrik Utama Basis Data Perizinan
        $totalSemua = UsahaPariwisata::count();
        $totalVerified = UsahaPariwisata::verified()->count();
        $totalUnverified = UsahaPariwisata::unverified()->count();

        $totalBuka = UsahaPariwisata::verified()->buka()->count();
        $totalTutupPermanen = UsahaPariwisata::verified()->tutupPermanen()->count();
        $totalTutupSementara = UsahaPariwisata::verified()->tutupSementara()->count();

        $persenVerified = $totalSemua > 0 ? round(($totalVerified / $totalSemua) * 100, 1) : 0;
        $persenBuka = $totalVerified > 0 ? round(($totalBuka / $totalVerified) * 100, 1) : 0;

        // 2. Data Grafik 1: Kesiapan Data Geospasial 18 Kecamatan (Stacked Bar: Verified vs Unverified)
        $kecamatanList = Kecamatan::withCount([
            'usahaPariwisata as total_verified' => fn(Builder $q) => $q->verified(),
            'usahaPariwisata as total_unverified' => fn(Builder $q) => $q->unverified(),
            'usahaPariwisata as total_usaha'
        ])->orderBy('total_usaha', 'desc')->get();

        $chartKecamatanLabels = $kecamatanList->pluck('nama_kecamatan')->toArray();
        $chartKecamatanVerified = $kecamatanList->pluck('total_verified')->toArray();
        $chartKecamatanUnverified = $kecamatanList->pluck('total_unverified')->toArray();

        // 3. Data Grafik 2: Ketahanan Operasional Industri Pariwisata (Doughnut Chart)
        $chartOperasional = [
            'labels' => ['Aktif Buka', 'Tutup Permanen', 'Tutup Sementara'],
            'data' => [$totalBuka, $totalTutupPermanen, $totalTutupSementara],
        ];

        // 4. Data Grafik 3: Sebaran Tingkat Risiko Usaha OSS-RBA (Horizontal Bar Chart)
        $dataRisiko = UsahaPariwisata::selectRaw('COALESCE(uraian_risiko, "Tidak Tercatat") as risiko, count(*) as total')
            ->groupBy('risiko')
            ->orderByRaw("FIELD(risiko, 'Rendah', 'Menengah Rendah', 'Menengah Tinggi', 'Tinggi', 'Tidak Tercatat')")
            ->get();

        $chartRisikoLabels = $dataRisiko->pluck('risiko')->toArray();
        $chartRisikoData = $dataRisiko->pluck('total')->toArray();

        // 5. Konfigurasi Klaster Acuan Resmi yang Sedang Aktif di Dinas
        $konfigurasiAktif = KonfigurasiKlaster::with('user')
            ->where('is_active', true)
            ->latest('id_konfigurasi')
            ->first();

        // 6. Ringkasan Antrean Partisipasi Masyarakat (VGI Crowdsourcing)
        $totalLaporanMenunggu = LaporanUsaha::menunggu()->count();
        $totalLaporanDisetujui = LaporanUsaha::disetujui()->count();

        return view('admin.dashboard', compact(
            'totalSemua',
            'totalVerified',
            'totalUnverified',
            'totalBuka',
            'totalTutupPermanen',
            'totalTutupSementara',
            'persenVerified',
            'persenBuka',
            'chartKecamatanLabels',
            'chartKecamatanVerified',
            'chartKecamatanUnverified',
            'chartOperasional',
            'chartRisikoLabels',
            'chartRisikoData',
            'konfigurasiAktif',
            'totalLaporanMenunggu',
            'totalLaporanDisetujui'
        ));
    }
}
