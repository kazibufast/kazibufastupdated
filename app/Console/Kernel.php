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
        if(env('APP_ENV') == 'production' && env('MOVIDER_ENABLE') == 'true' && env('MOVIDER_CRON_SMS_ENABLE') == 'true'){
            $filePath = storage_path('logs/schedule.log');

            // $schedule->command('expiry:announcement')
            // ->hourly()
            // ->runInBackground()
            //     ->withoutOverlapping()
            //     ->appendOutputTo($filePath);

            // $schedule->command('notify:before_due')
            // ->dailyAt('7:00')
            // ->runInBackground()
            //     ->withoutOverlapping()
            //     ->appendOutputTo($filePath);

            // $schedule->command('notify:past_due')
            // ->dailyAt('7:30')
            //     ->runInBackground()
            //     ->withoutOverlapping()
            //     ->appendOutputTo($filePath);

            // $schedule->command('sms:before_due')
            //     ->dailyAt('1:00')
            //     ->runInBackground()
            //     ->withoutOverlapping()
            //     ->appendOutputTo($filePath);
            
            // $schedule->command('sms:on_due')
            //     ->dailyAt('1:30')
            //     ->runInBackground()
            //     ->withoutOverlapping()
            //     ->appendOutputTo($filePath);

            // $schedule->command('sms:disconnection_notice')
            //     ->dailyAt('2:00')
            //     ->runInBackground()
            //     ->withoutOverlapping()
            //     ->appendOutputTo($filePath);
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
