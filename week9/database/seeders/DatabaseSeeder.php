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

        User::updateOrCreate(
            ['email' => 'budi.santoso@shift.id'],
            [
                'name'     => 'Budi Santoso',
                'phone'    => '0812-3456-7801',
                'role'     => 'mitra',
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
