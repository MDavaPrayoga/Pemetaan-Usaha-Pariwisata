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

    /**
     * Memformat nomor kontak pelapor menjadi format internasional WhatsApp jika berupa nomor telepon.
     */
    public function getNomorWaAttribute(): ?string
    {
        if (empty($this->kontak_pelapor)) {
            return null;
        }

        // Hapus karakter non-digit kecuali tanda plus
        $clean = preg_replace('/[^\d+]/', '', $this->kontak_pelapor);

        if (empty($clean)) {
            return null;
        }

        // Jika diawali '+62', buang '+'
        if (str_starts_with($clean, '+62')) {
            $clean = substr($clean, 1);
        } elseif (str_starts_with($clean, '62')) {
            // Sudah format 62
        } elseif (str_starts_with($clean, '08')) {
            // Ubah '08' menjadi '628'
            $clean = '62' . substr($clean, 1);
        } elseif (str_starts_with($clean, '8')) {
            // Ubah '8' menjadi '628'
            $clean = '62' . $clean;
        } else {
            // Bukan format nomor HP Indonesia yang umum
            return null;
        }

        // Nomor ponsel Indonesia umumnya 10 - 15 digit angka (setelah diawali 62)
        if (strlen($clean) >= 10 && strlen($clean) <= 15) {
            return $clean;
        }

        return null;
    }

    /**
     * Menghasilkan tautan langsung WhatsApp Web (tanpa layar perantara wa.me) dengan nomor dan draf pesan resmi.
     */
    public function getWaLinkAttribute(): ?string
    {
        $nomor = $this->nomor_wa;
        if (!$nomor) {
            return null;
        }

        $namaPelapor = trim($this->nama_pelapor);
        $namaUsaha = $this->usahaPariwisata?->nama_proyek ?? 'Usaha Pariwisata';

        $pesan = "Halo Bapak/Ibu {$namaPelapor},\n\nKami dari Dinas Kebudayaan dan Pariwisata Kota Palembang ingin mengonfirmasi terkait laporan pemutakhiran data usaha '{$namaUsaha}' yang Anda kirimkan melalui portal WebGIS Pariwisata Palembang.\n\nApakah kami dapat meminta konfirmasi tambahan mengenai kondisi faktual lokasi tersebut?\n\nTerima kasih atas partisipasi Anda.";

        return "https://web.whatsapp.com/send/?phone={$nomor}&text=" . rawurlencode($pesan);
    }

    /**
     * Mendeteksi apakah kontak pelapor berupa alamat email yang valid.
     */
    public function getEmailPelaporAttribute(): ?string
    {
        if (empty($this->kontak_pelapor)) {
            return null;
        }

        $clean = trim($this->kontak_pelapor);
        return filter_var($clean, FILTER_VALIDATE_EMAIL) ? $clean : null;
    }

    /**
     * Menghasilkan tautan langsung Gmail Web Compose dengan penerima, subjek, dan draf isi pesan konfirmasi resmi dinas.
     */
    public function getEmailLinkAttribute(): ?string
    {
        $email = $this->email_pelapor;
        if (!$email) {
            return null;
        }

        $namaPelapor = trim($this->nama_pelapor);
        $namaUsaha = $this->usahaPariwisata?->nama_proyek ?? 'Usaha Pariwisata';

        $subjek = "Konfirmasi Laporan Pemutakhiran Data Usaha '{$namaUsaha}' - Dinas Pariwisata Kota Palembang";
        $pesan = "Halo Bapak/Ibu {$namaPelapor},\n\nKami dari Dinas Kebudayaan dan Pariwisata Kota Palembang ingin mengonfirmasi terkait laporan pemutakhiran data tempat usaha '{$namaUsaha}' yang Anda kirimkan melalui portal WebGIS Pariwisata Palembang.\n\nApakah kami dapat meminta penjelasan atau dokumentasi tambahan mengenai kondisi faktual lokasi tersebut di lapangan?\n\nTerima kasih atas partisipasi dan kepedulian Anda terhadap sektor pariwisata Kota Palembang.\n\nSalam hormat,\nDinas Kebudayaan dan Pariwisata Kota Palembang";

        return "https://mail.google.com/mail/?view=cm&fs=1&to=" . rawurlencode($email) . "&su=" . rawurlencode($subjek) . "&body=" . rawurlencode($pesan);
    }
}

