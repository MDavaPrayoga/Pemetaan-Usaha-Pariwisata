<?php

namespace App\Services;

use App\Models\AnggotaKlaster;
use App\Models\KonfigurasiKlaster;
use App\Models\UsahaPariwisata;
use Illuminate\Support\Facades\Cache;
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
     * Menghitung ringkasan langsung untuk 3 paket rekomendasi Pimpinan dari data usaha aktif terkini.
     *
     * @return array<string, array<string, mixed>>
     */
    public function hitungPaketRekomendasi(): array
    {
        // Buat tanda tangan ringan dari usaha aktif + master KBLI/kecamatan agar cache otomatis refresh saat data berubah
        $sig = UsahaPariwisata::verified()->buka()
            ->selectRaw("COUNT(*) as cnt, COALESCE(MAX(updated_at), '') as max_upd, COALESCE(SUM(id_usaha), 0) as sum_id")
            ->first();
        $sigKbli = DB::table('kbli')->selectRaw("COUNT(*) as cnt, COALESCE(MAX(updated_at), '') as max_upd")->first();
        $sigKec = DB::table('kecamatan')->selectRaw("COUNT(*) as cnt, COALESCE(MAX(updated_at), '') as max_upd")->first();
        $cacheKey = 'dbscan.paket_rekomendasi.v2.' . md5(
            ($sig->cnt ?? 0) . '|' . ($sig->max_upd ?? '') . '|' . ($sig->sum_id ?? 0)
            . '|' . ($sigKbli->cnt ?? 0) . '|' . ($sigKbli->max_upd ?? '')
            . '|' . ($sigKec->cnt ?? 0) . '|' . ($sigKec->max_upd ?? '')
        );

        // Gunakan file cache (atau array saat testing) agar tidak bergantung pada tabel database `cache`
        $storeName = app()->environment('testing') ? 'array' : 'file';

        return Cache::store($storeName)->remember($cacheKey, now()->addHours(24), function () {
            return $this->hitungPaketRekomendasiTanpaCache();
        });
    }

    /**
     * Komputasi langsung 3 paket rekomendasi Pimpinan dari data usaha aktif terkini.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function hitungPaketRekomendasiTanpaCache(): array
    {
        $datasetBuka = $this->bangunDataset('buka_saja');
        $totalAktif = count($datasetBuka);

        $definisiPaket = [
            'ketat' => [
                'eps' => 150,
                'min_pts' => 5,
                'cakupan' => 'buka',
                'judul' => 'Sentra Ketat & Rapi',
                'lencana' => 'Disarankan (Terbaik)',
                'lencana_class' => 'bg-emerald-600 text-white',
            ],
            'seimbang' => [
                'eps' => 250,
                'min_pts' => 5,
                'cakupan' => 'buka',
                'judul' => 'Sentra Koridor Wilayah',
                'lencana' => 'Jangkauan Luas',
                'lencana_class' => 'bg-sky-50 text-sky-700 border border-sky-200',
            ],
            'maksimal' => [
                'eps' => 300,
                'min_pts' => 4,
                'cakupan' => 'buka',
                'judul' => 'Gabungan Pusat Kota',
                'lencana' => 'Cakupan Maksimal',
                'lencana_class' => 'bg-slate-200/70 text-slate-700 border border-slate-300/70',
            ],
        ];

        $paketHasil = [];
        foreach ($definisiPaket as $kunci => $cfg) {
            $res = $this->dbscanService->run($datasetBuka, $cfg['eps'] / 1000.0, $cfg['min_pts'], (float) $cfg['eps']);
            $score = $res['silhouette_score'];

            [$mutuLabel, $mutuClass] = match (true) {
                $score === null => ['Belum Cukup', 'text-slate-500'],
                $score >= 0.50 => ['Mutu Kuat', 'text-emerald-700'],
                $score >= 0.25 => ['Mutu Cukup Baik', 'text-sky-700'],
                $score >= 0.00 => ['Mutu Rapat', 'text-amber-700'],
                default => ['Bertumpuk', 'text-rose-700'],
            };

            $persenTercakup = $totalAktif > 0
                ? round((($totalAktif - $res['total_noise']) / $totalAktif) * 100, 1)
                : 0.0;
            $persenText = number_format($persenTercakup, 1, ',', '.');

            $deskripsi = match ($kunci) {
                'ketat' => ($score !== null && $score >= 0.50)
                    ? "Batas antar-sentra paling tegas dan rapi, mencakup {$persenText}% pelaku usaha aktif (150m, min. 5 usaha)."
                    : "Pendekatan sentra ketat, mencakup {$persenText}% pelaku usaha aktif (150m, min. 5 usaha).",
                'seimbang' => "Menjangkau {$persenText}% pelaku usaha aktif ke dalam sentra binaan (250m, min. 5 usaha).",
                'maksimal' => ($score !== null && $score >= 0.25)
                    ? "Mencakup {$persenText}% pelaku usaha aktif dengan batas kawasan tetap terjaga baik (300m, min. 4 usaha)."
                    : "Mencakup {$persenText}% usaha aktif, namun kawasan tengah kota berdekatan (300m, min. 4 usaha).",
            };

            $paketHasil[$kunci] = [
                'key' => $kunci,
                'eps' => $cfg['eps'],
                'min_pts' => $cfg['min_pts'],
                'cakupan' => $cfg['cakupan'],
                'judul' => $cfg['judul'],
                'lencana' => $cfg['lencana'],
                'lencana_class' => $cfg['lencana_class'],
                'total_clusters' => $res['total_clusters'],
                'silhouette_text' => $score !== null ? number_format((float) $score, 3, ',', '.') : '-',
                'mutu_label' => $mutuLabel,
                'mutu_class' => $mutuClass,
                'deskripsi' => $deskripsi,
            ];
        }

        return $paketHasil;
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
