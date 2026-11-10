<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactTicket;
use App\Models\ContactReply;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactTicketsController extends Controller
{
    /** List all tickets */
    public function index(Request $request)
    {
        $tickets = ContactTicket::with(['user', 'latestReply'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('subject', 'like', "%{$request->search}%");
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/contacts/index', [
            'tickets' => $tickets,
            'filters' => $request->only(['status', 'search']),
            'counts'  => [
                'open'    => ContactTicket::where('status', 'open')->count(),
                'replied' => ContactTicket::where('status', 'replied')->count(),
                'closed'  => ContactTicket::where('status', 'closed')->count(),
            ],
        ]);
    }

    /** Show single ticket with reply thread */
    public function show(ContactTicket $ticket)
    {
        return Inertia::render('admin/contacts/show', [
            'ticket'  => $ticket->load(['user', 'replies.user']),
        ]);
    }

    /** Admin sends a reply */
    public function reply(Request $request, ContactTicket $ticket)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        ContactReply::create([
            'ticket_id' => $ticket->id,
            'user_id'   => auth()->id(),
            'message'   => $request->message,
            'is_admin'  => true,
        ]);

        $ticket->update(['status' => 'replied']);

        return back()->with('success', 'Reply sent successfully.');
    }

    /** Update ticket status */
    public function updateStatus(Request $request, ContactTicket $ticket)
    {
        $request->validate(['status' => 'required|in:open,replied,closed']);
        $ticket->update(['status' => $request->status]);
        return back()->with('success', 'Ticket status updated.');
    }

    /** Delete a ticket */
    public function destroy(ContactTicket $ticket)
    {
        $ticket->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Ticket deleted.');
    }
}
