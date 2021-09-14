<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AnnouncementResource extends JsonResource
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
            'id'            =>  $this->id,
            'type'          =>  $this->type,
            'content'       =>  $this->content,
            'user'          =>  new UserResource($this->user),
            'status'        =>  ucfirst($this->status),
            'created_date'  =>  $this->created_date ? \Carbon\Carbon::parse($this->created_date)->format('F d, Y H:i A') : null,
            'ended_date'    =>  $this->ended_date ? \Carbon\Carbon::parse($this->ended_date)->format('F d, Y H:i A') : null,
            'branch'        =>  new BranchResource($this->branch)
        ];
    }
}
