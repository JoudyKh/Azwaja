<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Advertisement\AddAdvertisementCountryRequest;
use App\Http\Requests\Advertisement\AddAdvertisementPositionRequest;
use App\Models\AdPosition;
use App\Models\Advertisement;
use App\Models\DropdownListItem;
use Illuminate\Http\JsonResponse;

class AdPositionController extends Controller
{
    /**
     *
     * @OA\Get (
     *    path="/admin/ads/{advertisementId}/positions",
     *    summary="Get a list of positions of the addvertisement",
     *    @OA\Parameter(
     *         name="advertisementId",
     *         in="path",
     *         description="ID of the Advertisement to retrieve its positions",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - Ads - Positions"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(Advertisement $advertisement)
    {
        $positions = $advertisement->positions;
        return success($positions);
    }

    /**
     *
     * @OA\Get (
     *    path="/admin/ads/{advertisementId}/positions/names/list",
     *    summary="Get a list of positions  to choose from",
     *    @OA\Parameter(
     *         name="advertisementId",
     *         in="path",
     *         description="ID of the Advertisement to exclude its positions from the list ",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - Ads - Positions"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function getPositionsNames(Advertisement $advertisement): JsonResponse
    {
        $adPositionsNames = $advertisement->positions()->pluck('name')->toArray();
        Constants::initializeAdsPositions();
        $positions = Constants::$ADS_POSITIONS;
        foreach ($positions as $key => $position) {
            if (in_array($position['name'], $adPositionsNames)) {
                unset($positions[$key]);
            }
        }
        return success(array_values($positions));
    }

    /**
     * @OA\Post(
     *     path="/admin/ads/{advertisementId}/positions",
     *     summary="add countries to the addvertisement",
     *     @OA\Parameter(
     *         name="advertisementId",
     *         in="path",
     *         description="ID of the Advertisement",
     *         required=true,
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - Ads - Positions"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Add new Advertisement Positions",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *              required={"positions_names[0]"},
     *                 @OA\Property(property="positions_names[0]", type="string", example="profile",description="name of the postion that you have got them in get positions names apis  "),
     *                 @OA\Property(property="positions_names[1]", type="string", example="under_profile",description="name of the postion that you have got them in get positions names apis  "),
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
    public function store(Advertisement $advertisement, AddAdvertisementPositionRequest $request)
    {
        foreach ($request->positions_names as $positionName) {
            $advertisement->positions()->firstOrCreate([
                'name' => $positionName,
            ]);
        }
        return success();
    }

    /**
     * @OA\Delete(
     *     path="/admin/ads/{advertisementId}/positions/{position}",
     *     summary="Delete a Advertisement position",
     *    tags={"Admin", "Admin - Ads - Positions"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="advertisementId",
     *         in="path",
     *         description="ID of the Advertisement",
     *         required=true,
     *     ),
     *      @OA\Parameter(
     *         name="position",
     *         in="path",
     *         description="name of the Advertisement Position to delete",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Advertisement Position deleted successfully",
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
    public function destroy(Advertisement $advertisement, $position)
    {
        $advertisement->positions()->where('name', $position)->delete();
        return success();
    }
}
