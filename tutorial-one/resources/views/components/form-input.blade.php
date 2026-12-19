
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => ''
])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}hi</label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes }}
    >

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
