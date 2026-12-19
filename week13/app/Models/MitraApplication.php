<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 9 & WEEK 12 - ELOQUENT MODEL MITRA APPLICATION (SHIFT)
 * // WEEK 12 - TASK 01: Database & Model File Path
 * Mewakili tabel 'mitra_applications' dengan kolom 'dokumen_ktp' dan
 * 'dokumen_pendukung' di $fillable untuk menyimpan path relatif storage disk
 * (contoh: "dokumen-mitra/abc123.jpg"), bukan path absolut atau data binary.
 * =========================================================================
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MitraApplication extends Model
{
    use HasFactory;

    protected $table = 'mitra_applications';

    // WEEK 12 - TASK 01: Mendaftarkan kolom file path ('dokumen_ktp' & 'dokumen_pendukung') di $fillable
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
     * // WEEK 12 - TASK 01: Normalisasi agar path yang disimpan ke DB selalu path relatif storage disk
     * Menghapus backslash Windows, prefix absolut, maupun prefix 'public/' atau 'storage/'.
     */
    private static function normalizeRelativeStoragePath(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        $clean = trim(str_replace('\\', '/', $path));
        if ($clean === '') {
            return null;
        }

        // Jika secara tidak sengaja menerima path absolut menuju storage/app/public/..., ambil bagian relatifnya
        if (preg_match('#storage/app/public/(.+)$#i', $clean, $matches)) {
            $clean = $matches[1];
        }

        // Hilangkan awalan slash, 'public/', atau 'storage/' agar tersimpan murni path relatif disk 'public'
        $clean = ltrim($clean, '/');
        $clean = preg_replace('#^(public/|storage/)+#i', '', $clean);

        return $clean;
    }

    /**
     * // WEEK 12 - TASK 01: Mutator kolom dokumen_ktp agar selalu tersimpan sebagai path relatif
     */
    public function setDokumenKtpAttribute(?string $value): void
    {
        $this->attributes['dokumen_ktp'] = self::normalizeRelativeStoragePath($value) ?? '';
    }

    /**
     * // WEEK 12 - TASK 01: Mutator kolom dokumen_pendukung agar selalu tersimpan sebagai path relatif
     */
    public function setDokumenPendukungAttribute(?string $value): void
    {
        $this->attributes['dokumen_pendukung'] = self::normalizeRelativeStoragePath($value);
    }

    /**
     * // WEEK 12 - TASK 04: URL preview dokumen KTP (dilayani via route terproteksi Admin).
     */
    public function getKtpUrlAttribute(): string
    {
        if (empty($this->dokumen_ktp)) {
            return '';
        }
        if (str_starts_with($this->dokumen_ktp, 'http')) {
            return $this->dokumen_ktp;
        }
        if (!empty($this->id)) {
            return route('admin.mitra.dokumen', ['id' => $this->id, 'jenis' => 'ktp']);
        }
        return asset('storage/' . ltrim($this->dokumen_ktp, '/'));
    }

    /**
     * // WEEK 12 - TASK 04: URL unduh dokumen KTP khusus Admin.
     */
    public function getKtpDownloadUrlAttribute(): string
    {
        if (empty($this->dokumen_ktp) || empty($this->id)) {
            return '';
        }
        return route('admin.mitra.dokumen.download', ['id' => $this->id, 'jenis' => 'ktp']);
    }

    /**
     * // WEEK 12 - TASK 04: URL preview dokumen pendukung (dilayani via route terproteksi Admin).
     */
    public function getPendukungUrlAttribute(): ?string
    {
        if (empty($this->dokumen_pendukung)) {
            return null;
        }
        if (str_starts_with($this->dokumen_pendukung, 'http')) {
            return $this->dokumen_pendukung;
        }
        if (!empty($this->id)) {
            return route('admin.mitra.dokumen', ['id' => $this->id, 'jenis' => 'pendukung']);
        }
        return asset('storage/' . ltrim($this->dokumen_pendukung, '/'));
    }

    /**
     * // WEEK 12 - TASK 04: URL unduh dokumen pendukung khusus Admin.
     */
    public function getPendukungDownloadUrlAttribute(): ?string
    {
        if (empty($this->dokumen_pendukung) || empty($this->id)) {
            return null;
        }
        return route('admin.mitra.dokumen.download', ['id' => $this->id, 'jenis' => 'pendukung']);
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
