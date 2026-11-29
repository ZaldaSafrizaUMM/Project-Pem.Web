<?php

namespace App\Models;

// WEEK 9 - TASK 02: Import Model Eloquent
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * =========================================================================
 * IMPLEMENTASI WEEK 9 - TASK 02: BUILD PROGRAM/SERVICE MODEL
 * Menghubungkan tabel 'services' dengan Laravel menggunakan Eloquent Model.
 * =========================================================================
 */
class Service extends Model
{
    use HasFactory;

    // WEEK 9 - TASK 02: Menentukan nama tabel yang dihubungkan ke model
    protected $table = 'services';

    // WEEK 9 - TASK 02: Mass Assignment - Kolom yang dapat diisi
    // Mencakup kolom wajib (nama, deskripsi) dan kolom pendukung SHIFT
    protected $fillable = [
        'nama',
        'deskripsi',
        'kategori',
        'kategori_label',
        'harga',
        'ikon',
        'badge',
    ];
}
