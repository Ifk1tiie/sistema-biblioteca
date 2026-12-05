<label for="title">Título</label>
<input type="text" id="title" name="title" value="{{ old('title', $book->title ?? '') }}" maxlength="255" required>

<label for="author">Autor</label>
<input type="text" id="author" name="author" value="{{ old('author', $book->author ?? '') }}" maxlength="255" required>

<label for="category_id">Categoría</label>
<select id="category_id" name="category_id" required>
    <option value="">— Selecciona una categoría —</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected((string) old('category_id', $book->category_id ?? '') === (string) $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>

<label for="description">Descripción / tema</label>
<textarea id="description" name="description" maxlength="2000">{{ old('description', $book->description ?? '') }}</textarea>

<label for="cost">Costo ($)</label>
<input type="number" id="cost" name="cost" step="0.01" min="0" max="99999.99" value="{{ old('cost', $book->cost ?? '0.00') }}" required>

<label for="total_copies">Cantidad total de ejemplares</label>
<input type="number" id="total_copies" name="total_copies" min="1" max="9999" value="{{ old('total_copies', $book->total_copies ?? 1) }}" required>

<label for="image">Imagen de portada <span class="hint">(JPG, PNG o WEBP, máximo 2 MB)</span></label>
<input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">

@if (!empty($book) && $book->thumbnail_url)
    <div class="current-img">
        <span class="hint">Imagen actual (si subes otra, se reemplaza):</span><br>
        <img src="{{ $book->thumbnail_url }}" alt="Portada actual">
    </div>
@endif