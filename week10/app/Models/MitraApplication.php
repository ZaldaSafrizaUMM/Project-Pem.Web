<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 9 - ELOQUENT MODEL MITRA APPLICATION (SHIFT PLATFORM)
 * Mewakili tabel 'mitra_applications' untuk pendaftaran pekerja/mitra SHIFT,
 * manajemen unggah dokumen KTP/SIM, dan verifikasi di Admin Command Center.
 * =========================================================================
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MitraApplication extends Model
{
    use HasFactory;

    protected $table = 'mitra_applications';

    protected $fillable = [
        'nama_lengkap',
        'no_hp',
        'email',
        'domisili',
        'bidang_keahlian',
        'armada',
        'dokumen_ktp',
        'dokumen_pendukung',
        'catatan_pelamar',
        'status',
        'status_ketersediaan',
    ];

    /**
     * URL publik untuk melihat dokumen KTP yang di-upload.
     */
    public function getKtpUrlAttribute(): string
    {
        if (empty($this->dokumen_ktp)) {
            return '';
        }
        if (str_starts_with($this->dokumen_ktp, 'http')) {
            return $this->dokumen_ktp;
        }
        return url('/storage/' . ltrim($this->dokumen_ktp, '/'));
    }

    /**
     * URL publik untuk melihat dokumen pendukung (SIM/SKCK/Foto Diri).
     */
    public function getPendukungUrlAttribute(): ?string
    {
        if (empty($this->dokumen_pendukung)) {
            return null;
        }
        if (str_starts_with($this->dokumen_pendukung, 'http')) {
            return $this->dokumen_pendukung;
        }
        return url('/storage/' . ltrim($this->dokumen_pendukung, '/'));
    }

    /**
     * Cek apakah file KTP berformat PDF.
     */
    public function getIsKtpPdfAttribute(): bool
    {
        return str_ends_with(strtolower((string) $this->dokumen_ktp), '.pdf');
    }

    /**
     * Cek apakah file dokumen pendukung berformat PDF.
     */
    public function getIsPendukungPdfAttribute(): bool
    {
        return str_ends_with(strtolower((string) $this->dokumen_pendukung), '.pdf');
    }
}

