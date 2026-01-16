<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class FaqsSection extends Model
{
    use HasFactory,SoftDeletes , HasTranslations;
    protected function asJson($value): bool|string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }
    public $translatable = ['name','image'];

    protected $fillable = [
        'name',
        'type',
        'image',
    ];

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }
}
