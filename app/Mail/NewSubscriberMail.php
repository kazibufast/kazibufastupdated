<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewSubscriberMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $account_number;
    protected $account_name;
    protected $plan;
    protected $application_date;
    
    public function __construct($account_number, $account_name, $plan, $application_date)
    {
        $this->account_number   =   $account_number;
        $this->account_name     =   $account_name;
        $this->plan             =   $plan;
        $this->application_date =   $application_date;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Welcome to KazibuFast! Subscriber #". $this->account_number)->view('mail.new_subscriber', [
            'account_number'    =>  $this->account_number,
            'account_name'      =>  $this->account_name,
            'plan'              =>  $this->plan,
            'application_date'  =>  $this->application_date,
        ]);
    }
}
