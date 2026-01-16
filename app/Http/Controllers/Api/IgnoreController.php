<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserRecourse;
use App\Models\Care;
use App\Models\Ignore;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class IgnoreController extends Controller
{

    private $user;

    public function __construct(Request $request)
    {
        $this->middleware(function ($request, $next) {
            $this->user = User::find(request()->user()->id);

            return $next($request);
        });
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'ignored_id' => 'required|exists:users,id'
        ]);
        if ($request->ignored_id == $this->user->id) {
            return error('you can not ignore your self ');
        }

        // Checking if current user is caring on that user
        $care = Care::where('caring_id', $this->user->id)->where('cared_id', $request->ignored_id)->first();
        if ($care) $care->delete();

        $ignore = Ignore::firstOrCreate([
            'ignoring_id' => $this->user->id,
            'ignored_id' => $request->ignored_id
        ]);

        $ignoredUser = User::find($request->ignored_id);
        if ($ignoredUser->settings->ignore_notify) {
            $description = [
                'ar' => __('notifications.ignored_description', ['username' => $this->user->name,'t'=>$this->user->gender==Constants::FEMALE_GENDER?'ت':''], 'ar'),
                'en' => __('notifications.ignored_description', ['username' => $this->user->name], 'en'),
            ];
            $title = [
                'ar' => __('notifications.ignored_title',[], 'ar'),
                'en' => __('notifications.ignored_title', [],'en'),
            ];
            pushNotification(
                $title,
                $description,
                Constants::IGNORED_NOTIFICATION_TYPE,
                Constants::IGNORED_NOTIFICATION_STATE,
                $ignoredUser,
                class_basename($this->user),
                $this->user->id,
            );
        }
        return success($ignore, 201);
    }

    public function destroy($ignore)
    {
        $ignore = Ignore::where('ignored_id', $ignore)
            ->where('ignoring_id', $this->user->id)->first();

        if (!$ignore) return error(['not found'],'not found',422);

        $ignoredUser = User::find($ignore->ignored_id);
        if ($ignoredUser && $ignoredUser->settings->undo_ignore_notify) {
            $description = [
                'ar' => __('notifications.undo_ignore_description', ['username' => $this->user->name,'t'=>$this->user->gender==Constants::FEMALE_GENDER?'ت':''], 'ar'),
                'en' => __('notifications.undo_ignore_description', ['username' => $this->user->name], 'en'),
            ];
            $title = [
                'ar' => __('notifications.undo_ignore_title', [],'ar'),
                'en' => __('notifications.undo_ignore_title', [],'en'),
            ];
            pushNotification(
                $title,
                $description,
                Constants::UNDO_IGNORE_NOTIFICATION_TYPE,
                Constants::UNDO_IGNORE_NOTIFICATION_STATE,
                $ignoredUser,
                class_basename($this->user),
                $this->user->id,
            );
        }

        $ignore->delete();
        return success([
            'success' => true,
        ]);
    }

    public function ignoring()
    {
        $ignores = Ignore::where('ignoring_id', $this->user->id)->get();

        if (!$ignores) return error(['not found'], 'not found', 422);
        $users_id = $ignores->pluck('ignored_id');

        $users = User::with([
            'country',
            'nationality',
            'city',
            'marriageStatus',
            'socialStatus',
            'skinColor',
            'physiqueStatus',
            'religiosityStatus',
            'prayerStatus',
            'smokingStatus',
            'beardStatus',
            'hijabStatus',
            'educationalLevel',
            'financialStatus',
            'employmentStatus',
            'monthlyIncomeRange',
            'healthStatus',
        ])->whereIn('id', $users_id)
            ->paginate(10);

        return success(UserRecourse::collection($users));
    }

    public function ignored()
    {
        $ignores = Ignore::where('ignored_id', $this->user->id)->get();


        $users_id = $ignores->pluck('ignoring_id');

        $users = User::select('id', 'name', 'age', 'nationality_id', 'social_id', 'country_id', 'city_id')
            ->whereIn('id', $users_id)
            ->with(['social', 'nationality', 'country', 'city'])
            ->paginate(10);

        return success(UserRecourse::collection($users));
    }
}
