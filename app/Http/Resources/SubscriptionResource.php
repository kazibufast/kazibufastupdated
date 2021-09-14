<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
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
            'id'                    =>  $this->id,
            'subscription_id'       =>  $this->subscription_id,
            'user'                  =>  $this->user ? new UserResource($this->user) : null,
            'plan'                  =>  $this->plan ? new PlanResource($this->plan) : null,
            'transaction_date'      =>  $this->transaction_date ? \Carbon\Carbon::parse($this->transaction_date)->format('F d, Y') : null,
            'installed_date'        =>  $this->installed_date ? \Carbon\Carbon::parse($this->installed_date)->format('F d, Y') : null,
            'start_date'            =>  $this->start_date ? \Carbon\Carbon::parse($this->start_date)->format('F d, Y') : null,
            'end_date'              =>  $this->end_date ? \Carbon\Carbon::parse($this->end_date)->format('F d, Y') : null,
            'status'                =>  ucfirst($this->status),
            'has_payment'           =>  $this->has_payment,
            'added_by'              =>  $this->adder ? new UserResource($this->adder) : null,
            'referred_by'           =>  $this->referral ? new UserResource($this->referral) : null,
            'approved_by'           =>  $this->approver ? new UserResource($this->approver) : null,
            'approved_date'         =>  $this->approval_date ? \Carbon\Carbon::parse($this->approval_date)->format('F d, Y') : null,
            'installation_address'  =>  $this->installation_address,
            'job_order'             =>  $this->job_order ? new JobOrderResource($this->job_order) : null,
            'billings'              =>  BillingResource::collection($this->billing),
            'branch'                =>  new BranchResource($this->branch)
        ];
    }
}
