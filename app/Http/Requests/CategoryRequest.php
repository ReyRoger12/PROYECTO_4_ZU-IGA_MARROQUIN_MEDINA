<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'bail', 'required', 'string', 'min:2', 'max:80', 'regex:/[\p{L}\p{N}]/u',
                Rule::unique('categories')->ignore($this->route('category')?->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Ya existe una categoría con ese nombre.',
            'name.*' => 'Escribe un nombre de 2 a 80 caracteres que incluya letras o números.',
            'description.*' => 'La descripción debe ser texto de hasta 500 caracteres.',
        ];
    }
}
