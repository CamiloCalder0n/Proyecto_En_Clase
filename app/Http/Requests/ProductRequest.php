<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // make:request lo genera en false, que devuelve un 403 antes de validar.
        // Quien puede crear o editar se decide en las rutas con el middleware auth.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0|max:9999999999.99',
            'stock'       => 'required|integer|min:0',
            'url'         => 'required|url|max:255',
            'rating'      => 'nullable|numeric|between:0,5',
            // OJO: la tabla se llama table_categories, no categories.
            // Esta regla evita que llegue un category_id inexistente y reviente la clave foranea.
            'category_id' => 'required|exists:table_categories,id',
        ];
    }

    /**
     * Mensajes en español, para que el formulario hable el mismo idioma que el resto del sitio.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',

            'name.max'         => 'El nombre no puede pasar de 255 caracteres.',
            'price.numeric'    => 'El precio debe ser un numero, sin puntos ni simbolos.',
            'price.min'        => 'El precio no puede ser negativo.',
            'stock.integer'    => 'El stock debe ser un numero entero.',
            'stock.min'        => 'El stock no puede ser negativo.',
            'url.url'          => 'Escribe una direccion valida, empezando por http:// o https://',
            'rating.between'   => 'La calificacion va de 0 a 5.',
            'category_id.exists' => 'La categoria seleccionada no existe.',
        ];
    }
}
