@props(['name', 'label', 'options', 'value' => null, 'placeholder' => 'Selecciona una opción'])

@php
    $selected = old($name, $value);
    $selected = is_scalar($selected) ? (string) $selected : '';
@endphp

<div>
    <label for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        {{ $attributes }}>
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $key => $option)
            <option value="{{ $key }}" @selected((string) $key === $selected)>{{ $option }}</option>
        @endforeach
    </select>
    <x-field-error :name="$name" />
</div>
