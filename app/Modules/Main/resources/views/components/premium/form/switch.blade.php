@props([
'name',
'label',
'value' => 1,
'checked' => false,
'id' => null,
])

@php
$id = $id ?? 'switch_' . $name . '_' . uniqid();
@endphp

<div class="form-check form-switch p-3 bg-white rounded shadow-sm border {{ $attributes->get('class') }}">
    <input class="form-check-input ms-0 me-3"
        type="checkbox"
        name="{{ $name }}"
        value="{{ $value }}"
        id="{{ $id }}"
        {{ $checked ? 'checked' : '' }}
        {{ $attributes->except('class') }}>
    <label class="form-check-label fw-medium cursor-pointer" for="{{ $id }}">
        {{ $label }}
    </label>
</div>