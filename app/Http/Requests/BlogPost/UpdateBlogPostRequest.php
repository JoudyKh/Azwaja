<?php

namespace App\Http\Requests\BlogPost;

use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBlogPostRequest extends FormRequest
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
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|file|mimes:png,jpg,jpeg',
            'tags' => 'nullable|array',
            'tags.*.name' => ['required', 'string'],
            'tags.*.type' => ['required', 'in:tag,keyword'],
            'lan' => 'required|in:en,ar',
            'main_keyword' => 'string',
        ];
    }
}
