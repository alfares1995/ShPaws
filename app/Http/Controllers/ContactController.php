<?php

namespace App\Http\Controllers;

use App\Models\ContactTicket;
use App\Models\ContactReply;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactController extends Controller
{
    /** Show the contact form */
    public function index()
    {
        return Inertia::render('customer/Contact');
    }

    /** Store a new contact ticket */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:200',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ]);

        $data['user_id'] = auth()->id();

        $ticket = ContactTicket::create($data);

        // Redirect logged-in users to their messages so they can track replies
        if (auth()->check()) {
            return redirect()->route('contact.messages')
                ->with('success', 'Your message has been sent! You can track the reply here. 🐾');
        }

        // Guests see a confirmation with the ticket ID
        return redirect()->route('contact.sent', ['ticket' => $ticket->id, 'email' => $ticket->email])
            ->with('success', "Message sent! Reference: #" . str_pad($ticket->id, 5, '0', STR_PAD_LEFT));
    }

    /** Sent confirmation page for guests */
    public function sent(Request $request)
    {
        return Inertia::render('customer/ContactSent', [
            'ticketId' => (int) $request->ticket,
            'email'    => $request->email,
        ]);
    }

    /** Track a ticket for guests or logged-in users */
    public function track(Request $request)
    {
        $ticketId = $request->ticket;
        $email    = $request->email;

        // Clean ticket ID in case user typed "#00012"
        if ($ticketId) {
            $ticketId = preg_replace('/[^0-9]/', '', (string)$ticketId);
        }

        if ($ticketId && $email) {
            $ticket = ContactTicket::where('id', $ticketId)
                ->where('email', $email)
                ->with(['replies.user'])
                ->first();

            if ($ticket) {
                return Inertia::render('customer/TicketThread', [
                    'ticket'     => $ticket,
                    'isGuest'    => !auth()->check(),
                    'guestEmail' => $email,
                ]);
            }

            return back()->withErrors(['ticket' => 'No ticket found with reference #' . $ticketId . ' and email ' . $email]);
        }

        return Inertia::render('customer/TrackTicket', [
            'initialTicket' => $ticketId,
            'initialEmail'  => $email,
        ]);
    }

    /** ── Logged-in customers only ─────────────────── */

    /** List all tickets belonging to the logged-in user */
    public function myMessages()
    {
        $tickets = ContactTicket::where('user_id', auth()->id())
            ->with(['replies' => fn($q) => $q->latest()])
            ->latest()
            ->get();

        return Inertia::render('customer/MyMessages', [
            'tickets' => $tickets,
        ]);
    }

    /** Show single ticket thread to the customer */
    public function showTicket(ContactTicket $ticket)
    {
        // Only the owner can view
        if ($ticket->user_id !== auth()->id()) {
            abort(403);
        }

        return Inertia::render('customer/TicketThread', [
            'ticket'  => $ticket->load(['replies.user']),
            'isGuest' => false,
        ]);
    }

    /** Customer (or verified guest) replies to an existing ticket */
    public function replyTicket(Request $request, ContactTicket $ticket)
    {
        $isUserOwner  = auth()->check() && $ticket->user_id === auth()->id();
        $isGuestOwner = !empty($request->email) && strtolower(trim($ticket->email)) === strtolower(trim($request->email));

        if (!$isUserOwner && !$isGuestOwner) {
            abort(403, 'Unauthorized access to this message thread.');
        }

        $request->validate(['message' => 'required|string|max:5000']);

        ContactReply::create([
            'ticket_id' => $ticket->id,
            'user_id'   => auth()->id(),
            'message'   => $request->message,
            'is_admin'  => false,
        ]);

        // Re-open ticket so admin notices new customer reply
        $ticket->update(['status' => 'open']);

        return back()->with('success', 'Reply sent!');
    }
}
