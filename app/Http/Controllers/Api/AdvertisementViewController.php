<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Advertisement\AddAdvertisementCountryRequest;
use App\Http\Requests\Advertisement\CreateAdvertisementRequest;
use App\Http\Requests\Advertisement\UpdateAdvertisementRequest;
use App\Http\Resources\Ads\AdvertisementResource;
use App\Models\Advertisement;
use App\Models\AdView;
use App\Models\DropdownListItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use function App\Http\Controllers\str_contains;

class AdvertisementViewController extends Controller
{
    /**
     *
     * @OA\Get (
     *    path="/admin/ads/{advertisementId}/{type}",
     *    summary="Get a list of views info and count of the addvertisement",
     *    @OA\Parameter(
     *         name="advertisementId",
     *         in="path",
     *         description="ID of the Advertisement to retrieve its views report , pass it as general to get the site general views ",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="country",
     *         in="query",
     *         required=false,
     *     ),
     *     @OA\Parameter(
     *         name="type",
     *         description="pass it as views or clicks ",
     *         in="path",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - Ads||Site - Views/Clicks"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index($advertisement, Request $request, $type,$local = false )
    {
        if ($advertisement == 'general') {
            $views = AdView::orderByDesc('id')->where('type',  Constants::GENERAL_SITE_VIEWS);
        } else {
            $advertisement = Advertisement::find($advertisement);
            $views = $advertisement->views()->orderByDesc('id');
            if ($type == 'clicks') {
                $views->where('type', Constants::SITE_ADS_CLICKS);
            } elseif ($type == 'views') {
                $views->where('type', Constants::SITE_ADS_VIEWS);
            }
        }
        if ($request->country) {
            $views->where('country', $request->country);
        }
        if ($request->start_date) {
            $views->where('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $views->where('created_at', '<=', $request->end_date);
        }

        $viewsCount = $views->count();
        $views = $views->paginate(config('app.pagination_limit'));
        if($local){
            return $views;
        }
        return success($views, 200, [
            $type . '_count' => $viewsCount,
        ]);
    }

    /**
     *
     * @OA\Get (
     *    path="/admin/ads/{advertisementId}/{type}/countries",
     *    summary="Get a list of views countries to filter by them ",
     *    @OA\Parameter(
     *         name="advertisementId",
     *         in="path",
     *         description="ID of the Advertisement to retrieve its views report",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="type",
     *         description="pass it as views or clicks",
     *         in="path",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - Ads - Views/Clicks"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function viewsCountries($advertisement, $type)
    {
        if ($advertisement == 'general') {
            $countries = AdView::where('type', Constants::GENERAL_SITE_VIEWS)
                ->select('country')
                ->distinct('country');
        } else {
            $advertisement = Advertisement::find($advertisement);
            $countries = $advertisement->views()
                ->select('country')
                ->distinct('country');
            if ($type == 'clicks') {
                $countries->where('type', Constants::SITE_ADS_CLICKS);
            } else {
                $countries->where('type', Constants::SITE_ADS_VIEWS);
            }
        }


        $countries = $countries->pluck('country');
        return success($countries);
    }
}
