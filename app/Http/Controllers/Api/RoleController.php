<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     *
     * @OA\Get(
     *     path="/admin/roles",
     *    summary="Get a list of roles",
     *    tags={"Admin", "Admin - Auth"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index()
    {
        return success(Role::whereNot('name', Constants::USER_ROLE)->get());
    }
}
