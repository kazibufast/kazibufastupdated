<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'id'                =>  $this->id,
            'name'              =>  $this->name,
            'username'          =>  $this->username,
            'address'           =>  $this->address, 
            'full_address'      =>  $this->street . ', ' . $this->barangay . ', ' . $this->town . ', ' . $this->province,
            'street'            =>  $this->street,
            'barangay'          =>  $this->barangay,
            'town'              =>  $this->town,
            'province'          =>  $this->province,
            'mobile_number'     =>  $this->mobile_number,
            'email'             =>  $this->email,
            'status'            =>  $this->status,
            'user_type'         =>  $this->user_type,
            'registration_date' =>  \Carbon\Carbon::parse($this->registration_date)->format('F d, Y'),
            'added_by'          =>  $this->adder ? new UserResource($this->adder) : null,
            'referred_by'       =>  $this->referral ? new UserResource($this->referral) : null,
            'approved_by'       =>  $this->approver ? new UserResource($this->approver) : null,
            'approved_date'     =>  $this->approval_date ? \Carbon\Carbon::parse($this->approval_date)->format('F d, Y') : null,
            'branch'            =>  new BranchResource($this->branch)
        ];
    }
}
