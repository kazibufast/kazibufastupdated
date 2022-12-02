<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TextBlastMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'text_blast_id',
        'user_id',
        'status',
        'branch_id'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function textBlast()
    {
        return $this->belongsTo(TextBlast::class);
    }
}
