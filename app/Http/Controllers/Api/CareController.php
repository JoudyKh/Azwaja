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

class CareController extends Controller
{

    private $user;

    public function __construct(Request $request)
    {
        $this->middleware(function ($request, $next) {
            $this->user = User::find(request()->user()->id);

            return $next($request);
        });
    }

    public function store(Request $request)
    {
        $request->validate([
            'cared_id' => 'required|exists:users,id'
        ]);

        // Checking if current user is ignoring on that user
        $ignore = Ignore::where('ignoring_id', $this->user->id)
            ->where('ignored_id', $request->cared_id)->first();
        if ($ignore) $ignore->delete();

        $care = Care::create([
            'caring_id' => $this->user->id,
            'cared_id' => $request->cared_id
        ]);
        // notify the cared user with notification that someone has cared about him .
        $caredUser = User::find($request->cared_id);
        if ($caredUser->settings->care_notify) {
            $description = [
                'ar' => __('notifications.cared_description', ['username' => $this->user->name,'t'=>$this->user->gender==Constants::FEMALE_GENDER?'ت':''], 'ar'),
                'en' => __('notifications.cared_description', ['username' => $this->user->name], 'en'),
            ];
            $title = [
                'ar' => __('notifications.cared_title', [], 'ar'),
                'en' => __('notifications.cared_title', [], 'en'),
            ];
            pushNotification(
                $title,
                $description,
                Constants::CARED_NOTIFICATION_TYPE,
                Constants::CARED_NOTIFICATION_STATE,
                $caredUser,
                class_basename($this->user),
                $this->user->id,
            );
        }
        return success($care);
    }


    public function destroy($care)
    {
        $care = Care::where('caring_id', $this->user->id)
            ->where('cared_id', $care)->first();

        if (!$care)
            return error(['not found'], 'not found', 422);

        if ($care->caring_id !== $this->user->id)
            return response()->json(['error' => 'هذا الإجراء غير مسوح لك.'], 400);

        $care->delete();

        return success();
    }

    public function caring()
    {
//        $cares = Care::where('caring_id', $this->user->id)->get();
//
//        if (!$cares)
//            return error(['not found'], 'not found', 422);
//
//        $users_id = $cares->pluck('cared_id')->all();

        $users = $this->user->caredUsers()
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
        ])
            ->paginate(10);

        return success(UserRecourse::collection($users));
    }

    public function cared()
    {
//        $cares = Care::where('cared_id', $this->user->id)->get();
//
//        if (!$cares)
//            return error(['not found'], 'not found', 422);
//
//
//        $users_id = $cares->pluck('caring_id');

        $users =$this->user->caredByMeUsers()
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
