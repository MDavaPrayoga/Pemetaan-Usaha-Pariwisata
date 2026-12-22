<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\LaporanUsaha;
use App\Models\UsahaPariwisata;
use App\Services\KonfigurasiKlasterService;
use Illuminate\Database\Eloquent\Builder;

class AdminLaporanController extends Controller
{
    public function __construct(protected KonfigurasiKlasterService $konfigurasiKlasterService)
    {
    }
    /**
     * Menampilkan daftar antrean laporan pemutakhiran data usaha dari masyarakat.
     */
    public function index(Request $request): View
    {
        $query = LaporanUsaha::with(['usahaPariwisata.kbli', 'usahaPariwisata.kecamatan']);

        // Filter status laporan (menunggu, disetujui, ditolak)
        if ($request->filled('status') && in_array($request->status, ['menunggu', 'disetujui', 'ditolak'])) {
            $query->where('status_laporan', $request->status);
        }

        // Filter tipe laporan
        $tipeValid = ['tutup_permanen', 'tutup_sementara', 'ganti_nama', 'pindah_lokasi', 'lainnya'];
        if ($request->filled('tipe') && in_array($request->tipe, $tipeValid)) {
            $query->where('tipe_laporan', $request->tipe);
        }

        // Pencarian kata kunci (nama pelapor, kontak, deskripsi, atau nama usaha)
        if ($request->filled('cari')) {
            $q = trim($request->input('cari'));
            $query->where(function (Builder $b) use ($q) {
                $b->where('nama_pelapor', 'like', "%{$q}%")
                  ->orWhere('kontak_pelapor', 'like', "%{$q}%")
                  ->orWhere('deskripsi_laporan', 'like', "%{$q}%")
                  ->orWhereHas('usahaPariwisata', function (Builder $sub) use ($q) {
                      $sub->where('nama_proyek', 'like', "%{$q}%")
                          ->orWhere('nama_perusahaan', 'like', "%{$q}%")
                          ->orWhere('nib', 'like', "%{$q}%");
                  });
            });
        }

        // Pengurutan: utamakan laporan yang statusnya 'menunggu', lalu berdasarkan tanggal terbaru
        $daftarLaporan = $query->orderByRaw("CASE WHEN status_laporan = 'menunggu' THEN 1 ELSE 2 END")
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Statistik ringkasan kartu metrik
        $totalSemua = LaporanUsaha::count();
        $totalMenunggu = LaporanUsaha::menunggu()->count();
        $totalDisetujui = LaporanUsaha::disetujui()->count();
        $totalDitolak = LaporanUsaha::where('status_laporan', 'ditolak')->count();

        return view('admin.laporan.laporan', compact(
            'daftarLaporan',
            'totalSemua',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak'
        ));
    }

    /**
     * Menyetujui laporan verifikasi masyarakat dan secara opsional memutakhirkan status usaha terkait.
     */
    public function setujui(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $laporan = LaporanUsaha::with('usahaPariwisata')->findOrFail($id);

        if ($laporan->status_laporan !== 'menunggu') {
            return redirect()->route('admin.notifikasi.index')
                ->with('info', 'Laporan ini sudah diproses sebelumnya.');
        }

        $laporan->status_laporan = 'disetujui';
        $laporan->catatan_admin = $request->filled('catatan_admin') ? trim($request->catatan_admin) : 'Laporan telah diverifikasi dan dinyatakan valid oleh administrator.';
        $laporan->tanggal_verifikasi = now();
        $laporan->save();

        $perluSinkronKlaster = false;

        // Pemutakhiran otomatis status operasional usaha jika dicentang
        if ($request->boolean('update_status_usaha') && $laporan->usahaPariwisata) {
            $usaha = $laporan->usahaPariwisata;
            $statusBaru = match ($laporan->tipe_laporan) {
                'tutup_permanen' => 'Tutup Permanen',
                'tutup_sementara' => 'Tutup Sementara',
                default => null,
            };

            if ($statusBaru !== null && $usaha->status_operasional !== $statusBaru) {
                $usaha->status_operasional = $statusBaru;
                $usaha->save();
                $perluSinkronKlaster = $usaha->status_spasial === 'verified';
            }
        }

        if ($perluSinkronKlaster) {
            $this->konfigurasiKlasterService->sinkronkanKonfigurasiAktif();
        }

        return redirect()->route('admin.notifikasi.index')
            ->with('success', "Laporan dari {$laporan->nama_pelapor} untuk '{$laporan->usahaPariwisata?->nama_proyek}' berhasil disetujui.");
    }

    /**
     * Menolak laporan masyarakat yang tidak valid dengan menyertakan alasan.
     */
    public function tolak(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ], [
            'catatan_admin.required' => 'Wajib menyertakan alasan penolakan laporan untuk catatan pengawasan.',
            'catatan_admin.max' => 'Catatan penolakan maksimal 500 karakter.',
        ]);

        $laporan = LaporanUsaha::with('usahaPariwisata')->findOrFail($id);

        $laporan->status_laporan = 'ditolak';
        $laporan->catatan_admin = trim($request->catatan_admin);
        $laporan->tanggal_verifikasi = now();
        $laporan->save();

        return redirect()->route('admin.notifikasi.index')
            ->with('info', "Laporan dari {$laporan->nama_pelapor} telah ditolak dengan catatan verifikasi.");
    }

    /**
     * Menghapus catatan laporan dari basis data.
     */
    public function destroy(int $id): RedirectResponse
    {
        $laporan = LaporanUsaha::findOrFail($id);
        $nama = $laporan->nama_pelapor;
        $laporan->delete();

        return redirect()->route('admin.notifikasi.index')
            ->with('success', "Laporan dari {$nama} berhasil dihapus dari sistem.");
    }
}

