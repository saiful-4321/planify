@extends("Main::layouts.app")

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">

        <x-Main::premium.panel>

            <x-Main::premium.header
                title="Module Management"
                subtitle="Manage system modules and permissions">
                <x-Main::premium.buttons.filter>
                    @include('UserManagement::pages.role.module-filter')
                </x-Main::premium.buttons.filter>

                @can('module-create')
                <x-Main::premium.button
                    href="javascript:void(0)"
                    route="{{ route('dashboard.role.module.create') }}"
                    data-toggle="dynamicModal"
                    variant="black"
                    icon="plus">
                    New Module
                </x-Main::premium.button>
                @endcan
            </x-Main::premium.header>

            <!-- Active Filters Section (Placeholder matching User Page logic) -->
            @if(request()->hasAny(['name', 'start_date', 'end_date']))
            <div class="mb-4">
                <x-Main::active-filters :url="route('dashboard.role.module')">
                    <x-Main::active-filter-item key="name" label="Name" :value="request('name')" />
                    <x-Main::active-filter-item key="start_date" label="Start Date" :value="request('start_date')" />
                    <x-Main::active-filter-item key="end_date" label="End Date" :value="request('end_date')" />
                </x-Main::active-filters>
            </div>
            @endif

            <div class="table-responsive">
                <x-Main::premium.table>
                    <x-slot:header>
                        <tr>
                            <th>SL. No.</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </x-slot:header>

                    {{-- Default slot for body content --}}
                    @forelse($result as $item)
                    <tr>
                        <td>{{ $loop->index + ($result->firstItem() ?? 1) }}</td>
                        <td class="fw-medium">{{ $item->name }}</td>
                        <td>
                            @if($item->status == 1)
                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Active</span>
                            @else
                            <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">Inactive</span>
                            @endif
                        </td>
                        <td>{{ dbToDateTime($item->created_at) }}</td>
                        <td class="text-end">
                            @can("module-update")
                            <a href="javascript:void(0)"
                                route="{{ route('dashboard.role.module.edit', $item->id) }}"
                                data-toggle="dynamicModal"
                                class="btn btn-link text-body p-0"
                                title="Edit">
                                <i class="bx bx-edit fs-5"></i>
                            </a>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bx bx-folder-open fs-1 display-1 mb-3 text-light"></i>
                            <p class="mb-0">No modules found.</p>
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