<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'revenue' => Invoice::where('status', 'paid')->sum('total'),
            'pending' => Invoice::whereIn('status', ['sent', 'overdue'])->sum(\DB::raw('total - amount_paid')),
            'activeServices' => Service::where('status', 'active')->count(),
            'totalCustomers' => User::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
        ];

        $recentOrders = Order::with(['user', 'product'])->latest()->limit(5)->get();
        $recentPayments = Payment::with('invoice.user')->latest('payment_date')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentPayments'));
    }
}
