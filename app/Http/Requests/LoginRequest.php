<?php

// File: app/Http/Requests/LoginRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'    => ['required', 'string'],
            'password' => ['required', 'min:4'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Please enter your account ID or email address.',
            'password.required' => 'Please enter your password.',
            'password.min'      => 'Password must be at least 4 characters.',
        ];
    }
}
