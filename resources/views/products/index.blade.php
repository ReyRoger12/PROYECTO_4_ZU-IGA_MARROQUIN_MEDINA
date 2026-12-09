<x-layout title="Productos">
    <section class="panel">
        <div class="section-heading">
            <h1>Productos</h1>
            <a class="button" href="{{ route('products.create') }}">Registrar producto</a>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Clave</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Categoría</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Existencias</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <th scope="row">{{ $product->sku }}</th>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>{{ $product->formattedPrice() }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>{{ $product->is_active ? 'Activo' : 'Inactivo' }}</td>
                            <td><a href="{{ route('products.edit', $product) }}" aria-label="Editar {{ $product->sku }}">Editar</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Aún no hay productos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links('components.pagination') }}
    </section>
</x-layout>
