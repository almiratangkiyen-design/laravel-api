<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items'                => 'required|array|min:1',
            'items.*.product_code' => 'required|string|exists:products,code',
            'items.*.quantity'     => 'required|integer|min:1',
        ];
    }
}
