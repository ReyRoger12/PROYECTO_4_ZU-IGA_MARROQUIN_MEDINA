
{{-- Campo: Nombre --}}
<div class="form-group">

    <label for="name">Nombre</label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $user->name ?? '') }}"
        minlength="3"
        required
    >

</div>

{{-- Campo: Usuario --}}
<div class="form-group">

    <label for="username">Usuario</label>

    <input
        type="text"
        id="username"
        name="username"
        value="{{ old('username', $user->username ?? '') }}"
        minlength="3"
        required
    >

</div>

{{-- Campo: Correo electrónico --}}
<div class="form-group">

    <label for="email">Correo</label>

    <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email', $user->email ?? '') }}"
        required
    >

</div>

{{-- Campo: Contraseña --}}
<div class="form-group">

    <label for="password">
        Contraseña (mínimo 10 caracteres; dejar vacía al editar)
    </label>

    <input
        type="password"
        id="password"
        name="password"
        minlength="10"
        @required(!isset($user))
    >

</div>

{{-- Campo: Confirmar contraseña --}}
<div class="form-group">

    <label for="password_confirmation">
        Confirmar contraseña
    </label>

    <input
        type="password"
        id="password_confirmation"
        name="password_confirmation"
    >

</div>

{{-- Campo: Rol --}}
<div class="form-group">

    <label for="role">Rol</label>

    <select id="role" name="role">

        <option value="Cliente">Cliente</option>

        <option value="Gerente">Gerente</option>

    </select>

</div>

{{-- Opción: Comprador --}}
<div class="form-group">

    <label>
        <input
            style="width: auto; display: inline;"
            type="checkbox"
            name="is_buyer"
            value="1"
            @checked(old('is_buyer', $user->is_buyer ?? false))
        >

        Comprador
    </label>

</div>

{{-- Opción: Vendedor --}}
<div class="form-group">

    <label>
        <input
            style="width: auto; display: inline;"
            type="checkbox"
            name="is_seller"
            value="1"
            @checked(old('is_seller', $user->is_seller ?? false))
        >

        Vendedor
    </label>

</div>
