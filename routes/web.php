<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- Основні публічні сторінки ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- Каталог та перегляд продукції ---
Route::get('/catalog/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('products.show');

// --- Робота з кошиком ---
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/store', [CartController::class, 'add'])->name('cart.store');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// --- Блог / Статті ---
Route::get('/blog', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/blog/{slug}', [ArticleController::class, 'show'])->name('articles.show');

/*
|--------------------------------------------------------------------------
| Тестова оплата (WayForPay)
|--------------------------------------------------------------------------
*/
Route::post('/payment/create', [PaymentController::class, 'createPayment'])->name('payment.create');
Route::match(['get', 'post'], '/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::post('/payment/retry', [PaymentController::class, 'retryPayment'])->name('payment.retry');

/*
|--------------------------------------------------------------------------
| API для Нової Пошти
|--------------------------------------------------------------------------
*/
Route::get('/api/nova-poshta/warehouses', [CartController::class, 'getWarehousesJson'])->name('api.novaposhta.warehouses');
Route::get('/api/nova-poshta/cities', [CartController::class, 'searchCitiesJson'])->name('api.novaposhta.cities');

/*
|--------------------------------------------------------------------------
| Маршрути оформлення замовлення
|--------------------------------------------------------------------------
*/
// Вибір способу оформлення (авторизований чи гість)
Route::get('/checkout/choice', function () {
    if (Auth::check()) {
        return redirect()->route('cart.checkout'); 
    }

    $cart = session()->get('cart', []);
    $totalAmount = 0;
    foreach ($cart as $item) {
        $totalAmount += ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
    }

    return view('pages.CheckoutAuthChoice', compact('cart', 'totalAmount'));
})->name('checkout.choice');

// Процес оформлення замовлення
Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/checkout/order', [OrderController::class, 'store'])->name('order.store');

/*
|--------------------------------------------------------------------------
| Захищені маршрути (Тільки для авторизованих користувачів)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Особистий кабінет
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
    // Безпечне завершення замовлення
    Route::post('/checkout/order-secure', [CartController::class, 'storeOrder'])->name('cart.storeOrder');

    // Налаштування безпеки
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    
    // Вихід з системи
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        
        return redirect('/');
    })->name('logout');
});

// Сторінка подяки після оплати
Route::get('/payment/thank-you', function () {
    return view('pages.thank-you');
})->name('payment.thankyou');

/*
|--------------------------------------------------------------------------
| Аліаси для авторизації Filament
|--------------------------------------------------------------------------
*/
Route::get('/login', fn() => redirect()->route('home'))->name('login');

/*
|--------------------------------------------------------------------------
| Пошук
|--------------------------------------------------------------------------
*/
Route::get('/search', [App\Http\Controllers\ProductController::class, 'search'])->name('search');

/*
|--------------------------------------------------------------------------
| УНІВЕРСАЛЬНИЙ РОУТ СТОРІНОК 
|
|--------------------------------------------------------------------------
*/
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');