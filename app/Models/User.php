<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Constants\Constants;
use App\Traits\HasFeature;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasFeature;

    protected $fillable = [
        'avatar_id',
        'username',
        'email',
        'country_id',
        'nationality_id',
        'city_id',
        'marriage_status_id',
        'social_status_id',
        'age',
        'children',
        'weight',
        'height',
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
        'own_props',
        'future_wife_props',
        'name',
        'phone_number',
        'gender',
        'role_id',
        'is_active',
        'password',
        'email_verified_at',
        'last_active_at',
        'facebook',
        'instagram',
        'twitter',
        'tiktok',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i');
    }


    protected $appends = ['images', 'has_profile_pic_privilege', 'is_caring', 'is_ignoring', 'is_online', 'registered_since', 'last_seen'];

    public function getIsOnlineAttribute()
    {
        return $this->attributes['last_active_at'] && $this->settings && $this->settings->display_online && Carbon::parse($this->attributes['last_active_at'])
            ->gte(Carbon::now()->subMinutes(Constants::ONLINE_MINUTES));
    }

    public function getRegisteredSinceAttribute()
    {
        $created_at = Carbon::parse($this->attributes['created_at']);
        return $created_at->diffForHumans(Carbon::now(), [
            'long' => true,
            'parts' => 2,
            'join' => true,
        ]);
    }

    public function getLastSeenAttribute()
    {
        $lastActiveAt = Carbon::parse($this->attributes['last_active_at']);
        $diffInMinutes = $lastActiveAt->diffInMinutes(Carbon::now());
        if ($diffInMinutes <= Constants::ONLINE_MINUTES) {
            return __('messages.now');
        }
        return $lastActiveAt->diffForHumans(Carbon::now(), [
            'long' => true,
            'parts' => 1,
            'join' => true,
        ]);
    }

    public function profileVisitors()
    {
        return $this->belongsToMany(User::class, 'user_visitor', 'visitor_id', 'user_id')
            ->withPivot(['created_at']);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function sentMessage(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id')
            ->where('messages.receiver_id', request()->user()->id);
    }

    public function receivedMessage(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id')
            ->where('messages.sender_id', request()->user()->id);
    }

    public function fcmTokens()
    {
        return $this->hasMany(UserFcmToken::class);
    }

    public function getImagesAttribute()
    {
        $currentUser = auth('sanctum')->user();
        $userPrivilege = $currentUser &&
            (
                in_array($currentUser->role->name, [Constants::ADMIN_ROLE, Constants::SUPER_ADMIN_ROLE])
                || $currentUser->id == $this->id
                || $this->profilePicturePrivilegeUsers()
                    ->where('users.id', $currentUser->id)->exists()

            );
        if ($userPrivilege) {
            $images = $this->images()->get();
            return count($images) > 0 ? $images : [];
        } else
            return [];
    }

    public function getHasProfilePicPrivilegeAttribute()
    {
        $currentUser = auth('sanctum')->user();
        $userPrivilege = $currentUser && $currentUser->profilePicturePrivilegeUsers()
            ->where('users.id', $this->id)->exists();
        return $userPrivilege;
    }

    public function images()
    {
        return $this->hasMany(UserImage::class);
    }

    public function settings()
    {
        return $this->hasOne(UserSetting::class);
    }

    // who can see my profile pic
    public function profilePicturePrivilegeUsers()
    {
        return $this->belongsToMany(User::class, 'photo_privileges', 'image_owner', 'privilege_user')
            ->withPivot(['created_at']);
    }

    // who allowed me to see his profile pic
    public function usersWithAllowedProfilePictures()
    {
        return $this->belongsToMany(User::class, 'photo_privileges', 'privilege_user', 'image_owner')
            ->withPivot(['created_at']);
    }


    public function country()
    {
        return $this->belongsTo(DropdownListItem::class, 'country_id');
    }

    public function job()
    {
        return $this->belongsTo(DropdownListItem::class, 'job_id');
    }

    public function nationality()
    {
        return $this->belongsTo(DropdownListItem::class, 'nationality_id');
    }

    public function city()
    {
        return $this->belongsTo(DropdownListItem::class, 'city_id');
    }

    public function marriageStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'marriage_status_id');
    }

    public function socialStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'social_status_id');
    }

    public function skinColor()
    {
        return $this->belongsTo(DropdownListItem::class, 'skin_color_id');
    }

    public function physiqueStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'physique_status_id');
    }

    public function religiosityStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'religiosity_status_id');
    }

    public function prayerStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'prayer_status_id');
    }

    public function smokingStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'smoking_status_id');
    }

    public function beardStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'beard_status_id');
    }

    public function hijabStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'hijab_status_id');
    }

    public function educationalLevel()
    {
        return $this->belongsTo(DropdownListItem::class, 'educational_level_id');
    }

    public function financialStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'financial_status_id');
    }

    public function employmentStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'employment_status_id');
    }

    public function monthlyIncomeRange()
    {
        return $this->belongsTo(DropdownListItem::class, 'monthly_income_range_id');
    }

    public function healthStatus()
    {
        return $this->belongsTo(DropdownListItem::class, 'health_status_id');
    }


    public function getIsCaringAttribute()
    {
        $currentUser = auth('sanctum')->user();
        return $this->hasOne(Care::class, 'cared_id', 'id')
            ->where('caring_id', $currentUser->id ?? null)->exists();
    }

    public function getIsIgnoringAttribute()
    {
        $currentUser = auth('sanctum')->user();
        return $this->hasOne(Ignore::class, 'ignored_id', 'id')
            ->where('ignoring_id', $currentUser->id ?? null)->exists();
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }


    public function counterReports(): HasMany
    {
        return $this->hasMany(Report::class, 'accused_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reported_by');
    }


    public function caredUsers()
    {
        return $this->belongsToMany(User::class, 'cares', 'caring_id', 'cared_id')
            ->whereNull('cares.deleted_at')
            ->withPivot(['created_at']);
    }

    public function caredByMeUsers()
    {
        return $this->belongsToMany(User::class, 'cares', 'cared_id', 'caring_id')
            ->whereNull('cares.deleted_at')
            ->withPivot(['created_at']);
    }

    public function ignoredByMeUsers()
    {
        return $this->belongsToMany(User::class, 'ignores', 'ignored_id', 'ignoring_id')
            ->whereNull('ignores.deleted_at')
            ->withPivot(['created_at']);
    }

    // users that have ignored me
    public function ignoringUsers()
    {
        return $this->belongsToMany(User::class, 'ignores', 'ignoring_id', 'ignored_id')
            ->whereNull('ignores.deleted_at')
            ->withPivot(['created_at']);
    }



    public function packages()
    {
        return $this->belongsToMany(Package::class, 'user_package',
         'user_id', 'package_id')->withPivot(["id","messages_count","used_messages","created_at","active_until"]);
    }
    
}
