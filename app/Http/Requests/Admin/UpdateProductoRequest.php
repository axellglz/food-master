<?php

namespace App\Http\Requests\Admin;

# Valida el formulario "Editar producto".
# Hereda todas las reglas y mensajes de StoreProductoRequest y solo agrega la casilla "quitar imagen".
class UpdateProductoRequest extends StoreProductoRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'quitar_imagen' => ['sometimes', 'boolean'],
        ];
    }
}
