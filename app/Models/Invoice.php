<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;


    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function billing()
    {
        return $this->belongsTo(Branch::class);
    }
}
