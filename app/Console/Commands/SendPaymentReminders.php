<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Setting;
use Illuminate\Console\Command;

class SendPaymentReminders extends Command
{
    protected $signature = 'billing:send-reminders';
    protected $description = 'Send payment reminders for invoices due soon';

    public function handle(): int
    {
        $reminderDays = 3;

        $invoices = Invoice::whereIn('status', ['sent', 'overdue'])
            ->where('due_date', '<=', now()->addDays($reminderDays))
            ->where(function ($q) {
                $q->whereNull('last_reminded_at')
                  ->orWhere('last_reminded_at', '<', now()->subDay());
            })
            ->with('user')
            ->get();

        $count = 0;
        foreach ($invoices as $invoice) {
            // Log the reminder (actual email sending will come with email system)
            $this->info("Reminder: Invoice {$invoice->invoice_number} (${$invoice->total}) due {$invoice->due_date->format('M d, Y')} — User: {$invoice->user->name} ({$invoice->user->email})");

            $invoice->update(['last_reminded_at' => now()]);
            $count++;
        }

        Setting::set('cron.send_reminders_last_run', now()->toDateTimeString());

        $this->info("Done. Sent {$count} reminder(s).");
        return self::SUCCESS;
    }
}
