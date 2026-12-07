@props(['name', 'label', 'type' => 'text', 'value' => null])

<div class="fieldset">
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $type === 'password' ? '' : old($name, $value) }}"
        {{ $attributes->class(['input w-full', 'input-error' => $errors->has($name)]) }}
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
    >
    @error($name)
        <p id="{{ $name }}-error" class="text-error text-sm" role="alert">{{ $message }}</p>
    @enderror
</div>