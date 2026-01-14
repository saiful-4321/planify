@props([
'name',
'label',
'value' => null,
'required' => false,
'id' => null,
])

@php
$id = $id ?? 'date_' . $name . '_' . uniqid();
@endphp

<div class="form-floating {{ $attributes->get('class') }}">
    <input type="text"
        name="{{ $name }}"
        class="form-control datepicker @error($name) is-invalid @enderror"
        id="{{ $id }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $label }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->except('class') }}>
    <label for="{{ $id }}">{{ $label }} {!! $required ? '<span class="text-danger">*</span>' : '' !!}</label>
    @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>