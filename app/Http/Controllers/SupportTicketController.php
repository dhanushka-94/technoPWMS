<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\TicketReply;
use App\Models\ActivityLog;
use App\Models\User;

class SupportTicketController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $tickets = $user->supportTickets()
            ->with('assignedAdmin')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        // Get status counts
        $openCount = $user->supportTickets()->where('status', 'open')->count();
        $inProgressCount = $user->supportTickets()->where('status', 'in_progress')->count();
        $resolvedCount = $user->supportTickets()->where('status', 'resolved')->count();
        
        return view('support.index', compact('tickets', 'openCount', 'inProgressCount', 'resolvedCount'));
    }
    
    public function create()
    {
        $priorities = ['low', 'medium', 'high', 'urgent'];
        return view('support.create', compact('priorities'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
        ]);
        
        $ticket = auth()->user()->supportTickets()->create($validated);
        
        ActivityLog::log(
            'ticket_created',
            'SupportTicket',
            $ticket->id,
            "Created support ticket: {$ticket->ticket_number}",
            ['ticket_id' => $ticket->id],
            auth()->user()
        );
        
        return redirect()->route('support.show', $ticket)
            ->with('success', 'Support ticket created successfully! Ticket #' . $ticket->ticket_number);
    }
    
    public function show(SupportTicket $ticket)
    {
        $user = auth()->user();
        
        // Check authorization
        if ($ticket->user_id !== $user->id && !$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $ticket->load('user', 'assignedAdmin', 'replies.user');
        
        return view('support.show', compact('ticket'));
    }
    
    public function reply(Request $request, SupportTicket $ticket)
    {
        $user = auth()->user();
        
        // Check authorization
        if ($ticket->user_id !== $user->id && !$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $validated = $request->validate([
            'message' => 'required|string',
        ]);
        
        $reply = $ticket->replies()->create([
            'user_id' => $user->id,
            'message' => $validated['message'],
            'is_staff_reply' => $user->isAdmin() || $user->isSuperAdmin(),
        ]);
        
        // Update ticket status if needed
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            if ($ticket->status === 'open') {
                $ticket->update(['status' => 'in_progress']);
            }
        }
        
        ActivityLog::log(
            'ticket_replied',
            'TicketReply',
            $reply->id,
            "Replied to ticket: {$ticket->ticket_number}",
            ['ticket_id' => $ticket->id, 'reply_id' => $reply->id],
            $user
        );
        
        return back()->with('success', 'Reply posted successfully!');
    }
    
    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $user = auth()->user();
        
        // Only admins can update status
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
        ]);
        
        $ticket->update(['status' => $validated['status']]);
        
        ActivityLog::log(
            'ticket_status_updated',
            'SupportTicket',
            $ticket->id,
            "Updated ticket {$ticket->ticket_number} status to {$validated['status']}",
            ['ticket_id' => $ticket->id, 'status' => $validated['status']],
            $user
        );
        
        return back()->with('success', 'Ticket status updated successfully!');
    }
    
    public function assign(Request $request, SupportTicket $ticket)
    {
        $user = auth()->user();
        
        // Only admins can assign tickets
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $validated = $request->validate([
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        
        $ticket->update(['assigned_to' => $validated['assigned_to']]);
        
        ActivityLog::log(
            'ticket_assigned',
            'SupportTicket',
            $ticket->id,
            "Assigned ticket {$ticket->ticket_number}",
            ['ticket_id' => $ticket->id, 'assigned_to' => $validated['assigned_to']],
            $user
        );
        
        return back()->with('success', 'Ticket assigned successfully!');
    }
}
