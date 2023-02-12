<?php

namespace App\Console\Commands;

use App\Jobs\SendSmsJob;
use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendSmsDisconnectionNotice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:disconnection_notice';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send sms notification to the client after 7 days of due date of billing';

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
        $billings = Billing::whereHas('subscription', function ($query) {
            return $query->where('status', 'active');
        })
        ->where('status', 'unpaid')
        ->whereDate('due_date', '<', Carbon::now()->subDays(7)->toDateString())
        ->where('branch_id', env('DEFAULT_BRANCH'))
        ->get();    

        foreach ($billings as $billing) {
            if ($billing->subscription) {
                if ($billing->subscription->user) {
                    if ($billing->subscription->user->mobile_number) {
                        if (env('APP_ENV') == 'production') {
                            $mobileNumber = $billing->subscription->user->mobile_number;
                            $name = $billing->subscription->user->name;
                            $message = "Hi $name! Please be advised that your account has been temporary suspended due to unpaid balance. Please settle immediately to continue your internet service. If payment has been made ,kindly inform us. Thank you.";
                            SendSmsJob::dispatch($mobileNumber, $message);
                        }
                    }
                }
            }
        }
    }
}
