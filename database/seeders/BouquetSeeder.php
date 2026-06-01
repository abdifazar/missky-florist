<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BouquetProduct; // - Penting agar model dikenali
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BouquetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kode diletakkan DI DALAM fungsi run
        BouquetProduct::create([
            'name' => 'Rose Romance Bouquet',
            'slug' => 'rose-romance',
            'description' => 'Buket mawar merah premium isi 12 tangkai.',
            'price' => 250000,
            'stock' => 10,
            'is_active' => true,
        ]);

        // Anda bisa menambah data lain di sini jika mau
    }
}