<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create(Request $request)
    {
        $product = Product::where('is_active', true)->findOrFail($request->query('product'));

        $cycles = [
            'monthly' => 'Monthly', 'quarterly' => 'Quarterly',
            'semi_annually' => 'Semi-Annually', 'annually' => 'Annually',
            'biennially' => 'Biennially', 'triennially' => 'Triennially',
            'onetime' => 'One Time',
        ];

        return view('order', compact('product', 'cycles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'billing_cycle' => 'required|in:monthly,quarterly,semi_annually,annually,biennially,triennially,onetime',
        ]);

        $product = Product::where('is_active', true)->findOrFail($request->product_id);

        if (!$product->inStock()) {
            return back()->with('error', 'This product is out of stock.');
        }

        $order = Order::create([
            'order_number' => Order::nextOrderNumber(),
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'billing_cycle' => $request->billing_cycle,
            'amount' => $product->price,
            'setup_fee' => $product->setup_fee,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        if ($product->stock > 0) {
            $product->decrement('stock');
        }

        return redirect()->route('services.index')->with('success', "Order #{$order->order_number} placed successfully!");
    }
}
