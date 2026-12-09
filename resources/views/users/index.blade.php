<x-layout title="Usuarios">
    <section class="panel">
        <div class="section-heading">
            <h1>Usuarios</h1>
            <a class="button" href="{{ route('users.create') }}">Registrar usuario</a>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Usuario</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Compra</th>
                        <th scope="col">Vende</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $account)
                        <tr>
                            <th scope="row">{{ $account->username }}</th>
                            <td>{{ $account->name }}</td>
                            <td>{{ $account->email }}</td>
                            <td>{{ $account->role->label() }}</td>
                            <td>{{ $account->is_buyer ? 'Sí' : 'No' }}</td>
                            <td>{{ $account->is_seller ? 'Sí' : 'No' }}</td>
                            <td><a href="{{ route('users.edit', $account) }}" aria-label="Editar a {{ $account->username }}">Editar</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Aún no hay usuarios registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links('components.pagination') }}
    </section>
</x-layout>
