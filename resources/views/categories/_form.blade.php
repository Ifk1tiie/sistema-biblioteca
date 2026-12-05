<label for="name">Nombre</label>
<input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" maxlength="100" required>

<label for="description">Descripción <span class="hint">(opcional)</span></label>
<input type="text" id="description" name="description" value="{{ old('description', $category->description ?? '') }}" maxlength="255">