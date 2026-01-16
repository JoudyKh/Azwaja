<?php

namespace App\Http\Middleware;

use App\Constants\Constants;
use App\Models\AdView;
use App\Models\DropdownListItem;
use App\Models\User;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Torann\GeoIP\Facades\GeoIP;

class Main
{


    
    public function handle(Request $request, Closure $next)
    {


        $except = [
            'api/v1/payment/stripe/webhook',
        ];

        if ($request->is($except)) {
            return $next($request); 
        }

        //ss
        $user = auth('sanctum')->user();
        //
        if (env('APP_MODE') == 'DEV' && !$request->header('finger_print')) {
            $request->headers->set('finger_print', 'test');
        }
        abort_if(!$request->header('finger_print') && !str_contains($request->url(), 'admin'), 422, 'finger_print is required');

        if ($request->header('locale')) {
            App::setLocale($request->header('locale'));
        }
        if (!str_contains($request->url(), needle: 'admin')) {
            $ipAddress = $request->ip();
            $fingerPrint = $request->header('finger_print');
           
            $location = GeoIP::getLocation($ipAddress)->toArray();
          
        //     $country = DropdownListItem::where("name", "like", "%{$location["country"]}%")->first();
        //     if($user && $country){
        //     $user->update([
        //         "country_id"=>$country->id
        //     ]);

        // }
            

            $userId = $user->id ?? null;
            $type = Constants::GENERAL_SITE_VIEWS;

            DB::transaction(function () use ($ipAddress, $fingerPrint, $location, $userId, $type) {
                // Lock the table to prevent race conditions
                $checkView = AdView::where(function ($q) use ($ipAddress, $userId) {
                    $q->where('ip', $ipAddress);
                    if ($userId) {
                        $q->orWhere('user_id', $userId);
                    }
                })
                    ->where('finger_print', $fingerPrint)
                    ->where('type', $type)
                    ->lockForUpdate()
                    ->exists();

                if (!$checkView) {
                    AdView::create([
                        'ip' => $ipAddress,
                        'type' => $type,
                        'user_id' => $userId,
                        'country' => $location['country'],
                        'geo_info' => json_encode($location),
                        'finger_print' => $fingerPrint,
                    ]);
                }
            });
        }
        return $next($request);
    }
}
