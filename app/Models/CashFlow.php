<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashFlow extends Model
{
    use HasFactory, SoftDeletes;
    
    public function transactor()
    {
        return $this->belongsTo(User::class, 'transacted_by', 'id')->withTrashed();
    }
    
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function billing()
    {
        return $this->belongsTo(Billing::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

}
