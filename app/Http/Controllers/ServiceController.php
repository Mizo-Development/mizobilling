<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = $request->user()
            ->services()
            ->with('product.category')
            ->latest()
            ->get();

        $orders = $request->user()
            ->orders()
            ->with('product.category')
            ->whereIn('status', ['pending', 'active'])
            ->latest()
            ->get();

        return view('services', compact('services', 'orders'));
    }
}
