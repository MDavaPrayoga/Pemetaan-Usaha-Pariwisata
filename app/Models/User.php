<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'username',
        'password',
        'nama_lengkap',
        'nip',
        'jabatan',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function konfigurasiKlaster(): HasMany
    {
        return $this->hasMany(KonfigurasiKlaster::class, 'id_user', 'id_user');
    }

    /**
     * Memeriksa apakah pengguna memiliki hak akses Administrator (Operator Teknis Dispar).
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Memeriksa apakah pengguna memiliki hak akses Pimpinan (Eksekutif Dinas Pariwisata).
     */
    public function isPimpinan(): bool
    {
        return $this->role === 'pimpinan';
    }
}
