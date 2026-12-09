<x-layout title="Ventas">
    <section class="panel">
        <div class="section-heading">
            <h1>Ventas</h1>
            <a class="button" href="{{ route('sales.create') }}">Registrar venta</a>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Venta</th>
                        <th scope="col">Producto</th>
                        <th scope="col">Comprador</th>
                        <th scope="col">Vendedor</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <th scope="row">{{ $sale->id }}</th>
                            <td>{{ $sale->product->name }}</td>
                            <td>{{ $sale->buyer->name }}</td>
                            <td>{{ $sale->seller->name }}</td>
                            <td>{{ $sale->quantity }}</td>
                            <td>{{ $sale->formattedTotal() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Aún no hay ventas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $sales->links('components.pagination') }}
    </section>
</x-layout>
