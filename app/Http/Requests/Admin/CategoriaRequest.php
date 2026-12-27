<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

# Valida el formulario de categoría (sirve para crear y para editar).
# El slug no se valida aquí: lo genera el modelo Categoria a partir del nombre.
class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            # unique: no puede haber dos categorías con el mismo nombre.
            # ignore(): al editar, la categoría actual no cuenta como repetida consigo misma.
            # ($this->route('categoria') es null al crear, y el modelo al editar)
            'nombre'   => [
                'required', 'string', 'max:100',
                Rule::unique('categorias', 'nombre')->ignore($this->route('categoria')),
            ],
            # Opcional: si se deja vacía, el controlador la manda al final
            'posicion' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre'   => 'nombre',
            'posicion' => 'posición',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max'      => 'El nombre no puede tener más de :max caracteres.',
            'nombre.unique'   => 'Ya existe una categoría con ese nombre.',
            'posicion.integer'=> 'La posición debe ser un número entero.',
            'posicion.min'    => 'La posición no puede ser negativa.',
            'posicion.max'    => 'La posición no puede ser mayor a :max.',
        ];
    }
}
