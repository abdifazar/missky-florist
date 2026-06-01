<?php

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
    Schema::create('bouquet_products', function (Blueprint $table) {
        $table->id();
        $table->string('name');          // Nama buket bunga
        $table->string('slug')->unique(); // URL ramah SEO
        $table->text('description');    // Deskripsi bunga
        $table->decimal('price', 12, 2); // Harga (misal: 150000.00)
        $table->integer('stock');        // Jumlah stok
        $table->string('image')->nullable(); // Nama file foto bunga
        $table->boolean('is_active')->default(true); // Status tampil/tidak
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bouquet_products');
    }
};
