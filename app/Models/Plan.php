<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use HasFactory, SoftDeletes;

    public function adder()
    {
        return $this->belongsTo(User::class, 'added_by', 'id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
