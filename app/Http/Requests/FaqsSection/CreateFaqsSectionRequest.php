<?php

namespace App\Http\Requests\FaqsSection;

use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class CreateFaqsSectionRequest extends FormRequest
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
            'name_ar' => 'required',
            'name_en' => 'required',
            'type' => 'required|in:FAQS,HELP_CENTER',
            'image_ar' => 'required|file|mimes:png,jpg,jpeg',
            'image_en' => 'required|file|mimes:png,jpg,jpeg',
        ];
    }
}
