<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\PrivacyController;
use App\Http\Requests\UpdateAppInfoRequest;
use App\Models\AppInfo;
use App\Models\SiteInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class AppInfoController extends Controller
{
    /**
     *
     * @OA\Get (
     *    path="/info/all",
     *    summary="Get a list of Application info ",
     *    tags={"App", "App - Info"},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index()
    {
        $data = AppInfo::all()->pluck('value', 'key');
        return success($data);
    }

    /**
     * @OA\Post(
     *     path="/admin/info/update/all",
     *     summary="Update Application info ",
     *    tags={"Admin", "Admin - Info"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Updated Application info ",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"twitter", "facebook","privacy_policy", "instagram", "youtube", "app_store_url", "google_play_url","_method"},
     *                 @OA\Property(property="twitter", type="string", example="https://google.com"),
     *                 @OA\Property(property="facebook", type="string", example="https://google.com"),
     *                 @OA\Property(property="instagram", type="string", example="https://google.com"),
     *                 @OA\Property(property="youtube", type="string", example="https://google.com"),
     *                 @OA\Property(property="app_store_url", type="string", example="https://google.com"),
     *                 @OA\Property(property="google_play_url", type="string", example="https://google.com"),
     *                 @OA\Property(property="privacy_policy_en", type="string", example="privacy_policy html"),
     *                 @OA\Property(property="privacy_policy_ar", type="string", example="privacy_policy html"),
     *      *          @OA\Property(property="about_us_ar", type="string", example="about us  html"),
     *                 @OA\Property(property="about_us_en", type="string", example="about us  html"),
     *                 @OA\Property(property="_method", type="string", example="PUT"),
     *             ),
     *         ),
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request"),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"name": {"The twitter field is required."}})
     *         )
     *     )
     * )
     */
    public function update(UpdateAppInfoRequest $request)
    {
        $data = $request->validated();
        foreach ($data as $key => $value) {
            AppInfo::where('key', $key)
                ->update([
                    'value' => $value,
                ]);
        }
        $data = AppInfo::all()->pluck('value', 'key');
        return success($data);
    }
}
