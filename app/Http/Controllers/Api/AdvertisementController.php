<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Advertisement\CreateAdvertisementRequest;
use App\Http\Requests\Advertisement\UpdateAdvertisementRequest;
use App\Http\Resources\Ads\AdvertisementResource;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Torann\GeoIP\Facades\GeoIP;

class AdvertisementController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->user = auth('sanctum')->user();

            return $next($request);
        });
    }

    /**
     *
     * @OA\Get (
     *    path="/admin/ads",
     *    summary="Get a list of ads",
     *    tags={"Admin", "Admin - Ads"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(Request $request)
    {
        $ads = Advertisement::withCount(['views', 'clicks'])
            ->paginate(config('app.pagination_limit'));
        if (!str_contains($request->url(), 'admin')) {
            $ads = AdvertisementResource::collection($ads);
        }
        return success($ads);
    }

    /**
     *
     * @OA\Get(
     *     path="/admin/ads/{id}",
     *     summary="Get Advertisement By id ",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the Advertisement to retrieve",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - Ads"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function show(Advertisement $advertisement, Request $request)
    {
        if (!str_contains($request->url(), 'admin')) {
            $advertisement = AdvertisementResource::collection($advertisement);
        }
        return success($advertisement);
    }

    /**
     * @OA\Post(
     *     path="/admin/ads",
     *     summary="Register a new FaqsSection",
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - Ads"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Add new Advertisement",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *              required={"file_ar","file_en","type"},
     *                 @OA\Property(property="type", type="string", example="IMAGE",description="IMAGE OR VIDEO"),
     *                 @OA\Property(property="link", type="string", example="https://google.com"),
     *                 @OA\Property(property="text_ar", type="string", example="نص الإعلان "),
     *                 @OA\Property(property="text_en", type="string", example="نص الإعلان "),
     *                 @OA\Property(property="from_age", type="integer", example="18"),
     *                 @OA\Property(property="to_age", type="integer", example="18"),
     *                 @OA\Property(
     *                     property="file_ar",
     *                     type="string",
     *                     format="binary",
     *                     description=" file to upload in Ar mode"
     *                 ),
     *                 @OA\Property(
     *                     property="file_en",
     *                     type="string",
     *                     format="binary",
     *                     description=" file to upload in En mode"
     *                 ),
     *                  )
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="new Advertisement object",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{new Advertisement object}")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"name": {"The name field is required."}})
     *         )
     *     )
     * )
     */
    public function store(CreateAdvertisementRequest $request)
    {
        $data = [
            'file' => [
                'ar' => $request->file('file_ar')->storePublicly('ads/ar', 'public'),
                'en' => $request->file('file_en')->storePublicly('ads/en', 'public'),
            ],
            'text' => [
                'ar' => $request->text_ar,
                'en' => $request->text_en,
            ],
            'type' => $request->type,
            'link' => $request->link,
            'from_age' => $request->from_age,

        ];
        $advertisement = Advertisement::create($data);
        return success($advertisement, 201);
    }

    /**
     * @OA\Post(
     *     path="/admin/ads/{id}",
     *     summary="Update Advertisement",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the Advertisement to update",
     *         required=true,
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - Ads"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="update Advertisement",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"_method"},
     *                 @OA\Property(property="_method", type="string", example="PUT"),
     *                 @OA\Property(property="type", type="string", example="IMAGE",description="IMAGE OR VIDEO"),
     *                 @OA\Property(property="link", type="string", example="https://google.com"),
     *                 @OA\Property(property="text_ar", type="string", example="نص الإعلان "),
     *                 @OA\Property(property="text_en", type="string", example="نص الإعلان "),
     *                 @OA\Property(property="from_age", type="integer", example="18"),
     *                 @OA\Property(property="to_age", type="integer", example="24"),
     *                 @OA\Property(
     *                     property="file_ar",
     *                     type="string",
     *                     format="binary",
     *                     description=" file to upload in Ar mode"
     *                 ),
     *                 @OA\Property(
     *                     property="file_en",
     *                     type="string",
     *                     format="binary",
     *                     description=" file to upload in En mode"
     *                 ),
     *                  )
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="updated Advertisement object",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{updated Advertisement object}")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"name": {"The name field is required."}})
     *         )
     *     )
     * )
     */

    public function update(Advertisement $advertisement, UpdateAdvertisementRequest $request)
    {
        $data = [
            'text' => [
                'ar' => $request->text_ar,
                'en' => $request->text_en,
            ],
            'type' => $request->type,
            'link' => $request->link,
            'from_age' => $request->from_age,
            'to_age' => $request->to_age,

        ];

        if ($request->hasFile('file_ar')) {
            $data['file']['ar'] = $request->file('file_ar')->storePublicly('ads/ar', 'public');
            if (Storage::exists('public/' . $advertisement->getTranslation('file', 'ar'))) {
                Storage::delete('public/' . $advertisement->getTranslation('file', 'ar'));
            }
        }
        if ($request->hasFile('file_en')) {
            $data['file']['en'] = $request->file('file_en')->storePublicly('ads/en', 'public');
            if (Storage::exists('public/' . $advertisement->getTranslation('file', 'en'))) {
                Storage::delete('public/' . $advertisement->getTranslation('file', 'en'));
            }
        }
        $advertisement->update($data);
        return success($advertisement);
    }

    /**
     * @OA\Delete(
     *     path="/admin/ads/{id}",
     *     summary="Delete a Advertisement",
     *    tags={"Admin", "Admin - Ads"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the Advertisement to delete",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Advertisement deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Advertisement not found"
     *     )
     * )
     */
    public function destroy($advertisement, Request $request)
    {
        if ($advertisement == 'bulk') {
            if ($request->ads_ids) {
                Advertisement::whereIn('id', explode(',', $request->ads_ids))->delete();
            }
        } else {
            $advertisement = Advertisement::findOrFail($advertisement);
            $advertisement->delete();
        }
        return success();
    }

    /**
     *
     * @OA\Get(
     *     path="/ads/{posistion}",
     *     summary="Get Advertisement By its positison ",
     *      @OA\Parameter(
     *         name="posistion",
     *         in="path",
     *         description="it can be one of these :  profile ,under_profile,user_popup,home,quick_username_search,between_users,blog",
     *         required=true,
     *     ),
     *    tags={"App", "App - Ads"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function getAd(Request $request, $position)
    {
        $ad = Advertisement::whereHas('positions', function ($q) use ($position) {
            $q->where('name', $position);
        });
        if ($this->user && $this->user->role->name == Constants::USER_ROLE) {
            $ad->where('from_age', '<=', $this->user->age)
                ->where('to_age', '>=', $this->user->age)
                ->whereHas('countries', function ($q) {
                    $q->where('dropdown_list_items.id', $this->user->country_id);
                });
        }
        $ad->inRandomOrder();

        $ad = $ad->first();

        if ($ad) {
            $ipAddress = $request->ip();
            $location = GeoIP::getLocation($ipAddress)->toArray();
            $checkView = $ad->views()->where(
                function ($q) use ($ipAddress) {
                    $q->where('ip', $ipAddress);
                    if ($this->user)
                        $q->orWhere('user_id', $this->user->id);
                }
            )
                ->where('finger_print', $request->header('finger_print'))
                ->where('type', Constants::SITE_ADS_VIEWS)
                ->exists();
            if (!$checkView) {
                $ad->views()->create([
                    'ip' => $ipAddress,
                    'type' => Constants::SITE_ADS_VIEWS,
                    'user_id' => $this->user->id ?? null,
                    'country' => $location['country'],
                    'geo_info' => json_encode($location),
                    'finger_print' => $request->header('finger_print'),
                ]);
            }
            return success(AdvertisementResource::make($ad));
        }
        return error(['this position dose not have an ad'], 'this position dose not have an ad', 404);
    }

    /**
     * @OA\Post(
     *     path="/ads/{adId}/click",
     *     summary="register Advertisement link click By its id ",
     *      @OA\Parameter(
     *         name="adId",
     *         in="path",
     *         description="ad id to save its click",
     *         required=true,
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"App", "App - Ads"},
     *     @OA\Response(
     *         response=200,
     *         description="success",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{success}")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"name": {"The name field is required."}})
     *         )
     *     )
     * )
     */
    public function postAdClick(Advertisement $ad, Request $request)
    {
        $ipAddress = $request->ip();
        $location = GeoIP::getLocation($ipAddress)->toArray();
        $checkClick = $ad->views()->where(
            function ($q) use ($ipAddress) {
                $q->where('ip', $ipAddress);
                if ($this->user)
                    $q->orWhere('user_id', $this->user->id);
            }
        )
            ->where('finger_print', $request->header('finger_print'))
            ->where('type', Constants::SITE_ADS_CLICKS)
            ->exists();
        if (!$checkClick) {
            $ad->views()->create([
                'ip' => $ipAddress,
                'type' => Constants::SITE_ADS_CLICKS,
                'user_id' => $this->user->id ?? null,
                'country' => $location['country'],
                'geo_info' => json_encode($location),
                'finger_print' => $request->header('finger_print'),
            ]);
        }
        return success();
    }
}
