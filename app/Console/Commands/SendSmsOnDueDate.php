<?php

namespace App\Console\Commands;

use App\Jobs\SendSmsJob;
use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendSmsOnDueDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:on_due';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send sms notification to clients on their due date';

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
        ->where('branch_id', env('DEFAULT_BRANCH'))
        ->where('due_date', Carbon::now()->toDateString())
        ->get();

        info($billings);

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

                            switch ($billing->branch_id) {
                                case 1:
                                    // TUBIGON
                                    $branchGcashName = "BRAIEL TAPDASAN";
                                    $branchGcash = "09505358971";
                                    $branchAddress = "Brgy. Potohan(corner Cecile Enterprises), Tubigon";
                                    $branchAssistance = "09505358971 / 09305401449";
                                    break;
                                case 2:
                                    // SAN MIGUEL
                                    $branchGcashName = "BRAIEL TAPDASAN";
                                    $branchGcash = "09505358971";
                                    $branchAddress = "Poblacion, San Miguel, Bohol";
                                    $branchAssistance = "09469336004/09505358971/09305401449";
                                    break;
                                case 3:
                                    // TALIBON
                                    $branchGcashName = "GREG NIÑO ALADEN AUZA";
                                    $branchGcash = "09670140740";
                                    $branchAddress = "Brgy. San Jose, Talibon, Bohol across Caltex Gas Station";
                                    $branchAssistance = "09691112050/09636551918-Field/09305401449";
                                    break;
                                case 4:
                                    // GETAFE
                                    $branchGcashName = "JUREM MASAS";
                                    $branchGcash = "09260886074";
                                    $branchAddress = "Poblacion(beside FCB), Getafe, Bohol";
                                    $branchAssistance = "09204839944 / 09305401449";
                                    break;
                                case 5:
                                    // CATIGBIAN
                                    $branchGcashName = "BRAIEL TAPDASAN";
                                    $branchGcash = "09505358971";
                                    $branchAddress = "Brgy. Potohan(corner Cecile Enterprises), Tubigon";
                                    $branchAssistance = "09505358971 / 09305401449";
                                    break;
                                case 6:
                                    // CPG
                                    $branchGcashName = "VIA OCON";
                                    $branchGcash = "09550661490";
                                    $branchAddress = "Brgy. San Jose Pres. CPG. Bohol";
                                    $branchAssistance = "09691112050 / 09636551918 / 09305401449";
                                    break;
                                case 7:
                                    // MABINI
                                    $branchGcashName = "JOEY FELISILDA";
                                    $branchGcash = "09190692725";
                                    $branchAddress = "Poblacion 2, Mabini, Bohol";
                                    $branchAssistance = "09750380315 / 09305401449";
                                    break;
                                case 8:
                                    // CARMEN
                                    $branchGcashName = "Russel Dinoy";
                                    $branchGcash = "09101737965";
                                    $branchAddress = "Poblacion Sur, Carmen, Bohol";
                                    $branchAssistance = "09104626865 / 09305401449";
                                    break;
                                case 9:
                                    // Trinidad
                                    $branchGcashName = "Remberto Austria";
                                    $branchGcash = "09277305060";
                                    $branchAddress = "Sitio Tawid, Poblacion, Trinidad, Bohol";
                                    $branchAssistance = "09194384068 / 09305401449";
                                    break;
                                case 10:
                                    // Dauis
                                    $branchGcashName = "Mechelle Aparece";
                                    $branchGcash = "09097492028";
                                    $branchAddress = "Songculan, Dauis, Bohol";
                                    $branchAssistance = "09097492028 / 09305401449";
                                    break;
                                case 11:
                                    // Dauis
                                    $branchGcashName = "Mechelle Aparece";
                                    $branchGcash = "09097492028";
                                    $branchAddress = "Songculan, Dauis, Bohol";
                                    $branchAssistance = "09097492028 / 09305401449";
                                    break;
                                case 12:
                                    // Beunavista
                                    $branchGcashName = "Ma. Shiela Masas";
                                    $branchGcash = "09105514630";
                                    $branchAddress = "Brgy Cangawa, Buenavista";
                                    $branchAssistance = "09505358971 / 09305401449";
                                    break;
                                case 13:
                                    // Tagbilaran
                                    $branchGcashName = "June Ramon Duroy";
                                    $branchGcash = "09178918925";
                                    $branchAddress = "Tagbilaran City, Bohol";
                                    $branchAssistance = "09178918925";
                                    break;
                                case 17:
                                    // Calape
                                    $branchGcashName = "Frejie Mae Asoy";
                                    $branchGcash = "09505358971";
                                    $branchAddress = "Sitio Cubacob Purok 2, Bentig, Calape";
                                    $branchAssistance = "09505358971";
                                    break;
                                case 18:
                                    // Jagna
                                    $branchGcashName = "BRAIEL TAPDASAN";
                                    $branchGcash = "09505358971";
                                    $branchAddress = "Brgy. Potohan(corner Cecile Enterprises), Tubigon";
                                    $branchAssistance = "09505358971 / 09305401449";
                                    break;
                                case 19:
                                    // Inabanga
                                    $branchGcashName = "Flory Jhul Manliguez";
                                    $branchGcash = "09686955856";
                                    $branchAddress = "J&M BLDG 2nd Floor, Poblacion Inabanga";
                                    $branchAssistance = "09686955856";
                                    break;
                                default:
                                    break;
                            }

                            $message = "Hi $name! This is a reminder that your PHP$amountDue bill for Account $accountNo is due today, $dueDate. Pay easily via GCASH to $branchGcashName at $branchGcash or at our office in $branchAddress. For assistance, call $branchAssistance. Thank you!";

                            // if (env('DEFAULT_BRANCH') == 9) {
                            //     $message = "Hi $name! A friendly reminder on your billing that will be due today. For this bill, the amount to pay for Account $accountNo is PHP$amountDue. It's due on $dueDate .Enjoy hassle-free payment using G-CASH: $branchGcashName - $branchGcash. If you need assistance kindly chat our page Kazibufast Networks Trinidad. Thank you!";
                            
                            // } else {
                            //     $message = "Hi $name! A friendly reminder on your billing that will be due today. For this bill, the amount to pay for Account $accountNo is PHP$amountDue. It's due on $dueDate .Enjoy hassle-free payment using G-CASH: $branchGcashName - $branchGcash. You may pay also at our office in $branchAddress. If you need assistance please contact this number $branchAssistance. Thank you!";
                            
                            // }
                            
                            SendSmsJob::dispatch($mobileNumber, $message);
                        }
                    }
                }
            }
        }
    }
}
