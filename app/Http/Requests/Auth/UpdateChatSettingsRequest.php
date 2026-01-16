<?php

namespace App\Http\Requests\Auth;

use App\Constants\Constants;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UpdateChatSettingsRequest extends FormRequest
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
    public function rules(Request $request)
    {
        $rules = [
            'chat_allowed_countries' => 'required',
            'chat_allowed_nationalities' => 'required',
        ];
        //
        $explodedCountries =explode(',',$request->chat_allowed_countries);
        if (count($explodedCountries)>0 && !is_numeric($explodedCountries[0])) {
            $rules['chat_allowed_countries'] .= '|in:ALL,SAME_COUNTRY';
        }
        $explodedNationalities =explode(',',$request->chat_allowed_nationalities);
        if (count($explodedNationalities)>0 && !is_numeric($explodedNationalities[0])) {
            $rules['chat_allowed_nationalities'] .= '|in:ALL,SAME_NATIONALITY';
        }
        return $rules;

    }
}
