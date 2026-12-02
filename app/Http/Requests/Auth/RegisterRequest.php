<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'min:3', 'max:50', 'unique:users,username'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'class_unit' => ['nullable', 'string', 'max:50'],
            'nis' => ['nullable', 'string', 'max:30', Rule::unique('users', 'nis')],
            'user_type' => ['nullable', Rule::in(['siswa', 'guru'])],
            // role sengaja TIDAK boleh di-set user; default 'user'. Password auto-hashed.
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
