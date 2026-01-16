<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuccessStory extends Model
{
    use HasFactory, SoftDeletes;

//todo complete it later in next version .
    protected $fillable = [
        'user_id',
        'text',
        'duration',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
