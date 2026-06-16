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
        Schema::create('attribute_product', function (Blueprint $table) {
            $table->id();
            
            // 🔥 Зв'язок з товаром (при видаленні товару — видаляться і його характеристики)
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            // 🔥 Зв'язок з довідником характеристик
            $table->foreignId('attribute_id')->constrained()->onDelete('cascade');
            
            // 🔥 Текстове значення (наприклад: "2015", "Юньнань", "Бадьорість")
            $table->string('value');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attribute_product');
    }
};