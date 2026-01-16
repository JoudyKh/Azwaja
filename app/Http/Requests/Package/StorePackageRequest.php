<?php

namespace App\Http\Requests\Package;

use App\Constants\Constants;
use App\Rules\CommaSeparated;
use Illuminate\Foundation\Http\FormRequest;

class StorePackageRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'features' => ['required', 'string', new CommaSeparated(Constants::FEATURES)],
            'messages_count' => 'integer',
            'duration' => 'required|integer',
            'old_price' => 'nullable|numeric',
            'new_price' => 'required|numeric',
            'is_free' => 'nullable|integer'
        ];
    }
}
