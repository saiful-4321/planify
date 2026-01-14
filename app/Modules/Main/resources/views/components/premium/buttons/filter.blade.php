@props(['width' => '320px'])

<div class="dropdown">
    <button class="btn btn-white d-flex align-items-center dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
        <i class="bx bx-filter me-2"></i> Filter
    </button>
    <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-3 mt-2" style="width: {{ $width }}; border-radius: 12px;">
        {{ $slot }}
    </div>
</div>