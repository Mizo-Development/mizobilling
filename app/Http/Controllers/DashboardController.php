<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Invoice;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $activeServices = $user->services()->where('status', 'active')->count();
        $amountDue = $user->invoices()->whereIn('status', ['sent', 'overdue'])->sum(\DB::raw('total - amount_paid'));
        $totalInvoices = $user->invoices()->count();
        $overdueCount = $user->invoices()->where(function ($q) {
            $q->where('status', 'overdue')
              ->orWhere(fn($q2) => $q2->where('status', 'sent')->where('due_date', '<', now()));
        })->count();

        $recentServices = $user->services()
            ->with('product.category')
            ->latest()
            ->limit(5)
            ->get();

        $recentInvoices = $user->invoices()
            ->latest()
            ->limit(5)
            ->get();

        $announcements = Announcement::published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('dashboard', compact(
            'activeServices', 'amountDue', 'totalInvoices', 'overdueCount',
            'recentServices', 'recentInvoices', 'announcements', 'user'
        ));
    }
}
