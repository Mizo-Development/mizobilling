<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Services\EmailService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = $request->user()->tickets()->with('latestMessage')->latest();

        if ($status) {
            $query->byStatus($status);
        }

        $tickets = $query->get();

        $counts = $request->user()->tickets()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('tickets.index', compact('tickets', 'status', 'counts'));
    }

    public function create(Request $request)
    {
        $services = $request->user()->services()->where('status', 'active')->get();

        return view('tickets.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject'    => 'required|string|max:255',
            'department' => 'required|in:general,billing,technical',
            'priority'   => 'required|in:low,medium,high',
            'service_id' => 'nullable|exists:services,id',
            'message'    => 'required|string|min:10',
        ]);

        if ($validated['service_id']) {
            $owns = $request->user()->services()->where('id', $validated['service_id'])->exists();
            abort_unless($owns, 403);
        }

        $ticket = $request->user()->tickets()->create([
            'subject'    => $validated['subject'],
            'department' => $validated['department'],
            'priority'   => $validated['priority'],
            'service_id' => $validated['service_id'] ?? null,
        ]);

        $ticket->messages()->create([
            'user_id'  => $request->user()->id,
            'message'  => $validated['message'],
            'is_staff' => false,
        ]);

        try {
            EmailService::sendTicketCreated($ticket);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send ticket created email', ['error' => $e->getMessage()]);
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket created successfully.');
    }

    public function show(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        $ticket->load(['messages.user', 'service.product']);

        return view('tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
        abort_if($ticket->status === 'closed', 403, 'Cannot reply to a closed ticket.');

        $validated = $request->validate([
            'message' => 'required|string|min:5',
        ]);

        $message = $ticket->messages()->create([
            'user_id'  => $request->user()->id,
            'message'  => $validated['message'],
            'is_staff' => false,
        ]);

        $ticket->update(['status' => 'customer-reply']);

        try {
            EmailService::sendTicketReplyToAdmin($ticket, $message);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send ticket reply email to admin', ['error' => $e->getMessage()]);
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Reply sent.');
    }

    public function close(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        $ticket->update(['status' => 'closed']);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket closed.');
    }
}
