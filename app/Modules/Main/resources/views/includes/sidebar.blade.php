<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <!-- Sidebar Menu -->
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <!-- MAIN Section -->
                <li class="menu-title">MAIN</li>

                <!-- Dashboard -->
                <li>
                    <a href="{{ route('dashboard.home') }}">
                        <i data-feather="home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- USER MANAGEMENT Section -->
                @canany(['user-list', 'user-create', 'user-update', 'user-reset-password', 'user-pretend-login', 'user-session', 'module-list', 'module-create', 'module-update', 'role-list', 'role-create', 'role-update', 'permission-list', 'permission-create', 'permission-update'])
                <li class="menu-title">USER MANAGEMENT</li>
                @endcanany

                <!-- User Management -->
                @canany(['user-list', 'user-create', 'user-update', 'user-reset-password', 'user-pretend-login', 'user-session'])
                <li>
                    <a href="#" class="has-arrow">
                        <i data-feather="users"></i>
                        <span>User Management</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        @canany(['user-list', 'user-create', 'user-update', 'user-reset-password', 'user-pretend-login'])
                        <li><a href="{{ route("dashboard.user") }}">Users</a></li>
                        @endcanany
                        @canany(['user-session'])
                        <li><a href="{{ route("dashboard.user.session") }}">User Session</a></li>
                        @endcanany
                    </ul>
                </li>
                @endcanany

                <!-- Role & Permission -->
                @canany(['module-list', 'module-create', 'module-update', 'role-list', 'role-create', 'role-update', 'permission-list', 'permission-create', 'permission-update'])
                <li>
                    <a href="#" class="has-arrow">
                        <i data-feather="shield"></i>
                        <span>Role & Permission</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        @canany(['module-list', 'module-create', 'module-update'])
                        <li><a href="{{ route("dashboard.role.module") }}">Modules</a></li>
                        @endcanany
                        @canany(['permission-list', 'permission-create', 'permission-update'])
                        <li><a href="{{ route("dashboard.role.permission") }}">Permissions</a></li>
                        @endcanany
                        @canany(['role-list', 'role-create', 'role-update'])
                        <li><a href="{{ route("dashboard.role") }}">Roles</a></li>
                        @endcanany
                    </ul>
                </li>
                @endcanany

                <!-- SYSTEM Section -->
                @canany(['log-viewer', 'activity-log', 'backup-management'])
                <li class="menu-title">SYSTEM</li>
                @endcanany

                <!-- Logs -->
                @canany(['log-viewer', 'activity-log'])
                <li>
                    <a href="#" class="has-arrow">
                        <i data-feather="file-text"></i>
                        <span>Logs</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        @can("activity-log")
                        <li><a href="{{ route('dashboard.log.activity-log') }}">Activity Log</a></li>
                        @endcan
                        @can("log-viewer")
                        <li><a href="{{ url('log-viewer') }}" target="_blank">Log Viewer</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany

                <!-- System Info -->
                <li>
                    <a href="#" class="has-arrow">
                        <i data-feather="server"></i>
                        <span>System Info</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        @can('backup-management')
                        <li><a href="{{ route('dashboard.system-health') }}">Health Status</a></li>
                        @endcan
                        <li><a href="{{ url('docs/api') }}" target="_blank">API Documentation</a></li>
                    </ul>
                </li>

                <!-- Backup -->
                @can('backup-management')
                <li>
                    <a href="#" class="has-arrow">
                        <i data-feather="database"></i>
                        <span>Backup</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('dashboard.backup') }}">Backup Management</a></li>
                        <li><a href="{{ route('dashboard.backup.schedule') }}">Schedule Settings</a></li>
                    </ul>
                </li>
                @endcan

                <!-- SETTINGS Section -->
                @canany(['settings-list', 'company-settings-update', 'theme-settings-update', 'cache-management'])
                <li class="menu-title">SETTINGS</li>

                <!-- Settings -->
                <li>
                    <a href="#" class="has-arrow">
                        <i data-feather="settings"></i>
                        <span>Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        @can("company-settings-update")
                        <li><a href="{{ route('dashboard.settings.company.index') }}">Company Settings</a></li>
                        @endcan
                        @can("theme-settings-update")
                        <li><a href="{{ route('dashboard.settings.theme.index') }}">Theme Settings</a></li>
                        @endcan
                        @can("cache-management")
                        <li><a href="{{ route('dashboard.cache') }}">Cache Management</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany

                <!-- Logout -->

            </ul>
        </div>
    </div>
</div>