<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    use HasFactory;
    protected $fillable = [
        'country_id',
        'name',
        'phone_number',
        'email',
        'title',
        'message',
    ];

    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i'); 
    }


    public function country()
    {
        return $this->belongsTo(DropdownListItem::class, 'country_id');
    }}
