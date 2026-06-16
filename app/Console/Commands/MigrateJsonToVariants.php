<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\ProductVariant;

class MigrateJsonToVariants extends Command
{
    protected $signature = 'app:migrate-json-to-variants';
    protected $description = 'Перенесення даних про ціни та залишки з JSON у таблицю ProductVariant';

    public function handle()
    {
        $products = Product::all();
        
        if ($products->isEmpty()) {
            $this->error('Товарів для міграції не знайдено.');
            return Command::FAILURE;
        }

        $this->info("🔄 Починаємо міграцію даних...");

        foreach ($products as $product) {
            // Перевірка наявності даних
            if (!is_array($product->prices)) continue;

            // Ітерація по масиву цін для створення окремих варіантів
            foreach ($product->prices as $weight => $price) {
                
                // Визначення залишку (використовуємо наявний або генеруємо заглушку)
                $currentStock = $product->stock[$weight] ?? rand(5, 20);

                // Створення запису в таблиці варіантів
                ProductVariant::create([
                    'product_id' => $product->id,
                    'weight'     => $weight,
                    'price'      => $price,
                    'stock'      => $currentStock,
                ]);
            }
            
            $this->line("✅ Варіанти для '{$product->name}' перенесено.");
        }

        $this->info("🎉 Міграція завершена!");
        return Command::SUCCESS;
    }
}