<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'buyer_id' => ['bail', 'required', 'integer', 'min:1', Rule::exists('users', 'id')->where('is_buyer', true)],
            'seller_id' => ['bail', 'required', 'integer', 'min:1', Rule::exists('users', 'id')->where('is_seller', true)],
            'product_id' => ['bail', 'required', 'integer', 'min:1', Rule::exists('products', 'id')->where('is_active', true)],
            'quantity' => ['bail', 'required', 'integer', 'between:1,1000000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['buyer_id', 'seller_id'])) {
                    return;
                }

                if ((int) $this->input('buyer_id') === (int) $this->input('seller_id')) {
                    $validator->errors()->add('seller_id', 'El comprador y el vendedor deben ser personas distintas.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'buyer_id.*' => 'Selecciona un usuario habilitado como comprador.',
            'seller_id.*' => 'Selecciona un usuario habilitado como vendedor.',
            'product_id.*' => 'Selecciona un producto activo.',
            'quantity.*' => 'Escribe una cantidad entera entre 1 y 1 000 000.',
        ];
    }
}
