@props(['name', 'label', 'value' => false])

<div>
    <input type="hidden" name="{{ $name }}" value="0">
    <label class="checkbox">
        <input type="checkbox" name="{{ $name }}" value="1" @checked(in_array(old($name, $value), [true, 1, '1'], true))
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
        {{ $label }}
    </label>
    <x-field-error :name="$name" />
</div>
