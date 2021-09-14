<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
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
            'description'       =>  $this->description,
            'price'             =>  $this->price,
            'price_formatted'   =>  number_format($this->price, 2),
            'added_by'          =>  $this->adder ? new UserResource($this->adder) : null,
            'status'            =>  $this->status,
            'branch'            =>  new BranchResource($this->branch)
        ];
    }
}
