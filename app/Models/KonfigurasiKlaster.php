<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KonfigurasiKlaster extends Model
{
    protected $table = 'konfigurasi_klaster';
    protected $primaryKey = 'id_konfigurasi';

    protected $fillable = [
        'id_user',
        'nama_konfigurasi',
        'parameter_eps',
        'parameter_minpts',
        'cakupan_data',
        'total_cluster',
        'total_noise',
        'silhouette_score',
        'execution_time_ms',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'parameter_eps' => 'float',
            'parameter_minpts' => 'integer',
            'total_cluster' => 'integer',
            'total_noise' => 'integer',
            'silhouette_score' => 'float',
            'execution_time_ms' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function anggotaKlaster(): HasMany
    {
        return $this->hasMany(AnggotaKlaster::class, 'id_konfigurasi', 'id_konfigurasi');
    }

    public function usahaPariwisata(): BelongsToMany
    {
        return $this->belongsToMany(
            UsahaPariwisata::class,
            'anggota_klaster',
            'id_konfigurasi',
            'id_usaha'
        )->withPivot('cluster_label', 'tipe_titik');
    }

    /**
     * Menghitung total titik usaha yang dievaluasi pada konfigurasi ini.
     */
    public function getTotalPointsAttribute(): int
    {
        if (array_key_exists('anggota_klaster_count', $this->attributes)) {
            $anggotaCount = (int) $this->attributes['anggota_klaster_count'];
        } else {
            $anggotaCount = (int) $this->anggotaKlaster()->count();
        }

        if ($anggotaCount > 0) {
            return $anggotaCount;
        }

        if (((int) $this->total_cluster) > 0 || ((int) $this->total_noise) > 0) {
            $query = UsahaPariwisata::verified();
            if ($this->cakupan_data !== 'semua_data') {
                $query->buka();
            }

            return (int) $query->count();
        }

        return 0;
    }
}
