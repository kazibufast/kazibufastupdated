<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'billing_id',
        'client_id',
        'branch_id',
        'subscription_id',
        'status',
        'type',
        'date',
        'credit_count',
        'mobile_number',
        'trans_id',
        'message'
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function billing()
    {
        return $this->belongsTo(Billing::class);
    }
}
