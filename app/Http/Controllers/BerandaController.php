<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsahaPariwisata;
use App\Models\Kecamatan;
use App\Models\Kbli;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class BerandaController extends Controller
{
    /**
     * Menampilkan halaman beranda publik dengan ringkasan statistik dan grafik interaktif.
     */
    public function index(): View
    {
        // Metrik Kunci Geospasial
        $totalVerified = UsahaPariwisata::verified()->count();
        $totalBuka = UsahaPariwisata::verified()->buka()->count();
        $totalTutupPermanen = UsahaPariwisata::verified()->tutupPermanen()->count();
        $totalTutupSementara = UsahaPariwisata::verified()->tutupSementara()->count();
        $totalTutup = $totalTutupPermanen + $totalTutupSementara;

        // Persentase kelangsungan usaha (survival rate)
        $persenBuka = $totalVerified > 0 ? round(($totalBuka / $totalVerified) * 100, 1) : 0;

        // Data Sebaran 18 Kecamatan Kota Palembang (untuk Grafik Batang)
        $kecamatanList = Kecamatan::withCount(['usahaPariwisata as total_usaha' => function (Builder $query) {
            $query->verified();
        }])
        ->orderBy('total_usaha', 'desc')
        ->get();

        $kecamatanTerpadat = $kecamatanList->first();

        $chartKecamatanLabels = $kecamatanList->pluck('nama_kecamatan')->toArray();
        $chartKecamatanData = $kecamatanList->pluck('total_usaha')->toArray();

        // Komposisi Sektor Usaha Pariwisata Berdasarkan 11 KBLI Riil (untuk Grafik Donat)
        $komposisiKbli = DB::table('usaha_pariwisata')
            ->where('status_spasial', 'verified')
            ->join('kbli', 'usaha_pariwisata.id_kbli', '=', 'kbli.id_kbli')
            ->select('kbli.id_kbli', 'kbli.kode_kbli', 'kbli.judul_kbli', DB::raw('count(*) as total'))
            ->groupBy('kbli.id_kbli', 'kbli.kode_kbli', 'kbli.judul_kbli')
            ->orderByDesc('total')
            ->get();

        $chartSektor = [
            'labels' => $komposisiKbli->map(fn($item) => $item->kode_kbli . ' - ' . $item->judul_kbli)->toArray(),
            'data'   => $komposisiKbli->pluck('total')->toArray(),
        ];

        // Tren Pertumbuhan Izin Usaha Pariwisata Tahunan (mendukung format tanggal teks lama & ISO YYYY-MM-DD)
        $tanggalList = DB::table('usaha_pariwisata')
            ->where('status_spasial', 'verified')
            ->whereNotNull('tanggal_pengajuan')
            ->where('tanggal_pengajuan', '!=', '')
            ->pluck('tanggal_pengajuan');

        $jumlahPerTahun = [];
        foreach ($tanggalList as $tgl) {
            if (preg_match('/\b((?:19|20)\d{2})\b/', trim((string) $tgl), $match)) {
                $tahun = $match[1];
                $jumlahPerTahun[$tahun] = ($jumlahPerTahun[$tahun] ?? 0) + 1;
            }
        }
        ksort($jumlahPerTahun, SORT_NUMERIC);

        $chartTahunLabels = array_map('strval', array_keys($jumlahPerTahun));
        $chartTahunData = array_values($jumlahPerTahun);

        // Data Awal Tabel Ringkas Tempat Usaha (Paginasi 15 Baris)
        $tabelUsaha = UsahaPariwisata::verified()->buka()
            ->with(['kbli', 'kecamatan'])
            ->orderBy('nama_proyek', 'asc')
            ->paginate(15);

        $daftarKecamatan = Kecamatan::orderBy('nama_kecamatan', 'asc')->get();
        $daftarKbli = Kbli::orderBy('kode_kbli', 'asc')->get();

        return view('beranda', compact(
            'totalVerified',
            'totalBuka',
            'totalTutup',
            'totalTutupPermanen',
            'totalTutupSementara',
            'persenBuka',
            'kecamatanTerpadat',
            'chartKecamatanLabels',
            'chartKecamatanData',
            'chartSektor',
            'chartTahunLabels',
            'chartTahunData',
            'tabelUsaha',
            'daftarKecamatan',
            'daftarKbli'
        ));
    }

    /**
     * Endpoint API pencarian cepat tempat usaha di Beranda secara dinamis dengan paginasi
     */
    public function cariUsaha(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'status_operasional' => 'nullable|string|in:buka,tutup_permanen,tutup_sementara,semua',
            'id_kecamatan' => 'nullable|integer|min:1',
            'id_kbli' => 'nullable|integer|min:1',
            'q' => 'nullable|string|max:150',
            'page' => 'nullable|integer|min:1',
        ]);

        $query = UsahaPariwisata::verified()->with(['kbli', 'kecamatan']);

        // Filter status operasional (buka, tutup_permanen, tutup_sementara, atau semua)
        $statusOp = $validated['status_operasional'] ?? 'buka';
        if ($statusOp === 'buka') {
            $query->buka();
        } elseif ($statusOp === 'tutup_permanen') {
            $query->tutupPermanen();
        } elseif ($statusOp === 'tutup_sementara') {
            $query->tutupSementara();
        }
        // Jika 'semua', maka menampilkan seluruh data terverifikasi (1.421 titik)

        // Filter kata kunci pencarian (nama proyek / nama perusahaan / alamat)
        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function (Builder $sub) use ($q) {
                $sub->where('nama_proyek', 'like', "%{$q}%")
                    ->orWhere('nama_perusahaan', 'like', "%{$q}%")
                    ->orWhere('alamat', 'like', "%{$q}%");
            });
        }

        // Filter kecamatan berdasarkan ID
        if ($request->filled('id_kecamatan')) {
            $query->where('id_kecamatan', $request->input('id_kecamatan'));
        }

        // Filter bidang usaha KBLI berdasarkan ID
        if ($request->filled('id_kbli')) {
            $query->where('id_kbli', $request->input('id_kbli'));
        }

        $perPage = 15;
        $total = $query->count();
        $currentPage = max(1, (int) $request->input('page', 1));
        $lastPage = max(1, (int) ceil($total / $perPage));
        if ($currentPage > $lastPage) {
            $currentPage = $lastPage;
        }

        $hasil = $query->orderBy('nama_proyek', 'asc')
            ->skip(($currentPage - 1) * $perPage)
            ->take($perPage)
            ->get()
            ->map(function ($u, $idx) use ($currentPage, $perPage) {
                return [
                    'no' => (($currentPage - 1) * $perPage) + $idx + 1,
                    'id_usaha' => $u->id_usaha,
                    'nama_usaha' => $u->nama_usaha,
                    'nama_perusahaan' => $u->nama_perusahaan ?: $u->nama_proyek,
                    'kbli' => $u->kbli?->judul_kbli ?? 'Pariwisata',
                    'alamat' => $u->alamat ?: ('Kecamatan ' . ($u->kecamatan?->nama_kecamatan ?? 'Palembang')),
                    'kecamatan' => $u->kecamatan?->nama_kecamatan ?? '-',
                    'status_operasional' => $u->status_operasional,
                ];
            });

        $from = $total > 0 ? (($currentPage - 1) * $perPage) + 1 : 0;
        $to = min($currentPage * $perPage, $total);

        return response()->json([
            'success' => true,
            'data' => $hasil,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
            'from' => $from,
            'to' => $to,
        ]);
    }
}
