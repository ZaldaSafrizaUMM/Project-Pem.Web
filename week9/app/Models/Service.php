<?php

namespace App\Models;

// WEEK 9 - TASK 02: Import Model Eloquent
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * =========================================================================
 * IMPLEMENTASI WEEK 9 - TASK 02 & TASK 03: SERVICE ELOQUENT MODEL
 * Menghubungkan tabel 'services' dengan Laravel menggunakan Eloquent Model
 * serta menyediakan helper presentasi SHIFT untuk antarmuka CRUD & Katalog.
 * =========================================================================
 */
class Service extends Model
{
    use HasFactory;

    // WEEK 9 - TASK 02: Menentukan nama tabel yang dihubungkan ke model
    protected $table = 'services';

    // WEEK 9 - TASK 02 & TASK 03: Mass Assignment - Kolom yang dapat diisi
    protected $fillable = [
        'nama',
        'deskripsi',
        'kategori',
        'kategori_label',
        'harga',
        'ikon',
        'badge',
        'fitur', // WEEK 9 - TASK 03: Fitur unggulan (dipisahkan baris/koma)
    ];

    // WEEK 9 - TASK 03: Casting tipe data harga agar konsisten sebagai integer
    protected $casts = [
        'harga' => 'integer',
    ];

    /**
     * // WEEK 9 - TASK 03: Format harga ke mata uang Rupiah (contoh: Rp 50.000)
     */
    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format((int) ($this->harga ?? 0), 0, ',', '.');
    }

    /**
     * // WEEK 9 - TASK 03: Mengubah kolom 'fitur' menjadi array list fitur unggulan.
     * Jika kolom 'fitur' kosong, gunakan daftar fitur standar sesuai kategori layanan.
     */
    public function getFeaturesListAttribute(): array
    {
        $raw = trim((string) ($this->fitur ?? ''));

        if ($raw !== '') {
            $lines = preg_split('/\r\n|\r|\n|,/', $raw);
            $cleaned = array_values(array_filter(array_map('trim', $lines ?: [])));
            if (!empty($cleaned)) {
                return $cleaned;
            }
        }

        if ($this->kategori === 'cleaning') {
            return [
                'Peralatan Sanitasi & UV-C Profesional',
                'Pembersihan Menyeluruh & Higienis',
                'Cairan Eco-Friendly Bersertifikasi SNI',
                'Garansi Kepuasan Layanan SHIFT',
            ];
        }

        return [
            'Armada Terawat & Siap Berangkat 24/7',
            'Live GPS Tracking Real-Time',
            'Kru Angkut Profesional & Terverifikasi',
            'Proteksi Keamanan Barang Terjamin',
        ];
    }

    /**
     * // WEEK 9 - TASK 03: Konfigurasi tema visual Soft UI SHIFT berdasarkan kategori layanan
     * Mempertahankan warna Primary Blue (#006194) & Secondary Yellow (#fed01b).
     */
    public function getUiMetaAttribute(): array
    {
        $kategori = strtolower(trim((string) ($this->kategori ?? 'moving')));

        if ($kategori === 'cleaning') {
            return [
                'badge_color'    => 'bg-secondary-container text-on-secondary-container',
                'icon_bg'        => 'bg-secondary-fixed/60 text-on-secondary-fixed group-hover:bg-secondary-container group-hover:text-on-secondary-container',
                'hover_text'     => 'group-hover:text-secondary',
                'btn_text'       => 'Pesan Deep Cleaning',
                'btn_class'      => 'bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container font-extrabold',
                'link'           => asset('cleaning.html') . '?service=cleaning',
                'action_onclick' => "selectServiceCategory('cleaning')",
                'pill_class'     => 'bg-secondary-container/80 text-on-secondary-container',
            ];
        }

        return [
            'badge_color'    => 'bg-primary-fixed/60 text-primary',
            'icon_bg'        => 'bg-primary-fixed/60 text-primary group-hover:bg-primary group-hover:text-on-primary',
            'hover_text'     => 'group-hover:text-primary',
            'btn_text'       => 'Pesan Jasa Pindahan',
            'btn_class'      => 'bg-primary hover:bg-primary-container text-on-primary font-bold',
            'link'           => asset('booking.html') . '?service=moving',
            'action_onclick' => "selectServiceCategory('moving')",
            'pill_class'     => 'bg-primary-fixed/60 text-primary',
        ];
    }

    /**
     * // WEEK 9 - TASK 03: Daftar pilihan ikon Material Symbols standar SHIFT
     */
    public static function availableIcons(): array
    {
        return [
            'local_shipping'      => 'Truk / Pindahan (local_shipping)',
            'cleaning_services'   => 'Deep Cleaning (cleaning_services)',
            'engineering'         => 'Kru & Teknisi (engineering)',
            'airport_shuttle'     => 'Armada Box / Express (airport_shuttle)',
            'inventory_2'         => 'Packing & Kardus (inventory_2)',
            'pest_control'        => 'Sanitasi & Pest Control (pest_control)',
            'two_wheeler'         => 'Motor Kargo (two_wheeler)',
            'home_repair_service' => 'Perawatan Hunian (home_repair_service)',
            'verified'            => 'Layanan Terverifikasi (verified)',
        ];
    }
}
