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
        $data = $this->getDashboardStats();
        return view('admin.dashboard', $data);
    }

    /**
     * Menampilkan Halaman Cetak Laporan Eksekutif Resmi (2 Lembar A4 Portrait).
     * Terpisah dari dashboard operasional untuk menjamin kesesuaian format naskah dinas.
     */
    public function cetakLaporan(): View
    {
        $data = $this->getDashboardStats();
        return view('admin.laporan.eksekutif', $data);
    }

    /**
     * Mengambil dan mengagregasi data statistik perizinan, spasial, dan sentra wisata.
     */
    private function getDashboardStats(): array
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

        // 2b. Profil Skala Usaha & Tingkat Risiko Proyek OSS-RBA (Seluruh 2.809 Data Master)
        $skalaUrutan = ['Usaha Mikro', 'Usaha Kecil', 'Usaha Menengah', 'Usaha Besar'];
        $skalaRaw = UsahaPariwisata::selectRaw('skala_usaha, count(*) as total')
            ->groupBy('skala_usaha')
            ->pluck('total', 'skala_usaha');

        $skalaUsahaData = collect($skalaUrutan)->map(function ($nama) use ($skalaRaw, $totalSemua) {
            $total = (int) $skalaRaw->get($nama, 0);
            return [
                'nama' => $nama,
                'total' => $total,
                'persen' => $totalSemua > 0 ? round(($total / $totalSemua) * 100, 1) : 0,
            ];
        });

        $risikoUrutan = ['Rendah', 'Menengah Rendah', 'Menengah Tinggi', 'Tinggi'];
        $risikoRaw = UsahaPariwisata::selectRaw('uraian_risiko, count(*) as total')
            ->groupBy('uraian_risiko')
            ->pluck('total', 'uraian_risiko');

        $risikoOssData = collect($risikoUrutan)->map(function ($nama) use ($risikoRaw, $totalSemua) {
            $total = (int) $risikoRaw->get($nama, 0);
            return [
                'nama' => $nama,
                'total' => $total,
                'persen' => $totalSemua > 0 ? round(($total / $totalSemua) * 100, 1) : 0,
            ];
        });

        // 3. Grafik 2: Antrean Belum Berkoordinat Seluruh 18 Kecamatan Kota Palembang (Total 1.388)
        $topKecamatanUnverified = Kecamatan::withCount([
            'usahaPariwisata as unverified_count' => fn(Builder $q) => $q->unverified(),
            'usahaPariwisata as total_count'
        ])
        ->orderBy('unverified_count', 'desc')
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

        return compact(
            'totalSemua',
            'totalVerified',
            'totalUnverified',
            'persenVerified',
            'persenUnverified',
            'totalBuka',
            'totalTutupPermanen',
            'totalTutupSementara',
            'persenBuka',
            'skalaUsahaData',
            'risikoOssData',
            'chartKesiapan',
            'topKecamatanUnverified',
            'chartTopKecamatanLabels',
            'chartTopKecamatanUnverified',
            'chartTopKecamatanTotal',
            'kbliList',
            'chartKbliLabels',
            'chartKbliVerified',
            'chartKbliUnverified',
            'chartKbliBuka',
            'chartKbliTutup',
            'konfigurasiAktif',
            'totalLaporanMenunggu',
            'laporanTerbaru'
        );
    }
}
