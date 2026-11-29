<?php
/*
 * =========================================================================
 * // WEEK 9 - TASK 03: Tambahan kolom opsional 'fitur' pada tabel 'services'
 * Mendukung penyimpanan daftar fitur unggulan layanan SHIFT secara dinamis
 * di database (nullable agar tetap kompatibel dengan Task 01 & Task 02).
 * =========================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * // WEEK 9 - TASK 03
     */
    public function up(): void
    {
        // WEEK 9 - TASK 03
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'fitur')) {
                $table->text('fitur')->nullable()->after('badge');
            }
        });
    }

    /**
     * Reverse the migrations.
     * // WEEK 9 - TASK 03
     */
    public function down(): void
    {
        // WEEK 9 - TASK 03
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'fitur')) {
                $table->dropColumn('fitur');
            }
        });
    }
};
