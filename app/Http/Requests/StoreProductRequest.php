<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado a hacer esta petición.
     */
    public function authorize(): bool
    {
        return true; // API abierta, cualquiera puede crear productos
    }

    /**
     * Reglas de validación para crear un producto.
     */
    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ];
    }

    /**
     * Mensajes de error personalizados en español.
     */
    public function messages(): array
    {
        return [
            'name.required'  => 'El nombre del producto es obligatorio.',
            'name.max'       => 'El nombre no puede superar los 255 caracteres.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric'  => 'El precio debe ser un número.',
            'price.min'      => 'El precio no puede ser negativo.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.integer'  => 'El stock debe ser un número entero.',
            'stock.min'      => 'El stock no puede ser negativo.',
        ];
    }
}
