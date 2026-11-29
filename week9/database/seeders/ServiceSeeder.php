<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 9 - DATABASE SEEDER LAYANAN SHIFT
 * - Week 9 Task 02: Seed initial SHIFT services via Eloquent Model Service
 * =========================================================================
 */

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

// =========================================================================
// WEEK 9 - TASK 02: Seeder Data Awal Layanan SHIFT
// Mengisi tabel 'services' menggunakan Eloquent Model Service::create()
// agar katalog layanan SHIFT langsung tampil dari database saat aplikasi dibuka.
// =========================================================================
class ServiceSeeder extends Seeder
{
    /**
     * Daftar data layanan awal SHIFT.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultServices(): array
    {
        return [
            [
                'nama'           => 'Jasa Pindahan Kos & Rumah (Moving & Armada)',
                'deskripsi'      => 'Layanan pindahan praktis untuk kamar kos, apartemen, kontrakan, hingga rumah keluarga dengan opsi armada motor kargo, pick-up bak/box, hingga truk engkel serta live GPS tracking real-time dan kalkulasi rute presisi.',
                'kategori'       => 'moving',
                'kategori_label' => 'Pindahan & Logistik',
                'harga'          => 50000,
                'ikon'           => 'local_shipping',
                'badge'          => 'Armada Siap 24/7',
            ],
            [
                'nama'           => 'Jasa Deep Cleaning & Sanitasi Ruangan',
                'deskripsi'      => 'Pembersihan intensif hunian, sterilisasi lampu UV-C, hydro-vacuum tungau kasur/sofa, pembersihan kerak kamar mandi toilet, dan disinfeksi ruangan higienis ramah lingkungan bersertifikasi SNI.',
                'kategori'       => 'cleaning',
                'kategori_label' => 'Deep Cleaning & Sanitasi',
                'harga'          => 85000,
                'ikon'           => 'cleaning_services',
                'badge'          => 'Steril UV-C & Eco-Clean',
            ],
            [
                'nama'           => 'Kru Angkut & Helper Profesional',
                'deskripsi'      => 'Bantuan tenaga kerja profesional terlatih untuk proses bongkar muat perabotan berat, bongkar pasang furniture lemari/tempat tidur, packing kardus bubble wrap protektif, dan penataan rapi di tempat tujuan.',
                'kategori'       => 'moving',
                'kategori_label' => 'Tenaga Kerja & Packing',
                'harga'          => 40000,
                'ikon'           => 'engineering',
                'badge'          => 'Kru Terlatih & Terverifikasi',
            ],
            [
                'nama'           => 'Armada Express & Premium (Truk & Box)',
                'deskripsi'      => 'Layanan armada premium untuk pindahan skala besar menggunakan truk engkel, truk double, hingga box tertutup dengan proteksi kargo asuransi penuh dan jadwal fleksibel.',
                'kategori'       => 'moving',
                'kategori_label' => 'Armada Skala Besar',
                'harga'          => 250000,
                'ikon'           => 'airport_shuttle',
                'badge'          => 'Premium & Terjamin',
            ],
            [
                'nama'           => 'Paket Pindahan All-Inclusive SHIFT',
                'deskripsi'      => 'Paket bundling terlengkap: armada + kru angkut + packing material + deep cleaning lokasi asal & tujuan dalam satu harga transparan. Solusi pindahan zero-hassle terpadu.',
                'kategori'       => 'moving',
                'kategori_label' => 'Bundling Lengkap Zero-Hassle',
                'harga'          => 325000,
                'ikon'           => 'inventory_2',
                'badge'          => 'All-Inclusive Bundle',
            ],
            [
                'nama'           => 'Jasa Sanitasi & Pest Control Khusus',
                'deskripsi'      => 'Pengendalian hama terpadu (rayap, kutu kasur, kecoa, serangga) menggunakan cairan food-grade ramah anak & hewan peliharaan, bersertifikasi aman dan tuntas bergaransi.',
                'kategori'       => 'cleaning',
                'kategori_label' => 'Pest Control & Sanitasi',
                'harga'          => 125000,
                'ikon'           => 'pest_control',
                'badge'          => 'Higienis & Tersertifikasi',
            ],
        ];
    }

    /**
     * Run the database seeds.
     *
     * // WEEK 9 - TASK 02
     */
    public function run(): void
    {
        foreach (self::defaultServices() as $item) {
            Service::updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
