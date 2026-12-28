<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductoRequest;
use App\Http\Requests\Admin\UpdateProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductoController extends Controller
{
    /**
     * Lista los productos, los más recientes primero, de 15 en 15.
     */
    public function index()
    {
        # with('categoria') trae las categorías en una sola consulta extra (evita el problema N+1)
        $productos = Producto::with('categoria')->latest()->paginate(15);

        return view('admin.productos.index', compact('productos'));
    }

    /**
     * Muestra el formulario para crear un producto.
     */
    public function create()
    {
        return view('admin.productos.create', [
            'categorias' => $this->categorias(),
        ]);
    }

    /**
     * Guarda un producto nuevo.
     *
     * Cuando este método se ejecuta, StoreProductoRequest ya validó todo;
     * aquí solo se preparan los datos, se sube la imagen y se crea el registro.
     */
    public function store(StoreProductoRequest $request)
    {
        # safe() devuelve SOLO los campos validados; la imagen se maneja aparte
        $datos = $request->safe()->except(['imagen']);
        # Si no se escribió ningún ingrediente, se guarda null en lugar de una lista vacía
        $datos['ingredientes'] = $request->validated('ingredientes') ?: null;

        # Un checkbox sin marcar no se envía: boolean() lo convierte en false en vez de dejarlo vacío
        $datos['disponible'] = $request->boolean('disponible');
        $datos['destacado']  = $request->boolean('destacado');

        # Si se subió una imagen, se guarda en storage/app/public/productos con un nombre único
        # y en la base solo se guarda la ruta relativa (ej. "productos/abc123.jpg")
        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        try {
            $producto = Producto::create($datos);
        } catch (Throwable $e) {
            # Si falla al guardar en la base, se borra la imagen que ya se subió para no dejar archivos huérfanos
            $this->borrarImagen($datos['imagen'] ?? null);

            throw $e;
        }

        return redirect()
            ->route('admin.productos.index')
            ->with('exito', "Producto «{$producto->nombre}» creado correctamente.");
    }

    /**
     * Muestra el formulario para editar un producto.
     * Gracias al Route Model Binding, Laravel busca el producto por su id (o responde 404 si no existe).
     */
    public function edit(Producto $producto)
    {
        return view('admin.productos.edit', [
            'producto'   => $producto,
            'categorias' => $this->categorias(),
        ]);
    }

    /**
     * Actualiza un producto existente.
     */
    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $datos = $request->safe()->except(['imagen', 'quitar_imagen']);
        $datos['ingredientes'] = $request->validated('ingredientes') ?: null;
        $datos['disponible'] = $request->boolean('disponible');
        $datos['destacado']  = $request->boolean('destacado');

        $imagenAnterior = $producto->imagen;
        $imagenNueva    = null;

        if ($request->hasFile('imagen')) {
            # Se sube la nueva imagen; la anterior se borra solo DESPUÉS de guardar con éxito
            $imagenNueva = $request->file('imagen')->store('productos', 'public');
            $datos['imagen'] = $imagenNueva;
        } elseif ($request->boolean('quitar_imagen')) {
            $datos['imagen'] = null;
        }

        try {
            $producto->update($datos);
        } catch (Throwable $e) {
            # Si falla, se borra la imagen recién subida y el producto se queda con la que tenía
            $this->borrarImagen($imagenNueva);

            throw $e;
        }

        # Si la imagen cambió (por una nueva o porque se quitó), se borra el archivo viejo del disco
        if (array_key_exists('imagen', $datos) && $imagenAnterior !== $datos['imagen']) {
            $this->borrarImagen($imagenAnterior);
        }

        return redirect()
            ->route('admin.productos.index')
            ->with('exito', "Producto «{$producto->nombre}» actualizado correctamente.");
    }

    /**
     * Elimina un producto y su imagen.
     */
    public function destroy(Producto $producto)
    {
        $nombre = $producto->nombre;
        $imagen = $producto->imagen;

        $producto->delete();

        # El archivo se borra después del registro: si el delete fallara, la imagen seguiría ahí
        $this->borrarImagen($imagen);

        return redirect()
            ->route('admin.productos.index')
            ->with('exito', "Producto «{$nombre}» eliminado.");
    }

    /**
     * Categorías para el <select> del formulario, en el mismo orden que en el menú.
     */
    private function categorias()
    {
        return Categoria::orderBy('posicion')->get(['id', 'nombre']);
    }

    /**
     * Borra una imagen del disco 'public' si existe la ruta.
     */
    private function borrarImagen(?string $ruta): void
    {
        if ($ruta) {
            Storage::disk('public')->delete($ruta);
        }
    }
}
