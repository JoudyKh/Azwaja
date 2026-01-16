<?php

namespace App\Http\Requests\DropdownList;

use App\Constants\Constants;
use App\Constants\DropdownConstants;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class CreateDropdownListItemRequest extends FormRequest
{
    use HandlesValidationErrorsTrait;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'name' => $this->route('name'),
        ]);
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(Request $request): array
    {
        return [
            'name_ar' => 'required',
            'name_en' => 'required' ,
            'type' => 'required|in:' . DropdownConstants::DROPDOWN_ITEM_MALE_TYPE
                . ',' . DropdownConstants::DROPDOWN_ITEM_FEMALE_TYPE . ',' . DropdownConstants::DROPDOWN_ITEM_ALL_TYPE,
            'parent_item_id'=>'required_if:name,'.DropdownConstants::CITIES.','.DropdownConstants::JOBS.'|exists:dropdown_list_items,id',
            ];
    }
}
