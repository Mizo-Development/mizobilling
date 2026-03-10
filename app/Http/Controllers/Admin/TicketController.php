<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Ticket;
use App\Services\EmailService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'latestMessage'])->latest();

        if ($status = $request->query('status')) {
            $query->byStatus($status);
        }
        if ($priority = $request->query('priority')) {
            $query->where('priority', $priority);
        }
        if ($department = $request->query('department')) {
            $query->where('department', $department);
        }

        $tickets = $query->get();

        $counts = Ticket::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.tickets.index', compact('tickets', 'counts', 'status', 'priority', 'department'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'messages.user', 'service.product']);

        return view('admin.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'message' => 'required|string|min:5',
        ]);

        $message = $ticket->messages()->create([
            'user_id'  => $request->user()->id,
            'message'  => $validated['message'],
            'is_staff' => true,
        ]);

        $ticket->update(['status' => 'answered']);

        AuditLog::log('ticket.reply', $ticket);

        try {
            EmailService::sendTicketReply($ticket, $message);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send ticket reply email', ['error' => $e->getMessage()]);
        }

        return redirect()->route('admin.tickets.show', $ticket)->with('success', 'Reply sent.');
    }

    public function close(Ticket $ticket)
    {
        $ticket->update(['status' => 'closed']);

        AuditLog::log('ticket.close', $ticket);

        return redirect()->route('admin.tickets.show', $ticket)->with('success', 'Ticket closed.');
    }

    public function reopen(Ticket $ticket)
    {
        $ticket->update(['status' => 'open']);

        return redirect()->route('admin.tickets.show', $ticket)->with('success', 'Ticket reopened.');
    }
}
