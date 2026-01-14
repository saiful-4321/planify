@props(['id', 'title', 'subtitle' => '', 'width' => '50'])

<div class="offcanvas offcanvas-end" tabindex="-1" id="{{ $id }}" aria-labelledby="{{ $id }}Label" style="width: {{ $width }}%;">
    <div class="offcanvas-header border-bottom bg-white" style="padding: 1.5rem;">
        <div>
            <h5 class="offcanvas-title font-weight-bold text-dark" id="{{ $id }}Label">{{ $title }}</h5>
            @if($subtitle)
            <p class="text-muted small mb-0 mt-1">{{ $subtitle }}</p>
            @endif
        </div>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0 bg-light">
        {{ $slot }}
    </div>
</div>