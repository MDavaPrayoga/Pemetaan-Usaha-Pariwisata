<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;

abstract class Controller
{
    /**
     * Menghitung ringkasan insight dinamis antrean kecamatan dan kesiapan sektor KBLI
     * agar teks kesimpulan pada Dashboard Admin maupun Pimpinan selalu sinkron dengan database.
     *
     * @return array<string, mixed>
     */
    protected function hitungInsightDashboard(Collection $topKecamatanUnverified, Collection $kbliList, int $totalUnverified): array
    {
        $totalKecamatanMaster = $topKecamatanUnverified->count();
        $kecamatanAdaAntrean = $topKecamatanUnverified->where('unverified_count', '>', 0)->count();
        $rataRataAntrean = $totalKecamatanMaster > 0 ? (int) round($totalUnverified / $totalKecamatanMaster) : 0;

        $duaKecamatanTeratas = $topKecamatanUnverified
            ->where('unverified_count', '>', 0)
            ->take(2)
            ->values();

        $kbliTertinggal = $kbliList
            ->filter(fn ($k) => ($k->total_count ?? 0) > 0 && ($k->unverified_count ?? 0) > 0)
            ->sortByDesc(fn ($k) => $k->unverified_count / $k->total_count)
            ->first();

        $persenKbliTertinggal = $kbliTertinggal
            ? round(($kbliTertinggal->unverified_count / $kbliTertinggal->total_count) * 100, 1)
            : 0.0;

        $duaKbliRentan = $kbliList
            ->filter(fn ($k) => ($k->tutup_count ?? 0) > 0)
            ->sortByDesc('tutup_count')
            ->take(2)
            ->values();

        return [
            'totalKecamatanMaster' => $totalKecamatanMaster,
            'kecamatanAdaAntrean' => $kecamatanAdaAntrean,
            'rataRataAntrean' => $rataRataAntrean,
            'duaKecamatanTeratas' => $duaKecamatanTeratas,
            'kbliTertinggal' => $kbliTertinggal,
            'persenKbliTertinggal' => $persenKbliTertinggal,
            'duaKbliRentan' => $duaKbliRentan,
        ];
    }
}
