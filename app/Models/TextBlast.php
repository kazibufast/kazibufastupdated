<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TextBlast extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'message',
        'branch_id',
        'barangay',
        'added_by'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'added_by', 'id')->withTrashed();
    }

    public function messages()
    {
        return $this->hasMany(TextBlastMessage::class);
    }
}
