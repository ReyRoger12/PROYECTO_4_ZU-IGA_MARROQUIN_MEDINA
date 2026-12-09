
<div class="form-group">
    <label for="name">Nombre</label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $product->name ?? '') }}"
        minlength="3"
        maxlength="150"
        required
    >
</div>

<div class="form-group">
    <label for="description">Descripción</label>
    <textarea
        id="description"
        name="description"
        minlength="20"
        required
    >{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label for="price">Precio</label>
    <input
        type="number"
        id="price"
        name="price"
        min="0.01"
        step="0.01"
        value="{{ old('price', $product->price ?? '') }}"
        required
    >
</div>

<div class="form-group">
    <label for="stock">Inventario</label>
    <input
        type="number"
        id="stock"
        name="stock"
        min="1"
        value="{{ old('stock', $product->stock ?? 1) }}"
        required
    >
</div>

<div class="form-group">
    <label for="categories">
        Categorías (selección múltiple)
    </label>

    <select
        id="categories"
        name="categories[]"
        multiple
        required
    >
        @foreach($categories as $category)
            <option
                value="{{ $category->id }}"
                @selected(in_array(
                    $category->id,
                    old(
                        'categories',
                        isset($product)
                            ? $product->categories->pluck('id')->all()
                            : []
                    )
                ))
            >
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="images">
        Imágenes (máximo 6, 4 MB cada una)
    </label>

    <input
        type="file"
        id="images"
        name="images[]"
        accept="image/jpeg,image/png,image/webp"
        multiple
    >
</div>
