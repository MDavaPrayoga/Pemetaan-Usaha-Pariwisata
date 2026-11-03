<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class LaporanUsaha extends Model
{
    use HasFactory;

    protected $table = 'laporan_usaha';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_usaha',
        'nama_pelapor',
        'kontak_pelapor',
        'tipe_laporan',
        'deskripsi_laporan',
        'status_laporan',
        'catatan_admin',
        'tanggal_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_verifikasi' => 'datetime',
        ];
    }

    /**
     * Relasi ke data usaha pariwisata yang dilaporkan.
     */
    public function usahaPariwisata(): BelongsTo
    {
        return $this->belongsTo(UsahaPariwisata::class, 'id_usaha', 'id_usaha');
    }

    /**
     * Scope laporan yang belum diverifikasi.
     */
    public function scopeMenunggu(Builder $query): Builder
    {
        return $query->where('status_laporan', 'menunggu');
    }

    /**
     * Scope laporan yang disetujui.
     */
    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->where('status_laporan', 'disetujui');
    }
}

