<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-users') ?? false;
    }

    protected function prepareForValidation(): void
    {
        foreach (['username', 'email'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => strtolower($this->input($field))]);
            }
        }
    }

    public function rules(): array
    {
        $account = $this->route('user');
        $rules = self::rulesFor($account);

        if ($account?->is($this->user())) {
            $rules['role'][] = Rule::in([Role::Administrator->value]);
        }

        return $rules;
    }

    public static function rulesFor(?User $account = null): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'min:2', 'max:100'],
            'username' => ['bail', 'required', 'string', 'regex:/\A[a-z0-9][a-z0-9._-]{2,31}\z/', Rule::unique('users')->ignore($account?->id)],
            'email' => ['bail', 'required', 'string', 'email:rfc', 'max:254', Rule::unique('users')->ignore($account?->id)],
            'role' => ['bail', 'required', Rule::enum(Role::class)],
            'is_buyer' => ['required', 'boolean'],
            'is_seller' => ['required', 'boolean'],
            'password' => [
                'bail',
                $account === null ? 'required' : 'nullable',
                'string',
                'min:12',
                'regex:/\A(?=.*[0-9])(?=.*[\p{L}]).+\z/su',
                'regex:/\A[^\x00]{1,72}\z/s',
                'confirmed',
            ],
        ];
    }

    public function messages(): array
    {
        return self::fieldMessages();
    }

    public static function fieldMessages(): array
    {
        return [
            'name.*' => 'Escribe un nombre de 2 a 100 caracteres.',
            'username.required' => 'Escribe un nombre de usuario.',
            'username.unique' => 'Ese nombre de usuario ya está en uso.',
            'username.*' => 'Usa de 3 a 32 caracteres para el usuario. Puedes usar letras, números, puntos, guiones y guiones bajos.',
            'email.unique' => 'Ese correo ya está registrado.',
            'email.*' => 'Escribe una dirección de correo válida de hasta 254 caracteres.',
            'role.in' => 'Conserva el rol de administrador en tu propia cuenta.',
            'role.*' => 'Selecciona un rol válido.',
            'is_buyer.*' => 'Indica si el usuario puede comprar.',
            'is_seller.*' => 'Indica si el usuario puede vender.',
            'password.required' => 'Escribe una contraseña.',
            'password.min' => 'Usa al menos 12 caracteres en la contraseña.',
            'password.regex' => 'Combina letras y números en una contraseña de hasta 72 bytes.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.*' => 'Escribe una contraseña válida.',
        ];
    }
}
