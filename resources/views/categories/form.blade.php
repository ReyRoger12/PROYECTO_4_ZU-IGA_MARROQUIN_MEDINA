@php($title = $category->exists ? 'Editar categoría' : 'Registrar categoría')

<x-layout :title="$title">
    <section class="panel form-panel">
        <h1>{{ $title }}</h1>
        <form method="post" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="form">
            @csrf
            @if ($category->exists)
                @method('PATCH')
            @endif
            <x-form-field name="name" label="Nombre" :value="$category->name" minlength="2" maxlength="80" required />
            <x-form-field name="description" label="Descripción" type="textarea" :value="$category->description" maxlength="500" rows="4" />
            <div class="actions">
                <button type="submit">Guardar categoría</button>
                <a href="{{ route('categories.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</x-layout>
