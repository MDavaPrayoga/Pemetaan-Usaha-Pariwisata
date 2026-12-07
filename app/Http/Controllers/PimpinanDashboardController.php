<?php

namespace App\Http\Controllers;

use App\Models\UsahaPariwisata;
use App\Models\Kecamatan;
use App\Models\Kbli;
use App\Models\KonfigurasiKlaster;
use App\Models\AnggotaKlaster;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class PimpinanDashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Eksekutif & Pemantauan Strategis Pariwisata.
     * Struktur data diselaraskan dengan Dashboard Admin Dinas agar konsisten.
     */
    public function index(): View
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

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

        // 2b. Profil Skala Usaha & Tingkat Risiko Proyek OSS-RBA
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

        // 3. Grafik 2: Antrean Belum Berkoordinat Seluruh 18 Kecamatan Kota Palembang
        $topKecamatanUnverified = Kecamatan::withCount([
            'usahaPariwisata as unverified_count' => fn(Builder $q) => $q->unverified(),
            'usahaPariwisata as total_count'
        ])
        ->orderBy('unverified_count', 'desc')
        ->get();

        $chartTopKecamatanLabels = $topKecamatanUnverified->pluck('nama_kecamatan')->toArray();
        $chartTopKecamatanUnverified = $topKecamatanUnverified->pluck('unverified_count')->toArray();
        $chartTopKecamatanTotal = $topKecamatanUnverified->pluck('total_count')->toArray();

        // 4. Data 11 Subsektor KBLI untuk Grafik 3 & Grafik 4
        $kbliList = Kbli::withCount([
            'usahaPariwisata as verified_count' => fn(Builder $q) => $q->verified(),
            'usahaPariwisata as unverified_count' => fn(Builder $q) => $q->unverified(),
            'usahaPariwisata as buka_count' => fn(Builder $q) => $q->verified()->buka(),
            'usahaPariwisata as tutup_count' => fn(Builder $q) => $q->verified()->tutupPermanen(),
            'usahaPariwisata as total_count'
        ])
        ->orderBy('total_count', 'desc')
        ->get();

        $chartKbliLabels = $kbliList->pluck('judul_kbli')->toArray();
        $chartKbliVerified = $kbliList->pluck('verified_count')->toArray();
        $chartKbliUnverified = $kbliList->pluck('unverified_count')->toArray();
        $chartKbliBuka = $kbliList->pluck('buka_count')->toArray();
        $chartKbliTutup = $kbliList->pluck('tutup_count')->toArray();

        // 5. Standar Acuan Resmi Kawasan Sentra Wisata (DBSCAN Palembang)
        $konfigurasiAktif = KonfigurasiKlaster::with('user')
            ->where('is_active', true)
            ->latest('id_konfigurasi')
            ->first();

        $insightDashboard = $this->hitungInsightDashboard($topKecamatanUnverified, $kbliList, $totalUnverified);

        return view('pimpinan.dashboard', array_merge(compact(
            'user',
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
            'konfigurasiAktif'
        ), $insightDashboard));
    }

    /**
     * Menampilkan lembar cetak dokumen resmi pengesahan eksekutif A4.
     */
    public function cetakLaporan(): View
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $konfigurasiAktif = KonfigurasiKlaster::with('user')
            ->where('is_active', true)
            ->latest('id_konfigurasi')
            ->first();

        $totalUsaha = UsahaPariwisata::count();
        $totalVerified = UsahaPariwisata::verified()->count();
        $totalBuka = UsahaPariwisata::verified()->buka()->count();

        $daftarSentra = collect();
        if ($konfigurasiAktif) {
            $anggota = AnggotaKlaster::where('id_konfigurasi', $konfigurasiAktif->id_konfigurasi)
                ->where('cluster_label', '>', 0)
                ->with(['usahaPariwisata.kecamatan', 'usahaPariwisata.kbli'])
                ->get();

            $daftarSentra = $anggota->groupBy('cluster_label')->map(function ($items, $clusterId) {
                $totalAnggota = $items->count();
                $kecamatanDominan = $items->pluck('usahaPariwisata.kecamatan.nama_kecamatan')
                    ->filter()
                    ->countBy()
                    ->sortDesc()
                    ->keys()
                    ->first() ?? 'Kota Palembang';

                $sektorDominan = $items->pluck('usahaPariwisata.kbli.judul_kbli')
                    ->filter()
                    ->countBy()
                    ->sortDesc()
                    ->keys()
                    ->first() ?? 'Pariwisata';

                return [
                    'cluster_id' => $clusterId,
                    'nama_sentra' => "Sentra {$sektorDominan} {$kecamatanDominan}",
                    'total_anggota' => $totalAnggota,
                    'kecamatan_utama' => $kecamatanDominan,
                    'sektor_utama' => $sektorDominan,
                ];
            })->values();
        }

        return view('pimpinan.cetak_laporan', compact(
            'user',
            'konfigurasiAktif',
            'totalUsaha',
            'totalVerified',
            'totalBuka',
            'daftarSentra'
        ));
    }
}

