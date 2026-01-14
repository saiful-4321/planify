@props([
'title' => null,
'subtitle' => null,
'searchRoute' => null,
'searchPlaceholder' => 'Search...',
'searchValue' => request('search')
])

{{--
    Layout Logic:
    - If Title exists: justify-content-between (Left: Title, Right: Actions)
    - If No Title: justify-content-end (Right: Actions)
--}}
<div class="d-flex flex-wrap align-items-center {{ $title ? 'justify-content-between' : 'justify-content-end' }} mb-4">

    <!-- Left Side: Title & Subtitle -->
    @if($title)
    <div class="mb-3 mb-md-0">
        <h4 class="m-0 font-weight-bold text-dark">{{ $title }}</h4>
        @if($subtitle)
        <p class="text-muted mb-0 mt-1">{{ $subtitle }}</p>
        @endif
    </div>
    @endif

    <!-- Right Side: Actions (Search + Buttons) -->
    <div class="d-flex align-items-center gap-3">
        @if($searchRoute)
        <div class="position-relative" style="width: 250px;">
            <form action="{{ $searchRoute }}" method="GET">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 ps-3 text-muted"><i class="bx bx-search"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0" name="search" placeholder="{{ $searchPlaceholder }}" value="{{ $searchValue }}" style="box-shadow: none;">
                </div>
            </form>
        </div>
        @endif

        {{-- Action Buttons --}}
        <div class="d-flex align-items-center gap-2">
            {{ $slot }}
        </div>
    </div>
</div>