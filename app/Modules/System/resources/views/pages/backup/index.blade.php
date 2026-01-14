@extends("Main::layouts.app")

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.header
            title="Backup Management"
            subtitle="Create and manage system backups securely">

            <x-slot name="actions">
                <x-Main::premium.button
                    href="{{ route('dashboard.home') }}"
                    variant="black"
                    icon="home">
                    Dashboard
                </x-Main::premium.button>
            </x-slot>
        </x-Main::premium.header>

        <!-- System Requirements Check -->
        @if(!$systemCheck['mysqldump'] || !$systemCheck['zip'] || !$systemCheck['storage_writable'])
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex">
                <div class="flex-shrink-0 me-3">
                    <i class="bx bx-error-circle fs-4"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="alert-heading fw-bold mb-1">System Requirements Not Met</h6>
                    <p class="mb-2">Some features may not work as expected. Please address the following:</p>
                    <ul class="mb-0 ps-3">
                        @if(!$systemCheck['mysqldump'])
                        <li>
                            <strong>mysqldump:</strong> <span class="badge bg-danger">Not Found</span>
                            <small class="text-muted ms-2">- Install via package manager or check PATH.</small>
                        </li>
                        @endif
                        @if(!$systemCheck['zip'])
                        <li>
                            <strong>zip:</strong> <span class="badge bg-danger">Not Found</span>
                            <small class="text-muted ms-2">- Install `zip` utility.</small>
                        </li>
                        @endif
                        @if(!$systemCheck['storage_writable'])
                        <li>
                            <strong>Storage:</strong> <span class="badge bg-danger">Not Writable</span>
                            <small class="text-muted ms-2">- Fix permissions: <code>chmod -R 775 storage/</code></small>
                        </li>
                        @endif
                    </ul>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        @endif

        <!-- Create Backup Section -->
        <x-Main::premium.panel>
            <div class="p-3 border-bottom bg-light bg-opacity-50">
                <h5 class="card-title mb-0 d-flex align-items-center">
                    <i class="bx bx-layer-plus me-2 text-primary"></i> Create New Backup
                </h5>
            </div>
            <div class="p-4">
                <div class="row g-4">
                    <!-- Full Backup -->
                    <div class="col-md-3">
                        <div class="card border h-100 hover-shadow bg-white text-center p-4">
                            <div class="avatar-md mx-auto mb-3">
                                <span class="avatar-title rounded-circle bg-soft-primary text-primary font-size-24">
                                    <i class="bx bx-data"></i>
                                </span>
                            </div>
                            <h5 class="mb-1">Full Backup</h5>
                            <p class="text-muted font-size-13 mb-3">Database + Files + Storage</p>
                            <button class="btn btn-primary w-100 btn-sm rounded-pill" onclick="createBackup('full')">
                                <i class="bx bx-play me-1"></i> Start Backup
                            </button>
                        </div>
                    </div>

                    <!-- Database Only -->
                    <div class="col-md-3">
                        <div class="card border h-100 hover-shadow bg-white text-center p-4">
                            <div class="avatar-md mx-auto mb-3">
                                <span class="avatar-title rounded-circle bg-soft-success text-success font-size-24">
                                    <i class="bx bx-coin-stack"></i>
                                </span>
                            </div>
                            <h5 class="mb-1">Database Only</h5>
                            <p class="text-muted font-size-13 mb-3">Complete SQL Dump</p>
                            <button class="btn btn-success w-100 btn-sm rounded-pill" onclick="createBackup('db')">
                                <i class="bx bx-play me-1"></i> Start Backup
                            </button>
                        </div>
                    </div>

                    <!-- Code Only -->
                    <div class="col-md-3">
                        <div class="card border h-100 hover-shadow bg-white text-center p-4">
                            <div class="avatar-md mx-auto mb-3">
                                <span class="avatar-title rounded-circle bg-soft-info text-info font-size-24">
                                    <i class="bx bx-code-alt"></i>
                                </span>
                            </div>
                            <h5 class="mb-1">Source Code</h5>
                            <p class="text-muted font-size-13 mb-3">App Code Only (No Storage)</p>
                            <button class="btn btn-info w-100 btn-sm rounded-pill text-white" onclick="createBackup('code')">
                                <i class="bx bx-play me-1"></i> Start Backup
                            </button>
                        </div>
                    </div>

                    <!-- Storage Only -->
                    <div class="col-md-3">
                        <div class="card border h-100 hover-shadow bg-white text-center p-4">
                            <div class="avatar-md mx-auto mb-3">
                                <span class="avatar-title rounded-circle bg-soft-warning text-warning font-size-24">
                                    <i class="bx bx-images"></i>
                                </span>
                            </div>
                            <h5 class="mb-1">Files & Storage</h5>
                            <p class="text-muted font-size-13 mb-3">User Uploads & Documents</p>
                            <button class="btn btn-warning w-100 btn-sm rounded-pill text-white" onclick="createBackup('files')">
                                <i class="bx bx-play me-1"></i> Start Backup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </x-Main::premium.panel>

        <!-- Backup List -->
        <x-Main::premium.panel>
            <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h5 class="card-title mb-0 d-flex align-items-center">
                    <i class="bx bx-list-ul me-2"></i> Available Backups <span class="badge bg-light text-dark border ms-2">{{ count($backups) }}</span>
                </h5>
                <div class="d-flex gap-2">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary active filter-btn" data-filter="all">All</button>
                        <button type="button" class="btn btn-outline-primary filter-btn" data-filter="full">Full</button>
                        <button type="button" class="btn btn-outline-success filter-btn" data-filter="db">DB</button>
                        <button type="button" class="btn btn-outline-info filter-btn" data-filter="code">Code</button>
                        <button type="button" class="btn btn-outline-warning filter-btn" data-filter="files">Files</button>
                    </div>
                    <button class="btn btn-warning btn-sm text-white" onclick="cleanBackups()">
                        <i class="bx bx-trash me-1"></i> Clean Old
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <x-Main::premium.table>
                    <x-slot name="header">
                        <th class="ps-4">File Name</th>
                        <th class="text-center">Size</th>
                        <th class="text-center">Created Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </x-slot>

                    @if(count($backups) > 0)
                    @foreach($backups as $backup)
                    <tr class="backup-row" data-name="{{ $backup['name'] }}">
                        <td class="align-middle ps-4">
                            <div class="d-flex align-items-center">
                                @if(str_contains($backup['name'], 'db_'))
                                <div class="avatar-xs me-3"><span class="avatar-title rounded-circle bg-soft-success text-success"><i class="bx bx-coin-stack"></i></span></div>
                                @elseif(str_contains($backup['name'], 'code_'))
                                <div class="avatar-xs me-3"><span class="avatar-title rounded-circle bg-soft-info text-info"><i class="bx bx-code-alt"></i></span></div>
                                @elseif(str_contains($backup['name'], 'files_'))
                                <div class="avatar-xs me-3"><span class="avatar-title rounded-circle bg-soft-warning text-warning"><i class="bx bx-images"></i></span></div>
                                @else
                                <div class="avatar-xs me-3"><span class="avatar-title rounded-circle bg-soft-primary text-primary"><i class="bx bx-data"></i></span></div>
                                @endif
                                <div>
                                    <h5 class="text-dark fw-medium font-size-14 mb-0">{{ $backup['name'] }}</h5>
                                    <small class="text-muted">{{ $backup['path'] }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="align-middle text-center">
                            <span class="badge bg-light text-dark border font-size-12">{{ $backup['size'] }}</span>
                        </td>
                        <td class="align-middle text-center text-muted">
                            <i class="bx bx-time me-1"></i> {{ $backup['date'] }}
                        </td>
                        <td class="align-middle text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('dashboard.backup.download', $backup['name']) }}"
                                    class="btn btn-sm btn-soft-success"
                                    title="Download">
                                    <i class="bx bx-download"></i>
                                </a>
                                <button class="btn btn-sm btn-soft-danger"
                                    onclick="deleteBackup('{{ $backup['name'] }}')"
                                    title="Delete">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="avatar-md mx-auto mb-3">
                                <span class="avatar-title rounded-circle bg-light text-muted font-size-32">
                                    <i class="bx bx-hdd"></i>
                                </span>
                            </div>
                            <h5 class="text-muted">No backups found</h5>
                            <p class="text-muted mb-0">Create your first backup above!</p>
                        </td>
                    </tr>
                    @endif
                </x-Main::premium.table>
            </div>
        </x-Main::premium.panel>

        <!-- Backup Information -->
        <x-Main::premium.panel>
            <div class="p-3 border-bottom bg-light bg-opacity-50">
                <h5 class="card-title mb-0 d-flex align-items-center">
                    <i class="bx bx-info-circle me-2 text-info"></i> Backup Information
                </h5>
            </div>
            <div class="p-4">
                <div class="row g-4">
                    <div class="col-md-4">
                        <h6 class="fw-bold mb-3"><i class="bx bx-package me-1 text-primary"></i> What gets backed up?</h6>

                        <div class="mb-3">
                            <strong class="text-success font-size-13"><i class="bx bx-check-circle me-1"></i>Full Backup Includes:</strong>
                            <ul class="text-muted small mt-2 list-unstyled ps-3">
                                <li><i class="bx bx-right-arrow-alt me-1"></i>App Code (app/, routes/, config/, resources/)</li>
                                <li><i class="bx bx-right-arrow-alt me-1"></i>Complete Database Dump</li>
                                <li><i class="bx bx-right-arrow-alt me-1"></i>Storage (Uploads, documents)</li>
                                <li><i class="bx bx-right-arrow-alt me-1"></i>Public Assets (CSS, JS)</li>
                                <li><i class="bx bx-right-arrow-alt me-1"></i>System Config (.env, composer.json)</li>
                            </ul>
                        </div>

                        <div>
                            <strong class="text-info font-size-13"><i class="bx bx-coin-stack me-1"></i>Database Only Includes:</strong>
                            <ul class="text-muted small mt-2 list-unstyled ps-3">
                                <li><i class="bx bx-right-arrow-alt me-1"></i>Structure and Data</li>
                                <li><i class="bx bx-right-arrow-alt me-1"></i>Indexes and Keys</li>
                                <li><i class="bx bx-right-arrow-alt me-1"></i>Compressed SQL Dump</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <h6 class="fw-bold mb-3"><i class="bx bx-shield-quarter me-1 text-success"></i> Best Practices</h6>
                        <ul class="text-muted small list-unstyled ps-1">
                            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Create backups before any major update</li>
                            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Download critical backups to local storage</li>
                            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Test restoration process periodically</li>
                            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Maintain backups in distinct locations</li>
                            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Configure automated schedule</li>
                            <li class="mb-2"><i class="bx bx-check text-success me-2"></i>Monitor storage usage</li>
                        </ul>
                    </div>

                    <div class="col-md-4">
                        <h6 class="fw-bold mb-3"><i class="bx bx-time-five me-1 text-warning"></i> Automated Backups</h6>
                        <p class="text-muted small mb-3">
                            Set up automated schedules to ensure your data is always safe without manual intervention.
                        </p>
                        @can('backup-management')
                        <a href="{{ route('dashboard.backup.schedule') }}" class="btn btn-sm btn-outline-primary mb-3">
                            <i class="bx bx-cog me-1"></i> Configure Schedule
                        </a>
                        @else
                        <div class="alert alert-light border mb-3">
                            <small class="text-muted"><i class="bx bx-lock-alt me-1"></i> Contact admin to configure schedules</small>
                        </div>
                        @endcan

                        <div class="bg-light p-3 rounded">
                            <small class="text-muted d-block fw-bold mb-1">Server Cron Job Required:</small>
                            <code class="text-primary">* * * * * php artisan schedule:run</code>
                        </div>
                    </div>
                </div>
            </div>
        </x-Main::premium.panel>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function createBackup(type) {
        let typeName = '';
        let confirmColor = '#007bff';

        switch (type) {
            case 'db':
                typeName = 'Database Only';
                confirmColor = '#28a745';
                break;
            case 'code':
                typeName = 'Source Code';
                confirmColor = '#17a2b8';
                break;
            case 'files':
                typeName = 'Files & Storage';
                confirmColor = '#ffc107';
                break;
            case 'full':
            default:
                typeName = 'Full';
                confirmColor = '#007bff';
                break;
        }

        // Backwards compatibility if boolean is passed
        if (type === true) {
            type = 'db';
            typeName = 'Database Only';
            confirmColor = '#28a745';
        }
        if (type === false) {
            type = 'full';
            typeName = 'Full';
            confirmColor = '#007bff';
        }

        Swal.fire({
            title: 'Create ' + typeName + ' Backup?',
            text: 'This may take a few moments depending on the size of your data.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, create backup!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("dashboard.backup.create") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        type: type
                    },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Creating Backup...',
                            text: 'Please wait while we create your backup.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 3000
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'An error occurred while creating backup'
                        });
                    }
                });
            }
        });
    }

    function deleteBackup(fileName) {
        Swal.fire({
            title: 'Delete Backup?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("dashboard.backup.delete", ":fileName") }}'.replace(':fileName', fileName),
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 2000
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'An error occurred'
                        });
                    }
                });
            }
        });
    }

    function cleanBackups() {
        Swal.fire({
            title: 'Clean Old Backups?',
            text: 'This will remove backups according to your retention policy.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, clean them!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("dashboard.backup.clean") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Cleaning...',
                            text: 'Please wait while we clean old backups.',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 2000
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'An error occurred'
                        });
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        $('.filter-btn').on('click', function() {
            const filter = $(this).data('filter');

            // Update active button state
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');

            // Filter table rows
            if (filter === 'all') {
                $('.backup-row').show();
                // Show empty state if no rows exist, but we handle that in blade
            } else {
                $('.backup-row').each(function() {
                    const name = $(this).data('name');
                    if (name.includes(filter + '_')) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }
        });
    });
</script>
@endpush
