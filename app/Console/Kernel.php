<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Announcement;
use Carbon\Carbon;
use App\Models\Billing;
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
                    $billings   =   Billing::where('status', 'unpaid')
                                                ->where('due_date', '>', Carbon::parse('2020-05-31')->toDateString())
                                                ->where('due_date', '<=', Carbon::now()->subDays($setting->due_date_notification)->toDateString())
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
