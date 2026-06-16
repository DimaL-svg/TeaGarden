<?php



namespace Database\Seeders;



use Illuminate\Database\Seeder;

use App\Models\Product;

use App\Models\Category;



class ProductSeeder extends Seeder

{

    public function run(): void

    {


       $oolong = Category::where('slug', 'oolong')->first();



    $oolongProducts = [

    [

        'name' => 'Те Гуань Инь "Ван" (Железная Бодхисаттва)',

        'sub_category' => 'Те Гуань Инь',

        'description' => 'Знаменитый южнофуцзяньский улун. Яркий цветочный аромат с нотами сирени и длительным сладким послевкусием.',

        'image' => 'https://admin.newtea.ua/files/styles/product_card_mobile_webp/public/product/3w7a9665_1.png.webp',

        'prices' => ['25g' => 120, '50g' => 230, '100g' => 440]

    ],

    [

        'name' => 'Да Хун Пао "Красный Халат" (Нуо Ми)',

        'sub_category' => 'Да Хун Пао',

        'description' => 'Сильноферментированный утесный улун. Пряный, печеный вкус с нотками огня и карамели.',

        'image' => 'https://ch.od.ua/image/cache/catalog/ulun/da_hun_pao_premium/Da_Hun_Pao_Premium-855x855_0.JPG',

        'prices' => ['25g' => 150, '50g' => 280, '100g' => 520]

    ],

    [

        'name' => 'Габа Алишань "Изумруд"',

        'sub_category' => 'Габа Улун',

        'description' => 'Тайваньский улун, прошедший ферментацию без доступа кислорода. Повышенное содержание ГАМК помогает концентрации и спокойствию.',

        'image' => 'https://puretea.com.ua/cdn/shop/files/te-guan-in-gaba2.jpg?v=1765557033&width=1100',

        'prices' => ['25g' => 180, '50g' => 340, '100g' => 650]

    ]

];



foreach ($oolongProducts as $item) {

    Product::create([

        'category_id' => $oolong->id,

        'name' => $item['name'],

        'sub_category' => $item['sub_category'],

        'description' => $item['description'],

        'image' => $item['image'],

        'prices' => $item['prices'],

    ]);

}



// --- ЗЕЛЕНЫЙ ЧАЙ ---

$greenTea = Category::where('slug', 'green-tea')->first();



$greenProducts = [

    [

        'name' => 'Си Ху Лунцзин (Колодец Дракона)',

        'sub_category' => 'Лун Цзин',

        'description' => 'Самый известный зеленый чай Китая. Плоские листочки, аромат жареных семечек и нежный весенний вкус.',

        'image' => 'https://chaguan.com.ua/cdn/shop/products/1_0540a12d-3ca8-403a-aa82-9222fd2406ad.jpg?v=1767469019&width=3840',

        'prices' => ['25g' => 210, '50g' => 400, '100g' => 780]

    ],

    [

        'name' => 'Моли Лун Чжу (Жасминовая Жемчужина Дракона)',

        'sub_category' => 'Жасминовый',

        'description' => 'Зеленый чай, вручную скрученный в шарики и ароматизированный свежими цветами жасмина.',

        'image' => 'https://teaplace.com.ua/upload/resize_cache/iblock/2b9/540_540_2/jasmine_mo_li_hua.jpg',

        'prices' => ['50g' => 195, '100g' => 370]

    ]

];



foreach ($greenProducts as $item) {

    Product::create([

        'category_id' => $greenTea->id,

        'name' => $item['name'],

        'sub_category' => $item['sub_category'],

        'description' => $item['description'],

        'image' => $item['image'],

        'prices' => $item['prices'],

    ]);

}

    }

}