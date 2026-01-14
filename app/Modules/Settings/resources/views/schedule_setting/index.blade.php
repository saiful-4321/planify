@extends("Main::layouts.app")

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.header
            title="Schedule Settings"
            subtitle="Configure automated backup schedules and retention">

            <x-slot name="actions">
                <x-Main::premium.button
                    href="{{ route('dashboard.backup') }}"
                    variant="black"
                    icon="arrow-back">
                    Back to Backups
                </x-Main::premium.button>
            </x-slot>
        </x-Main::premium.header>

        <form action="{{ route('dashboard.settings.schedule.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4 mb-4">
                <!-- Master Toggle -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm bg-primary text-white overflow-hidden">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-md bg-white bg-opacity-25 rounded-circle me-3 d-flex align-items-center justify-content-center">
                                        <i class="bx bx-bot font-size-24 text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="font-size-18 text-white mb-1">Automated Backups</h5>
                                        <p class="text-white-50 mb-0">Master switch to control all scheduled backup tasks</p>
                                    </div>
                                </div>
                                <div class="form-check form-switch form-switch-lg custom-switch-light">
                                    <input class="form-check-input" type="checkbox" name="backup_enabled"
                                        id="backup_enabled" {{ $settings->backup_enabled ? 'checked' : '' }} style="transform: scale(1.5);">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daily & Weekly Schedule -->
                <div class="col-lg-6">
                    <x-Main::premium.panel>
                        <div class="p-3 border-bottom bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 d-flex align-items-center">
                                <i class="bx bx-calendar me-2 text-info"></i> Daily Backup
                            </h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="daily_backup_enabled"
                                    id="daily_backup_enabled" {{ $settings->daily_backup_enabled ? 'checked' : '' }}>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <x-Main::premium.form.input
                                        type="time"
                                        name="daily_backup_time"
                                        label="Backup Time"
                                        value="{{ $settings->daily_backup_time }}"
                                        required="true" />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Backup Type</label>
                                    <select class="form-select @error('daily_backup_type') is-invalid @enderror" name="daily_backup_type" required>
                                        <option value="db" {{ $settings->daily_backup_type == 'db' ? 'selected' : '' }}>Database Only</option>
                                        <option value="full" {{ $settings->daily_backup_type == 'full' ? 'selected' : '' }}>Full Backup (DB + Files)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </x-Main::premium.panel>

                    <div class="mt-4">
                        <x-Main::premium.panel>
                            <div class="p-3 border-bottom bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0 d-flex align-items-center">
                                    <i class="bx bx-calendar-week me-2 text-success"></i> Weekly Backup
                                </h5>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="weekly_backup_enabled"
                                        id="weekly_backup_enabled" {{ $settings->weekly_backup_enabled ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Day of Week</label>
                                        <select class="form-select @error('weekly_backup_day') is-invalid @enderror" name="weekly_backup_day" required>
                                            @foreach(['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'] as $day)
                                            <option value="{{ $day }}" {{ $settings->weekly_backup_day == $day ? 'selected' : '' }}>{{ ucfirst($day) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input
                                            type="time"
                                            name="weekly_backup_time"
                                            label="Backup Time"
                                            value="{{ $settings->weekly_backup_time }}"
                                            required="true" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Backup Type</label>
                                        <select class="form-select @error('weekly_backup_type') is-invalid @enderror" name="weekly_backup_type" required>
                                            <option value="db" {{ $settings->weekly_backup_type == 'db' ? 'selected' : '' }}>Database Only</option>
                                            <option value="full" {{ $settings->weekly_backup_type == 'full' ? 'selected' : '' }}>Full Backup</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </x-Main::premium.panel>
                    </div>
                </div>

                <!-- Maintenance & Cleanup -->
                <div class="col-lg-6">
                    <x-Main::premium.panel>
                        <div class="p-3 border-bottom bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 d-flex align-items-center">
                                <i class="bx bx-trash me-2 text-warning"></i> Cleanup Settings
                            </h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="cleanup_enabled"
                                    id="cleanup_enabled" {{ $settings->cleanup_enabled ? 'checked' : '' }}>
                            </div>
                        </div>
                        <div class="p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Cleanup Day</label>
                                    <select class="form-select @error('cleanup_day') is-invalid @enderror" name="cleanup_day" required>
                                        @foreach(['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'] as $day)
                                        <option value="{{ $day }}" {{ $settings->cleanup_day == $day ? 'selected' : '' }}>{{ ucfirst($day) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <x-Main::premium.form.input
                                        type="time"
                                        name="cleanup_time"
                                        label="Cleanup Time"
                                        value="{{ $settings->cleanup_time }}"
                                        required="true" />
                                </div>
                            </div>
                        </div>
                    </x-Main::premium.panel>

                    <div class="mt-4">
                        <x-Main::premium.panel>
                            <div class="p-3 border-bottom bg-light bg-opacity-50">
                                <h5 class="card-title mb-0 d-flex align-items-center">
                                    <i class="bx bx-history me-2 text-primary"></i> Retention Policy
                                </h5>
                            </div>
                            <div class="p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input type="number" name="keep_all_backups_for_days" label="Keep All (Days)" value="{{ $settings->keep_all_backups_for_days }}" min="1" required="true" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input type="number" name="keep_daily_backups_for_days" label="Keep Daily (Days)" value="{{ $settings->keep_daily_backups_for_days }}" min="1" required="true" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input type="number" name="keep_weekly_backups_for_weeks" label="Keep Weekly (Weeks)" value="{{ $settings->keep_weekly_backups_for_weeks }}" min="1" required="true" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input type="number" name="keep_monthly_backups_for_months" label="Keep Monthly (Months)" value="{{ $settings->keep_monthly_backups_for_months }}" min="1" required="true" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input type="number" name="keep_yearly_backups_for_years" label="Keep Yearly (Years)" value="{{ $settings->keep_yearly_backups_for_years }}" min="1" required="true" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input type="number" name="max_storage_mb" label="Max Storage (MB)" value="{{ $settings->max_storage_mb }}" min="100" required="true" />
                                    </div>
                                </div>
                            </div>
                        </x-Main::premium.panel>
                    </div>
                </div>
            </div>

            <!-- Important Notice -->
            <div class="alert alert-info border-0 bg-soft-info text-info shadow-sm mb-4">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <i class="bx bx-info-circle fs-4"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading fw-bold mb-1">Important System Requirements</h6>
                        <ul class="mb-0 ps-3 small">
                            <li>These schedules require a cron job to be set up on your server</li>
                            <li>Cron Entry: <code>* * * * * cd {{ base_path() }} && php artisan schedule:run >> /dev/null 2>&1</code></li>
                            <li>Backup functionality requires <code>mysqldump</code> to be installed and available in PATH</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mb-5">
                <x-Main::premium.button type="submit" variant="primary" icon="save">
                    Save Configuration
                </x-Main::premium.button>
            </div>
        </form>
    </div>
</div>
@endsection