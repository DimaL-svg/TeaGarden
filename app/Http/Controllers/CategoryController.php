<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    protected ProductService $productService;
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    public function show(string $slug): View
    {
        $category = $this->productService->getCategoryBySlug($slug);
        return view('category.show', compact('category'));
    }
}