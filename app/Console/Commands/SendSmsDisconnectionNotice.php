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
    protected $signature = 'send_sms:disconnection_notice';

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
        ->whereDate('due_date', Carbon::now()->subDays(7)->toDateString())
        ->where('branch_id', env('DEFAULT_BRANCH'))
        ->get();    

        foreach ($billings as $billing) {
            if ($billing->subscription) {
                if ($billing->subscription->user) {
                    if ($billing->subscription->user->mobile_number) {
                        if (env('APP_ENV') == 'production') {
                            $mobileNumber = $billing->subscription->user->mobile_number;
                            $name = $billing->subscription->user->name;
                            // $amountDue = number_format($billing->amount_due, 2);
                            // $dueDate = Carbon::parse($billing->due_date)->format('F d, Y');
                            // $accountNo = $billing->subscription->subscription_id;

                            // switch ($billing->branch_id) {
                            //     case 1:
                            //         // TUBIGON
                            //         $branchGcashName = "BRAIEL TAPDASAN";
                            //         $branchGcash = "09505358971";
                            //         $branchAddress = "Brgy. Potohan(corner Cecile Enterprises), Tubigon";
                            //         $branchAssistance = "09505358971 or 09305401449";
                            //         break;
                            //     case 2:
                            //         // SAN MIGUEL
                            //         $branchGcashName = "BRAIEL TAPDASAN";
                            //         $branchGcash = "09505358971";
                            //         $branchAddress = "Poblacion, San Miguel, Bohol";
                            //         $branchAssistance = "09469336004/09505358971";
                            //         break;
                            //     case 3:
                            //         // TALIBON
                            //         $branchGcashName = "GREG NIÑO ALADEN AUZA";
                            //         $branchGcash = "09670140740";
                            //         $branchAddress = "Brgy. San Jose, Talibon, Bohol across Caltex Gas Station";
                            //         $branchAssistance = "09691112050/09636551918-Field";
                            //         break;
                            //     case 4:
                            //         // GETAFE
                            //         $branchGcashName = "JUREM MASAS";
                            //         $branchGcash = "09260886074";
                            //         $branchAddress = "Poblacion(beside FCB), Getafe, Bohol";
                            //         $branchAssistance = "09204839944/09190793568";
                            //         break;
                            //     case 5:
                            //         // CATIGBIAN
                            //         $branchGcashName = "BRAIEL TAPDASAN";
                            //         $branchGcash = "09505358971";
                            //         $branchAddress = "Brgy. Potohan(corner Cecile Enterprises), Tubigon";
                            //         $branchAssistance = "09505358971 or 09305401449";
                            //         break;
                            //     case 6:
                            //         // CPG
                            //         $branchGcashName = "VIA OCON";
                            //         $branchGcash = "09550661490";
                            //         $branchAddress = "Brgy. San Jose Pres. CPG. Bohol";
                            //         $branchAssistance = "09691112050/09636551918";
                            //         break;
                            //     case 7:
                            //             // CPG
                            //             $branchGcashName = "JOEY FELISILDA";
                            //             $branchGcash = "09190692725";
                            //             $branchAddress = "Poblacion 2, Mabini, Bohol";
                            //             $branchAssistance = "09750380315";
                            //             break;
                            //     default:
                            //         break;
                            // }
                            
                            $message = "Hi $name! Please be advised that your account has been temporary suspended due to unpaid balance. Please settle immediately to continue your internet service. If payment has been made ,kindly inform us. Thank you.";
                            SendSmsJob::dispatch($mobileNumber, $message);
                        }
                    }
                }
            }
        }
    }
}
