<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Mail\OrderReceiptMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{

public function createPayment(Request $request)
{
        
    $request->validate([
        'customer_name'  => 'required|string|max:255',
        'customer_email' => 'required|email|max:255',
        'customer_phone' => 'required|string|max:20',
        'city_ref'       => 'required|string',
        'city_name'      => 'required|string', 
        'warehouse_ref'  => 'required|string',
        'warehouse_name' => 'required|string', 
    ]);

        $cartItems = session()->get('cart', []);
        $amount = (int) $request->input('total_amount', 100);

        DB::beginTransaction();
        try {
           $order = Order::create([
    'user_id'                => Auth::check() ? Auth::id() : null,
    'order_reference'        => 'TEA_' . time(),
    'customer_name'          => $request->input('customer_name'),
    'customer_email'         => $request->input('customer_email'),
    'customer_phone'         => $request->input('customer_phone'),
    'delivery_city_ref'      => $request->input('city_ref'),
    'delivery_warehouse_ref' => $request->input('warehouse_ref'),
    'city_name'              => $request->input('city_name'),
    'warehouse_name'         => $request->input('warehouse_name'),
    'total_amount'           => $amount,
    'status'                 => 'pending',
]);
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'] ?? null,
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ]);
            }

            DB::commit();
            
            return $this->generateWayForPayForm($order);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order Initialization Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Помилка оформлення.');
        }
    }

    public function retryPayment(Request $request)
{
    $request->validate(['order_id' => 'required|exists:orders,id']);

    $order = Order::findOrFail($request->order_id);

    if ($order->user_id !== Auth::id() || $order->status !== 'pending') {
        return redirect()->back()->with('error', 'Цей платіж вже не можна повторити.');
    }

    $order->order_reference = 'TEA_' . time();
    $order->save();

    return $this->generateWayForPayForm($order);
}

private function generateWayForPayForm(Order $order)
{
    $merchantAccount = 'test_merch_n1';
    $merchantSecret = 'flk3409refn54t54t*FNJRET';
    $merchantDomain = 'http://localhost';

    $amountString = number_format((float) $order->total_amount, 2, '.', ''); 
    $orderDate = time();

    $signParams = [
        $merchantAccount,
        $merchantDomain,
        $order->order_reference,
        $orderDate,
        $amountString,
        'UAH',
        'TeaGardenOrder',
        '1',
        $amountString
    ];

    $signString = implode(';', $signParams);
    $merchantSignature = hash_hmac('md5', $signString, $merchantSecret);

    $fields = [
        'merchantAccount' => $merchantAccount,
        'merchantAuthType' => 'SimpleSignature',
        'merchantDomainName' => $merchantDomain,
        'merchantSignature' => $merchantSignature,
        'orderReference' => $order->order_reference,
        'orderDate' => $orderDate,
        'amount' => $amountString,
        'currency' => 'UAH',
        'productName[]' => 'TeaGardenOrder',
        'productCount[]' => 1,
        'productPrice[]' => $amountString,
        'clientFirstName' => $order->customer_name,
        'clientLastName' => 'TeaGarden',
        'clientEmail' => 'no-reply@wayforpay-fake.com', 
        'clientPhone' => preg_replace('/[^0-9]/', '', $order->customer_phone),
        'returnUrl' => route('payment.success') . '?order_reference=' . $order->order_reference,
        'serviceUrl' => route('payment.callback'),
        'language' => 'UA'
    ];

    $html = '<form id="wfp_form" action="https://secure.wayforpay.com/pay" method="POST">';
    foreach ($fields as $key => $value) {
        $html .= '<input type="hidden" name="' . htmlspecialchars($key) . '" value="' . htmlspecialchars($value) . '">';
    }
    $html .= '</form><script>document.getElementById("wfp_form").submit();</script>';

    return response($html);
}

    /**
     * Сторінка успіху (Повернення користувача)
     */
    public function success(Request $request)
    {
            Log::info('Session ID: ' . session()->getId());
    Log::info('Auth Check: ' . (Auth::check() ? 'YES' : 'NO'));
        $reference = $request->input('order_reference') ?? $request->input('orderReference');
        
        Log::info('WayForPay success hit. Reference caught: ' . ($reference ?? 'NULL'));

        if ($reference) {
            $order = Order::where('order_reference', $reference)->first();

            if ($order && $order->status === 'pending') {
                DB::beginTransaction();
                try {
                    $order->update(['status' => 'paid']);
                    $orderItems = OrderItem::where('order_id', $order->id)->get();
                    foreach ($orderItems as $item) {
                        if ($item->variant_id) {
                            $variant = ProductVariant::find($item->variant_id);
                            if ($variant) {
                                $variant->decrement('stock', $item->quantity);
                            }
                        }
                    }

                    $cartFormat = [];
                    foreach ($orderItems as $item) {
                        $cartFormat[] = [
                            'name'     => $item->product?->name ?? 'Чай з колекції',
                            'weight'   => $item->variant?->weight ?? 'пакування',
                            'quantity' => $item->quantity,
                            'price'    => $item->price,
                        ];
                    }

                    if ($order->customer_email) {
                        Mail::to($order->customer_email)->send(new OrderReceiptMail($order, $cartFormat));
                    }

                    DB::commit();
                    Log::info("Order {$reference} successfully updated to PAID on localhost.");
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error('WFP Success DB Error: ' . $e->getMessage());
                }

                session()->forget('cart');
            }
        }

        $request->session()->save();
        
return redirect()->route('payment.thankyou')
                         ->with('success', 'Дякуємо! Ваше замовлення успішно оплачено.');
    }

    public function callback(Request $request)
    {
        $data = $request->all();
        if (isset($data['transactionStatus']) && $data['transactionStatus'] === 'Approved') {
            $reference = $data['orderReference'];
            $order = Order::where('order_reference', $reference)->first();
            if ($order && $order->status === 'pending') {
                $order->update(['status' => 'paid']);
            }
        }
        return response()->json(['status' => 'accept']);
    }

 
}