<?php

namespace App\Http\Requests\Advertisement;

use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class AddAdvertisementCountryRequest extends FormRequest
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
        return [
            'countries_ids' => 'required|array|min:0',
            'countries_ids.*' => 'exists:dropdown_list_items,id'
        ];
    }
}
