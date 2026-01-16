<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ignore extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ignoring_id',
        'ignored_id'
    ];



}
