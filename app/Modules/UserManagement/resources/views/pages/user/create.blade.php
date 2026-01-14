@extends('Main::layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="m-0 font-weight-bold text-dark">{{ $data->method }} User</h4>
            <p class="text-muted mb-0">Manage user details and permissions</p>
        </div>
        <a href="{{ route('dashboard.user') }}" class="btn btn-outline-secondary d-flex align-items-center shadow-sm">
            <i class="bx bx-arrow-back me-2"></i> Back to List
        </a>
    </div>

    <x-Main::premium.panel class="overflow-hidden">
        <form action="{{ $data->action }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if(!empty($data->item))
            @method('PUT')
            <input type="hidden" name="id" value="{{ $data->item->id }}">
            @endif

            <div class="row g-0">
                <!-- Sidebar: Photo & Status -->
                <div class="col-lg-3 bg-light border-end">
                    <div class="p-4 text-center">

                        <x-Main::premium.form.upload
                            name="photo"
                            :value="$data->item->photo ?? null"
                            class="mb-3" />

                        <h5 class="mb-1 text-dark fw-bold">{{ $data->item->name ?? 'New User' }}</h5>
                        <p class="text-muted small mb-4">{{ $data->item->email ?? 'email@example.com' }}</p>

                        @if(!empty($data->item))
                        <hr class="my-4 opacity-10">

                        <div class="text-start">
                            <x-Main::premium.form.select
                                name="status"
                                label="Account Status"
                                :options="$data->status"
                                :selected="$data->item->status ?? null"
                                class="mb-3" />

                            <x-Main::premium.form.switch
                                name="refresh_token"
                                label="Refresh API Token"
                                value="1" />
                        </div>
                        @else
                        <div class="alert alert-info border-0 shadow-sm text-start small mt-4">
                            <i class="bx bx-info-circle me-1"></i>
                            Top Tip: Upload a high-quality square image for best results.
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Main Content: Form Fields -->
                <div class="col-lg-9 bg-white">
                    <div class="p-4 p-lg-5">

                        <!-- Section 1: Personal Information -->
                        <div class="mb-5">
                            <h5 class="text-uppercase text-muted fs-6 fw-bold mb-4 pb-2 border-bottom d-flex align-items-center">
                                <i class="bx bx-user-pin me-2 fs-4 text-primary"></i> Personal Information
                            </h5>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <x-Main::premium.form.input
                                        name="name"
                                        label="Full Name"
                                        :value="$data->item->name ?? null"
                                        required />
                                </div>

                                <div class="col-md-6">
                                    <x-Main::premium.form.date
                                        name="date_of_birth"
                                        label="Date of Birth"
                                        :value="$data->item->date_of_birth ?? null" />
                                </div>

                                <div class="col-md-6">
                                    <x-Main::premium.form.input
                                        name="mobile"
                                        label="Mobile Number"
                                        :value="$data->item->mobile ?? null"
                                        required />
                                </div>

                                <div class="col-md-6">
                                    <x-Main::premium.form.input
                                        name="nid"
                                        label="National ID"
                                        :value="$data->item->nid ?? null" />
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Account Security -->
                        <div class="mb-5">
                            <h5 class="text-uppercase text-muted fs-6 fw-bold mb-4 pb-2 border-bottom d-flex align-items-center">
                                <i class="bx bx-shield-quarter me-2 fs-4 text-primary"></i> Account Security
                            </h5>

                            <div class="row g-4">
                                <div class="col-md-12">
                                    <x-Main::premium.form.input
                                        type="email"
                                        name="email"
                                        label="Email Address"
                                        :value="$data->item->email ?? null"
                                        required
                                        :readonly="!empty($data->item->id)"
                                        style="{{ !empty($data->item->id) ? 'background-color:#f8f9fa;' : '' }}" />
                                    @if(!empty($data->item->id))
                                    <div class="form-text text-muted ps-1 mt-1"><i class="bx bx-lock-alt"></i> Email address cannot be changed once registered.</div>
                                    @endif
                                </div>

                                <!-- Password Fields (Only for New Users) -->
                                @if(empty($data->item->id))
                                <div class="col-md-6">
                                    <x-Main::premium.form.input
                                        type="password"
                                        name="password"
                                        label="Password" />
                                </div>
                                <div class="col-md-6">
                                    <x-Main::premium.form.input
                                        type="password"
                                        name="password_confirmation"
                                        label="Confirm Password" />
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Section 3: Access Control -->
                        <div class="mb-5">
                            <h5 class="text-uppercase text-muted fs-6 fw-bold mb-4 pb-2 border-bottom d-flex align-items-center">
                                <i class="bx bx-key me-2 fs-4 text-primary"></i> Access Control
                            </h5>

                            <div class="row g-4">
                                <div class="col-md-12">
                                    <x-Main::premium.form.select
                                        name="roles"
                                        label="Assign Roles"
                                        :options="$data->roles"
                                        :selected="!empty($data->item) ? $data->item->roles->pluck('name') : []"
                                        multiple
                                        data-placeholder="Select User Roles...">
                                        <div class="form-text">Select one or multiple roles to define user permissions.</div>
                                    </x-Main::premium.form.select>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-3 pt-3 border-top">
                            <a href="{{ route('dashboard.user') }}" class="btn btn-light btn-lg px-4">Cancel</a>
                            <button type="submit" class="btn btn-dark btn-lg px-5 shadow-lg">
                                <i class="bx bx-save me-2"></i> Save User
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </x-Main::premium.panel>
</div>

@push('scripts')
<style>
    /* Custom Tweaks to ensure components sit nicely */
    .avatar-xxl {
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.3) !important;
    }

    .object-cover {
        object-fit: cover;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .bg-light-subtle {
        background-color: #f8f9fa;
    }
</style>
@endpush
@endsection