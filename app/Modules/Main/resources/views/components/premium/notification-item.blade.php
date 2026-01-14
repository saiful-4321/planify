@props(['title', 'description', 'time', 'href' => 'javascript: void(0);'])

<a href="{{ $href }}" class="text-reset notification-item d-block dropdown-item position-relative">
    <div class="d-flex align-items-start border-bottom pb-3 mb-2">
        <div class="flex-grow-1">
            <h6 class="mb-1 font-size-14">{{ $title }}</h6>
            <div class="font-size-13 text-muted">
                <p class="mb-1">{{ $description }}</p>
                <p class="mb-0 text-primary font-size-12"><i class="mdi mdi-clock-outline"></i> {{ $time }}</p>
            </div>
        </div>
    </div>
</a>