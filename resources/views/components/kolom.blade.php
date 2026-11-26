@props(['name', 'label', 'value' => '', 'type' => 'text'])
@php($nilai = $attributes->get('readonly') ? $value : old($name, $value))

<div>
    <label class="label" for="{{ $name }}">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        class="isian"
        @unless ($type === 'password') value="{{ is_scalar($nilai) ? $nilai : '' }}" @endunless
        @error($name) aria-invalid="true" @enderror
        {{ $attributes }}
    >
</div>
