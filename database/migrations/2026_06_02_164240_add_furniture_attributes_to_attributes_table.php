<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Додаємо Матеріал
        DB::table('attributes')->updateOrInsert(
            ['slug' => 'material'],
            [
                'name' => 'Матеріал',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Додаємо Об'єм
        DB::table('attributes')->updateOrInsert(
            ['slug' => 'volume'],
            [
                'name' => 'Об\'єм',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // У разі відкату міграції — видаляємо ці характеристики
        DB::table('attributes')->whereIn('slug', ['material', 'volume'])->delete();
    }
};