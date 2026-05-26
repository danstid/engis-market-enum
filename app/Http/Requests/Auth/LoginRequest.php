<?php

namespace App\Http\Requests\Auth;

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
            'login'    => ['required', 'string'],  // phone or email
            'password' => ['required', 'string', 'min:6'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required'    => 'Phone number or email is required.',
            'password.required' => 'Password is required.',
        ];
    }

    /**
     * Determine if the login value is a phone number.
     */
    public function isPhone(): bool
    {
        return preg_match('/^(\+?234|0)[789][01]\d{8}$/', $this->login) === 1;
    }

    /**
     * Return the credential array for Auth::attempt().
     */
    public function credentials(): array
    {
        $field = $this->isPhone() ? 'phone' : 'email';

        return [
            $field     => $this->login,
            'password' => $this->password,
        ];
    }
}
