<?php

namespace App\Http\Requests\Auth;

use App\Constants\Constants;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'username' => 'string|max:255|unique:users,username,' . request()->user()->id,
            'email' => 'email|max:255|unique:users,email,' . request()->user()->id,
            'country_id' => 'exists:dropdown_list_items,id',
            'nationality_id' => 'exists:dropdown_list_items,id',
            'city_id' => 'exists:dropdown_list_items,id',
            'marriage_status_id' => 'exists:dropdown_list_items,id',
            'social_status_id' => 'exists:dropdown_list_items,id',
            'age' => 'integer|min:0',
            'children' => 'integer|min:0',
            'weight' => 'numeric|min:0',
            'height' => 'numeric|min:0',
            'skin_color_id' => 'exists:dropdown_list_items,id',
            'physique_status_id' => 'exists:dropdown_list_items,id',
            'religiosity_status_id' => 'exists:dropdown_list_items,id',
            'prayer_status_id' => 'exists:dropdown_list_items,id',
            'smoking_status_id' => 'exists:dropdown_list_items,id',
            'beard_status_id' => 'required_if:gender,'.Constants::MALE_GENDER.'|exists:dropdown_list_items,id',
            'hijab_status_id' => 'required_if:gender,'.Constants::FEMALE_GENDER.'|exists:dropdown_list_items,id',
            'educational_level_id' => 'exists:dropdown_list_items,id',
            'financial_status_id' => 'exists:dropdown_list_items,id',
            'employment_status_id' => 'exists:dropdown_list_items,id',
            'job_id' => 'exists:dropdown_list_items,id',
            'monthly_income_range_id' => 'exists:dropdown_list_items,id',
            'health_status_id' => 'exists:dropdown_list_items,id',
            'own_props' => 'string',
            'future_wife_props' => 'string',
            'name' => 'string|max:255',
            'phone_number' => 'string|max:255',
            'password' => 'string|min:8',
            'images'=>'array|min:1',
            'images.*'=>'file|mimes:png,jpg,jpeg',
            'avatar_id'=>'nullable|integer',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'tiktok' => 'nullable|url',
        ];

    }
}
