<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class DropdownListItem extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected function asJson($value): bool|string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public $translatable = ['name'];

    protected $fillable = [
        'name',
        'icon',
        'type',
        'parent_item_id',
        'dropdown_list_id',
    ];
    protected $casts = [
        'created_at' => 'date:Y-m-d h:i a',
        'updated_at' => 'date:Y-m-d h:i a',
    ];

    public function dropdownList()
    {
        return $this->belongsTo(DropdownList::class);
    }
    public function users()
    {
        $columns = [
            'country_id',
            'nationality_id',
            'city_id',
            'marriage_status_id',
            'social_status_id',
            'skin_color_id',
            'physique_status_id',
            'religiosity_status_id',
            'prayer_status_id',
            'smoking_status_id',
            'beard_status_id',
            'hijab_status_id',
            'educational_level_id',
            'financial_status_id',
            'employment_status_id',
            'job_id',
            'monthly_income_range_id',
            'monthly_income_range_id',
            'health_status_id',
        ];
        $relation =  User::where($columns[0], $this->id);
        for ($i = 1; $i < count($columns); $i++) {
            $relation->orWhere($columns[$i], $this->id);
        }

        return $relation;
    }

    public function countryUsers()
    {
        return $this->hasMany(User::class, 'country_id');
    }
}
