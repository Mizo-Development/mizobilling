<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = \App\Models\Payment::whereHas('invoice', function ($q) use ($request) {
            $q->where('user_id', $request->user()->id);
        })
        ->with('invoice')
        ->latest('payment_date')
        ->get();

        return view('payments', compact('payments'));
    }
}
