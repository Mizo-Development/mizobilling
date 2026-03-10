<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('sort_order')->get();
        $categorySlug = $request->query('category');

        $query = Product::where('is_active', true)->with('category');

        if ($categorySlug) {
            $query->whereHas('category', fn($q) => $q->where('slug', $categorySlug));
        }

        $products = $query->orderBy('sort_order')->get();

        return view('store', compact('categories', 'products', 'categorySlug'));
    }
}
