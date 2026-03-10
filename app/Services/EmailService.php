<?php

namespace App\Services;

use App\Models\EmailTemplate;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    /**
     * Send an email using a template slug.
     */
    public static function send(string $slug, User $user, array $variables = []): void
    {
        try {
            $template = EmailTemplate::where('slug', $slug)->first();

            if (!$template || !$template->is_active) {
                return;
            }

            $variables['company_name'] = $variables['company_name']
                ?? Setting::get('company_name', 'MizoBilling');

            $rendered = $template->render($variables);

            $fromAddress = Setting::get('mail.from_address', config('mail.from.address'));
            $fromName = Setting::get('mail.from_name', config('mail.from.name'));

            Mail::html($rendered['body'], function ($message) use ($user, $rendered, $fromAddress, $fromName) {
                $message->to($user->email, $user->name)
                    ->subject($rendered['subject']);

                if ($fromAddress) {
                    $message->from($fromAddress, $fromName);
                }
            });
        } catch (\Throwable $e) {
            Log::error("EmailService: Failed to send '{$slug}' to {$user->email}", [
                'error' => $e->getMessage(),
                'slug' => $slug,
            ]);
        }
    }

    /**
     * Send an email to a specific email address (not tied to a User model).
     */
    public static function sendToAddress(string $slug, string $email, string $name, array $variables = []): void
    {
        try {
            $template = EmailTemplate::where('slug', $slug)->first();

            if (!$template || !$template->is_active) {
                return;
            }

            $variables['company_name'] = $variables['company_name']
                ?? Setting::get('company_name', 'MizoBilling');

            $rendered = $template->render($variables);

            $fromAddress = Setting::get('mail.from_address', config('mail.from.address'));
            $fromName = Setting::get('mail.from_name', config('mail.from.name'));

            Mail::html($rendered['body'], function ($message) use ($email, $name, $rendered, $fromAddress, $fromName) {
                $message->to($email, $name)
                    ->subject($rendered['subject']);

                if ($fromAddress) {
                    $message->from($fromAddress, $fromName);
                }
            });
        } catch (\Throwable $e) {
            Log::error("EmailService: Failed to send '{$slug}' to {$email}", [
                'error' => $e->getMessage(),
                'slug' => $slug,
            ]);
        }
    }

    public static function sendInvoiceCreated(Invoice $invoice): void
    {
        $invoice->loadMissing('user');

        static::send('invoice.created', $invoice->user, [
            'user_name' => $invoice->user->name,
            'invoice_id' => $invoice->invoice_number,
            'total' => number_format((float) $invoice->total, 2),
            'due_date' => $invoice->due_date->format('M d, Y'),
            'invoice_url' => route('invoices.show', $invoice),
        ]);
    }

    public static function sendPaymentReceived(Invoice $invoice, Payment $payment): void
    {
        $invoice->loadMissing('user');

        static::send('payment.received', $invoice->user, [
            'user_name' => $invoice->user->name,
            'invoice_id' => $invoice->invoice_number,
            'amount' => number_format((float) $payment->amount, 2),
            'payment_method' => ucfirst(str_replace('_', ' ', $payment->method)),
        ]);
    }

    public static function sendServiceActivated(Service $service): void
    {
        $service->loadMissing(['user', 'product']);

        static::send('service.activated', $service->user, [
            'user_name' => $service->user->name,
            'product_name' => $service->product->name ?? 'Service',
            'service_id' => $service->id,
        ]);
    }

    public static function sendServiceSuspended(Service $service, string $reason): void
    {
        $service->loadMissing(['user', 'product']);

        static::send('service.suspended', $service->user, [
            'user_name' => $service->user->name,
            'product_name' => $service->product->name ?? 'Service',
            'reason' => $reason,
        ]);
    }

    public static function sendTicketReply(Ticket $ticket, TicketMessage $message): void
    {
        $ticket->loadMissing('user');

        static::send('ticket.reply', $ticket->user, [
            'user_name' => $ticket->user->name,
            'ticket_id' => $ticket->id,
            'ticket_subject' => $ticket->subject,
            'message' => nl2br(e($message->message)),
            'ticket_url' => route('tickets.show', $ticket),
        ]);
    }

    public static function sendTicketCreated(Ticket $ticket): void
    {
        $ticket->loadMissing('user');

        $adminEmail = Setting::get('mail.from_address', config('mail.from.address'));
        $companyName = Setting::get('company_name', 'MizoBilling');

        if (!$adminEmail) {
            return;
        }

        static::sendToAddress('ticket.created', $adminEmail, $companyName, [
            'user_name' => $ticket->user->name,
            'ticket_id' => $ticket->id,
            'ticket_subject' => $ticket->subject,
        ]);
    }

    /**
     * Send ticket reply notification to admin.
     */
    public static function sendTicketReplyToAdmin(Ticket $ticket, TicketMessage $message): void
    {
        $ticket->loadMissing('user');

        $adminEmail = Setting::get('mail.from_address', config('mail.from.address'));
        $companyName = Setting::get('company_name', 'MizoBilling');

        if (!$adminEmail) {
            return;
        }

        static::sendToAddress('ticket.reply', $adminEmail, $companyName, [
            'user_name' => $ticket->user->name,
            'ticket_id' => $ticket->id,
            'ticket_subject' => $ticket->subject,
            'message' => nl2br(e($message->message)),
            'ticket_url' => route('admin.tickets.show', $ticket),
        ]);
    }
}
