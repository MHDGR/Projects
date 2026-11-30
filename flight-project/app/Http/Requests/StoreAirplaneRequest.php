<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAirplaneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'               => 'required|string|min:2|max:50',
            'company'            => 'required|string|min:2|max:50',
            'model'              => 'required|string|min:2|max:50',
            'manufacture_year'   => 'required|integer|between:1950,2030',
            'passenger_capacity' => 'required|integer|min:1|max:1000',
            'status'             => 'nullable|in:active,inactive,under_repair',
        ];
    }
}
