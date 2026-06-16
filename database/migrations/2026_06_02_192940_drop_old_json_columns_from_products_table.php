<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        // Видаляємо 'prices' тільки якщо вона дійсно існує в базі
        if (Schema::hasColumn('products', 'prices')) {
            $table->dropColumn('prices');
        }
        
        // Видаляємо 'stock' тільки якщо вона дійсно існує в базі
        if (Schema::hasColumn('products', 'stock')) {
            $table->dropColumn('stock');
        }
    });
}

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('prices')->nullable();
            $table->json('stock')->nullable();
        });
    }
};