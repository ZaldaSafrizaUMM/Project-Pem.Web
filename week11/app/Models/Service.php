<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 9 - ELOQUENT ORM MODEL (SHIFT PLATFORM)
 * - Week 9 Task 02: Create Eloquent Model (app/Models/Service.php)
 * =========================================================================
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// =========================================================================
// WEEK 9 - TASK 02: Eloquent Model Service
// Mewakili tabel 'services' di database menggunakan Laravel Eloquent ORM.
// Mendukung operasi Service::all(), Service::find(), Service::create(),
// update(), dan delete() secara aman melalui konfigurasi $fillable.
// =========================================================================
class Service extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     *
     * // WEEK 9 - TASK 02
     * @var string
     */
    protected $table = 'services';

    /**
     * Kolom yang diizinkan untuk Mass Assignment (Service::create & $service->update).
     *
     * // WEEK 9 - TASK 02
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'deskripsi',
        'kategori',
        'kategori_label',
        'harga',
        'ikon',
        'badge',
        'fitur',
    ];

    /**
     * Casting tipe data atribut model secara otomatis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harga' => 'integer',
    ];

    /**
     * Accessor format harga ke dalam Rupiah (contoh: "Rp 50.000").
     */
    public function getHargaFormattedAttribute(): string
    {
        $nominal = (int) ($this->harga ?? 0);
        return 'Rp ' . number_format($nominal, 0, ',', '.');
    }

    /**
     * Accessor label kategori layanan untuk tampilan kartu Soft UI SHIFT.
     */
    public function getDisplayCategoryLabelAttribute(): string
    {
        if (!empty($this->kategori_label)) {
            return $this->kategori_label;
        }

        return ($this->kategori === 'cleaning')
            ? 'Deep Cleaning & Sanitasi'
            : 'Pindahan & Logistik';
    }

    /**
     * Accessor fitur unggulan dinamis berdasarkan kategori layanan.
     *
     * @return array<int, string>
     */
    public function getFeaturesListAttribute(): array
    {
        if ($this->kategori === 'cleaning') {
            return [
                'Sterilisasi Sinar UV-C & Sanitasi',
                'Hydro-Vacuum Tungau & Debu Halus',
                'Cairan Eco-Friendly Bersertifikasi SNI',
                'Garansi Kebersihan Hunian 100%',
            ];
        }

        return [
            'Armada Logistik & Kru Siap 24/7',
            'Pelacakan Live GPS Real-Time',
            'Penanganan Barang Aman & Protektif',
            'Tarif Transparan Kalkulasi Presisi',
        ];
    }

    /**
     * Accessor konfigurasi tema visual kartu Soft UI Tailwind CSS berdasarkan kategori/urutan.
     *
     * @return array<string, string>
     */
    public function getCardThemeAttribute(): array
    {
        if ($this->kategori === 'cleaning') {
            return [
                'badge_color'    => 'bg-secondary-container text-on-secondary-container',
                'icon_bg'        => 'bg-secondary-fixed/60 text-on-secondary-fixed group-hover:bg-secondary-container group-hover:text-on-secondary-container',
                'hover_text'     => 'group-hover:text-secondary',
                'btn_text'       => 'Pesan Deep Cleaning',
                'btn_class'      => 'bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container font-extrabold',
                'link'           => './cleaning.html',
                'action_onclick' => "selectServiceCategory('cleaning')",
            ];
        }

        return [
            'badge_color'    => 'bg-primary-fixed/60 text-primary',
            'icon_bg'        => 'bg-primary-fixed/60 text-primary group-hover:bg-primary group-hover:text-on-primary',
            'hover_text'     => 'group-hover:text-primary',
            'btn_text'       => 'Pesan Jasa Pindahan',
            'btn_class'      => 'bg-primary hover:bg-primary-container text-on-primary font-bold',
            'link'           => './booking.html?service=moving',
            'action_onclick' => "selectServiceCategory('moving')",
        ];
    }
}
