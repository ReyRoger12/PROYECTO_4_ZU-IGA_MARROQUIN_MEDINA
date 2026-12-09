<x-layout title="Inicio">
    <section class="panel">
        <h1>Hola, {{ auth()->user()->name }}</h1>
        <p>Rol de la cuenta: {{ auth()->user()->role->label() }}</p>
    </section>
</x-layout>
