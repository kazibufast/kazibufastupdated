<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;
    
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id', 'id');
    }

    public function issuedBy() 
    {
        return $this->belongsTo(User::class, 'issued_by', 'id');
    }

    public function team() 
    {
        return $this->belongsTo(TechnicianTeam::class);
    }
}
