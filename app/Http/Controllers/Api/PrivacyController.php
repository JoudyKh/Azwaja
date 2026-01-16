<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserRecourse;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PrivacyController extends Controller
{
    private $user;

    public function __construct(Request $request)
    {
        $this->middleware(function ($request, $next) {
            $this->user =auth('sanctum')->user();

            return $next($request);
        });
    }
    public function manageProfilePicPrivacy(User $user, $status)
    {
        if (!in_array($status, ['hide', 'show'])) {
            return error(['status is invalid'], 'status is invalid ', 422);
        }
        $currentUser = request()->user();
        if ($status == 'hide') {
            $currentUser->profilePicturePrivilegeUsers()
                ->detach($user->id);
        } elseif ($status == 'show') {
            $currentUser->profilePicturePrivilegeUsers()->syncWithoutDetaching([
                $user->id => ['created_at' => Carbon::now()]
            ]);
            if ($user->settings->image_access_notify) {
                $description = [
                    'ar' => __('notifications.image_access_description', ['username' => $this->user->name], 'ar'),
                    'en' => __('notifications.image_access_description', ['username' => $this->user->name], 'en'),
                ];
                $title = [
                    'ar' => __('notifications.image_access_title', [],'ar'),
                    'en' => __('notifications.image_access_title',[], 'en'),
                ];
                pushNotification(
                    $title,
                    $description,
                    Constants::IMAGE_ACCESS_NOTIFICATION_TYPE,
                    Constants::IMAGE_ACCESS_NOTIFICATION_STATE,
                    $user,
                    class_basename($currentUser),
                    $currentUser->id,
                );
            }
        }
        return success(['success' => true]);
    }

    public function profilePicturePrivilegeUsers(Request $request)
    {
        $function = $request->for_me?'usersWithAllowedProfilePictures':'profilePicturePrivilegeUsers';

        $users = request()->user()->$function()
            ->with([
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
            ])->paginate(10);
        return success(UserRecourse::collection($users));
    }

}
