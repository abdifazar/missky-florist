<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chats', function (Blueprint $table) {

            $table->unsignedBigInteger('order_id')
                  ->nullable()
                  ->change();

        });
    }

    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {

            $table->unsignedBigInteger('order_id')
                  ->nullable(false)
                  ->change();

        });
    }
};