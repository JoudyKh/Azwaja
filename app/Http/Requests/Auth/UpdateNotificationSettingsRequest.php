<?php

namespace App\Http\Requests\Auth;

use App\Constants\Constants;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UpdateNotificationSettingsRequest extends FormRequest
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

        return [
            'mail_notify' => 'required|boolean',
            'care_notify' => 'required|boolean',
            'ignore_notify' => 'required|boolean',
            'undo_ignore_notify' => 'required|boolean',
            'new_messages_notify' => 'required|boolean',
            'image_access_notify' => 'required|boolean',
        ];

    }
}
