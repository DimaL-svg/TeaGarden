<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    $cat = \App\Models\Category::create([
        'name' => 'Пуер',
        'slug' => 'puerh',
    ]);

    $cat->products()->create([
        'name' => 'Шу Пуер в мандарині, рецепт 315',
        'sub_category' => 'Шу (Чорний)',
        'prices' => [
            '1 шт' => 85,
            '5 шт' => 400,
            '10 шт' => 750
        ],
        'label' => 'new',
        'is_popular' => true,
        'image' => 'images/products/mandarin.jpg'
    ]);
}
}
