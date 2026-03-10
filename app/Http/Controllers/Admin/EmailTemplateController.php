<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::orderBy('name')->get();

        return view('admin.email-templates.index', compact('templates'));
    }

    public function edit(EmailTemplate $template)
    {
        $variables = EmailTemplate::variablesFor($template->slug);

        return view('admin.email-templates.edit', compact('template', 'variables'));
    }

    public function update(Request $request, EmailTemplate $template)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $template->update([
            'subject' => $validated['subject'],
            'body' => $validated['body'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.email-templates.index')
            ->with('success', 'Email template updated successfully.');
    }

    public function preview(EmailTemplate $template)
    {
        $variables = $this->sampleVariables($template->slug);
        $rendered = $template->render($variables);

        return view('admin.email-templates.preview', [
            'template' => $template,
            'subject' => $rendered['subject'],
            'body' => $rendered['body'],
        ]);
    }

    private function sampleVariables(string $slug): array
    {
        $common = [
            'company_name' => \App\Models\Setting::get('company_name', 'MizoBilling'),
        ];

        return match ($slug) {
            'invoice.created' => array_merge($common, [
                'user_name' => 'John Doe',
                'invoice_id' => 'INV-1042',
                'total' => '29.99',
                'due_date' => now()->addDays(14)->format('M d, Y'),
                'invoice_url' => '#',
            ]),
            'payment.received' => array_merge($common, [
                'user_name' => 'John Doe',
                'invoice_id' => 'INV-1042',
                'amount' => '29.99',
                'payment_method' => 'Credit Card',
            ]),
            'service.activated' => array_merge($common, [
                'user_name' => 'John Doe',
                'product_name' => 'VPS Starter',
                'service_id' => '101',
            ]),
            'service.suspended' => array_merge($common, [
                'user_name' => 'John Doe',
                'product_name' => 'VPS Starter',
                'reason' => 'Non-payment',
            ]),
            'ticket.reply' => array_merge($common, [
                'user_name' => 'John Doe',
                'ticket_id' => '57',
                'ticket_subject' => 'Cannot access my server',
                'message' => 'We have looked into this and the issue has been resolved. Please try again now.',
                'ticket_url' => '#',
            ]),
            'ticket.created' => array_merge($common, [
                'user_name' => 'John Doe',
                'ticket_id' => '57',
                'ticket_subject' => 'Cannot access my server',
            ]),
            default => $common,
        };
    }
}
