<x-layout title="Inicio">
    <section class="panel">
        <h1>Mercado Seguro</h1>
        <p>Consulta y administra productos, categorías y ventas según los permisos de tu cuenta.</p>
        @auth
            <a class="button" href="{{ route('dashboard') }}">Abrir panel</a>
        @else
            <a class="button" href="{{ route('login') }}">Iniciar sesión</a>
        @endauth
    </section>
</x-layout>
