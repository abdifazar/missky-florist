<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // Buat Admin
    \App\Models\User::factory()->create([
        'name' => 'Admin Missky',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('12345678'),
        'role' => 'admin',
    ]);

    // Buat User (Pelanggan)
    \App\Models\User::factory()->create([
        'name' => 'Pelanggan Setia',
        'email' => 'user@gmail.com',
        'password' => bcrypt('123456789'),
        'role' => 'user',
    ]);

    // KARYAWAN
        \App\Models\User::factory()->create([
            'name' => 'Karyawan Missky',
            'email' => 'karyawan@gmail.com',
            'password' => bcrypt('12345678'),
            'role' => 'karyawan',
        ]);
}
}
