<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SecurityPriorityOneTest extends TestCase
{
    private User $admin;
    private User $pimpinan;
    private int $laporanId;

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
            $table->string('nib')->default('0000000000001');
            $table->string('nama_perusahaan')->default('PT Uji');
            $table->string('nama_proyek')->default('Usaha Uji');
            $table->string('skala_usaha')->nullable()->default('Mikro');
            $table->string('uraian_risiko')->nullable()->default('Rendah');
            $table->text('alamat')->nullable();
            $table->string('tanggal_pengajuan')->nullable()->default('2024-01-01');
            $table->decimal('latitude', 10, 8)->nullable()->default(-2.99000);
            $table->decimal('longitude', 11, 8)->nullable()->default(104.76000);
            $table->string('status_spasial')->default('verified');
            $table->string('status_operasional')->nullable()->default('Buka');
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
            $table->string('nama_pelapor')->default('Warga Uji');
            $table->string('kontak_pelapor')->nullable();
            $table->string('tipe_laporan')->default('tutup_permanen');
            $table->text('deskripsi_laporan')->nullable();
            $table->string('status_laporan')->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });

        $this->admin = User::create([
            'username' => 'admin_sec',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Admin Keamanan',
            'role' => 'admin',
        ]);

        $this->pimpinan = User::create([
            'username' => 'pimpinan_sec',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Pimpinan Keamanan',
            'role' => 'pimpinan',
        ]);

        $idKbli = DB::table('kbli')->insertGetId([
            'kode_kbli' => '55110',
            'judul_kbli' => "Hotel O'Brien <script>alert(1)</script>",
        ]);

        $idKec = DB::table('kecamatan')->insertGetId([
            'nama_kecamatan' => 'Ilir Barat I',
        ]);

        $idUsaha = DB::table('usaha_pariwisata')->insertGetId([
            'id_kbli' => $idKbli,
            'id_kecamatan' => $idKec,
            'nama_proyek' => 'Cafe </script><script>alert(2)</script>',
            'alamat' => 'Jl. Aman',
        ]);

        $this->laporanId = DB::table('laporan_usaha')->insertGetId([
            'id_usaha' => $idUsaha,
            'nama_pelapor' => 'Warga Uji',
            'tipe_laporan' => 'tutup_permanen',
            'deskripsi_laporan' => 'Laporan uji.',
            'status_laporan' => 'menunggu',
        ]);
    }

    public function test_login_dengan_ingat_saya_menyimpan_remember_token(): void
    {
        $this->post(route('login.proses'), [
            'username' => 'admin_sec',
            'password' => 'password',
            'remember' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertNotNull($this->admin->fresh()->remember_token);
        $this->assertArrayNotHasKey('remember_token', $this->admin->fresh()->toArray());
    }

    public function test_pimpinan_ditolak_mengakses_dashboard_dan_notifikasi_admin(): void
    {
        $this->actingAs($this->pimpinan)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($this->pimpinan)->get(route('admin.notifikasi.index'))->assertStatus(403);
        $this->actingAs($this->pimpinan)->post(route('admin.notifikasi.setujui', $this->laporanId))->assertStatus(403);
        $this->actingAs($this->pimpinan)->post(route('admin.notifikasi.tolak', $this->laporanId), ['catatan_admin' => 'x'])->assertStatus(403);
        $this->actingAs($this->pimpinan)->delete(route('admin.notifikasi.destroy', $this->laporanId))->assertStatus(403);

        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.notifikasi.index'))->assertOk();
    }

    public function test_json_script_dan_atribut_data_aman_dari_xss(): void
    {
        $this->get(route('peta.sebaran'))
            ->assertOk()
            ->assertDontSee('</script><script>alert(2)</script>', false)
            ->assertSee('\u003C\/script\u003E', false);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertDontSee("Hotel O'Brien <script>alert(1)</script>", false);
    }

    public function test_login_dibatasi_rate_limiter(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post(route('login.proses'), [
                'username' => 'admin_sec',
                'password' => 'salah',
            ]);
        }

        $this->post(route('login.proses'), [
            'username' => 'admin_sec',
            'password' => 'salah',
        ])->assertStatus(429);
    }
}
