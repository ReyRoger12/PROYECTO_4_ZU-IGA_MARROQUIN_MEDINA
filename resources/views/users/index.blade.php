
@extends('layouts.app')

@section('content')

    <h1>Usuarios</h1>

    {{-- Botón para registrar un nuevo usuario --}}
    @can('create', App\Models\User::class)

        <a class="btn" href="{{ route('usuarios.create') }}">
            Nuevo usuario
        </a>

    @endcan

    {{-- Tabla de usuarios registrados --}}
    <table>

        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Comprador</th>
                <th>Vendedor</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @foreach($users as $u)

                <tr>

                    {{-- Información del usuario --}}
                    <td>{{ $u->name }}</td>

                    <td>{{ $u->email }}</td>

                    <td>{{ $u->role }}</td>

                    <td>
                        {{ $u->is_buyer ? 'Sí' : 'No' }}
                    </td>

                    <td>
                        {{ $u->is_seller ? 'Sí' : 'No' }}
                    </td>

                    {{-- Acciones disponibles --}}
                    <td>

                        {{-- Editar usuario --}}
                        @can('update', $u)

                            <a href="{{ route('usuarios.edit', $u) }}">
                                Editar
                            </a>

                        @endcan

                        {{-- Eliminar usuario --}}
                        @can('delete', $u)

                            <form
                                method="POST"
                                action="{{ route('usuarios.destroy', $u) }}"
                            >

                                @csrf

                                @method('DELETE')

                                <button class="danger" type="submit">
                                    Eliminar
                                </button>

                            </form>

                        @endcan

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    {{-- Paginación de usuarios --}}
    {{ $users->links() }}

@endsection
