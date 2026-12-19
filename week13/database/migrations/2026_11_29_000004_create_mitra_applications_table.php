<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 9 & WEEK 12 - MIGRATION TABEL PENDAFTAR MITRA (SHIFT)
 * // WEEK 12 - TASK 01: Database & Model File Path
 * Menyimpan biodata pelamar pekerja/mitra SHIFT beserta PATH RELATIF file
 * dokumen KTP & dokumen pendukung pada kolom bertipe string (BUKAN binary/blob).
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

            // WEEK 12 - TASK 01: Kolom penyimpanan path relatif file (bertipe string, bukan binary/blob)
            // Contoh nilai tersimpan: "dokumen-mitra/ktp_1795969314_abc123.jpg"
            $table->string('dokumen_ktp');
            $table->string('dokumen_pendukung')->nullable();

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
