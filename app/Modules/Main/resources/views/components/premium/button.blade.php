@props([
'icon' => null,
'variant' => 'white', // white, black, light, primary, etc.
'type' => 'button',
'href' => null,
])

@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn btn-' . $variant . ' d-flex align-items-center']) }}>
    @if($icon)
    <i class="bx {{ $icon }} me-2"></i>
    @endif
    {{ $slot }}
</a>
@else
<button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn btn-' . $variant . ' d-flex align-items-center']) }}>
    @if($icon)
    <i class="bx {{ $icon }} me-2"></i>
    @endif
    {{ $slot }}
</button>
@endif