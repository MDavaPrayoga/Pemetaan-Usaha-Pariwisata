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

        // 4. Filter status operasional lapangan (hanya 3 status resmi: Buka, Tutup Sementara, Tutup Permanen)
        if ($request->filled('status_operasional') && in_array($request->status_operasional, ['Buka', 'Tutup Sementara', 'Tutup Permanen'])) {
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

        // 8. Menghitung ringkasan statistik untuk kartu metrik atas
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
            'tanggal_pengajuan' => 'nullable|string|max:50',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status_operasional' => 'required|in:Buka,Tutup Sementara,Tutup Permanen',
        ], [
            'nib.required' => 'Nomor Induk Berusaha (NIB) wajib diisi.',
            'nama_proyek.required' => 'Nama Usaha / Proyek wajib diisi.',
            'id_kbli.required' => 'Kategori KBLI wajib dipilih.',
            'id_kecamatan.required' => 'Wilayah Kecamatan wajib dipilih.',
            'status_operasional.required' => 'Status operasional lapangan wajib dipilih.',
        ]);

        $validated['nama_perusahaan'] = $validated['nama_perusahaan'] ?: $validated['nama_proyek'];
        $validated['sumber_data'] = 'Input Mandiri Administrator Dinas';
        $validated['tanggal_pengajuan'] = $validated['tanggal_pengajuan'] ?: date('Y-m-d');

        // Tentukan status spasial otomatis berdasarkan kelengkapan koordinat
        if (!empty($validated['latitude']) && !empty($validated['longitude'])) {
            $validated['status_spasial'] = 'verified';
        } else {
            $validated['status_spasial'] = 'unverified';
            $validated['latitude'] = null;
            $validated['longitude'] = null;
        }

        UsahaPariwisata::create($validated);

        return redirect()->route('admin.usaha.index')->with('success', "Tempat usaha '{$validated['nama_proyek']}' berhasil didaftarkan ke sistem.");
    }

    /**
     * Memperbarui detail profil lengkap usaha pariwisata.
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
            'tanggal_pengajuan' => 'nullable|string|max:50',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status_operasional' => 'required|in:Buka,Tutup Sementara,Tutup Permanen',
        ]);

        $validated['nama_perusahaan'] = $validated['nama_perusahaan'] ?: $validated['nama_proyek'];

        // Tentukan status spasial otomatis berdasarkan kelengkapan koordinat
        if (!empty($validated['latitude']) && !empty($validated['longitude'])) {
            $validated['status_spasial'] = 'verified';
        } else {
            $validated['status_spasial'] = 'unverified';
            $validated['latitude'] = null;
            $validated['longitude'] = null;
        }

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
            'status_operasional' => 'required|in:Buka,Tutup Sementara,Tutup Permanen',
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

    /**
     * Mengunduh berkas template CSV standar untuk import data usaha pariwisata.
     */
    public function unduhTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_data_usaha_pariwisata.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            // Menulis BOM UTF-8 agar karakter bahasa Indonesia terbaca sempurna di Microsoft Excel
            fputs($file, "\xEF\xBB\xBF");

            // Header kolom
            fputcsv($file, [
                'nib',
                'nama_proyek',
                'nama_perusahaan',
                'kode_kbli',
                'nama_kecamatan',
                'kelurahan',
                'alamat',
                'skala_usaha',
                'uraian_risiko',
                'tki',
                'tanggal_pengajuan',
                'latitude',
                'longitude',
                'status_operasional',
            ]);

            // Contoh baris 1 (Sudah berkoordinat / Verified)
            fputcsv($file, [
                '1234567890123',
                'Restoran Sriwijaya Rasa',
                'PT Sriwijaya Rasa Kuliner',
                '56101',
                'Ilir Barat I',
                'Lorok Pakjo',
                'Jl. Angkatan 45 No. 12',
                'Usaha Kecil',
                'Rendah',
                '15',
                '2026-01-15',
                '-2.97864200',
                '104.74312000',
                'Buka',
            ]);

            // Contoh baris 2 (Antrean tanpa titik / Unverified)
            fputcsv($file, [
                '9876543210987',
                'Kafe Kopi Ampera',
                'CV Kopi Mandiri Palembang',
                '56303',
                'Ilir Timur I',
                '20 Ilir D. I',
                'Jl. Jenderal Sudirman No. 88',
                'Usaha Mikro',
                'Rendah',
                '5',
                '2026-02-10',
                '',
                '',
                'Buka',
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Memproses berkas impor CSV data usaha baru dengan pemilahan otomatis verified vs unverified.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file_import' => 'required|file|mimes:csv,txt|max:10240',
        ], [
            'file_import.required' => 'Pilih berkas CSV template yang akan diimpor.',
            'file_import.mimes' => 'Format berkas harus berupa CSV (.csv).',
            'file_import.max' => 'Ukuran berkas maksimal adalah 10 MB.',
        ]);

        $file = $request->file('file_import');
        $handle = fopen($file->getRealPath(), 'r');

        // Lewati BOM UTF-8 jika ada
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        // Baca baris header
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return redirect()->back()->with('error', 'Berkas CSV kosong atau tidak memiliki header.');
        }

        // Normalisasi nama kolom header
        $header = array_map(function ($col) {
            return strtolower(trim(preg_replace('/[^a-zA-Z0-9_]/', '', str_replace(' ', '_', $col))));
        }, $header);

        // Cache KBLI dan Kecamatan untuk lookup cepat
        $kbliMapByCode = Kbli::pluck('id_kbli', 'kode_kbli')->toArray();
        $kbliMapByTitle = [];
        foreach (Kbli::all() as $k) {
            $kbliMapByTitle[strtolower(trim($k->judul_kbli))] = $k->id_kbli;
        }

        $kecamatanMap = [];
        foreach (Kecamatan::all() as $kec) {
            $kecamatanMap[strtolower(trim($kec->nama_kecamatan))] = $kec->id_kecamatan;
        }

        $defaultKbliId = Kbli::first()->id_kbli ?? 1;
        $defaultKecamatanId = Kecamatan::first()->id_kecamatan ?? 1;

        $countTotal = 0;
        $countVerified = 0;
        $countUnverified = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (empty(array_filter($row))) {
                continue; // Lewati baris kosong
            }

            $data = array_combine(array_slice($header, 0, count($row)), $row);

            $nib = trim($data['nib'] ?? '0');
            $namaProyek = trim($data['nama_proyek'] ?? ($data['nama_usaha'] ?? 'Usaha Tanpa Nama'));
            $namaPerusahaan = trim($data['nama_perusahaan'] ?? $namaProyek);

            // Lookup KBLI
            $kodeKbli = trim($data['kode_kbli'] ?? ($data['kbli'] ?? ''));
            $idKbli = $kbliMapByCode[$kodeKbli] ?? ($kbliMapByTitle[strtolower($kodeKbli)] ?? $defaultKbliId);

            // Lookup Kecamatan
            $namaKec = strtolower(trim($data['nama_kecamatan'] ?? ($data['kecamatan'] ?? '')));
            $idKecamatan = $kecamatanMap[$namaKec] ?? $defaultKecamatanId;

            $kelurahan = trim($data['kelurahan'] ?? '');
            $alamat = trim($data['alamat'] ?? '');
            $skalaUsaha = trim($data['skala_usaha'] ?? 'Usaha Mikro');
            $uraianRisiko = trim($data['uraian_risiko'] ?? 'Rendah');
            $tki = (int) ($data['tki'] ?? 0);
            $tanggalPengajuan = trim($data['tanggal_pengajuan'] ?? date('Y-m-d'));

            // Status operasional (hanya 3 status resmi)
            $statusOp = trim($data['status_operasional'] ?? 'Buka');
            if (!in_array($statusOp, ['Buka', 'Tutup Sementara', 'Tutup Permanen'])) {
                $statusOp = 'Buka';
            }

            // Koordinat Spasial
            $lat = !empty($data['latitude']) && is_numeric($data['latitude']) ? (float) $data['latitude'] : null;
            $lng = !empty($data['longitude']) && is_numeric($data['longitude']) ? (float) $data['longitude'] : null;

            if ($lat !== null && $lng !== null && $lat != 0 && $lng != 0) {
                $statusSpasial = 'verified';
                $countVerified++;
            } else {
                $statusSpasial = 'unverified';
                $lat = null;
                $lng = null;
                $countUnverified++;
            }

            UsahaPariwisata::create([
                'id_kbli' => $idKbli,
                'id_kecamatan' => $idKecamatan,
                'nib' => $nib ?: '0',
                'nama_perusahaan' => $namaPerusahaan,
                'nama_proyek' => $namaProyek,
                'skala_usaha' => $skalaUsaha,
                'uraian_risiko' => $uraianRisiko,
                'alamat' => $alamat,
                'kelurahan' => $kelurahan,
                'tki' => $tki,
                'tanggal_pengajuan' => $tanggalPengajuan,
                'latitude' => $lat,
                'longitude' => $lng,
                'status_spasial' => $statusSpasial,
                'status_operasional' => $statusOp,
                'sumber_data' => 'Impor Berkas Excel Administrator',
            ]);

            $countTotal++;
        }

        fclose($handle);

        return redirect()->route('admin.usaha.index')->with('success', "Berhasil mengimpor {$countTotal} data perizinan ({$countVerified} berkoordinat GPS terverifikasi, {$countUnverified} antrean belum berkoordinat).");
    }
}
