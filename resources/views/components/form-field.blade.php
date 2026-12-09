@props(['name', 'label', 'value' => null, 'type' => 'text'])

@php
    $input = old($name, $value);
    $input = is_scalar($input) ? $input : '';
@endphp

<div>
    <label for="{{ $name }}">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}"
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes }}>{{ $input }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
            @if ($type !== 'password') value="{{ $input }}" @endif
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes }}>
    @endif
    <x-field-error :name="$name" />
</div>
