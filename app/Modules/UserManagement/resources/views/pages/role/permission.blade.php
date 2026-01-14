@extends("Main::layouts.app")

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">

        <x-Main::premium.panel>

            <x-Main::premium.header
                title="Permission Management"
                subtitle="Manage system permissions and roles">

                <x-Main::premium.buttons.filter>
                    @include('UserManagement::pages.role.permission-filter')
                </x-Main::premium.buttons.filter>

                <x-Main::premium.button
                    type="button"
                    variant="white"
                    icon="bx-import"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#importPermissionOffcanvas">
                    Import
                </x-Main::premium.button>

                <x-Main::premium.buttons.export route="dashboard.role.permission.export" />

                @can('permission-create')
                <x-Main::premium.button
                    href="javascript:void(0)"
                    route="{{ route('dashboard.role.permission.create') }}"
                    data-toggle="dynamicModal"
                    variant="black"
                    icon="bx-plus">
                    New Permission
                </x-Main::premium.button>
                @endcan
            </x-Main::premium.header>

            <!-- Active Filters Section -->
            @if(request()->hasAny(['name', 'module', 'start_date', 'end_date']))
            <div class="mb-4">
                <x-Main::active-filters :url="route('dashboard.role.permission')">
                    <x-Main::active-filter-item key="name" label="Name" :value="request('name')" />
                    <x-Main::active-filter-item key="module" label="Module" :value="request('module')" />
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
                            <th>Permission Name</th>
                            <th>Module Name</th>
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
                            @php
                            $moduleName = 'N/A';
                            if(isset($item->module)) {
                            $moduleName = is_object($item->module) ? ($item->module->name ?? 'N/A') : $item->module;
                            }
                            @endphp
                            <span class="badge bg-light text-dark">{{ $moduleName }}</span>
                        </td>
                        <td>{{ dbToDateTime($item->created_at) }}</td>
                        <td>{{ dbToDateTime($item->updated_at) }}</td>
                        <td class="text-end">
                            @can("permission-update")
                            <a href="javascript:void(0)"
                                route="{{ route('dashboard.role.permission.edit', $item->id) }}"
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
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bx bx-shield-quarter fs-1 display-1 mb-3 text-light"></i>
                            <p class="mb-0">No permissions found.</p>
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

<!-- Import Offcanvas (Kept as is, but ensuring it's outside the main layout) -->
@include('UserManagement::pages.role.permission-import-offcanvas')

@endsection

@push("scripts")
{{-- Import Scripts moved to simpler include if possible, but keeping original logic just in case --}}
<script>
    // ... (Keeping exact same script logic for import functionality) ...
    $('#btnPreviewPermImport').click(function() {
        var fileInput = document.getElementById('importPermFile');
        if (fileInput.files.length === 0) {
            Swal.fire('Error', 'Please select a file first', 'error');
            return;
        }

        var formData = new FormData($('#importPermissionForm')[0]);
        formData.append('dry_run', '1');

        var btn = $(this);
        var originalText = btn.html();
        btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i> Analyzing...');

        $.ajax({
            url: "{{ route('dashboard.role.permission.import') }}",
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                btn.prop('disabled', false).html(originalText);

                if (response.status === 'success') {
                    var data = response.data.preview;
                    var count = response.data.count;

                    var thead = '';
                    var tbody = '';

                    if (data.length > 0) {
                        thead += '<tr>';
                        for (var key in data[0]) {
                            if (key !== '_status') thead += '<th>' + key + '</th>';
                        }
                        thead += '<th>Status</th></tr>';

                        data.forEach(function(row) {
                            tbody += '<tr>';
                            var status = row['_status'];
                            var statusClass = status.includes('New') ? 'text-success' : 'text-warning';

                            for (var key in row) {
                                if (key !== '_status') tbody += '<td>' + (row[key] ?? '') + '</td>';
                            }
                            tbody += '<td class="' + statusClass + '">' + status + '</td></tr>';
                        });
                    }

                    $('#previewTablePerm thead').html(thead);
                    $('#previewTablePerm tbody').html(tbody);
                    $('#previewSummaryPerm').text('Showing all ' + count + ' rows.');
                    $('#previewContainerPerm').removeClass('d-none');
                    $('#btnConfirmPermImport').removeClass('d-none');
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);
                Swal.fire('Error', xhr.responseJSON?.message || 'Failed to preview file.', 'error');
            }
        });
    });
    $('#importPermissionForm').on('submit', function(e) {
        e.preventDefault();
        var btn = $('#btnConfirmPermImport');
        var originalText = btn.html();

        btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i> Importing... (This may take a while)');

        var formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            timeout: 0,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        title: 'Success',
                        text: response.message,
                        icon: 'success'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                    btn.prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);
                Swal.fire('Error', xhr.responseJSON?.message || 'Import failed.', 'error');
            }
        });
    });
</script>
@endpush