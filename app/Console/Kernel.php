<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Announcement;
use Carbon\Carbon;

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
