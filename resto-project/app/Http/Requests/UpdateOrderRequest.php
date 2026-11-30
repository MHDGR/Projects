<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items'               => 'sometimes|required|array|min:1',
            'items.*.food_id'     => 'required_with:items|integer|exists:foods,id',
            'items.*.quantity'    => 'required_with:items|integer|min:1|max:100',
            'discount'            => 'sometimes|integer|min:0',
            'tax'                 => 'sometimes|integer|min:0',
            'status'              => 'sometimes|in:pending,paid,cancelled',
        ];
    }
}
