<?php

namespace App\Http\Requests\Report;

use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class CreateReportRequest extends FormRequest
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
            'accused_id' => 'required|exists:users,id',
            'accused_message_id' => 'required|exists:messages,id',
            'reason' => 'required',
        ];
    }
}
