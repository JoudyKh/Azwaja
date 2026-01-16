<?php

namespace App\Traits;

use App\Models\AppInfo;
use App\Models\SpecialPackage;
use Carbon\Carbon;

use App\Models\Package;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Exception\RequestException;
use Google\Auth\Credentials\ServiceAccountCredentials;

trait HasFeature
{
    public function hasFeature($feature)
    {

       
        $user = auth('sanctum')->user();

       
        $packages = $user->packages()->get();

        $allFeatures = $packages->flatMap(function ($package) {
            return explode(',', $package->features);
        })->unique()->values()->toArray();

        return in_array($feature, $allFeatures);

    }
}
