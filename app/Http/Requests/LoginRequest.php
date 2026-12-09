<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    protected $redirectRoute = 'login';

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('username'))) {
            $this->merge(['username' => strtolower($this->input('username'))]);
        }
    }

    public function rules(): array
    {
        return [
            'username' => ['bail', 'required', 'string', 'regex:/\A[a-z0-9][a-z0-9._-]{2,31}\z/'],
            'password' => ['bail', 'required', 'string', 'regex:/\A[^\x00]{1,72}\z/s'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Escribe tu usuario.',
            'username.*' => 'El usuario debe tener de 3 a 32 caracteres y usar letras, números, puntos, guiones o guiones bajos.',
            'password.required' => 'Escribe tu contraseña.',
            'password.*' => 'Escribe una contraseña válida.',
        ];
    }
}
