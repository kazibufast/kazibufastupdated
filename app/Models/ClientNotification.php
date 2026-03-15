<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ClientNotification extends Model
{
    use HasFactory, SoftDeletes;

    public function user()
    {
        return $this->belongsTo(User::class)->withTashed();
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class)->withTashed();
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function created_by() 
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

}
