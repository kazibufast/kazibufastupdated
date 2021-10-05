<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\Subscription;

class TicketController extends Controller
{
    public function index()
    {
        $tickets    =   Ticket::orderBy('created_at', 'desc')->get();
        return view('tickets.index', compact('tickets'));
    }

    public function view($id)
    {
        $ticket                     =   Ticket::find($id);
        $ticket->is_read_by_staff   =   1;
        $ticket->save();

        $subscription               =   Subscription::find($ticket->subscription_id);

        return view('tickets.view', compact('ticket', 'subscription'));
    }
}
