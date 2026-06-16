<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Attribute;
use Illuminate\Database\Seeder;

class TeaDetailsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Створюємо або знаходимо глобальні характеристики в довіднику
        $rik = Attribute::firstOrCreate(
            ['slug' => 'rik-zboru'],
            ['name' => 'Рік збору']
        );

        $region = Attribute::firstOrCreate(
            ['slug' => 'region'],
            ['name' => 'Регіон']
        );

        $efekt = Attribute::firstOrCreate(
            ['slug' => 'efekt'],
            ['name' => 'Ефект']
        );

        // 2. Наповнюємо конкретні товари чайними властивостями

        // --- Габа Шу Пуер "Спокій" ---
        $gabaSpokiy = Product::where('name', 'like', '%Спокій%')->first();
        if ($gabaSpokiy) {
            $gabaSpokiy->attributes()->sync([
                $rik->id    => ['value' => '2023 рік'],
                $region->id => ['value' => 'Тайвань (Алішань)'],
                $efekt->id  => ['value' => 'Глибока медитація, зняття стресу 🧘‍♂️'],
            ]);
        }

        // --- Шу Пуер "Мандарин 315" ---
        $mandarin = Product::where('name', 'like', '%Мандарин%')->first();
        if ($mandarin) {
            $mandarin->attributes()->sync([
                $rik->id    => ['value' => '2015 рік'],
                $region->id => ['value' => 'Юньнань, Меньхай'],
                $efekt->id  => ['value' => 'Потужність, сильний тонус та енергія ⚡'],
            ]);
        }

        // --- Шен Пуер "Весняний Світанок" ---
        $svitanok = Product::where('name', 'like', '%Світанок%')->first();
        if ($svitanok) {
            $svitanok->attributes()->sync([
                $rik->id    => ['value' => '2024 рік (свіжий збір)'],
                $region->id => ['value' => 'Гори Буланшань'],
                $efekt->id  => ['value' => 'Ясність думок, свіжість та бадьорість'],
            ]);
        }

        // --- Лапсанг Сушонг "Копчений" ---
        $lapsang = Product::where('name', 'like', '%Копчений%')->first();
        if ($lapsang) {
            $lapsang->attributes()->sync([
                $rik->id    => ['value' => '2023 рік'],
                $region->id => ['value' => 'Фуцзянь (Уїшань)'],
                $efekt->id  => ['value' => 'Зігріває, розслабляє після важкого дня'],
            ]);
        }
    }
}