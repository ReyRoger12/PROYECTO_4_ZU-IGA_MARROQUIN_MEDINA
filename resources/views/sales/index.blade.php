
@extends('layouts.app')

@section('content')

    <h1>Ventas y tickets</h1>

    {{-- Tabla de ventas registradas --}}
    <table>

        <thead>
            <tr>
                <th>Producto</th>
                <th>Comprador</th>
                <th>Vendedor</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Ticket</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @foreach($sales as $sale)

                <tr>

                    {{-- Información de la venta --}}
                    <td>{{ $sale->product->name }}</td>

                    <td>{{ $sale->buyer->name }}</td>

                    <td>{{ $sale->seller->name }}</td>

                    <td>
                        ${{ number_format($sale->total, 2) }}
                    </td>

                    <td>
                        {{ ucfirst($sale->status) }}
                    </td>

                    {{-- Descargar comprobante --}}
                    <td>
                        <a href="{{ route('sales.ticket', $sale) }}">
                            Descargar
                        </a>
                    </td>

                    {{-- Validar venta --}}
                    <td>

                        @can('validate', $sale)

                            <form
                                method="POST"
                                action="{{ route('sales.validate', $sale) }}"
                            >

                                @csrf

                                <button type="submit">
                                    Validar
                                </button>

                            </form>

                        @endcan

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    {{-- Paginación de ventas --}}
    {{ $sales->links() }}

@endsection
