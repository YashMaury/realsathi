<?php

namespace App\Http\Controllers\Support;

use App\Events\TicketMessageSent;
use App\Http\Controllers\Controller;
use App\Models\User;
use Coderflex\LaravelTicket\Models\Message;
use Coderflex\LaravelTicket\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupportController extends Controller
{
    // List tickets
    public function index()
    {
        if (auth()->user()->getRoleNames()[0] == 'Admin') {
            $tickets = Ticket::with(['messages', 'attachments', 'user'])->get();
        } else {
            $tickets = Ticket::with(['messages', 'attachments', 'user'])->where('user_id', '=', auth()->user()->id)->get();
        }

        $admins = User::role('Admin')->get();
        return view('support.index', compact('tickets', 'admins'));
    }

    // Show create ticket form
    public function create()
    {
        return view('support.create');
    }

    // Store a new ticket with first message
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'message' => 'required',
            'priority' => 'required',
            'type' => 'required',
        ]);

        $ticket = Auth::user()->tickets()->create([
            'uuid' => uuid_create(),
            'title' => $request->title,
            'priority' => $request->priority,
            'type' => $request->type,
            'status' => 'OPEN',
        ]);

        $msg = $ticket->messages()->create([
            'message' => $request->message,
            'user_id' => Auth::id(),
        ]);

        // File attachment
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('ticket_files');

            DB::table('ticket_attachments')->insert([
                'ticket_id' => $ticket->id,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Fire real-time event
        event(new TicketMessageSent($ticket->id, $msg));

        return redirect()->route('support.index')->with('message', 'Ticket created successfully!');
    }

    // Send a new message for a ticket (AJAX real-time)
    public function sendMessage(Request $request, Ticket $ticket)
    {
        $request->validate([
            'message' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // max 10MB
        ]);

        $msg = $ticket->messages()->create([
            'message' => $request->message,
            'user_id' => Auth::id(),
        ]);

        // File attachment
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('ticket_files');

            DB::table('ticket_attachments')->insert([
                'ticket_id' => $ticket->id,
                'message_id' => $msg->id,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Fire event for real-time update
        event(new TicketMessageSent($ticket->id, $msg));

        return response()->json([
            'status' => 'success',
            'message' => $msg,
            'messages' => $ticket->load('attachments')->messages
        ]);
    }

    // Admin actions: resolve, escalate, assign
    public function action(Request $request, Ticket $ticket)
    {
        $request->validate([
            'action' => 'required|string|in:resolve,escalate,assign',
            'admin_id' => 'nullable|exists:users,id',
        ]);

        switch ($request->action) {
            case 'resolve':
                $ticket->update(['status' => 'CLOSED']);
                break;

            case 'escalate':
                $ticket->update(['priority' => 'HIGH']);
                break;

            case 'assign':
                if ($request->admin_id) {
                    $ticket->update(['assigned_to' => $request->admin_id]);
                }
                break;
        }

        return response()->json(['status' => 'success']);
    }
}