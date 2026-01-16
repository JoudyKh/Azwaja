<?php

namespace App\Http\Controllers\Api\Admin;


use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Admin\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;


class AuthController extends Controller
{
    /**
     * @OA\Post(
     *     path="/admin/login",
     *     summary="Admin Login",
     *    tags={"Admin", "Admin - Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Admin Login",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"username_or_email","password"},
     *                 @OA\Property(property="username_or_email", type="string", example="admin"),
     *                 @OA\Property(property="password", type="string", example="12345678"),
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
        $admin = User::with('role')->whereHas('role', function ($q) {
            $q->where('name', Constants::ADMIN_ROLE)
                ->orWhere('name', Constants::SUPER_ADMIN_ROLE);
        })
            ->where(function ($q) use ($request) {
                $q->where('username', $request->username_or_email)
                    ->orWhere('email', $request->username_or_email);
            })
            ->first();
        if (!$admin)
            return error([__('messages.username_or_email_are_not_correct')], __('messages.username_or_email_are_not_correct'), ResponseAlias::HTTP_UNPROCESSABLE_ENTITY);

        if (!Hash::check($request->password, $admin->password))
            return error([__('messages.wrong_password')], __('messages.wrong_password'), ResponseAlias::HTTP_UNPROCESSABLE_ENTITY);

        $token = $admin->createToken('auth')->plainTextToken;
        return success([
            'admin' => $admin,
            'token' => $token
        ]);
    }

    /**
     * @OA\Get(
     *     path="/admin/profile",
     *     summary="Profile",
     *    tags={"Admin", "Admin - Auth"},
     *    security={{ "bearerAuth": {} }},
     *    @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function profile(): JsonResponse
    {
        $user = Auth::user();
        if ($user->role->name == Constants::ADMIN_ROLE) {
            $user = [
                'image' => $user->image,
                'name' => $user->name,
                'username' => $user->username,
                'phone_number' => $user->phone_number,
                'role' => $user->role,
            ];
        }

        return success($user);
    }


}
