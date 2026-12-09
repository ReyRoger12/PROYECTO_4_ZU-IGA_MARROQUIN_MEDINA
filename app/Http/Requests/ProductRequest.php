<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('sku'))) {
            $this->merge(['sku' => strtoupper($this->input('sku'))]);
        }
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'category_id' => ['bail', 'required', 'integer', 'min:1', Rule::exists('categories', 'id')],
            'sku' => [
                'bail', 'required', 'string', 'regex:/\A[A-Z0-9][A-Z0-9-]{2,31}\z/',
                Rule::unique('products')->ignore($product?->id),
            ],
            'name' => ['bail', 'required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['bail', 'required', 'numeric', 'min:0.01', 'regex:/\A(?:0|[1-9][0-9]{0,6})(?:\.[0-9]{1,2})?\z/'],
            'stock' => ['bail', 'required', 'integer', 'between:0,1000000'],
            'original_stock' => [$product ? 'required' : 'prohibited', 'integer', 'between:0,1000000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.*' => 'Selecciona una categoría registrada.',
            'sku.unique' => 'Esa clave de producto ya está en uso.',
            'sku.*' => 'La clave debe tener de 3 a 32 caracteres. Usa letras, números o guiones.',
            'name.*' => 'Escribe un nombre de 2 a 120 caracteres.',
            'description.*' => 'La descripción debe ser texto de hasta 500 caracteres.',
            'price.*' => 'Escribe un precio mayor que cero, con punto y hasta dos decimales.',
            'stock.*' => 'Escribe una cantidad entera entre 0 y 1 000 000.',
            'original_stock.*' => 'Vuelve a abrir el formulario para consultar las existencias actuales.',
            'is_active.*' => 'Indica si el producto está activo.',
        ];
    }

    public function productData(): array
    {
        $data = $this->safe()->except(['price', 'original_stock']);
        [$units, $decimals] = array_pad(explode('.', (string) $this->validated('price'), 2), 2, '');

        return [...$data, 'price_cents' => (int) $units * 100 + (int) str_pad($decimals, 2, '0')];
    }
}
