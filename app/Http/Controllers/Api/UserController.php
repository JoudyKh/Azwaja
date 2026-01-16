<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Constants\DropdownConstants;
use App\Exports\UserExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\DropdownList\GetDropdownListsRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\UserCreateRequest;
use App\Http\Resources\DropdownList\DropdownListItemResource;
use App\Http\Resources\UserRecourse;
use App\Imports\UserImport;
use App\Models\DropdownList;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    private $user;
    private UserService $userService;

    public function __construct(Request $request, UserService $userService)
    {
        $this->userService = $userService;
        $this->middleware(function ($request, $next) {
            $this->user = auth('sanctum')->user();
            return $next($request);
        });
    }


    /**
     *
     * @OA\Get(
     *     path="/admin/users",
     *    summary="Get a list of users",
     *     @OA\Parameter(
     *     name="sort_by",
     *     in="query",
     *     description="Sort by attribute",
     *     required=false,
     *     @OA\Schema(
     *         type="string",
     *         enum={"age", "last_active_at", "created_at","counter_reports"}
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="nationality_id",
     *     in="query",
     *     description="Nationality ID(s) as comma seperated as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="country_id",
     *     in="query",
     *     description="Country ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="city_id",
     *     in="query",
     *     description="City ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="marriage_status_id",
     *     in="query",
     *     description="Marriage Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="social_status_id",
     *     in="query",
     *     description="Social Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="age",
     *     in="query",
     *     description="Age",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="age_more_than",
     *     in="query",
     *     description="Age more than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="age_less_than",
     *     in="query",
     *     description="Age less than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *  @OA\Parameter(
     *     name="weight_more_than",
     *     in="query",
     *     description="Weight more than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="weight_less_than",
     *     in="query",
     *     description="Weight less than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="height_more_than",
     *     in="query",
     *     description="Height more than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="height_less_than",
     *     in="query",
     *     description="Height less than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="skin_color_id",
     *     in="query",
     *     description="Skin Color ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="children",
     *     in="query",
     *     description="Children",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="physique_status_id",
     *     in="query",
     *     description="Physique Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="educational_level_id",
     *     in="query",
     *     description="Educational Level ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="financial_status_id",
     *     in="query",
     *     description="Financial Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="health_status_id",
     *     in="query",
     *     description="Health Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="religiosity_status_id",
     *     in="query",
     *     description="Religiosity Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="hijab_status_id",
     *     in="query",
     *     description="Hijab Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="category",
     *     in="query",
     *     description="Category",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *    tags={"Admin", "Admin - Users"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(Request $request)
    {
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
        ]);
            //->orderBy('id', 'DESC');
        $this->userService->filterUsersByPrivileges($users);
        $this->userService->filterUsersByRequest($request, $users);
       if($this->user){
        $users = $users->orderByRaw
        ('(country_id = ?) DESC',  [$this->user->country_id])->orderBy('id', 'DESC');
       }

        $users = $users->paginate(config('app.pagination_limit'));
        // return $users ;
        return success(UserRecourse::collection($users));
    }

    /**
     *
     * @OA\Get(
     *    path="/admin/users/{id}",
     *    summary="Get User By id ",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the user to retrieve",
     *         required=true,
     *
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - Users"},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function show(User $user)
    {
        $user = $user->load([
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
        ]);
        //        return $this->user;
        if ($this->user && $this->user->role->name == Constants::USER_ROLE) {
            // chat allowed countries filter
            $settings = $this->user->settings;
            $allowedCountries = $settings->chat_allowed_countries;
            $access = true;
            if ($allowedCountries == 'SAME_COUNTRY') {
                if ($user->country_id != $this->user->country_id)
                    $access = false;
            } elseif ($allowedCountries != 'ALL') {
                if (!in_array($user->country_id, explode(',', $allowedCountries))) {
                    $access = false;
                }
            }
            // chat allowed nationalities  filter
            $allowedNationalities = $settings->chat_allowed_nationalities;
            if ($allowedNationalities == 'SAME_NATIONALITY') {
                if ($user->nationality_id != $this->user->nationality_id)
                    $access = false;
            } elseif ($allowedNationalities != 'ALL') {
                if (!in_array($user->nationality_id, explode(',', $allowedNationalities))) {
                    $access = false;
                }
            }

            if ($this->user && $this->user->gender == $user->gender) {
                $access = false;
            }
            if (!$access)
                return error([__('can_not_get_this_user')], null, 403);

            //push one time notification to the profile owner
            if ($user->settings->visit_profile_notify && $this->user->id != $user->id) {
                $description = [
                    'ar' => __('notifications.profile_visiting_description', ['username' => $this->user->name, 't' => $this->user->gender == Constants::FEMALE_GENDER ? 'ت' : ''], 'ar'),
                    'en' => __('notifications.profile_visiting_description', ['username' => $this->user->name], 'en'),
                ];
                $title = [
                    'ar' => __('notifications.profile_visiting_title', [], 'ar'),
                    'en' => __('notifications.profile_visiting_title', [], 'en'),
                ];
                pushNotification(
                    $title,
                    $description,
                    Constants::PROFILE_VISITING_NOTIFICATION_TYPE,
                    Constants::PROFILE_VISITING_NOTIFICATION_STATE,
                    $user,
                    class_basename($this->user),
                    $this->user->id,
                    true
                );
            }
        }
        if ($this->user && $this->user->role->name == Constants::USER_ROLE && $this->user->id != $user->id)
            $user->profileVisitors()->syncWithoutDetaching($this->user->id);


        return success(UserRecourse::make($user));
    }

    /**
     *
     * @OA\Get(
     *    path="/admin/users/{id}/token",
     *    summary="Get User token token By id ",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the user to retrieve it token",
     *         required=true,
     *
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - Users"},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function getUserToken(User $user)
    {
        $token = $user->createToken('auth')->plainTextToken;
        return success(['token' => $token]);
    }

    /**
     *
     * @OA\Get(
     *    path="/admin/users/input/lists",
     *    summary="Get User input lists ",
     *    tags={"Admin", "Admin - Lists"},
     *      security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function userInputLists(GetDropdownListsRequest $request)
    {
        $data = [];
        foreach (DropdownConstants::DROPDOWN_LISTS_NAMES as $name) {
            if (($name == DropdownConstants::CITIES || $name == DropdownConstants::JOBS) && ($this->user && $this->user->role->name != Constants::USER_ROLE))
                continue;
            $dropdownList = DropdownList::where('name', $name)->first();
            $data[str_replace('-', '_', $name)] = DropdownListItemResource::collection(
                $dropdownList->items()->where(function ($q) use ($request, $name) {
                    $q->where(function ($q) use ($request) {
                        $q->where('type', DropdownConstants::DROPDOWN_ITEM_ALL_TYPE)
                            ->orWhere('type', $request->type);
                    });
                    if ($this->user) {
                        if ($name == DropdownConstants::JOBS)
                            $q->where('parent_item_id', $this->user->employment_status_id);
                        elseif ($name == DropdownConstants::CITIES)
                            $q->where('parent_item_id', $this->user->country_id);
                    }
                })->get()
            );
        }
        return success($data);
    }


    /**
     * @OA\Post(
     *      path="/admin/users",
     *      operationId="createUser",
     *      tags={"Admin", "Admin - Users"},
     *      security={{ "bearerAuth": {} }},
     *      summary="Create a new user",
     *      description="Create a new user with the provided information",
     *      @OA\RequestBody(
     *          required=true,
     *          description="User data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"username", "email", "password", "country_id", "nationality_id", "city_id", "marriage_status_id", "social_status_id", "age", "children", "weight", "height", "skin_color_id", "physique_status_id", "religiosity_status_id", "prayer_status_id", "smoking_status_id", "beard_status_id", "educational_level_id", "financial_status_id", "employment_status_id", "job_id", "monthly_income_range_id", "health_status_id", "own_props", "future_wife_props", "name", "phone_number", "gender", "is_active"},
     *              @OA\Property(property="username", type="string", example="johndoe"),
     *              @OA\Property(property="email", type="string", format="email", example="johndoe@example.com"),
     *              @OA\Property(property="password", type="string", example="password"),
     *              @OA\Property(property="country_id", type="integer", example="1"),
     *              @OA\Property(property="nationality_id", type="integer", example="1"),
     *              @OA\Property(property="city_id", type="integer", example="1"),
     *              @OA\Property(property="marriage_status_id", type="integer", example="1"),
     *              @OA\Property(property="social_status_id", type="integer", example="1"),
     *              @OA\Property(property="age", type="integer", example="25"),
     *              @OA\Property(property="children", type="integer", example="1"),
     *              @OA\Property(property="weight", type="number", format="float", example="70.5"),
     *              @OA\Property(property="height", type="number", format="float", example="175.3"),
     *              @OA\Property(property="skin_color_id", type="integer", example="1"),
     *              @OA\Property(property="physique_status_id", type="integer", example="1"),
     *              @OA\Property(property="religiosity_status_id", type="integer", example="1"),
     *              @OA\Property(property="prayer_status_id", type="integer", example="1"),
     *              @OA\Property(property="smoking_status_id", type="integer", example="1"),
     *              @OA\Property(property="beard_status_id", type="integer", example="1"),
     *              @OA\Property(property="hijab_status_id", type="integer", example="1"),
     *              @OA\Property(property="educational_level_id", type="integer", example="1"),
     *              @OA\Property(property="financial_status_id", type="integer", example="1"),
     *              @OA\Property(property="employment_status_id", type="integer", example="1"),
     *              @OA\Property(property="job_id", type="integer", example="Software Engineer"),
     *              @OA\Property(property="monthly_income_range_id", type="integer", example="1"),
     *              @OA\Property(property="health_status_id", type="integer", example="1"),
     *              @OA\Property(property="own_props", type="string", example="Owns a car"),
     *              @OA\Property(property="future_wife_props", type="string", example="Looking for a caring partner"),
     *              @OA\Property(property="name", type="string", example="John Doe"),
     *              @OA\Property(property="phone_number", type="string", example="1234567890"),
     *              @OA\Property(property="is_active", type="boolean", example="true"),
     *              @OA\Property(property="gender", type="string", enum={"MALE", "FEMALE"}, example="MALE"),
     *              @OA\Property(
     *                     property="images[0]",
     *                     type="string",
     *                     format="binary",
     *                     description=" first Image file to upload , you upload 4 images "
     *                 ),
     *          ),
     *         ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="User created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="User created successfully"),
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation error",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="The given data was invalid."),
     *          )
     *      ),
     * )
     */

    public function store(UserCreateRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($request->password);
        $data['role_id'] = Role::where('name', Constants::USER_ROLE)->first()->id;
        $user = User::create($data);
        // todo customize them later in seprated API
        $user->settings()->create();

        if (is_array($request->images)) {
            if (count($request->images) > 4) {
                return error([__('messages.maximum_images_count')], __('messages.maximum_images_count'), 422);
            }
            foreach ($request->images as $image) {
                $user->images()->create([
                    'image' => $image->storePublicly('users/profile', 'public'),
                ]);
            }
        }
        return success(UserRecourse::make($user), Response::HTTP_CREATED);
    }
    /**
     * @OA\Post(
     *      path="/admin/users/import-excel",
     *      tags={"Admin", "Admin - Users"},
     *      security={{ "bearerAuth": {} }},
     *      summary="import excel file of users data",
     *      description="",
     *      @OA\RequestBody(
     *          required=true,
     *          description="User data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"excel_file"},
     *              @OA\Property(
     *                     property="excel_file",
     *                     type="string",
     *                     format="binary",
     *                     description=" "
     *                 ),
     *          ),
     *         ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description=" successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="successfully"),
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation error",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="The given data was invalid."),
     *          )
     *      ),
     * )
     */
    public function import(Request $request)
    {
        $sheet = $request->file('excel_file')->store('files');
        Excel::import(new UserImport, $sheet);
        return success();

    }
    /**
     * @OA\Get(
     *      path="/admin/users/export-excel/file",
     *      tags={"Admin", "Admin - Users"},
     *      security={{ "bearerAuth": {} }},
     *      summary="export excel file of users data",
     *      description="",
     *     @OA\Parameter(
     *     name="sort_by",
     *     in="query",
     *     description="Sort by attribute",
     *     required=false,
     *     @OA\Schema(
     *         type="string",
     *         enum={"age", "last_active_at", "created_at","counter_reports"}
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="nationality_id",
     *     in="query",
     *     description="Nationality ID(s) as comma seperated as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="country_id",
     *     in="query",
     *     description="Country ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="city_id",
     *     in="query",
     *     description="City ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="marriage_status_id",
     *     in="query",
     *     description="Marriage Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="social_status_id",
     *     in="query",
     *     description="Social Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="age",
     *     in="query",
     *     description="Age",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="age_more_than",
     *     in="query",
     *     description="Age more than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="age_less_than",
     *     in="query",
     *     description="Age less than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *  @OA\Parameter(
     *     name="weight_more_than",
     *     in="query",
     *     description="Weight more than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="weight_less_than",
     *     in="query",
     *     description="Weight less than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="height_more_than",
     *     in="query",
     *     description="Height more than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="height_less_than",
     *     in="query",
     *     description="Height less than",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="skin_color_id",
     *     in="query",
     *     description="Skin Color ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="children",
     *     in="query",
     *     description="Children",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="physique_status_id",
     *     in="query",
     *     description="Physique Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="educational_level_id",
     *     in="query",
     *     description="Educational Level ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="financial_status_id",
     *     in="query",
     *     description="Financial Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="health_status_id",
     *     in="query",
     *     description="Health Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="religiosity_status_id",
     *     in="query",
     *     description="Religiosity Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="hijab_status_id",
     *     in="query",
     *     description="Hijab Status ID(s) as comma seperated",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *
     * @OA\Parameter(
     *     name="category",
     *     in="query",
     *     description="Category",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *      @OA\Response(
     *          response=201,
     *          description=" successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="successfully"),
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation error",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="The given data was invalid."),
     *          )
     *      ),
     * )
     */
    public function export(Request $request, UserService $userService)
    {
        try {
            return Excel::download(new UserExport($request, $userService), 'users.xlsx');
        } catch (\Exception $e) {
            return error($e->getMessage(), $e->getMessage(), $e->getCode());
        }
    }

    /**
     * @OA\Post(
     *      path="/admin/users/{id}",
     *      operationId="updateUser",
     *      tags={"Admin", "Admin - Users"},
     *      security={{ "bearerAuth": {} }},
     *      summary="Update a user",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the user to update",
     *         required=true,
     *
     *     ),
     *      description="Update a user with the provided information",
     *      @OA\RequestBody(
     *          required=true,
     *          description="User data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"_method","username", "email", "password", "country_id", "nationality_id", "city_id", "marriage_status_id", "social_status_id", "age", "children", "weight", "height", "skin_color_id", "physique_status_id", "religiosity_status_id", "prayer_status_id", "smoking_status_id", "beard_status_id", "educational_level_id", "financial_status_id", "employment_status_id", "job_id", "monthly_income_range_id", "health_status_id", "own_props", "future_wife_props", "name", "phone_number", "gender"},
     *              @OA\Property(property="_method", type="string", example="PUT"),
     *              @OA\Property(property="username", type="string", example="johndoe"),
     *              @OA\Property(property="email", type="string", format="email", example="johndoe@example.com"),
     *              @OA\Property(property="password", type="string", example="password"),
     *              @OA\Property(property="country_id", type="integer", example="1"),
     *              @OA\Property(property="nationality_id", type="integer", example="1"),
     *              @OA\Property(property="city_id", type="integer", example="1"),
     *              @OA\Property(property="marriage_status_id", type="integer", example="1"),
     *              @OA\Property(property="social_status_id", type="integer", example="1"),
     *              @OA\Property(property="age", type="integer", example="25"),
     *              @OA\Property(property="children", type="integer", example="1"),
     *              @OA\Property(property="weight", type="number", format="float", example="70.5"),
     *              @OA\Property(property="height", type="number", format="float", example="175.3"),
     *              @OA\Property(property="skin_color_id", type="integer", example="1"),
     *              @OA\Property(property="physique_status_id", type="integer", example="1"),
     *              @OA\Property(property="religiosity_status_id", type="integer", example="1"),
     *              @OA\Property(property="prayer_status_id", type="integer", example="1"),
     *              @OA\Property(property="smoking_status_id", type="integer", example="1"),
     *              @OA\Property(property="beard_status_id", type="integer", example="1"),
     *              @OA\Property(property="hijab_status_id", type="integer", example="1"),
     *              @OA\Property(property="educational_level_id", type="integer", example="1"),
     *              @OA\Property(property="financial_status_id", type="integer", example="1"),
     *              @OA\Property(property="employment_status_id", type="integer", example="1"),
     *              @OA\Property(property="job_id", type="integer", example="1"),
     *              @OA\Property(property="monthly_income_range_id", type="integer", example="1"),
     *              @OA\Property(property="health_status_id", type="integer", example="1"),
     *              @OA\Property(property="own_props", type="string", example="Owns a car"),
     *              @OA\Property(property="future_wife_props", type="string", example="Looking for a caring partner"),
     *              @OA\Property(property="name", type="string", example="John Doe"),
     *              @OA\Property(property="phone_number", type="string", example="1234567890"),
     *              @OA\Property(property="gender", type="string", enum={"MALE", "FEMALE"}, example="MALE"),
     *              @OA\Property(
     *                     property="image",
     *                     type="string",
     *                     format="binary",
     *                     description="Image file to upload"
     *                 ),
     *          ),
     *           ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="User updated successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="User udpated successfully"),
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation error",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="The given data was invalid."),
     *          )
     *      ),
     * )
     */

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }
        if (is_array($request->trash_images_ids)) {
            if ($user->images()->count() - count($request->trash_images_ids) + count($request->images ?? []) > 4) {
                return error([__('messages.maximum_images_count')], __('messages.maximum_images_count'), 422);
            }
            $user->images()->whereIn('id', $request->trash_images_ids)->delete();
        }

        if (is_array($request->images))
            foreach ($request->images as $image) {
                $user->images()->create([
                    'image' => $image->storePublicly('users/profile', 'public'),
                ]);
            }

        $user->update($data);
        if ($user->settings->mail_notify) {
            $details = [
                'title' => __('messages.update_profile_notification'),
                'body' => __('messages.your_profile_has_been_updated'),
                'action' => [
                    'url' => 'https://qiranbook.com/#/profile',
                    'text' => __('messages.show'),
                ],
            ];
            Mail::to($user->email)->send(new \App\Mail\Notification($details));
        }
        return success(UserRecourse::make($user));
    }

    /**
     * @OA\Delete(
     *     path="/admin/users/{id}",
     *     summary="Delete a user",
     *     tags={"Admin", "Admin - Users"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the user to delete",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User not found"
     *     )
     * )
     */
    public function destroy(User $user)
    {
        $user->delete();

        return success(['success' => true]);
    }
}
