<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('chats', function (Blueprint $table) {

        if (!Schema::hasColumn('chats', 'product_id')) {

            $table->foreignId('product_id')
                ->nullable()
                ->after('user_id')
                ->constrained('bouquet_products')
                ->cascadeOnDelete();
        }

    });
}

    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {

            $table->dropForeign(['product_id']);
            $table->dropColumn('product_id');

        });
    }
};
