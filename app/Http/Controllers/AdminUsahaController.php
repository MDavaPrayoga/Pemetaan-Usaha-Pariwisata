<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\UsahaPariwisata;
use App\Models\Kbli;
use App\Models\Kecamatan;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Builder;

class AdminUsahaController extends Controller
{
    /**
     * Menampilkan tabel kelola 2.809 data usaha pariwisata dengan filter terpadu dan pencarian cerdas.
     */
    public function index(Request $request): View
    {
        // 1. Menyiapkan query dasar dengan memuat relasi tabel KBLI dan Kecamatan
        $query = UsahaPariwisata::with(['kbli', 'kecamatan']);

        // 2. Filter pencarian kata kunci (nama proyek, nama perusahaan, NIB, atau alamat jalan)
        if ($request->filled('cari')) {
            $kataKunci = trim($request->input('cari'));
            $query->where(function (Builder $q) use ($kataKunci) {
                $q->where('nama_proyek', 'like', "%{$kataKunci}%")
                  ->orWhere('nama_perusahaan', 'like', "%{$kataKunci}%")
                  ->orWhere('nib', 'like', "%{$kataKunci}%")
                  ->orWhere('alamat', 'like', "%{$kataKunci}%");
            });
        }

        // 3. Filter status spasial (verified / unverified)
        if ($request->filled('status_spasial') && in_array($request->status_spasial, ['verified', 'unverified'])) {
            $query->where('status_spasial', $request->status_spasial);
        }

        // 4. Filter status operasional lapangan (Buka, Tutup Permanen, Tutup Sementara)
        if ($request->filled('status_operasional') && in_array($request->status_operasional, ['Buka', 'Tutup Permanen', 'Tutup Sementara'])) {
            $query->where('status_operasional', $request->status_operasional);
        }

        // 5. Filter berdasarkan kategori KBLI
        if ($request->filled('id_kbli')) {
            $query->where('id_kbli', $request->id_kbli);
        }

        // 6. Filter berdasarkan wilayah kecamatan
        if ($request->filled('id_kecamatan')) {
            $query->where('id_kecamatan', $request->id_kecamatan);
        }

        // 7. Mengambil data dengan paginasi 20 baris per halaman dan mempertahankan parameter URL
        $daftarUsaha = $query->orderBy('id_usaha', 'desc')->paginate(20)->withQueryString();

        // 8. Menghitung ringkasan statistik untuk kartu dashboard atas
        $totalSemua = UsahaPariwisata::count();
        $totalVerified = UsahaPariwisata::verified()->count();
        $totalUnverified = UsahaPariwisata::unverified()->count();
        $totalBuka = UsahaPariwisata::buka()->count();

        // 9. Mengambil master data untuk dropdown filter
        $daftarKbli = Kbli::orderBy('judul_kbli', 'asc')->get();
        $daftarKecamatan = Kecamatan::orderBy('nama_kecamatan', 'asc')->get();

        // 10. Mengembalikan tampilan view admin usaha
        return view('admin.usaha.datausaha', compact(
            'daftarUsaha',
            'totalSemua',
            'totalVerified',
            'totalUnverified',
            'totalBuka',
            'daftarKbli',
            'daftarKecamatan'
        ));
    }

    /**
     * Menyimpan data usaha pariwisata baru ke dalam database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nib' => 'required|string|max:30',
            'nama_proyek' => 'required|string|max:255',
            'nama_perusahaan' => 'nullable|string|max:255',
            'id_kbli' => 'required|exists:kbli,id_kbli',
            'id_kecamatan' => 'required|exists:kecamatan,id_kecamatan',
            'kelurahan' => 'nullable|string|max:100',
            'skala_usaha' => 'nullable|string|max:50',
            'uraian_risiko' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'tki' => 'nullable|integer|min:0',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status_operasional' => 'nullable|in:Buka,Tutup Permanen,Tutup Sementara',
        ], [
            'nib.required' => 'Nomor Induk Berusaha (NIB) wajib diisi.',
            'nama_proyek.required' => 'Nama Usaha / Proyek wajib diisi.',
            'id_kbli.required' => 'Kategori KBLI wajib dipilih.',
            'id_kecamatan.required' => 'Wilayah Kecamatan wajib dipilih.',
        ]);

        $validated['nama_perusahaan'] = $validated['nama_perusahaan'] ?: $validated['nama_proyek'];
        $validated['sumber_data'] = 'Input Mandiri Administrator Dinas';

        // Tentukan status spasial otomatis berdasarkan kelengkapan koordinat
        if (!empty($validated['latitude']) && !empty($validated['longitude'])) {
            $validated['status_spasial'] = 'verified';
            $validated['status_operasional'] = $validated['status_operasional'] ?: 'Buka';
        } else {
            $validated['status_spasial'] = 'unverified';
            $validated['latitude'] = null;
            $validated['longitude'] = null;
        }

        UsahaPariwisata::create($validated);

        return redirect()->route('admin.usaha.index')->with('success', 'Data usaha baru berhasil didaftarkan ke sistem.');
    }

    /**
     * Memperbarui detail profil usaha pariwisata.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $usaha = UsahaPariwisata::findOrFail($id);

        $validated = $request->validate([
            'nib' => 'required|string|max:30',
            'nama_proyek' => 'required|string|max:255',
            'nama_perusahaan' => 'nullable|string|max:255',
            'id_kbli' => 'required|exists:kbli,id_kbli',
            'id_kecamatan' => 'required|exists:kecamatan,id_kecamatan',
            'kelurahan' => 'nullable|string|max:100',
            'skala_usaha' => 'nullable|string|max:50',
            'uraian_risiko' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'tki' => 'nullable|integer|min:0',
            'status_operasional' => 'nullable|in:Buka,Tutup Permanen,Tutup Sementara',
        ]);

        $usaha->update($validated);

        return redirect()->back()->with('success', "Data '{$usaha->nama_usaha}' berhasil diperbarui.");
    }

    /**
     * Memverifikasi dan memutakhirkan koordinat geospasial fisik melalui Map Picker Leaflet.
     */
    public function updateKoordinat(Request $request, int $id)
    {
        $usaha = UsahaPariwisata::findOrFail($id);

        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'status_operasional' => 'required|in:Buka,Tutup Permanen,Tutup Sementara',
        ], [
            'latitude.required' => 'Titik koordinat Latitude wajib ditentukan pada peta.',
            'longitude.required' => 'Titik koordinat Longitude wajib ditentukan pada peta.',
            'status_operasional.required' => 'Status operasional lapangan wajib dipilih.',
        ]);

        $usaha->update([
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status_spasial' => 'verified',
            'status_operasional' => $validated['status_operasional'],
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Titik koordinat '{$usaha->nama_usaha}' berhasil diverifikasi dan disimpan ke sistem.",
                'data' => [
                    'id_usaha' => $usaha->id_usaha,
                    'nama' => $usaha->nama_usaha,
                    'latitude' => $usaha->latitude,
                    'longitude' => $usaha->longitude,
                    'status_spasial' => $usaha->status_spasial,
                    'status_operasional' => $usaha->status_operasional,
                ]
            ]);
        }

        return redirect()->back()->with('success', "Titik koordinat untuk '{$usaha->nama_usaha}' berhasil diverifikasi.");
    }

    /**
     * Menghapus data usaha pariwisata dari sistem.
     */
    public function destroy(int $id): RedirectResponse
    {
        $usaha = UsahaPariwisata::findOrFail($id);
        $nama = $usaha->nama_usaha;
        $usaha->delete();

        return redirect()->back()->with('success', "Data usaha '{$nama}' berhasil dihapus dari sistem.");
    }
}
