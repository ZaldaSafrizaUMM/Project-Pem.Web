<?php

namespace Database\Seeders;

// WEEK 9 - TASK 03: Seeder data awal layanan SHIFT ke tabel 'services'
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * // WEEK 9 - TASK 03: Mengisi data layanan SHIFT awal ke database jika tabel masih kosong
     */
    public function run(): void
    {
        // WEEK 9 - TASK 03: Daftar layanan awal SHIFT (menggantikan hard-code array di aplikasi)
        $defaultServices = [
            [
                'nama'           => 'Jasa Pindahan Kos & Rumah (Moving & Armada)',
                'deskripsi'      => 'Layanan pindahan praktis untuk kamar kos, apartemen, kontrakan, hingga rumah keluarga dengan opsi armada motor kargo, pick-up bak/box, hingga truk engkel serta live GPS tracking real-time dan kalkulasi rute presisi.',
                'kategori'       => 'moving',
                'kategori_label' => 'Pindahan & Logistik',
                'harga'          => 50000,
                'ikon'           => 'local_shipping',
                'badge'          => 'Armada Siap 24/7',
                'fitur'          => "Armada Pick-Up & Truk Engkel Siap\nLive GPS Tracking Real-Time\nHelper Angkut Profesional Termasuk\nPacking Bubble Wrap Protektif",
            ],
            [
                'nama'           => 'Jasa Deep Cleaning & Sanitasi Ruangan',
                'deskripsi'      => 'Pembersihan intensif hunian, sterilisasi lampu UV-C, hydro-vacuum tungau kasur/sofa, pembersihan kerak kamar mandi toilet, dan disinfeksi ruangan higienis ramah lingkungan bersertifikasi SNI.',
                'kategori'       => 'cleaning',
                'kategori_label' => 'Deep Cleaning & Sanitasi',
                'harga'          => 85000,
                'ikon'           => 'cleaning_services',
                'badge'          => 'Steril UV-C & Eco-Clean',
                'fitur'          => "Sterilisasi Sinar UV-C Profesional\nHydro-Vacuum Kasur & Sofa Tungau\nDisinfeksi Eco-Friendly SNI\nPembersihan Kerak Bathroom Tuntas",
            ],
            [
                'nama'           => 'Kru Angkut & Helper Profesional',
                'deskripsi'      => 'Bantuan tenaga kerja profesional terlatih untuk proses bongkar muat perabotan berat, bongkar pasang furniture lemari/tempat tidur, packing kardus bubble wrap protektif, dan penataan rapi di tempat tujuan.',
                'kategori'       => 'moving',
                'kategori_label' => 'Tenaga Kerja & Packing',
                'harga'          => 40000,
                'ikon'           => 'engineering',
                'badge'          => 'Kru Terlatih & Terverifikasi',
                'fitur'          => "Kru Terlatih & Terverifikasi\nAngkut Perabotan Berat Aman\nBongkar-Pasang Furniture Rapi\nSafety Packing Kardus Protektif",
            ],
            [
                'nama'           => 'Armada Express & Premium (Truk & Box)',
                'deskripsi'      => 'Layanan armada premium untuk pindahan skala besar menggunakan truk engkel, truk double, hingga box tertutup dengan proteksi kargo asuransi penuh dan jadwal fleksibel.',
                'kategori'       => 'moving',
                'kategori_label' => 'Armada Skala Besar',
                'harga'          => 250000,
                'ikon'           => 'airport_shuttle',
                'badge'          => 'Premium & Terjamin',
                'fitur'          => "Truk Engkel & Double Siap Jalan\nProteksi Tertutup Bebas Hujan & Debu\nAsuransi Muatan Penuh Included\nJadwal Penjemputan Fleksibel 24 Jam",
            ],
            [
                'nama'           => 'Paket Pindahan All-Inclusive SHIFT',
                'deskripsi'      => 'Paket bundling terlengkap: armada + kru angkut + packing material + deep cleaning lokasi asal & tujuan dalam satu harga transparan. Solusi pindahan zero-hassle terpadu.',
                'kategori'       => 'moving',
                'kategori_label' => 'Bundling Lengkap Zero-Hassle',
                'harga'          => 325000,
                'ikon'           => 'inventory_2',
                'badge'          => 'All-Inclusive Bundle',
                'fitur'          => "Bundling Armada + Kru + Packing\nDeep Cleaning Asal & Tujuan\nMaterial Bubble Wrap & Kardus\nGaransi Kepuasan & Asuransi 100%",
            ],
            [
                'nama'           => 'Jasa Sanitasi & Pest Control Khusus',
                'deskripsi'      => 'Pengendalian hama terpadu (rayap, kutu kasur, kecoa, serangga) menggunakan cairan food-grade ramah anak & hewan peliharaan, bersertifikasi aman dan tuntas bergaransi.',
                'kategori'       => 'cleaning',
                'kategori_label' => 'Pest Control & Sanitasi',
                'harga'          => 125000,
                'ikon'           => 'pest_control',
                'badge'          => 'Higienis & Tersertifikasi',
                'fitur'          => "Pengendalian Hama & Serangga Efektif\nBahan Kimia Food-Grade Aman\nSertifikasi Ramah Lingkungan SNI\nGaransi Bebas Hama Tuntas",
            ],
        ];

        foreach ($defaultServices as $item) {
            Service::firstOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
