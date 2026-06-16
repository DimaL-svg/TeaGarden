<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;        
use App\Models\Attribute;   
use App\Models\Order;       
use App\Models\Article;     

class TeaGardenSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. АДМІНІСТРАТОРИ (AdminUsers)
        // ==========================================
        $admin = User::updateOrCreate(
            ['email' => 'admin@teagarden.com'],
            [
                'name' => 'Дмитро Литвиненко',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // ==========================================
        // 2. ХАРАКТЕРИСТИКИ (Attributes)
        // ==========================================
        Attribute::updateOrCreate(['slug' => 'rik-zboru'], ['name' => 'Рік збору']);
        Attribute::updateOrCreate(['slug' => 'region'], ['name' => 'Регіон']);
        Attribute::updateOrCreate(['slug' => 'efekt'], ['name' => 'Ефект']);

        // ==========================================
        // 3. УЧАСНИКИ КЛУБУ (Користувачі)
        // ==========================================
        $member1 = User::updateOrCreate(
            ['email' => 'kovalenko@gmail.com'],
            [
                'name' => 'Олексій Коваленко',
                'password' => Hash::make('member123'),
            ]
        );

        $member2 = User::updateOrCreate(
            ['email' => 'melnik.anya@gmail.com'],
            [
                'name' => 'Анна Мельник',
                'password' => Hash::make('member123'),
            ]
        );

        // ==========================================
        // 4. ЧАСОПИС (Articles)
        // ==========================================
Article::updateOrCreate(
            ['slug' => 'shu-chy-shen-z-chogo-pochaty'],
            [
                'title' => 'Шу чи Шен: З чого почати знайомство з Пуерами?',
                'tag' => 'Гайд для новачків',
                'image' => 'articles/puer-guide.jpg',
                'published_at' => now(),
                'excerpt' => 'Короткий путівник головними відмінностями темних та зелених пуерів.', // 🔥 Додано обов'язкове поле
                'content' => '<h1>Головні відмінності pueriv</h1><p>Шу пуер — це темний, глибокий чай із землянистими нотками. Шен — зелений і живий.</p>', 
            ]
        );

        Article::updateOrCreate(
            ['slug' => 'efekt-gaba-chayu-nauka-proty-mifiv'],
            [
                'title' => 'Ефект Габа чаю: Наука проти міфів',
                'tag' => 'Чайне здоров\'я',
                'image' => 'articles/gaba-science.jpg',
                'published_at' => now()->subDays(2),
                'excerpt' => 'Розбираємося, як ГАМК впливає на мозок розробника під час стресу.', // 🔥 Додано обов'язкове поле
                'content' => '<h1>Що таке ГАМК (GABA)?</h1><p>Допомагає долати стрес, покращує концентрацію та фокусує мозок.</p>',
            ]
        );

        // ==========================================
        // 5. ЗАМОВЛЕННЯ (Orders)
        // ==========================================
        Order::updateOrCreate(
            ['order_reference' => 'TG-1700000000-1'], 
            [
                'user_id' => $member1->id,
                'customer_name' => 'Олексій Коваленко',
                'customer_email' => 'kovalenko@gmail.com',
                'customer_phone' => '+380951112233',
                'delivery_city_ref' => 'Київ',
                'delivery_warehouse_ref' => 'Відділення №15',
                'delivery_address_text' => 'вул. Хрещатик, 22',
                'tracking_number' => '20450099887766',
                'total_amount' => 850.00,
                'status' => 'Нове',
            ]
        );

        Order::updateOrCreate(
            ['order_reference' => 'TG-1700000000-2'],
            [
                'user_id' => $member2->id,
                'customer_name' => 'Анна Мельник',
                'customer_email' => 'melnik.anya@gmail.com',
                'customer_phone' => '+380674445566',
                'delivery_city_ref' => 'Львів',
                'delivery_warehouse_ref' => 'Поштомат №4432',
                'delivery_address_text' => 'вул. Зелена, 12',
                'tracking_number' => '20450011223344',
                'total_amount' => 1420.00,
                'status' => 'Оплачено',
            ]
        );
    }
}