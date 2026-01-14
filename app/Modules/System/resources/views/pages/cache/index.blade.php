@extends("Main::layouts.app")

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.header
            title="Cache Management"
            subtitle="Monitor and manage system caching, optimization, and performance">
        </x-Main::premium.header>

        <div class="row g-4">
            <!-- Optimization Panel -->
            <div class="col-xl-4 col-lg-5">
                <x-Main::premium.panel>
                    <div class="p-3 border-bottom bg-light bg-opacity-50">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="bx bx-rocket me-2 text-primary"></i> System Optimization
                        </h5>
                    </div>
                    <div class="p-4">
                        <p class="text-muted mb-4 small">
                            Optimize the application for production. This compiles all views, routes, and configuration files into a single loader.
                        </p>
                        <div class="d-grid gap-3">
                            <x-Main::premium.button onclick="optimize()" variant="primary" icon="rocket" class="w-100 justify-content-center">
                                Optimize Application
                            </x-Main::premium.button>
                            <x-Main::premium.button onclick="clearOptimize()" variant="warning" icon="brush" class="w-100 justify-content-center text-white">
                                Clear Optimization
                            </x-Main::premium.button>
                        </div>
                    </div>
                </x-Main::premium.panel>

                <!-- Statistics Panel (File Driver Only) -->
                @if($driver == 'file')
                <div class="mt-4">
                    <x-Main::premium.panel>
                        <div class="p-3 border-bottom bg-light bg-opacity-50">
                            <h5 class="card-title mb-0 d-flex align-items-center">
                                <i class="bx bx-hdd me-2 text-secondary"></i> File Cache Stats
                            </h5>
                        </div>
                        <div class="p-4">
                            <div class="row text-center">
                                <div class="col-6 border-end">
                                    <h4 class="mb-1 text-primary">{{ $stats['count'] }}</h4>
                                    <p class="text-muted mb-0 small">Cached Files</p>
                                </div>
                                <div class="col-6">
                                    <h4 class="mb-1 text-primary">{{ $stats['size'] }} MB</h4>
                                    <p class="text-muted mb-0 small">Total Size</p>
                                </div>
                            </div>
                        </div>
                    </x-Main::premium.panel>
                </div>
                @endif
            </div>

            <!-- Managment Actions Panel -->
            <div class="col-xl-8 col-lg-7">
                <x-Main::premium.panel>
                    <div class="p-3 border-bottom bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="bx bx-cog me-2 text-secondary"></i> Cache Controls
                        </h5>
                        <div class="badge bg-soft-info text-info">Driver: {{ ucfirst($driver) }}</div>
                    </div>
                    <div class="p-4">
                        <div class="row g-4">
                            <!-- Clear Cache Section -->
                            <div class="col-md-6">
                                <h6 class="text-uppercase font-size-11 text-muted mb-3 fw-bold ls-1">Clear Cache</h6>
                                <div class="d-flex flex-column gap-2">
                                    <button class="btn btn-soft-danger d-flex align-items-center justify-content-between px-3" onclick="clearCache('all')">
                                        <span><i class="bx bx-trash me-2"></i> Clear All Caches</span>
                                        <i class="bx bx-chevron-right"></i>
                                    </button>
                                    <button class="btn btn-outline-light text-dark d-flex align-items-center justify-content-between px-3 border" onclick="clearCache('application')">
                                        <span><i class="bx bx-window-alt me-2 text-muted"></i> Application Cache</span>
                                    </button>
                                    <button class="btn btn-outline-light text-dark d-flex align-items-center justify-content-between px-3 border" onclick="clearCache('config')">
                                        <span><i class="bx bx-slider me-2 text-muted"></i> Config Cache</span>
                                    </button>
                                    <button class="btn btn-outline-light text-dark d-flex align-items-center justify-content-between px-3 border" onclick="clearCache('route')">
                                        <span><i class="bx bx-network-chart me-2 text-muted"></i> Route Cache</span>
                                    </button>
                                    <button class="btn btn-outline-light text-dark d-flex align-items-center justify-content-between px-3 border" onclick="clearCache('view')">
                                        <span><i class="bx bx-layout me-2 text-muted"></i> View Cache</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Rebuild Cache Section -->
                            <div class="col-md-6">
                                <h6 class="text-uppercase font-size-11 text-muted mb-3 fw-bold ls-1">Rebuild Cache</h6>
                                <div class="d-flex flex-column gap-2">
                                    <button class="btn btn-soft-success d-flex align-items-center justify-content-between px-3" onclick="recache('all')">
                                        <span><i class="bx bx-refresh me-2"></i> Rebuild All</span>
                                        <i class="bx bx-chevron-right"></i>
                                    </button>
                                    <button class="btn btn-outline-light text-dark d-flex align-items-center justify-content-between px-3 border" onclick="recache('config')">
                                        <span><i class="bx bx-slider me-2 text-muted"></i> Rebuild Config</span>
                                    </button>
                                    <button class="btn btn-outline-light text-dark d-flex align-items-center justify-content-between px-3 border" onclick="recache('route')">
                                        <span><i class="bx bx-network-chart me-2 text-muted"></i> Rebuild Route</span>
                                    </button>
                                    <button class="btn btn-outline-light text-dark d-flex align-items-center justify-content-between px-3 border" onclick="recache('view')">
                                        <span><i class="bx bx-layout me-2 text-muted"></i> Rebuild View</span>
                                    </button>
                                    <button class="btn btn-outline-light text-dark d-flex align-items-center justify-content-between px-3 border" onclick="recache('event')">
                                        <span><i class="bx bx-calendar me-2 text-muted"></i> Rebuild Event</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </x-Main::premium.panel>
            </div>

            <!-- Cache Explorer Panel -->
            <div class="col-12">
                <x-Main::premium.panel>
                    <div class="p-3 border-bottom bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="bx bx-data me-2 text-info"></i> Cache Explorer
                        </h5>
                        @if($driver == 'file')
                        <div class="d-flex gap-2">
                            @if(request()->has('scan'))
                            <x-Main::premium.button href="{{ route('dashboard.cache') }}" variant="soft-secondary" class="btn-sm" icon="hide">
                                Hide Content
                            </x-Main::premium.button>
                            @else
                            <x-Main::premium.button href="{{ route('dashboard.cache', ['scan' => 'true']) }}" variant="soft-primary" class="btn-sm" icon="show">
                                Scan Files
                            </x-Main::premium.button>
                            @endif
                        </div>
                        @endif
                    </div>

                    <div class="p-0">
                        @if($driver == 'database' || ($driver == 'file' && request()->has('scan')))
                        @if(count($cacheData) > 0)
                        <div class="table-responsive">
                            <x-Main::premium.table>
                                <x-slot name="header">
                                    <tr>
                                        <th class="ps-4">Key / Hash</th>
                                        <th>Expiration</th>
                                        <th>Value Preview</th>
                                    </tr>
                                </x-slot>
                                @foreach($cacheData as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="font-family-monospace small text-primary bg-light d-inline-block px-2 rounded">
                                            {{ Str::limit($item->key, 50) }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->expiration >= 9999999999)
                                        <span class="badge badge-soft-success">Forever</span>
                                        @else
                                        {{ \Carbon\Carbon::createFromTimestamp($item->expiration)->diffForHumans() }}
                                        @endif
                                    </td>
                                    <td class="text-muted small">
                                        {{ Str::limit($item->value, 100) }}
                                    </td>
                                </tr>
                                @endforeach
                            </x-Main::premium.table>
                        </div>
                        @else
                        <div class="text-center p-5">
                            <div class="avatar-md mx-auto mb-3">
                                <div class="avatar-title rounded-circle bg-soft-light text-muted font-size-24">
                                    <i class="bx bx-box"></i>
                                </div>
                            </div>
                            <h5 class="text-muted">Cache is Empty</h5>
                            <p class="text-muted mb-0">No entries found in the current cache store.</p>
                        </div>
                        @endif
                        @else
                        <div class="text-center p-5">
                            <div class="avatar-md mx-auto mb-3">
                                <div class="avatar-title rounded-circle bg-soft-info text-info font-size-24">
                                    <i class="bx bx-info-circle"></i>
                                </div>
                            </div>
                            @if($driver == 'file')
                            <h5 class="text-muted">Content Hidden</h5>
                            <p class="text-muted mb-0">Click "Scan Files" above to inspect cache content (Warning: High IO).</p>
                            @else
                            <h5 class="text-muted">Unsupported Driver</h5>
                            <p class="text-muted mb-0">Cache inspection is not available for <strong>{{ $driver }}</strong> driver.</p>
                            @endif
                        </div>
                        @endif
                    </div>
                </x-Main::premium.panel>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Generic function to handle cache operations with SweetAlert confirmation and Toast success
    function performCacheAction(actionType, subType, url, title, confirmText, successText) {
        Swal.fire({
            title: title,
            text: confirmText,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#556ee6',
            cancelButtonColor: '#f46a6a',
            confirmButtonText: 'Yes, proceed!',
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-danger'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {

                // Show loading toast
                const loadingToast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        Swal.showLoading()
                    }
                });
                loadingToast.fire({
                    icon: 'info',
                    title: 'Processing...'
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        type: subType
                    },
                    success: function(response) {
                        // Success Toast
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.message || successText,
                            showConfirmButton: false,
                            timer: 3000
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: xhr.responseJSON?.message || 'An error occurred',
                            showConfirmButton: false,
                            timer: 4000
                        });
                    }
                });
            }
        });
    }

    function clearCache(type) {
        performCacheAction(
            'clear',
            type,
            '{{ route("dashboard.cache.clear") }}',
            'Clear ' + type + ' cache?',
            'This will remove cached data. Are you sure?',
            'Cache cleared successfully!'
        );
    }

    function recache(type) {
        performCacheAction(
            'recache',
            type,
            '{{ route("dashboard.cache.recache") }}',
            'Rebuild ' + type + ' cache?',
            'This will clear and rebuild the cache. Continue?',
            'Cache rebuilt successfully!'
        );
    }

    function optimize() {
        performCacheAction(
            'optimize',
            null,
            '{{ route("dashboard.cache.optimize") }}',
            'Optimize Application?',
            'This will compile common files for performance. Recommended for production.',
            'Optimization complete!'
        );
    }

    function clearOptimize() {
        performCacheAction(
            'clearOptimize',
            null,
            '{{ route("dashboard.cache.clear-optimize") }}',
            'Clear Optimization?',
            'This will remove compiled files. Use this if you are developing.',
            'Optimization cleared!'
        );
    }
</script>
@endpush
