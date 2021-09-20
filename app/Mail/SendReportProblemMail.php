<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendReportProblemMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $email;
    protected $mobile_number;
    protected $subject;
    protected $body;
    protected $ticket_number;
    protected $date;
    protected $subscription;
    protected $plan;
    protected $name;

    public function __construct($email, $mobile_number, $subject, $body, $ticket_number, $date, $subscription, $plan, $name)
    {
        $this->email            =   $email;
        $this->mobile_number    =   $mobile_number;
        $this->subject          =   $subject;
        $this->body             =   $body;
        $this->ticket_number    =   $ticket_number;
        $this->date             =   $date;
        $this->subscription     =   $subscription;
        $this->plan             =   $plan;
        $this->name             =   $name;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Ticket #". $this->ticket_number . ' - ' . $this->subject . ' - ' . $this->date)->view('mail.send_report_problem', [
            'email'             =>  $this->email,
            'mobile_number'     =>  $this->mobile_number,
            'subject'           =>  $this->subject,
            'body'              =>  $this->body,
            'ticket_number'     =>  $this->ticket_number,
            'date'              =>  $this->date,
            'subscription'      =>  $this->subscription,
            'plan'              =>  $this->plan,
            'name'              =>  $this->name,
        ]);
    }
}
