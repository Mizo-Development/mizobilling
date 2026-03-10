<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Console\Command;

class GenerateRenewalInvoices extends Command
{
    protected $signature = 'billing:generate-renewals';
    protected $description = 'Generate renewal invoices for active services approaching their next due date';

    public function handle(): int
    {
        if (!Setting::getBool('billing.renewal_invoices', false)) {
            $this->info('Renewal invoice generation is disabled. Skipping.');
            return self::SUCCESS;
        }

        $dueDays = (int) Setting::get('billing.invoice_due_days', 14);
        $lookAhead = now()->addDays($dueDays);

        $services = Service::where('status', 'active')
            ->where('billing_cycle', '!=', 'onetime')
            ->whereNotNull('next_due_date')
            ->where('next_due_date', '<=', $lookAhead)
            ->with('product')
            ->get();

        $count = 0;
        foreach ($services as $service) {
            // Skip if an unpaid invoice already exists for this service's current period
            $existingInvoice = Invoice::where('service_id', $service->id)
                ->whereIn('status', ['sent', 'overdue', 'unpaid'])
                ->where('due_date', '>=', $service->next_due_date->subDays(7))
                ->exists();

            if ($existingInvoice) {
                continue;
            }

            $amount = $service->amount ?? $service->product->price ?? 0;
            $currencySymbol = Setting::get('billing.currency_symbol', '$');

            $invoice = Invoice::create([
                'invoice_number' => Invoice::nextInvoiceNumber(),
                'user_id' => $service->user_id,
                'service_id' => $service->id,
                'issue_date' => now(),
                'due_date' => $service->next_due_date,
                'status' => 'sent',
                'subtotal' => $amount,
                'tax_rate' => 0,
                'tax_amount' => 0,
                'total' => $amount,
                'amount_paid' => 0,
                'notes' => "Renewal invoice for {$service->product->name}",
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => "{$service->product->name} — " . ucfirst(str_replace('_', ' ', $service->billing_cycle)) . " renewal",
                'quantity' => 1,
                'unit_price' => $amount,
                'total' => $amount,
            ]);

            $this->info("Generated invoice {$invoice->invoice_number} for service #{$service->id}");
            $count++;
        }

        Setting::set('cron.generate_renewals_last_run', now()->toDateTimeString());

        $this->info("Done. Generated {$count} renewal invoice(s).");
        return self::SUCCESS;
    }
}
