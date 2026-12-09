<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class VerifyLoginCodeRequest extends FormRequest
{
    protected $redirectRoute = 'login.verify';

    public function rules(): array
    {
        return ['code' => ['required', 'string', 'regex:/\A[0-9]{6}\z/']];
    }

    public function messages(): array
    {
        return ['code.*' => 'Escribe el código de 6 dígitos que recibiste por correo.'];
    }

    protected function failedValidation(Validator $validator)
    {
        Log::channel('auth')->warning('auth.otp.invalid', ['ip' => $this->ip()]);

        parent::failedValidation($validator);
    }
}
