<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 9 - LARAVEL DATABASE MIGRATION (SHIFT PLATFORM)
 * - Week 9 Task 01: Create Database Structure (create_services_table)
 * =========================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// =========================================================================
// WEEK 9 - TASK 01: Create Database Structure (Migration Tabel Services)
// Mendefinisikan skema tabel 'services' untuk menyimpan data layanan SHIFT
// (Jasa Pindahan & Deep Cleaning) di database menggunakan Laravel Migration.
// =========================================================================
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * // WEEK 9 - TASK 01
     * Membuat tabel 'services' dengan kolom wajib: id, nama, deskripsi, timestamps
     * serta kolom opsional pendukung SHIFT (kategori, harga, ikon, badge).
     */
    public function up(): void
    {
        // WEEK 9 - TASK 01
        Schema::create('services', function (Blueprint $table) {
            // 1. Primary Key (id)
            $table->id();

            // 2. Kolom Wajib Utama Layanan SHIFT
            $table->string('nama');        // Nama layanan (misal: Jasa Pindahan Kos & Rumah)
            $table->text('deskripsi');     // Deskripsi detail layanan SHIFT

            // 3. Kolom Opsional Pendukung SHIFT (Nullable / Bernilai Default)
            $table->string('kategori')->default('moving')->nullable(); // 'moving' atau 'cleaning'
            $table->string('kategori_label')->default('Pindahan & Logistik')->nullable();
            $table->integer('harga')->default(50000)->nullable();      // Harga dasar layanan (Rupiah)
            $table->string('ikon')->default('local_shipping')->nullable(); // Material Symbol icon name
            $table->string('badge')->default('Tersedia 24/7')->nullable(); // Label badge kartu layanan

            // 4. Timestamps (created_at & updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * // WEEK 9 - TASK 01
     */
    public function down(): void
    {
        // WEEK 9 - TASK 01
        Schema::dropIfExists('services');
    }
};

