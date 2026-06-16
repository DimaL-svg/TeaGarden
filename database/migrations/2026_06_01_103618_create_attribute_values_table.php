<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attribute_values', function (Blueprint $table) {
            $table->id();
            // Зв'язок із головною групою характеристик
            $table->foreignId('attribute_id')->constrained()->cascadeOnDelete(); 
            $table->string('value'); // Наприклад: "2018 рік", "Млинець (Блин)", "Розсипний"
            $table->string('slug')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attribute_values');
    }
};