<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Billing;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\DataHistory;
use App\Models\CashFlow;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BillingController extends Controller
{
    public function index()
    {
        $billings   =   Billing::where('status', 'unpaid')->orderBy('due_date', 'asc')->get();

        return view('billing.index', compact('billings'));
    }

    public function payView($id)
    {
        $billing    =   Billing::find($id);
        $subscription   =   Subscription::find($billing->subscription_id);

        return view('billing.pay', compact('billing', 'subscription'));
    }

    public function submitPayment(Request $request, $id)
    {
        $this->validate($request, [
            'payment'       =>  'required',
            'payment_date'  =>  'required'
        ]);

        $pay                        =   Billing::find($id);
        $pay1                       =   $pay;
        $subscription               =   Subscription::find($pay->subscription_id);

        $balance                    =   $pay->amount_due - $request->payment;
        $total_amount_due           =   $balance + Plan::find($subscription->plan_id)->price;

        $pay->amount_paid           =   $request->payment;
        $pay->payment_date          =   $request->payment_date;
        $pay->status                =   'paid';
        $pay->transacted_by         =   \Auth::user()->id;
        $pay->balance               =   $balance;
        $pay->save();

        $billing                    =   new Billing;
        $billing->user_id           =   $subscription->user_id;
        $billing->plan_id           =   $subscription->plan_id;
        $billing->subscription_id   =   $subscription->id;
        $billing->amount_due        =   $total_amount_due;
        $billing->original_amount   =   Plan::find($subscription->plan_id)->price;
        $billing->prev_balance      =   $balance;
        $billing->due_date          =   Carbon::parse($pay->due_date)->addMonths(1)->toDateString();
        $billing->balance           =   $total_amount_due;
        $billing->status            =   'unpaid';
        $billing->reference_number  =   $subscription->subscription_id;
        $billing->save();

        $data               =   new DataHistory;
        $data->type         =   'payment';
        $data->description  =   'Billing payment';
        $data->new_data     =   json_encode($pay);
        $data->prev_data    =   json_encode($pay1);
        $data->user_id      =   \Auth::user()->id;
        $data->save();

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
        $cashflow->save();

        return redirect('billing/view/'.$pay->id)->withSuccess('Billing paid successfully.');
    }

    public function view($id)
    {
        $billing        =   Billing::find($id);
        $subscription   =   Subscription::find($billing->subscription_id);

        return view('billing.view', compact('billing', 'subscription'));
    }
}
