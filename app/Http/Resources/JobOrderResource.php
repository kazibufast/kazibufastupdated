<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobOrderResource extends JsonResource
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
            'subscription'          =>  $this->subscription ? new SubscriptionResource($this->subscription) : null,
            'client'                =>  $this->client ? new UserResource($this->client) : null,
            'transaction_date'      =>  $this->transaction_date ? \Carbon\Carbon::parse($this->transaction_date)->format('F d, Y') : null,
            'for_installation_date' =>  $this->for_installation_date ? \Carbon\Carbon::parse($this->for_installation_date)->format('F d, Y') : null,
            'installed_date'        =>  $this->installed_date ? \Carbon\Carbon::parse($this->installed_date)->format('F d, Y') : null,
            'end_date'              =>  $this->end_date ? \Carbon\Carbon::parse($this->end_date)->format('F d, Y') : null,
            'activation_date'       =>  $this->activation_date ? \Carbon\Carbon::parse($this->activation_date)->format('F d, Y') : null,
            'type'                  =>  ucfirst($this->type),
            'lcp_no'                =>  $this->lcp_no,
            'nap_no'                =>  $this->nap_no,
            'port_no'               =>  $this->port_no,
            'span_no'               =>  $this->span_no,
            'olt_queue'             =>  $this->olt_queue,
            'device_use'            =>  $this->device_use,
            'ip_address'            =>  $this->ip_address,
            'pppoe_name'            =>  $this->pppoe_name,
            'remarks'               =>  $this->remarks,
            'status'                =>  ucfirst($this->status),
            'installed_by'          =>  $this->installed_by,
            'activator'             =>  $this->activator ? new UserResource($this->activator) : null,
            'branch'                =>  new BranchResource($this->branch)
        ];
    }
}
