<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\EmailService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('user')->latest()->get();
        return view('admin.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['user', 'items', 'payments', 'service.product']);
        return view('admin.invoices.show', compact('invoice'));
    }

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'method' => 'required|in:cash,bank_transfer,credit_card,paypal,stripe,crypto,other',
            'reference' => 'nullable|max:100',
        ]);

        $data['invoice_id'] = $invoice->id;

        $payment = Payment::create($data);

        $newPaid = $invoice->payments()->sum('amount');
        $invoice->update([
            'amount_paid' => $newPaid,
            'status' => $newPaid >= $invoice->total ? 'paid' : $invoice->status,
        ]);

        try {
            EmailService::sendPaymentReceived($invoice, $payment);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send payment received email', ['error' => $e->getMessage()]);
        }

        return back()->with('success', 'Payment recorded.');
    }
}
