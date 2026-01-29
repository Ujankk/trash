<?php

namespace App\Http\Requests\Website\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreWebsiteUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_login' => 'required',
            'user_email' => 'required',
            'plain_password' => 'required',
            'user_url' => 'nullable',
            'role' => 'required'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'user_login' => 'Username',
            'user_email' => 'Email',
            'plain_password' => 'Password',
            'user_url' => 'Website',
        ];
    }
}
