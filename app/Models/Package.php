<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Package extends Model
{
    use HasFactory, HasTranslations;
    protected $fillable = [
        'name',
        'image',
        'features',
        'duration',
        'old_price',
        'new_price',
        'messages_count',
        'is_free'
    ];
    public $translatable = ['name'];


    public function payments()
    {
        return $this->morphMany(UserPayment::class, 'model');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_package', 'package_id', 'user_id');
    }
}
