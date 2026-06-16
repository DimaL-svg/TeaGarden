<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Str;

class SeedProductStock extends Command
{
    protected $signature = 'app:seed-product-stock';
    protected $description = 'Генерація фіксованого факування (50г або 1 шт) та залишків для варіантів товарів';

    public function handle()
    {
        $products = Product::all();

        if ($products->isEmpty()) {
            $this->error('❌ Товарів у базі не знайдено!');
            return Command::FAILURE;
        }

        $this->info("📦 Починаємо оновлення варіантів для {$products->count()} товарів...");

        foreach ($products as $product) {
            // 1. Очищення старих варіантів для уникнення дублікатів
            $product->variants()->delete();

            // 2. Визначення типу товару (штучний чи ваговий)
            $weight = $this->determineWeight($product);
            
            // 3. Розрахунок ціни (існуюча або випадкова)
            $price = $product->price ?? rand(120, 380);

            // 4. Створення нового варіанту
            $product->variants()->create([
                'weight' => $weight,
                'price'  => $price,
                'stock'  => rand(10, 45),
            ]);

            $this->line("✅ Створено: {$product->name} — {$weight} ({$price}₴)");
        }

        $this->info('🎉 Генерацію завершено!');
        return Command::SUCCESS;
    }

    /**
     * Визначає факування на основі назви та категорії
     */
    private function determineWeight($product): string
    {
        $nameLower = Str::lower($product->name);
        $catLower = Str::lower($product->sub_category ?? '');

        $pieceItems = ['мандарин', 'точа', 'таблетка', 'кубик', 'піала', 'чайник', 'набір', 'гайвань'];
        $pieceCategories = ['посуд', 'аксесуари'];

        $isPiece = Str::contains($nameLower, $pieceItems) || Str::contains($catLower, $pieceCategories);

        return $isPiece ? '1 шт' : '50г';
    }
}