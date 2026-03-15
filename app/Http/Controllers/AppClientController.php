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
use App\Models\BranchSettings;
use App\Models\TicketMessage;
use App\Models\ClientNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Services\XenditService;

class AppClientController extends Controller
{
    /////////////////////   Log In   \\\\\\\\\\\\\\\\\\\\\\\\

    public function verify_mobile_number(Request $request){
        $request->validate([
            'mobile_number' => [
                'required',
                'regex:/^(?:\+639\d{9}|639\d{9}|09\d{9}|9\d{9})$/',
                'digits:10',
            ],
        ]);

        $user       =   User::where('mobile_number', 'LIKE' ,"%$request->mobile_number%")->first();

        if (!$user) {
            return response()->json(['message' => 'Mobile number not found'], 404);
        }

        if($user->user_type != 'client'){
            return response()->json([
                'message' => 'This app is for client only' 
            ], 403);
        }

        $otp        = 111111;      
        $user->otp  =  Hash::make($otp);
        $user->otp_expires_at = Carbon::now()->addMinutes(5);
        $user->save();

        $mobile = $request->mobile_number;
        $maskedMobile = str_repeat('*', strlen($mobile) - 4) . substr($mobile, -4);

        return response()->json([
            'message'   =>  'An OTP has been sent to your mobile number ' . $maskedMobile . '.',
            'status'    =>  'success'
        ]);
    }

    public function otp(Request $request){
        $request->validate([
            'mobile_number' => [
                'required',
                'regex:/^(?:\+639\d{9}|639\d{9}|09\d{9}|9\d{9})$/',
                'digits:10',
            ],
            'otp'           => 'required',
        ]);

        $user       =   User::where('mobile_number', 'LIKE' ,"%$request->mobile_number%")->first();
        $hasPin    =   $user->pin ? true : false;

        if (!$user) {
            return response()->json(['error' => 'Mobile number not found'], 404);
        }

        if (Carbon::now()->gt($user->otp_expires_at)) {
            return response()->json(['error' => 'Invalid or expired OTP'], 422);
        }

        if(Hash::check($request->otp, $user->otp)){
            return response()->json(['status' => 'verified' , 'hasPin' => $hasPin]); 
        }

        return response()->json(['error' => 'Invalid or expired OTP'], 422);
    }

    public function setup_pin(Request $request){
        $request->validate([
            'mobile_number'     => ['required', 'regex:/^(?:\+639\d{9}|639\d{9}|9\d{9}|09\d{9})$/'],
            'pin'               => 'required',
        ]);
        $user       =   User::where('mobile_number', 'LIKE' ,"%$request->mobile_number%")->first();
        if (!$user) {
            return response()->json(['error' => 'Mobile number not found'], 404);
        }
        $user->pin  =   Hash::make($request->pin);
        $user->save();

        return response()->json(['status' => 'success', 'message' => 'why']); 
    }

    public function login(Request $request){

        $request->validate([
            'mobile_number' => ['required', 'regex:/^(?:\+639\d{9}|639\d{9}|9\d{9}|09\d{9})$/'],
            'pin' => 'required',
        ]);

        // Find user by mobile number
        $user = User::where('mobile_number', 'LIKE' ,"%$request->mobile_number%")->first();
        $user->load(['branch']);

        if (!$user) {
            return response()->json(['message' => 'Mobile number not found'], 404);
        }

        // Verify the PIN (compare with hashed PIN)
        if (Hash::check($request->pin, $user->pin)) {

            if ($user->user_type == 'client'){
                $token = $user->createToken('mobile')->plainTextToken;
                info($token);
                $user->load('subscriptions');
                return response()->json([
                    'status'    =>  'success',
                    'token'     =>  $token,
                    'user'      =>  $user
                ]);
            } else{ 
                return response()->json([
                    'message'        =>  "Oops! Your Account has been de-activated. Contact us for help."
                ]);
            } 
            // Check if user account is active
            // if ($user->status == 'active') {
            //     $token = $user->createToken('mobile')->plainTextToken;

            //     info($token);
            //     return response()->json([
            //         'status' => 'success',
            //         'token' => $token,
            //         'user' => $user
            //     ]);
            // } else {

            //     info('de-activated');
            //     return response()->json([
            //         'message' => "Oops! Your Account has been de-activated. Contact us for help."
            //     ]);
            // }
        } else {
            return response()->json([
                'message' => "Oops! Incorrect MPIN."
            ]);
        }
    }

    /////////////////////   Home   \\\\\\\\\\\\\\\\\\\\\\\\\\\\

    public function home(){
        $user           =   Auth::user();
        $notifications  =   ClientNotification::where('user_id', $user->id)->where('is_read', false)->count();
        $billings       =   Billing::where('user_id', $user->id)->where('status', 'unpaid')->get();
        $announcement   =   Announcement::where('branch_id', $user->branch_id)->where('ended_date', null)->get();
        // $user->credit_points = 5000;
        return response()->json(['user' => $user, 'notifications' => $notifications, 'billings' =>$billings, 'announcement' => $announcement]);
    }

    /////////////////////   Subscriptions   \\\\\\\\\\\\\\\\\\\\\\\\\\\\

    public function appGetSubscriptions(){
        info('abot');
        $subscriptions  =   Subscription::with(['billing','plan'])->where('user_id', Auth::user()->id)->get();

        return $subscriptions;
    }

    public function viewSubscription($id){
        $subscription   =   Subscription::find($id);
        $subscription->load(['user','plan']);
        return response()->json(['subscription' => $subscription]);
    }

    public function getSubscriptionsAndPlan(){
        $subscription   =   Subscription::where('user_id', Auth::user()->id)->with('branch.plans')->get();

        return response()->json(['subscription' => $subscription]);
    }

    public function submitUpgrade(Request $request){
        info($request);

        return response()->json(['message' => 'successfull']);
    }

    /////////////////////   Billings   \\\\\\\\\\\\\\\\\\\\\\\\\\\\

    public function viewBilling($id){
        $billing    =   Billing::find($id);
        $user       =   Auth::user();
        $billing->load('branch');
        $address    =   BranchSettings::where('branch_id', config('services.branch.id'))->where('key', 'BILLING_ADDRESS')->first();
        $contactNumber  =   BranchSettings::where('branch_id', config('services.branch.id'))->where('key', 'BRANCH_ASSISTANCE')->first();
        return response()->json(['billing' => $billing, 'user' => $user , 'address' => $address , 'contactNumber' => $contactNumber]);
    }

    public function payWithCreditPoints(Request $request, $id){
        $this->validate($request, [
            'amount'       =>  'required',
            // 'payment_date'  =>  'required',
            // 'payment_method'  =>  'required',
            // 'unique_id'     =>  'required',
            // 'discount'      =>  'required|min:0',
            // 'penalty'       =>  'nullable|min:0'
        ]);
        
        $pay                            =   Billing::findOrFail($id);
        info($pay);
        $user           =   Auth::user();
        $pay->load('branch');
        $user->credit_points    -= $request->amount;
        return response()->json(['message' => 'billing already paid']);
        // info($id);
        //     if($pay->status == 'unpaid'){
        //         $credit_points  =   Auth::user()->credit_points;
        //         if ($credit_points < $request->amount) {
        //             return response()->json(['message' => 'not enough credit points']);
        //         }

        //         $pay1                       =   $pay;
        //         $subscription               =   Subscription::find($pay->subscription_id);
    
        //         if ($request->penalty > 0.00 && $pay->is_penalty_paid == false) {
        //             $cashflow                   =   new CashFlow;
        //             $cashflow->transacted_by    =   \Auth::user()->id;
        //             $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for penalty to acct #'. $subscription->subscription_id;
        //             $cashflow->type             =   'in';
        //             $cashflow->reference_number =   strtoupper(Str::random(10));
        //             $cashflow->date             =   Carbon::today();
        //             $cashflow->debit_amount     =   $request->penalty;
        //             $cashflow->billing_id       =   $pay->id;
        //             $cashflow->subscription_id  =   $subscription->id;
        //             $cashflow->user_id          =   $subscription->user->id;
        //             $cashflow->payment_mode     =   $request->payment_method;
        //             $cashflow->notes            =   '';
        //             $cashflow->branch_id        =   env('DEFAULT_BRANCH');
        //             $cashflow->save();
        //         }
    
        //         $partial_balance            =   $request->amount - $request->penalty;
        //         $balance                    =   $pay->amount_due - ($partial_balance + $request->discount);
        //         $total_amount_due           =   $balance + Plan::find($subscription->plan_id)->price;
        
        //         $pay->amount_paid           =   $request->amount;
        //         $pay->discount              =   $request->discount ?? 0;
        //         $pay->penalty               =   $request->penalty ?? 0; 
        //         if ($request->amount >= 100 && $request->penalty > 0.00 && $pay->is_penalty_paid == false) {
        //             $pay->is_penalty_paid   = 1;
        //         }
        //         $pay->payment_date          =   Carbon::today();
        //         $pay->status                =   'paid';
        //         $pay->transacted_by         =   \Auth::user()->id;
        //         $pay->balance               =   $balance;
        //         $pay->payment_mode          =   'credit points';
        //         $pay->notes                 =   '';
        //         $pay->branch_id             =   env('DEFAULT_BRANCH');
        //         $pay->save();
                
        //         $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->toDateString();
    
        //         if(intval(Carbon::parse($pay->due_date)->format('d')) >= 30){
        //             if(intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('d')) == 30){
        //                 $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth();
        //             }
        //         }
    
        //         if(intval(Carbon::parse($pay->due_date)->format('d')) >= 28){
        //             if(intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('m')) == 2 && intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('d')) >= 28){
        //                 $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth();
        //             }
        //         }

        //         if($subscription->status == 'active'){
        //             $billing                    =   new Billing;
        //             $billing->user_id           =   $subscription->user_id;
        //             $billing->plan_id           =   $subscription->plan_id;
        //             $billing->subscription_id   =   $subscription->id;
        //             $billing->amount_due        =   $total_amount_due;
        //             $billing->original_amount   =   Plan::find($subscription->plan_id)->price;
        //             $billing->prev_balance      =   $balance;
        //             $billing->due_date          =   $due_date;
        //             $billing->balance           =   $total_amount_due;
        //             $billing->discount           =  0;
        //             $billing->status            =   'unpaid';
        //             $billing->reference_number  =   $subscription->subscription_id;
        //             $billing->branch_id         =   env('DEFAULT_BRANCH');
        //             // $billing->unique_id         =   $request->unique_id;
        //             $billing->save();
        //         }
    
                

        
        //         $data               =   new DataHistory;
        //         $data->type         =   'payment';
        //         $data->description  =   'Billing payment';
        //         $data->new_data     =   json_encode($pay);
        //         $data->prev_data    =   json_encode($pay1);
        //         $data->user_id      =   \Auth::user()->id;
        //         $data->branch_id    =   env('DEFAULT_BRANCH');
        //         $data->save();
        
        //         $cashflow                   =   new CashFlow;
        //         $cashflow->transacted_by    =   \Auth::user()->id;
        //         $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for subscription #'. $subscription->subscription_id;
        //         $cashflow->type             =   'in';
        //         $cashflow->reference_number =   strtoupper(Str::random(10));
        //         $cashflow->date             =   Carbon::today();
        //         $cashflow->debit_amount     =   $partial_balance;
        //         $cashflow->billing_id       =   $pay->id;
        //         $cashflow->subscription_id  =   $subscription->id;
        //         $cashflow->user_id          =   $subscription->user->id;
        //         $cashflow->payment_mode     =   $request->amount_mode;
        //         $cashflow->notes            =   '';
        //         $cashflow->branch_id        =   env('DEFAULT_BRANCH');
        //         $cashflow->save();

        //         $user   =   Auth::user();
        //         $user->credit_points    -=   $request->amount;
        //         $user->save();
        //         info('sucessfull');
        //         return response()->json(['billing' => $pay , 'message' => 'payment successfull']);
        //     }

        //     info('unsucessfull');
        //     return response()->json(['message' => 'billing already paid']);
        // // try {
        // // } catch (\Throwable $th) {            return redirect('billing/pay/'.$pay->id)->withError('There was an error processing the billing payment. Please try again.');
        // // }

    }

    public function paymentPortal($id) {
        $billing = Billing::find($id);
        $subscription = Subscription::with('user')->find($billing->subscription_id);

        if($billing && $billing->status == 'paid'){
            return redirect('payment-portal/receipt/' . $billing->id);
        }
        $penalty = 0;

        if ($billing->due_date) {
            $dueDate = Carbon::parse($billing->due_date);
            $today = Carbon::today();

            // Check if today is at least 10 days after due date
            if ($today->greaterThanOrEqualTo($dueDate->copy()->addDays(10))) {
                $penalty = 100;
            }
        }

        $service = new XenditService();
        $params = [
            'currency'          => 'PHP',
            'amount'            => $billing->balance + $penalty,
            'redirect_url'      => 'https://kazibufastnet.com/payment-portal/receipt/' . $billing->id,
            'reference_number'  => "$billing->id", // change to billing id?
            'email'             => $subscription->user->email
        ];
        $response = $service->createInvoice($params);
        $url = $response['invoice_url'] ?? null;

        if (!$url) {
            // handle error, e.g. show message or fallback view
            return redirect('/')->with('error', 'Failed to create invoice.');
        }

        // return view('invoice.index', compact('billing', 'subscription', 'url'));
        return response()->json(['url' => $url]);
    }

    public function viewPayWithCreditPoints($id){
        $billing    =   Billing::find($id);
        $billing->load(['branch','subscription']);
        $user       =   Auth::user();
        return response()->json(['billing' => $billing, 'user' => $user]);
    }

    ////////////////    Tickets     \\\\\\\\\\\\\\\\\\

    public function tickets(){
        $id =   Auth::user()->id;
        $tickets = Ticket::whereHas('subscription', function ($query) use ($id) { $query->where('user_id', $id); })->get();

        return response()->json(['tickets' => $tickets]);        
    }


    public function createTicket(Request $request){
        $this->validate($request, [
            'subscription_id'           =>  'required',
            'subject'           =>  'required',
            // 'attachments'           =>  'required',
        ]);
        $subscription               =   Subscription::find($request->subscription_id);
        if (!$subscription) {
            return response()->json(['message' => 'Subscription not found']);
        }
        $ticket                     =   new Ticket;
        $ticket->ticket_number      =   Carbon::now()->format('ymdhis');
        $ticket->type               =   'repair';
        $ticket->subject            =   $request->subject;
        $ticket->date_issued        =   $request->date;
        $ticket->team_id            =   null;
        $ticket->subscription_id    =   $subscription->id;
        $ticket->status             =   'for-approval';
        $ticket->issued_by          =   $subscription->user_id;
        $ticket->client_id          =   $subscription->user_id;
        $ticket->branch_id          =   config('services.branch.id');
        $picturePathReading = null;

        if ($request->hasFile('attachments') && isset($request->file('attachments')[0])) {

            $file = $request->file('attachments')[0];

            $fileExtension = $file->getClientOriginalExtension();

            $customFileName = str_replace(' ', '_', strtolower($ticket->ticket_number))
                . '-' . Carbon::today()->format('Y-m-d') . '.' . $fileExtension;

            $picturePathReading = $file->storeAs(
                'readings',
                $customFileName,
                'public'
            );
        }

        $ticket->picture_reading = $picturePathReading;
        $ticket->save();

        return response()->json(['ticket' => $ticket]);
    }


    public function viewTicket($id){
      
        $ticket     =   Ticket::find($id);
        $ticket->load(['subscription.plan']);

        return response()->json(['ticket' => $ticket]);
    }

    ////////////////    Notifications     \\\\\\\\\\\\\\\\\\

    public function viewNotification($id){

        $notification           =   ClientNotification::find($id);
        $notification->is_read  =   1;
        $notification->read_at  =   Carbon::now();
        $notification->save();
        
        return response()->json(['notification' => $notification]);
    }

    public function markedAllAsRed($id){
      
        $notifications  =   ClientNotification::where('user_id', Auth::id())
        ->update([
            'is_read' => 1,
            'read_at' => Carbon::now(),
        ]);

        return response()->json(['notifications' => $notifications]);
    }

    public function deleteNotification(Request $request){
      
        $ids = $request->selected;

        ClientNotification::whereIn('id', $ids)
                            ->where('user_id', Auth::id())
                            ->delete();

        $notifications  =   ClientNotification::where('user_id', Auth::id())->get();
        return response()->json(['notifications' => $notifications]);
    
    }
    public function notifications(){
 
        $notifications  =   ClientNotification::where('user_id', Auth::user()->id)->get();

        return response()->json(['notifications' => $notifications]);
    }

    ////////////    PROFILE    \\\\\\\\\\\

    public function updateUser(Request $request){ 
        $request->validate([
            'name'          => 'required',
            'street'       => 'required',
            'town'       => 'required',
            'barangay'       => 'required',
            'province'       => 'required',
            'mobile_number'   => 'required',
        ]);

        $user   =   Auth::user();
        $user->name             =   $request->name;
        $user->street           =   $request->street;
        $user->town             =   $request->town;
        $user->barangay         =   $request->barangay;
        $user->province         =   $request->province;
        $user->email            =   $request->email;
        $user->mobile_number    =   $request->mobile_number;

        if ($request->has('password') && !empty($request->password)) {

            if (!\Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'message'      => 'current password is incorrect',
                ]);
            }
            $user->password = \Hash::make($request->password);
        }
        $user->save();

        return response()->json([
            'status'    => 'success',
            'user'      => $user
        ]);

    }

    public function viewUser(){
        $user   =   Auth::user();

        return response()->json(['user' => $user]);
    }
}
