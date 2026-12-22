<?php

namespace Tests\Feature;

use App\Models\LaporanUsaha;
use App\Models\UsahaPariwisata;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PriorityTwoFixesTest extends TestCase
{
    private User $admin;
    private int $idKbli;
    private int $idKecamatan;
    private int $idUsahaVerified;
    private int $idUsahaUnverified;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('nama_lengkap');
            $table->string('nip')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('role')->default('admin');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('kbli', function (Blueprint $table) {
            $table->increments('id_kbli');
            $table->string('kode_kbli', 10)->unique();
            $table->string('judul_kbli', 150);
            $table->timestamps();
        });

        Schema::create('kecamatan', function (Blueprint $table) {
            $table->increments('id_kecamatan');
            $table->string('nama_kecamatan', 100)->unique();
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
        });

        Schema::create('laporan_usaha', function (Blueprint $table) {
            $table->increments('id_laporan');
            $table->unsignedInteger('id_usaha');
            $table->string('nama_pelapor');
            $table->string('kontak_pelapor')->nullable();
            $table->string('tipe_laporan');
            $table->text('deskripsi_laporan')->nullable();
            $table->string('status_laporan')->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });

        $this->admin = User::create([
            'username' => 'admin_p2',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Admin P2',
            'role' => 'admin',
        ]);

        $this->idKbli = DB::table('kbli')->insertGetId([
            'kode_kbli' => '55110',
            'judul_kbli' => 'Hotel Bintang',
        ]);

        $this->idKecamatan = DB::table('kecamatan')->insertGetId([
            'nama_kecamatan' => 'Ilir Timur I',
        ]);

        $this->idUsahaVerified = DB::table('usaha_pariwisata')->insertGetId([
            'id_kbli' => $this->idKbli,
            'id_kecamatan' => $this->idKecamatan,
            'nib' => '1111111111111',
            'nama_perusahaan' => 'Hotel Valid',
            'nama_proyek' => 'Hotel Valid',
            'latitude' => -2.99000,
            'longitude' => 104.76000,
            'status_spasial' => 'verified',
            'status_operasional' => 'Buka',
        ]);

        $this->idUsahaUnverified = DB::table('usaha_pariwisata')->insertGetId([
            'id_kbli' => $this->idKbli,
            'id_kecamatan' => $this->idKecamatan,
            'nib' => '2222222222222',
            'nama_perusahaan' => 'Hotel Antrean',
            'nama_proyek' => 'Hotel Antrean',
            'status_spasial' => 'unverified',
            'status_operasional' => 'Buka',
        ]);
    }

    public function test_import_lewati_baris_master_tidak_dikenali_dan_status_case_insensitive(): void
    {
        $csvContent = "nib,nama_proyek,kode_kbli,nama_kecamatan,latitude,longitude,status_operasional\n"
            . "3333333333333,Usaha Valid Tutup,55110,Ilir Timur I,-2.99100,104.76100,tutup permanen\n"
            . "4444444444444,Usaha KBLI Salah,99999,Ilir Timur I,-2.99100,104.76100,Buka\n"
            . "5555555555555,Usaha Kec Salah,55110,Kecamatan Khayalan,-2.99100,104.76100,Buka\n";

        $csvFile = UploadedFile::fake()->createWithContent('import_p2.csv', $csvContent);

        $this->actingAs($this->admin)
            ->post(route('admin.usaha.import'), ['file_import' => $csvFile])
            ->assertRedirect(route('admin.usaha.index'))
            ->assertSessionHas('success', fn ($msg) => str_contains($msg, '2 baris dilewati'));

        $this->assertDatabaseHas('usaha_pariwisata', [
            'nama_proyek' => 'Usaha Valid Tutup',
            'status_operasional' => 'Tutup Permanen',
        ]);
        $this->assertDatabaseMissing('usaha_pariwisata', ['nama_proyek' => 'Usaha KBLI Salah']);
        $this->assertDatabaseMissing('usaha_pariwisata', ['nama_proyek' => 'Usaha Kec Salah']);
    }

    public function test_store_usaha_menolak_koordinat_hanya_sebelah(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.usaha.store'), [
                'nib' => '6666666666666',
                'nama_proyek' => 'Usaha Setengah Koordinat',
                'id_kbli' => $this->idKbli,
                'id_kecamatan' => $this->idKecamatan,
                'latitude' => -2.99000,
                'status_operasional' => 'Buka',
            ])
            ->assertSessionHasErrors('longitude');
    }

    public function test_setujui_laporan_menolak_proses_ulang(): void
    {
        $laporan = LaporanUsaha::create([
            'id_usaha' => $this->idUsahaVerified,
            'nama_pelapor' => 'Warga',
            'tipe_laporan' => 'tutup_permanen',
            'deskripsi_laporan' => 'Tutup.',
            'status_laporan' => 'disetujui',
            'catatan_admin' => 'Catatan awal.',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.notifikasi.setujui', $laporan->id_laporan), [
                'catatan_admin' => 'Timpa catatan',
            ])
            ->assertRedirect(route('admin.notifikasi.index'))
            ->assertSessionHas('info');

        $this->assertSame('Catatan awal.', $laporan->fresh()->catatan_admin);
    }

    public function test_laporan_warga_menolak_usaha_unverified_dan_validasi_beranda(): void
    {
        $this->postJson(route('api.laporan.kirim'), [
            'id_usaha' => $this->idUsahaUnverified,
            'nama_pelapor' => 'Warga',
            'tipe_laporan' => 'tutup_permanen',
            'deskripsi_laporan' => 'Test unverified.',
        ])->assertStatus(422)->assertJsonValidationErrors('id_usaha');

        $this->getJson(route('api.beranda.cari', ['status_operasional' => 'acak']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('status_operasional');
    }
}
