<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\View\View;
use App\Models\Product;
use Illuminate\Http\Request;
class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function show(int $id): View
    {
        $product = $this->productService->getProductById($id);
        
        return view('pages.product-show', compact('product')); 
    }
    public function search(Request $request)
{
    $query = $request->input('query');

    if (!$query) {
        return redirect()->back();
    }

    $queryLower = mb_strtolower(trim($query), 'UTF-8');

    if (in_array($queryLower, ['посуд', 'аксесуари', 'чайники', 'піали'])) {
        return redirect()->route('category.show', 'accessories');
    }
    if (in_array($queryLower, ['пуер', 'пуери', 'шу', 'шен', 'puerh'])) {
        return redirect()->route('category.show', 'puerh');
    }
    if (in_array($queryLower, ['улун', 'улуни', 'oolong'])) {
        return redirect()->route('category.show', 'oolong');
    }

    $products = Product::query()
        ->with(['variants', 'attributes']) // Для швидкості
        ->where('name', 'LIKE', "%{$query}%")
        ->orWhere('description', 'LIKE', "%{$query}%")
        ->orWhere('sub_category', 'LIKE', "%{$query}%")
        ->orWhereHas('category', function ($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%");
        })
        ->get();

    return view('category.show', compact('products', 'query'));
}
}