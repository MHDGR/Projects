<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePilotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'     => 'required|string|max:50',
            'last_name'      => 'required|string|max:50',
            'personnel_code' => 'required|string|max:10|unique:pilots,personnel_code',
            'phone'          => 'required|string|max:15',
            'email'          => 'required|email|max:100|unique:pilots,email',
            'password'       => 'required|string|min:8',
            'status'         => 'nullable|in:active,inactive,suspended,on_leave',
        ];
    }
}
