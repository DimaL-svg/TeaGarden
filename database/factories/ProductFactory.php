<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $puerNames = ['Старий млинець', 'Золотий пуер', 'Королівський Шу', 'Зелений Шен', 'Пуер в мандарині', 'Палацовий пуер'];

        return [
            'category_id' => 1, 
            'name' => $this->faker->randomElement($puerNames) . ' ' . $this->faker->numberBetween(100, 999),
            'sub_category' => $this->faker->randomElement(['Шу', 'Шен']),
            'prices' => [
                '25г' => $this->faker->numberBetween(100, 250),
                '50г' => $this->faker->numberBetween(260, 500),
                '100г' => $this->faker->numberBetween(510, 900),
            ],
            'label' => $this->faker->randomElement(['new', 'hot', null]),
            'is_popular' => $this->faker->boolean(30), 
            'image' => 'images/products/mandarin.jpg', 
        ];
    }
}