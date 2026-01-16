<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Advertisement\AddAdvertisementCountryRequest;
use App\Http\Requests\Advertisement\CreateAdvertisementRequest;
use App\Http\Requests\Advertisement\UpdateAdvertisementRequest;
use App\Http\Resources\Ads\AdvertisementResource;
use App\Models\Advertisement;
use App\Models\DropdownListItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use function App\Http\Controllers\str_contains;

class AdvertisementCountryController extends Controller
{
    /**
     *
     * @OA\Get (
     *    path="/admin/ads/{advertisementId}/countries",
     *    summary="Get a list of countries of the addvertisement",
     *    @OA\Parameter(
     *         name="advertisementId",
     *         in="path",
     *         description="ID of the Advertisement to retrieve its countries",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - Ads - Countries"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(Advertisement $advertisement)
    {
        $countries = $advertisement->countries;
        return success($countries);
    }

    /**
     * @OA\Post(
     *     path="/admin/ads/{advertisementId}/countries",
     *     summary="add countries to the addvertisement",
     *     @OA\Parameter(
     *         name="advertisementId",
     *         in="path",
     *         description="ID of the Advertisement",
     *         required=true,
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - Ads - Countries"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Add new Advertisement Countries",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *              required={"countries_ids[0]"},
     *                 @OA\Property(property="countries_ids[0]", type="integer", example="1",description="id of the first country"),
     *                 @OA\Property(property="countries_ids[1]", type="integer", example="1",description="id of the secound country"),
     *                  )
     *         ),
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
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
    public function store(Advertisement $advertisement, AddAdvertisementCountryRequest $request)
    {
        $advertisement->countries()->syncWithoutDetaching($request->countries_ids);
        return success();
    }

    /**
     * @OA\Delete(
     *     path="/admin/ads/{advertisementId}/countries/{countryId}",
     *     summary="Delete a Advertisement Country",
     *    tags={"Admin", "Admin - Ads - Countries"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the Advertisement ",
     *         required=true,
     *     ),
     *      @OA\Parameter(
     *         name="countryId",
     *         in="path",
     *         description="ID of the Advertisement country to delete",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Advertisement Country deleted successfully",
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
    public function destroy(Advertisement $advertisement, DropdownListItem $country)
    {
        $advertisement->countries()->detach([$country->id]);
        return success();
    }


}
