<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\SmsService;
use Illuminate\Support\Facades\DB;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $mobile_number;
    protected $message;
    protected $billing;
    protected $user;
    protected $subscription;
    protected $branch;
    protected $type;
    protected $from;


    public function __construct(
        $mobile_number,
        $message,
        $billing,
        $user,
        $subscription,
        $branch,
        $type,
        $from
    ) {
        $this->mobile_number = $mobile_number;
        $this->message      = $message;
        $this->billing      = $billing;
        $this->user         = $user;
        $this->subscription = $subscription;
        $this->branch       = $branch;
        $this->type         = $type;
        $this->from         = $from;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(SmsService $smsService)
    {
        try {
            $smsService->messages(
                $this->mobile_number,
                $this->message,
                $this->billing,
                $this->user,
                $this->subscription,
                $this->branch,
                $this->type,
                $this->from
            );
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage(), 1);
        }
    }
}
