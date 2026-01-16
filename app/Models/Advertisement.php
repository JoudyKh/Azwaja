<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Advertisement extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected function asJson($value): bool|string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public $translatable = [
        'file',
        'text',
    ];

    protected $fillable = [
        'file',
        'type',
        'link',
        'text',
        'from_age',
        'to_age',
    ];

    public function countries()
    {
        return $this->belongsToMany(
            DropdownListItem::class,
            'advertisement_country',
            'advertisement_id',
            'country_id'
        );
    }

    public function views()
    {
        return $this->hasMany(AdView::class);
    }

    public function clicks()
    {
        return $this->hasMany(AdView::class)->where('type', Constants::SITE_ADS_CLICKS);
    }

    public function positions()
    {
        return $this->hasMany(AdPosition::class);
    }
}
