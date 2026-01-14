@props([
'name' => 'photo',
'label' => 'Upload Photo',
'value' => null, // The existing image URL
'fallback' => 'assets/images/users/default-user.png',
])

@php
// Use the provided value (existing photo), or a safe fallback
$currentImage = !empty($value) ? asset($value) : asset($fallback);
$previewId = 'preview_' . $name . '_' . uniqid();
$inputId = 'input_' . $name . '_' . uniqid();
@endphp

<div class="text-center {{ $attributes->get('class') }}">
    <div class="mb-4 position-relative mx-auto" style="width: 150px;">
        <div class="avatar-xxl rounded-circle overflow-hidden shadow-lg border border-4 border-white mx-auto position-relative" style="width: 150px; height: 150px;">
            <img src="{{ $currentImage }}"
                alt="profile-image"
                class="img-fluid h-100 w-100 object-cover"
                id="{{ $previewId }}"
                onerror="this.onerror=null;this.src='{{ asset($fallback) }}';"> {{-- Error handling inline --}}

            <label for="{{ $inputId }}" class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-50 text-white p-2 cursor-pointer transition-hover mb-0" style="backdrop-filter: blur(2px);">
                <i class="bx bx-camera fs-5"></i>
                <span class="d-block small">Change</span>
            </label>
        </div>
        <input type="file"
            name="{{ $name }}"
            id="{{ $inputId }}"
            class="d-none"
            accept="image/*"
            onchange="document.getElementById('{{ $previewId }}').src = window.URL.createObjectURL(this.files[0])">
    </div>
</div>