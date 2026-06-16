<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use App\Services\NovaPoshtaService;
class CartController extends Controller
{
    /**
     * Перегляд кошика
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'totalAmount'));
    }

    public function add(Request $request)
    {

        $productId = $request->input('product_id');
        $quantity = (int) $request->input('quantity', 1);

        $product = Product::with('variants')->findOrFail($productId);
        
        $variant = $product->variants->first();

        if (!$variant) {
            return redirect()->back()->with('error', 'Для цього товару не знайдено ціни та факування.');
        }

        if ($variant->stock < $quantity) {
            return redirect()->back()->with('error', "Вибачте, на складі залишилось всього {$variant->stock} шт.");
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {

            if ($cart[$productId]['quantity'] + $quantity > $variant->stock) {
                $cart[$productId]['quantity'] = $variant->stock;
            } else {
                $cart[$productId]['quantity'] += $quantity;
            }
        } else {

            $cart[$productId] = [
                "product_id" => $product->id,
                "variant_id" => $variant->id,
                "name"       => $product->name,
                "quantity"   => $quantity,
                "price"      => $variant->price,  
                "weight"     => $variant->weight, 
                "image"      => $product->image
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }
    
    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }

public function checkout(Request $request, NovaPoshtaService $novaPoshtaService)
{
    $cart = session()->get('cart', []);
    if (empty($cart)) return redirect()->route('cart.index');

    $totalAmount = 0;
    foreach ($cart as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }

    $cities = $novaPoshtaService->getCities();

    return view('pages.CheckoutAuthChoice', compact('cart', 'totalAmount', 'cities'));
}

public function getWarehousesJson(Request $request, NovaPoshtaService $novaPoshtaService)
{
    $cityRef = $request->get('city_ref');
    
    if (!$cityRef) {
        return response()->json([]);
    }

    $warehouses = $novaPoshtaService->getWarehouses($cityRef);


    return response()->json($warehouses);
}
public function searchCitiesJson(Request $request, NovaPoshtaService $novaPoshtaService)
{
    $query = $request->get('query');
    $cities = $novaPoshtaService->searchCities($query ?? '');
    return response()->json($cities);
}
}