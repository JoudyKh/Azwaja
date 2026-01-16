<?php

namespace App\Http\Requests\Advertisement;

use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class CreateAdvertisementRequest extends FormRequest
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
            'file_ar' => 'required|file|mimes:jpeg,png,mp4,avi,mov',
            'file_en' => 'required|file|mimes:jpeg,png,mp4,avi,mov',
            'type' => 'required|string|in:VIDEO,IMAGE',
            'link' => 'nullable|url',
            'text_ar' => 'nullable|string',
            'text_en' => 'nullable|string',
            'from_age' => 'nullable|integer|max:200|min:0',
            'to_age' => 'nullable|integer|max:200|min:0',
        ];
    }
}
