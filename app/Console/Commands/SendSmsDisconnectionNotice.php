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
        ->whereDate('due_date', Carbon::now()->subDays(8)->toDateString())
        ->where('branch_id', env('DEFAULT_BRANCH'))
        ->get();    

        foreach ($billings as $billing) {
            if ($billing->subscription) {
                if ($billing->subscription->user) {
                    if ($billing->subscription->user->mobile_number) {
                        if (env('APP_ENV') == 'production') {
                            switch ($billing->branch_id) {
                                case 1:
                                    // TUBIGON
                                    $branchAssistance = "09505358971 / 09305401449";
                                    break;
                                case 2:
                                    // SAN MIGUEL
                                    $branchAssistance = "09469336004/09505358971/09305401449";
                                    break;
                                case 3:
                                    // TALIBON
                                    $branchAssistance = "09691112050/09636551918-Field/09305401449";
                                    break;
                                case 4:
                                    // GETAFE
                                    $branchAssistance = "09204839944 / 09305401449";
                                    break;
                                case 5:
                                    // CATIGBIAN
                                    $branchAssistance = "09505358971 / 09305401449";
                                    break;
                                case 6:
                                    // CPG
                                    $branchAssistance = "09691112050 / 09636551918 / 09305401449";
                                    break;
                                case 7:
                                    // MABINI
                                    $branchAssistance = "09750380315 / 09305401449";
                                    break;
                                case 8:
                                    // CARMEN
                                    $branchAssistance = "09104626865 / 09305401449";
                                    break;
                                case 9:
                                    // Trinidad
                                    $branchAssistance = "09194384068 / 09305401449";
                                    break;
                                case 10:
                                    // Dauis
                                    $branchAssistance = "09097492028 / 09305401449";
                                    break;
                                case 11:
                                    // Dauis
                                    $branchAssistance = "09097492028 / 09305401449";
                                    break;
                                case 12:
                                    // Beunavista
                                    $branchAssistance = "09505358971 / 09305401449";
                                    break;
                                case 13:
                                    // Tagbilaran
                                    $branchAssistance = "09178918925";
                                    break;
                                case 17:
                                    // Calape
                                    $branchAssistance = "09505358971 / 09305401449";
                                    break;
                                case 18:
                                    // Jagna
                                    $branchAssistance = "09505358971 / 09305401449";
                                    break;
                                case 19:
                                    // Inabanga
                                    $branchAssistance = "09686955856";
                                    break;
                                default:
                                    break;
                            }

                            $mobileNumber = $billing->subscription->user->mobile_number;
                            $name = $billing->subscription->user->name;
                            $message = "Hi $name! Your account is temporarily suspended due to an unpaid balance. Please settle it ASAP to resume your internet service. If you’ve already paid, call $branchAssistance. Thank you!";
                            // $message = "Hi $name! Please be advised that your account has been temporary suspended due to unpaid balance. Please settle immediately to continue your internet service. If payment has been made ,kindly inform us. Thank you.";
                            SendSmsJob::dispatch($mobileNumber, $message);
                        }
                    }
                }
            }
        }
    }
}
