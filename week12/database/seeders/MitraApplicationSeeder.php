<?php

namespace Database\Seeders;

use App\Models\MitraApplication;
use Illuminate\Database\Seeder;

class MitraApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'nama_lengkap'        => 'Budi Santoso',
                'no_hp'               => '0812-3456-7801',
                'email'               => 'budi.santoso@shift.id',
                'domisili'            => 'Depok, Sleman, D.I. Yogyakarta',
                'bidang_keahlian'     => 'Kru Pindahan',
                'armada'              => 'Pick-Up',
                'dokumen_ktp'         => 'dokumen-mitra/sample_ktp.svg',
                'dokumen_pendukung'   => 'dokumen-mitra/sample_sim.svg',
                'catatan_pelamar'     => 'Driver Pick-Up Box (AB 1420 YK) berpengalaman 4 tahun pindahan kos & apartemen.',
                'status'              => 'disetujui',
                'status_ketersediaan' => 'Online / Tersedia',
            ],
            [
                'nama_lengkap'        => 'Siti Maryam',
                'no_hp'               => '0813-8899-1122',
                'email'               => 'siti.maryam@shift.id',
                'domisili'            => 'Mlati, Sleman, D.I. Yogyakarta',
                'bidang_keahlian'     => 'Cleaner / Bersih-Bersih',
                'armada'              => 'Motor',
                'dokumen_ktp'         => 'dokumen-mitra/sample_ktp.svg',
                'dokumen_pendukung'   => 'dokumen-mitra/sample_sim.svg',
                'catatan_pelamar'     => 'Spesialis Deep Cleaning Hydro-Vacuum UV-C & sanitasi kamar mandi bersertifikasi.',
                'status'              => 'disetujui',
                'status_ketersediaan' => 'Online / Tersedia',
            ],
            [
                'nama_lengkap'        => 'Hendra Wijaya',
                'no_hp'               => '0811-2233-4455',
                'email'               => 'hendra.wijaya@shift.id',
                'domisili'            => 'Grogol, Jakarta Barat',
                'bidang_keahlian'     => 'Keduanya',
                'armada'              => 'Truk Engkel',
                'dokumen_ktp'         => 'dokumen-mitra/sample_ktp.svg',
                'dokumen_pendukung'   => 'dokumen-mitra/sample_sim.svg',
                'catatan_pelamar'     => 'Kapten armada Truk Engkel Box (B 9421 KAZ) untuk pindahan rumah keluarga & kantor.',
                'status'              => 'disetujui',
                'status_ketersediaan' => 'Sedang Bertugas',
            ],
            [
                'nama_lengkap'        => 'Rizky Ramadhan',
                'no_hp'               => '0857-4321-9988',
                'email'               => 'rizky.ramadhan@gmail.com',
                'domisili'            => 'Bantul, D.I. Yogyakarta',
                'bidang_keahlian'     => 'Kru Pindahan',
                'armada'              => 'Pick-Up',
                'dokumen_ktp'         => 'dokumen-mitra/sample_ktp.svg',
                'dokumen_pendukung'   => 'dokumen-mitra/sample_sim.svg',
                'catatan_pelamar'     => 'Memiliki mobil Pick-Up Bak sendiri tahun 2022, siap bertugas penuh waktu.',
                'status'              => 'pending',
                'status_ketersediaan' => 'Online / Tersedia',
            ],
            [
                'nama_lengkap'        => 'Anisa Rahmawati',
                'no_hp'               => '0821-7766-5544',
                'email'               => 'anisa.clean@gmail.com',
                'domisili'            => 'Kota Yogyakarta',
                'bidang_keahlian'     => 'Cleaner / Bersih-Bersih',
                'armada'              => 'Tidak Ada',
                'dokumen_ktp'         => 'dokumen-mitra/sample_ktp.svg',
                'dokumen_pendukung'   => 'dokumen-mitra/sample_sim.svg',
                'catatan_pelamar'     => 'Pengalaman housekeeping hotel bintang 4 selama 2 tahun, teliti dan rapi.',
                'status'              => 'pending',
                'status_ketersediaan' => 'Online / Tersedia',
            ],
        ];

        foreach ($samples as $item) {
            MitraApplication::updateOrCreate(
                ['email' => $item['email']],
                $item
            );
        }
    }
}

