<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Billing extends Model
{
    use HasFactory, SoftDeletes;
    
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function transactor()
    {
        return $this->belongsTo(User::class, 'transacted_by', 'id')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
