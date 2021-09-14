<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BillingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                            =>  $this->id,
            'user'                          =>  $this->user ? new UserResource($this->user) : null,
            'plan'                          =>  $this->plan ? new PlanResource($this->plan) : null,
            'subscription'                  =>  $this->subscription ? new SubscriptionResource($this->subscription) : null,
            'transactor'                    =>  $this->transactor ? new UserResource($this->transactor) : null,
            'reference_number'              =>  $this->reference_number,
            'transaction_number'            =>  $this->transaction_number,
            'due_date'                      =>  $this->due_date ? \Carbon\Carbon::parse($this->due_date)->format('F d, Y') : null,
            'payment_date'                  =>  $this->payment_date ? \Carbon\Carbon::parse($this->payment_date)->format('F d, Y') : null,
            'statement_date'                =>  $this->statement_date ? \Carbon\Carbon::parse($this->statement_date)->format('F d, Y') : null,
            'no_payment_date'               =>  $this->no_payment_date ? \Carbon\Carbon::parse($this->no_payment_date)->format('F d, Y') : null,
            'amount_due'                    =>  $this->amount_due,
            'amount_paid'                   =>  $this->amount_paid,
            'balance'                       =>  $this->balance,
            'original_amount'               =>  $this->original_amount,
            'prev_balance'                  =>  $this->prev_balance,
            'status'                        =>  $this->status,
            'remarks'                       =>  $this->remarks,
            'payment_mode'                  =>  $this->payment_mode,
            'notes'                         =>  $this->notes,
            'amount_due_formatted'          =>  number_format($this->amount_due, 2),
            'amount_paid_formatted'         =>  number_format($this->amount_paid, 2),
            'balance_formatted'             =>  number_format($this->balance, 2),
            'original_amount_formatted'     =>  number_format($this->original_amount, 2),
            'prev_balance_formatted'        =>  number_format($this->prev_balance, 2),
            'branch'                        =>  new BranchResource($this->branch)
        ];
    }
}
