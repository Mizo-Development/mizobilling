<?php

namespace App\Http\Controllers;

use App\Extensions\ExtensionManager;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        $service = null;
        $order = null;

        DB::transaction(function () use ($request, $product, &$order, &$service) {
            $order = Order::create([
                'order_number' => Order::nextOrderNumber(),
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'billing_cycle' => $request->billing_cycle,
                'amount' => $product->price,
                'setup_fee' => $product->setup_fee,
                'status' => 'active',
                'notes' => $request->notes,
            ]);

            if ($product->stock > 0) {
                $product->decrement('stock');
            }

            $service = Service::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'status' => 'active',
                'billing_cycle' => $request->billing_cycle,
                'amount' => $product->price,
                'next_due_date' => now()->addMonth(),
            ]);

            $subtotal = $product->price + $product->setup_fee;
            $invoice = Invoice::create([
                'invoice_number' => Invoice::nextInvoiceNumber(),
                'user_id' => $request->user()->id,
                'service_id' => $service->id,
                'order_id' => $order->id,
                'issue_date' => now(),
                'due_date' => now()->addDays(14),
                'status' => 'sent',
                'subtotal' => $subtotal,
                'total' => $subtotal,
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $product->name . ' - ' . ucfirst(str_replace('_', ' ', $request->billing_cycle)),
                'quantity' => 1,
                'unit_price' => $product->price,
                'amount' => $product->price,
            ]);

            if ($product->setup_fee > 0) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => 'Setup Fee',
                    'quantity' => 1,
                    'unit_price' => $product->setup_fee,
                    'amount' => $product->setup_fee,
                ]);
            }
        });

        // Provision via extension if product has one configured
        $extError = null;
        if ($service) {
            $ext = ExtensionManager::forProduct($product);
            if ($ext) {
                try {
                    $ext->create($service, $product);
                } catch (\Exception $e) {
                    Log::error("Extension provisioning failed for service #{$service->id}: " . $e->getMessage());
                    $extError = $ext->getName() . ' server creation failed: ' . $e->getMessage();
                }
            }
        }

        $redirect = redirect()->route('services.index')
            ->with('success', "Order #{$order->order_number} placed — service & invoice created!");

        if ($extError) {
            $redirect->with('error', $extError);
        }

        return $redirect;
    }
}
