<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'subject',
        'body',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Render the template by replacing {{placeholders}} with variable values.
     *
     * @return array{subject: string, body: string}
     */
    public function render(array $variables = []): array
    {
        $subject = $this->subject;
        $body = $this->body;

        foreach ($variables as $key => $value) {
            $subject = str_replace('{{' . $key . '}}', (string) $value, $subject);
            $body = str_replace('{{' . $key . '}}', (string) $value, $body);
        }

        return [
            'subject' => $subject,
            'body' => $body,
        ];
    }

    /**
     * Variable definitions for each template slug.
     */
    public static function variablesFor(string $slug): array
    {
        return match ($slug) {
            'invoice.created' => ['user_name', 'invoice_id', 'total', 'due_date', 'invoice_url', 'company_name'],
            'payment.received' => ['user_name', 'invoice_id', 'amount', 'payment_method', 'company_name'],
            'service.activated' => ['user_name', 'product_name', 'service_id', 'company_name'],
            'service.suspended' => ['user_name', 'product_name', 'reason', 'company_name'],
            'ticket.reply' => ['user_name', 'ticket_id', 'ticket_subject', 'message', 'ticket_url', 'company_name'],
            'ticket.created' => ['user_name', 'ticket_id', 'ticket_subject', 'company_name'],
            default => [],
        };
    }
}
