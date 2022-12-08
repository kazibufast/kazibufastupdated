<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Billing;
use App\Models\Plan;
use App\Models\SystemSetting;
use App\Mail\SendInvoiceMail;
use Carbon\Carbon;

class PastDueNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notify:past_due';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notification to clients after the due date.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $billing_dues   =   Billing::whereHas('subscription', function ($query) {
            return $query->where('status', 'active');
        })->where('status', 'unpaid')
            ->where('due_date', Carbon::now()->subDays(40)->toDateString())
            ->where('branch_id', env('DEFAULT_BRANCH'))
            ->get();

        foreach ($billing_dues as $past) {
            $past->no_payment_date  =   Carbon::now()->toDateString();
            $past->status           =   'no_payment';
            $past->save();

            $due_date   =   Carbon::parse($past->due_date)->addMonths(1)->toDateString();

            if (intval(Carbon::parse($past->due_date)->format('d')) >= 30) {
                if (intval(Carbon::parse($past->due_date)->addMonths(1)->endOfMonth()->format('d')) == 30) {
                    $due_date   =   Carbon::parse($past->due_date)->addMonths(1)->endOfMonth();
                }
            }

            if (intval(Carbon::parse($past->due_date)->format('d')) >= 28) {
                if (intval(Carbon::parse($past->due_date)->addMonths(1)->endOfMonth()->format('m')) == 2 && intval(Carbon::parse($past->due_date)->addMonths(1)->endOfMonth()->format('d')) >= 28) {
                    $due_date   =   Carbon::parse($past->due_date)->addMonths(1)->endOfMonth();
                }
            }

            $balance                    =   $past->amount_due;
            $total_amount_due           =   $balance + Plan::find($past->subscription->plan_id)->price;

            $billing                    =   new Billing;
            $billing->user_id           =   $past->subscription->user_id;
            $billing->plan_id           =   $past->subscription->plan_id;
            $billing->subscription_id   =   $past->subscription->id;
            $billing->amount_due        =   $total_amount_due;
            $billing->original_amount   =   Plan::find($past->subscription->plan_id)->price;
            $billing->prev_balance      =   $balance;
            $billing->due_date          =   $due_date;
            $billing->balance           =   $total_amount_due;
            $billing->status            =   'unpaid';
            $billing->reference_number  =   $past->subscription->subscription_id;
            $billing->save();
        }
    }
}
