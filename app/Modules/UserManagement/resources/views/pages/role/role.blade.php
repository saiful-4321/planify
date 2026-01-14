@extends("Main::layouts.app")

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.panel>

            <x-Main::premium.header
                title="Role Management"
                subtitle="Manage system roles and permissions">

                <x-Main::premium.buttons.filter>
                    @include('UserManagement::pages.role.filter')
                </x-Main::premium.buttons.filter>

                @can('role-create')
                <x-Main::premium.button
                    href="{{ route('dashboard.role.has-permission.create') }}"
                    variant="black"
                    icon="bx-plus">
                    New Role
                </x-Main::premium.button>
                @endcan
            </x-Main::premium.header>

            <!-- Active Filters Section -->
            @if(request()->hasAny(['name']))
            <div class="mb-4">
                <x-Main::active-filters :url="route('dashboard.role')">
                    <x-Main::active-filter-item key="name" label="Name" :value="request('name')" />
                </x-Main::active-filters>
            </div>
            @endif

            <div class="table-responsive">
                <x-Main::premium.table>
                    <x-slot:header>
                        <tr>
                            <th>SL. No.</th>
                            <th>Role Name</th>
                            <th>Total Permission</th>
                            <th>Created Date</th>
                            <th>Updated Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </x-slot:header>

                    {{-- Default slot for body content --}}
                    @forelse($result as $item)
                    <tr>
                        <td>{{ $loop->index + ($result->firstItem() ?? 1) }}</td>
                        <td class="fw-medium">{{ $item->name }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $item->permissions->count() ?? '0' }} Permissions
                            </span>
                        </td>
                        <td>{{ dbToDateTime($item->created_at) }}</td>
                        <td>{{ dbToDateTime($item->updated_at) }}</td>
                        <td class="text-end">
                            @can("role-update")
                            <a href="{{ route('dashboard.role.has-permission.edit', $item->id) }}"
                                class="btn btn-link text-body p-0"
                                title="Edit">
                                <i class="bx bx-edit fs-5"></i>
                            </a>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bx bx-shield-quarter fs-1 display-1 mb-3 text-light"></i>
                            <p class="mb-0">No roles found.</p>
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