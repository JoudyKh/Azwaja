<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdView extends Model
{
    use HasFactory;

    protected $fillable = [
        'advertisement_id',
        'ip',
        'user_id',
        'country',
        'geo_info',
        'finger_print',
        'type'
    ];

    public function getGeoInfoAttribute()
    {
        return json_decode($this->attributes['geo_info'], true);
    }
}
