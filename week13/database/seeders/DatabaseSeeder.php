<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            MitraApplicationSeeder::class,
        ]);

        // Seed Akun Default Pelanggan, Mitra, dan Admin
        User::updateOrCreate(
            ['email' => 'pelanggan@shift.id'],
            [
                'name'     => 'Dimas Pratama',
                'phone'    => '0812-3456-7890',
                'role'     => 'pelanggan',
                'password' => Hash::make('pelanggan123'),
            ]
        );

        // // WEEK 13 - SPLIT MITRA PORTAL: pisahkan akun default Mitra Pindahan & Mitra Bersih-Bersih
        User::updateOrCreate(
            ['email' => 'budi.santoso@shift.id'],
            [
                'name'     => 'Budi Santoso',
                'phone'    => '0812-3456-7801',
                'role'     => 'mitra_driver',
                'password' => Hash::make('mitra123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'siti.maryam@shift.id'],
            [
                'name'     => 'Siti Maryam',
                'phone'    => '0813-8899-1122',
                'role'     => 'mitra_cleaner',
                'password' => Hash::make('mitra123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@shift.id'],
            [
                'name'     => 'Administrator SHIFT',
                'phone'    => '0811-0000-1111',
                'role'     => 'admin',
                'password' => Hash::make('shiftadmin123'),
            ]
        );
    }
}
