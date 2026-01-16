<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class BlogSection extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;
    protected function asJson($value): bool|string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
    public $translatable = ['name'];

    protected $fillable = [
        'name',
    ];

    public function posts()
    {
        return $this->hasMany(BlogPost::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tags::class);
    }

}
