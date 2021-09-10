<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Announcement;
use Carbon\Carbon;
use App\Models\Billing;
use App\Models\Plan;
use App\Models\SystemSetting;
use App\Mail\SendInvoiceMail;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        if(env('APP_ENV') == 'production'){
            try {
                $schedule->call(function () {
                    $announcement   =   Announcement::where('status', 'active')->first();

                    if($announcement->ended_date <= Carbon::now()->toDateTimeString()){
                        $announcement->status   =   'ended';
                        $announcement->save();
                    }

                })->hourly()->runInBackground();
            } catch (\Throwable $th) {
                echo 'Caught exception: ',  $e->getMessage(), "\n";
            }

            try {
                $schedule->call(function () {
                    $setting    =   SystemSetting::find(1);
                    $billings   =   Billing::whereHas('subscription')
                                                ->where('status', 'unpaid')
                                                ->where('due_date', Carbon::now()->addDays($setting->due_date_notification)->toDateString())
                                                ->get();
                    

                    foreach($billings as $billing){
                        $billing->statement_date    =   Carbon::now()->toDateString();
                        $billing->save();

                        if($billing->subscription){
                            if($billing->subscription->user){
                                if($billing->subscription->user->email){
                                    if(env('APP_ENV') == 'production'){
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
                    
                    $billing_dues   =   Billing::whereHas('subscription')
                                                ->where('status', 'unpaid')
                                                ->where('due_date', Carbon::now()->subDays(40)->toDateString())
                                                ->get();

                    foreach(billing_dues as $past){
                        $past->no_payment_date  =   Carbon::now()->toDateString();
                        $past->status           =   'no_payment';   
                        $past->save();

                        $due_date   =   Carbon::parse($past->due_date)->addMonths(1)->toDateString();

                        if(intval(Carbon::parse($past->due_date)->format('d')) >= 30){
                            if(intval(Carbon::parse($past->due_date)->addMonths(1)->endOfMonth()->format('d')) == 30){
                                $due_date   =   Carbon::parse($past->due_date)->addMonths(1)->endOfMonth();
                            }
                        }

                        if(intval(Carbon::parse($past->due_date)->format('d')) >= 28){
                            if(intval(Carbon::parse($past->due_date)->addMonths(1)->endOfMonth()->format('m')) == 2 && intval(Carbon::parse($past->due_date)->addMonths(1)->endOfMonth()->format('d')) >= 28){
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
                    
                })->dailyAt('7:00')->runInBackground();
            } catch (\Throwable $th) {
                echo 'Caught exception: ',  $e->getMessage(), "\n";
            }
        }
    }


    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
