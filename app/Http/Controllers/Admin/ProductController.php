<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('sort_order')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.products.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'setup_fee' => 'nullable|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,quarterly,semi_annually,annually,biennially,triennially,onetime',
            'cpu' => 'nullable|max:100',
            'ram' => 'nullable|max:100',
            'disk' => 'nullable|max:100',
            'bandwidth' => 'nullable|max:100',
            'stock' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['setup_fee'] = $data['setup_fee'] ?? 0;
        $data['is_active'] = $request->has('is_active');

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'setup_fee' => 'nullable|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,quarterly,semi_annually,annually,biennially,triennially,onetime',
            'cpu' => 'nullable|max:100',
            'ram' => 'nullable|max:100',
            'disk' => 'nullable|max:100',
            'bandwidth' => 'nullable|max:100',
            'stock' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['setup_fee'] = $data['setup_fee'] ?? 0;
        $data['is_active'] = $request->has('is_active');

        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        if ($product->services()->exists()) {
            return back()->with('error', 'Cannot delete product with active services.');
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}
