<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'display_online',
        'chat_allowed_countries',// ALL , SAME_COUNTRY, COMMA SEPARATED IDS
        'chat_allowed_nationalities',// ALL , SAME_NATIONALITY, COMMA SEPARATED IDS
        'mail_notify',//to set on /off
        'care_notify',//to set on /off
        'ignore_notify',//to set on /off
        'undo_ignore_notify',//to set on /off
        'visit_profile_notify',//to set on /off
        'new_messages_notify',//to set on /off
        'image_access_notify',//to set on /off
        'new_success_stories_notify',//to set on /off
    ];

    protected $casts = [
        'created_at' => 'date:Y-m-d h:i a',
        'updated_at' => 'date:Y-m-d h:i a',
    ];
}
