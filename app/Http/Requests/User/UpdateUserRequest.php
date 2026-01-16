<?php

namespace App\Http\Requests\User;

use App\Constants\Constants;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'username' => 'required|string|max:255|unique:users,username,' . $this->route('user')->id,
            'email' => 'required|email|max:255|unique:users,email,' . $this->route('user')->id,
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
            'beard_status_id' => 'required_if:gender,'.Constants::MALE_GENDER.'|exists:dropdown_list_items,id',
            'hijab_status_id' => 'required_if:gender,'.Constants::FEMALE_GENDER.'|exists:dropdown_list_items,id',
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
            'password' => 'string|min:8',
            'images'=>'array|min:1',
            'images.*'=>'file|mimes:png,jpg,jpeg',
            'trash_images_ids'=>'array|min:1',
            'trash_images_ids.*'=>'exists:user_images,id',
            'is_active'=>'boolean',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'tiktok' => 'nullable|url',

        ];

    }
}
