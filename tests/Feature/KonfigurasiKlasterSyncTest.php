<?php

namespace Tests\Feature;

use App\Models\AnggotaKlaster;
use App\Models\KonfigurasiKlaster;
use App\Models\LaporanUsaha;
use App\Models\UsahaPariwisata;
use App\Models\User;
use App\Services\KonfigurasiKlasterService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class KonfigurasiKlasterSyncTest extends TestCase
{
    private User $admin;
    private User $pimpinan;
    private int $idKbli;
    private int $idKecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->buatSkemaUji();

        $this->admin = User::create([
            'username' => 'admin_test',
            'password' => Hash::make('secret'),
            'nama_lengkap' => 'Administrator Uji',
            'role' => 'admin',
        ]);

        $this->pimpinan = User::create([
            'username' => 'pimpinan_test',
            'password' => Hash::make('secret'),
            'nama_lengkap' => 'Kepala Dinas Uji',
            'role' => 'pimpinan',
        ]);

        $this->idKbli = DB::table('kbli')->insertGetId([
            'kode_kbli' => '55110',
            'judul_kbli' => 'Hotel Bintang',
        ]);

        $this->idKecamatan = DB::table('kecamatan')->insertGetId([
            'nama_kecamatan' => 'Ilir Barat I',
        ]);
    }

    private function buatSkemaUji(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('nama_lengkap');
            $table->string('nip')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('role')->default('admin');
            $table->timestamps();
        });

        Schema::create('kbli', function (Blueprint $table) {
            $table->increments('id_kbli');
            $table->string('kode_kbli')->unique();
            $table->string('judul_kbli');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('kecamatan', function (Blueprint $table) {
            $table->increments('id_kecamatan');
            $table->string('nama_kecamatan')->unique();
            $table->text('geojson_polygon')->nullable();
            $table->timestamps();
        });

        Schema::create('usaha_pariwisata', function (Blueprint $table) {
            $table->increments('id_usaha');
            $table->unsignedInteger('id_kbli');
            $table->unsignedInteger('id_kecamatan');
            $table->string('nib');
            $table->string('nama_perusahaan');
            $table->string('jenis_perusahaan')->nullable();
            $table->string('status_penanaman_modal')->nullable();
            $table->string('nama_proyek');
            $table->string('jenis_proyek')->nullable();
            $table->string('skala_usaha')->nullable();
            $table->string('uraian_risiko')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kelurahan')->nullable();
            $table->integer('tki')->nullable()->default(0);
            $table->string('tanggal_pengajuan')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('status_spasial')->default('unverified');
            $table->string('status_operasional')->nullable();
            $table->string('sumber_data')->default('DPMPTSP Kota Palembang');
            $table->timestamps();
        });

        Schema::create('konfigurasi_klaster', function (Blueprint $table) {
            $table->increments('id_konfigurasi');
            $table->unsignedInteger('id_user');
            $table->string('nama_konfigurasi');
            $table->decimal('parameter_eps', 8, 2);
            $table->integer('parameter_minpts');
            $table->string('cakupan_data')->default('buka_saja');
            $table->integer('total_cluster')->default(0);
            $table->integer('total_noise')->default(0);
            $table->decimal('silhouette_score', 4, 3)->nullable();
            $table->integer('execution_time_ms')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('anggota_klaster', function (Blueprint $table) {
            $table->increments('id_anggota');
            $table->unsignedInteger('id_konfigurasi');
            $table->unsignedInteger('id_usaha');
            $table->integer('cluster_label');
            $table->string('tipe_titik');
            $table->unique(['id_konfigurasi', 'id_usaha']);
        });

        Schema::create('laporan_usaha', function (Blueprint $table) {
            $table->increments('id_laporan');
            $table->unsignedInteger('id_usaha');
            $table->string('nama_pelapor');
            $table->string('kontak_pelapor')->nullable();
            $table->string('tipe_laporan');
            $table->text('deskripsi_laporan');
            $table->string('status_laporan')->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    private function buatUsahaVerified(string $nama, float $lat, float $lng, string $statusOp = 'Buka'): UsahaPariwisata
    {
        return UsahaPariwisata::create([
            'id_kbli' => $this->idKbli,
            'id_kecamatan' => $this->idKecamatan,
            'nib' => '1234567890123',
            'nama_perusahaan' => $nama,
            'nama_proyek' => $nama,
            'latitude' => $lat,
            'longitude' => $lng,
            'status_spasial' => 'verified',
            'status_operasional' => $statusOp,
        ]);
    }

    private function aktifkanKonfigurasiAwal(): KonfigurasiKlaster
    {
        // Dua titik sangat rapat di Sentra A (Eps=200m, MinPts=3 -> butuh 1 titik lagi agar jadi sentra)
        $this->buatUsahaVerified('Hotel A1', -2.99000, 104.76000);
        $this->buatUsahaVerified('Hotel A2', -2.99010, 104.76010);

        $response = $this->actingAs($this->pimpinan)
            ->postJson(route('pimpinan.klaster.kunci'), [
                'parameter_eps' => 200,
                'parameter_minpts' => 3,
                'cakupan_data' => 'buka_saja',
                'nama_konfigurasi' => 'SK Sentra Uji Resmi',
            ]);

        $response->assertOk()->assertJsonPath('success', true);

        return KonfigurasiKlaster::where('is_active', true)->firstOrFail();
    }

    public function test_sinkronisasi_mengembalikan_null_jika_belum_ada_konfigurasi_aktif(): void
    {
        $service = app(KonfigurasiKlasterService::class);
        $this->assertNull($service->sinkronkanKonfigurasiAktif());
    }

    public function test_store_dan_hapus_usaha_verified_otomatis_menyinkronkan_sentra_aktif(): void
    {
        $konfig = $this->aktifkanKonfigurasiAwal();
        $this->assertSame(0, $konfig->total_cluster);
        $this->assertSame(2, $konfig->total_noise);

        // Tambah titik ke-3 di radius < 200m melalui AdminUsahaController::store -> otomatis membentuk 1 sentra
        $this->actingAs($this->admin)
            ->post(route('admin.usaha.store'), [
                'nib' => '9988776655443',
                'nama_proyek' => 'Hotel A3 Baru',
                'id_kbli' => $this->idKbli,
                'id_kecamatan' => $this->idKecamatan,
                'latitude' => -2.99015,
                'longitude' => 104.76015,
                'status_operasional' => 'Buka',
            ])
            ->assertRedirect(route('admin.usaha.index'));

        $konfigSetelahStore = $konfig->fresh();
        $this->assertSame('SK Sentra Uji Resmi', $konfigSetelahStore->nama_konfigurasi);
        $this->assertSame($this->pimpinan->id_user, $konfigSetelahStore->id_user);
        $this->assertSame(1, $konfigSetelahStore->total_cluster);
        $this->assertSame(0, $konfigSetelahStore->total_noise);
        $this->assertSame(3, AnggotaKlaster::where('id_konfigurasi', $konfig->id_konfigurasi)->where('cluster_label', '>', 0)->count());

        // Hapus titik ke-3 -> sentra kembali bubar (0 cluster, 2 noise)
        $usahaKetiga = UsahaPariwisata::where('nama_proyek', 'Hotel A3 Baru')->firstOrFail();
        $this->actingAs($this->admin)
            ->delete(route('admin.usaha.destroy', $usahaKetiga->id_usaha))
            ->assertRedirect();

        $konfigSetelahHapus = $konfig->fresh();
        $this->assertSame(0, $konfigSetelahHapus->total_cluster);
        $this->assertSame(2, $konfigSetelahHapus->total_noise);
        $this->assertSame(2, AnggotaKlaster::where('id_konfigurasi', $konfig->id_konfigurasi)->count());
    }

    public function test_update_koordinat_dan_update_status_otomatis_menyinkronkan_sentra_aktif(): void
    {
        $konfig = $this->aktifkanKonfigurasiAwal();

        // Buat usaha belum terverifikasi koordinatnya
        $usahaUnverified = UsahaPariwisata::create([
            'id_kbli' => $this->idKbli,
            'id_kecamatan' => $this->idKecamatan,
            'nib' => '5544332211009',
            'nama_perusahaan' => 'Hotel A3 Unverified',
            'nama_proyek' => 'Hotel A3 Unverified',
            'status_spasial' => 'unverified',
            'status_operasional' => 'Buka',
        ]);

        // Verifikasi koordinat melalui updateKoordinat -> langsung terbentuk 1 sentra
        $this->actingAs($this->admin)
            ->postJson(route('admin.usaha.update-koordinat', $usahaUnverified->id_usaha), [
                'latitude' => -2.99018,
                'longitude' => 104.76018,
                'status_operasional' => 'Buka',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSame(1, $konfig->fresh()->total_cluster);

        // Ubah status operasional menjadi Tutup Permanen via update -> sentra keluar dari cakupan buka_saja
        $this->actingAs($this->admin)
            ->put(route('admin.usaha.update', $usahaUnverified->id_usaha), [
                'nib' => '5544332211009',
                'nama_proyek' => 'Hotel A3 Unverified',
                'id_kbli' => $this->idKbli,
                'id_kecamatan' => $this->idKecamatan,
                'latitude' => -2.99018,
                'longitude' => 104.76018,
                'status_operasional' => 'Tutup Permanen',
            ])
            ->assertRedirect(route('admin.usaha.index'));

        $konfigSetelahTutup = $konfig->fresh();
        $this->assertSame(0, $konfigSetelahTutup->total_cluster);
        $this->assertSame(2, $konfigSetelahTutup->total_noise);
    }

    public function test_import_csv_dan_setujui_laporan_otomatis_menyinkronkan_sentra_aktif(): void
    {
        $konfig = $this->aktifkanKonfigurasiAwal();

        // Import CSV dengan 1 usaha verified di sekitar sentra A
        $csvContent = "nib,nama_proyek,kode_kbli,nama_kecamatan,latitude,longitude,status_operasional\n"
            . "7766554433221,Hotel A3 Import,55110,Ilir Barat I,-2.99012,104.76012,Buka\n";

        $csvFile = UploadedFile::fake()->createWithContent('import_usaha.csv', $csvContent);

        $this->actingAs($this->admin)
            ->post(route('admin.usaha.import'), [
                'file_import' => $csvFile,
            ])
            ->assertRedirect(route('admin.usaha.index'));

        $this->assertSame(1, $konfig->fresh()->total_cluster);
        $this->assertSame(3, AnggotaKlaster::where('id_konfigurasi', $konfig->id_konfigurasi)->where('cluster_label', '>', 0)->count());

        // Buat laporan warga tutup_permanen untuk Hotel A3 Import dan setujui dengan pemutakhiran status usaha
        $usahaImport = UsahaPariwisata::where('nama_proyek', 'Hotel A3 Import')->firstOrFail();
        $laporan = LaporanUsaha::create([
            'id_usaha' => $usahaImport->id_usaha,
            'nama_pelapor' => 'Warga Pengawas',
            'tipe_laporan' => 'tutup_permanen',
            'deskripsi_laporan' => 'Sudah tutup permanen di lapangan.',
            'status_laporan' => 'menunggu',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.notifikasi.setujui', $laporan->id_laporan), [
                'update_status_usaha' => '1',
                'catatan_admin' => 'Terverifikasi tutup permanen.',
            ])
            ->assertRedirect(route('admin.notifikasi.index'));

        $konfigSetelahLaporan = $konfig->fresh();
        $this->assertSame('Tutup Permanen', $usahaImport->fresh()->status_operasional);
        $this->assertSame(0, $konfigSetelahLaporan->total_cluster);
        $this->assertSame(2, $konfigSetelahLaporan->total_noise);
    }

    public function test_tampilan_dashboard_klaster_dan_zonasi_merender_angka_dinamis(): void
    {
        $this->aktifkanKonfigurasiAwal();

        // Tambah 1 usaha unverified dan 1 usaha verified Tutup Permanen agar semua insight dashboard terisi dinamis
        UsahaPariwisata::create([
            'id_kbli' => $this->idKbli,
            'id_kecamatan' => $this->idKecamatan,
            'nib' => '1112223334445',
            'nama_perusahaan' => 'Hotel Antrean Uji',
            'nama_proyek' => 'Hotel Antrean Uji',
            'status_spasial' => 'unverified',
            'status_operasional' => 'Buka',
        ]);
        $this->buatUsahaVerified('Hotel Tutup Uji', -2.99100, 104.76100, 'Tutup Permanen');

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('1 dari 1 Kecamatan', false)
            ->assertSee('~1 Izin Usaha', false)
            ->assertSee('Ilir Barat I (1)', false)
            ->assertSee('Hotel Bintang tertinggal 25,0%', false)
            ->assertSee('Hotel Bintang (1) paling rentan', false)
            ->assertSee('kotapalembang.png', false)
            ->assertSee('Jalan Gubernur H.A. Bastari', false)
            ->assertSee('Laporan Pemetaan &amp; Situasi Perizinan Usaha Pariwisata', false)
            ->assertDontSee('Nomor Dokumen:', false)
            ->assertDontSee('~77 Izin Usaha')
            ->assertDontSee('Ilir Barat I (220)')
            ->assertDontSee('Biro Wisata tertinggal 66,9%')
            ->assertDontSee('Restoran (66)');

        $this->actingAs($this->pimpinan)
            ->get(route('pimpinan.dashboard'))
            ->assertOk()
            ->assertSee('1 dari 1 Kecamatan', false)
            ->assertSee('Hotel Bintang tertinggal 25,0%', false)
            ->assertSee('Hotel Bintang (1) paling rentan', false)
            ->assertSee('kotapalembang.png', false)
            ->assertSee('Gedung Mall Pelayanan Publik', false)
            ->assertDontSee('Nomor Dokumen:', false);

        $this->actingAs($this->pimpinan)
            ->get(route('pimpinan.klaster.index'))
            ->assertOk()
            ->assertSee('0 Sentra', false)
            ->assertDontSee('52 Sentra', false);

        $this->get(route('peta.zonasi'))
            ->assertOk()
            ->assertSee('200m (Resmi)', false)
            ->assertSee('3 (Resmi)', false)
            ->assertSee('id="btn-lokasi-saya"', false)
            ->assertSee('id="panel-kepadatan-lokasi"', false)
            ->assertDontSee('300m (Resmi)', false);

        $this->get(route('peta.sebaran'))
            ->assertOk()
            ->assertSee('id="btn-lokasi-saya"', false)
            ->assertSee('id="panel-kepadatan-lokasi"', false)
            ->assertSee('data-pct="100"', false)
            ->assertSee('Semua Kecamatan (1)', false);

        $this->actingAs($this->admin)
            ->get(route('admin.usaha.index'))
            ->assertOk()
            ->assertDontSee('Terapkan Filter', false);

        $this->actingAs($this->admin)
            ->get(route('admin.notifikasi.index'))
            ->assertOk()
            ->assertSee('id="filter-laporan-form"', false)
            ->assertSee('id="laporan-table-container"', false)
            ->assertDontSee('Terapkan Filter', false);

        $this->actingAs($this->admin)
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('id="filter-pengguna-form"', false)
            ->assertSee('id="pengguna-table-container"', false);
    }
}
