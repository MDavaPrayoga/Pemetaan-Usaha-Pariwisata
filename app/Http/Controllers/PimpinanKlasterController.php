<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\UsahaPariwisata;
use App\Models\Kecamatan;
use App\Models\Kbli;
use App\Models\KonfigurasiKlaster;
use App\Services\KonfigurasiKlasterService;

class PimpinanKlasterController extends Controller
{
    public function __construct(protected KonfigurasiKlasterService $konfigurasiKlasterService)
    {
    }

    /**
     * Menampilkan Meja Kerja Klasterisasi Spasial DBSCAN & Penetapan Kebijakan.
     * Wewenang eksklusif Pimpinan Dinas Pariwisata.
     */
    public function index(): View
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        // 1. Data Seluruh Titik Usaha Terverifikasi (1.421 titik)
        $daftarTitikUsaha = UsahaPariwisata::verified()
            ->with(['kbli', 'kecamatan'])
            ->get()
            ->map(function ($item) {
                return [
                    'id_usaha' => $item->id_usaha,
                    'nib' => $item->nib,
                    'nama_usaha' => $item->nama_usaha,
                    'latitude' => (float) $item->latitude,
                    'longitude' => (float) $item->longitude,
                    'status_operasional' => $item->status_operasional,
                    'id_kbli' => $item->id_kbli,
                    'judul_kbli' => $item->kbli->judul_kbli ?? '-',
                    'id_kecamatan' => $item->id_kecamatan,
                    'nama_kecamatan' => $item->kecamatan->nama_kecamatan ?? '-',
                    'skala_usaha' => $item->skala_usaha ?: 'Tidak Tercatat',
                ];
            });

        // 2. Konfigurasi Aktif yang Saat Ini Terkunci
        $konfigurasiAktif = KonfigurasiKlaster::with('user')
            ->where('is_active', true)
            ->latest('id_konfigurasi')
            ->first();

        // Riwayat Konfigurasi Sebelumnya
        $riwayatKonfigurasi = KonfigurasiKlaster::with('user')
            ->latest('id_konfigurasi')
            ->take(5)
            ->get();

        // 3. Master Data Pendukung & Ringkasan Rekomendasi Live
        $daftarKbli = Kbli::orderBy('judul_kbli', 'asc')->get();
        $daftarKecamatan = Kecamatan::orderBy('nama_kecamatan', 'asc')->get();
        $paketRekomendasi = $this->konfigurasiKlasterService->hitungPaketRekomendasi();

        return view('pimpinan.klaster', compact(
            'user',
            'daftarTitikUsaha',
            'konfigurasiAktif',
            'riwayatKonfigurasi',
            'daftarKbli',
            'daftarKecamatan',
            'paketRekomendasi'
        ));
    }

    /**
     * Mengunci dan menetapkan konfigurasi klaster sebagai Sentra Pariwisata Resmi Dinas.
     * Hanya dapat dijalankan oleh Pimpinan Dinas yang memiliki hak akses.
     */
    public function kunciKonfigurasi(Request $request): JsonResponse
    {
        $request->validate([
            'parameter_eps' => 'required|numeric|min:10|max:10000',
            'parameter_minpts' => 'required|integer|min:2|max:50',
            'cakupan_data' => 'nullable|string|in:buka_saja,semua_data,buka,semua',
            'nama_konfigurasi' => 'nullable|string|max:150',
        ]);

        $epsMeter = (float) $request->parameter_eps;
        $minPts = (int) $request->parameter_minpts;
        $cakupan = in_array($request->cakupan_data, ['semua', 'semua_data']) ? 'semua_data' : 'buka_saja';

        $userId = Auth::user()?->id_user ?? 1;
        $namaKonfig = $request->nama_konfigurasi ?: ('Sentra Resmi Dinas Pariwisata (Eps: ' . (int)$epsMeter . 'm, MinPts: ' . $minPts . ')');

        try {
            $tersimpan = $this->konfigurasiKlasterService->terapkanKonfigurasiResmi(
                $userId,
                $namaKonfig,
                $epsMeter,
                $minPts,
                $cakupan
            );
            $konfigurasi = $tersimpan['konfigurasi'];
            $hasil = $tersimpan['hasil'];

            return response()->json([
                'success' => true,
                'message' => 'Sentra resmi pariwisata Kota Palembang berhasil disahkan dan dikunci oleh Pimpinan Dinas.',
                'data' => [
                    'id_konfigurasi' => $konfigurasi->id_konfigurasi,
                    'nama_konfigurasi' => $konfigurasi->nama_konfigurasi,
                    'parameter_eps' => $epsMeter,
                    'parameter_minpts' => $minPts,
                    'total_cluster' => $hasil['total_clusters'],
                    'total_noise' => $hasil['total_noise'],
                    'silhouette_score' => $hasil['silhouette_score'],
                    'silhouette_label' => $hasil['silhouette_label'],
                    'disahkan_oleh' => (($pejabat = Auth::user()) && $pejabat instanceof \App\Models\User) ? $pejabat->nama_lengkap : 'Pimpinan Dinas',
                    'tanggal' => now()->format('d M Y, H:i') . ' WIB',
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengesahkan konfigurasi klaster: ' . $e->getMessage(),
            ], 500);
        }
    }
}

