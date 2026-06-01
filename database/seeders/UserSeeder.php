<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@missky.com',
            'password' => Hash::make('12345678'), // Ganti dengan password aman
            'role' => 'admin',
        ]);
    }
}