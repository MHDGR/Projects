<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|min:2|max:100',
            'description'  => 'nullable|string|max:500',
            'price'        => 'required|integer|min:0',
            'image_url'    => 'nullable|url|max:255',
            'is_available' => 'nullable|boolean',
        ];
    }
}
