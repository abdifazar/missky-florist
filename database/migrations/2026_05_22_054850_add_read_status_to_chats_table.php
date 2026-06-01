<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chats', function (Blueprint $table) {

            if (!Schema::hasColumn('chats', 'is_read_user')) {
                $table->boolean('is_read_user')->default(true);
            }

            if (!Schema::hasColumn('chats', 'is_read_employee')) {
                $table->boolean('is_read_employee')->default(true);
            }

        });
    }

    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {

            if (Schema::hasColumn('chats', 'is_read_user')) {
                $table->dropColumn('is_read_user');
            }

            if (Schema::hasColumn('chats', 'is_read_employee')) {
                $table->dropColumn('is_read_employee');
            }

        });
    }
};