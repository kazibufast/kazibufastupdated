<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Billing;
use App\Models\Plan;
use App\Jobs\SendSmsJob;

class SmsBeforeDue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:before_due';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send sms notification to clients before or on the due date.';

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
        $billings   =   Billing::whereHas('subscription', function ($query) {
            return $query->where('status', 'active');
        })
            ->where('status', 'unpaid')
            ->where('due_date', Carbon::now()->addDays(5)->toDateString())
            ->where('branch_id', env('DEFAULT_BRANCH'))
            ->get();


        foreach ($billings as $billing) {
            if ($billing->subscription) {
                if ($billing->subscription->user) {
                    if ($billing->subscription->user->mobile_number) {
                        if (env('APP_ENV') == 'production') {
                            $mobileNumber = $billing->subscription->user->mobile_number;
                            $name = $billing->subscription->user->name;
                            $amountDue = number_format($billing->amount_due, 2);
                            $dueDate = Carbon::parse($billing->due_date)->format('F d, Y');
                            $accountNo = $billing->subscription->subscription_id;
                            $branchGcashName = env('BRANCH_GCASH_NAME');
                            $branchGcash = env('BRANCH_GCASH');
                            $branchAddress = env('BRANCH_ADDRESS');
                            $branchAssistance = env('BRANCH_ASSISTANCE');

                            $message = "Hi $name! A friendly reminder on your billing due date on $dueDate for Account $accountNo with the amount of $amountDue. Enjoy hassle-free payment using G-CASH: $branchGcashName - $branchGcash. You may pay also at our office in $branchAddress. If you need assistance please contact this number $branchAssistance. Thank you!";
                            SendSmsJob::dispatch($mobileNumber, $message);
                        }
                    }
                }
            }
        }
    }
}
