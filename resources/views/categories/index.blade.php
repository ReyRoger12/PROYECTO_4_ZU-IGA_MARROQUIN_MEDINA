<x-layout title="Categorías">
    <section class="panel">
        <div class="section-heading">
            <h1>Categorías</h1>
            <a class="button" href="{{ route('categories.create') }}">Registrar categoría</a>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <th scope="row">{{ $category->name }}</th>
                            <td>{{ $category->description }}</td>
                            <td><a href="{{ route('categories.edit', $category) }}" aria-label="Editar {{ $category->name }}">Editar</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="3">Aún no hay categorías registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $categories->links('components.pagination') }}
    </section>
</x-layout>
