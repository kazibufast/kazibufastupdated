<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use HasFactory, SoftDeletes;

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class)->withTrashed();;
    }

    public function adder()
    {
        return $this->belongsTo(User::class, 'added_by', 'id')->withTrashed();
    }

    public function referral()
    {
        return $this->belongsTo(User::class, 'referred_by', 'id');
    }

    public function billing()
    {
        return $this->hasMany(Billing::class);
    }

    public function job_order()
    {
        return $this->hasOne(JobOrder::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id')->withTrashed();
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
