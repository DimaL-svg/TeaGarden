<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $popularProducts = Product::with('category')
            ->where('is_popular', true)
            ->take(8) 
            ->get();

        return view('home', compact('categories', 'popularProducts'));

    }

}