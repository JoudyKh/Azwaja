<?php

namespace App\Http\Requests\User;

use App\Constants\Constants;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminRequest extends FormRequest
{
    use HandlesValidationErrorsTrait;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->role->name==Constants::SUPER_ADMIN_ROLE;

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'username' => 'required|string|max:255|unique:users,username,' . $this->route('admin')->id,
            'email' => 'required|email|max:255|unique:users,email,' . $this->route('admin')->id,
            'name' => 'required|string|max:255',
            'password' => 'string|min:8',
            'gender' => 'required|string|in:' . Constants::MALE_GENDER . ',' . Constants::FEMALE_GENDER,
            'image' => 'file|mimes:png,jpg,jpeg',
            'role_id' => 'required|exists:roles,id',

        ];
    }
}
