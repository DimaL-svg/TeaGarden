<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class GenerateProductDescriptions extends Command
{
    protected $signature = 'app:generate-product-descriptions';
    protected $description = 'Локальна генерація преміальних описів для чаю без API';

    public function handle()
    {
        $products = Product::all();

        if ($products->isEmpty()) {
            $this->error('❌ Товарів у базі не знайдено!');
            return Command::FAILURE;
        }

        $this->info("🍃 Запуск генератора. Перезаписуємо {$products->count()} описів...");

        // Словник текстових елементів для формування описів
        $elements = [
            'intro'  => ["...", "..."], // Вступні фрази
            'notes'  => ["..." => "..."], // Смакові характеристики
            'effect' => ["...", "..."], // Опис ефекту чаю
            'accent' => ["..." => "..."]  // Індивідуальні особливості
        ];

        foreach ($products as $product) {
            
            // 1. Випадковий вибір базових компонентів
            $intro = $elements['intro'][array_rand($elements['intro'])];
            $effect = $elements['effect'][array_rand($elements['effect'])];
            
            // 2. Підбір смакових характеристик на основі категорії чи назви
            $notes = $this->getMatch($product, $elements['notes'], 'default');

            // 3. Додавання унікальних акцентів, якщо знайдено ключові слова
            $accentText = $this->getMatch($product, $elements['accent'], "");

            // 4. Формування та оновлення опису в базі даних
            $finalDescription = "{$intro} {$notes} {$accentText} {$effect}";
            $product->update(['description' => $finalDescription]);

            $this->info("✅ Оновлено: {$product->name}");
        }

        $this->info('🎉 Генерацію завершено успішно!');
        return Command::SUCCESS;
    }

    /**
     * Допоміжний метод для пошуку відповідностей у словнику
     */
    private function getMatch($product, $data, $default)
    {
        foreach ($data as $key => $text) {
            if ($key !== 'default' && (str_contains($product->sub_category, $key) || str_contains($product->name, $key))) {
                return $text;
            }
        }
        return $default;
    }
}