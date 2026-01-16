<?php

namespace App\Http\Requests\Auth;

use App\Constants\Constants;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class SignUpRequest extends FormRequest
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
            'avatar_id' => 'nullable|integer',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'country_id' => 'required|exists:dropdown_list_items,id',
            'nationality_id' => 'required|exists:dropdown_list_items,id',
            'city_id' => 'required|exists:dropdown_list_items,id',
            'marriage_status_id' => 'required|exists:dropdown_list_items,id',
            'social_status_id' => 'required|exists:dropdown_list_items,id',
            'age' => 'required|integer|min:0',
            'children' => 'required|integer|min:0',
            'weight' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'skin_color_id' => 'required|exists:dropdown_list_items,id',
            'physique_status_id' => 'required|exists:dropdown_list_items,id',
            'religiosity_status_id' => 'required|exists:dropdown_list_items,id',
            'prayer_status_id' => 'required|exists:dropdown_list_items,id',
            'smoking_status_id' => 'required|exists:dropdown_list_items,id',
            'beard_status_id' => 'required_if:gender,' . Constants::MALE_GENDER . '|exists:dropdown_list_items,id',
            'hijab_status_id' => 'required_if:gender,' . Constants::FEMALE_GENDER . '|exists:dropdown_list_items,id',
            'educational_level_id' => 'required|exists:dropdown_list_items,id',
            'financial_status_id' => 'required|exists:dropdown_list_items,id',
            'employment_status_id' => 'required|exists:dropdown_list_items,id',
            'job_id' => 'required|exists:dropdown_list_items,id',
            'monthly_income_range_id' => 'required|exists:dropdown_list_items,id',
            'health_status_id' => 'required|exists:dropdown_list_items,id',
            'own_props' => 'required|string',
            'future_wife_props' => 'required|string',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
            'gender' => 'required|string|in:' . Constants::MALE_GENDER . ',' . Constants::FEMALE_GENDER,
            'password' => 'required|string|min:8',
            'image' => 'required|file|mimes:png,jpg,jpeg',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'tiktok' => 'nullable|url',
        ];
    }
}
