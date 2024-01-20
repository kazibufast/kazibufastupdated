<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Announcement;
use Carbon\Carbon;

class AnnouncementExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'expiry:announcement';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update announcment status ended when expired.';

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
        $announcement   =   Announcement::where('status', 'active')->first();

        if ($announcement->ended_date <= Carbon::now()->toDateTimeString()) {
            $announcement->status   =   'ended';
            $announcement->save();
        }
    }
}
