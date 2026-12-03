<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Al editar, el nombre actual de la categoría no cuenta como duplicado
        $unique = Rule::unique('categories', 'name');

        if ($category = $this->route('category')) {
            $unique->ignore($category->id);
        }

        return [
            'name' => ['required', 'string', 'min:3', 'max:80', $unique],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la categoría es obligatorio.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'name.max' => 'El nombre no puede pasar de 80 caracteres.',
            'name.unique' => 'Ya existe una categoría con ese nombre.',
        ];
    }
}