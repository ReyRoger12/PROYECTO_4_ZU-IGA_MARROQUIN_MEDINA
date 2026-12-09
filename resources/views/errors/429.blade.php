<x-layout title="Demasiados intentos">
    <section class="panel auth-panel">
        <h1>Demasiados intentos</h1>
        <p>Espera un momento antes de volver a intentarlo.</p>
        <a href="{{ url()->previous() }}">Volver</a>
    </section>
</x-layout>
