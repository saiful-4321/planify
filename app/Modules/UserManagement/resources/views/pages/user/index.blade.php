@extends("Main::layouts.app")

@section("content")

@include("Main::widgets.message.sweet-alert")

<div class="row clearfix">
    <div class="col-lg-12">
        <!-- Unified Premium Surface -->
        <x-Main::premium.panel>

            <x-Main::premium.header
                title="User Management"
                subtitle="Manage users, roles and permissions">
                <x-Main::premium.buttons.filter>
                    @include("UserManagement::pages.user.filter")
                </x-Main::premium.buttons.filter>

                <x-Main::premium.button icon="bx-import" data-bs-toggle="offcanvas" data-bs-target="#importUserOffcanvas">
                    Import
                </x-Main::premium.button>

                <x-Main::premium.buttons.export route="dashboard.user.export" />

                @can('user-create')
                <x-Main::premium.button variant="black" icon="bx-plus" href="{{ route('dashboard.user.create') }}">
                    New User
                </x-Main::premium.button>
                @endcan
            </x-Main::premium.header>

            <!-- Active Filters (Chips) -->
            @if(request()->hasAny(['user_id', 'name', 'email', 'mobile', 'role', 'nid', 'status']))
            <div class="mb-4">
                <x-Main::active-filters :url="route('dashboard.user')">
                    <x-Main::active-filter-item key="user_id" label="User" :value="$userDropdown[request('user_id')] ?? request('user_id')" />
                    <x-Main::active-filter-item key="name" label="Name" :value="request('name')" />
                    <x-Main::active-filter-item key="email" label="Email" :value="request('email')" />
                    <x-Main::active-filter-item key="mobile" label="Mobile" :value="request('mobile')" />
                    <x-Main::active-filter-item key="role" label="Role" :value="$roles[request('role')] ?? request('role')" />
                    <x-Main::active-filter-item key="nid" label="NID" :value="request('nid')" />
                    <x-Main::active-filter-item key="status" label="Status" :value="$status[request('status')] ?? request('status')" />
                </x-Main::active-filters>
            </div>
            @endif

            <!-- Table Container -->
            <div class="table-responsive">
                @include('UserManagement::pages.user.list-table')
            </div>
        </x-Main::premium.panel>

        @if (!empty($result->count()))
        <div class="d-flex justify-content-end mt-3 mb-0">
            {!! $result->appends(request()->all())->links() !!}
        </div>
        @endif
    </div>
</div>
</div>



<!-- Import Offcanvas -->
<x-Main::premium.offcanvas id="importUserOffcanvas" title="Import Users" subtitle="Bulk upload users from Excel or CSV">
    <div class="p-4">
        <form id="importUserForm" action="{{ route('dashboard.user.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card border mb-4 shadow-sm">
                <div class="card-body bg-white rounded">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label for="importFile" class="form-label fw-bold mb-0 text-dark">Select File</label>
                        <div class="font-size-12">
                            <span class="text-muted me-1">Templates:</span>
                            <a href="{{ route('dashboard.user.sample', ['format' => 'xlsx']) }}" class="badge bg-white text-success border border-success me-1 text-decoration-none"><i class="bx bxs-file-doc"></i> XLSX</a>
                            <a href="{{ route('dashboard.user.sample', ['format' => 'csv']) }}" class="badge bg-white text-primary border border-primary text-decoration-none"><i class="bx bxs-file"></i> CSV</a>
                        </div>
                    </div>

                    <div class="upload-zone text-center p-4 border border-dashed rounded bg-light mb-3" style="border-style: dashed !important; border-width: 2px !important; border-color: #cbd5e1 !important;">
                        <input class="form-control d-none" type="file" id="importFile" name="file" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" onchange="$(this).next().html('<i class=\'bx bx-check-circle text-success fs-1 mb-2\'></i><br><span class=\'fw-bold text-dark\'>' + this.files[0].name + '</span><br><span class=\'text-muted small\'>Ready to preview</span>');">
                        <label for="importFile" class="d-block cursor-pointer mb-0">
                            <i class="bx bx-cloud-upload text-muted fs-1 mb-2"></i>
                            <br>
                            <span class="fw-bold text-dark">Click to upload</span> or drag and drop
                            <br>
                            <span class="text-muted small">Excel (XLSX) or CSV files only</span>
                        </label>
                    </div>

                    <div class="input-group">
                        <input type="text" class="form-control" id="previewSearchUser" name="preview_search" placeholder="Search in file (Preview)">
                        <button type="button" id="btnPreviewImport" class="btn btn-black">
                            <i class="bx bx-show me-1"></i> Preview Data
                        </button>
                    </div>
                </div>
            </div>

            <div id="previewContainer" class="d-none mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-dark font-weight-bold mb-0">Data Preview</h6>
                    <span id="previewSummary" class="badge bg-light text-dark border"></span>
                </div>

                <div class="table-responsive border rounded bg-white shadow-sm" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-sm table-hover mb-0" id="previewTable">
                        <thead class="bg-light sticky-top"></thead>
                        <tbody class="font-size-13"></tbody>
                    </table>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" id="btnConfirmImport" class="btn btn-success btn-lg d-none shadow-sm">
                    <i class="bx bx-check-circle me-2"></i> Confirm & Import Users
                </button>
            </div>
        </form>
    </div>
</x-Main::premium.offcanvas>
@endsection


@push("scripts")
<script>
    var previewData = [];
    var renderedCount = 0;
    var CHUNK_SIZE = 500;

    function renderPreviewChunk() {
        var chunk = previewData.slice(renderedCount, renderedCount + CHUNK_SIZE);
        if (chunk.length === 0) return;

        var tbody = '';
        chunk.forEach(function(row) {
            tbody += '<tr>';
            var status = row['_status'];
            var statusClass = status.includes('New') ? 'text-success' : 'text-warning';
            for (var key in row) {
                if (key !== '_status') tbody += '<td>' + (row[key] ?? '') + '</td>';
            }
            tbody += '<td class="' + statusClass + '">' + status + '</td></tr>';
        });

        $('#previewTable tbody').append(tbody);
        renderedCount += chunk.length;
    }

    $('#previewContainer .table-responsive').on('scroll', function() {
        if ($(this).scrollTop() + $(this).innerHeight() >= $(this)[0].scrollHeight - 100) {
            renderPreviewChunk();
        }
    });

    $('#btnPreviewImport').click(function() {
        var fileInput = document.getElementById('importFile');
        if (fileInput.files.length === 0) {
            Swal.fire('Error', 'Please select a file first', 'error');
            return;
        }

        var formData = new FormData($('#importUserForm')[0]);
        formData.append('dry_run', '1');

        var btn = $(this);
        var originalText = btn.html();
        btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i> Analyzing...');

        $.ajax({
            url: "{{ route('dashboard.user.import') }}",
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            timeout: 0, // No timeout
            success: function(response) {
                btn.prop('disabled', false).html(originalText);

                if (response.status === 'success') {
                    var data = response.data.preview;
                    var count = response.data.count;

                    var thead = '';

                    if (data.length > 0) {
                        thead += '<tr>';
                        for (var key in data[0]) {
                            if (key !== '_status') thead += '<th>' + key + '</th>';
                        }
                        thead += '<th>Status</th></tr>';

                        // Initialize Batch Rendering
                        previewData = data;
                        renderedCount = 0;
                        $('#previewTable tbody').empty();
                        renderPreviewChunk();
                    } else {
                        $('#previewTable tbody').html('<tr><td colspan="5" class="text-center">No data found</td></tr>');
                    }

                    $('#previewTable thead').html(thead);
                    $('#previewSummary').text('Showing all ' + count + ' rows.');
                    $('#previewContainer').removeClass('d-none');
                    $('#btnConfirmImport').removeClass('d-none');
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);
                Swal.fire('Error', xhr.responseJSON?.message || 'Failed to preview file (Timeout/Error).', 'error');
            }
        });
    });

    function pretendConfirm(input) {
        Swal.fire({
            title: 'Are you sure ?',
            text: "Would you like to act as this user?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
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
    $('#importUserForm').on('submit', function(e) {
        e.preventDefault();
        var btn = $('#btnConfirmImport');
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