<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAirplaneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'               => 'sometimes|required|string|min:2|max:50',
            'company'            => 'sometimes|required|string|min:2|max:50',
            'model'              => 'sometimes|required|string|min:2|max:50',
            'manufacture_year'   => 'sometimes|required|integer|between:1950,2030',
            'passenger_capacity' => 'sometimes|required|integer|min:1|max:1000',
            'status'             => 'sometimes|in:active,inactive,under_repair',
        ];
    }
}
