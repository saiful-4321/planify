@props([
'name',
'label',
'options' => [],
'selected' => null,
'multiple' => false,
'required' => false,
'id' => null,
])

@php
$id = $id ?? 'select_' . $name . '_' . uniqid();
// Helper to determine if an option is selected
$isSelected = function($optionValue) use ($selected) {
if (is_array($selected) || $selected instanceof \Illuminate\Support\Collection) {
return in_array($optionValue, $selected instanceof \Illuminate\Support\Collection ? $selected->toArray() : $selected);
}
return $selected == $optionValue;
};
@endphp

<div class="{{ $attributes->get('class') }}">
    @if($label)
    <label class="form-label fw-bold mb-2">{{ $label }} {!! $required ? '<span class="text-danger">*</span>' : '' !!}</label>
    @endif

    <select name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        class="form-select select2 form-select-lg @error($name) is-invalid @enderror"
        id="{{ $id }}"
        {{ $multiple ? 'multiple' : '' }}
        {{ $required ? 'required' : '' }}
        {{ $attributes->except('class') }}>

        {{-- Add empty option for placeholder if needed (Select2 requirement for single select) --}}
        @if($attributes->has('data-placeholder'))
        <option></option>
        @endif

        @foreach($options as $optionValue => $optionLabel)
        {{-- Handle both simple array (value=>label) and indexed array (value) --}}
        <option value="{{ $optionValue }}" {{ $isSelected($optionValue) ? 'selected' : '' }}>{{ $optionLabel }}</option>
        @endforeach
    </select>

    {{-- Slot is now OUTSIDE the select, suitable for help text --}}
    {{ $slot }}

    @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>