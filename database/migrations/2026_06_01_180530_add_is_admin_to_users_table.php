<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public static function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 🔥 Додаємо булеве поле (true/false). За замовчуванням усі нові користувачі — клієнти (false)
            $table->boolean('is_admin')->default(false)->after('email');
        });
    }

    public static function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Видаляємо поле у разі відкату міграції
            $table->dropColumn('is_admin');
        });
    }
};