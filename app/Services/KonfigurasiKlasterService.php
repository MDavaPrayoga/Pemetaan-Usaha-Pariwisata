<?php

namespace App\Services;

use App\Models\AnggotaKlaster;
use App\Models\KonfigurasiKlaster;
use App\Models\UsahaPariwisata;
use Illuminate\Support\Facades\DB;

class KonfigurasiKlasterService
{
    public function __construct(protected DbscanService $dbscanService)
    {
    }

    /**
     * Membangun dataset titik usaha terverifikasi sesuai cakupan konfigurasi DBSCAN.
     *
     * @return array<int, array<string, mixed>>
     */
    public function bangunDataset(string $cakupanData = 'buka_saja'): array
    {
        $query = UsahaPariwisata::verified()->with(['kbli', 'kecamatan']);
        if ($cakupanData !== 'semua_data') {
            $query->buka();
        }

        return $query->get()->map(function ($item) {
            return [
                'id_usaha' => $item->id_usaha,
                'nama_usaha' => $item->nama_usaha,
                'latitude' => (float) $item->latitude,
                'longitude' => (float) $item->longitude,
                'judul_kbli' => $item->kbli->judul_kbli ?? '-',
                'nama_kecamatan' => $item->kecamatan->nama_kecamatan ?? '-',
            ];
        })->toArray();
    }

    /**
     * Menjalankan algoritma DBSCAN pada dataset usaha terverifikasi.
     *
     * @return array<string, mixed>
     */
    public function hitungDbscan(float $epsMeter, int $minPts, string $cakupanData = 'buka_saja'): array
    {
        $dataset = $this->bangunDataset($cakupanData);

        return $this->dbscanService->run($dataset, $epsMeter / 1000.0, $minPts, $epsMeter);
    }

    /**
     * Mengesahkan dan mengaktifkan konfigurasi klaster resmi baru beserta keanggotaan titiknya.
     *
     * @return array{konfigurasi: KonfigurasiKlaster, hasil: array<string, mixed>}
     */
    public function terapkanKonfigurasiResmi(
        int $userId,
        string $namaKonfigurasi,
        float $epsMeter,
        int $minPts,
        string $cakupanData = 'buka_saja'
    ): array {
        $cakupan = in_array($cakupanData, ['semua', 'semua_data'], true) ? 'semua_data' : 'buka_saja';
        $hasil = $this->hitungDbscan($epsMeter, $minPts, $cakupan);

        $konfigurasi = DB::transaction(function () use ($userId, $namaKonfigurasi, $epsMeter, $minPts, $cakupan, $hasil) {
            KonfigurasiKlaster::where('is_active', true)->update(['is_active' => false]);

            $baru = KonfigurasiKlaster::create([
                'id_user' => $userId,
                'nama_konfigurasi' => $namaKonfigurasi,
                'parameter_eps' => $epsMeter,
                'parameter_minpts' => $minPts,
                'cakupan_data' => $cakupan,
                'total_cluster' => $hasil['total_clusters'],
                'total_noise' => $hasil['total_noise'],
                'silhouette_score' => $hasil['silhouette_score'],
                'execution_time_ms' => $hasil['execution_time_ms'],
                'is_active' => true,
            ]);

            $this->simpanAnggotaKlaster($baru->id_konfigurasi, $hasil['points']);

            return $baru;
        });

        return [
            'konfigurasi' => $konfigurasi,
            'hasil' => $hasil,
        ];
    }

    /**
     * Menghitung ulang konfigurasi klaster yang sedang aktif (is_active = true)
     * menggunakan parameter yang sama setelah data usaha dimutakhirkan.
     */
    public function sinkronkanKonfigurasiAktif(): ?KonfigurasiKlaster
    {
        $konfigurasi = KonfigurasiKlaster::where('is_active', true)
            ->latest('id_konfigurasi')
            ->first();

        if (!$konfigurasi) {
            return null;
        }

        $epsMeter = (float) $konfigurasi->parameter_eps;
        $minPts = (int) $konfigurasi->parameter_minpts;
        $cakupan = $konfigurasi->cakupan_data === 'semua_data' ? 'semua_data' : 'buka_saja';

        $hasil = $this->hitungDbscan($epsMeter, $minPts, $cakupan);

        DB::transaction(function () use ($konfigurasi, $hasil) {
            $konfigurasi->update([
                'total_cluster' => $hasil['total_clusters'],
                'total_noise' => $hasil['total_noise'],
                'silhouette_score' => $hasil['silhouette_score'],
                'execution_time_ms' => $hasil['execution_time_ms'],
            ]);

            AnggotaKlaster::where('id_konfigurasi', $konfigurasi->id_konfigurasi)->delete();
            $this->simpanAnggotaKlaster($konfigurasi->id_konfigurasi, $hasil['points']);
        });

        return $konfigurasi->fresh();
    }

    /**
     * Menyimpan keanggotaan klaster secara massal dalam potongan 500 baris.
     *
     * @param array<int, array<string, mixed>> $points
     */
    protected function simpanAnggotaKlaster(int $idKonfigurasi, array $points): void
    {
        if (empty($points)) {
            return;
        }

        $batchAnggota = [];
        foreach ($points as $p) {
            $batchAnggota[] = [
                'id_konfigurasi' => $idKonfigurasi,
                'id_usaha' => $p['id_usaha'],
                'cluster_label' => $p['cluster_id'],
                'tipe_titik' => in_array($p['tipe_titik'], ['core', 'border', 'noise'], true) ? $p['tipe_titik'] : 'noise',
            ];
        }

        foreach (array_chunk($batchAnggota, 500) as $chunk) {
            AnggotaKlaster::insert($chunk);
        }
    }
}
