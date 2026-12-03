<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class BuySaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => 'Indica la cantidad a comprar.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'Debes comprar al menos 1 unidad.',
            'quantity.max' => 'No puedes comprar más de 10 unidades a la vez.',
        ];
    }

    // Revisa que haya suficiente stock del producto
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $product = $this->route('product');

            if ($product && $this->integer('quantity') > $product->stock) {
                $validator->errors()->add(
                    'quantity',
                    "Solo quedan {$product->stock} unidades disponibles."
                );
            }
        });
    }
}