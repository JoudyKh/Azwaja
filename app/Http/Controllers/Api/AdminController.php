<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Constants\DropdownConstants;
use App\Http\Controllers\Controller;
use App\Http\Requests\DropdownList\GetDropdownListsRequest;
use App\Http\Requests\User\AdminCreateRequest;
use App\Http\Requests\User\UpdateAdminRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\UserCreateRequest;
use App\Http\Resources\AdminRecourse;
use App\Http\Resources\DropdownList\DropdownListItemResource;
use App\Http\Resources\UserRecourse;
use App\Models\DropdownList;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private $user;

    public function __construct(Request $request, UserService $userService)
    {
        $this->middleware(function ($request, $next) {
            $this->user = auth('sanctum')->user();
            return $next($request);
        });
    }


    /**
     *
     * @OA\Get(
     *     path="/admin/admins",
     *    summary="Get a list of admins",
     *    tags={"Admin", "Admin - Admins"},
     *    @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="search by name ",
     *         required=false,
     *
     *     ),
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(Request $request)
    {
        $users = User::whereHas('role', function ($q) {
            $q->whereIn('name', [Constants::ADMIN_ROLE,Constants::SUPER_ADMIN_ROLE]);
        });
        if ($request->search) {
            $users->where('name', 'LIKE', "%$request->search%");
        }
        $users = $users->paginate(config('app.pagination_limit'));

        return success(AdminRecourse::collection($users));
    }

    /**
     *
     * @OA\Get(
     *    path="/admin/admins/{id}",
     *    summary="Get admin By id ",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the admin to retrieve",
     *         required=true,
     *
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - Admins"},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function show(User $admin)
    {
        return success(AdminRecourse::make($admin));
    }


    /**
     * @OA\Post(
     *      path="/admin/admins",
     *      operationId="createAdmin",
     *      tags={"Admin", "Admin - Admins"},
     *      security={{ "bearerAuth": {} }},
     *      summary="Create a new admin",
     *      description="Create a new admin with the provided information",
     *      @OA\RequestBody(
     *          required=true,
     *          description="Admin data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"username", "email", "password",  "name"},
     *              @OA\Property(property="username", type="string", example="johndoe"),
     *              @OA\Property(property="email", type="string", format="email", example="johndoe@example.com"),
     *              @OA\Property(property="password", type="string", example="password"),
     *              @OA\Property(property="name", type="string", example="John Doe"),
     *              @OA\Property(property="role_id", type="integer", example="1"),
     *              @OA\Property(property="gender", type="string", enum={"MALE", "FEMALE"}, example="MALE"),
     *              @OA\Property(
     *                     property="image",
     *                     type="string",
     *                     format="binary",
     *                     description="Image file to upload"
     *                 ),
     *          ),
     *         ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Admin created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Admin created successfully"),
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

    public function store(AdminCreateRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($request->password);
        $user = User::create($data);
        if ($request->hasFile('image'))
            $user->image()->create([
                'image' => $request->file('image')->storePublicly('users/profile', 'public'),
            ]);
        return success(AdminRecourse::make($user), Response::HTTP_CREATED);
    }

    /**
     * @OA\Post(
     *      path="/admin/admins/{id}",
     *      operationId="updateAdmin",
     *      tags={"Admin", "Admin - Admins"},
     *      security={{ "bearerAuth": {} }},
     *      summary="Update an admin",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the admin to update",
     *         required=true,
     *
     *     ),
     *      description="Update admin with the provided information",
     *      @OA\RequestBody(
     *          required=true,
     *          description="Admin data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *               required={"username", "email",  "name","_method"},
     *              @OA\Property(property="_method", type="string", example="PUT"),
     *              @OA\Property(property="username", type="string", example="johndoe"),
     *              @OA\Property(property="email", type="string", format="email", example="johndoe@example.com"),
     *              @OA\Property(property="password", type="string", example="password"),
     *              @OA\Property(property="name", type="string", example="John Doe"),
     *              @OA\Property(property="role_id", type="integer", example="1"),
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

    public function update(UpdateAdminRequest $request, User $admin)
    {
        $data = $request->validated();
        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }
        if ($request->hasFile('image')) {
            if ($admin->profile_picture)
                $admin->image()->update([
                    'image' => $request->file('image')->storePublicly('users/profile', 'public'),
                ]);
            else
                $admin->image()->create([
                    'image' => $request->file('image')->storePublicly('users/profile', 'public'),
                ]);
        }
        $admin->update($data);
        return success(AdminRecourse::make($admin));
    }

    /**
     * @OA\Delete(
     *     path="/admin/admins/{id}",
     *     summary="Delete an admin",
     *     tags={"Admin", "Admin - Admins"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the admin to delete",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Admin deleted successfully",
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
    public function destroy(User $admin)
    {
        $admin->delete();

        return success(['success' => true]);
    }

}
