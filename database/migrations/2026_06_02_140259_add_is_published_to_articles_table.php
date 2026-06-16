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
        Schema::table('articles', function (Blueprint $table) {
            // 🔥 Додаємо булеве поле (TINYINT у MySQL)
            // after('updated_at') каже базі поставити колонку в самий кінець
            $table->boolean('is_published')->default(false)->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Якщо захочемо відкотити міграцію — видаляємо колонку
            $table->dropColumn('is_published');
        });
    }
};