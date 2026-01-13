<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'display_name' => 'sometimes|string|max:255',
            'profile_image' => 'nullable|string|max:255',
            'alternate_phone' => 'nullable|string|max:20|regex:/^\+?[1-9]\d{1,14}$/',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'timezone' => 'nullable|timezone',
            'language' => 'nullable|string|max:10',
        ];
    }
}