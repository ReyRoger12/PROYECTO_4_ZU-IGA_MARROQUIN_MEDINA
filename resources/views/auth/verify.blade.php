<x-layout title="Verificar acceso">
    <section class="panel auth-panel">
        <h1>Verifica tu acceso</h1>
        <p>Escribe el código de 6 dígitos que enviamos a tu correo. Tienes 5 minutos para usarlo.</p>
        <form action="{{ route('login.verify.store') }}" method="post" class="form">
            @csrf
            <div>
                <label for="code">Código de acceso</label>
                <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}"
                    @error('code') aria-invalid="true" aria-describedby="code-error" @enderror required autofocus>
                <x-field-error name="code" />
            </div>
            <button type="submit">Verificar código</button>
        </form>
        <p><a href="{{ route('login') }}">Volver al inicio de sesión</a></p>
    </section>
</x-layout>
