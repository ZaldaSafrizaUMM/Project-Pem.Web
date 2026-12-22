<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// WEEK 13 - SWEEP: penyimpanan dokumen JSON (orders, profiles, reviews, mitra_documents)
// pengganti tabel Supabase Cloud lama, diakses lewat /shift-api/rest/v1/{koleksi}.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_records', function (Blueprint $table) {
            $table->id();
            $table->string('collection', 60)->index();
            $table->string('owner_id', 64)->nullable()->index();
            $table->json('data');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_records');
    }
};
