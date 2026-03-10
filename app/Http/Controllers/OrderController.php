<?php

namespace App\Http\Controllers;

use App\Extensions\ExtensionManager;
use App\Jobs\ProvisionServer;
use App\Models\Coupon;
use App\Models\CouponUse;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            'coupon_code' => 'nullable|string|max:50',
        ]);

        $product = Product::where('is_active', true)->findOrFail($request->product_id);

        if (!$product->inStock()) {
            return back()->with('error', 'This product is out of stock.');
        }

        // Resolve coupon if provided
        $coupon = null;
        $discount = 0;
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
            if (!$coupon || !$coupon->isValid($request->user()->id, $product->id)) {
                return back()->withInput()->with('error', 'Invalid or expired coupon code.');
            }
            $discount = $coupon->calculateDiscount($product->price + $product->setup_fee);
        }

        $service = null;
        $order = null;

        DB::transaction(function () use ($request, $product, $coupon, $discount, &$order, &$service) {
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

            $hasExtension = (bool) ExtensionManager::forProduct($product);

            $service = Service::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'status' => $hasExtension ? 'provisioning' : 'active',
                'billing_cycle' => $request->billing_cycle,
                'amount' => $product->price,
                'next_due_date' => now()->addMonth(),
            ]);

            $subtotal = $product->price + $product->setup_fee;
            $total = max(0, $subtotal - $discount);

            $invoice = Invoice::create([
                'invoice_number' => Invoice::nextInvoiceNumber(),
                'user_id' => $request->user()->id,
                'service_id' => $service->id,
                'order_id' => $order->id,
                'issue_date' => now(),
                'due_date' => now()->addDays(14),
                'status' => 'sent',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'coupon_id' => $coupon?->id,
                'total' => $total,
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

            // Record coupon usage
            if ($coupon) {
                $coupon->increment('uses');
                CouponUse::create([
                    'coupon_id' => $coupon->id,
                    'user_id' => $request->user()->id,
                    'invoice_id' => $invoice->id,
                ]);
            }
        });

        // Dispatch provisioning as background job
        if ($service && ExtensionManager::forProduct($product)) {
            ProvisionServer::dispatch($service, $product);
        }

        // Send service activated email
        if ($service) {
            try {
                EmailService::sendServiceActivated($service);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Failed to send service activated email', ['error' => $e->getMessage()]);
            }
        }

        return redirect()->route('services.show', $service ?? 0)
            ->with('success', "Order #{$order->order_number} placed! Your server is being set up.");
    }

    /**
     * Validate a coupon code via AJAX.
     */
    public function validateCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'product_id' => 'required|exists:products,id',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon || !$coupon->isValid($request->user()->id, (int) $request->product_id)) {
            return response()->json(['valid' => false, 'message' => 'Invalid or expired coupon code.']);
        }

        $product = Product::findOrFail($request->product_id);
        $subtotal = $product->price + $product->setup_fee;
        $discount = $coupon->calculateDiscount($subtotal);
        $newTotal = max(0, $subtotal - $discount);

        return response()->json([
            'valid' => true,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'discount' => number_format($discount, 2),
            'new_total' => number_format($newTotal, 2),
            'message' => $coupon->type === 'percentage'
                ? "{$coupon->value}% off — you save \${$discount}"
                : "\${$discount} off applied!",
        ]);
    }
}
