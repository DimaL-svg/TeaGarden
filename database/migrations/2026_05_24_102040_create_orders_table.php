<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // 🔗 Зв'язок з юзером (nullable, бо для гостей тут буде NULL)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            
            // 🧾 Унікальний референс для WayForPay та чеків (наприклад, TEA_1779555461)
            $table->string('order_reference')->unique();
            
            // 👤 Дані покупця (заповнюються завжди: і для гостей, і для авторизованих)
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            
            // 🚚 Доставка Нової Пошти (зберігаємо Ref-ключі з API та текст для адміна)
            $table->string('delivery_city_ref')->nullable();
            $table->string('delivery_warehouse_ref')->nullable();
            $table->string('delivery_address_text')->nullable(); // Наприклад: "Херсон, Відділення №1"
            
            // 📦 Трек-номер Нової Пошти (з'явиться, коли статус зміниться на shipped)
            $table->string('tracking_number')->nullable();
            
            // 💰 Фінанси
            $table->decimal('total_amount', 10, 2); // Сума замовлення (наприклад, 600.00)
            
            // 🔄 Тестові статуси замовлення (дефолт — очікує оплати)
            // Доступні значення: pending, paid, processing, shipped, completed
            $table->string('status')->default('pending');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};