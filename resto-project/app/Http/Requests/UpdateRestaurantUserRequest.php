<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRestaurantUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'first_name' => 'sometimes|required|string|max:50',
            'last_name'  => 'sometimes|required|string|max:50',
            'email'      => ['sometimes', 'required', 'email', 'max:100', Rule::unique('restaurant_users', 'email')->ignore($user)],
            'phone'      => 'sometimes|required|string|max:15',
            'address'    => 'sometimes|required|string|max:255',
            'birth_date' => 'sometimes|required|date|before:today',
            'password'   => 'sometimes|required|string|min:8',
        ];
    }
}
