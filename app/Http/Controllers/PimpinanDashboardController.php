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
     * Khusus dirancang untuk Pimpinan Dinas (Kepala Dinas / Kepala Bidang).
     */
    public function index(): View
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        // 1. Indikator Kunci Strategis
        $totalUsaha = UsahaPariwisata::count();
        $totalVerified = UsahaPariwisata::verified()->count();
        $totalUnverified = UsahaPariwisata::unverified()->count();
        $totalBuka = UsahaPariwisata::verified()->buka()->count();
        $totalTutupPermanen = UsahaPariwisata::verified()->where('status_operasional', 'TUTUP_PERMANEN')->count();
        $totalTutupSementara = UsahaPariwisata::verified()->where('status_operasional', 'TUTUP_SEMENTARA')->count();
        $persenVerified = $totalUsaha > 0 ? round(($totalVerified / $totalUsaha) * 100, 1) : 0;
        $persenBuka = $totalVerified > 0 ? round(($totalBuka / $totalVerified) * 100, 1) : 0;

        // 2. Status Konfigurasi Klaster Resmi Terkunci
        $konfigurasiAktif = KonfigurasiKlaster::with('user')
            ->where('is_active', true)
            ->latest('id_konfigurasi')
            ->first();

        // Rincian per klaster resmi jika sudah dikunci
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

        // 3. Top 5 Kecamatan Terpadat Usaha
        $topKecamatan = Kecamatan::withCount(['usahaPariwisata as total_count'])
            ->orderBy('total_count', 'desc')
            ->take(5)
            ->get();

        // 4. Data Visualisasi Sektor Usaha KBLI
        $kbliList = Kbli::withCount(['usahaPariwisata as total_count'])
            ->orderBy('total_count', 'desc')
            ->get();

        $chartKbliLabels = $kbliList->pluck('judul_kbli')->toArray();
        $chartKbliTotal = $kbliList->pluck('total_count')->toArray();

        // 5. Data Sebaran 18 Kecamatan
        $semuaKecamatan = Kecamatan::withCount([
            'usahaPariwisata as verified_count' => fn(Builder $q) => $q->verified(),
            'usahaPariwisata as total_count'
        ])
        ->orderBy('total_count', 'desc')
        ->get();

        $chartKecamatanLabels = $semuaKecamatan->pluck('nama_kecamatan')->toArray();
        $chartKecamatanTotal = $semuaKecamatan->pluck('total_count')->toArray();
        $chartKecamatanVerified = $semuaKecamatan->pluck('verified_count')->toArray();

        // 6. Profil Skala Usaha OSS-RBA
        $skalaUrutan = ['Usaha Mikro', 'Usaha Kecil', 'Usaha Menengah', 'Usaha Besar'];
        $skalaRaw = UsahaPariwisata::selectRaw('skala_usaha, count(*) as total')
            ->groupBy('skala_usaha')
            ->pluck('total', 'skala_usaha');

        $skalaUsahaData = collect($skalaUrutan)->map(function ($nama) use ($skalaRaw, $totalUsaha) {
            $total = (int) $skalaRaw->get($nama, 0);
            return [
                'nama' => $nama,
                'total' => $total,
                'persen' => $totalUsaha > 0 ? round(($total / $totalUsaha) * 100, 1) : 0,
            ];
        });

        return view('pimpinan.dashboard', compact(
            'user',
            'totalUsaha',
            'totalVerified',
            'totalUnverified',
            'totalBuka',
            'totalTutupPermanen',
            'totalTutupSementara',
            'persenVerified',
            'persenBuka',
            'konfigurasiAktif',
            'daftarSentra',
            'topKecamatan',
            'chartKbliLabels',
            'chartKbliTotal',
            'chartKecamatanLabels',
            'chartKecamatanTotal',
            'chartKecamatanVerified',
            'skalaUsahaData'
        ));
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

