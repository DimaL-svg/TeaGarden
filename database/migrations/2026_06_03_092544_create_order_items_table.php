<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Зв'язок із головною таблицею orders (при видаленні замовлення видаляться і позиції)
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            
            // Зв'язок із товаром
            $table->foreignId('product_id')->constrained('products');
            
            // Зв'язок із варіантом факування (nullable, якщо раптом є товар без варіантів)
            $table->foreignId('variant_id')->nullable()->constrained('product_variants');
            
            $table->integer('quantity'); // Кількість пачок / млинців
            $table->decimal('price', 10, 2); // Фіксуємо ціну на момент покупки!
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};