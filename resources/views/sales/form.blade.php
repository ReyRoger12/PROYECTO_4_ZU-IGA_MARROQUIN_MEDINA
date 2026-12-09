<x-layout title="Registrar venta">
    <section class="panel form-panel">
        <h1>Registrar venta</h1>
        @if ($buyers->isEmpty() || $sellers->isEmpty() || $products->isEmpty())
            <p>Para registrar una venta, hace falta un comprador, un vendedor distinto y un producto activo con existencias.</p>
        @endif
        <form method="post" action="{{ route('sales.store') }}" class="form">
            @csrf
            <x-form-select name="buyer_id" label="Comprador" :options="$buyers" required />
            <x-form-select name="seller_id" label="Vendedor" :options="$sellers" required />
            <x-form-select name="product_id" label="Producto" :options="$products" required />
            <x-form-field name="quantity" label="Cantidad" type="number" :value="1" min="1" max="1000000" step="1" required />
            <div class="actions">
                <button type="submit">Guardar venta</button>
                <a href="{{ route('sales.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</x-layout>
