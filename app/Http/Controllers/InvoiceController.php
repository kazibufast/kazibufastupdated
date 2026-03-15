<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Services\XenditService;
use App\Jobs\SendSmsJob;
use App\Mail\PaymentConfirmationMail;
use Illuminate\Support\Facades\Mail;
use App\Models\CashFlow;
use App\Models\Billing;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\DataHistory;
use App\Models\Invoice;
use App\Models\Raffle;


class InvoiceController extends Controller
{
    public function getInvoices(){
        $params = '';
        $service = new XenditService();
        $response = $service->getInvoices($params);

        return response()->json($response);
    }

    public function getInvoice($id){
        $params = $id;
        $service = new XenditService();
        $response = $service->getInvoice($params);

        return $response;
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

        if($request->status === 'SETTLED'){
            return response()->json('Settled');
        }

        $id = (int) $request->external_id;  // Cast external_id to an integer (bigint is essentially an integer)
        $pay = Billing::find($id); // change to billing id?

        if(!$pay){
            return response()->json('Billing not found!');
        }

        if($pay->status == 'paid'){
            return response()->json('Paid');
        }

        $invoice                    =  new Invoice;
        $invoice->billing_id        =  $pay->id;
        $invoice->branch_id         =  $pay->branch_id;
        $invoice->subscription_id   =  $pay->subscription_id;
        $invoice->invoice_id        =  $request->id;
        $invoice->data              =  json_encode($request->all());
        $invoice->status            =  $request->status;
        $invoice->payment_method    =  $request->payment_method;
        $invoice->payment_channel   =  $request->payment_channel;
        $invoice->amount            =  $request->paid_amount;
        $invoice->finalized_at      =  Carbon::parse($request->paid_at);
        $invoice->created_at_gateway=  Carbon::parse($request->created);
        $invoice->updated_at_gateway=  Carbon::parse($request->updated);
        $invoice->save();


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
                $billing->unique_id         =   Carbon::now()->format('ymd') . $pay->id;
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

                // if($pay->branch_id == 1){
                //     $raffle                     =   new Raffle;
                //     $raffle->raffle_number      =   now()->format('md') . '-' . rand(10000, 99999);
                //     $raffle->subscription_id    =   $subscription->id;
                //     $raffle->user_id            =   $subscription->user_id;
                //     $raffle->date_generated     =   \Carbon\Carbon::now();
                //     $raffle->save();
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
