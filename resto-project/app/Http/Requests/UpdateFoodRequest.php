<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFoodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => 'sometimes|required|string|min:2|max:100',
            'description'  => 'sometimes|nullable|string|max:500',
            'price'        => 'sometimes|required|integer|min:0',
            'image_url'    => 'sometimes|nullable|url|max:255',
            'is_available' => 'sometimes|boolean',
        ];
    }
}
