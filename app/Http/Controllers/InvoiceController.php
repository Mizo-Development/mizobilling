<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = $request->user()->invoices()->latest();

        if ($status && in_array($status, ['draft', 'sent', 'paid', 'overdue', 'cancelled'])) {
            $query->where('status', $status);
        }

        $invoices = $query->get();

        $counts = $request->user()->invoices()
            ->selectRaw('status, COUNT(*) as cnt')
            ->groupBy('status')
            ->pluck('cnt', 'status');

        return view('invoices.index', compact('invoices', 'counts', 'status'));
    }

    public function show(Request $request, Invoice $invoice)
    {
        if ($invoice->user_id !== $request->user()->id) {
            abort(403);
        }

        $invoice->load(['items', 'payments', 'user']);

        return view('invoices.show', compact('invoice'));
    }
}
