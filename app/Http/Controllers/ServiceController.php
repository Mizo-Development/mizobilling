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

        return view('services', compact('services'));
    }
}
