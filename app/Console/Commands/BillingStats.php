<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Console\Command;

class BillingStats extends Command
{
    protected $signature = 'billing:stats';
    protected $description = 'Display billing statistics';

    public function handle(): int
    {
        $this->info('╔══════════════════════════════════╗');
        $this->info('║      Mizo Billing Statistics     ║');
        $this->info('╚══════════════════════════════════╝');
        $this->newLine();

        $this->table(['Metric', 'Value'], [
            ['Total Users', User::count()],
            ['Admin Users', User::where('is_admin', true)->count()],
            ['Active Services', Service::where('status', 'active')->count()],
            ['Pending Orders', Order::where('status', 'pending')->count()],
            ['Total Revenue', '$' . number_format(Invoice::where('status', 'paid')->sum('total'), 2)],
            ['Pending Amount', '$' . number_format(Invoice::whereIn('status', ['sent', 'overdue'])->sum(\DB::raw('total - amount_paid')), 2)],
            ['Total Invoices', Invoice::count()],
            ['Total Payments', Payment::count()],
        ]);

        return self::SUCCESS;
    }
}
