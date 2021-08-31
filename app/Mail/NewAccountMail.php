<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewAccountMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $account_number;
    protected $account_name;
    protected $statement_date;
    protected $current;
    protected $due_date;
    protected $total;

    public function __construct($account_number, $account_name, $statement_date, $current, $due_date, $total)
    {
        $this->account_number   =   $account_number;
        $this->account_name     =   $account_name;
        $this->statement_date   =   $statement_date;
        $this->current          =   $current;
        $this->due_date         =   $due_date;
        $this->total            =   $total;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Welcome to KazibuFast! Your account billing is here for #". $this->account_number)->view('mail.new_account', [
            'account_number'    =>  $this->account_number,
            'account_name'      =>  $this->account_name,
            'statement_date'    =>  $this->statement_date,
            'current'           =>  $this->current,
            'due_date'          =>  $this->due_date,
            'total'             =>  $this->total,
        ]);
    }
}
