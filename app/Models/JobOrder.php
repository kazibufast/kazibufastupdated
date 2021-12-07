<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobOrder extends Model
{
    use HasFactory, SoftDeletes;

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function activator()
    {
        return $this->belongsTo(User::class, 'activated_by', 'id')->withTrashed();
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id', 'id')->withTrashed();
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

}
