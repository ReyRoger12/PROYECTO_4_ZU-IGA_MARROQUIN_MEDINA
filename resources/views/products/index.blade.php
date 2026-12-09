
@extends('layouts.app')

@section('content')

    <h1>Catálogo de productos</h1>

    {{-- Botón para publicar productos --}}
    @auth
        @can('create', App\Models\Product::class)
            <p>
                <a class="btn" href="{{ route('products.create') }}">
                    Publicar producto
                </a>
            </p>
        @endcan
    @endauth

    {{-- Listado de productos --}}
    <div class="grid">

        @forelse($products as $product)

            <article class="item">

                <h3>{{ $product->name }}</h3>

                <p>
                    {{ Str::limit($product->description, 120) }}
                </p>

                <p>
                    <strong>
                        ${{ number_format($product->price, 2) }}
                    </strong>
                    · Existencias: {{ $product->stock }}
                </p>

                <p class="muted">
                    Vende: {{ $product->seller->name }}
                </p>

                {{-- Imágenes del producto --}}
                @foreach($product->images as $image)
                    <img
                        style="max-width: 90px;"
                        src="{{ asset('storage/' . $image->path) }}"
                        alt="Imagen de {{ $product->name }}"
                    >
                @endforeach

                {{-- Opciones según el usuario --}}
                @auth

                    @if(auth()->id() === $product->seller_id)

                        <a href="{{ route('products.edit', $product) }}">
                            Editar
                        </a>

                    @else

                        <a class="btn" href="{{ route('products.buy', $product) }}">
                            Comprar
                        </a>

                    @endif

                @else

                    <a href="{{ route('login') }}">
                        Inicia sesión para comprar
                    </a>

                @endauth

            </article>

        @empty

            <p>No hay productos publicados.</p>

        @endforelse

    </div>

    {{-- Paginación --}}
    {{ $products->links() }}

@endsection
