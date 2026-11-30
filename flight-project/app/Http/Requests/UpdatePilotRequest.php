<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePilotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pilot = $this->route('pilot');

        return [
            'first_name'     => 'sometimes|required|string|max:50',
            'last_name'      => 'sometimes|required|string|max:50',
            'personnel_code' => ['sometimes', 'required', 'string', 'max:10', Rule::unique('pilots', 'personnel_code')->ignore($pilot)],
            'phone'          => 'sometimes|required|string|max:15',
            'email'          => ['sometimes', 'required', 'email', 'max:100', Rule::unique('pilots', 'email')->ignore($pilot)],
            'password'       => 'sometimes|required|string|min:8',
            'status'         => 'sometimes|in:active,inactive,suspended,on_leave',
        ];
    }
}
