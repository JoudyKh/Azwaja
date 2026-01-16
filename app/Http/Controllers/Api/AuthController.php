<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\CheckVerificationCodeRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\SendVerificationCodeRequest;

use App\Http\Requests\Auth\SignUpRequest;
use App\Http\Requests\Auth\UpdateChatSettingsRequest;
use App\Http\Requests\Auth\UpdateGeneralSettingsRequest;
use App\Http\Requests\Auth\UpdateNotificationSettingsRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\UserDataValidationRequest;
use App\Http\Resources\NotificationRecourse;
use App\Http\Resources\UserRecourse;
use App\Models\AuthCode;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;


class AuthController extends Controller
{

    /**
     * @OA\Get(
     *     path="/profile",
     *     summary="Profile",
     *    tags={"App", "App - Auth"},
     *    @OA\Parameter(
     *         name="locale",
     *         in="header",
     *         required=true,
     *         description="ar or en ",
     *         @OA\Schema(type="string")
     *     ),
     *    security={{ "bearerAuth": {} }},
     *    @OA\Response(response=200, description="Successful operation"),
     * )
     */

    public function profile(Request $request)
    {
        $user = User::with([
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
            'notifications',
        ])->find(request()->user()->id);
        $notifications = $user->notifications()
            ->orderBy('id', 'DESC')
            ->paginate(config('app.pagination_limit'));
        if ($request->read)
            $user->notifications()->update(['has_read' => 1]);
        return success(
            UserRecourse::make($user),
            200,
            [
                'notifications' => NotificationRecourse::collection($notifications),
                'notifications_types' => $user->notifications()->where('has_read', 0)
                    ->select('type', DB::raw('count(*) as count'))
                    ->groupBy('type')
                    ->pluck('count', 'type'),
                'notifications_count' => $user->notifications()->where('has_read', 0)->count(),

            ]
        );
    }

    /**
     * @OA\Get(
     *     path="/profile/visitors",
     *     summary="Profile Visitors",
     *    tags={"App", "App - Auth"},
     *    @OA\Parameter(
     *         name="locale",
     *         in="header",
     *         required=true,
     *         description="ar or en ",
     *         @OA\Schema(type="string")
     *     ),
     *    security={{ "bearerAuth": {} }},
     *    @OA\Response(response=200, description="Successful operation"),
     * )
     */

    public function profileVisitors()
    {
        $profileVisitors = request()->user()->profileVisitors()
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
            ])->paginate(config('app.pagination_limit'));

        return success(UserRecourse::collection($profileVisitors));
    }


    /**
     * @OA\Get(
     *     path="/admin/check/auth",
     *     summary="Check Auth",
     *    tags={"Admin", "Admin - Auth"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="successfully Changed password",
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"password": {"The password field is required."}})
     *         )
     *     )
     * )
     */
    public function authCheck(): JsonResponse
    {
        return success();
    }


    /**
     * @OA\Post(
     *      path="/register/validate",
     *      operationId="registerValidation",
     *      tags={"App", "App - Auth"},
     *      summary=" validate register for new user",
     *      @OA\RequestBody(
     *          required=true,
     *          description="User data",
     *          @OA\JsonContent(
     *              required={"username", "email"},
     *              @OA\Property(property="username", type="string", example="johndoe"),
     *              @OA\Property(property="email", type="string", format="email", example="johndoe@example.com"),
     *          ),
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
    public function registerValidation(UserDataValidationRequest $request)
    {
        return ['success' => true];
    }

    /**
     * @OA\Post(
     *      path="/register",
     *      operationId="register",
     *      tags={"App", "App - Auth"},
     *      summary="register a new user",
     *      description="register a new user with the provided information",
     *      @OA\RequestBody(
     *          required=true,
     *          description="User data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"username", "email", "password", "country_id", "nationality_id", "city_id", "marriage_status_id", "social_status_id", "age", "children", "weight", "height", "skin_color_id", "physique_status_id", "religiosity_status_id", "prayer_status_id", "smoking_status_id", "beard_status_id", "educational_level_id", "financial_status_id", "employment_status_id", "job_id", "monthly_income_range_id", "health_status_id", "own_props", "future_wife_props", "name", "phone_number", "gender"},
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
     *     ),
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
    public function register(SignUpRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($request->password);
        $data['role_id'] = Role::where('name', Constants::USER_ROLE)->first()->id;
        $user = User::create($data);
        if ($request->hasFile('image')) {
            $user->images()->create(
                [
                    'image' => $request->file('image')->storePublicly('users-images', 'public'),
                ]
            );
        }

        $token = $user->createToken('auth')->plainTextToken;

        if ($request->fcm_token) {
            $user->fcmTokens()->firstOrCreate(
                [
                    'fcm_token' => $request->fcm_token,
                    'token_id' => $user->tokens()->orderBy('id', 'DESC')->first()->id
                ]
            );
        }
        // todo customize them later in seprated API
        $user->settings()->create();
        $user = User::with([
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
            ->where('username', $request->username)
            ->find($user->id);

        //notify admins
        $description = [
            'ar' => __('notifications.new_registration_description', [], 'ar'),
            'en' => __('notifications.new_registration_description', [], 'en'),
        ];
        $title = [
            'ar' => __('notifications.new_registration_title', [], 'ar'),
            'en' => __('notifications.new_registration_title', [], 'en'),
        ];
        $admins = User::where(function ($q) use ($user) {
            $q->whereHas('role', function ($q) use ($user) {
                $q->where('name', Constants::ADMIN_ROLE);
            })->where('gender', $user->gender);
        })
            ->orWhereHas('role', function ($q) {
                $q->where('name', Constants::SUPER_ADMIN_ROLE);
            })
            ->get()->map(function ($admin) use ($title, $description, $user) {
                pushNotification(
                    $title,
                    $description,
                    Constants::NEW_REGISTRATION_NOTIFICATION_TYPE,
                    Constants::NEW_REGISTRATION_NOTIFICATION_STATE,
                    $admin,
                    class_basename($user),
                    $user->id,
                );
            });
        return success([
            'user' => UserRecourse::make($user),
            'token' => $token
        ], 201);
    }


    /**
     * @OA\Post(
     *     path="/login",
     *     summary="Login",
     *    tags={"App", "App - Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="App Login",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"username","password"},
     *                 @OA\Property(property="username", type="string", example="johndoe"),
     *                 @OA\Property(property="fcm_token", type="string", example="#####"),
     *                 @OA\Property(property="password", type="string", example="password"),
     *             ),
     *         ),
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"username": {"The username field is required."}})
     *         )
     *     )
     * )
     */

    public function login(LoginRequest $request)
    {
        $user = User::with([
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
            ->where('username', $request->username)
            ->whereDoesntHave('role', function ($q) {
                $q->where('name', Constants::ADMIN_ROLE);
            })
            ->first();
        if (!$user)
            return error([__('messages.username_is_not_correct')], __('messages.username_or_email_are_not_correct'), ResponseAlias::HTTP_UNPROCESSABLE_ENTITY);
        if (!Hash::check($request->password, $user->password))
            return error([__('messages.wrong_password')], __('messages.wrong_password'), ResponseAlias::HTTP_UNPROCESSABLE_ENTITY);

        $token = $user->createToken('auth')->plainTextToken;
        if ($request->stealth) {
            $displayOnline = $request->stealth == 1 ? 0 : 1;
            $user->settings()->update(['display_online' => $displayOnline]);
        }

        if ($request->fcm_token) {
            $user->fcmTokens()->firstOrCreate(
                [
                    'fcm_token' => $request->fcm_token,
                ],
                [
                    'token_id' => $user->tokens()->orderBy('id', 'DESC')->first()->id,

                ]
            );
        }

        return success(
            [
                'user' => UserRecourse::make($user),
                'token' => $token
            ]
        );
    }

    /**
     * @OA\Post(
     *     path="/admin/logout",
     *     summary="Admin Logout",
     *    tags={"Admin", "Admin - Auth"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="successfully logged out",
     *     ),
     * )
     */
    function logout()
    {
        $user = auth('sanctum')->user();
        $token = $user->currentAccessToken()->id;
        $user->fcmTokens()->where('token_id', $token)->delete();
        $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();
        return success(['message' => __('messages.successfully_logged_out')]);
    }


    /**
     * @OA\Post(
     *     path="/admin/change-password",
     *     summary="Change password",
     *    tags={"Admin", "Admin - Auth"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Change password",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="old_password", type="string", example="12345678"),
     *                 @OA\Property(property="password", type="string", example="password"),
     *                 @OA\Property(property="password_confirmation", type="string", example="password"),
     *             ),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="successfully Changed password",
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"password": {"The password field is required."}})
     *         )
     *     )
     * )
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $user = Auth::user();
        if (Hash::check($request->old_password, $user->password)) {
            $user->update(
                ['password' => Hash::make($request->password)]
            );
            return success(__('messages.password_updated_successfully'));
        }
        return error([__('messages.wrong_old_password')], __('messages.wrong_old_password'), 422);
    }

    /**
     * @OA\Post(
     *     path="/admin/reset-password",
     *     summary="Reset password",
     *    tags={"Admin", "Admin - Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Reset password",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="password", type="string", example="12345678"),
     *                 @OA\Property(property="password_confirmation", type="string", example="12345678"),
     *                 @OA\Property(property="verification_code", type="string", example="1234"),
     *                 @OA\Property(property="email", type="string", example="yosofbayan75@gmail.com"),
     *             ),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="successfully Changed password",
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"password": {"The password field is required."}})
     *         )
     *     )
     * )
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $passwordResetCode = AuthCode::where('email', $request->email)
            ->where('code', $request->verification_code)
            ->where('expired_at', '>', Carbon::now()->format('Y-m-d H:i:s'))->first();
        if (!$passwordResetCode) {
            return error(
                [
                    __('messages.invalid_verification_code')
                ],
                __('messages.invalid_verification_code'),
                422
            );
        }
        $passwordResetCode->delete();
        $user = User::where('email', $request->email)->first();
        $user->update(
            ['password' => Hash::make($request->password)]
        );
        return success(__('messages.password_updated_successfully'));
    }

    /**
     * @OA\Post(
     *     path="/admin/check/verification-code",
     *     summary="check verification-code",
     *    tags={"Admin", "Admin - Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Check verification-code",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="verification_code", type="string", example="1234"),
     *                 @OA\Property(property="email", type="string", example="yosofbayan75@gmail.com"),
     *             ),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="oK",
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"password": {"The password field is required."}})
     *         )
     *     )
     * )
     */
    public function checkVerificationCode(CheckVerificationCodeRequest $request): JsonResponse
    {
        $user = auth('sanctum')->user();
        $queryCol = $user ? 'user_id' : 'email';
        $passwordResetCode = AuthCode::where($queryCol, $queryCol == 'email' ? $request->email : $user->id)
            ->where('code', $request->verification_code)
            ->where('expired_at', '>', Carbon::now()->format('Y-m-d H:i:s'))->first();
        if ($user) {
            if (!$passwordResetCode) {
                return error(
                    [
                        __('messages.invalid_verification_code')
                    ],
                    __('messages.invalid_verification_code'),
                    422
                );
            }
            $passwordResetCode->delete();
            $user->update(['is_active' => 1, 'email_verified_at' => Carbon::now()]);
            return success([
                'message' => __('messages.your_account_has_been_activated'),
            ]);
        }
        return success([
            'code' => $request->verification_code,
            'is_valid' => $passwordResetCode ? true : false,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/admin/send/verification-code",
     *     summary="send verification code ",
     *    tags={"Admin", "Admin - Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="send verification-code",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(property="email", type="string", example="yosofbayan75@gmail.com"),
     *             ),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="successfully sent",
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"email": {"The email field is required."}})
     *         )
     *     )
     * )
     */
    public function sendVerificationCode(SendVerificationCodeRequest $request): JsonResponse
    {
        $user = auth('sanctum')->user();
        $authToVerfiy = [];
        if ($user) {
            if ($user->is_active) {
                return error([__('messages.you_have_already_activate_your_account')], __('messages.you_have_already_activate_your_account'), 422);
            }
            $authToVerfiy['user_id'] = $user->id;
        } else {
            $authToVerfiy['email'] = $request->email;
        }
        $code = rand(1000, 9999);
        $details = [
            'title' => __('messages.your_verification_code_is'),
            'body' => $code,
        ];
        Mail::to($user ? $user->email : $request->email)->send(new \App\Mail\VerificationCode($details));
        AuthCode::create(array_merge([
            'code' => $code,
            'expired_at' => Carbon::now()->addMinutes(15)->format('Y-m-d H:i:s')
        ], $authToVerfiy));
        return success(__('messages.verification_code_sent_successfully'));
    }


    /**
     * @OA\Post(
     *      path="/profile/update",
     *      operationId="updateProfile",
     *      tags={"App", "App - Auth"},
     *      security={{ "bearerAuth": {} }},
     *      summary="Update Profile data",
     *      description="Update user profile with the provided information",
     *      @OA\RequestBody(
     *          required=true,
     *          description="User data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"_method","username", "email", "password", "country_id", "nationality_id", "city_id", "marriage_status_id", "social_status_id", "age", "children", "weight", "height", "skin_color_id", "physique_status_id", "religiosity_status_id", "prayer_status_id", "smoking_status_id", "beard_status_id", "educational_level_id", "financial_status_id", "employment_status_id", "job_id", "monthly_income_range_id", "health_status_id", "own_props", "future_wife_props", "name", "phone_number"},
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

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = request()->user();
        $data = $request->validated();
        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($user->images()->count() - count($request->trash_images_ids ?? []) + count($request->images ?? []) > 4) {
            return error([__('messages.maximum_images_count')], __('messages.maximum_images_count'), 422);
        }
        if ($user->images()->count() - count($request->trash_images_ids ?? []) + count($request->images ?? []) < 1) {
            return error([__('messages.min_images_count')], __('messages.min_images_count'), 422);
        }
        if (is_array($request->trash_images_ids))
            $user->images()->whereIn('id', $request->trash_images_ids)->delete();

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
     * @OA\Post(
     *      path="/settings/chat/update",
     *      operationId="updateChatSettings",
     *      tags={"App", "App - Settings"},
     *      security={{ "bearerAuth": {} }},
     *      summary="Update Chat Settings data",
     *      description="Update user settings with the provided information",
     *      @OA\RequestBody(
     *          required=true,
     *          description="User data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"_method","chat_allowed_countries","chat_allowed_nationalities"},
     *              @OA\Property(property="_method", type="string", example="PUT"),
     *              @OA\Property(property="chat_allowed_countries", type="string", example="ALL",description="it can be ALL or SAME_COUNTRY or the the allowed countries ids as comma sepperated like this 1,4,5,6"),
     *              @OA\Property(property="chat_allowed_nationalities", type="string", example="ALL",description="it can be ALL or SAME_NATIONALITY or the the allowed nationalities ids as comma sepperated like this 1,4,5,6"),
     *          ),
     *           ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="User Chat settings updated successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="User Chat settings udpated successfully"),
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

    public function updateChatSettings(UpdateChatSettingsRequest $request): JsonResponse
    {
        $user = request()->user();

        if ($request->chat_allowed_countries && !$user->hasFeature(Constants::FEATURES[4])) {
            abort(403, 'you have to suscribe to this feature ');
        }
        if ($request->chat_allowed_nationalities && !$user->hasFeature(Constants::FEATURES[3])) {
            abort(403, 'you have to suscribe to this feature ');
        }
        $data = $request->validated();
        $user->settings()->update($data);
        return success();
    }

    /**
     * @OA\Post(
     *      path="/settings/general/update",
     *      operationId="updateGeneralSettings",
     *      tags={"App", "App - Settings"},
     *      security={{ "bearerAuth": {} }},
     *      summary="Update Settings data",
     *      description="Update user Setitngs with the provided information",
     *      @OA\RequestBody(
     *          required=true,
     *          description="Settings data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"_method","display_online"},
     *              @OA\Property(property="_method", type="string", example="PUT"),
     *              @OA\Property(property="display_online", type="string", example="1"),
     *          ),
     *           ),
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="User Chat settings updated successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="User Chat settings udpated successfully"),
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

    public function updateGeneralSettings(UpdateGeneralSettingsRequest $request): JsonResponse
    {
        $user = request()->user();
        $data = $request->validated();
        $user->settings()->update($data);
        return success();
    }


    /**
     * @OA\Post(
     *      path="/settings/notifications/update",
     *      operationId="updateNotificationsSettings",
     *      tags={"App", "App - Settings"},
     *      security={{ "bearerAuth": {} }},
     *      summary="Update Settings data",
     *      description="Update user Setitngs with the provided information",
     *      @OA\RequestBody(
     *          required=true,
     *          description="Settings data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"_method","mail_notify","care_notify","ignore_notify","undo_ignore_notify","new_messages_notify","image_access_notify"},
     *              @OA\Property(property="_method", type="string", example="PUT"),
     *              @OA\Property(property="mail_notify", type="string", example="1"),
     *              @OA\Property(property="care_notify", type="string", example="1"),
     *              @OA\Property(property="ignore_notify", type="string", example="1"),
     *              @OA\Property(property="undo_ignore_notify", type="string", example="1"),
     *              @OA\Property(property="new_messages_notify", type="string", example="1"),
     *              @OA\Property(property="image_access_notify", type="string", example="1"),
     *          ),
     *           ),
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="User Chat settings updated successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="User Chat settings udpated successfully"),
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

    public function updateNotificationsSettings(UpdateNotificationSettingsRequest $request): JsonResponse
    {
        $user = request()->user();
        $data = $request->validated();
        $user->settings()->update($data);
        return success();
    }

    /**
     * @OA\Get(
     *     path="/settings",
     *     summary="get all user settings ",
     *     tags={"App", "App - Settings"},
     *    security={{ "bearerAuth": {} }},
     *    @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function getSettings()
    {
        return success(request()->user()->settings);
    }
}
