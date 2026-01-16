<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdPosition extends Model
{
    use HasFactory;

    protected $fillable = [
        'advertisement_id',
        'name',
    ];
    protected $appends = [
        'display',
    ];

    public function ad()
    {
        return $this->belongsTo(Advertisement::class);
    }

    public function getDisplayAttribute()
    {
        return __('main.' . $this->attributes['name']);
    }
}
