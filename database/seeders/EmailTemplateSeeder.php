<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'slug' => 'invoice.created',
                'name' => 'Invoice Created',
                'subject' => 'New Invoice #{{invoice_id}}',
                'body' => $this->wrap(
                    'New Invoice',
                    '<p style="font-size:16px;color:#333;">Hello {{user_name}},</p>
                    <p style="color:#555;">A new invoice has been generated for your account.</p>
                    <table style="width:100%;margin:20px 0;border-collapse:collapse;">
                        <tr><td style="padding:8px 0;color:#777;border-bottom:1px solid #eee;">Invoice Number</td><td style="padding:8px 0;text-align:right;font-weight:bold;color:#333;border-bottom:1px solid #eee;">#{{invoice_id}}</td></tr>
                        <tr><td style="padding:8px 0;color:#777;border-bottom:1px solid #eee;">Total Amount</td><td style="padding:8px 0;text-align:right;font-weight:bold;color:#333;border-bottom:1px solid #eee;">${{total}}</td></tr>
                        <tr><td style="padding:8px 0;color:#777;">Due Date</td><td style="padding:8px 0;text-align:right;font-weight:bold;color:#333;">{{due_date}}</td></tr>
                    </table>',
                    'View Invoice',
                    '{{invoice_url}}'
                ),
            ],
            [
                'slug' => 'payment.received',
                'name' => 'Payment Received',
                'subject' => 'Payment Received for Invoice #{{invoice_id}}',
                'body' => $this->wrap(
                    'Payment Received',
                    '<p style="font-size:16px;color:#333;">Hello {{user_name}},</p>
                    <p style="color:#555;">We have received your payment. Thank you!</p>
                    <table style="width:100%;margin:20px 0;border-collapse:collapse;">
                        <tr><td style="padding:8px 0;color:#777;border-bottom:1px solid #eee;">Invoice Number</td><td style="padding:8px 0;text-align:right;font-weight:bold;color:#333;border-bottom:1px solid #eee;">#{{invoice_id}}</td></tr>
                        <tr><td style="padding:8px 0;color:#777;border-bottom:1px solid #eee;">Amount Paid</td><td style="padding:8px 0;text-align:right;font-weight:bold;color:#28a745;border-bottom:1px solid #eee;">${{amount}}</td></tr>
                        <tr><td style="padding:8px 0;color:#777;">Payment Method</td><td style="padding:8px 0;text-align:right;font-weight:bold;color:#333;">{{payment_method}}</td></tr>
                    </table>',
                    null,
                    null
                ),
            ],
            [
                'slug' => 'service.activated',
                'name' => 'Service Activated',
                'subject' => 'Service Activated: {{product_name}}',
                'body' => $this->wrap(
                    'Service Activated',
                    '<p style="font-size:16px;color:#333;">Hello {{user_name}},</p>
                    <p style="color:#555;">Your service has been activated and is ready to use.</p>
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:16px;margin:20px 0;">
                        <p style="margin:0 0 8px;color:#166534;font-weight:bold;">✓ Service Active</p>
                        <p style="margin:0;color:#15803d;"><strong>Product:</strong> {{product_name}}</p>
                        <p style="margin:4px 0 0;color:#15803d;"><strong>Service ID:</strong> #{{service_id}}</p>
                    </div>',
                    null,
                    null
                ),
            ],
            [
                'slug' => 'service.suspended',
                'name' => 'Service Suspended',
                'subject' => 'Service Suspended: {{product_name}}',
                'body' => $this->wrap(
                    'Service Suspended',
                    '<p style="font-size:16px;color:#333;">Hello {{user_name}},</p>
                    <p style="color:#555;">Your service has been suspended.</p>
                    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:16px;margin:20px 0;">
                        <p style="margin:0 0 8px;color:#991b1b;font-weight:bold;">⚠ Service Suspended</p>
                        <p style="margin:0;color:#dc2626;"><strong>Product:</strong> {{product_name}}</p>
                        <p style="margin:4px 0 0;color:#dc2626;"><strong>Reason:</strong> {{reason}}</p>
                    </div>
                    <p style="color:#555;">Please contact support if you believe this is an error or to resolve the issue.</p>',
                    null,
                    null
                ),
            ],
            [
                'slug' => 'ticket.reply',
                'name' => 'Ticket Reply',
                'subject' => 'Re: [Ticket #{{ticket_id}}] {{ticket_subject}}',
                'body' => $this->wrap(
                    'New Reply on Your Ticket',
                    '<p style="font-size:16px;color:#333;">Hello {{user_name}},</p>
                    <p style="color:#555;">A new reply has been posted on your support ticket.</p>
                    <div style="background:#f8f9fa;border-left:4px solid #007bff;padding:16px;margin:20px 0;border-radius:0 8px 8px 0;">
                        <p style="margin:0 0 8px;color:#666;font-size:12px;text-transform:uppercase;letter-spacing:0.5px;">Ticket #{{ticket_id}} — {{ticket_subject}}</p>
                        <div style="color:#333;line-height:1.6;">{{message}}</div>
                    </div>',
                    'View Ticket',
                    '{{ticket_url}}'
                ),
            ],
            [
                'slug' => 'ticket.created',
                'name' => 'Ticket Created (Admin Notification)',
                'subject' => 'New Support Ticket: {{ticket_subject}}',
                'body' => $this->wrap(
                    'New Support Ticket',
                    '<p style="font-size:16px;color:#333;">A new support ticket has been submitted.</p>
                    <table style="width:100%;margin:20px 0;border-collapse:collapse;">
                        <tr><td style="padding:8px 0;color:#777;border-bottom:1px solid #eee;">Ticket ID</td><td style="padding:8px 0;text-align:right;font-weight:bold;color:#333;border-bottom:1px solid #eee;">#{{ticket_id}}</td></tr>
                        <tr><td style="padding:8px 0;color:#777;border-bottom:1px solid #eee;">Subject</td><td style="padding:8px 0;text-align:right;font-weight:bold;color:#333;border-bottom:1px solid #eee;">{{ticket_subject}}</td></tr>
                        <tr><td style="padding:8px 0;color:#777;">Submitted By</td><td style="padding:8px 0;text-align:right;font-weight:bold;color:#333;">{{user_name}}</td></tr>
                    </table>',
                    null,
                    null
                ),
            ],
        ];

        foreach ($templates as $tpl) {
            EmailTemplate::updateOrCreate(
                ['slug' => $tpl['slug']],
                $tpl
            );
        }
    }

    private function wrap(string $heading, string $content, ?string $buttonText, ?string $buttonUrl): string
    {
        $button = '';
        if ($buttonText && $buttonUrl) {
            $button = '<div style="text-align:center;margin:30px 0;">
                <a href="' . $buttonUrl . '" style="display:inline-block;background:#007bff;color:#ffffff;text-decoration:none;padding:12px 30px;border-radius:6px;font-weight:bold;font-size:14px;">' . $buttonText . '</a>
            </div>';
        }

        return '<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#f4f5f7;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f5f7;padding:40px 0;">
<tr><td align="center">
<table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;">
    <!-- Header -->
    <tr><td style="background:#007bff;padding:24px 32px;border-radius:8px 8px 0 0;text-align:center;">
        <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:600;">{{company_name}}</h1>
    </td></tr>
    <!-- Body -->
    <tr><td style="background:#ffffff;padding:32px;border-radius:0 0 8px 8px;">
        <h2 style="margin:0 0 20px;color:#333;font-size:20px;">' . $heading . '</h2>
        ' . $content . '
        ' . $button . '
    </td></tr>
    <!-- Footer -->
    <tr><td style="padding:24px 32px;text-align:center;">
        <p style="margin:0;color:#999;font-size:12px;">This is an automated email from {{company_name}}. Please do not reply directly to this message.</p>
    </td></tr>
</table>
</td></tr>
</table>
</body>
</html>';
    }
}
