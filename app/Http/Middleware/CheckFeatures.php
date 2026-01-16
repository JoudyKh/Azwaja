<?php

namespace App\Http\Middleware;

use App\Constants\Constants;
use App\Models\AdView;
use App\Models\User;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Torann\GeoIP\Facades\GeoIP;

class CheckFeatures
{

    public function handle(Request $request, Closure $next, $feature)
    {


        $user = auth('sanctum')->user();
        if (!$user->hasFeature($feature) ) {
            abort(403, 'you have to suscribe to this feature ');
        }

        return $next($request);
    }
}
