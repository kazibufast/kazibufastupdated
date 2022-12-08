<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Billing;
use Carbon\Carbon;
use App\Jobs\SendSmsJob;

class SmsDueTester extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $billing   =   Billing::whereHas('subscription', function ($query) {
            return $query->where('status', 'active');
        })
            ->where('status', 'unpaid')
            ->where('due_date', Carbon::now()->addDays(5)->toDateString())
            ->first();

        if ($billing->subscription) {
            if ($billing->subscription->user) {
                if ($billing->subscription->user->mobile_number) {


                    $mobileNumber = '09053042246';
                    $name = $billing->subscription->user->name;
                    $amountDue = number_format($billing->amount_due, 2);
                    $dueDate = Carbon::parse($billing->due_date)->format('F d, Y');

                    // $message1 = "Hi $name! A friendly reminder to your due payment amounting Php $amountDue. Kindly pay your billing on or before $dueDate to continue our services and avoid penalties. If payment has been made thru gcash and bank transfer ,kindly send a screenshot to our fb page or contact this number 09505358971 or 09305401449. Thank you!";
                    $message1 = "Hi $name! A friendly reminder to your due payment amounting Php $amountDue.";
                    $message2 = "For payment options:
                        Gcash Name: Braiel Tapdasan 
                        Gcash #: 09505358971
                        ----------------------------
                        Metrobank
                        Acct Name: Braiel Tapdasan
                        Acct #: 717 3 717 601824
                        ----------------------------
                        BDO
                        Acct name: Braiel Tapdasan
                        Acct #: 2950608546
                        ----------------------------
                        PNB
                        Acct name: Braiel Tapdasan
                        Acct #*: 306110115774
                        ------------------------------
                        You may pay at our new office in Brgy. Potohan( corner Cecile Enterprises, 1st House at the right side towards the seaside).";

                    SendSmsJob::dispatch($mobileNumber, $message1);
                    SendSmsJob::dispatch($mobileNumber, $message2);
                }
            }
        }
    }
}
