<?php

namespace App\Http\Requests\Advertisement;

use App\Constants\Constants;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class AddAdvertisementPositionRequest extends FormRequest
{
    use HandlesValidationErrorsTrait;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        Constants::initializeAdsPositions();
        $names = array_map(function ($position) {
            return $position['name'];
        }, Constants::$ADS_POSITIONS);
        return [
            'positions_names' => 'required|array|min:0',
            'positions_names.*' => 'in:' . implode(',', $names),
        ];
    }
}
