<?php

namespace Tests\Feature;

use App\Models\Kbli;
use App\Models\Kecamatan;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminMasterTest extends TestCase
{
    private User $admin;
    private User $pimpinan;
    private int $kbliTerpakaiId;
    private int $kecTerpakaiId;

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
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('kecamatan', function (Blueprint $table) {
            $table->increments('id_kecamatan');
            $table->string('nama_kecamatan', 100)->unique();
            $table->text('geojson_polygon')->nullable();
            $table->timestamps();
        });

        Schema::create('usaha_pariwisata', function (Blueprint $table) {
            $table->increments('id_usaha');
            $table->unsignedInteger('id_kbli');
            $table->unsignedInteger('id_kecamatan');
            $table->string('nib')->default('0000000000001');
            $table->string('nama_perusahaan')->default('PT Uji');
            $table->string('nama_proyek')->default('Usaha Uji');
            $table->string('status_spasial')->default('verified');
            $table->string('status_operasional')->nullable()->default('Buka');
            $table->timestamps();
        });

        Schema::create('laporan_usaha', function (Blueprint $table) {
            $table->increments('id_laporan');
            $table->unsignedInteger('id_usaha');
            $table->string('nama_pelapor')->default('Pelapor');
            $table->string('status_laporan')->default('menunggu');
            $table->text('deskripsi_laporan')->nullable();
            $table->timestamps();
        });

        $this->admin = User::create([
            'username' => 'admin_master_test',
            'password' => Hash::make('secret'),
            'nama_lengkap' => 'Admin Uji',
            'role' => 'admin',
        ]);

        $this->pimpinan = User::create([
            'username' => 'pimpinan_master_test',
            'password' => Hash::make('secret'),
            'nama_lengkap' => 'Pimpinan Uji',
            'role' => 'pimpinan',
        ]);

        $this->kbliTerpakaiId = DB::table('kbli')->insertGetId([
            'kode_kbli' => '55110',
            'judul_kbli' => 'Hotel Bintang',
        ]);

        $this->kecTerpakaiId = DB::table('kecamatan')->insertGetId([
            'nama_kecamatan' => 'Ilir Timur I',
        ]);

        DB::table('usaha_pariwisata')->insert([
            'id_kbli' => $this->kbliTerpakaiId,
            'id_kecamatan' => $this->kecTerpakaiId,
        ]);
    }

    public function test_pimpinan_tidak_dapat_mengakses_data_master(): void
    {
        $this->actingAs($this->pimpinan)
            ->get(route('admin.master.index'))
            ->assertStatus(403);
    }

    public function test_admin_dapat_melihat_tab_kbli_dan_kecamatan(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.master.index'))
            ->assertOk()
            ->assertSee('Data Master')
            ->assertSee('Hotel Bintang')
            ->assertSee('Ilir Timur I');

        $this->actingAs($this->admin)
            ->get(route('admin.master.index', ['tab' => 'kecamatan']))
            ->assertOk()
            ->assertSee('Ilir Timur I');
    }

    public function test_crud_kbli_dan_penjaga_hapus(): void
    {
        // Tambah KBLI baru
        $this->actingAs($this->admin)
            ->post(route('admin.master.kbli.store'), [
                'kode_kbli' => '56303',
                'judul_kbli' => 'Rumah Minum / Kafe',
            ])
            ->assertRedirect(route('admin.master.index', ['tab' => 'kbli']))
            ->assertSessionHas('success');

        $kbliBaru = Kbli::where('kode_kbli', '56303')->firstOrFail();

        // Duplikat kode KBLI ditolak
        $this->actingAs($this->admin)
            ->post(route('admin.master.kbli.store'), [
                'kode_kbli' => '56303',
                'judul_kbli' => 'Duplikat',
            ])
            ->assertSessionHasErrors('kode_kbli');

        // Edit KBLI
        $this->actingAs($this->admin)
            ->put(route('admin.master.kbli.update', $kbliBaru->id_kbli), [
                'kode_kbli' => '56303',
                'judul_kbli' => 'Kedai Kopi & Kafe',
            ])
            ->assertRedirect(route('admin.master.index', ['tab' => 'kbli']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('kbli', [
            'id_kbli' => $kbliBaru->id_kbli,
            'judul_kbli' => 'Kedai Kopi & Kafe',
        ]);

        // KBLI yang masih dipakai usaha tidak boleh dihapus
        $this->actingAs($this->admin)
            ->delete(route('admin.master.kbli.destroy', $this->kbliTerpakaiId))
            ->assertRedirect(route('admin.master.index', ['tab' => 'kbli']))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kbli', ['id_kbli' => $this->kbliTerpakaiId]);

        // KBLI baru yang kosong boleh dihapus
        $this->actingAs($this->admin)
            ->delete(route('admin.master.kbli.destroy', $kbliBaru->id_kbli))
            ->assertRedirect(route('admin.master.index', ['tab' => 'kbli']))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('kbli', ['id_kbli' => $kbliBaru->id_kbli]);
    }

    public function test_crud_kecamatan_dan_penjaga_hapus(): void
    {
        // Tambah kecamatan baru
        $this->actingAs($this->admin)
            ->post(route('admin.master.kecamatan.store'), [
                'nama_kecamatan' => 'Kecamatan Baru Uji',
            ])
            ->assertRedirect(route('admin.master.index', ['tab' => 'kecamatan']))
            ->assertSessionHas('success');

        $kecBaru = Kecamatan::where('nama_kecamatan', 'Kecamatan Baru Uji')->firstOrFail();

        // Duplikat nama kecamatan ditolak
        $this->actingAs($this->admin)
            ->post(route('admin.master.kecamatan.store'), [
                'nama_kecamatan' => 'Kecamatan Baru Uji',
            ])
            ->assertSessionHasErrors('nama_kecamatan');

        // Edit kecamatan
        $this->actingAs($this->admin)
            ->put(route('admin.master.kecamatan.update', $kecBaru->id_kecamatan), [
                'nama_kecamatan' => 'Kecamatan Baru Revisi',
            ])
            ->assertRedirect(route('admin.master.index', ['tab' => 'kecamatan']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('kecamatan', [
            'id_kecamatan' => $kecBaru->id_kecamatan,
            'nama_kecamatan' => 'Kecamatan Baru Revisi',
        ]);

        // Kecamatan yang masih dipakai usaha tidak boleh dihapus
        $this->actingAs($this->admin)
            ->delete(route('admin.master.kecamatan.destroy', $this->kecTerpakaiId))
            ->assertRedirect(route('admin.master.index', ['tab' => 'kecamatan']))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kecamatan', ['id_kecamatan' => $this->kecTerpakaiId]);

        // Kecamatan baru yang kosong boleh dihapus
        $this->actingAs($this->admin)
            ->delete(route('admin.master.kecamatan.destroy', $kecBaru->id_kecamatan))
            ->assertRedirect(route('admin.master.index', ['tab' => 'kecamatan']))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('kecamatan', ['id_kecamatan' => $kecBaru->id_kecamatan]);
    }
}
