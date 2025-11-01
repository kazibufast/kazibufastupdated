<?php

namespace App\Jobs;

use App\Models\Billing;
use App\Models\SmsLog;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;


class RecordSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $transid;
    protected string $status_code;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($transid, $status_code)
    {
        $this->transid = $transid;
        $this->status_code = $status_code;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $sms = SmsLog::where('trans_id', $this->transid)->first();

        if($sms){
            $statusMap = [
                1  => 'delivered',
                2  => 'undelivered',
                34 => 'expired',
                8  => 'successful',
                16 => 'rejected',
            ];

            $statusCode = (int) $this->status_code;
            $status     = $statusMap[$statusCode] ?? 'unknown';

            $sms->status = $status;
            $sms->save();
        }
    }
}
