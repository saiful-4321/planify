@extends("Main::layouts.app")

@section("content")
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.panel>

            <x-Main::premium.header
                title="User Session"
                subtitle="Manage and monitor user sessions">

                <x-Main::premium.buttons.filter>
                    @include("UserManagement::pages.session.filter")
                </x-Main::premium.buttons.filter>

            </x-Main::premium.header>

            <!-- Active Filters Section -->
            @if(request()->hasAny(['user_id', 'is_pretend', 'start_date', 'end_date']))
            <div class="mb-4">
                <x-Main::active-filters :url="route('dashboard.user.session')">
                    <x-Main::active-filter-item key="user_id" label="User" :value="$userDropdown[request('user_id')] ?? request('user_id')" />
                    <x-Main::active-filter-item key="is_pretend" label="Is Pretend" :value="request('is_pretend')" />
                    <x-Main::active-filter-item key="start_date" label="Start Date" :value="request('start_date')" />
                    <x-Main::active-filter-item key="end_date" label="End Date" :value="request('end_date')" />
                </x-Main::active-filters>
            </div>
            @endif

            <div class="table-responsive">
                <x-Main::premium.table>
                    <x-slot:header>
                        <tr>
                            <th>Email</th>
                            <th>Guard</th>
                            <th>IP</th>
                            <th>Agent</th>
                            <th>Logged in</th>
                            <th>Logged Out</th>
                            <th>Is Pretend</th>
                            <th>Pretend User</th>
                        </tr>
                    </x-slot:header>

                    {{-- Default slot for body content --}}
                    @forelse($result as $item)
                    <tr>
                        <td class="fw-medium">{{ $item->user->email ?? 'N/A' }}</td>
                        <td><span class="badge bg-light text-dark">{{ $item->guard }}</span></td>
                        <td>{{ $item->ip_address }}</td>
                        <td>
                            <span class="d-inline-block text-truncate" style="max-width: 150px;" title="{{ $item->user_agent }}">
                                {{ $item->user_agent }}
                            </span>
                        </td>
                        <td>{{ dbToDateTime($item->logged_in_at) }}</td>
                        <td>{{ dbToDateTime($item->logged_out_at) }}</td>
                        <td>
                            @if($item->is_pretend == 'Yes')
                            <span class="badge bg-danger-subtle text-danger px-2 py-1">Yes</span>
                            @else
                            <span class="badge bg-success-subtle text-success px-2 py-1">No</span>
                            @endif
                        </td>
                        <td>
                            @if($item->is_pretend == 'Yes')
                            {{ $item->pretend_user->email ?? 'N/A' }}
                            @else
                            -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bx bx-time-five fs-1 display-1 mb-3 text-light"></i>
                            <p class="mb-0">No sessions found.</p>
                        </td>
                    </tr>
                    @endforelse
                </x-Main::premium.table>
            </div>

        </x-Main::premium.panel>

        <!-- Pagination (Outside Panel) -->
        @if ($result->hasPages())
        <div class="d-flex justify-content-end mt-3 mb-0">
            {{ $result->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif

    </div>
</div>
@endsection

@push("scripts")
<script>
    function passwordResetConfirm(input) {
        Swal.fire({
            title: 'Are you sure ?',
            text: "Would you like to act as this user?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, I want!',
            reverseButtons: true
        }).then((result) => {
            if (result.value) {
                window.location.href = input.getAttribute("route");
            } else {
                event.preventDefault();
                return;
            }
        })
    }
</script>
@endpush