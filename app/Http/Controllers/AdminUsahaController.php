<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\UsahaPariwisata;
use App\Models\Kbli;
use App\Models\Kecamatan;
use App\Services\KonfigurasiKlasterService;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AdminUsahaController extends Controller
{
    public function __construct(protected KonfigurasiKlasterService $konfigurasiKlasterService)
    {
    }

    /**
     * Menampilkan tabel kelola 2.809 data usaha pariwisata dengan filter terpadu dan pencarian cerdas.
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        // Menyiapkan query dasar dengan memuat relasi tabel KBLI dan Kecamatan
        $query = UsahaPariwisata::with(['kbli', 'kecamatan']);

        // Filter pencarian kata kunci (nama proyek, nama perusahaan, NIB, atau alamat jalan)
        if ($request->filled('cari')) {
            $kataKunci = trim($request->input('cari'));
            $query->where(function (Builder $q) use ($kataKunci) {
                $q->where('nama_proyek', 'like', "%{$kataKunci}%")
                  ->orWhere('nama_perusahaan', 'like', "%{$kataKunci}%")
                  ->orWhere('nib', 'like', "%{$kataKunci}%")
                  ->orWhere('alamat', 'like', "%{$kataKunci}%");
            });
        }

        // Filter status spasial (verified / unverified)
        if ($request->filled('status_spasial') && in_array($request->status_spasial, ['verified', 'unverified'])) {
            $query->where('status_spasial', $request->status_spasial);
        }

        // Filter status operasional lapangan (hanya 3 status resmi: Buka, Tutup Sementara, Tutup Permanen)
        if ($request->filled('status_operasional') && in_array($request->status_operasional, ['Buka', 'Tutup Sementara', 'Tutup Permanen'])) {
            $query->where('status_operasional', $request->status_operasional);
        }

        // Filter berdasarkan kategori KBLI
        if ($request->filled('id_kbli')) {
            $query->where('id_kbli', $request->id_kbli);
        }

        // Filter berdasarkan wilayah kecamatan
        if ($request->filled('id_kecamatan')) {
            $query->where('id_kecamatan', $request->id_kecamatan);
        }

        // Mengambil data dengan paginasi 20 baris per halaman dan mempertahankan parameter URL
        $daftarUsaha = $query->orderBy('id_usaha', 'desc')->paginate(20)->withQueryString();

        // Dukungan AJAX: Mengembalikan data JSON jika diminta via Fetch API latar belakang
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $daftarUsaha->map(function ($usaha, $index) use ($daftarUsaha) {
                    return [
                        'no' => $daftarUsaha->firstItem() + $index,
                        'id_usaha' => $usaha->id_usaha,
                        'nib' => $usaha->nib,
                        'nama_proyek' => $usaha->nama_proyek,
                        'nama_perusahaan' => $usaha->nama_perusahaan,
                        'jenis_perusahaan' => $usaha->jenis_perusahaan ?: 'Perorangan',
                        'status_penanaman_modal' => $usaha->status_penanaman_modal ?: 'PMDN',
                        'jenis_proyek' => $usaha->jenis_proyek ?: 'Utama',
                        'id_kbli' => $usaha->id_kbli,
                        'judul_kbli' => $usaha->kbli?->judul_kbli ?? '-',
                        'kode_kbli' => $usaha->kbli?->kode_kbli ?? '-',
                        'sektor_kbli' => 'Kementerian Pariwisata',
                        'id_kecamatan' => $usaha->id_kecamatan,
                        'nama_kecamatan' => $usaha->kecamatan?->nama_kecamatan ?? '-',
                        'kelurahan' => $usaha->kelurahan ?? '',
                        'alamat' => $usaha->alamat ?? '',
                        'skala_usaha' => $usaha->skala_usaha ?: 'Usaha Mikro',
                        'uraian_risiko' => $usaha->uraian_risiko ?: 'Rendah',
                        'tki' => $usaha->tki ?: 0,
                        'tanggal_pengajuan' => $usaha->tanggal_pengajuan ?? '',
                        'latitude' => $usaha->latitude,
                        'longitude' => $usaha->longitude,
                        'status_spasial' => $usaha->status_spasial,
                        'status_operasional' => $usaha->status_operasional ?: 'Buka',
                        'sumber_data' => $usaha->sumber_data ?: 'DPMPTSP Kota Palembang',
                    ];
                }),
                'current_page' => $daftarUsaha->currentPage(),
                'last_page' => $daftarUsaha->lastPage(),
                'from' => $daftarUsaha->firstItem() ?? 0,
                'to' => $daftarUsaha->lastItem() ?? 0,
                'total' => $daftarUsaha->total(),
            ]);
        }

        // Menghitung ringkasan statistik untuk kartu metrik atas
        $totalSemua = UsahaPariwisata::count();
        $totalVerified = UsahaPariwisata::verified()->count();
        $totalUnverified = UsahaPariwisata::unverified()->count();
        $totalBuka = UsahaPariwisata::verified()->buka()->count();

        // Mengambil master data untuk dropdown filter
        $daftarKbli = Kbli::orderBy('judul_kbli', 'asc')->get();
        $daftarKecamatan = Kecamatan::orderBy('nama_kecamatan', 'asc')->get();

        // Mengembalikan tampilan view admin usaha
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
            'jenis_perusahaan' => 'nullable|string|max:100',
            'status_penanaman_modal' => 'nullable|string|max:50',
            'jenis_proyek' => 'nullable|string|max:50',
            'id_kbli' => 'required|exists:kbli,id_kbli',
            'id_kecamatan' => 'required|exists:kecamatan,id_kecamatan',
            'kelurahan' => 'nullable|string|max:100',
            'skala_usaha' => 'nullable|string|max:50',
            'uraian_risiko' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'tki' => 'nullable|integer|min:0',
            'tanggal_pengajuan' => 'nullable|string|max:50',
            'latitude' => 'nullable|required_with:longitude|numeric|between:-90,90',
            'longitude' => 'nullable|required_with:latitude|numeric|between:-180,180',
            'status_operasional' => 'required|in:Buka,Tutup Sementara,Tutup Permanen',
        ], [
            'nib.required' => 'Nomor Induk Berusaha (NIB) wajib diisi.',
            'nama_proyek.required' => 'Nama Usaha / Proyek wajib diisi.',
            'id_kbli.required' => 'Kategori KBLI wajib dipilih.',
            'id_kecamatan.required' => 'Wilayah Kecamatan wajib dipilih.',
            'latitude.required_with' => 'Latitude wajib diisi jika Longitude diisi.',
            'longitude.required_with' => 'Longitude wajib diisi jika Latitude diisi.',
            'status_operasional.required' => 'Status operasional lapangan wajib dipilih.',
        ]);

        $validated = $this->lengkapiAtributSpasialDanDefault($validated);
        $validated['sumber_data'] = 'Input Mandiri Administrator Dinas';

        $usaha = UsahaPariwisata::create($validated);

        if ($usaha->status_spasial === 'verified') {
            $this->konfigurasiKlasterService->sinkronkanKonfigurasiAktif();
        }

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
            'jenis_perusahaan' => 'nullable|string|max:100',
            'status_penanaman_modal' => 'nullable|string|max:50',
            'jenis_proyek' => 'nullable|string|max:50',
            'id_kbli' => 'required|exists:kbli,id_kbli',
            'id_kecamatan' => 'required|exists:kecamatan,id_kecamatan',
            'kelurahan' => 'nullable|string|max:100',
            'skala_usaha' => 'nullable|string|max:50',
            'uraian_risiko' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'tki' => 'nullable|integer|min:0',
            'tanggal_pengajuan' => 'nullable|string|max:50',
            'latitude' => 'nullable|required_with:longitude|numeric|between:-90,90',
            'longitude' => 'nullable|required_with:latitude|numeric|between:-180,180',
            'status_operasional' => 'required|in:Buka,Tutup Sementara,Tutup Permanen',
        ], [
            'latitude.required_with' => 'Latitude wajib diisi jika Longitude diisi.',
            'longitude.required_with' => 'Longitude wajib diisi jika Latitude diisi.',
        ]);

        $validated = $this->lengkapiAtributSpasialDanDefault($validated, $usaha);

        $wasVerified = $usaha->status_spasial === 'verified';
        $isNowVerified = $validated['status_spasial'] === 'verified';
        $perubahanSpasialAtauStatus = ($wasVerified || $isNowVerified)
            && (
                $wasVerified !== $isNowVerified
                || (float) $usaha->latitude !== (float) ($validated['latitude'] ?? 0)
                || (float) $usaha->longitude !== (float) ($validated['longitude'] ?? 0)
                || $usaha->status_operasional !== $validated['status_operasional']
            );

        $usaha->update($validated);

        if ($perubahanSpasialAtauStatus) {
            $this->konfigurasiKlasterService->sinkronkanKonfigurasiAktif();
        }

        return redirect()->route('admin.usaha.index')->with('success', "Informasi profil usaha '{$usaha->nama_usaha}' berhasil diperbarui.");
    }

    /**
     * Melengkapi atribut default dan status spasial (verified/unverified) dari data form usaha.
     */
    private function lengkapiAtributSpasialDanDefault(array $validated, ?UsahaPariwisata $existing = null): array
    {
        $validated['nama_perusahaan'] = ($validated['nama_perusahaan'] ?? null) ?: $validated['nama_proyek'];
        $validated['jenis_perusahaan'] = ($validated['jenis_perusahaan'] ?? null) ?: ($existing?->jenis_perusahaan ?: 'Perorangan');
        $validated['status_penanaman_modal'] = ($validated['status_penanaman_modal'] ?? null) ?: ($existing?->status_penanaman_modal ?: 'PMDN');
        $validated['jenis_proyek'] = ($validated['jenis_proyek'] ?? null) ?: ($existing?->jenis_proyek ?: 'Utama');

        if ($existing === null) {
            $validated['tanggal_pengajuan'] = ($validated['tanggal_pengajuan'] ?? null) ?: date('Y-m-d');
        }

        if (($validated['latitude'] ?? null) !== null && $validated['latitude'] !== '' && ($validated['longitude'] ?? null) !== null && $validated['longitude'] !== '') {
            $validated['status_spasial'] = 'verified';
        } else {
            $validated['status_spasial'] = 'unverified';
            $validated['latitude'] = null;
            $validated['longitude'] = null;
        }

        return $validated;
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

        $this->konfigurasiKlasterService->sinkronkanKonfigurasiAktif();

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
        $wasVerified = $usaha->status_spasial === 'verified';
        $usaha->delete();

        if ($wasVerified) {
            $this->konfigurasiKlasterService->sinkronkanKonfigurasiAktif();
        }

        return redirect()->back()->with('success', "Data usaha '{$nama}' berhasil dihapus dari sistem.");
    }

    /**
     * Mengunduh berkas template Excel (.xlsx) resmi standar dinas untuk import data usaha pariwisata.
     */
    public function unduhTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Usaha Pariwisata');

        // Header kolom standar sistem mencakup seluruh atribut perizinan DPMPTSP
        $headers = [
            'A1' => 'nib',
            'B1' => 'nama_perusahaan',
            'C1' => 'jenis_perusahaan',
            'D1' => 'status_penanaman_modal',
            'E1' => 'nama_proyek',
            'F1' => 'jenis_proyek',
            'G1' => 'kode_kbli',
            'H1' => 'judul_kbli',
            'I1' => 'nama_kecamatan',
            'J1' => 'kelurahan',
            'K1' => 'alamat',
            'L1' => 'skala_usaha',
            'M1' => 'uraian_risiko',
            'N1' => 'tki',
            'O1' => 'tanggal_pengajuan',
            'P1' => 'status_operasional',
            'Q1' => 'latitude',
            'R1' => 'longitude',
        ];

        foreach ($headers as $cell => $val) {
            $sheet->setCellValue($cell, $val);
        }

        // Styling baris 1 (Header - Ampera Maroon #8B1E2D, teks putih tebal)
        $headerRange = 'A1:R1';
        $sheet->getStyle($headerRange)->getFont()->setBold(true)->setSize(11)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle($headerRange)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF8B1E2D');
        $sheet->getStyle($headerRange)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Garis batas header tipis
        $sheet->getStyle($headerRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setARGB('FFCBD5E1');

        // Baris 2 ke bawah dibiarkan bersih (kosong) agar pengguna langsung mengisi data riil tanpa risiko data contoh fiktif terimpor

        // Penyesuaian lebar kolom otomatis
        foreach (range('A', 'R') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'template_data_usaha_pariwisata.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Memproses berkas impor Excel (.xlsx/.xls) atau CSV data usaha baru dengan pemilahan otomatis verified vs unverified.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file_import' => 'required|file|mimes:xlsx,xls,csv,txt|max:20480',
        ], [
            'file_import.required' => 'Pilih berkas Excel (.xlsx) atau CSV template yang akan diimpor.',
            'file_import.mimes' => 'Format berkas harus berupa Excel (.xlsx, .xls) atau CSV (.csv).',
            'file_import.max' => 'Ukuran berkas maksimal adalah 20 MB.',
        ]);

        $file = $request->file('file_import');

        try {
            $reader = IOFactory::createReaderForFile($file->getRealPath());
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($file->getRealPath());
            $sheet = $spreadsheet->getSheet(0); // Selalu membaca Sheet pertama (Indeks 0) secara aman
            $rows = $sheet->toArray(null, false, false, false);
        } catch (\Throwable $e) {
            Log::error('Gagal membaca berkas impor usaha', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal membaca berkas Excel/CSV. Pastikan format file valid dan tidak rusak.');
        }

        if (empty($rows) || count($rows) < 2) {
            return redirect()->back()->with('error', 'Berkas Excel kosong atau tidak memiliki baris data.');
        }

        // Normalisasi header kolom
        $rawHeader = $rows[0];
        $headerMap = [];
        foreach ($rawHeader as $index => $colName) {
            $cleaned = strtolower(trim(preg_replace('/[^a-zA-Z0-9_]/', '', str_replace(' ', '_', (string) $colName))));
            if (!empty($cleaned)) {
                $headerMap[$cleaned] = $index;
            }
        }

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

        $defaultKbliId = Kbli::first()?->id_kbli;
        $defaultKecamatanId = Kecamatan::first()?->id_kecamatan;
        if (!$defaultKbliId || !$defaultKecamatanId) {
            return redirect()->back()->with('error', 'Master data KBLI atau Kecamatan masih kosong. Lengkapi master data terlebih dahulu sebelum mengimpor.');
        }

        $countTotal = 0;
        $countVerified = 0;
        $countUnverified = 0;
        $countSkipped = 0;

        // Helper pengambil nilai sel
        $getValue = function (array $row, array $candidateKeys) use ($headerMap) {
            foreach ($candidateKeys as $key) {
                if (isset($headerMap[$key]) && isset($row[$headerMap[$key]])) {
                    $val = trim((string) $row[$headerMap[$key]]);
                    if ($val !== '') {
                        return $val;
                    }
                }
            }
            return null;
        };

        $parseKoordinat = function (?string $raw, float $min, float $max): ?float {
            if ($raw === null) {
                return null;
            }
            $normalized = str_replace(',', '.', trim($raw));
            if ($normalized === '' || !is_numeric($normalized)) {
                return null;
            }
            $val = (float) $normalized;
            if (!is_finite($val) || $val == 0.0 || $val < $min || $val > $max) {
                return null;
            }
            return $val;
        };

        try {
            DB::transaction(function () use (
                $rows,
                $getValue,
                $parseKoordinat,
                $kbliMapByCode,
                $kbliMapByTitle,
                $kecamatanMap,
                $defaultKbliId,
                $defaultKecamatanId,
                &$countTotal,
                &$countVerified,
                &$countUnverified,
                &$countSkipped
            ) {
                // Mulai pembacaan dari baris 1 (setelah header)
                for ($i = 1; $i < count($rows); $i++) {
                    $row = $rows[$i];

                    // Abaikan baris kosong total
                    $nonEmptyCells = array_filter($row, function ($val) {
                        return $val !== null && trim((string) $val) !== '';
                    });
                    if (empty($nonEmptyCells)) {
                        continue;
                    }

                    $nib = mb_substr($getValue($row, ['nib']) ?? '0', 0, 30);
                    $namaProyek = mb_substr($getValue($row, ['nama_proyek', 'nama_usaha', 'proyek']) ?? 'Usaha Pariwisata Tanpa Nama', 0, 255);

                    // Proteksi data contoh: lewati secara otomatis jika terdeteksi data dummy/contoh lama
                    if (in_array($nib, ['1234567890123', '9876543210987', '1122334455667']) || str_contains(strtolower($namaProyek), '[contoh]')) {
                        continue;
                    }

                    $namaPerusahaan = mb_substr($getValue($row, ['nama_perusahaan', 'perusahaan']) ?? $namaProyek, 0, 255);
                    $jenisPerusahaan = mb_substr($getValue($row, ['jenis_perusahaan', 'uraian_jenis_perusahaan', 'bentuk_usaha']) ?? 'Perorangan', 0, 100);
                    $statusModal = mb_substr($getValue($row, ['status_penanaman_modal', 'uraian_status_penanaman_modal', 'penanaman_modal', 'modal']) ?? 'PMDN', 0, 50);
                    $jenisProyek = mb_substr($getValue($row, ['jenis_proyek', 'uraian_jenis_proyek', 'tipe_proyek']) ?? 'Utama', 0, 50);

                    // Lookup KBLI melalui kode_kbli maupun judul_kbli (lewati baris jika tidak dikenali)
                    $kodeKbli = trim((string) ($getValue($row, ['kode_kbli', 'kbli']) ?? ''));
                    $judulKbli = strtolower(trim((string) ($getValue($row, ['judul_kbli', 'sektor', 'sektor_kbli']) ?? '')));
                    $idKbli = $kbliMapByCode[$kodeKbli]
                        ?? ($kodeKbli !== '' ? ($kbliMapByTitle[strtolower($kodeKbli)] ?? null) : null)
                        ?? ($judulKbli !== '' ? ($kbliMapByTitle[$judulKbli] ?? null) : null);

                    // Lookup Kecamatan (lewati baris jika tidak dikenali)
                    $namaKec = strtolower($getValue($row, ['nama_kecamatan', 'kecamatan']) ?? '');
                    $idKecamatan = $kecamatanMap[$namaKec] ?? null;

                    if ($idKbli === null || $idKecamatan === null) {
                        $countSkipped++;
                        continue;
                    }

                    $kelurahan = mb_substr($getValue($row, ['kelurahan']) ?? '', 0, 100);
                    $alamat = $getValue($row, ['alamat', 'alamat_lengkap']) ?? '';
                    $skalaUsaha = mb_substr($getValue($row, ['skala_usaha', 'skala']) ?? 'Usaha Mikro', 0, 50);
                    $uraianRisiko = mb_substr($getValue($row, ['uraian_risiko', 'risiko']) ?? 'Rendah', 0, 50);
                    $tki = max(0, (int) ($getValue($row, ['tki', 'tenaga_kerja']) ?? 0));
                    $tanggalPengajuan = mb_substr($getValue($row, ['tanggal_pengajuan', 'tanggal']) ?? date('Y-m-d'), 0, 50);

                    // Status operasional (case-insensitive, hanya 3 status resmi)
                    $rawStatusOp = strtolower(trim((string) ($getValue($row, ['status_operasional', 'status']) ?? 'Buka')));
                    $statusOp = match ($rawStatusOp) {
                        'tutup sementara' => 'Tutup Sementara',
                        'tutup permanen' => 'Tutup Permanen',
                        default => 'Buka',
                    };

                    // Koordinat Spasial (mendukung pemisah desimal titik maupun koma)
                    $lat = $parseKoordinat($getValue($row, ['latitude', 'lat']), -90.0, 90.0);
                    $lng = $parseKoordinat($getValue($row, ['longitude', 'long', 'lng']), -180.0, 180.0);

                    if ($lat !== null && $lng !== null) {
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
                        'jenis_perusahaan' => $jenisPerusahaan,
                        'status_penanaman_modal' => $statusModal,
                        'nama_proyek' => $namaProyek,
                        'jenis_proyek' => $jenisProyek,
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
            });
        } catch (\Throwable $e) {
            Log::error('Gagal memproses impor data usaha', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Proses impor dibatalkan agar data tidak masuk sebagian. Periksa kembali format kolom dan isi berkas Anda.');
        }

        if ($countVerified > 0) {
            $this->konfigurasiKlasterService->sinkronkanKonfigurasiAktif();
        }

        $infoSkip = $countSkipped > 0 ? " {$countSkipped} baris dilewati karena KBLI atau kecamatan tidak ditemukan di Data Master." : '';

        return redirect()->route('admin.usaha.index')->with('success', "Berhasil mengimpor {$countTotal} data perizinan dari berkas Excel ({$countVerified} berkoordinat GPS terverifikasi, {$countUnverified} antrean belum berkoordinat).{$infoSkip}");
    }
}
