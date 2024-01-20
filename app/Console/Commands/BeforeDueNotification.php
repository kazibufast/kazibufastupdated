<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Billing;
use App\Models\Plan;
use App\Models\SystemSetting;
use App\Mail\SendInvoiceMail;
use Illuminate\Support\Facades\Mail;

class BeforeDueNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notify:before_due';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notification to clients before or on the due date.';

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
        $setting    =   SystemSetting::find(1);
        $billings   =
        Billing::whereHas('subscription', function ($query) {
            return $query->where('status', 'active');
        })->where('status', 'unpaid')
            ->where('due_date', Carbon::now()->addDays($setting->due_date_notification)->toDateString())
            ->where('branch_id', env('DEFAULT_BRANCH'))
            ->get();


        foreach ($billings as $billing) {
            $billing->statement_date    =   Carbon::now()->toDateString();
            $billing->save();

            if ($billing->subscription) {
                if ($billing->subscription->user) {
                    if ($billing->subscription->user->email) {
                        if (env('APP_ENV') == 'production') {
                            Mail::to($billing->subscription->user->email)->queue(
                                new SendInvoiceMail(
                                    Carbon::parse($billing->due_date)->subMonths(1)->format('F'),
                                    $billing->subscription->subscription_id,
                                    $billing->subscription->user->name,
                                    Carbon::parse($billing->statement_date)->format('F d, Y'),
                                    number_format($billing->prev_balance, 2),
                                    number_format($billing->original_amount, 2),
                                    Carbon::parse($billing->due_date)->format('F d, Y'),
                                    number_format($billing->amount_due, 2)
                                )
                            );
                        }
                    }
                }
            }
        }
    }
}
