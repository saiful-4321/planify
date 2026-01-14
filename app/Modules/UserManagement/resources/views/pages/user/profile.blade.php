@extends("Main::layouts.app")

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.header
            title="My Profile"
            subtitle="Manage your personal information and account security">
            {{-- The button was here, but it's being moved --}}
        </x-Main::premium.header>

        <div class="row g-4">
            <!-- Identity Panel -->
            <div class="col-xl-3 col-lg-4">
                <x-Main::premium.panel>
                    <div class="p-4 text-center border-bottom">
                        <div class="avatar-xl mx-auto mb-3">
                            <span class="avatar-title rounded-circle bg-soft-primary text-primary font-size-24 text-uppercase">
                                {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                            </span>
                        </div>
                        <h5 class="mb-1 text-truncate">{{ auth()->user()->name ?? 'N/A' }}</h5>
                        <p class="text-muted mb-3 text-truncate">{{ auth()->user()->email ?? 'N/A' }}</p>

                        <div class="d-flex justify-content-center gap-2 mb-2">
                            @foreach(auth()->user()->getRoleNames() as $role)
                            <span class="badge badge-soft-primary">{{ $role }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-muted small text-uppercase fw-semibold">Status</span>
                            <span class="badge badge-soft-{{ auth()->user()->status === 'Active' ? 'success' : 'danger' }}">
                                {{ auth()->user()->status ?? 'Unknown' }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-muted small text-uppercase fw-semibold">Joined</span>
                            <small class="text-dark fw-medium">{{ dbToDate(auth()->user()->created_at) }}</small>
                        </div>
                    </div>
                </x-Main::premium.panel>
            </div>

            <!-- General Information Panel -->
            <div class="col-xl-9 col-lg-8">
                <x-Main::premium.panel>
                    <div class="p-3 border-bottom bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="bx bx-user-pin me-2 text-primary"></i> General Information
                        </h5>
                        @can("user-profile-edit")
                        <x-Main::premium.button
                            href="javascript:void(0)"
                            variant="info"
                            size="sm"
                            icon="edit"
                            route="{{ route('dashboard.user.profile.edit') }}"
                            data-toggle="dynamicModal">
                            Edit Profile
                        </x-Main::premium.button>
                        @endcan
                    </div>
                    <div class="p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-muted text-uppercase font-size-11 fw-bold mb-1">Full Name</label>
                                <div class="form-control-plaintext text-dark fw-medium fs-5 border-bottom pb-2">
                                    {{ auth()->user()->name ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-uppercase font-size-11 fw-bold mb-1">Email Address</label>
                                <div class="form-control-plaintext text-dark fw-medium fs-5 border-bottom pb-2">
                                    {{ auth()->user()->email ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-uppercase font-size-11 fw-bold mb-1">Mobile Number</label>
                                <div class="form-control-plaintext text-dark fw-medium fs-5 border-bottom pb-2">
                                    {{ auth()->user()->mobile ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-uppercase font-size-11 fw-bold mb-1">National ID (NID)</label>
                                <div class="form-control-plaintext text-dark fw-medium fs-5 border-bottom pb-2">
                                    {{ auth()->user()->nid ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-uppercase font-size-11 fw-bold mb-1">Date of Birth</label>
                                <div class="form-control-plaintext text-dark fw-medium fs-5 border-bottom pb-2">
                                    {{ dbToDate(auth()->user()->date_of_birth) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted text-uppercase font-size-11 fw-bold mb-1">API Token</label>
                                <div class="form-control-plaintext text-dark fw-medium fs-5 border-bottom pb-2 text-break">
                                    @if(auth()->user()->api_token)
                                    <code class="text-primary copy cursor-pointer" title="Click to copy">{{ auth()->user()->api_token }}</code>
                                    @else
                                    <span class="text-muted small">Not generated</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </x-Main::premium.panel>

                <!-- System Metadata -->
                <div class="mt-4">
                    <x-Main::premium.panel>
                        <div class="p-3 border-bottom bg-light bg-opacity-50">
                            <h5 class="card-title mb-0 d-flex align-items-center">
                                <i class="bx bx-server me-2 text-secondary"></i> System Data
                            </h5>
                        </div>
                        <div class="p-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Account Created</span>
                                        <span class="fw-medium">{{ dbToDateTime(auth()->user()->created_at) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2">
                                        <span class="text-muted">Last Updated</span>
                                        <span class="fw-medium">{{ dbToDateTime(auth()->user()->updated_at) }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Email Verified</span>
                                        <span class="fw-medium text-{{ auth()->user()->email_verified_at ? 'success' : 'warning' }}">
                                            {{ auth()->user()->email_verified_at ? dbToDateTime(auth()->user()->email_verified_at) : 'Pending' }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2">
                                        <span class="text-muted">Primary Role</span>
                                        <span class="fw-medium">{{ auth()->user()->roles->first()->name ?? 'None' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-Main::premium.panel>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection