@extends("Main::layouts.app")

@section("content")
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.header
            title="System Health"
            subtitle="Real-time server performance and configuration">

            <x-slot name="actions">
                <x-Main::premium.button
                    href="{{ route('dashboard.system-health') }}"
                    variant="primary"
                    icon="refresh">
                    Refresh Status
                </x-Main::premium.button>
            </x-slot>
        </x-Main::premium.header>

        <!-- Summary Cards (Quick View) -->
        <div class="row g-3 mb-4">
            <!-- Disk -->
            <div class="col-xl-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0 me-3">
                                <span class="avatar-title bg-soft-primary text-primary rounded-circle font-size-24">
                                    <i class="bx bx-hdd"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="text-muted font-size-13 mb-1 text-uppercase">Disk Usage</h5>
                                <h4 class="mb-2">{{ $health['disk']['percentage'] }}%</h4>
                                <div class="progress animated-progess progress-sm rounded-pill mb-2" style="height: 6px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $health['disk']['percentage'] }}%" aria-valuenow="{{ $health['disk']['percentage'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p class="text-muted font-size-12 mb-0">{{ $health['disk']['used'] }} Used / {{ $health['disk']['total'] }} Total</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Memory -->
            <div class="col-xl-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0 me-3">
                                <span class="avatar-title bg-soft-info text-info rounded-circle font-size-24">
                                    <i class="bx bx-chip"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="text-muted font-size-13 mb-1 text-uppercase">App Memory</h5>
                                <h4 class="mb-1">{{ $health['memory']['usage'] }}</h4>
                                <small class="text-muted d-block font-size-12">Peak: {{ $health['memory']['peak'] }}</small>
                                <small class="text-muted font-size-12" title="Limit">Limit: {{ $health['memory']['limit'] }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Database -->
            <div class="col-xl-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0 me-3">
                                <span class="avatar-title bg-soft-success text-success rounded-circle font-size-24">
                                    <i class="bx bx-data"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="text-muted font-size-13 mb-1 text-uppercase">Database</h5>
                                <h4 class="mb-1">{{ $health['database']['size'] }} MB</h4>
                                <small class="text-muted d-block font-size-12">{{ $health['database']['tables'] }} Tables</small>
                                <small class="text-muted font-size-12" title="Connection">{{ $health['database']['connection'] }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Server -->
            <div class="col-xl-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0 me-3">
                                <span class="avatar-title bg-soft-warning text-warning rounded-circle font-size-24">
                                    <i class="bx bx-server"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="text-muted font-size-13 mb-1 text-uppercase">Server</h5>
                                <h4 class="mb-1">{{ $health['server']['server_ip'] }}</h4>
                                <small class="text-muted d-block font-size-12">{{ $health['server']['server_time'] }}</small>
                                <small class="text-muted font-size-12" title="{{ $health['server']['os'] }}">{{ Str::limit($health['server']['os'], 20) }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Application Details -->
            <div class="col-lg-6">
                <x-Main::premium.panel>
                    <div class="p-3 border-bottom bg-light bg-opacity-50">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="bx bx-layer me-2 text-primary"></i> Application Status
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <x-Main::premium.table>
                            <tbody>
                                <tr>
                                    <th scope="row" class="w-50 bg-light bg-opacity-25 ps-4">Laravel Version</th>
                                    <td class="ps-4"><span class="badge bg-soft-primary text-primary font-size-12">{{ $health['application']['laravel_version'] }}</span></td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">Environment</th>
                                    <td class="ps-4">
                                        @if($health['application']['environment'] == 'production')
                                        <span class="badge bg-soft-success text-success font-size-12">Production</span>
                                        @else
                                        <span class="badge bg-soft-warning text-warning font-size-12">{{ ucfirst($health['application']['environment']) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">Debug Mode</th>
                                    <td class="ps-4">
                                        @if($health['application']['debug_mode'])
                                        <span class="badge bg-soft-danger text-danger font-size-12">Enabled</span>
                                        @else
                                        <span class="badge bg-soft-success text-success font-size-12">Disabled</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">App URL</th>
                                    <td class="font-size-13 ps-4 text-break">{{ $health['application']['url'] }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">Timezone</th>
                                    <td class="ps-4">{{ $health['server']['timezone'] }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">Locale</th>
                                    <td class="ps-4">{{ $health['application']['locale'] }}</td>
                                </tr>
                            </tbody>
                        </x-Main::premium.table>
                    </div>
                </x-Main::premium.panel>
            </div>

            <!-- PHP Configuration -->
            <div class="col-lg-6">
                <x-Main::premium.panel>
                    <div class="p-3 border-bottom bg-light bg-opacity-50">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="bx bxl-php me-2 text-info"></i> PHP Configuration
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <x-Main::premium.table>
                            <tbody>
                                <tr>
                                    <th scope="row" class="w-50 bg-light bg-opacity-25 ps-4">PHP Version</th>
                                    <td class="ps-4"><span class="badge bg-soft-info text-info font-size-12">{{ $health['php']['version'] }}</span></td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">Memory Limit</th>
                                    <td class="ps-4">{{ $health['php']['memory_limit'] }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">Upload Max Filesize</th>
                                    <td class="ps-4">{{ $health['php']['upload_max_filesize'] }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">Post Max Size</th>
                                    <td class="ps-4">{{ $health['php']['post_max_size'] }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">Max Execution Time</th>
                                    <td class="ps-4">{{ $health['php']['max_execution_time'] }}s</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="bg-light bg-opacity-25 ps-4">Architecture</th>
                                    <td class="ps-4">{{ php_uname('m') }}</td>
                                </tr>
                            </tbody>
                        </x-Main::premium.table>
                    </div>
                </x-Main::premium.panel>
            </div>
        </div>

        <div class="row pt-4">
            <!-- Extensions -->
            <div class="col-12">
                <x-Main::premium.panel>
                    <div class="p-3 border-bottom bg-light bg-opacity-50">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="bx bx-extension me-2 text-warning"></i> Loaded Extensions
                        </h5>
                    </div>
                    <div class="p-4">
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($health['php']['extensions'] as $ext)
                            <span class="badge bg-light text-dark border font-size-12 py-2 px-3">{{ $ext }}</span>
                            @endforeach
                        </div>
                    </div>
                </x-Main::premium.panel>
            </div>
        </div>

    </div>
</div>
@endsection
