<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Spatie\Translatable\HasTranslations;

class DropdownList extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected function asJson($value): bool|string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public $translatable = ['display'];
    protected $fillable = [
        'name',
        'display',
    ];


    public function items()
    {
        return $this->hasMany(DropdownListItem::class);
    }


}
