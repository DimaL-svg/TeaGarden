<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Запуск міграції (видаляємо зайве).
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Видаляємо старі JSON-колонки
            $table->dropColumn(['prices', 'stock']);
        });
    }

    /**
     * Відкат міграції (якщо треба буде повернути назад).
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Повертаємо їх назад (після label, наприклад)
            $table->json('prices')->nullable()->after('description');
            $table->json('stock')->nullable()->after('prices');
        });
    }
};