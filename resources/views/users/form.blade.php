@php
    use App\Enums\Role;

    $title = $account->exists ? 'Editar usuario' : 'Registrar usuario';
    $roles = $account->is(auth()->user()) ? [Role::Administrator] : Role::cases();
    $roleOptions = collect($roles)->mapWithKeys(fn (Role $role) => [$role->value => $role->label()]);
@endphp

<x-layout :title="$title">
    <section class="panel form-panel">
        <h1>{{ $title }}</h1>
        <form method="post" action="{{ $account->exists ? route('users.update', $account) : route('users.store') }}" class="form">
            @csrf
            @if ($account->exists)
                @method('PATCH')
            @endif
            <x-form-field name="name" label="Nombre" :value="$account->name" minlength="2" maxlength="100" required />
            <x-form-field name="username" label="Usuario" :value="$account->username" autocomplete="off" minlength="3" maxlength="32" required />
            <x-form-field name="email" label="Correo electrónico" type="email" :value="$account->email" maxlength="254" required />
            <x-form-select name="role" label="Rol" :options="$roleOptions" :value="$account->role->value" required />
            <x-form-checkbox name="is_buyer" label="Puede comprar" :value="$account->is_buyer" />
            <x-form-checkbox name="is_seller" label="Puede vender" :value="$account->is_seller" />
            @if ($account->exists)
                <p class="hint">Deja la contraseña en blanco si quieres conservarla.</p>
            @endif
            <x-form-field name="password" label="Contraseña" type="password" autocomplete="new-password" minlength="12" :required="! $account->exists" />
            <x-form-field name="password_confirmation" label="Confirma la contraseña" type="password" autocomplete="new-password" minlength="12" :required="! $account->exists" />
            <div class="actions">
                <button type="submit">Guardar usuario</button>
                <a href="{{ route('users.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</x-layout>
