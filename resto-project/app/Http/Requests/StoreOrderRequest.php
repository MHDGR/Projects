<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items'               => 'required|array|min:1',
            'items.*.food_id'     => 'required|integer|exists:foods,id',
            'items.*.quantity'    => 'required|integer|min:1|max:100',
            'discount'            => 'nullable|integer|min:0',
            'tax'                 => 'nullable|integer|min:0',
            'status'              => 'nullable|in:pending,paid,cancelled',
        ];
    }
}
