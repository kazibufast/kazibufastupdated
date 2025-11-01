<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    protected $month;
    protected $account_number;
    protected $account_name;
    protected $plan;
    protected $payment_date;
    protected $billing_period;
    protected $payment_mode;
    protected $amount_due;
    protected $amount_paid;
    protected $balance;
    protected $transacted_by;
    protected $due_date;
    protected $prev_balance;
    protected $current_charges;
    protected $discount;
    protected $penalty;

    public function __construct($month, $account_number, $account_name, $plan, $transacted_by, $due_date, $payment_mode, $payment_date, $prev_balance, $current_charges, $amount_due, $discount, $penalty, $amount_paid, $balance, $billing_period )
    {
        $this->month                        =   $month;
        $this->account_number               =   $account_number;
        $this->account_name                 =   $account_name;
        $this->plan                         =   $plan;
        $this->transacted_by                =   $transacted_by;
        $this->due_date                     =   $due_date;
        $this->payment_mode                 =   $payment_mode;
        $this->payment_date                 =   $payment_date;
        $this->prev_balance                 =   $prev_balance;
        $this->current_charges              =   $current_charges;
        $this->amount_due                   =   $amount_due;
        $this->discount                     =   $discount;
        $this->penalty                      =   $penalty;
        $this->amount_paid                  =   $amount_paid;
        $this->balance                      =   $balance;
        $this->billing_period               =   $billing_period;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Payment Confirmation for Account #".$this->account_number)->view('mail.payment_confirmation', [
        'month'             =>$this->month,
        'account_number'    =>$this->account_number,
        'account_name'      =>$this->account_name,
        'plan'              =>$this->plan,
        'transacted_by'     =>$this->transacted_by,
        'due_date'          =>$this->due_date,
        'payment_mode'      =>$this->payment_mode,
        'payment_date'      =>$this->payment_date,
        'prev_balance'      =>$this->prev_balance,
        'current_charges'   =>$this->current_charges,
        'amount_due'        =>$this->amount_due,
        'discount'          =>$this->discount,
        'penalty'           =>$this->penalty,
        'amount_paid'       =>$this->amount_paid,
        'balance'           =>$this->balance,
        'billing_period'    =>$this->billing_period,
        ]);
    }
}
