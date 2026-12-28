<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

# Valida los datos del formulario "Nuevo producto".
# Si algo falla, Laravel regresa solo al formulario con los errores y old() lleno;
# el método store() del controlador ni siquiera se ejecuta.
class StoreProductoRequest extends FormRequest
{
    # Antes de validar: el campo llega como texto "Piña, jamón,  mozzarella" y se convierte
    # en la lista ["Piña", "jamón", "mozzarella"] (sin espacios sobrantes, vacíos ni repetidos)
    protected function prepareForValidation(): void
    {
        if (is_string($this->ingredientes)) {
            $lista = collect(explode(',', $this->ingredientes))
                ->map(fn ($i) => trim($i))
                ->filter()
                ->unique(fn ($i) => mb_strtolower($i))
                ->values()
                ->all();

            $this->merge(['ingredientes' => $lista]);
        }
    }

    # Las rutas ya están protegidas con el middleware 'auth', así que cualquier usuario con sesión puede crear productos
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
            # exists: la categoría tiene que existir de verdad en la tabla categorias
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'nombre'       => ['required', 'string', 'max:255'],
            'descripcion'  => ['nullable', 'string', 'max:1000'],
            # Lista de ingredientes: hasta 20, cada uno de máximo 50 caracteres
            'ingredientes'   => ['nullable', 'array', 'max:20'],
            'ingredientes.*' => ['string', 'max:50'],
            # La columna es decimal(8,2): como máximo 999,999.99 y 2 decimales
            'precio'       => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999.99'],
            # Imagen opcional: solo formatos de foto y máximo 2 MB (max se mide en KB)
            'imagen'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            # Los checkbox sin marcar no se envían, por eso son opcionales
            'disponible'   => ['sometimes', 'boolean'],
            'destacado'    => ['sometimes', 'boolean'],
        ];
    }

    # Nombres "bonitos" de los campos para los mensajes de error
    public function attributes(): array
    {
        return [
            'categoria_id' => 'categoría',
            'nombre'       => 'nombre',
            'descripcion'  => 'descripción',
            'ingredientes' => 'ingredientes',
            'precio'       => 'precio',
            'imagen'       => 'imagen',
        ];
    }

    # Mensajes de error en español
    public function messages(): array
    {
        return [
            'required'        => 'El campo :attribute es obligatorio.',
            'string'          => 'El campo :attribute debe ser texto.',
            'integer'         => 'Selecciona una :attribute válida.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'nombre.max'      => 'El nombre no puede tener más de :max caracteres.',
            'descripcion.max' => 'La descripción no puede tener más de :max caracteres.',
            'ingredientes.max'   => 'Máximo :max ingredientes.',
            'ingredientes.*.max' => 'Cada ingrediente puede tener como máximo :max caracteres.',
            'numeric'         => 'El :attribute debe ser un número.',
            'precio.decimal'  => 'El precio puede tener como máximo 2 decimales.',
            'precio.min'      => 'El precio no puede ser negativo.',
            'precio.max'      => 'El precio no puede ser mayor a :max.',
            'imagen.image'    => 'El archivo debe ser una imagen.',
            'imagen.mimes'    => 'La imagen debe ser JPG, PNG o WebP.',
            'imagen.max'      => 'La imagen no puede pesar más de 2 MB.',
            'boolean'         => 'Valor no válido para :attribute.',
        ];
    }
}
