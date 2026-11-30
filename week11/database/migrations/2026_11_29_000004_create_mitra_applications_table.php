<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 9 - MIGRATION TABEL PENDAFTAR MITRA (SHIFT PLATFORM)
 * Menyimpan biodata pelamar pekerja/mitra SHIFT beserta path dokumen KTP
 * dan dokumen pendukung untuk diverifikasi di Admin Command Center.
 * =========================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mitra_applications', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('no_hp');
            $table->string('email');
            $table->string('domisili');
            $table->string('bidang_keahlian'); // "Kru Pindahan", "Cleaner / Bersih-Bersih", "Keduanya"
            $table->string('armada')->nullable()->default('Tidak Ada'); // "Tidak Ada", "Motor", "Pick-Up", "Truk Engkel"
            $table->string('dokumen_ktp'); // Path file foto/PDF KTP
            $table->string('dokumen_pendukung')->nullable(); // Path file SIM/STNK/SKCK/Foto Diri
            $table->text('catatan_pelamar')->nullable();
            $table->string('status')->default('pending'); // 'pending', 'disetujui', 'ditolak'
            $table->string('status_ketersediaan')->nullable()->default('Online / Tersedia'); // 'Online / Tersedia', 'Sedang Bertugas', 'Nonaktif'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitra_applications');
    }
};

