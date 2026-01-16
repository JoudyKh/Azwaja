<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class CreatePaymentOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Set proper authorization logic if needed
    }

    public function rules()
    {
        return [
            'package_id' => 'required|exists:packages,id',
        ];
    }


}
