<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Billing;
use App\Models\CashFlow;
use App\Models\User;
use App\Models\DataHistory;
use App\Models\Plan;
use App\Models\Announcement;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Carbon\Carbon;
use App\Http\Resources\AnnouncementResource;
use App\Http\Resources\BillingResource;
use App\Http\Resources\PlanResource;
use App\Http\Resources\SubscriptionResource;
use App\Http\Resources\UserResource;
use App\Mail\SendReportProblemMail;
use Illuminate\Support\Facades\Mail;;

class AppController extends Controller
{
    public function getAnnouncement()
    {
        $announcement   =   Announcement::where('status', 'active')->get();
        return response()->json([
            'announcements'  =>  $announcement ? AnnouncementResource::collection($announcement) : null
        ], 200);
    }

    public function getSubscription(Request $request)
    {
        $subscription   =   Subscription::where('subscription_id', $request->account_number)->first();

        if($subscription){
            return response()->json([
                'subscription'  =>  new SubscriptionResource($subscription),
                'message'       =>  'Subscription found.'
            ], 200);
        }

        return response()->json([
            'message'   =>  'Subscription not found.'
        ], 400);
    }

    public function getSubscriptionDetails($id)
    {
        $subscription   =   Subscription::find($id);
        $billing        =   null;
        $billings       =   null;

        if($subscription){
            $billing    =   Billing::where('subscription_id', $subscription->id)->where('status', 'unpaid')->first();
            $billings   =   Billing::where('subscription_id', $subscription->id)->where('status', '!=', 'unpaid')->get();
        }

        if($subscription){
            return response()->json([
                'subscription'      =>  new SubscriptionResource($subscription),
                'current_billing'   =>  $billing ? new BillingResource($billing) : null,
                'billings'          =>  $billings ? BillingResource::collection($billings) : null,
                'message'           =>  'Subscription found.'
            ], 200);
        }

        return response()->json([
            'message'   =>  'Subscription not found.'
        ], 400);
    }

    public function reportAProblem(Request $request)
    {
        $this->validate($request, [
            'subject'           =>  'required',
            'body'              =>  'required',
            'subscription_id'   =>  'required',
            'email'             =>  'required',
            'mobile_number'     =>  'required'
        ]);

        $subscription   =   Subscription::where('subscription_id', $request->subscription_id)->first();

        if($subscription){
            $ticket                     =   new Ticket;
            $ticket->ticket_number      =   Carbon::now()->format('ymdhis');
            $ticket->subject            =   $request->subject;
            $ticket->subscription_id    =   $subscription->id;
            $ticket->body               =   $request->body;
            $ticket->user_id            =   $subscription->user_id;
            $ticket->open_date          =   Carbon::now()->toDateString();     
            $ticket->from_email         =   $request->email;       
            $ticket->mobile_number      =   $request->mobile_number;   
            $ticket->branch_id          =   env('DEFAULT_BRANCH');  
            $ticket->responded_by       =   0;  
            $ticket->save();

            $message                =   new TicketMessage;
            $message->ticket_id     =   $ticket->id;
            $message->user_id       =   $ticket->user_id;
            $message->message       =   $ticket->body;
            $message->save();

            if(!$subscription->user->email){
                $user           =   $subscription->user;
                $user->email    =   $request->email;
                $user->save();
            }

            Mail::to('kazibufast@gmail.com')
                ->queue(new SendReportProblemMail(
                            $ticket->from_email, 
                            $ticket->mobile_number, 
                            $ticket->subject, 
                            $ticket->body,
                            $ticket->ticket_number,
                            Carbon::parse($ticket->open_date)->format('F d, Y'),
                            $subscription->subscription_id,
                            $subscription->plan->name . ' - ' . $subscription->plan->description,
                            $subscription->user->name
                        ));

            return response()->json([
                'code'      =>  1,
                'message'   =>  'Report sent successfully.'
            ]);
        }

        return response()->json([
            'message'   =>  'Subscription not found.'
        ], 400);
    }

    public function getReportAProblem()
    {
        return view('mail.send_report_problem');
    }
}