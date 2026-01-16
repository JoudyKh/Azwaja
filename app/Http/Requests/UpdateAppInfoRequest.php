<?php

namespace App\Http\Requests;

use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAppInfoRequest extends FormRequest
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
            'twitter' => 'required|url',
            'facebook' => 'required|url',
            'instagram' => 'required|url',
            'youtube' => 'required|url',
            'app_store_url' => 'required|url',
            'google_play_url' => 'required|url',
            'privacy_policy_ar' => 'required',
            'privacy_policy_en' => 'required',
            'about_us_ar' => 'required',
            'about_us_en' => 'required',
            'free_messages_count'=>'integer',
        ];
    }
}
