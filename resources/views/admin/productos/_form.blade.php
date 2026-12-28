{{-- Campos del formulario de producto, compartidos por create y edit.
     $producto es null al crear y el modelo al editar; por eso se usa "?->"
     old('campo', valor) da prioridad a lo que escribió el usuario si la validación falló --}}

<div class="producto-fila">
    <div class="campo">
        <label for="categoria_id">Categoría *</label>
        <select id="categoria_id" name="categoria_id" required>
            <option value="">Selecciona una categoría</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto?->categoria_id) == $categoria->id)>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
        @error('categoria_id')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="campo">
        <label for="precio">Precio *</label>
        {{-- step="0.01" permite centavos; min="0" evita negativos en el navegador --}}
        <input type="number" id="precio" name="precio" value="{{ old('precio', $producto?->precio) }}" step="0.01" min="0" max="999999.99" required>
        @error('precio')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="campo">
    <label for="nombre">Nombre *</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $producto?->nombre) }}" maxlength="255" required>
    @error('nombre')
        <span class="error">{{ $message }}</span>
    @enderror
</div>

<div class="campo">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="3" maxlength="1000">{{ old('descripcion', $producto?->descripcion) }}</textarea>
    @error('descripcion')
        <span class="error">{{ $message }}</span>
    @enderror
</div>

<div class="campo">
    <label for="ingredientes">Ingredientes</label>
    {{-- En la base es una lista; en el formulario se edita como texto separado por comas.
         old() puede traer la lista ya convertida (si falló la validación), por eso se revisa si es arreglo --}}
    @php($ingredientes = old('ingredientes', $producto?->ingredientes))
    <input type="text" id="ingredientes" name="ingredientes"
           value="{{ is_array($ingredientes) ? implode(', ', $ingredientes) : $ingredientes }}"
           placeholder="Ej. Piña, jamón, mozzarella">
    <span class="ayuda">Sepáralos con comas. Se muestran como etiquetas en el menú.</span>
    @if ($errors->has('ingredientes') || $errors->has('ingredientes.*'))
        <span class="error">{{ $errors->first('ingredientes') ?: $errors->first('ingredientes.*') }}</span>
    @endif
</div>

<div class="campo">
    <label for="imagen">
        {{ $producto?->imagen ? 'Cambiar imagen' : 'Imagen' }} (JPG, PNG o WebP, máx. 2 MB)
    </label>

    <div class="zona-imagen">
        {{-- Al editar, se muestra la imagen actual --}}
        @if ($producto?->imagen)
            <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="vista-previa">
        @endif

        {{-- Por seguridad, el navegador no deja rellenar un input file con old(): si hay error, hay que elegir la imagen otra vez --}}
        <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
        @error('imagen')
            <span class="error">{{ $message }}</span>
        @enderror

        @if ($producto?->imagen)
            <label class="casilla">
                <input type="checkbox" name="quitar_imagen" value="1" @checked(old('quitar_imagen'))>
                Quitar la imagen actual
            </label>
        @endif
    </div>
</div>

{{-- value="1" hace que el checkbox marcado se envíe como 1 (true).
     Si hubo errores se respeta lo que el usuario marcó; si no, se usa el valor del producto
     (o "Disponible" marcado al crear, igual que el default de la base) --}}
<div class="producto-opciones">
    <label class="casilla">
        <input type="checkbox" name="disponible" value="1"
               @checked($errors->any() ? old('disponible') : ($producto?->disponible ?? true))>
        Disponible
    </label>

    <label class="casilla">
        <input type="checkbox" name="destacado" value="1"
               @checked($errors->any() ? old('destacado') : ($producto?->destacado ?? false))>
        Destacado (aparece en la página de inicio)
    </label>
</div>
<span class="ayuda">Inicio muestra solo los 3 primeros destacados disponibles (los de menor ID). Si quieres que aparezca uno en particular, desmarca otros.</span>
