<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'key',
        'value',
        'remarks',
    ];    

    public function branch() 
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
}
