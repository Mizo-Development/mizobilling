<?php

namespace App\Http\Controllers\Admin;

use App\Extensions\ExtensionManager;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'product'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'product.category']);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $action = $request->input('action');

        if ($action === 'provision') {
            $service = null;

            DB::transaction(function () use ($order, &$service) {
                $service = Service::create([
                    'user_id' => $order->user_id,
                    'product_id' => $order->product_id,
                    'status' => 'active',
                    'billing_cycle' => $order->billing_cycle,
                    'amount' => $order->amount,
                    'next_due_date' => now()->addMonth(),
                ]);

                $subtotal = $order->amount + $order->setup_fee;
                $invoice = Invoice::create([
                    'invoice_number' => Invoice::nextInvoiceNumber(),
                    'user_id' => $order->user_id,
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
                    'description' => $order->product->name . ' - ' . ucfirst(str_replace('_', ' ', $order->billing_cycle)),
                    'quantity' => 1,
                    'unit_price' => $order->amount,
                    'amount' => $order->amount,
                ]);

                if ($order->setup_fee > 0) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'description' => 'Setup Fee',
                        'quantity' => 1,
                        'unit_price' => $order->setup_fee,
                        'amount' => $order->setup_fee,
                    ]);
                }

                $order->update(['status' => 'active']);
            });

            // Provision via extension if product has one configured
            if ($service) {
                $ext = ExtensionManager::forProduct($order->product);
                if ($ext) {
                    try {
                        $ext->create($service, $order->product);
                    } catch (\Exception $e) {
                        Log::error("Extension provisioning failed for service #{$service->id}: " . $e->getMessage());
                        return redirect()->route('admin.orders.index')
                            ->with('success', 'Order provisioned (service & invoice created).')
                            ->with('error', $ext->getName() . ' server creation failed: ' . $e->getMessage());
                    }
                }
            }

            AuditLog::log('order.provision', $order, ['service_id' => $service?->id]);

            return redirect()->route('admin.orders.index')->with('success', 'Order provisioned — service & invoice created.');
        }

        if ($action === 'cancel') {
            $order->update(['status' => 'cancelled']);
            if ($order->product->stock >= 0) {
                $order->product->increment('stock');
            }
            AuditLog::log('order.cancel', $order);
            return back()->with('success', 'Order cancelled.');
        }

        if ($action === 'fraud') {
            $order->update(['status' => 'fraud']);
            AuditLog::log('order.fraud', $order);
            return back()->with('success', 'Order marked as fraud.');
        }

        return back()->with('error', 'Unknown action.');
    }
}
