<?php

namespace App\Services;

use App\Constants\Constants;
use Illuminate\Http\Request;

class UserService
{
    protected $user;

    public function __construct()
    {
        $this->user = auth('sanctum')->user();
    }

    public function filterUsersByPrivileges(&$users, ): void
    {
        if ($this->user && $this->user->role->name == Constants::USER_ROLE) {
            // chat allowed countries filter
            $settings = $this->user->settings;
            $allowedCountries = $settings->chat_allowed_countries;
            if ($allowedCountries == 'SAME_COUNTRY') {
                $users->where('country_id', $this->user->country_id);
            } elseif ($allowedCountries != 'ALL') {
                $users->whereIn('country_id', explode(',', $allowedCountries));
            }
            // chat allowed nationalities  filter
            $allowedNationalities = $settings->chat_allowed_nationalities;
            if ($allowedNationalities == 'SAME_NATIONALITY') {
                $users->where('nationality_id', $this->user->nationality_id);
            } elseif ($allowedNationalities != 'ALL') {
                $users->whereIn('nationality_id', explode(',', $allowedNationalities));
            }
            $users->whereNotIn('id', $this->user->ignoredByMeUsers()->pluck('users.id')->toArray());
        }
        // if (!$this->user) // guest mode
        $users->whereDoesntHave('role', function ($q) {
            $q->where('name', Constants::ADMIN_ROLE)
                ->orWhere('name', Constants::SUPER_ADMIN_ROLE);
        });
    }

    public function getResultGender($request)
    {
        
        return $this->user ?
            ($this->user->gender == Constants::MALE_GENDER ? Constants::FEMALE_GENDER : Constants::MALE_GENDER) : $request->gender;
    }

    public function filterUsersByRequest(Request $request, &$users): void
    {
        $resultGender = $this->getResultGender($request);

        if (isset($this->user)) {
            $users->orderByRaw
            ('(country_id = ?) DESC', [$this->user->country_id]);
        }

        if (!str_contains($request->url(), 'admin')) {
            $users->where('is_active', 1);
            if ($resultGender)
                $users->where('gender', $resultGender);
        } elseif (str_contains($request->url(), 'admin')) {
            if ($this->user) {
                if ($this->user->role->name != Constants::SUPER_ADMIN_ROLE) {
                    $users->where('gender', $this->user->gender);
                } elseif ($request->gender) {
                    $users->where('gender', $request->gender);
                }
            }
            $users->withCount('counterReports');
            if ($request->sort_by == 'counter_reports') {
                $users->orderBy('counter_reports_count', 'desc');
            }
        }


        if (request()->has('sort_by')) {
            $request->validate(
                [
                    'sort_by' => 'in:age,last_active_at,created_at,counter_reports'
                ]
            );
            if ($request->sort_by != 'counter_reports')
                $users->orderBy($request->sort_by, $request->sort_by == 'last_active_at' ? 'DESC' : 'ASC');
        }
        if (request()->has('nationality_id'))
            $users->whereIn('nationality_id', explode(',', request()->input('nationality_id')));
        if (request()->has('country_id'))
            $users->whereIn('country_id', explode(',', request()->input('country_id')));
        if (request()->has('city_id'))
            $users->whereIn('city_id', explode(',', request()->input('city_id')));
        if (request()->has('marriage_status_id'))
            $users->whereIn('marriage_status_id', explode(',', request()->input('marriage_status_id')));
        if (request()->has('social_status_id'))
            $users->whereIn('social_status_id', explode(',', request()->input('social_status_id')));

        if (request()->has('age'))
            $users->where('age', request()->input('age'));
        if (request()->has('age_more_than'))
            $users->where('age', '>=', request()->input('age_more_than'));
        if (request()->has('age_less_than'))
            $users->where('age', '<=', request()->input('age_less_than'));

        if (request()->has('weight_more_than'))
            $users->where('weight', '>=', request()->input('weight_more_than'));
        if (request()->has('weight_less_than'))
            $users->where('weight', '<=', request()->input('weight_less_than'));

        if (request()->has('height_more_than'))
            $users->where('height', '>=', request()->input('height_more_than'));
        if (request()->has('height_less_than'))
            $users->where('height', '<=', request()->input('height_less_than'));

        if (request()->has('skin_color_id'))
            $users->whereIn('skin_color_id', explode(',', request()->input('skin_color_id')));
        if (request()->has('children'))
            $users->where('children', request()->input('children'));
        if (request()->has('physique_status_id'))
            $users->whereIn('physique_status_id', explode(',', request()->input('physique_status_id')));
        if (request()->has('educational_level_id'))
            $users->whereIn('educational_level_id', explode(',', request()->input('educational_level_id')));
        if (request()->has('financial_status_id'))
            $users->whereIn('financial_status_id', explode(',', request()->input('financial_status_id')));

        if (request()->has('health_status_id') || request()->has('health_id'))
            $users->whereIn('health_status_id', explode(',', request()->input('health_status_id') ?? request()->input('health_id')));
        if (request()->has('religiosity_status_id'))
            $users->whereIn('religiosity_status_id', explode(',', request()->input('religiosity_status_id')));
        if (request()->has('hijab_status_id'))
            $users->whereIn('hijab_status_id', explode(',', request()->input('hijab_status_id')));
        if (request()->has('beard_status_id'))
            $users->whereIn('beard_status_id', explode(',', request()->input('beard_status_id')));

        if (request()->has('category')):
            if (request()->input('category') == 'new')
                $users->orderBy('created_at', 'DESC');
            elseif (request()->input('category') == 'active')
                $users->whereNotNull('last_active_at')->orderBy('created_at', 'DESC');
            elseif (request()->input('category') == 'online')
                $users->whereNotNull('last_active_at')->orderBy('created_at', 'DESC');
            elseif (request()->input('category') == 'health')
                $users->where('hijab_status_id', '!=', null)->orderBy('created_at', 'DESC');
        endif;
        if (request()->has('package_id'))
            $users->whereHas('packages', function ($q) use ($request) {
                $q->where('packages.id', $request->input('package_id'));
            });

        if ($request->search) {
            $users->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%$request->search%")
                    ->OrWhere('username', 'LIKE', "%$request->search%");
            });
        }
    }
}
