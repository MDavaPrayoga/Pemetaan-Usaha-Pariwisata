<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
