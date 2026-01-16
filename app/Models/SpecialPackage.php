<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'dropdown_list_item_id',
        'gender'
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function dropdownListItem()
    {
        return $this->belongsTo(DropdownListItem::class);
    }
}
