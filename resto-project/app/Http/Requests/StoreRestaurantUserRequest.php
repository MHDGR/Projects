<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRestaurantUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|max:100|unique:restaurant_users,email',
            'phone'      => 'required|string|max:15',
            'address'    => 'required|string|max:255',
            'birth_date' => 'required|date|before:today',
            'password'   => 'required|string|min:8',
        ];
    }
}
