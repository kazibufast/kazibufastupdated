<?php

namespace App\Http\Controllers;

use App\Exports\SubscriptionsExport;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DataHistory;
use App\Models\Subscription;
use App\Models\JobOrder;
use App\Models\Plan;
use App\Models\Billing;
use App\Models\CashFlow;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Mail\NewAccountMail;
use App\Mail\NewSubscriberMail;
use App\Models\SubscriptionHistory;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Excel as ExcelExcel;
use Maatwebsite\Excel\Exceptions\LaravelExcelException;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Http;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $status         =   'all';

        if($request->has('status')){
            $status =   $request->status;
        }

        if($status == 'all') {
            if(\Auth::user()->user_type == 'admin'){
                $subscriptions  =   Subscription::whereHas('user')->where('branch_id', env('DEFAULT_BRANCH'))->orderBy('transaction_date', 'desc')->get();
            } else {
                $subscriptions  =   Subscription::whereHas('user')->where('referred_by', \Auth::user()->id)->where('branch_id', env('DEFAULT_BRANCH'))->orderBy('transaction_date', 'desc')->get();
            }

        } else if($status == 'ended') {
            if(\Auth::user()->user_type == 'admin'){
                $subscriptions  =   Subscription::where('status', $status)->whereHas('user')->where('branch_id', env('DEFAULT_BRANCH'))->orderBy('end_date', 'desc')->get();
            }else{
                $subscriptions  =   Subscription::where('status', $status)->where('referred_by', \Auth::user()->id)->whereHas('user')->where('branch_id', env('DEFAULT_BRANCH'))->orderBy('end_date', 'desc')->get();
            }

        } else {
            if(\Auth::user()->user_type == 'admin'){
                $subscriptions  =   Subscription::where('status', $status)->whereHas('user')->where('branch_id', env('DEFAULT_BRANCH'))->orderBy('transaction_date', 'desc')->get();
            }else{
                $subscriptions  =   Subscription::where('status', $status)->where('referred_by', \Auth::user()->id)->whereHas('user')->where('branch_id', env('DEFAULT_BRANCH'))->orderBy('transaction_date', 'desc')->get();
            }
        }

        return view('subscriptions.index', compact('subscriptions', 'status'));
    }

    public function create()
    {
        // $users              =   User::where('user_type', 'client')->where('status', 'active')->where('branch_id', env('DEFAULT_BRANCH'))->get();
        $users              =   User::where('user_type', 'client')->where('branch_id', env('DEFAULT_BRANCH'))->get();
        $plans              =   Plan::where('branch_id', env('DEFAULT_BRANCH'))->where('status', '1')->get();
        $subscription_id    =   Carbon::now()->format('Y').rand(000000, 999999);
        $all_users          =   User::where('user_type', 'sales')->get();

        return view('subscriptions.create', compact('users', 'plans', 'subscription_id', 'all_users'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'client'            =>  'required',
            'plan'              =>  'required',
            'transaction_date'  =>  'required',
        ]);

        $subscription                       =   new Subscription;
        $subscription->user_id              =   $request->client;
        $subscription->plan_id              =   $request->plan;
        $subscription->transaction_date     =   $request->transaction_date;

        if(\Auth::user()->user_type == 'admin'){
            $subscription->status               =   'pending';
        }else{
            $subscription->status               =   'for-approval';
        }

        $subscription->added_by             =   \Auth::user()->id;
        $subscription->referred_by          =   $request->referral;
        $subscription->installation_address =   $request->installation_address;
        $subscription->subscription_id      =   $request->subscription_id;
        $subscription->branch_id            =   env('DEFAULT_BRANCH');
        $subscription->save();

        $data               =   new DataHistory;
        $data->type         =   'subscription';
        $data->description  =   'Added new subscription';
        $data->new_data     =   json_encode($subscription);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        if(env('APP_ENV') == 'production'){
            if($subscription->user->email){
                Mail::to($subscription->user->email)->queue(new NewSubscriberMail($subscription->subscription_id, $subscription->user->name, $subscription->plan->name . ' ' . $subscription->plan->description, Carbon::parse($subscription->transaction_date)->format('F d, Y')));
            }
        }

        if(\Auth::user()->user_type == 'admin'){
            return redirect('subscriptions/view/'.$subscription->id)->withSuccess('New subscription addded successfully.');
        }else{
            return redirect('subscriptions')->withSuccess('New subscription addded successfully.');
        }
    }

    public function view($id)
    {
        $subscription       =   Subscription::find($id);
        $billings           =   $subscription->billing()->orderByDesc('id')->get();
        $next               =   null;
        $next_amount_due    =   0;
        $next_due_date      =   null;
        $prev_bal           =   0;
        $total_due          =   0;

        if($subscription->billing){
            $next               =   $subscription->billing()->where('status', 'unpaid')->orderBy('id', 'desc')->first();
            $next_due_date      =   $next ? $next->due_date : '';
            $next_amount_due    =   $next ? $next->original_amount : 0;
            $prev_bal           =   $next ? $next->prev_balance : 0;
            $total_due          =   $next ? $next->amount_due : 0;
            $balance            =   $next ? $next->balance : 0;
        }
        
        return view('subscriptions.view', compact('subscription', 'billings', 'next', 'next_amount_due', 'next_due_date', 'prev_bal', 'total_due', 'balance'));
    }

    public function destroy($id)
    {
        $subscription   =   Subscription::find($id);
        $subscriptiond  =   $subscription;
        if($subscription->job_order){
            $subscriptiond->job_order->delete();
        }
        $subscription->delete();

        if(Billing::where('subscription_id')->get()){
            Billing::where('subscription_id', $subscription->id)->delete();
        }

        $data               =   new DataHistory;
        $data->type         =   'subscription';
        $data->description  =   'Deleted subscription ' . $subscriptiond->subscription_id;
        $data->prev_data    =   json_encode($subscriptiond);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return response()->json(['message' => 'deleted subscription']);
    }

    public function approveSubscription($id)
    {
        $subscription                   =   Subscription::find($id);
        $subscriptiond                  =   $subscription;
        $subscription->status           =   'pending';
        $subscription->approved_by      =   \Auth::user()->id;
        $subscription->approval_date    =   Carbon::now()->toDateString();
        $subscription->save();

        $data               =   new DataHistory;
        $data->type         =   'subscription';
        $data->description  =   'Approved subscription ' . $subscriptiond->subscription_id;
        $data->prev_data    =   json_encode($subscriptiond);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return response()->json(['message' => 'approved subscription']);
    }

    public function edit($id)
    {
        // $users              =   User::where('user_type', 'client')->where('status', 'active')->where('branch_id', env('DEFAULT_BRANCH'))->get();
        $users              =   User::where('user_type', 'client')->where('branch_id', env('DEFAULT_BRANCH'))->get();
        $plans              =   Plan::where('branch_id', env('DEFAULT_BRANCH'))->where('status', '1')->get();
        $subscription       =   Subscription::find($id);
        $all_users          =   User::where('user_type', 'sales')->get();

        return view('subscriptions.edit', compact('users', 'plans', 'all_users', 'subscription'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'client'            =>  'required',
            'plan'              =>  'required',
            'transaction_date'  =>  'required',
        ]);


        $subscription                       =   Subscription::find($id);
        $subscription1                      =   $subscription;
        $subscription->user_id              =   $request->client;
        $subscription->plan_id              =   $request->plan;
        $subscription->transaction_date     =   $request->transaction_date;
        $subscription->referred_by          =   $request->referral;
        $subscription->installation_address =   $request->installation_address;
        $subscription->branch_id            =   env('DEFAULT_BRANCH');
        $subscription->save();

        $data               =   new DataHistory;
        $data->type         =   'subscription';
        $data->description  =   'Updated subscription';
        $data->new_data     =   json_encode($subscription);
        $data->prev_data    =   json_encode($subscription1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('subscriptions/view/'.$subscription->id)->withSuccess('Subscription updated successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $this->validate($request, [
            'status'    =>  'required'
        ]);

        DB::beginTransaction();

        try {
            
            $subscription                   =   Subscription::find($id);

            if($subscription->job_order){
                $job_order                      =   JobOrder::find($subscription->job_order->id);
                $job_order1                     =   $job_order;
            }
            
            $subscription1                  =   $subscription;

            if($request->status == 'active'){
                $subscription->status       =   $request->status;
                $subscription->start_date   =   $request->activation_date;

                //update client status to active 
                $client = User::find($subscription->user->id);
                $client->status = "active";
                $client->save();

                if($request->installation_fee){
                    $subscription->installation_fee                 =   $request->installation_fee;
                    $subscription->installation_fee_payment_mode    =   $request->installation_fee_payment_mode;

                    $cashflow                   =   new CashFlow;
                    $cashflow->transacted_by    =   \Auth::user()->id;
                    $cashflow->details          =   'Installation fee for subscription #'. $subscription->subscription_id;
                    $cashflow->type             =   'in';
                    $cashflow->reference_number =   strtoupper(Str::random(10));
                    $cashflow->date             =   $request->activation_date;
                    $cashflow->debit_amount     =   $request->installation_fee;
                    $cashflow->subscription_id  =   $subscription->id;
                    $cashflow->user_id          =   $subscription->user->id;
                    $cashflow->payment_mode     =   $request->installation_fee_payment_mode;
                    $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                    $cashflow->save();
                }

                if($request->other_fee){
                    $subscription->other_fee                 =   $request->other_fee;
                    $subscription->other_fee_payment_mode    =   $request->other_fee_payment_mode;

                    $cashflow                   =   new CashFlow;
                    $cashflow->transacted_by    =   \Auth::user()->id;
                    $cashflow->details          =   'Other fees for subscription #'. $subscription->subscription_id;
                    $cashflow->type             =   'in';
                    $cashflow->reference_number =   strtoupper(Str::random(10));
                    $cashflow->date             =   $request->activation_date;
                    $cashflow->debit_amount     =   $request->other_fee;
                    $cashflow->subscription_id  =   $subscription->id;
                    $cashflow->user_id          =   $subscription->user->id;
                    $cashflow->payment_mode     =   $request->other_fee_payment_mode;
                    $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                    $cashflow->save();
                }

                if($subscription->job_order){
                    $job_order->activation_date =   $request->activation_date;
                    $job_order->activated_by    =   \Auth::user()->id;
                }

                $due_date   =   Carbon::parse($request->activation_date)->addMonths(1)->addDays(1)->toDateString();

                if(intval(Carbon::parse($request->activation_date)->format('d')) >= 30){
                    if(intval(Carbon::parse($request->activation_date)->addMonths(1)->endOfMonth()->format('d')) == 30){
                        $due_date   =   Carbon::parse($request->activation_date)->addMonths(1)->endOfMonth();
                    }
                }

                if(intval(Carbon::parse($request->activation_date)->format('d')) >= 28){
                    if(intval(Carbon::parse($request->activation_date)->addMonths(1)->endOfMonth()->format('m')) == 2 && intval(Carbon::parse($request->activation_date)->addMonths(1)->endOfMonth()->format('d')) >= 28){
                        $due_date   =   Carbon::parse($request->activation_date)->addMonths(1)->endOfMonth();
                    }
                }

                $billing                    =   new Billing;
                $billing->user_id           =   $subscription->user_id;
                $billing->plan_id           =   $subscription->plan_id;
                $billing->subscription_id   =   $subscription->id;
                $billing->amount_due        =   Plan::find($subscription->plan_id)->price;
                $billing->original_amount   =   Plan::find($subscription->plan_id)->price;
                $billing->prev_balance      =   0;
                $billing->due_date          =   $due_date;;
                $billing->balance           =   Plan::find($subscription->plan_id)->price;
                $billing->status            =   'unpaid';
                $billing->reference_number  =   $subscription->subscription_id;
                $billing->branch_id         =   env('DEFAULT_BRANCH');
                $billing->save();

                // if(env('APP_ENV') == 'production'){
                //     if($subscription->user->email){
                //         Mail::to($subscription->user->email)->queue(new NewAccountMail($subscription->subscription_id, $subscription->user->name, Carbon::parse($billing->statement_date)->format('F d, Y'), number_format($billing->amount_due, 2), Carbon::parse($billing->due_date)->format('F d, Y'), number_format($billing->amount_due, 2) ));
                //     }
                // }
            } 

            if ($request->status == 'cancelled') {
                $subscription->status = $request->status;
            }

            if($request->status == 'ended'){
                if($subscription->job_order){
                    $job_order->status          =   $request->status;
                    $job_order->end_date        =   $request->end_date;
                }
                
                $subscription->status       =   $request->status;
                $subscription->end_date     =   $request->end_date;

                //update client status to active 
                $client = User::find($subscription->user->id);
                $client->status = "inactive";
                $client->save();
                //disabled to retain previous balance records
                // $subscription->billing()->where('status', 'unpaid')->delete();
            } 

            if ($request->status == 're-subscribe') {
                $prevBalance = (float) str_replace(',', '', $request->prev_balance);
                $fee = (float) str_replace(',', '', $request->fee);
                $penalty = (float) str_replace(',', '', $request->penalty);
                $amountPaid = (float) str_replace(',', '', $request->amount_paid);

                //The amount for monthly billing (not included penaly and reconnection fee or other fees)
                $paymentForBillingOnly = $amountPaid - ( $penalty + $fee );

                if ($amountPaid > $fee && $fee !== 0) {
                    $totalBalancePayment = $amountPaid - $fee;
                } else {
                    $totalBalancePayment = $amountPaid;
                }
                    
                //update client status to active 
                $client = User::find($subscription->user_id);
                $client->status = "active";
                $client->save();

                //update subscription status
                $subscription = Subscription::find($id);
                $subscription->status = "active";
                $subscription->end_date = null;
                $subscription->deleted_at = null;
                $subscription->save();

                // $balance = ($prevBalance + $fee + $penalty) - $amountPaid;
                // $prev_debit_amount = $amountPaid - ($fee + $penalty);

                //get the unpaid previous billing
                $billing = Billing::where('subscription_id', $id)
                                ->where('status', 'unpaid')
                                ->orderBy('id', 'desc')->first();

                $prevBilling = $billing;

                if ($prevBalance > 0 && $amountPaid > 0) {
                    $billing->payment_date = Carbon::now()->toDateString();
                    if ($request->penalty > 0 && $totalBalancePayment >= 100) {
                        $billing->penalty = $request->penalty;
                        $billing->is_penalty_paid = 1;

                        // Add penalty to balance
                        $billing->balance = $billing->balance + $request->penalty;
                    }
                    
                    $billing->amount_paid = $billing->amount_paid + $totalBalancePayment; //add the total balance payment to the previous paid amount
                    $billing->balance = $billing->balance - $totalBalancePayment;
                    $billing->status = 'paid';
                    $billing->transacted_by = \Auth::user()->id;
                    $billing->payment_mode = $request->payment_mode;
                    $billing->branch_id = env('DEFAULT_BRANCH');
                    $billing->save();

                    $cashflow                   =   new CashFlow;
                    $cashflow->transacted_by    =   \Auth::user()->id;
                    $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for subscription #'. $subscription->subscription_id;
                    $cashflow->type             =   'in';
                    $cashflow->reference_number =   strtoupper(Str::random(10));
                    $cashflow->date             =   $request->transaction_date;
                    $cashflow->debit_amount     =   $paymentForBillingOnly;
                    $cashflow->billing_id       =   $billing->id;
                    $cashflow->subscription_id  =   $subscription->id;
                    $cashflow->user_id          =   $subscription->user->id;
                    $cashflow->payment_mode     =   $request->payment_mode;
                    $cashflow->notes            =   $request->notes;
                    $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                    $cashflow->save();

                    //data history
                    $data               =   new DataHistory;
                    $data->type         =   'payment';
                    $data->description  =   'Billing payment';
                    $data->new_data     =   json_encode($billing);
                    $data->prev_data    =   json_encode($prevBilling);
                    $data->user_id      =   \Auth::user()->id;
                    $data->branch_id    =   env('DEFAULT_BRANCH');
                    $data->save();
                }

                if($fee > 0 && $amountPaid >= $fee){
                    $cashflow                   =   new CashFlow;
                    $cashflow->transacted_by    =   \Auth::user()->id;
                    $cashflow->details          =   'Reconnection fees for subscription #'. $subscription->subscription_id;
                    $cashflow->type             =   'in';
                    $cashflow->reference_number =   strtoupper(Str::random(10));
                    $cashflow->date             =   $request->transaction_date;
                    $cashflow->debit_amount     =   $fee;
                    $cashflow->subscription_id  =   $subscription->id;
                    $cashflow->user_id          =   $subscription->user->id;
                    $cashflow->payment_mode     =   $request->payment_mode;
                    $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                    $cashflow->save();
                }

                if($penalty > 0 && $amountPaid >= $penalty){
                    $cashflow                   =   new CashFlow;
                    $cashflow->transacted_by    =   \Auth::user()->id;
                    $cashflow->details          =   'Reconnection penalty fees for subscription #'. $subscription->subscription_id;
                    $cashflow->type             =   'in';
                    $cashflow->reference_number =   strtoupper(Str::random(10));
                    $cashflow->date             =   $request->transaction_date;
                    $cashflow->debit_amount     =   $penalty;
                    $cashflow->subscription_id  =   $subscription->id;
                    $cashflow->user_id          =   $subscription->user->id;
                    $cashflow->payment_mode     =   $request->payment_mode;
                    $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                    $cashflow->save();
                }

                $due_date   =   Carbon::parse($request->transaction_date)->addMonths(1)->addDays(1)->toDateString();

                if(intval(Carbon::parse($request->transaction_date)->format('d')) >= 30){
                    if(intval(Carbon::parse($request->transaction_date)->addMonths(1)->endOfMonth()->format('d')) == 30){
                        $due_date   =   Carbon::parse($request->transaction_date)->addMonths(1)->endOfMonth();
                    }
                }

                if(intval(Carbon::parse($request->transaction_date)->format('d')) >= 28){
                    if(intval(Carbon::parse($request->transaction_date)->addMonths(1)->endOfMonth()->format('m')) == 2 && intval(Carbon::parse($request->transaction_date)->addMonths(1)->endOfMonth()->format('d')) >= 28){
                        $due_date   =   Carbon::parse($request->transaction_date)->addMonths(1)->endOfMonth();
                    }
                }

                // //get the last billing with status is unpaid as reference
                // $pay                        = Billing::where('subscription_id', $id)->orderBy('id', 'desc')->first();
                // $pay1                       = $pay; 
                // $lastBalance                = 0.00;

                //if the last previous billing have pending balance
                // if ($billing && $billing->balance > 0) {
                //     // $pay->amount_paid           =   $prev_debit_amount;
                //     // $pay->discount              =   0;
                //     // $pay->penalty               =   0;
                //     // $pay->payment_date          =   Carbon::now()->toDateString();
                //     // $pay->status                =   'paid';
                //     // $pay->transacted_by         =   \Auth::user()->id;
    
                //     // //calculate the current payment with the previous balance
                //     // if ($amountPaid > $pay->balance) {
                //     //     $pay->balance               =   0.00;
                //     //     $lastBalance                = $pay->balance;
                //     // } else {
                //     //     $pay->balance               =   $pay->amount_due - $prev_debit_amount;
                //     //     $lastBalance                = $pay->balance;
                //     // }
    
                //     // $pay->payment_mode          =   $request->payment_mode;
                //     // $pay->branch_id             =   env('DEFAULT_BRANCH');
                //     // $pay->save();
                //     // $billing->payment_date = Carbon::now()->toDateString();
                //     // $billing->amount_paid = $billing->amount_paid + $paymentForBillingOnly;
                //     // $billing->balance = $billing->balance - $paymentForBillingOnly;
                //     // $billing->status = ($billing->balance == 0) ? 'paid' : 'unpaid';
                //     // $billing->transacted_by = \Auth::user()->id;
                //     // $billing->payment_mode = $request->payment_mode;
                //     // $billing->branch_id = env('DEFAULT_BRANCH');
                //     // $billing->save();

                //     // $cashflow                   =   new CashFlow;
                //     // $cashflow->transacted_by    =   \Auth::user()->id;
                //     // $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for subscription #'. $subscription->subscription_id;
                //     // $cashflow->type             =   'in';
                //     // $cashflow->reference_number =   strtoupper(Str::random(10));
                //     // $cashflow->date             =   $request->transaction_date;
                //     // $cashflow->debit_amount     =   $paymentForBillingOnly;
                //     // $cashflow->billing_id       =   $billing->id;
                //     // $cashflow->subscription_id  =   $subscription->id;
                //     // $cashflow->user_id          =   $subscription->user->id;
                //     // $cashflow->payment_mode     =   $request->payment_mode;
                //     // $cashflow->notes            =   $request->notes;
                //     // $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                //     // $cashflow->save();

                //     // //data history
                //     // $data               =   new DataHistory;
                //     // $data->type         =   'payment';
                //     // $data->description  =   'Billing payment';
                //     // $data->new_data     =   json_encode($billing);
                //     // $data->prev_data    =   json_encode($prevBilling);
                //     // $data->user_id      =   \Auth::user()->id;
                //     // $data->branch_id    =   env('DEFAULT_BRANCH');
                //     // $data->save();
                // } 
                
                if ($billing) {
                    //update subscription histories
                    $subscriptionHistories = new SubscriptionHistory;
                    $subscriptionHistories->user_id = $subscription->user_id;
                    $subscriptionHistories->plan_id = $subscription->plan_id;
                    $subscriptionHistories->subscription_id = $subscription->id;
                    $subscriptionHistories->transacted_by = \Auth::user()->id;
                    $subscriptionHistories->transaction_date = $request->transaction_date;
                    $subscriptionHistories->prev_balance = $prevBalance;
                    $subscriptionHistories->fee = $fee;
                    $subscriptionHistories->penalty = $penalty;
                    $subscriptionHistories->payment_mode = $request->payment_mode;
                    $subscriptionHistories->amount_paid = $totalBalancePayment;
                    $subscriptionHistories->balance = $billing->balance;
                    $subscriptionHistories->status = 're-subscribe';
                    $subscriptionHistories->remarks = $request->remarks;
                    $subscriptionHistories->save();

                    //update the previous billing payment status to paid
                    $billing->status = 'paid';
                    $billing->save();

                    $newBilling                    =   new Billing;
                    $newBilling->user_id           =   $subscription->user_id;
                    $newBilling->plan_id           =   $subscription->plan_id;
                    $newBilling->subscription_id   =   $subscription->id;
                    $newBilling->amount_due        =   Plan::find($subscription->plan_id)->price + $billing->balance;
                    $newBilling->original_amount   =   Plan::find($subscription->plan_id)->price;
                    $newBilling->prev_balance      =   $billing->balance;
                    $newBilling->due_date          =   $due_date;
                    $newBilling->balance           =   Plan::find($subscription->plan_id)->price + $billing->balance;
                    $newBilling->status            =   'unpaid';
                    $newBilling->reference_number  =   $subscription->subscription_id;
                    $newBilling->branch_id         =   env('DEFAULT_BRANCH');
                    $newBilling->save();

                } else {
                    //update subscription histories
                    $subscriptionHistories = new SubscriptionHistory;
                    $subscriptionHistories->user_id = $subscription->user_id;
                    $subscriptionHistories->plan_id = $subscription->plan_id;
                    $subscriptionHistories->subscription_id = $subscription->id;
                    $subscriptionHistories->transacted_by = \Auth::user()->id;
                    $subscriptionHistories->transaction_date = $request->transaction_date;
                    $subscriptionHistories->prev_balance = 0;
                    $subscriptionHistories->fee = $fee;
                    $subscriptionHistories->penalty = $penalty;
                    $subscriptionHistories->payment_mode = $request->payment_mode;
                    $subscriptionHistories->amount_paid = $totalBalancePayment;
                    $subscriptionHistories->balance = 0;
                    $subscriptionHistories->status = 're-subscribe';
                    $subscriptionHistories->remarks = $request->remarks;
                    $subscriptionHistories->save();

                    $newBilling                    =   new Billing;
                    $newBilling->user_id           =   $subscription->user_id;
                    $newBilling->plan_id           =   $subscription->plan_id;
                    $newBilling->subscription_id   =   $subscription->id;
                    $newBilling->amount_due        =   Plan::find($subscription->plan_id)->price;
                    $newBilling->original_amount   =   Plan::find($subscription->plan_id)->price;
                    $newBilling->prev_balance      =   0;
                    $newBilling->due_date          =   $due_date;
                    $newBilling->balance           =   Plan::find($subscription->plan_id)->price;
                    $newBilling->status            =   'unpaid';
                    $newBilling->reference_number  =   $subscription->subscription_id;
                    $newBilling->branch_id         =   env('DEFAULT_BRANCH');
                    $newBilling->save();
                }
                
            }

            if($subscription->job_order){
                $job_order->save();
            }

            $subscription->save();

            if($subscription->job_order){
                $data               =   new DataHistory;
                $data->type         =   'job_order';
                $data->description  =   'Updated job order status';
                $data->new_data     =   json_encode($job_order);
                $data->prev_data    =   json_encode($job_order1);
                $data->user_id      =   \Auth::user()->id;
                $data->branch_id    =   env('DEFAULT_BRANCH');
                $data->save();
            }

            $data               =   new DataHistory;
            $data->type         =   'subscription';
            $data->description  =   'Updated subscription status';
            $data->new_data     =   json_encode($subscription);
            $data->prev_data    =   json_encode($subscription1);
            $data->user_id      =   \Auth::user()->id;
            $data->branch_id    =   env('DEFAULT_BRANCH');
            $data->save();

            DB::commit();

        } catch (\Exception $exception) {
            DB::rollBack();

            throw new \Exception($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return redirect('subscriptions/view/'.$subscription->id)->withSuccess('Subscription status updated successfully.');
    }

    public function setInstallationAddress()
    {
        $subscriptions  =   Subscription::all();

        foreach($subscriptions as $subscription){
            $subscription->installation_address = $subscription->user->street . ', ' . $subscription->user->barangay . ', ' . $subscription->user->town . ', ' . $subscription->user->province;
            $subscription->save();
        }

        return $subscriptions->pluck('installation_address');
    }

    public function newSubscriber()
    {
        return view('mail.new_subscriber');
    }

    public function updateInstallationDetails(Request $request, $id)
    {
        $subscription   =   Subscription::find($id);

        if($request->installation_fee){
            $subscription->installation_fee                 =   $request->installation_fee;
            $subscription->installation_fee_payment_mode    =   $request->installation_fee_payment_mode;

            $cashflow   =   CashFlow::where('subscription_id', $id)->where('details', 'like', '%' . 'Installation fee' . '%')->first();

            if($cashflow){
                $cashflow->transacted_by    =   \Auth::user()->id;
                $cashflow->details          =   'Installation fee for subscription #'. $subscription->subscription_id;
                $cashflow->type             =   'in';
                $cashflow->reference_number =   strtoupper(Str::random(10));
                $cashflow->date             =   $subscription->start_date;
                $cashflow->debit_amount     =   $request->installation_fee;
                $cashflow->subscription_id  =   $subscription->id;
                $cashflow->user_id          =   $subscription->user->id;
                $cashflow->payment_mode     =   $request->installation_fee_payment_mode;
                $cashflow->branch_id        =   env('DEFAULT_BRANCH');
            }else{
                $cashflow                   =   new CashFlow;
                $cashflow->transacted_by    =   \Auth::user()->id;
                $cashflow->details          =   'Installation fee for subscription #'. $subscription->subscription_id;
                $cashflow->type             =   'in';
                $cashflow->reference_number =   strtoupper(Str::random(10));
                $cashflow->date             =   $subscription->start_date;
                $cashflow->debit_amount     =   $request->installation_fee;
                $cashflow->subscription_id  =   $subscription->id;
                $cashflow->user_id          =   $subscription->user->id;
                $cashflow->payment_mode     =   $request->installation_fee_payment_mode;
                $cashflow->branch_id        =   env('DEFAULT_BRANCH');
            }
            
            $cashflow->save();
        }

        if($request->other_fee){
            $subscription->other_fee                 =   $request->other_fee;
            $subscription->other_fee_payment_mode    =   $request->other_fee_payment_mode;

            $cashflow   =   CashFlow::where('subscription_id', $id)->where('details', 'like', '%' . 'Other fees' . '%')->first();

            if($cashflow){
                $cashflow->transacted_by    =   \Auth::user()->id;
                $cashflow->details          =   'Other fees for subscription #'. $subscription->subscription_id;
                $cashflow->type             =   'in';
                $cashflow->reference_number =   strtoupper(Str::random(10));
                $cashflow->date             =   $subscription->start_date;
                $cashflow->debit_amount     =   $request->other_fee;
                $cashflow->subscription_id  =   $subscription->id;
                $cashflow->user_id          =   $subscription->user->id;
                $cashflow->payment_mode     =   $request->other_fee_payment_mode;
                $cashflow->branch_id        =   env('DEFAULT_BRANCH');
            }else{
                $cashflow                   =   new CashFlow;
                $cashflow->transacted_by    =   \Auth::user()->id;
                $cashflow->details          =   'Other fees for subscription #'. $subscription->subscription_id;
                $cashflow->type             =   'in';
                $cashflow->reference_number =   strtoupper(Str::random(10));
                $cashflow->date             =   $subscription->start_date;
                $cashflow->debit_amount     =   $request->other_fee;
                $cashflow->subscription_id  =   $subscription->id;
                $cashflow->user_id          =   $subscription->user->id;
                $cashflow->payment_mode     =   $request->other_fee_payment_mode;
                $cashflow->branch_id        =   env('DEFAULT_BRANCH');
            }
            
            $cashflow->save();
        }

        $subscription->save();

        return redirect('subscriptions/view/'.$subscription->id)->withSuccess('Fees details updated successfully.');
    }

    public function exportSubscriptions(Request $request) {
        $fileName = '';
        $status = $request->status;

        if ($request->status == 'all') {
            $fileName = 'ALL_SUBSCRIPTIONS.xlsx';
        }

        if ($request->status == 'active') {
            $fileName = 'ACTIVE_SUBSCRIPTIONS.xlsx';
        }

        if ($request->status == 'pending') {
            $fileName = 'PENDING_SUBSCRIPTIONS.xlsx';
        }

        if ($request->status == 'for-approval') {
            $fileName = 'FOR_APPROVAL_SUBSCRIPTIONS.xlsx';
        }

        if ($request->status == 'for-activation') {
            $fileName = 'FOR_ACTIVATION_SUBSCRIPTIONS.xlsx';
        }
        
        if ($request->status == 'for-installation') {
            $fileName = 'FOR_INSTALLATION_SUBSCRIPTIONS.xlsx';
        }

        if ($request->status == 'ended') {
            $fileName = 'ENDED_SUBSCRIPTIONS.xlsx';
        }

        return Excel::download(new SubscriptionsExport($status), $fileName, ExcelExcel::XLSX);
    }

    function cancel($id)
    {
        if ($id) {
            $subscription = Subscription::findOrFail($id);

            //validate the status 
            if (in_array($subscription->status, ['for-activation', 'for-installation', 'pending'])) {
                $subscription->status = 'cancelled';
                $subscription->save();

                return redirect('subscriptions')->withSuccess('Subscription cancelled successfully!');
            }

            return null;
        }

        return null;
    }

    public function getSubs($id){
        $subscriptions  = Subscription::where('user_id', $id)->get();

        return response()->json($subscriptions);

    }

    public function testSms(Request $request){
        info($request);
        $otp    =  rand(000000, 999999);
        $response = Http::asForm()->post('https://api.m360.com.ph/v3/api/broadcast', [ //this is from movider were changing it to m60
            'app_key' => config('services.m360.api_key'),
            'app_secret' => config('services.m360.api_secret'),
            'shortcode_mask' => config('services.m360.from'),
            'msisdn' => $request->mobile_number, // Make sure the number is in the correct format
            'content' => "This is you otp dont share it to any one $otp !",
        ]);
        
        info($response);
        return response()->json($otp);
    }
}
