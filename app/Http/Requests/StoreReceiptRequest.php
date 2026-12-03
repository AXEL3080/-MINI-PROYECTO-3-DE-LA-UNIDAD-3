<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receipt' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'receipt.required' => 'Debes seleccionar un comprobante.',
            'receipt.file' => 'El comprobante debe ser un archivo.',
            'receipt.mimes' => 'El comprobante debe ser PDF, JPG o PNG.',
            'receipt.max' => 'El comprobante no puede pesar más de 4 MB.',
        ];
    }
}