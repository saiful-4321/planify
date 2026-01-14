@props([
'title' => null,
'size' => '' // modal-lg, modal-sm, modal-xl
])

<div class="modal-dialog {{ $size }} modal-dialog-centered">
    <div class="modal-content border-0 shadow-2xl" style="border-radius: 16px;">
        <!-- Header -->
        <div class="modal-header border-bottom-0 pb-0 px-4 pt-4 align-items-center">
            @if($title)
            <h5 class="modal-title fw-bold text-dark fs-5">{{ $title }}</h5>
            @endif
            <button type="button" class="btn-close opacity-50" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Content (Body + Footer) -->
        {{ $slot }}
    </div>
</div>