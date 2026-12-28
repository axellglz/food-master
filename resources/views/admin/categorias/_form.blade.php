{{-- Campos del formulario de categoría, compartidos por create y edit.
     $categoria es null al crear y el modelo al editar --}}

<div class="campo">
    <label for="nombre">Nombre *</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $categoria?->nombre) }}" maxlength="100" required autofocus>
    @error('nombre')
        <span class="error">{{ $message }}</span>
    @enderror

    {{-- Vista previa del slug: el valor real lo genera el modelo al guardar.
         El script de abajo solo la actualiza mientras escribes --}}
    <span class="ayuda">
        Slug (automático): <code id="slug-preview" class="slug-etiqueta">{{ $categoria?->slug ?? '—' }}</code>
    </span>
</div>

<div class="campo">
    <label for="posicion">Posición en el menú</label>
    <input type="number" id="posicion" name="posicion" value="{{ old('posicion', $categoria?->posicion) }}" min="0" max="9999" step="1">
    <span class="ayuda">Las de número más bajo aparecen primero. Si la dejas vacía, {{ $categoria ? 'se conserva la actual' : 'va al final' }}.</span>
    @error('posicion')
        <span class="error">{{ $message }}</span>
    @enderror
</div>

<script>
    // Convierte el nombre en slug igual que Str::slug(): minúsculas, sin acentos, espacios -> guiones
    (() => {
        const nombre = document.getElementById('nombre');
        const preview = document.getElementById('slug-preview');
        const slug = (texto) => texto
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .toLowerCase().trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
        nombre.addEventListener('input', () => { preview.textContent = slug(nombre.value) || '—'; });
    })();
</script>
