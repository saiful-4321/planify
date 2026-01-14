@props([
'name',
'label',
'value' => null,
'type' => 'text',
'required' => false,
'readonly' => false,
'placeholder' => null,
'id' => null,
'inputClass' => null,
])

@php
$id = $id ?? 'input_' . $name . '_' . uniqid();
$placeholder = $placeholder ?? $label;
@endphp

<div class="form-floating {{ $attributes->get('class') }}">
    <input type="{{ $type }}"
        name="{{ $name }}"
        class="form-control {{ $inputClass }} @error($name) is-invalid @enderror"
        id="{{ $id }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $readonly ? 'readonly' : '' }}
        {{ $attributes->except('class') }}>
    <label for="{{ $id }}">{{ $label }} {!! $required ? '<span class="text-danger">*</span>' : '' !!}</label>
    @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>