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
        $data = $this->validateProduct($request);
        $data['slug'] = Str::slug($data['name']);
        $data['setup_fee'] = $data['setup_fee'] ?? 0;
        $data['is_active'] = $request->has('is_active');
        $this->processPteroFields($request, $data);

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
        $data = $this->validateProduct($request);
        $data['slug'] = Str::slug($data['name']);
        $data['setup_fee'] = $data['setup_fee'] ?? 0;
        $data['is_active'] = $request->has('is_active');
        $this->processPteroFields($request, $data);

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

    protected function validateProduct(Request $request): array
    {
        $rules = [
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
        ];

        if (config('pterodactyl.enabled')) {
            $rules += [
                'pterodactyl_egg_id' => 'nullable|integer',
                'pterodactyl_nest_id' => 'nullable|integer',
                'pterodactyl_node_id' => 'nullable|integer',
                'pterodactyl_docker_image' => 'nullable|string|max:500',
                'pterodactyl_startup' => 'nullable|string|max:1000',
                'pterodactyl_environment' => 'nullable|string',
                'pterodactyl_cpu_limit' => 'nullable|integer|min:0',
                'pterodactyl_memory_limit' => 'nullable|integer|min:0',
                'pterodactyl_disk_limit' => 'nullable|integer|min:0',
                'pterodactyl_io_limit' => 'nullable|integer|min:10|max:1000',
                'pterodactyl_swap_limit' => 'nullable|integer',
                'pterodactyl_database_limit' => 'nullable|integer|min:0',
                'pterodactyl_allocation_limit' => 'nullable|integer|min:0',
                'pterodactyl_backup_limit' => 'nullable|integer|min:0',
            ];
        }

        return $request->validate($rules);
    }

    protected function processPteroFields(Request $request, array &$data): void
    {
        if (!config('pterodactyl.enabled')) return;

        // Decode environment JSON string to array for the model cast
        if (!empty($data['pterodactyl_environment'])) {
            $decoded = json_decode($data['pterodactyl_environment'], true);
            $data['pterodactyl_environment'] = is_array($decoded) ? $decoded : null;
        } else {
            $data['pterodactyl_environment'] = null;
        }
    }
}
