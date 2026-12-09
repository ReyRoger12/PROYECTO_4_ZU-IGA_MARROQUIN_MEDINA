@php($title = $product->exists ? 'Editar producto' : 'Registrar producto')

<x-layout :title="$title">
    <section class="panel form-panel">
        <h1>{{ $title }}</h1>
        @if ($categories->isEmpty())
            <p>Para registrar un producto, primero <a href="{{ route('categories.create') }}">registra una categoría</a>.</p>
        @else
            <form method="post" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="form">
                @csrf
                @if ($product->exists)
                    @method('PATCH')
                    <input type="hidden" name="original_stock" value="{{ $product->stock }}">
                    <x-field-error name="original_stock" />
                @endif
                <x-form-select name="category_id" label="Categoría" :options="$categories" :value="$product->category_id" required />
                <x-form-field name="sku" label="Clave del producto" :value="$product->sku" minlength="3" maxlength="32" required />
                <x-form-field name="name" label="Nombre" :value="$product->name" minlength="2" maxlength="120" required />
                <x-form-field name="description" label="Descripción" type="textarea" :value="$product->description" maxlength="500" rows="4" />
                <x-form-field name="price" label="Precio unitario" type="number" :value="$product->exists ? $product->formattedPrice() : null"
                    min="0.01" max="9999999.99" step="0.01" required />
                <x-form-field name="stock" label="Existencias" type="number" :value="$product->stock" min="0" max="1000000" step="1" required />
                @error('stock')
                    @if ($product->exists)
                        <p class="hint">Existencias actuales: {{ $product->stock }}</p>
                    @endif
                @enderror
                <x-form-checkbox name="is_active" label="Producto activo" :value="$product->is_active" />
                <div class="actions">
                    <button type="submit">Guardar producto</button>
                    <a href="{{ route('products.index') }}">Cancelar</a>
                </div>
            </form>
        @endif
    </section>
</x-layout>
