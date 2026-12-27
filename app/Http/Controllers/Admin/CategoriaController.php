<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoriaRequest;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    /**
     * Lista las categorías en el orden del menú, con cuántos productos tiene cada una.
     */
    public function index()
    {
        # withCount('productos') agrega $categoria->productos_count sin cargar todos los productos
        $categorias = Categoria::withCount('productos')->orderBy('posicion')->orderBy('nombre')->get();

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    /**
     * Guarda una categoría nueva. El slug lo genera el modelo automáticamente.
     */
    public function store(CategoriaRequest $request)
    {
        $datos = $request->validated();

        # Si no se indicó posición, la categoría va al final del menú
        $datos['posicion'] ??= (int) Categoria::max('posicion') + 1;

        $categoria = Categoria::create($datos);

        return redirect()
            ->route('admin.categorias.index')
            ->with('exito', "Categoría «{$categoria->nombre}» creada (slug: {$categoria->slug}).");
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    /**
     * Actualiza una categoría. Si cambia el nombre, el modelo regenera el slug.
     */
    public function update(CategoriaRequest $request, Categoria $categoria)
    {
        $datos = $request->validated();

        # Si se borró la posición, se conserva la que tenía
        $datos['posicion'] ??= $categoria->posicion;

        $categoria->update($datos);

        return redirect()
            ->route('admin.categorias.index')
            ->with('exito', "Categoría «{$categoria->nombre}» actualizada.");
    }

    /**
     * Elimina una categoría, solo si no tiene productos.
     */
    public function destroy(Categoria $categoria)
    {
        # La llave foránea productos.categoria_id impide borrar una categoría con productos;
        # se revisa antes para mostrar un mensaje claro en lugar de un error de base de datos
        if ($categoria->productos()->exists()) {
            return redirect()
                ->route('admin.categorias.index')
                ->with('error', "No se puede eliminar «{$categoria->nombre}» porque tiene productos. Muévelos a otra categoría o elimínalos primero.");
        }

        $categoria->delete();

        return redirect()
            ->route('admin.categorias.index')
            ->with('exito', "Categoría «{$categoria->nombre}» eliminada.");
    }
}
