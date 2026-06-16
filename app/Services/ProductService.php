<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;

class ProductService
{

    public function getCategoryBySlug(string $slug)
    {
        $subCategory = request('sub_category');
        $searchQuery = request('query'); 

        return Category::where('slug', $slug)
            ->with(['products' => function ($query) use ($subCategory, $searchQuery) {
                $query->with('attributes');
                if ($subCategory) {
                    $query->where('sub_category', $subCategory);
                }

                if ($searchQuery) {
                    $query->where(function ($mainQuery) use ($searchQuery) {
                        $mainQuery->where('name', 'like', '%' . $searchQuery . '%')
                                  ->orWhere('sub_category', 'like', '%' . $searchQuery . '%')
                                  ->orWhereHas('attributes', function ($attrQuery) use ($searchQuery) {
                                      $attrQuery->where('attribute_product.value', 'like', '%' . $searchQuery . '%');
                                  });
                    });
                }
            }])
            ->firstOrFail();
    }

    public function searchAllProducts(?string $searchQuery)
    {
        if (!$searchQuery) {
            return collect();
        }

        return Product::with(['attributes', 'category'])
            ->where(function ($query) use ($searchQuery) {
                $query->where('name', 'like', '%' . $searchQuery . '%')
                      ->orWhere('sub_category', 'like', '%' . $searchQuery . '%')
                      ->orWhereHas('attributes', function ($attrQuery) use ($searchQuery) {
                          $attrQuery->where('attribute_product.value', 'like', '%' . $searchQuery . '%');
                      })
                      ->orWhereHas('category', function ($catQuery) use ($searchQuery) {
                          $catQuery->where('name', 'like', '%' . $searchQuery . '%');
                      });
            })
            ->get();
    }

    public function getProductById(int $id): Product
    {
        return Product::with('attributes')->findOrFail($id);
    }
}