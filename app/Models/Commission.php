<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Commission extends Model
{
    use HasFactory, SoftDeletes;

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function adder()
    {
        return $this->belongsTo(User::class, 'added_by', 'id')->withTrashed();
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
