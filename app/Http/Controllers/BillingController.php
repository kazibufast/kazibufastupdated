<?php

namespace App\Http\Controllers;

use App\Http\Resources\BillingResource;
use App\Http\Resources\SubscriptionResource;
use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\DataHistory;
use App\Models\CashFlow;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Billing;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Str;
use App\Services\XenditService;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendSmsJob;
use App\Mail\PaymentConfirmationMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Raffle;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $status     =   'unpaid';
        $from       =   Carbon::now()->startOfYear()->toDateString();
        $to         =   Carbon::now()->endOfYear()->toDateString();

        if($request->has('status') && $request->has('from') && $request->has('to')){
            $status =   $request->status;    
            $from   =   $request->from;    
            $to     =   $request->to;    
        }

        if ($status == 'unpaid') {

            $billings = DB::table('subscriptions as s')
                            ->select(DB::raw('MAX(b.id) as billing_id'), 's.id as subscription_id')
                            ->join('billings as b', 's.id', '=', 'b.subscription_id')
                            ->whereIn('s.id', function ($query) use ($status, $from, $to) {
                                $query->select('subscription_id')
                                    ->from('billings')
                                    ->where('status', $status)
                                    ->where('due_date', '>=', $from)
                                    ->where('due_date', '<=', $to);
                            })
                            ->where('s.status', 'active')
                            ->whereNull('s.deleted_at')
                            ->where('s.branch_id', env('DEFAULT_BRANCH'))
                            ->groupBy('s.id')
                            ->get();

            $billings = $billings->map(fn ($billing) => Billing::find($billing->billing_id))->sortBy('due_date');   

        } else {
            $billings = DB::table('billings as b')
                        ->join('users as u', 'u.id', 'b.user_id') 
                        ->join('subscriptions as s', 's.id', 'b.subscription_id')
                        ->join('plans as p', 'p.id', 'b.plan_id')
                        ->select(
                            'b.id as id',
                            'b.user_id as user_id',
                            'b.subscription_id as subscription_id',
                            'b.due_date as due_date',
                            'b.branch_id as branch_id',
                            'b.amount_due as amount_due',
                            'b.status as status',
                            'u.name as user_name',
                            'u.mobile_number as mobile_number',
                            's.installation_address as installation_address',
                            's.subscription_id as account_number',
                            'p.name as plan_name'
                        )
                        ->where('s.status', 'active')
                        ->where('b.status', $status)
                        ->where('u.user_type', 'client')
                        ->where('b.due_date', '>=', $from)
                        ->where('b.due_date', '<=', $to)
                        ->where('b.branch_id', env('DEFAULT_BRANCH'))
                        ->orderBy('b.due_date', 'asc')
                        ->get();

            $billings = $billings
            ->map(fn ($billing) => Billing::find($billing->id))
            ->filter();
        }

        return view('billing.index', compact('billings', 'status', 'from', 'to'));
    }

    public function payView($id)
    {
        $billing        = Billing::find($id);

        $subscription   =   Subscription::find($billing->subscription_id);
        
        return view('billing.pay', compact('billing', 'subscription'));
    }

    public function payDisconnect($id)
    {
        $billing        = Billing::find($id);

        $subscription   =   Subscription::find($billing->subscription_id);
        
        return view('billing.pay_disconnect', compact('billing', 'subscription'));
    }

    public function submitPayment(Request $request, $id)
    {
        $this->validate($request, [
            'payment'       =>  'required',
            'payment_date'  =>  'required',
            'payment_mode'  =>  'required',
            'discount'      =>  'required|min:0',
            'penalty'       =>  'nullable|min:0'
        ]);

        $pay                            =   Billing::findOrFail($id);

        if($pay->status == 'unpaid'){
            $pay1                       =   $pay;
            $subscription               =   Subscription::find($pay->subscription_id);

            if ($request->penalty > 0.00 && $pay->is_penalty_paid == false) {
                $cashflow                   =   new CashFlow;
                $cashflow->transacted_by    =   \Auth::user()->id;
                $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for penalty to acct #'. $subscription->subscription_id;
                $cashflow->type             =   'in';
                $cashflow->reference_number =   strtoupper(Str::random(10));
                $cashflow->date             =   $request->payment_date;
                $cashflow->debit_amount     =   $request->penalty;
                $cashflow->billing_id       =   $pay->id;
                $cashflow->subscription_id  =   $subscription->id;
                $cashflow->user_id          =   $subscription->user->id;
                $cashflow->payment_mode     =   $request->payment_mode;
                $cashflow->notes            =   $request->notes;
                $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                $cashflow->save();
            }

            $partial_balance            =   $request->payment - $request->penalty;
            $balance                    =   $pay->amount_due - ($partial_balance + $request->discount);
            $total_amount_due           =   $balance + Plan::find($subscription->plan_id)->price;
    
            $pay->amount_paid           =   $request->payment;
            $pay->discount              =   $request->discount;
            $pay->penalty               =   $request->penalty;
            if ($request->payment >= 100 && $request->penalty > 0.00 && $pay->is_penalty_paid == false) {
                $pay->is_penalty_paid   = 1;
            }
            $pay->payment_date          =   $request->payment_date;
            $pay->status                =   'paid';
            $pay->transacted_by         =   \Auth::user()->id;
            $pay->balance               =   $balance;
            $pay->payment_mode          =   $request->payment_mode;
            $pay->notes                 =   $request->notes;
            $pay->branch_id             =   env('DEFAULT_BRANCH');
            $pay->save();


            // $nextBillingAmountDue = 0;
            // $exceedPaidAmount = 0;

            // if ($request->penalty > 0.00) {
            //     $nextBillingAmountDue = 
            // }
            
            $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->toDateString();

            if(intval(Carbon::parse($pay->due_date)->format('d')) >= 30){
                if(intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('d')) == 30){
                    $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth();
                }
            }

            if(intval(Carbon::parse($pay->due_date)->format('d')) >= 28){
                if(intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('m')) == 2 && intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('d')) >= 28){
                    $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth();
                }
            }

            $billing                    =   new Billing;
            $billing->user_id           =   $subscription->user_id;
            $billing->plan_id           =   $subscription->plan_id;
            $billing->subscription_id   =   $subscription->id;
            $billing->amount_due        =   $total_amount_due;
            $billing->original_amount   =   Plan::find($subscription->plan_id)->price;
            $billing->prev_balance      =   $balance;
            $billing->due_date          =   $due_date;
            $billing->balance           =   $total_amount_due;
            $billing->status            =   'unpaid';
            $billing->reference_number  =   $subscription->subscription_id;
            $billing->branch_id         =   env('DEFAULT_BRANCH');
            $billing->save();
    
            $data               =   new DataHistory;
            $data->type         =   'payment';
            $data->description  =   'Billing payment';
            $data->new_data     =   json_encode($pay);
            $data->prev_data    =   json_encode($pay1);
            $data->user_id      =   \Auth::user()->id;
            $data->branch_id    =   env('DEFAULT_BRANCH');
            $data->save();
    
            $cashflow                   =   new CashFlow;
            $cashflow->transacted_by    =   \Auth::user()->id;
            $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for subscription #'. $subscription->subscription_id;
            $cashflow->type             =   'in';
            $cashflow->reference_number =   strtoupper(Str::random(10));
            $cashflow->date             =   $request->payment_date;
            $cashflow->debit_amount     =   $partial_balance;
            $cashflow->billing_id       =   $pay->id;
            $cashflow->subscription_id  =   $subscription->id;
            $cashflow->user_id          =   $subscription->user->id;
            $cashflow->payment_mode     =   $request->payment_mode;
            $cashflow->notes            =   $request->notes;
            $cashflow->branch_id        =   env('DEFAULT_BRANCH');
            $cashflow->save();
        }

        return redirect('billing/view/'.$pay->id)->withSuccess('Billing paid successfully.');
    }

    public function submitDisconnectionPayment(Request $request, $id)
    {
        $this->validate($request, [
            'payment'       =>  'nullable',
            'payment_date'  =>  'nullable',
            'payment_mode'  =>  'required',
            'discount'      =>  'nullable|min:0',
            'penalty'       =>  'nullable|min:0'
        ]);

        $pay                            =   Billing::findOrFail($id);

        if($pay->status == 'unpaid'){

            if ($request->payment_mode == 'no_payment') {
                // //check if has penalty 
                // if ($request->penalty > 0) {
                //     $pay->penalty = $request->penalty;
                //     $pay->is_penalty_paid = 0;
                //     $pay->balance = $pay->balance + $request->penalty;
                //     $pay->save();
                // }
                
                $pay1                       =   $pay;
                $subscription               =   Subscription::find($pay->subscription_id);
                $subscription1              =   $subscription;
                $subscription->status       =   "ended";
                $subscription->end_date     =   \Carbon\Carbon::now();
                $subscription->save();
    
                $data               =   new DataHistory;
                $data->type         =   'subscription';
                $data->description  =   'Updated subscription status';
                $data->new_data     =   json_encode($subscription);
                $data->prev_data    =   json_encode($subscription1);
                $data->user_id      =   \Auth::user()->id;
                $data->branch_id    =   env('DEFAULT_BRANCH');
                $data->save();
    
                //update client status to active 
                $client = User::find($subscription->user_id);
                $client->status = "inactive";
                $client->save();

                return redirect('subscriptions/view/'.$pay->subscription_id)->withSuccess('Subscription and Billing disconnected successfully!');
            } else {

                $pay1                       =   $pay;
                $subscription               =   Subscription::find($pay->subscription_id);
                $subscription1              =   $subscription;
                $subscription->status       =   "ended";
                $subscription->end_date     =   \Carbon\Carbon::now();
                $subscription->save();

                $data               =   new DataHistory;
                $data->type         =   'subscription';
                $data->description  =   'Updated subscription status';
                $data->new_data     =   json_encode($subscription);
                $data->prev_data    =   json_encode($subscription1);
                $data->user_id      =   \Auth::user()->id;
                $data->branch_id    =   env('DEFAULT_BRANCH');
                $data->save();

                //update client status to active 
                $client = User::find($subscription->user_id);
                $client->status = "inactive";
                $client->save();

                if ($request->penalty > 0.00 && $pay->is_penalty_paid == false && $request->payment >= 100) {
                    $cashflow                   =   new CashFlow;
                    $cashflow->transacted_by    =   \Auth::user()->id;
                    $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for penalty to acct #'. $subscription->subscription_id;
                    $cashflow->type             =   'in';
                    $cashflow->reference_number =   strtoupper(Str::random(10));
                    $cashflow->date             =   $request->payment_date;
                    $cashflow->debit_amount     =   $request->penalty;
                    $cashflow->billing_id       =   $pay->id;
                    $cashflow->subscription_id  =   $subscription->id;
                    $cashflow->user_id          =   $subscription->user->id;
                    $cashflow->payment_mode     =   $request->payment_mode;
                    $cashflow->notes            =   $request->notes;
                    $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                    $cashflow->save();
                }

                $partial_balance            =   $request->payment - $request->penalty;
                $balance                    =   $pay->amount_due - ($partial_balance + $request->discount);
                $total_amount_due           =   $balance + Plan::find($subscription->plan_id)->price;
        
                $pay->amount_paid           =   $request->payment;
                $pay->discount              =   $request->discount;
                $pay->penalty               =   $request->penalty;

                if ($request->payment >= 100 && $request->penalty > 0.00 && $pay->is_penalty_paid == false) {
                    $pay->is_penalty_paid   = 1;
                }

                $pay->payment_date          =   $request->payment_date;
                $pay->status                = ($balance == 0) ? 'paid' : 'unpaid';
                $pay->transacted_by         =   \Auth::user()->id;
                $pay->balance               =   $balance;
                $pay->payment_mode          =   $request->payment_mode;
                $pay->notes                 =   $request->notes;
                $pay->branch_id             =   env('DEFAULT_BRANCH');
                $pay->save();
        
                $data               =   new DataHistory;
                $data->type         =   'payment';
                $data->description  =   'Billing payment';
                $data->new_data     =   json_encode($pay);
                $data->prev_data    =   json_encode($pay1);
                $data->user_id      =   \Auth::user()->id;
                $data->branch_id    =   env('DEFAULT_BRANCH');
                $data->save();
        
                $cashflow                   =   new CashFlow;
                $cashflow->transacted_by    =   \Auth::user()->id;
                $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for subscription #'. $subscription->subscription_id;
                $cashflow->type             =   'in';
                $cashflow->reference_number =   strtoupper(Str::random(10));
                $cashflow->date             =   $request->payment_date;
                $cashflow->debit_amount     =   $partial_balance;
                $cashflow->billing_id       =   $pay->id;
                $cashflow->subscription_id  =   $subscription->id;
                $cashflow->user_id          =   $subscription->user->id;
                $cashflow->payment_mode     =   $request->payment_mode;
                $cashflow->notes            =   $request->notes;
                $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                $cashflow->save();

                return redirect('billing/view/'.$pay->id)->withSuccess('Disconnection paid successfully!');

            }
        }
    }

    public function view($id)
    {
        $billing        =   Billing::find($id);
        $subscription   =   Subscription::find($billing->subscription_id);

        return view('billing.view', compact('billing', 'subscription'));
    }

    public function multiplePrint(Request $request)
    {
        $billings =   Billing::whereIn('id', $request->ids)->where('branch_id', env('DEFAULT_BRANCH'))->get();

        return view('billing.multiple_print', compact('billings'));
    }

    public function multiplePrintBilling(Request $request)
    {
        $billings   =   Billing::whereIn('id', $request->ids)->where('branch_id', env('DEFAULT_BRANCH'))->get();
        $counter    =   0;
        return view('billing.multiple_print_billing', compact('billings', 'counter'));
    }

    public function multiplePrintAll(Request $request)
    {
        $ids        =   json_decode($request->ids);
        $billings   =   Billing::whereIn('id', $ids)->where('branch_id', env('DEFAULT_BRANCH'))->get();
        $counter    =   0;
        return view('billing.multiple_print', compact('billings', 'counter'));
    }

    public function multiplePrintBillingAll(Request $request)
    {
        $ids        =   json_decode($request->ids);
        $billings   =   Billing::whereIn('id', $ids)->where('branch_id', env('DEFAULT_BRANCH'))->get();
        $counter    =   0;
        return view('billing.multiple_print_billing', compact('billings', 'counter'));
    }

    public function monthlyDues(Request $request)
    {
        $month      =   Carbon::now()->format('Y-m');

        if($request->has('month')){
            $month  =   $request->month;
        }

        $from       =   Carbon::parse($month)->startOfMonth()->toDateString();
        $to         =   Carbon::parse($month)->endOfMonth()->toDateString();

        $billings   =   Billing::where('status', 'unpaid')->where('due_date', '>=', $from)->where('due_date', '<=', $to)->orderBy('due_date', 'asc')->where('branch_id', env('DEFAULT_BRANCH'))->get();

        return view('billing.monthly_dues', compact('billings', 'month'));
    }

    public function onDues()
    {

        $billings   =   Billing::where('status', 'unpaid')->where('due_date', Carbon::now()->toDateString())->orderBy('due_date', 'asc')->where('branch_id', env('DEFAULT_BRANCH'))->get();

        return view('billing.on_due', compact('billings'));
    }

    public function pastDues()
    {
        //original query
        // $billings   =   Billing::with('subscription')->where('status', 'unpaid')->where('due_date', '<', Carbon::now()->subDays(7)->toDateString())->orderBy('due_date', 'asc')->where('branch_id', env('DEFAULT_BRANCH'))->get();
        $billings = Billing::with('subscription')
                            ->where('status', 'unpaid')
                            ->where('due_date', '<', Carbon::now()->subDays(7)->toDateString())
                            ->where('branch_id', env('DEFAULT_BRANCH'))
                            ->whereHas('subscription', function ($query) {
                                $query->where('status', 'active');
                            })
                            ->orderBy('due_date', 'asc')
                            ->get();
                            
        return view('billing.past_dues', compact('billings'));
    }

    public function edit($id)
    {
        $billing        =   Billing::find($id);

        $subscription   =   Subscription::find($billing->subscription_id);

        return view('billing.edit', compact('billing', 'subscription'));
    }

    public function submitUpdatePayment(Request $request, $id)
    {
        $this->validate($request, [
            'payment'       =>  'required',
            'payment_date'  =>  'required',
            'payment_mode'  =>  'required',
            'discount'      =>  'required|min:0',
            'penalty'       =>  'nullable|min:0'
        ]);

        $pay                        =   Billing::find($id);
        $pay1                       =   $pay;
        $subscription               =   Subscription::find($pay->subscription_id);

        $cashflows                   =   CashFlow::where('billing_id', $pay->id)->get();

        if($cashflows){
            foreach($cashflows as $cashflow)
            $cashflow->delete();
        }

        $next_bill                  =   Billing::where('subscription_id', $subscription->id)->where('id', '>', $pay->id)->delete();

        $balance                    =   $pay->amount_due - ($request->payment + $request->discount);
        $total_amount_due           =   $balance + Plan::find($subscription->plan_id)->price;

        if ($pay->balance < $balance) {
            $cashflow                   =   new CashFlow;
            $cashflow->transacted_by    =   \Auth::user()->id;
            $cashflow->details          =   'Payment adjustment from ' . $subscription->user->name . ' for subscription #'. $subscription->subscription_id;
            $cashflow->type             =   'in';
            $cashflow->reference_number =   strtoupper(Str::random(10));
            $cashflow->date             =   $request->payment_date;
            $cashflow->debit_amount     =   $request->payment;
            $cashflow->billing_id       =   $pay->id;
            $cashflow->subscription_id  =   $subscription->id;
            $cashflow->user_id          =   $subscription->user->id;
            $cashflow->payment_mode     =   $request->payment_mode;
            $cashflow->notes            =   $request->notes;
            $cashflow->branch_id        =   env('DEFAULT_BRANCH');
            $cashflow->save();
            
        } else {

            $cashflow                   =   new CashFlow;
            $cashflow->transacted_by    =   \Auth::user()->id;
            $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for subscription #'. $subscription->subscription_id;
            $cashflow->type             =   'in';
            $cashflow->reference_number =   strtoupper(Str::random(10));
            $cashflow->date             =   $request->payment_date;
            $cashflow->debit_amount     =   $request->payment;
            $cashflow->billing_id       =   $pay->id;
            $cashflow->subscription_id  =   $subscription->id;
            $cashflow->user_id          =   $subscription->user->id;
            $cashflow->payment_mode     =   $request->payment_mode;
            $cashflow->notes            =   $request->notes;
            $cashflow->branch_id        =   env('DEFAULT_BRANCH');
            $cashflow->save();
        }

        $pay->amount_paid           =   $request->payment;
        $pay->discount              =   $request->discount;
        $pay->penalty               =   $request->penalty;
        $pay->payment_date          =   $request->payment_date;
        $pay->status                =   'paid';
        $pay->transacted_by         =   \Auth::user()->id;
        $pay->balance               =   $balance;
        $pay->payment_mode          =   $request->payment_mode;
        $pay->notes                 =   $request->notes;
        $pay->branch_id             =   env('DEFAULT_BRANCH');
        $pay->save();
        $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->toDateString();

        if(intval(Carbon::parse($pay->due_date)->format('d')) >= 30){
            if(intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('d')) == 30){
                $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth();
            }
        }

        if(intval(Carbon::parse($pay->due_date)->format('d')) >= 28){
            if(intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('m')) == 2 && intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('d')) >= 28){
                $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth();
            }
        }

        $billing                    =   new Billing;
        $billing->user_id           =   $subscription->user_id;
        $billing->plan_id           =   $subscription->plan_id;
        $billing->subscription_id   =   $subscription->id;
        $billing->amount_due        =   $total_amount_due;
        $billing->original_amount   =   Plan::find($subscription->plan_id)->price;
        $billing->prev_balance      =   $balance;
        $billing->due_date          =   $due_date;
        $billing->balance           =   $total_amount_due;
        $billing->status            =   'unpaid';
        $billing->reference_number  =   $subscription->subscription_id;
        $billing->branch_id         =   env('DEFAULT_BRANCH');
        $billing->save();

        $data               =   new DataHistory;
        $data->type         =   'payment';
        $data->description  =   'Billing update payment';
        $data->new_data     =   json_encode($pay);
        $data->prev_data    =   json_encode($pay1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('billing/view/'.$pay->id)->withSuccess('Billing updated successfully.');
    }

    public function billingStatement($id)
    {
        $id             =   decrypt($id);
        $billing        =   Billing::find($id);
        $subscription   =   $billing->subscription;

        return view('billing.public_billing_statement', compact('billing', 'subscription'));
    }

    function trackBilling(Request $request) 
    {
        try {
            info($request->accountNumber);
            
            $request->validate([
                'accountNumber' => 'required',
            ]);

            $subscription = Subscription::with(['plan', 'branch', 'user'])
            ->where('subscription_id', $request->accountNumber)
            ->where('status', 'active')
            ->first();

            if (!$subscription) {
                return response()->json([
                    'success' => false,
                    'message' => 'Subscription not found.',
                ], 404); // HTTP 404 Not Found
            }

            $billing        =   null;
            $billings       =   null;

            if($subscription){
                $billing    =   Billing::where('subscription_id', $subscription->id)->where('status', 'unpaid')->first();
                $billings   =   Billing::where('subscription_id', $subscription->id)->where('status', '!=', 'unpaid')->get();
            }

            if($subscription){
                return response()->json([
                    'success'           => true,
                    'message'           => 'Subscription found.',
                    'subscription'      =>  $subscription,
                    'current_billing'   =>  $billing,
                    'billings'          =>  $billings,
                ], 200);
            }
        } catch (\Exception $e) {
            Log::info($e);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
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

        return view('invoice.index', compact('billing', 'subscription', 'url'));
    }


    public function receipt($id)
    {
        $billing = Billing::with('transactor')->find($id);

        if (!$billing || $billing->status !== 'paid') {
            return redirect('/')->withError('Failed to process your payment.');
        }

        $subscription = Subscription::find($billing->subscription_id);
        return view('layouts.invoice.receipt.index', compact('billing', 'subscription'));
    }

    public function webhook(Request $request){

        if($request->status === 'PENDING'){
            return response()->json('Pending');
        }

        if($request->status === 'EXPIRED'){
            return response()->json('Expired');
        }

        if($request->status != 'PAID'){
            return response()->json('Unknown');
        }

        $id = (int) $request->external_id;  // Cast external_id to an integer (bigint is essentially an integer)
        $pay = Billing::find($id); // change to billing id?

        if(!$pay){
            return response()->json('Billing not found!');
        }

        if($pay->status == 'paid'){
            return response()->json('Paid');
        }

        if($pay->status == 'unpaid' && $request->status == 'PAID'){
            $pay1                       =   $pay;
            $subscription               =   Subscription::find($pay->subscription_id);

            $amountPaid                 =   $request->paid_amount;

            $created = Carbon::parse($request->created); // from JSON, like "2025-10-07T00:59:14.772Z"
            $dueDate = Carbon::parse($pay->due_date);
            $penalty = 0;

            $fee = 0;
            $vat = 0;
            $adminFees = 0;

            $method  = $request->payment_method;
            $channel = $request->payment_channel;
            $amount  = $request->paid_amount;

            if ($method === 'EWALLET') {

                if ($channel === 'PAYMAYA') {
                    $fee = $amount * 0.018; // 1.80%
                } elseif ($channel === 'GCASH') {
                    $fee = $amount * 0.023; // 2.30%
                } else {
                    $fee = $amount * 0.02; // 2.00%
                }

            } elseif ($method === 'QR_CODE') {

                $fee = ($amount <= 1071) ? 15 : $amount * 0.014; // 1.40% or ₱15

            } elseif ($method === 'CREDIT_CARD') {

                $fee = ($amount * 0.032) + 10; // 3.20% + ₱10

            } elseif ($method === 'DIRECT_DEBIT') {

                $fee = ($amount <= 1500) ? 15 : $amount * 0.01; // 1% or ₱15

            } else {

                $fee = 20.00; // fallback/default fee
            }

            $vat = $fee * 0.12;
            $adminFees = $fee + $vat;

            try {

                if ($created->gt($dueDate) && $created->diffInDays($dueDate) >= 9 && $pay->is_penalty_paid == false) {
                    $penalty = 100;
                    $cashflow                   =   new CashFlow;
                    $cashflow->transacted_by    =   1; // make  user for xendit
                    $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for penalty to acct #'. $subscription->subscription_id;
                    $cashflow->type             =   'in';
                    $cashflow->reference_number =   strtoupper(Str::random(10));
                    $cashflow->date             =   Carbon::parse($request->paid_at);
                    $cashflow->debit_amount     =   $penalty;
                    $cashflow->billing_id       =   $pay->id;
                    $cashflow->subscription_id  =   $subscription->id;
                    $cashflow->user_id          =   $subscription->user->id;
                    $cashflow->payment_mode     =   $request->payment_method . " - " . $request->payment_channel;
                    $cashflow->notes            =   'xendit ref#' . $request->id;
                    $cashflow->branch_id        =   $pay->branch_id;
                    $cashflow->save();
                    $amountPaid -= $penalty;
                }

                $partial_balance            =   $amountPaid;
                $balance                    =   $pay->amount_due - $amountPaid;
                $total_amount_due           =   $balance + Plan::find($subscription->plan_id)->price;
        
                $pay->amount_paid           =   $request->paid_amount;
                $pay->penalty               =   $penalty;
                if ($penalty && $pay->is_penalty_paid == false) {
                    $pay->is_penalty_paid   = 1;
                }
                $pay->payment_date          =   Carbon::parse($request->created);
                $pay->status                =   'paid';
                $pay->transacted_by         =   1;
                $pay->balance               =   $balance;
                $pay->payment_mode          =   $request->payment_method . " - " . $request->payment_channel;
                $pay->notes                 =   $request->id;
                $pay->branch_id             =   $pay->branch_id;
                $pay->save();

                $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->toDateString();

                if(intval(Carbon::parse($pay->due_date)->format('d')) >= 30){
                    if(intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('d')) == 30){
                        $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth();
                    }
                }

                if(intval(Carbon::parse($pay->due_date)->format('d')) >= 28){
                    if(intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('m')) == 2 && intval(Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth()->format('d')) >= 28){
                        $due_date   =   Carbon::parse($pay->due_date)->addMonths(1)->endOfMonth();
                    }
                }

                $billing                    =   new Billing;
                $billing->user_id           =   $subscription->user_id;
                $billing->plan_id           =   $subscription->plan_id;
                $billing->subscription_id   =   $subscription->id;
                $billing->amount_due        =   $total_amount_due;
                $billing->original_amount   =   Plan::find($subscription->plan_id)->price;
                $billing->prev_balance      =   $balance;
                $billing->due_date          =   $due_date;
                $billing->balance           =   $total_amount_due;
                $billing->status            =   'unpaid';
                $billing->reference_number  =   $subscription->subscription_id;
                $billing->branch_id         =   $pay->branch_id;
                $billing->save();
        
                $data               =   new DataHistory;
                $data->type         =   'payment';
                $data->description  =   'Billing payment';
                $data->new_data     =   json_encode($pay);
                $data->prev_data    =   json_encode($pay1);
                $data->user_id      =   1;
                $data->branch_id    =   $pay->branch_id;
                $data->save();
        
                $cashflow                   =   new CashFlow;
                $cashflow->transacted_by    =   1;
                $cashflow->details          =   'Payment from ' . $subscription->user->name . ' for subscription #'. $subscription->subscription_id;
                $cashflow->type             =   'in';
                $cashflow->reference_number =   strtoupper(Str::random(10));
                $cashflow->date             =   Carbon::parse($request->paid_at);
                $cashflow->debit_amount     =   $amountPaid;
                $cashflow->billing_id       =   $pay->id;
                $cashflow->subscription_id  =   $subscription->id;
                $cashflow->user_id          =   $subscription->user->id;
                $cashflow->payment_mode     =   $request->payment_method . " - " . $request->payment_channel;
                $cashflow->notes            =   'xendit ref#' . $request->id;
                $cashflow->branch_id        =   $pay->branch_id;
                $cashflow->save();
                
                $mobileNumber   =   $subscription->user->mobile_number;
                $message        =   "Hi " . $subscription->user->name . "! We've received your payment of PHP" . $request->paid_amount ." for the Acct# " . $subscription->subscription_id . ". Thank you!";
                SendSmsJob::dispatch($mobileNumber, $message, $pay->id, $pay->user_id, $pay->subscription_id , $pay->branch_id ,'payment confirmation', 'KZBU_BILL');
                $email = $subscription->user->email;

                if ($email) {
                    Mail::to($email)->queue(
                        new PaymentConfirmationMail(
                            Carbon::parse($pay->due_date)->subMonths(1)->format('F'),//month
                            $pay->subscription->subscription_id,//account number
                            $pay->subscription->user->name,//account name
                            $subscription->plan->name,//plan name
                            1, // transacted_by
                            Carbon::parse($pay->due_date)->format('F d, Y'),//due date
                            $pay->payment_mode,//payment mode
                            Carbon::now()->format('F d, Y'), //payment date
                            $pay->prev_balance,// previous balance
                            number_format($pay->original_amount, 2),// original amount
                            number_format($pay->amount_due, 2),// amount due
                            number_format($pay->discount, 2),// discount
                            number_format($pay->penalty, 2),// penalty
                            number_format($pay->amount_paid, 2),// amount paid
                            number_format($pay->balance, 2), //balance
                            Carbon::parse($pay->due_date)->subMonths(1)->format('F d, Y') . ' - ' . Carbon::parse($pay->due_date)->format('F d, Y'), // billing_period 
                        )
                    );
                }

                $pay->discount              =   $adminFees;
                $pay->save();

                // if($billing->branch_id == 1){

                //     $printed             =   Raffle::where('subscription_id', $subscription->id)->get();
    
                //     if($printed->isEmpty()){
                //         $raffle                     =   new Raffle;
                //         $raffle->raffle_number      =   now()->format('md') . '-' . rand(10000, 99999);
                //         $raffle->subscription_id    =   $subscription->id;
                //         $raffle->user_id            =   $subscription->user_id;
                //         $raffle->date_generated     =   \Carbon\Carbon::now();
                //         $raffle->save(); 

                //     }
                // }

                
            } catch (\Exception $e) {
                Log::error('Webhook processing failed: ' . $e->getMessage());
                Log::error($e->getTraceAsString());

                return response()->json(['status' => 'error', 'message' => 'Webhook processing failed',]);
            }
        }
        return response()->json(['status' => 'success', 'data' => $pay], 200);
    }

}
