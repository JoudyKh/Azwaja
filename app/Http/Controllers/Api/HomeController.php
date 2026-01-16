<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Constants\DropdownConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\HomeUsersRequest;
use App\Http\Resources\Blog\BlogPostResource;
use App\Http\Resources\UserRecourse;
use App\Models\AdView;
use App\Models\BlogPost;
use App\Models\DropdownListItem;
use App\Models\User;
use App\Services\UserService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Facades\DB;
use PHPUnit\TextUI\Configuration\Constant;

class HomeController extends Controller
{

    private $user, $rel;
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
        $this->middleware(function ($request, $next) {
            $this->user = auth('sanctum')->user();

            return $next($request);
        });
        $this->rel = [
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
        ];
    }


    public function getNewUsers($request, $paginate = true): AnonymousResourceCollection|AbstractPaginator
    {
        $newUsers = User::query();
        $this->userService->filterUsersByPrivileges($newUsers);
        $this->userService->filterUsersByRequest($request, $newUsers);

        if ($this->user) {
            $newUsers->where('id', '!=', $this->user->id);
        }
        $newUsers = $newUsers
            ->with($this->rel)
            ->orderBy('created_at', 'DESC');

        // if (isset($this->user)) {
        //     $newUsers = $newUsers->orderByRaw('(country_id = ?) DESC', [$this->user->country_id]);
        // }

        if ($paginate)
            $newUsers = $newUsers->paginate(10);
        else
            $newUsers = $newUsers->get();


        return UserRecourse::collection($newUsers);
    }

    public function getActiveUsers($request, $resultGender, $paginate = true, $ignoreLastActiveAt = false): AnonymousResourceCollection|AbstractPaginator
    {

     
        $activeUsers = User::whereDoesntHave('role', function ($q) {
            $q->where('name', Constants::ADMIN_ROLE);
        })
            ->whereHas('settings', function ($q) {
                $q->where('display_online', '1');
            });
        if (!$ignoreLastActiveAt)
            $activeUsers->where('last_active_at', '>=', Carbon::now()->subMinutes(Constants::ONLINE_MINUTES));
        $this->userService->filterUsersByPrivileges($activeUsers);
        $this->userService->filterUsersByRequest($request, $activeUsers);
        if ($this->user) {
            $activeUsers = $activeUsers->where('id', '!=', $this->user->id);
        }
        if ($resultGender)
            $activeUsers = $activeUsers->where('gender', $resultGender);
        $activeUsers = $activeUsers
            ->orderBy('last_active_at', 'DESC')
            ->with($this->rel)
            ->whereDoesntHave('role', function ($q) {
                $q->where('name', Constants::ADMIN_ROLE);
            });

        // if (isset($this->user)) {
        //     $activeUsers = $activeUsers->orderByRaw
        //     ('(country_id = ?) DESC', [$this->user->country_id]);
        // }

        if ($paginate)
            $activeUsers = $activeUsers->paginate(10);
        else
            $activeUsers = $activeUsers->get();
        return UserRecourse::collection($activeUsers);
    }

    public function getProUsers($request, $resultGender, $paginate = true)
    {

        // $package = $this->user->packages()->get()->first();

        // ->wherePivot('active_until', '>', Carbon::now())
        // ->get()->first();
        // echo $package->pivot->messages_count;
        // echo $package->pivot->active_until;
        // echo $package->pivot->initial_messages_count;

        $proUsers = User::query()->whereHas('packages', function ($q) {
            $q->where('user_package.active_until', '>', Carbon::now())
                ->where('features', 'LIKE', "%PREMIUM_SHOW%");
        });



        // if (isset($this->user)) {
        //     $proUsers = $proUsers->orderByRaw
        //     ('(country_id = ?) DESC', [$this->user->country_id]);
        // }


        $this->userService->filterUsersByPrivileges($proUsers);
        $this->userService->filterUsersByRequest($request, $proUsers);

        if ($this->user) {
            $proUsers = $proUsers->where('id', '!=', $this->user->id);
        }

        if ($resultGender)
            $proUsers = $proUsers->where('gender', $resultGender);
        $proUsers = $proUsers
            ->with($this->rel)
            ->whereDoesntHave('role', function ($q) {
                $q->where('name', Constants::ADMIN_ROLE);
            });
        if ($paginate)
            $proUsers = $proUsers->paginate(10);
        else
            $proUsers = $proUsers->get();
        return UserRecourse::collection($proUsers);
    }

    public function getHealthStatusUsers($request, $resultGender, $paginate = true): AnonymousResourceCollection|AbstractPaginator
    {
        $healthStatus = User::query();
        $this->userService->filterUsersByPrivileges($healthStatus);
        $this->userService->filterUsersByRequest($request, $healthStatus);

        if ($this->user) {
            $healthStatus = $healthStatus->where('id', '!=', $this->user->id);
        }
        $firstItem = DropdownListItem::whereHas('dropdownList', function ($q) {
            $q->where('name', DropdownConstants::HEALTHS_STATUSES);
        })->first();
        $healthStatus->where('health_status_id', '!=', null);
        if ($firstItem && !$request->health_id) {
            $healthStatus->whereNot('health_status_id', $firstItem->id);
        }
        if ($resultGender)
            $healthStatus = $healthStatus->where('gender', $resultGender);

        $healthStatus = $healthStatus->with($this->rel)
            ->whereDoesntHave('role', function ($q) {
                $q->where('name', Constants::ADMIN_ROLE);
            });
        // if (isset($this->user)) {
        //     $healthStatus = $healthStatus->orderByRaw
        //     ('(country_id = ?) DESC', [$this->user->country_id]);
        // }

        if ($paginate)
            $healthStatus = $healthStatus->paginate(10);
        else
            $healthStatus = $healthStatus->get();
        return UserRecourse::collection($healthStatus);
    }

    /**
     * @OA\Get(
     *     path="/home",
     *    summary="Get Home users",
     *    tags={"App", "App - Home"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(HomeUsersRequest $request): JsonResponse
    {
        $resultGender = $this->userService->getResultGender($request);
        return success([
            'new_users' => $this->getNewUsers($request, false),
            'activeUsers' => $this->getActiveUsers($request, $resultGender, false, true),
            'online_users' => $this->getActiveUsers($request, $resultGender, false),
            'premium_users' => $this->getProUsers($request, $resultGender, false),
            'healthStatus' => $this->getHealthStatusUsers($request, $resultGender, false),
            'blog_posts' => BlogPostResource::collection(BlogPost::where('is_special', 1)->inRandomOrder()->take(3)->get()),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/users/health-status",
     *    summary="Get health Status users",
     *    tags={"App", "App - Home"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function healthStatuses(HomeUsersRequest $request): JsonResponse
    {
        $resultGender = $this->userService->getResultGender($request);
        return success($this->getHealthStatusUsers($request, $resultGender));
    }


    /**
     * @OA\Get(
     *     path="/users/new",
     *    summary="Get new users",
     *    tags={"App", "App - Home"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function newUsers(HomeUsersRequest $request): JsonResponse
    {
        return success($this->getNewUsers($request));
    }

    /**
     * @OA\Get(
     *     path="/users/active",
     *    summary="Get active users",
     *    tags={"App", "App - Home"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function activeUsers(HomeUsersRequest $request): JsonResponse
    {
        $resultGender = $this->userService->getResultGender($request);
        return success($this->getActiveUsers($request, $resultGender, true, true));
    }

    /**
     * @OA\Get(
     *     path="/users/online",
     *    summary="Get online users",
     *    tags={"App", "App - Home"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function onlineUsers(HomeUsersRequest $request): JsonResponse
    {
        $resultGender = $this->userService->getResultGender($request);
        return success($this->getActiveUsers($request, $resultGender));
    }

    /**
     * @OA\Get(
     *     path="/users/pro",
     *    summary="Get premiume users",
     *    tags={"App", "App - Home"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function proUsers(HomeUsersRequest $request): JsonResponse
    {
        $resultGender = $this->userService->getResultGender($request);
        return success($this->getProUsers($request, $resultGender));
    }



    /**
     * @OA\Get(
     *     path="/admin/home",
     *    summary="Get Home data",
     *    tags={"Admin", "Admin - Home"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function adminIndex(Request $request)
    {
        $viewsObj = new AdvertisementViewController();
        $users = User::whereHas('role', function ($q) {
            $q->where('name', Constants::USER_ROLE);
        });
        if ($request->start_date) {
            $users->where('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $users->where('created_at', '<=', $request->end_date);
        }
        $males = clone $users;
        $females = clone $users;
        $data['views'] = $viewsObj->index('general', $request, Constants::GENERAL_SITE_VIEWS, true);
        $data['count']['users'] = $users->count();
        $data['count']['males'] = $males->where('gender', Constants::MALE_GENDER)->count();
        $data['count']['females'] = $females->where('gender', Constants::FEMALE_GENDER)->count();
        $data['statistics']['countries'] = DropdownListItem::select(
            'dropdown_list_items.id',
            'dropdown_list_items.name',
            DB::raw("COUNT(CASE WHEN roles.name = '" . Constants::USER_ROLE . "' THEN users.id ELSE NULL END) as users_count")
        )
            ->leftJoin('users', 'dropdown_list_items.id', '=', 'users.country_id')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->groupBy('dropdown_list_items.id', 'dropdown_list_items.name')
            ->get();
        $lastMonth = Carbon::now();
        $dateStart = $lastMonth->startOfMonth()->toDateString();
        $dateEnd = $lastMonth->endOfMonth()->toDateString();
        $data['statistics']['views_and_clicks'] = AdView::whereBetween('created_at', [$dateStart, $dateEnd])
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw("SUM(CASE WHEN type = 'GENERAL' THEN 1 ELSE 0 END) as views_count")
            ->selectRaw("SUM(CASE WHEN type = 'ADS_CLICK' THEN 1 ELSE 0 END) as clicks_count")
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $data['statistics']['views_by_countries'] = DropdownListItem::select(
            'dropdown_list_items.id',
            'dropdown_list_items.name',
            DB::raw("COUNT(CASE WHEN ad_views.type = 'GENERAL' THEN ad_views.id ELSE NULL END) as views_count")
        )
            ->leftJoin('users', 'dropdown_list_items.id', '=', 'users.country_id')
            ->leftJoin('ad_views', function ($join) use ($dateStart, $dateEnd) {
                $join->on('users.id', '=', 'ad_views.user_id')
                    ->where('ad_views.type', '=', 'GENERAL')
                    ->whereBetween('ad_views.created_at', [$dateStart, $dateEnd]);
            })
            ->groupBy('dropdown_list_items.id', 'dropdown_list_items.name')
            ->having('views_count', '>', 0)
            ->orderBy('views_count', 'desc')
            ->get();


        return success($data);
    }

    /**
     * @OA\Get(
     *     path="/admin/statistics",
     *    summary="Get statistics data",
     *    tags={"Admin", "Admin - Home"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function getStatistics(Request $request)
    {
        $request->validate([
            'start_date' => 'date_format:Y-m-d',
            'end_date' => 'date_format:Y-m-d',
        ]);
        $lastMonth = Carbon::now();
        $dateStart = $request->start_date ? Carbon::parse($request->start_date) : $lastMonth->startOfMonth()->toDateString();
        $dateEnd = $request->end_date ? Carbon::parse($request->end_date) : $lastMonth->endOfMonth()->toDateString();
        $data['statistics']['views_by_countries'] = DropdownListItem::select(
            'dropdown_list_items.id',
            'dropdown_list_items.name',
            DB::raw("COUNT(CASE WHEN ad_views.type = 'GENERAL' THEN ad_views.id ELSE NULL END) as views_count")
        )
            ->leftJoin('users', 'dropdown_list_items.id', '=', 'users.country_id')
            ->leftJoin('ad_views', function ($join) use ($dateStart, $dateEnd) {
                $join->on('users.id', '=', 'ad_views.user_id')
                    ->where('ad_views.type', '=', 'GENERAL')
                    ->whereBetween('ad_views.created_at', [$dateStart, $dateEnd]);
            })
            ->groupBy('dropdown_list_items.id', 'dropdown_list_items.name')
            ->having('views_count', '>', 0)
            ->orderBy('views_count', 'desc')
            ->get();

        $data['statistics']['countries'] = DropdownListItem::select(
            'dropdown_list_items.id',
            'dropdown_list_items.name',
            DB::raw("COUNT(CASE WHEN roles.name = '" . Constants::USER_ROLE . "' THEN users.id ELSE NULL END) as users_count")
        )
            ->leftJoin('users', 'dropdown_list_items.id', '=', 'users.country_id')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->groupBy('dropdown_list_items.id', 'dropdown_list_items.name')
            ->whereBetween('users.created_at', [$dateStart, $dateEnd])
            ->get();

        $data['statistics']['views_and_clicks'] = AdView::whereBetween('created_at', [$dateStart, $dateEnd])
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw("SUM(CASE WHEN type = 'GENERAL' THEN 1 ELSE 0 END) as views_count")
            ->selectRaw("SUM(CASE WHEN type = 'ADS_CLICK' THEN 1 ELSE 0 END) as clicks_count")
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();



        return success($data);
    }
}
