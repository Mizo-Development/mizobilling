<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Console\Command;

class SuspendOverdueServices extends Command
{
    protected $signature = 'billing:suspend-overdue';
    protected $description = 'Suspend active services with overdue unpaid invoices';

    public function handle(): int
    {
        if (!Setting::getBool('billing.auto_suspend', false)) {
            $this->info('Auto-suspend is disabled. Skipping.');
            return self::SUCCESS;
        }

        $graceDays = (int) Setting::get('billing.auto_suspend_days', 7);
        $cutoff = now()->subDays($graceDays);

        $services = Service::where('status', 'active')
            ->whereHas('invoices', function ($q) use ($cutoff) {
                $q->whereIn('status', ['sent', 'overdue'])
                  ->where('due_date', '<', $cutoff);
            })
            ->get();

        $count = 0;
        foreach ($services as $service) {
            $service->update([
                'status' => 'suspended',
                'suspend_reason' => 'Overdue invoice (auto-suspended)',
            ]);
            $this->info("Suspended service #{$service->id} ({$service->hostname})");
            $count++;
        }

        Setting::set('cron.suspend_overdue_last_run', now()->toDateTimeString());

        $this->info("Done. Suspended {$count} service(s).");
        return self::SUCCESS;
    }
}
