<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Order;
use App\Models\Service;
use App\Services\PterodactylService;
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

            // Provision on Pterodactyl if enabled and product has egg configured
            if ($service && PterodactylService::isEnabled() && $order->product->pterodactyl_egg_id) {
                try {
                    $ptero = new PterodactylService();
                    $user = $order->user;
                    $nameParts = explode(' ', $user->name, 2);
                    $pteroUserId = $ptero->findOrCreateUser(
                        $user->email,
                        strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $user->name)) . $user->id,
                        $nameParts[0],
                        $nameParts[1] ?? $nameParts[0]
                    );
                    $ptero->createServer($service, $order->product, $pteroUserId);
                } catch (\Exception $e) {
                    Log::error("Pterodactyl provisioning failed for service #{$service->id}: " . $e->getMessage());
                    return redirect()->route('admin.orders.index')
                        ->with('success', 'Order provisioned (service & invoice created).')
                        ->with('error', 'Pterodactyl server creation failed: ' . $e->getMessage());
                }
            }

            return redirect()->route('admin.orders.index')->with('success', 'Order provisioned — service & invoice created.');
        }

        if ($action === 'cancel') {
            $order->update(['status' => 'cancelled']);
            if ($order->product->stock >= 0) {
                $order->product->increment('stock');
            }
            return back()->with('success', 'Order cancelled.');
        }

        if ($action === 'fraud') {
            $order->update(['status' => 'fraud']);
            return back()->with('success', 'Order marked as fraud.');
        }

        return back()->with('error', 'Unknown action.');
    }
}
