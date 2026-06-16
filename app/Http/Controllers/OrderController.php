<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Mail\OrderReceiptMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
    'city_ref' => 'required|string',
    'city_name' => 'required|string', 
    'warehouse_ref' => 'required|string',
    'warehouse_name' => 'required|string', 
    'customer_name' => 'required|string|max:255',
    'email' => 'required|email',
    'phone' => 'required|string|min:10',
        ]);

        $cartItems = session()->get('cart', []);

        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Ваш кошик порожній!');
        }

        $totalPrice = collect($cartItems)->sum(fn($item) => $item['price'] * $item['quantity']);

        DB::beginTransaction();

        try {

$order = Order::create([
    'user_id' => Auth::id() ?? 1, 
    'total_price' => $totalPrice,
    'status' => 'paid', 
    
    'delivery_city_ref' => $request->input('city_ref'),
    'delivery_warehouse_ref' => $request->input('warehouse_ref'),
    
    'city_name' => $request->input('city_name'), 
    'warehouse_name' => $request->input('warehouse_name'),
]);

            foreach ($cartItems as $itemId => $item) {
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'] ?? null,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                if (isset($item['variant_id'])) {
                    $variant = ProductVariant::find($item['variant_id']);
                    if ($variant) {
                        $variant->decrement('stock', $item['quantity']);
                    }
                }
            }

            $userEmail = Auth::user() ? Auth::user()->email : $request->input('email');

            if ($userEmail) {
                Mail::to($userEmail)->send(new OrderReceiptMail($order, $cartItems));
            }

            DB::commit();

            session()->forget('cart');

            return redirect()->route('order.success')->with('success', 'Замовлення успішно оформлено!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order Store Failure: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Сталася помилка при оформленні замовлення. Спробуйте ще раз.');
        }
    }
}