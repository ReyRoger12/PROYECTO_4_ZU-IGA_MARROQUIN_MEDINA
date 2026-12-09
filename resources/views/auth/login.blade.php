<x-layout title="Iniciar sesión">
    <section class="panel auth-panel">
        <h1>Iniciar sesión</h1>
        <form action="{{ route('login.store') }}" method="post" class="form">
            @csrf
            <div>
                <label for="username">Usuario</label>
                <input id="username" name="username" value="{{ is_string(old('username')) ? old('username') : '' }}" autocomplete="username" maxlength="32"
                    @error('username') aria-invalid="true" aria-describedby="username-error" @enderror required autofocus>
                <x-field-error name="username" />
            </div>
            <div>
                <label for="password">Contraseña</label>
                <input id="password" name="password" type="password" autocomplete="current-password"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror required>
                <x-field-error name="password" />
            </div>
            <button type="submit">Continuar</button>
        </form>
    </section>
</x-layout>
