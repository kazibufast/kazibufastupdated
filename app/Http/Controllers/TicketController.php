<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\Subscription;
use Carbon\Carbon;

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

    public function create()
    {
        $ticket_number  =   Carbon::now()->format('ymdhis');
        $subscriptions  =   Subscription::where('status', 'active')->get();

        return view('tickets.create', compact('subscriptions', 'ticket_number'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'subject'           =>  'required',
            'body'              =>  'required',
            'subscription'      =>  'required'
        ]);

        $subscription   =   Subscription::find($request->subscription);

        if($subscription){
            $ticket                     =   new Ticket;
            $ticket->ticket_number      =   $request->ticket_number;
            $ticket->subject            =   $request->subject;
            $ticket->subscription_id    =   $subscription->id;
            $ticket->body               =   $request->body;
            $ticket->user_id            =   $subscription->user_id;
            $ticket->open_date          =   Carbon::now()->toDateString();     
            $ticket->from_email         =   $subscription->user->email;       
            $ticket->mobile_number      =   $subscription->user->mobile_number;   
            $ticket->branch_id          =   env('DEFAULT_BRANCH');  
            $ticket->responded_by       =   0;  
            $ticket->save();

            $message                =   new TicketMessage;
            $message->ticket_id     =   $ticket->id;
            $message->user_id       =   $ticket->user_id;
            $message->message       =   $ticket->body;
            $message->save();

            return redirect('tickets')->withSuccess('Ticket added sucessfully.');
        }

        return redirect('tickets')->withError('Subscription not found');
    }

}
