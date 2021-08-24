<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendPasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $name;
    protected $email;
    protected $password;

    public function __construct($name, $email, $password)
    {
        $this->name     =   $name;
        $this->email    =   $email;
        $this->password =   $password;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("KazibuFast Networks Password Reset")->view('mail.password_reset', [
            'name'      =>  $this->name,
            'email'     =>  $this->email,
            'password'  =>  $this->password
        ]);
    }
}
